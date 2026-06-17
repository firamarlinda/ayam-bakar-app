<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Enums\PaymentStatus;
use App\Enums\PaymentMethod;
use App\Enums\OrderStatus;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->query('year', Carbon::now()->year);

        // 1. Stats Cards (Financial Focused)
        $paidOrders = Order::where('payment_status', PaymentStatus::Paid);
        
        $totalRevenue = (float) $paidOrders->sum('total_amount');
        $totalPaidOrders = $paidOrders->count();
        $aov = $totalPaidOrders > 0 ? $totalRevenue / $totalPaidOrders : 0;
        
        // Growth calculation (this month vs last month)
        $thisMonthRevenue = (float) Order::where('payment_status', PaymentStatus::Paid)
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('total_amount');
            
        $lastMonthRevenue = (float) Order::where('payment_status', PaymentStatus::Paid)
            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->whereYear('created_at', Carbon::now()->subMonth()->year)
            ->sum('total_amount');
            
        $revenueGrowth = $lastMonthRevenue > 0 
            ? (($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100 
            : ($thisMonthRevenue > 0 ? 100 : 0);

        // 2. Chart Data (Monthly Revenue for Selected Year)
        $monthlyRevenue = Order::where('payment_status', PaymentStatus::Paid)
            ->whereYear('created_at', $year)
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total_amount) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month')
            ->toArray();
            
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = (float) ($monthlyRevenue[$i] ?? 0);
        }

        // 3. Revenue by Payment Method
        $revenueByMethod = Order::where('payment_status', PaymentStatus::Paid)
            ->select('payment_method', DB::raw('SUM(total_amount) as total'), DB::raw('COUNT(*) as count'))
            ->groupBy('payment_method')
            ->get()
            ->map(function($item) {
                // $item->payment_method sudah di-cast/accessor menjadi Enum di model Order
                $method = $item->payment_method;
                return [
                    'method' => $method ? $method->label() : 'Lainnya',
                    'total'  => (float) $item->total,
                    'count'  => (int) $item->count,
                ];
            });

        // 4. Recent Transactions (Financial Focus)
        $recentTransactions = Order::where('payment_status', PaymentStatus::Paid)
            ->latest()
            ->take(5)
            ->get();

        // 5. Top Products (Revenue Focus)
        $topProducts = OrderItem::with('menuItem')
            ->select('menu_id', DB::raw('SUM(quantity) as total_sales'), DB::raw('SUM(quantity * price_at_order) as total_revenue'))
            ->groupBy('menu_id')
            ->orderByDesc('total_revenue')
            ->take(5)
            ->get();

        return view('admin.reports', compact(
            'totalRevenue',
            'totalPaidOrders',
            'aov',
            'revenueGrowth',
            'chartData',
            'revenueByMethod',
            'recentTransactions',
            'topProducts',
            'year'
        ));
    }
}
