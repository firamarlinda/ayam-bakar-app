@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- ── Greeting bar ── --}}
<div class="mb-5 flex items-center justify-between">
    <div>
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">
            Selamat datang, {{ auth()->user()->full_name ?? auth()->user()->name }}
        </h2>
        <p class="text-sm text-gray-400 mt-0.5">{{ now()->translatedFormat('l, d F Y') }} &mdash; Berikut ringkasan operasional hari ini.</p>
    </div>
    <span class="hidden sm:inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold bg-red-50 text-red-600 border border-red-200">
        <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
        Live
    </span>
</div>

{{-- ── Stats row 1 ── --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-4">

    {{-- Total Pesanan --}}
    <div class="rounded-2xl bg-white border border-error-200 p-5 shadow-theme-xs hover:shadow-theme-md transition-shadow dark:bg-gray-800 dark:border-gray-700">
        <div class="flex items-center justify-between mb-3">
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-red-50">
                <i class="fa-solid fa-receipt text-base text-red-500"></i>
            </span>
            <span class="text-xs font-semibold text-green-600 bg-green-50 rounded-full px-2 py-0.5">
                +{{ $stats['today_orders'] }} hari ini
            </span>
        </div>
        <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ number_format($stats['total_orders']) }}</p>
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mt-0.5">Total Pesanan</p>
        <a href="{{ route('admin.orders.index') }}" class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-red-500">
            Lihat semua <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
    </div>

    {{-- Menunggu --}}
    <div class="rounded-2xl bg-white border border-yellow-200 p-5 shadow-theme-xs hover:shadow-theme-md transition-shadow dark:bg-gray-800 dark:border-gray-700">
        <div class="flex items-center justify-between mb-3">
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-yellow-50">
                <i class="fa-solid fa-clock text-base text-yellow-500"></i>
            </span>
            @if($stats['pending_orders'] > 0)
                <span class="text-xs font-semibold text-yellow-700 bg-yellow-100 rounded-full px-2 py-0.5 animate-pulse">
                    Perlu aksi
                </span>
            @endif
        </div>
        <p class="text-2xl font-bold text-yellow-600">{{ number_format($stats['pending_orders']) }}</p>
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mt-0.5">Dikonfirmasi</p>
        <a href="{{ route('admin.orders.index', ['status' => 'confirmed']) }}" class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-yellow-600">
            Proses sekarang <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
    </div>

    {{-- Revenue --}}
    <div class="rounded-2xl bg-white border border-green-200 p-5 shadow-theme-xs hover:shadow-theme-md transition-shadow dark:bg-gray-800 dark:border-gray-700">
        <div class="flex items-center justify-between mb-3">
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-green-50">
                <i class="fa-solid fa-sack-dollar text-base text-green-600"></i>
            </span>
            <span class="text-xs font-semibold text-green-600 bg-green-50 rounded-full px-2 py-0.5">
                Paid
            </span>
        </div>
        <p class="text-base font-bold text-green-600 leading-tight">
            Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}
        </p>
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mt-0.5">Total Revenue</p>
        <p class="text-xs text-gray-500 mt-1">Hari ini: <span class="font-semibold text-green-600">Rp {{ number_format($stats['today_revenue'], 0, ',', '.') }}</span></p>
        <a href="{{ route('admin.payments.index') }}" class="mt-1 inline-flex items-center gap-1 text-xs font-medium text-green-600">
            Detail <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
    </div>

    {{-- Meja Terisi --}}
    <div class="rounded-2xl bg-white border border-error-200 p-5 shadow-theme-xs hover:shadow-theme-md transition-shadow dark:bg-gray-800 dark:border-gray-700">
        <div class="flex items-center justify-between mb-3">
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-red-50">
                <i class="fa-solid fa-table-cells text-base text-red-500"></i>
            </span>
            @php $tablePercent = $stats['total_tables'] > 0 ? round(($stats['occupied_tables'] / $stats['total_tables']) * 100) : 0; @endphp
            <span class="text-xs font-semibold {{ $tablePercent >= 80 ? 'text-red-600 bg-red-50' : 'text-blue-600 bg-blue-50' }} rounded-full px-2 py-0.5">
                {{ $tablePercent }}% terisi
            </span>
        </div>
        <p class="text-2xl font-bold text-gray-800 dark:text-white">
            {{ $stats['occupied_tables'] }}<span class="text-gray-300 font-normal">/</span>{{ $stats['total_tables'] }}
        </p>
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mt-0.5">Meja Terisi</p>
        {{-- Mini progress bar --}}
        <div class="mt-2 h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
            <div class="h-full rounded-full {{ $tablePercent >= 80 ? 'bg-red-500' : 'bg-blue-500' }} transition-all"
                 style="width: {{ $tablePercent }}%"></div>
        </div>
        <a href="{{ route('admin.tables.index') }}" class="mt-1.5 inline-flex items-center gap-1 text-xs font-medium text-red-500">
            Kelola <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
    </div>

