<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Guest;
use App\Models\Checkin;
use App\Models\Checkout;
use App\Models\RoomInspection;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Models\RoomStatusLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReservationController extends Controller
{
    // The list of 25 housekeeping statuses
    public static $housekeepingStatuses = [
        'Available', 'Occupied Clean', 'Occupied Dirty', 'Vacant Clean', 'Vacant Dirty',
        'Cleaning in Progress', 'Inspected Ready', 'Out of Order', 'Out of Service', 'Sleep Out',
        'Skipper', 'Sleeper', 'Did Not Check Out', 'Due Out', 'Check-Out', 'Late Check-Out',
        'Early Arrival', 'Stayover', 'Double Locked', 'Do Not Disturb', 'Light Clean',
        'Deep Clean', 'Turndown Service', 'Maintenance', 'Touch Up'
    ];

    public function dashboard(Request $request)
    {
        $user = auth()->user();

        // 1. Front Office dashboard stats and data
        $checkInToday = Reservation::whereDate('checkin_date', Carbon::today())->count();
        $checkOutToday = Reservation::whereDate('checkout_date', Carbon::today())->count();
        $availRoomsCount = Room::where('status', 'Available')->count();
        $occupiedRoomsCount = Room::where('status', 'like', 'Occupied%')->count();
        $totalRooms = Room::count();
        $occupancyRate = $totalRooms > 0 ? round(($occupiedRoomsCount / $totalRooms) * 100, 1) : 0;

        // Query rooms with their types
        $rooms = Room::with('roomType')->get();
        $roomTypes = RoomType::all();

        // Checked-in reservations (occupied)
        $occupiedReservations = Reservation::with(['guest', 'room'])
            ->whereIn('status', ['CheckedIn', 'Occupied'])
            ->get();

        // 2. Housekeeping dashboard stats and data
        $pendingInspections = RoomInspection::with(['reservation.room', 'reservation.guest'])
            ->where('status', 'Pending')
            ->get();
        
        $dirtyRoomsCount = Room::where('status', 'Dirty')
            ->orWhere('status', 'like', '%Dirty')
            ->count();

        $pendingLaundry = \App\Models\LaundryRequest::with(['reservation.room', 'reservation.guest', 'items.service'])
            ->where('status', 'Pending')
            ->get();

        $activeLaundry = \App\Models\LaundryRequest::with(['reservation.room', 'reservation.guest', 'items.service'])
            ->whereIn('status', ['Processing', 'Delivered'])
            ->get();

        // 3. F&B dashboard stats and data
        $pendingFnb = \App\Models\FoodOrder::where('status', 'Pending')->count();
        $preparingFnb = \App\Models\FoodOrder::where('status', 'Preparing')->count();
        $deliveredFnb = \App\Models\FoodOrder::where('status', 'Delivered')->count();
        
        $activeFnbOrders = \App\Models\FoodOrder::with(['reservation.guest', 'reservation.room', 'items.menu'])
            ->whereIn('status', ['Pending', 'Preparing', 'Delivered'])
            ->latest()
            ->get();

        // 4. Admin Revenue statistics
        $todayRevenue = Invoice::where('status', 'Paid')
            ->whereDate('updated_at', Carbon::today())
            ->sum('grand_total');

        $monthRevenue = Invoice::where('status', 'Paid')
            ->whereMonth('updated_at', Carbon::now()->month)
            ->whereYear('updated_at', Carbon::now()->year)
            ->sum('grand_total');

        return view('dashboard', [
            // FO
            'checkInToday' => $checkInToday,
            'checkOutToday' => $checkOutToday,
            'availRoomsCount' => $availRoomsCount,
            'occupiedRoomsCount' => $occupiedRoomsCount,
            'rooms' => $rooms,
            'roomTypes' => $roomTypes,
            'occupiedReservations' => $occupiedReservations,
            'occupancyRate' => $occupancyRate,
            // HK
            'pendingInspections' => $pendingInspections,
            'dirtyRoomsCount' => $dirtyRoomsCount,
            'pendingLaundry' => $pendingLaundry,
            'activeLaundry' => $activeLaundry,
            'statuses' => self::$housekeepingStatuses,
            // FNB
            'pendingFnb' => $pendingFnb,
            'preparingFnb' => $preparingFnb,
            'deliveredFnb' => $deliveredFnb,
            'activeFnbOrders' => $activeFnbOrders,
            // Admin
            'todayRevenue' => $todayRevenue,
            'monthRevenue' => $monthRevenue,
        ]);
    }

    public function rooms(Request $request)
    {
        $status = $request->input('status');
        $typeId = $request->input('room_type_id');

        $rooms = Room::with('roomType')
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($typeId, function ($query, $typeId) {
                $query->where('room_type_id', $typeId);
            })
            ->get();

        $roomTypes = RoomType::all();

        return view('reservations.rooms', compact('rooms', 'roomTypes', 'status', 'typeId'));
    }

    public function index()
    {
        $reservations = Reservation::with(['guest', 'room.roomType'])->latest()->paginate(10);
        return view('reservations.index', compact('reservations'));
    }

    public function create(Request $request)
    {
        $guests = Guest::all();
        $rooms = Room::where('status', 'Available')->with('roomType')->get();
        $selectedRoomId = $request->input('room_id');
        
        return view('reservations.create', compact('guests', 'rooms', 'selectedRoomId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'room_id' => 'required|exists:rooms,id',
            'checkin_date' => 'required|date|after_or_equal:today',
            'checkout_date' => 'required|date|after:checkin_date',
            'extra_bed_qty' => 'required|integer|min:0',
            'extra_breakfast_qty' => 'required|integer|min:0',
        ]);

        $room = Room::findOrFail($validated['room_id']);
        if ($room->status !== 'Available') {
            return back()->withErrors(['room_id' => 'Kamar ini sedang tidak tersedia.']);
        }

        $checkin = Carbon::parse($validated['checkin_date']);
        $checkout = Carbon::parse($validated['checkout_date']);
        $totalNight = $checkin->diffInDays($checkout);
        if ($totalNight == 0) {
            $totalNight = 1;
        }

        // Generate booking number: HKJ-YYYYMMDD-RM[No]-00001
        $dateStr = Carbon::today()->format('Ymd');
        $randomSeq = str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
        $bookingNumber = "HKJ-{$dateStr}-{$room->room_number}-{$randomSeq}";

        DB::beginTransaction();
        try {
            $reservation = Reservation::create([
                'booking_number' => $bookingNumber,
                'guest_id' => $validated['guest_id'],
                'room_id' => $validated['room_id'],
                'checkin_date' => $validated['checkin_date'],
                'checkout_date' => $validated['checkout_date'],
                'total_night' => $totalNight,
                'extra_bed_qty' => $validated['extra_bed_qty'],
                'extra_breakfast_qty' => $validated['extra_breakfast_qty'],
                'status' => 'Reserved',
            ]);

            // Update room status to Reserved
            $room->update(['status' => 'Reserved']);

            // Create room status log
            RoomStatusLog::create([
                'room_id' => $room->id,
                'old_status' => 'Available',
                'new_status' => 'Reserved',
                'changed_by' => auth()->id(),
            ]);

            DB::commit();
            return redirect()->route('reservations.index')->with('success', 'Reservasi berhasil disimpan dengan kode booking: ' . $bookingNumber);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal membuat reservasi: ' . $e->getMessage()]);
        }
    }

    public function checkinForm(Reservation $reservation)
    {
        $reservation->load(['guest', 'room.roomType']);
        return view('reservations.checkin', compact('reservation'));
    }

    public function checkin(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'deposit_type' => 'required|in:none,identity_card,money',
            'deposit_amount' => 'nullable|numeric|min:0',
            'identity_card_name' => 'nullable|string|max:255',
            'payment_method' => 'required|string',
        ]);

        $room = $reservation->room;
        $roomType = $room->roomType;

        // Calculations
        $roomCost = $roomType->base_price * $reservation->total_night;
        $extraBedCost = $reservation->extra_bed_qty * $reservation->total_night * 150000.00; // Extra Bed: Rp150.000 / malam
        $extraBreakfastCost = $reservation->extra_breakfast_qty * $reservation->total_night * 50000.00; // Breakfast: Rp50.000 / pax

        $subtotal = $roomCost + $extraBedCost + $extraBreakfastCost;
        $tax = $subtotal * 0.10; // 10% tax
        $grandTotal = $subtotal + $tax;

        DB::beginTransaction();
        try {
            // Create Checkin record
            Checkin::create([
                'reservation_id' => $reservation->id,
                'checkin_datetime' => Carbon::now(),
                'checked_by' => auth()->id(),
                'deposit_type' => $validated['deposit_type'],
                'deposit_amount' => $validated['deposit_amount'] ?? 0,
                'identity_card_name' => $validated['identity_card_name'],
            ]);

            // Generate invoice
            $dateStr = Carbon::today()->format('Ymd');
            $randomSeq = str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
            $invoiceNumber = "INV-{$dateStr}-{$randomSeq}";

            $invoice = Invoice::create([
                'invoice_number' => $invoiceNumber,
                'reservation_id' => $reservation->id,
                'invoice_type' => 'room',
                'subtotal' => $subtotal,
                'tax' => $tax,
                'grand_total' => $grandTotal,
                'status' => 'Paid', // Room payment is settled at check-in
            ]);

            // Add Invoice Items
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'item_type' => 'room',
                'description' => "Sewa Kamar {$room->room_number} ({$roomType->name}) - {$reservation->total_night} Malam",
                'qty' => $reservation->total_night,
                'price' => $roomType->base_price,
                'total' => $roomCost,
            ]);

            if ($reservation->extra_bed_qty > 0) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item_type' => 'extra_bed',
                    'description' => "Extra Bed Add-on - {$reservation->extra_bed_qty} Unit x {$reservation->total_night} Malam",
                    'qty' => $reservation->extra_bed_qty * $reservation->total_night,
                    'price' => 150000.00,
                    'total' => $extraBedCost,
                ]);
            }

            if ($reservation->extra_breakfast_qty > 0) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item_type' => 'extra_breakfast',
                    'description' => "Extra Breakfast Add-on - {$reservation->extra_breakfast_qty} Pax x {$reservation->total_night} Malam",
                    'qty' => $reservation->extra_breakfast_qty * $reservation->total_night,
                    'price' => 50000.00,
                    'total' => $extraBreakfastCost,
                ]);
            }

            // Create Payment record
            Payment::create([
                'reservation_id' => $reservation->id,
                'invoice_id' => $invoice->id,
                'payment_method' => $validated['payment_method'],
                'amount' => $grandTotal,
                'payment_date' => Carbon::now(),
                'status' => 'Paid',
            ]);

            // Update Reservation status to CheckedIn
            $reservation->update(['status' => 'CheckedIn']);

            // Update Room status to Occupied
            $oldStatus = $room->status;
            $room->update(['status' => 'Occupied']);

            RoomStatusLog::create([
                'room_id' => $room->id,
                'old_status' => $oldStatus,
                'new_status' => 'Occupied',
                'changed_by' => auth()->id(),
            ]);

            DB::commit();
            return redirect()->route('invoices.show', $invoice->id)->with('success', 'Proses Check-In berhasil dan pembayaran kamar telah lunas.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal check-in: ' . $e->getMessage()]);
        }
    }

    public function requestInspection(Reservation $reservation)
    {
        $room = $reservation->room;

        DB::beginTransaction();
        try {
            // Create Room Inspection Request (Pending approval from Housekeeping)
            RoomInspection::create([
                'reservation_id' => $reservation->id,
                'inspector_id' => null,
                'inspection_date' => null,
                'room_condition' => null,
                'notes' => 'Menunggu inspeksi dari Housekeeping',
                'status' => 'Pending',
            ]);

            $reservation->update(['status' => 'InspectionPending']);

            DB::commit();
            return back()->with('success', 'Permintaan inspeksi kamar berhasil diajukan ke Housekeeping.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal meminta inspeksi: ' . $e->getMessage()]);
        }
    }

    public function checkout(Request $request, Reservation $reservation)
    {
        $room = $reservation->room;
        $inspection = RoomInspection::where('reservation_id', $reservation->id)
            ->where('status', 'Approved')
            ->first();

        if (!$inspection) {
            return back()->withErrors(['error' => 'Inspeksi kamar harus diselesaikan dan disetujui oleh Housekeeping terlebih dahulu.']);
        }

        DB::beginTransaction();
        try {
            // Check if there's any extra damage/missing item charge
            if ($inspection->extra_charge > 0) {
                // Generate damage/inspection invoice if it doesn't already exist
                $existingInvoice = Invoice::where('reservation_id', $reservation->id)
                    ->where('invoice_type', 'damage')
                    ->first();

                if ($existingInvoice && $existingInvoice->status !== 'Paid') {
                    return back()->withErrors(['error' => 'Tamu memiliki tagihan denda/kerusakan yang belum dilunasi.']);
                }

                if (!$existingInvoice) {
                    $dateStr = Carbon::today()->format('Ymd');
                    $randomSeq = str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
                    $invoiceNumber = "INV-DMG-{$dateStr}-{$randomSeq}";

                    $invoice = Invoice::create([
                        'invoice_number' => $invoiceNumber,
                        'reservation_id' => $reservation->id,
                        'invoice_type' => 'damage',
                        'subtotal' => $inspection->extra_charge,
                        'tax' => 0.00,
                        'grand_total' => $inspection->extra_charge,
                        'status' => 'Unpaid',
                    ]);

                    InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'item_type' => 'damage',
                        'description' => "Denda/Denda Kerusakan & Kehilangan Kamar: " . ($inspection->damages ?? '') . " " . ($inspection->missing_items ?? ''),
                        'qty' => 1,
                        'price' => $inspection->extra_charge,
                        'total' => $inspection->extra_charge,
                    ]);

                    DB::commit();
                    return redirect()->route('invoices.show', $invoice->id)->with('warning', 'Tamu memiliki denda sebesar Rp ' . number_format($inspection->extra_charge, 2, ',', '.') . '. Harap selesaikan pembayaran denda sebelum menyelesaikan checkout.');
                }
            }

            // Create Checkout record
            Checkout::create([
                'reservation_id' => $reservation->id,
                'checkout_datetime' => Carbon::now(),
                'checked_by' => auth()->id(),
            ]);

            // Update Reservation status
            $reservation->update(['status' => 'CheckedOut']);

            // Update Room status to Dirty
            $room->update(['status' => 'Dirty']);

            RoomStatusLog::create([
                'room_id' => $room->id,
                'old_status' => 'Occupied',
                'new_status' => 'Dirty',
                'changed_by' => auth()->id(),
            ]);

            DB::commit();
            return redirect()->route('dashboard')->with('success', 'Proses Check-Out selesai. Kamar ' . $room->room_number . ' sekarang berstatus Kotor (Dirty) dan diserahkan ke Housekeeping.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal memproses checkout: ' . $e->getMessage()]);
        }
    }

    public function invoiceShow(Invoice $invoice)
    {
        $invoice->load(['reservation.guest', 'reservation.room.roomType', 'items', 'payments']);
        return view('invoices.show', compact('invoice'));
    }

    public function invoicePay(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'payment_method' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            $invoice->update(['status' => 'Paid']);

            Payment::create([
                'reservation_id' => $invoice->reservation_id,
                'invoice_id' => $invoice->id,
                'payment_method' => $validated['payment_method'],
                'amount' => $invoice->grand_total,
                'payment_date' => Carbon::now(),
                'status' => 'Paid',
            ]);

            DB::commit();
            return back()->with('success', 'Pembayaran invoice berhasil diproses.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal memproses pembayaran: ' . $e->getMessage()]);
        }
    }
}
