@extends('layouts.admin')

@section('title', 'Laporan Keuangan')
@section('page-title', 'Laporan Keuangan')

@section('content')

<div class="space-y-6">

    {{-- Filter Bar --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between bg-white p-5 rounded-2xl border border-gray-100 dark:bg-gray-900 dark:border-gray-800 shadow-sm">
        <div>
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Laporan Keuangan</h2>
            <p class="text-sm text-gray-500 mt-1">Pantau performa pendapatan dan transaksi restoran.</p>
        </div>
        
        <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <div class="flex-1 sm:flex-none">
                <select name="year" onchange="this.form.submit()" 
                    class="w-full text-xs rounded-lg border border-gray-500 focus:ring-gray-500 focus:border-gray-500 py-2 pl-3 pr-8 dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                    @foreach(range(now()->year - 2, now()->year) as $y)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <button type="button" onclick="window.print()" 
                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 text-xs bg-red-500 border hover:bg-red-600 text-white font-bold px-4 py-2 rounded-lg transition-colors dark:bg-gray-800 dark:text-gray-300">
                <i class="fa-solid fa-print"></i>
                <span>Cetak</span>
            </button>
        </form>
    </div>

    {{-- Financial Stats Cards --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

        <div class="rounded-2xl border border-green-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Pendapatan</p>
                <span class="p-1.5 bg-red-50 rounded-lg"><i class="fa-solid fa-money-bill-trend-up text-green-500 text-xs"></i></span>
            </div>
            <h3 class="text-2xl font-bold text-green-600 dark:text-white">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </h3>
            <div class="mt-2 flex items-center gap-1.5">
                <span class="inline-flex items-center text-[10px] font-bold {{ $revenueGrowth >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    <i class="fa-solid {{ $revenueGrowth >= 0 ? 'fa-caret-up' : 'fa-caret-down' }}"></i>
                    {{ number_format(abs($revenueGrowth), 1) }}%
                </span>
                <span class="text-[10px] text-gray-400 font-medium">vs bulan lalu</span>
            </div>
        </div>

        <div class="rounded-2xl border border-blue-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Rata-rata Order (AOV)</p>
                <span class="p-1.5 bg-blue-50 rounded-lg"><i class="fa-solid fa-calculator text-blue-500 text-xs"></i></span>
            </div>
            <h3 class="text-2xl font-bold text-blue-500 dark:text-white">
                Rp {{ number_format($aov, 0, ',', '.') }}
            </h3>
            <p class="mt-2 text-[10px] text-gray-400 font-medium italic">Per transaksi berhasil</p>
        </div>

        <div class="rounded-2xl border border-green-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Transaksi Berhasil</p>
                <span class="p-1.5 bg-green-50 rounded-lg"><i class="fa-solid fa-circle-check text-green-500 text-xs"></i></span>
            </div>
            <h3 class="text-2xl font-bold text-green-600 dark:text-white">
                {{ number_format($totalPaidOrders, 0, ',', '.') }}
            </h3>
            <p class="mt-2 text-[10px] text-gray-400 font-medium">Total order berstatus lunas</p>
        </div>

    </div>

    {{-- Chart + Recap --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- Monthly Revenue Trend --}}
        <div class="xl:col-span-2 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-gray-800 dark:text-white">Tren Pendapatan Bulanan</h2>
                    <p class="text-[10px] text-gray-400">Menampilkan akumulasi pendapatan lunas per bulan di tahun {{ $year }}</p>
                </div>
            </div>
            <div id="revenueChart" class="h-80 w-full"></div>
        </div>

        {{-- Revenue by Payment Method --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <h2 class="mb-5 text-base font-semibold text-gray-800 dark:text-white">Rekap Metode Pembayaran</h2>
            <div class="space-y-4">
                @foreach($revenueByMethod as $item)
                <div class="p-3 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs font-bold text-gray-700 dark:text-gray-300">{{ $item['method'] }}</span>
                        <span class="text-[10px] font-medium text-gray-400">{{ $item['count'] }} transaksi</span>
                    </div>
                    <p class="text-sm font-bold text-green-600 dark:text-white">Rp {{ number_format($item['total'], 0, ',', '.') }}</p>
                </div>
                @endforeach
                @if($revenueByMethod->isEmpty())
                    <p class="text-xs text-gray-400 text-center py-10 italic">Belum ada data pembayaran</p>
                @endif
            </div>
        </div>

    </div>

    {{-- Two Column Table Row --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        {{-- Top Products by Revenue --}}
        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-800 flex items-center justify-between">
                <h2 class="font-semibold text-gray-800 dark:text-white text-sm">Produk Kontributor Terbesar</h2>
                <span class="text-[10px] text-gray-400">Berdasarkan Total Revenue</span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-800">
                    <thead class="bg-gray-50 dark:bg-gray-800/50">
                        <tr>
                            <th class="px-6 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-gray-400">Produk</th>
                            <th class="px-6 py-3 text-center text-[10px] font-bold uppercase tracking-wider text-gray-400">Unit</th>
                            <th class="px-6 py-3 text-right text-[10px] font-bold uppercase tracking-wider text-gray-400">Total Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                        @foreach($topProducts as $item)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 text-xs font-medium text-gray-700 dark:text-gray-300">{{ $item->menuItem->name }}</td>
                            <td class="px-6 py-4 text-xs text-center text-gray-500">{{ number_format($item->total_sales) }}</td>
                            <td class="px-6 py-4 text-xs font-bold text-right text-green-600 dark:text-white">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Recent Financial Transactions --}}
        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-800 flex items-center justify-between">
                <h2 class="font-semibold text-gray-800 dark:text-white text-sm">Log Transaksi Terakhir</h2>
                <a href="{{ route('admin.payments.index') }}" class="text-[10px] text-red-500 hover:underline">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-800">
                    <thead class="bg-gray-50 dark:bg-gray-800/50">
                        <tr>
                            <th class="px-6 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-gray-400">Waktu</th>
                            <th class="px-6 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-gray-400">Metode</th>
                            <th class="px-6 py-3 text-right text-[10px] font-bold uppercase tracking-wider text-gray-400">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                        @foreach($recentTransactions as $order)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 text-[10px] text-gray-500">{{ $order->created_at->format('d/m H:i') }}</td>
                            <td class="px-6 py-4">
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $order->payment_method?->badgeClass() ?? 'bg-gray-100' }}">
                                    {{ $order->payment_method?->label() ?? 'Cash' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs font-bold text-right text-green-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const isDark = document.documentElement.classList.contains('dark');
        
        const options = {
            series: [{
                name: 'Revenue',
                data: @json($chartData)
            }],
            chart: {
                height: 320,
                type: 'area',
                toolbar: { show: false },
                fontFamily: 'Outfit, sans-serif',
                background: 'transparent'
            },
            theme: { mode: isDark ? 'dark' : 'light' },
            stroke: { curve: 'smooth', width: 3, colors: ['#EF4444'] },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.3,
                    opacityTo: 0.05,
                    stops: [0, 90, 100],
                    colorStops: [
                        { offset: 0, color: "#EF4444", opacity: 0.3 },
                        { offset: 100, color: "#EF4444", opacity: 0.01 }
                    ]
                }
            },
            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                axisBorder: { show: false },
                axisTicks: { show: false },
                labels: { style: { fontSize: '10px' } }
            },
            yaxis: {
                labels: {
                    style: { fontSize: '10px' },
                    formatter: (v) => "Rp " + (v >= 1000000 ? (v/1000000).toFixed(1)+'jt' : (v/1000).toFixed(0)+'rb')
                }
            },
            tooltip: {
                y: { formatter: (v) => "Rp " + v.toLocaleString('id-ID') }
            },
            grid: {
                strokeDashArray: 4,
                borderColor: isDark ? '#374151' : '#E5E7EB'
            },
            colors: ['#EF4444']
        };

        const chart = new ApexCharts(document.querySelector("#revenueChart"), options);
        chart.render();
    });
</script>
@endpush