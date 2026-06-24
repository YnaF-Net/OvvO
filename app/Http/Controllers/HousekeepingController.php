<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomInspection;
use App\Models\RoomStatusLog;
use App\Models\LaundryRequest;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HousekeepingController extends Controller
{
    public static $housekeepingStatuses = [
        'Available', 'Occupied Clean', 'Occupied Dirty', 'Vacant Clean', 'Vacant Dirty',
        'Cleaning in Progress', 'Inspected Ready', 'Out of Order', 'Out of Service', 'Sleep Out',
        'Skipper', 'Sleeper', 'Did Not Check Out', 'Due Out', 'Check-Out', 'Late Check-Out',
        'Early Arrival', 'Stayover', 'Double Locked', 'Do Not Disturb', 'Light Clean',
        'Deep Clean', 'Turndown Service', 'Maintenance', 'Touch Up'
    ];

    public function dashboard()
    {
        $rooms = Room::with('roomType')->get();
        
        $pendingInspections = RoomInspection::with(['reservation.room', 'reservation.guest'])
            ->where('status', 'Pending')
            ->get();

        $pendingLaundry = LaundryRequest::with(['reservation.room', 'reservation.guest', 'items.service'])
            ->where('status', 'Pending')
            ->get();

        $activeLaundry = LaundryRequest::with(['reservation.room', 'reservation.guest', 'items.service'])
            ->whereIn('status', ['Processing', 'Delivered'])
            ->get();

        return view('housekeeping.dashboard', [
            'rooms' => $rooms,
            'pendingInspections' => $pendingInspections,
            'pendingLaundry' => $pendingLaundry,
            'activeLaundry' => $activeLaundry,
            'statuses' => self::$housekeepingStatuses,
        ]);
    }

    public function updateRoomStatus(Request $request, Room $room)
    {
        $validated = $request->validate([
            'status' => 'required|string',
        ]);

        if (!in_array($validated['status'], self::$housekeepingStatuses)) {
            return back()->withErrors(['status' => 'Status tidak valid.']);
        }

        $oldStatus = $room->status;
        $room->update(['status' => $validated['status']]);

        RoomStatusLog::create([
            'room_id' => $room->id,
            'old_status' => $oldStatus,
            'new_status' => $validated['status'],
            'changed_by' => auth()->id(),
        ]);

        return back()->with('success', 'Status Kamar ' . $room->room_number . ' diperbarui menjadi: ' . $validated['status']);
    }

    public function inspections()
    {
        $inspections = RoomInspection::with(['reservation.room', 'reservation.guest', 'inspector'])
            ->latest()
            ->paginate(15);

        return view('housekeeping.inspections', compact('inspections'));
    }

    public function editInspection(RoomInspection $inspection)
    {
        $inspection->load(['reservation.room', 'reservation.guest']);
        return view('housekeeping.inspection-edit', compact('inspection'));
    }

    public function submitInspection(Request $request, RoomInspection $inspection)
    {
        $validated = $request->validate([
            'room_condition' => 'required|string|max:255',
            'missing_items' => 'nullable|string',
            'damages' => 'nullable|string',
            'extra_charge' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $inspection->update([
            'inspector_id' => auth()->id(),
            'inspection_date' => Carbon::now(),
            'room_condition' => $validated['room_condition'],
            'missing_items' => $validated['missing_items'],
            'damages' => $validated['damages'],
            'extra_charge' => $validated['extra_charge'],
            'notes' => $validated['notes'],
            'status' => 'Approved',
        ]);

        $reservation = $inspection->reservation;
        $reservation->update(['status' => 'InspectionApproved']);

        return redirect()->route('housekeeping.dashboard')->with('success', 'Hasil inspeksi Kamar ' . $reservation->room->room_number . ' berhasil disimpan dan disetujui.');
    }

    // Add status update for Laundry Requests
    public function updateLaundryStatus(Request $request, LaundryRequest $laundry)
    {
        $validated = $request->validate([
            'status' => 'required|in:Pending,Processing,Delivered,Completed',
        ]);

        $laundry->update(['status' => $validated['status']]);

        // If laundry order is completed, update the laundry invoice payment status if needed
        return back()->with('success', 'Status laundry kamar ' . $laundry->reservation->room->room_number . ' diperbarui menjadi: ' . $validated['status']);
    }
}
