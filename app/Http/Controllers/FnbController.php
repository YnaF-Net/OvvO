<?php

namespace App\Http\Controllers;

use App\Models\FoodOrder;
use App\Models\FoodOrderItem;
use App\Models\FoodCategory;
use App\Models\FoodMenu;
use App\Models\Reservation;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FnbController extends Controller
{
    public function orderForm()
    {
        $reservations = Reservation::with(['guest', 'room'])
            ->whereIn('status', ['CheckedIn', 'Occupied'])
            ->get();

        $categories = FoodCategory::with('foodMenus')->get();

        return view('fnb.order', compact('reservations', 'categories'));
    }

    public function placeOrder(Request $request)
    {
        $validated = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'items' => 'required|array',
            'items.*.menu_id' => 'required|exists:food_menus,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        $reservation = Reservation::findOrFail($validated['reservation_id']);

        DB::beginTransaction();
        try {
            // 1. Create Food Order
            $foodOrder = FoodOrder::create([
                'reservation_id' => $reservation->id,
                'order_date' => Carbon::now(),
                'status' => 'Pending',
            ]);

            $subtotal = 0;
            $orderItemsData = [];

            // 2. Add Order Items and Calculate Subtotal
            foreach ($validated['items'] as $item) {
                $menu = FoodMenu::findOrFail($item['menu_id']);
                $itemTotal = $menu->price * $item['qty'];
                $subtotal += $itemTotal;

                $orderItem = FoodOrderItem::create([
                    'order_id' => $foodOrder->id,
                    'menu_id' => $menu->id,
                    'qty' => $item['qty'],
                    'price' => $menu->price,
                ]);

                $orderItemsData[] = [
                    'name' => $menu->menu_name,
                    'qty' => $item['qty'],
                    'price' => $menu->price,
                    'total' => $itemTotal,
                ];
            }

            // 3. Create Separate F&B Invoice
            $tax = $subtotal * 0.10; // 10% Tax
            $grandTotal = $subtotal + $tax;

            $dateStr = Carbon::today()->format('Ymd');
            $randomSeq = str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
            $invoiceNumber = "INV-FNB-{$dateStr}-{$randomSeq}";

            $invoice = Invoice::create([
                'invoice_number' => $invoiceNumber,
                'reservation_id' => $reservation->id,
                'invoice_type' => 'fnb',
                'food_order_id' => $foodOrder->id,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'grand_total' => $grandTotal,
                'status' => 'Unpaid',
            ]);

            // Add Invoice Items
            foreach ($orderItemsData as $itemData) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item_type' => 'fnb_item',
                    'description' => "F&B Order: {$itemData['name']} x {$itemData['qty']}",
                    'qty' => $itemData['qty'],
                    'price' => $itemData['price'],
                    'total' => $itemData['total'],
                ]);
            }

            DB::commit();
            return redirect()->route('dashboard')->with('success', 'Pesanan F&B berhasil dikirim ke FnB. Invoice terpisah: ' . $invoiceNumber);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal membuat pesanan F&B: ' . $e->getMessage()]);
        }
    }

    public function kitchenDashboard()
    {
        $orders = FoodOrder::with(['reservation.guest', 'reservation.room', 'items.menu'])
            ->whereIn('status', ['Pending', 'Preparing', 'Delivered'])
            ->latest()
            ->get();

        $history = FoodOrder::with(['reservation.guest', 'reservation.room', 'items.menu'])
            ->where('status', 'Completed')
            ->latest()
            ->take(20)
            ->get();

        return view('fnb.kitchen', compact('orders', 'history'));
    }

    public function updateStatus(Request $request, FoodOrder $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:Pending,Preparing,Delivered,Completed',
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('success', 'Status pesanan makanan kamar ' . $order->reservation->room->room_number . ' diperbarui menjadi: ' . $validated['status']);
    }
}
