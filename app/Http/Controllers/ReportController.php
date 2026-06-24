<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\FoodOrder;
use App\Models\LaundryRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->toDateString());

        // Parse dates for queries
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        // 1. General Stats
        $totalReservations = Reservation::whereBetween('created_at', [$start, $end])->count();
        
        $roomsCount = Room::count();
        $occupiedCount = Room::where('status', 'like', 'Occupied%')->count();
        $occupancyRate = $roomsCount > 0 ? round(($occupiedCount / $roomsCount) * 100, 2) : 0;

        // 2. Revenue Breakdown from paid invoices in this range
        $paidInvoices = Invoice::where('status', 'Paid')
            ->whereBetween('updated_at', [$start, $end])
            ->pluck('id');

        $revenueBreakdown = InvoiceItem::whereIn('invoice_id', $paidInvoices)
            ->select('item_type', DB::raw('SUM(total) as total_amount'))
            ->groupBy('item_type')
            ->get()
            ->pluck('total_amount', 'item_type');

        $roomRevenue = $revenueBreakdown['room'] ?? 0;
        $extraBedRevenue = $revenueBreakdown['extra_bed'] ?? 0;
        $extraBreakfastRevenue = $revenueBreakdown['extra_breakfast'] ?? 0;
        $laundryRevenue = $revenueBreakdown['laundry_item'] ?? 0;
        $fnbRevenue = $revenueBreakdown['fnb_item'] ?? 0;
        $damageRevenue = $revenueBreakdown['damage'] ?? 0;

        $totalRevenue = $roomRevenue + $extraBedRevenue + $extraBreakfastRevenue + $laundryRevenue + $fnbRevenue + $damageRevenue;

        // 3. F&B Top Selling Items
        $topFood = InvoiceItem::whereIn('invoice_id', $paidInvoices)
            ->where('item_type', 'fnb_item')
            ->select('description', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(total) as total_sales'))
            ->groupBy('description')
            ->orderBy('total_qty', 'desc')
            ->take(5)
            ->get();

        // 4. Laundry Sales breakdown
        $topLaundry = InvoiceItem::whereIn('invoice_id', $paidInvoices)
            ->where('item_type', 'laundry_item')
            ->select('description', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(total) as total_sales'))
            ->groupBy('description')
            ->orderBy('total_qty', 'desc')
            ->take(5)
            ->get();

        // 5. Occupancy rate summary history (dummy or calculated from reservations)
        // For simplicity, we calculate occupancy based on check-ins over the period
        $occupancyHistory = Reservation::where('status', 'CheckedIn')
            ->whereBetween('checkin_date', [$start, $end])
            ->select('checkin_date', DB::raw('count(*) as count'))
            ->groupBy('checkin_date')
            ->orderBy('checkin_date')
            ->get();

        return view('reports.index', compact(
            'startDate', 'endDate',
            'totalReservations', 'occupancyRate', 'totalRevenue',
            'roomRevenue', 'extraBedRevenue', 'extraBreakfastRevenue',
            'laundryRevenue', 'fnbRevenue', 'damageRevenue',
            'topFood', 'topLaundry', 'occupancyHistory'
        ));
    }
}