</div>

{{-- ── Stats row 2 ── --}}
<div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-6">

    {{-- Total Menu --}}
    <div class="rounded-2xl bg-white border border-error-200 p-5 shadow-theme-xs hover:shadow-theme-md transition-shadow dark:bg-gray-800 dark:border-gray-700">
        <div class="flex items-center justify-between mb-3">
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-red-50">
                <i class="fa-solid fa-utensils text-base text-red-500"></i>
            </span>
        </div>
        <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ number_format($stats['total_menu']) }}</p>
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mt-0.5">Total Menu</p>
        <a href="{{ route('admin.menu.index') }}" class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-red-500">
            Kelola <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
    </div>

    {{-- Pesanan Selesai --}}
    <div class="rounded-2xl bg-white border border-green-200 p-5 shadow-theme-xs hover:shadow-theme-md transition-shadow dark:bg-gray-800 dark:border-gray-700">
        <div class="flex items-center justify-between mb-3">
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-green-50">
                <i class="fa-solid fa-circle-check text-base text-green-600"></i>
            </span>
        </div>
        <p class="text-2xl font-bold text-green-600">{{ number_format($stats['completed_orders']) }}</p>
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mt-0.5">Pesanan Selesai</p>
        @php $completionRate = $stats['total_orders'] > 0 ? round(($stats['completed_orders'] / $stats['total_orders']) * 100) : 0; @endphp
        <p class="text-xs text-gray-500 mt-1">Completion rate: <span class="font-semibold text-green-600">{{ $completionRate }}%</span></p>
    </div>

    {{-- Revenue Bulan Ini --}}
    <div class="rounded-2xl bg-white border border-blue-200 p-5 shadow-theme-xs hover:shadow-theme-md transition-shadow dark:bg-gray-800 dark:border-gray-700">
        <div class="flex items-center justify-between mb-3">
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-blue-50">
                <i class="fa-solid fa-calendar-check text-base text-blue-600"></i>
            </span>
            <span class="text-xs font-semibold text-blue-600 bg-blue-50 rounded-full px-2 py-0.5">
                {{ now()->format('M Y') }}
            </span>
        </div>
        <p class="text-base font-bold text-blue-600 leading-tight">
            Rp {{ number_format($stats['month_revenue'], 0, ',', '.') }}
        </p>
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mt-0.5">Revenue Bulan Ini</p>
        <p class="text-xs text-gray-500 mt-1">{{ number_format($stats['total_transactions']) }} transaksi Midtrans</p>
    </div>

</div>

