<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MenuCategory;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\PaymentMethod;
use App\Enums\TableStatus;
use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentTransaction;
use App\Models\RestaurantTable;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * DashboardController - Admin dashboard.
 */
class DashboardController extends Controller
{
    /**
     * GET /admin
     */
    public function index(\Illuminate\Http\Request $request): View
    {
        // Filter bulan & tahun
        $selectedMonth = $request->query('month', now()->month);
        $selectedYear  = $request->query('year', now()->year);

        // ── Stats cards ──────────────────────────────────────────────────────
        $stats = [
            'total_orders'       => Order::count(),
            'pending_orders'     => Order::where('status', OrderStatus::Confirmed)->count(),
            'total_revenue'      => Order::where('payment_status', PaymentStatus::Paid)->sum('total_amount'),
            'occupied_tables'    => RestaurantTable::where('status', TableStatus::Occupied)->count(),
            'total_tables'       => RestaurantTable::count(),
            'total_menu'         => MenuItem::count(),
            'total_transactions' => PaymentTransaction::count(),
            // Revenue hari ini
            'today_revenue'      => Order::where('payment_status', PaymentStatus::Paid)
                ->whereDate('created_at', today())
                ->sum('total_amount'),
            // Revenue bulan ini
            'month_revenue'      => Order::where('payment_status', PaymentStatus::Paid)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('total_amount'),
            // Pesanan hari ini
            'today_orders'       => Order::whereDate('created_at', today())->count(),
            // Pesanan selesai
            'completed_orders'   => Order::where('status', OrderStatus::Completed)->count(),
        ];

        // ── Chart 1: Revenue per hari di bulan terpilih ──────────────────────
        $daysInMonth = \Carbon\Carbon::create($selectedYear, $selectedMonth)->daysInMonth;
        
        $revenueChart = collect(range(1, $daysInMonth))->map(function ($day) use ($selectedMonth, $selectedYear) {
            $date = \Carbon\Carbon::create($selectedYear, $selectedMonth, $day);
            return [
                'date'    => $date->format('d M'),
                'revenue' => (float) Order::where('payment_status', PaymentStatus::Paid)
                    ->whereDate('created_at', $date->toDateString())
                    ->sum('total_amount'),
                'orders'  => Order::whereDate('created_at', $date->toDateString())->count(),
            ];
        });

        // ── Chart 2: Top 5 menu terlaris (bar chart) ─────────────────────────
        $topMenuChart = OrderItem::select('menu_id', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(quantity * price_at_order) as total_revenue'))
            ->with('menuItem:id,name,category')
            ->groupBy('menu_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get()
            ->map(fn ($item) => [
                'name'    => $item->menuItem?->name ?? 'Menu Dihapus',
                'qty'     => (int) $item->total_qty,
                'revenue' => (float) $item->total_revenue,
            ]);

        // ── Chart 3: Jam Sibuk (Busy Hours) ──────────────────────────────────
        // Distribusi pesanan berdasarkan jam (0-23)
        $busyHoursChart = Order::select(DB::raw('HOUR(created_at) as hour'), DB::raw('count(*) as count'))
            ->groupBy('hour')
            ->orderBy('hour')
            ->get()
            ->pluck('count', 'hour')
            ->all();

        // Pastikan semua jam (0-23) ada datanya
        $busyHoursData = [];
        for ($i = 0; $i < 24; $i++) {
            $busyHoursData[] = [
                'hour'  => sprintf('%02d:00', $i),
                'count' => $busyHoursChart[$i] ?? 0,
            ];
        }

        // ── Recent orders ─────────────────────────────────────────────────────
        $recentOrders = Order::with(['restaurantTable', 'orderItems'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentOrders',
            'revenueChart',
            'topMenuChart',
            'busyHoursData',
            'selectedMonth',
            'selectedYear',
        ));
    }
}
