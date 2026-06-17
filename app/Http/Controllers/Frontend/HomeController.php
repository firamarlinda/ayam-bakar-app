<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\RestaurantTable;
use App\Services\SeoService;
use App\Services\TableQrSignatureService;
use App\Support\OrderingGate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * HomeController - Entry point pemesanan setelah scan QR (signed URL).
 */
class HomeController extends Controller
{
    public function __construct(
        private readonly TableQrSignatureService $tableQrSignature,
    ) {}

    /**
     * GET /?table=N&sig=...  → verifikasi, set session, redirect bersih
     * GET /                  → gate scan QR atau form onboarding
     */
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->filled('table') && $request->filled('sig')) {
            return $this->handleQrEntry($request);
        }

        if (! OrderingGate::isEnabled()) {
            return $this->handleDevEntry($request);
        }

        if (! OrderingGate::isTableVerified()) {
            return $this->gateView();
        }

        $table = OrderingGate::sessionTable();

        if (! $table) {
            session()->forget(['table_id', 'table_verified', 'table']);

            return $this->gateView('Sesi meja tidak valid. Silakan scan QR ulang.');
        }

        return $this->orderFormView($table);
    }

    private function handleDevEntry(Request $request): View
    {
        if ($request->filled('table')) {
            $table = RestaurantTable::where('table_number', (int) $request->query('table'))->first();

            if ($table) {
                OrderingGate::rememberTable($table);
                session([
                    'ordering_started' => false,
                    'cart'             => [],
                ]);
            }
        }

        if (! OrderingGate::hasTableInSession()) {
            $table = OrderingGate::defaultTable();

            if ($table) {
                OrderingGate::rememberTable($table);
                session([
                    'ordering_started' => false,
                ]);
            }
        }

        $table = OrderingGate::sessionTable();

        if (! $table) {
            return $this->gateView('Mode dev aktif, tetapi belum ada meja di database. Jalankan seeder meja terlebih dahulu.');
        }

        return $this->orderFormView($table, devMode: true);
    }

    private function handleQrEntry(Request $request): RedirectResponse|View
    {
        if (! OrderingGate::isEnabled()) {
            return $this->handleDevEntry($request);
        }

        $tableNumber = (int) $request->query('table');
        $signature   = (string) $request->query('sig');

        if (! $this->tableQrSignature->verify($tableNumber, $signature)) {
            return $this->gateView('Link QR tidak valid. Silakan scan ulang QR di meja Anda.');
        }

        $table = RestaurantTable::where('table_number', $tableNumber)->first();

        if (! $table) {
            return $this->gateView('Meja tidak ditemukan. Hubungi staff restoran.');
        }

        OrderingGate::rememberTable($table);
        session([
            'ordering_started' => false,
            'cart'             => [],
        ]);

        return redirect()->route('home');
    }

    private function orderFormView(RestaurantTable $table, bool $devMode = false): View
    {
        $bundles = MenuItem::where('category', 'bundles')
            ->where('stock', '>', 0) // Hanya tampilkan yang ready stock di landing
            ->orderByDesc('rating')
            ->limit(4)
            ->get();

        $featuredMenu = MenuItem::whereIn('category', ['main', 'sides'])
            ->where('stock', '>', 0) // Hanya tampilkan yang ready stock di landing
            ->orderByDesc('rating')
            ->limit(6)
            ->get();

        $seo = (new SeoService())->set(
            title: "Pesan — Meja #{$table->table_number}",
            description: 'Isi data singkat lalu mulai pesan menu favoritmu.',
        );

        return view('frontend.home', [
            'table'            => $table,
            'showOrderForm'    => true,
            'devMode'          => $devMode,
            'takeawayEnabled'  => config('ordering.takeaway_enabled'),
            'bundles'          => $bundles,
            'featuredMenu'     => $featuredMenu,
            'seo'              => $seo,
        ]);
    }

    private function gateView(?string $gateError = null): View
    {
        $seo = (new SeoService())->set(
            title: 'Scan QR Meja — Ayam Bakarin!',
            description: 'Scan QR code di meja Anda untuk memulai pemesanan.',
        );

        return view('frontend.home', [
            'table'           => null,
            'showOrderForm'   => false,
            'devMode'         => false,
            'gateError'       => $gateError ?? session('error'),
            'takeawayEnabled' => config('ordering.takeaway_enabled'),
            'bundles'         => collect(),
            'featuredMenu'    => collect(),
            'seo'             => $seo,
        ]);
    }
}
