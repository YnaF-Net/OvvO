<?php

namespace App\Http\Controllers;

use App\Models\LaundryRequest;
use App\Models\LaundryRequestItem;
use App\Models\LaundryService;
use App\Models\Reservation;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaundryController extends Controller
{
    public function requestForm()
    {
        $reservations = Reservation::with(['guest', 'room'])
            ->whereIn('status', ['CheckedIn', 'Occupied'])
            ->get();

        $services = LaundryService::all();

        return view('laundry.request', compact('reservations', 'services'));
    }

    public function placeRequest(Request $request)
    {
        $validated = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'items' => 'required|array',
            'items.*.service_id' => 'required|exists:laundry_services,id',
            'items.*.qty' => 'required|integer|min:1',
            'notes' => 'nullable|string', // Details of clothes e.g. "2 Kemeja, 1 Celana Panjang"
        ]);

        $reservation = Reservation::findOrFail($validated['reservation_id']);

        DB::beginTransaction();
        try {
            // 1. Create Laundry Request
            $laundryRequest = LaundryRequest::create([
                'reservation_id' => $reservation->id,
                'request_date' => Carbon::now(),
                'status' => 'Pending',
            ]);

            $subtotal = 0;
            $itemsData = [];

            // 2. Add Request Items and Calculate Subtotal
            foreach ($validated['items'] as $item) {
                $service = LaundryService::findOrFail($item['service_id']);
                $itemTotal = $service->price * $item['qty'];
                $subtotal += $itemTotal;

                LaundryRequestItem::create([
                    'laundry_request_id' => $laundryRequest->id,
                    'service_id' => $service->id,
                    'qty' => $item['qty'],
                    'price' => $service->price,
                ]);

                $itemsData[] = [
                    'name' => $service->service_name,
                    'qty' => $item['qty'],
                    'price' => $service->price,
                    'total' => $itemTotal,
                ];
            }

            // 3. Create Separate Laundry Invoice
            $tax = $subtotal * 0.10; // 10% tax
            $grandTotal = $subtotal + $tax;

            $dateStr = Carbon::today()->format('Ymd');
            $randomSeq = str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
            $invoiceNumber = "INV-LND-{$dateStr}-{$randomSeq}";

            $invoice = Invoice::create([
                'invoice_number' => $invoiceNumber,
                'reservation_id' => $reservation->id,
                'invoice_type' => 'laundry',
                'laundry_request_id' => $laundryRequest->id,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'grand_total' => $grandTotal,
                'status' => 'Unpaid',
            ]);

            // Add Invoice Items
            $descNotes = $validated['notes'] ? " (" . $validated['notes'] . ")" : "";
            foreach ($itemsData as $itemData) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item_type' => 'laundry_item',
                    'description' => "Laundry Service: {$itemData['name']} x {$itemData['qty']}{$descNotes}",
                    'qty' => $itemData['qty'],
                    'price' => $itemData['price'],
                    'total' => $itemData['total'],
                ]);
            }

            DB::commit();
            return redirect()->route('dashboard')->with('success', 'Permintaan laundry berhasil dikirim ke Housekeeping. Invoice terpisah: ' . $invoiceNumber);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal membuat permintaan laundry: ' . $e->getMessage()]);
        }
    }
}