{{-- ── Charts Row 1: Tren Pendapatan Bulanan ── --}}
<div class="grid grid-cols-1 gap-4 mb-4">

    {{-- Line Chart: Revenue & Pesanan per Bulan --}}
    <div class="rounded-2xl bg-white border border-gray-100 shadow-theme-xs dark:bg-gray-800 dark:border-gray-700">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between px-5 py-4 border-b border-gray-100 dark:border-gray-700 gap-4">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-red-50">
                    <i class="fa-solid fa-chart-line text-xs text-red-500"></i>
                </span>
                <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Tren Pendapatan & Volume Pesanan</h3>
            </div>
            
            {{-- Month Filter --}}
            <form action="{{ route('admin.dashboard') }}" method="GET" class="flex items-center gap-2">
                <select name="month" onchange="this.form.submit()" 
                        class="text-xs rounded-lg border-gray-200 focus:ring-red-500 focus:border-red-500 py-1.5 pl-3 pr-8 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" {{ $selectedMonth == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create(null, $m)->translatedFormat('F') }}
                        </option>
                    @endforeach
                </select>
                <select name="year" onchange="this.form.submit()"
                        class="text-xs rounded-lg border-gray-200 focus:ring-red-500 focus:border-red-500 py-1.5 pl-3 pr-8 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    @foreach(range(now()->year - 2, now()->year) as $y)
                        <option value="{{ $y }}" {{ $selectedYear == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="p-5">
            <div class="flex items-center gap-4 mb-4 text-[10px] text-gray-400">
                <span class="flex items-center gap-1"><span class="w-3 h-0.5 bg-red-500 inline-block rounded"></span> Revenue</span>
                <span class="flex items-center gap-1"><span class="w-3 h-0.5 bg-blue-400 inline-block rounded"></span> Pesanan</span>
            </div>
            <canvas id="chartRevenueMonthly" height="80"></canvas>
        </div>
    </div>

</div>

{{-- ── Charts Row 2: Menu Terlaris & Jam Sibuk ── --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">

    {{-- Bar Chart: Top 5 Menu Terlaris --}}
    <div class="rounded-2xl bg-white border border-gray-100 shadow-theme-xs dark:bg-gray-800 dark:border-gray-700">
        <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-100 dark:border-gray-700">
            <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-orange-50">
                <i class="fa-solid fa-fire text-xs text-orange-500"></i>
            </span>
            <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Peringkat 5 Menu Paling Banyak Dipesan</h3>
        </div>
        <div class="p-5">
            <canvas id="chartTopMenu" height="200"></canvas>
            {{-- Ranking list --}}
            <div class="mt-4 space-y-2">
                @foreach($topMenuChart as $i => $item)
                <div class="flex items-center gap-2 text-xs">
                    <span class="w-5 h-5 rounded-full flex items-center justify-center font-bold text-white flex-shrink-0
                        {{ $i === 0 ? 'bg-yellow-400' : ($i === 1 ? 'bg-gray-400' : ($i === 2 ? 'bg-orange-400' : 'bg-gray-200 text-gray-600')) }}">
                        {{ $i + 1 }}
                    </span>
                    <span class="flex-1 truncate text-gray-700 dark:text-gray-300">{{ $item['name'] }}</span>
                    <span class="font-semibold text-gray-800 dark:text-white">{{ number_format($item['qty']) }} pcs</span>
                </div>
                @endforeach
                @if($topMenuChart->isEmpty())
                    <p class="text-xs text-gray-400 text-center py-2">Belum ada data</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Vertical Bar Chart: Jam Sibuk --}}
    <div class="rounded-2xl bg-white border border-gray-100 shadow-theme-xs dark:bg-gray-800 dark:border-gray-700">
        <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-100 dark:border-gray-700">
            <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-blue-50">
                <i class="fa-solid fa-clock-rotate-left text-xs text-blue-500"></i>
            </span>
            <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Tingkat Kesibukan Berdasarkan Jam Operasional</h3>
        </div>
        <div class="p-5">
            <canvas id="chartBusyHours" height="200"></canvas>
            <p class="mt-4 text-[10px] text-gray-400 text-center">Data menunjukkan volume pesanan yang masuk setiap jamnya.</p>
        </div>
    </div>

</div>

{{-- ── Recent Orders Table ── --}}
<div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-theme-xs dark:bg-gray-800 dark:border-gray-700">

    <div class="flex items-center justify-between px-5 py-4 sm:px-6 sm:py-5 border-b-2 border-red-500">
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-red-50">
                <i class="fa-solid fa-receipt text-xs text-red-500"></i>
            </span>
            <h3 class="text-base font-semibold text-gray-800 dark:text-white">Pesanan Terbaru <span class="inline-flex min-h-8 min-w-8 shrink-0 items-center justify-center rounded-full bg-red-50 px-2.5 text-sm font-bold leading-none text-red-500">{{ $recentOrders->count() }}</span></h3>
        </div>
        <a href="{{ route('admin.orders.index') }}"
           class="inline-flex items-center gap-1 text-sm font-medium rounded-lg px-3 py-1.5 transition-colors text-red-500 bg-red-50 hover:bg-red-100">
            Lihat semua <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
    </div>

    <div class="px-5 pb-5 pt-0 sm:px-6 sm:pb-6">
        <div class="overflow-x-auto">
            <table id="table-recent-orders" class="min-w-full">
                <colgroup>
                    <col class="w-10">
                    <col class="w-20">
                    <col class="w-36">
                    <col class="w-32">
                    <col class="w-28">
                    <col class="w-28">
                    <col class="w-32">
                    <col class="w-16">
                </colgroup>
                <thead>
                    <tr class="border-b border-gray-100 dark:border-gray-700">
                        <th class="px-3 py-2 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">No.</th>
                        <th class="px-3 py-2 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">Meja</th>
                        <th class="px-3 py-2 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">Customer</th>
                        <th class="px-3 py-2 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">Total</th>
                        <th class="px-3 py-2 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">Status</th>
                        <th class="px-3 py-2 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">Bayar</th>
                        <th class="px-3 py-2 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">Waktu</th>
                        <th class="px-3 py-2 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                    @forelse ($recentOrders as $order)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-3 py-3 text-left text-theme-xs font-medium text-gray-400">{{ $loop->iteration }}</td>
                            <td class="px-3 py-3 text-left text-theme-sm text-gray-700">
                                <span class="w-6 h-6 rounded flex items-center justify-center text-xs font-bold text-white bg-red-500">
                                    {{ $order->restaurantTable?->table_number ?? '-' }}
                                </span>
                            </td>
                            <td class="px-3 py-3 text-left text-theme-sm text-gray-700 dark:text-gray-300 max-w-[9rem] truncate">
                                {{ $order->customer_name ?? 'Anonim' }}
                            </td>
                            <td class="px-3 py-3 text-left text-theme-sm font-semibold text-gray-800 dark:text-white whitespace-nowrap">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-3 py-3 text-left">
                                @include('admin.orders._status_badge', ['status' => $order->status])
                            </td>
                            <td class="px-3 py-3 text-left">
                                @php $ps = $order->payment_status; @endphp
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-theme-xs font-medium {{ $ps?->badgeClass() }}">
                                    {{ $ps?->label() ?? '-' }}
                                </span>
                            </td>
                            <td class="px-3 py-3 text-left text-theme-xs text-gray-400 whitespace-nowrap">
                                {{ $order->created_at->diffForHumans() }}
                            </td>
                            <td class="px-3 py-3 text-left">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors"
                                   title="Detail">
                                    <i class="fa-solid fa-eye text-sm"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    <span class="text-4xl">🍽️</span>
                                    <p class="text-sm text-gray-400">Belum ada pesanan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── DataTable ──────────────────────────────────────────────────────────
    new DataTable('#table-recent-orders', {
        searchable: false,
        paging: false,
        sortable: false,
        columns: [
            { select: 0, sortable: false },
            { select: 7, sortable: false },
        ],
    });

    // ── Shared chart defaults ──────────────────────────────────────────────
    Chart.defaults.font.family = "'Outfit', sans-serif";
    Chart.defaults.font.size   = 11;
    Chart.defaults.color       = '#9CA3AF';

    const isDark = document.documentElement.classList.contains('dark');
    const gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';

    // ── Chart 1: Revenue & Pesanan (Monthly View) ─────────────────────────
    const revenueData = @json($revenueChart);
    new Chart(document.getElementById('chartRevenueMonthly'), {
        type: 'line',
        data: {
            labels: revenueData.map(d => d.date),
            datasets: [
                {
                    label: 'Revenue (Rp)',
                    data: revenueData.map(d => d.revenue),
                    borderColor: '#E63946',
                    backgroundColor: 'rgba(230,57,70,0.08)',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#E63946',
                    pointRadius: 2,
                    pointHoverRadius: 5,
                    tension: 0.3,
                    fill: true,
                    yAxisID: 'yRevenue',
                },
                {
                    label: 'Pesanan',
                    data: revenueData.map(d => d.orders),
                    borderColor: '#60A5FA',
                    backgroundColor: 'rgba(96,165,250,0.08)',
                    borderWidth: 2,
                    pointBackgroundColor: '#60A5FA',
                    pointRadius: 2,
                    pointHoverRadius: 5,
                    tension: 0.3,
                    fill: true,
                    yAxisID: 'yOrders',
                },
            ],
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ctx.datasetIndex === 0
                            ? ' Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                            : ' ' + ctx.parsed.y + ' pesanan',
                    },
                },
            },
            scales: {
                x: { grid: { display: false }, ticks: { maxRotation: 0, autoSkip: true, maxTicksLimit: 15 } },
                yRevenue: {
                    type: 'linear', position: 'left',
                    grid: { color: gridColor },
                    ticks: { callback: v => 'Rp ' + (v >= 1000000 ? (v/1000000).toFixed(1)+'jt' : (v/1000).toFixed(0)+'rb') },
                },
                yOrders: {
                    type: 'linear', position: 'right',
                    grid: { drawOnChartArea: false },
                    ticks: { stepSize: 1 },
                },
            },
        },
    });


    // ── Chart 2: Top 5 Menu (Horizontal Bar) ──────────────────────────────
    const topMenuData = @json($topMenuChart);
    if (topMenuData.length > 0) {
        new Chart(document.getElementById('chartTopMenu'), {
            type: 'bar',
            data: {
                labels: topMenuData.map(d => d.name.length > 18 ? d.name.substring(0,18)+'…' : d.name),
                datasets: [{
                    label: 'Terjual (pcs)',
                    data: topMenuData.map(d => d.qty),
                    backgroundColor: ['#E63946','#F97316','#F5B73B','#22C55E','#3B82F6'],
                    borderRadius: 6,
                    borderSkipped: false,
                }],
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => ' ' + ctx.parsed.x + ' pcs',
                        },
                    },
                },
                scales: {
                    x: { grid: { color: gridColor }, ticks: { stepSize: 1 } },
                    y: { grid: { display: false } },
                },
            },
        });
    }

    // ── Chart 4: Jam Sibuk (Vertical Bar) ─────────────────────────────────
    const busyHoursData = @json($busyHoursData);
    new Chart(document.getElementById('chartBusyHours'), {
        type: 'bar',
        data: {
            labels: busyHoursData.map(d => d.hour),
            datasets: [{
                label: 'Pesanan',
                data: busyHoursData.map(d => d.count),
                backgroundColor: '#3B82F6',
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ' ' + ctx.parsed.y + ' pesanan',
                    },
                },
            },
            scales: {
                x: { grid: { display: false } },
                y: { grid: { color: gridColor }, ticks: { stepSize: 1 } },
            },
        },
    });
});
</script>
@endpush
