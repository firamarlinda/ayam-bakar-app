<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TableStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRestaurantTableRequest;
use App\Http\Requests\UpdateRestaurantTableRequest;
use App\Models\RestaurantTable;
use App\Services\QrCodeService;
use App\Services\TableQrSignatureService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * RestaurantTableController (Admin) - CRUD meja restoran + QR code.
 */
class RestaurantTableController extends Controller
{
    public function __construct(
        private readonly QrCodeService $qrCodeService,
        private readonly TableQrSignatureService $tableQrSignature,
    ) {}

    /**
     * GET /admin/tables
     */
    public function index(): View
    {
        $tables = RestaurantTable::orderBy('table_number')->get();

        $stats = collect(TableStatus::cases())
            ->mapWithKeys(fn (TableStatus $s) => [
                $s->value => $tables->filter(fn ($t) => $t->status === $s)->count(),
            ])
            ->all();

        return view('admin.tables.index', compact('tables', 'stats'));
    }

    /**
     * GET /admin/tables/create
     */
    public function create(): View
    {
        $statuses = TableStatus::cases();

        return view('admin.tables.create', compact('statuses'));
    }

    /**
     * POST /admin/tables
     */
    public function store(StoreRestaurantTableRequest $request): RedirectResponse
    {
        $table = RestaurantTable::create($request->validated());

        // Auto-generate QR code saat meja dibuat
        try {
            $this->qrCodeService->generateForTable($table);
        } catch (\Exception $e) {
            // QR gagal tidak boleh block pembuatan meja
            \Log::warning("QR generate failed for table #{$table->table_number}: " . $e->getMessage());
        }

        return redirect()->route('admin.tables.index')
            ->with('success', "Meja #{$table->table_number} berhasil ditambahkan.");
    }

    /**
     * GET /admin/tables/{restaurant_table}
     */
    public function show(RestaurantTable $restaurantTable): View
    {
        $orders = $restaurantTable->orders()
            ->with('orderItems.menuItem')
            ->orderByDesc('created_at')
            ->paginate(10);

        $orderUrl = $this->tableQrSignature->orderUrl($restaurantTable);

        return view('admin.tables.show', compact('restaurantTable', 'orders', 'orderUrl'));
    }

    /**
     * GET /admin/tables/{restaurant_table}/edit
     */
    public function edit(RestaurantTable $restaurantTable): View
    {
        $statuses = TableStatus::cases();
        $orderUrl = $this->tableQrSignature->orderUrl($restaurantTable);

        return view('admin.tables.edit', compact('restaurantTable', 'statuses', 'orderUrl'));
    }

    /**
     * PUT /admin/tables/{restaurant_table}
     */
    public function update(UpdateRestaurantTableRequest $request, RestaurantTable $restaurantTable): RedirectResponse
    {
        $restaurantTable->update($request->validated());

        return redirect()->route('admin.tables.index')
            ->with('success', "Meja #{$restaurantTable->table_number} berhasil diperbarui.");
    }

    /**
     * DELETE /admin/tables/{restaurant_table}
     */
    public function destroy(RestaurantTable $restaurantTable): RedirectResponse
    {
        $number = $restaurantTable->table_number;

        // Hapus file QR dari storage
        $this->qrCodeService->deleteForTable($restaurantTable);

        $restaurantTable->delete(); // soft delete

        return redirect()->route('admin.tables.index')
            ->with('success', "Meja #{$number} berhasil dihapus.");
    }

    /**
     * Generate / regenerate QR code untuk satu meja.
     * POST /admin/tables/{restaurant_table}/qr
     */
    public function generateQr(RestaurantTable $restaurantTable): RedirectResponse
    {
        try {
            $this->qrCodeService->generateForTable($restaurantTable);

            return redirect()->back()
                ->with('success', "QR code Meja #{$restaurantTable->table_number} berhasil digenerate.");
        } catch (\Exception $e) {
            \Log::error("QR generate error: " . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Gagal generate QR code. Pastikan storage:link sudah dijalankan.');
        }
    }

    /**
     * Generate QR code untuk semua meja sekaligus.
     * POST /admin/tables/qr/generate-all
     */
    public function generateAllQr(): RedirectResponse
    {
        try {
            $results = $this->qrCodeService->generateForAllTables();

            return redirect()->route('admin.tables.index')
                ->with('success', count($results) . ' QR code berhasil digenerate untuk semua meja.');
        } catch (\Exception $e) {
            \Log::error("QR generate all error: " . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Gagal generate QR code. Pastikan storage:link sudah dijalankan.');
        }
    }

    /**
     * Halaman print semua QR code.
     * GET /admin/tables/qr/print
     */
    public function printQr(): View
    {
        $tables = RestaurantTable::orderBy('table_number')->get();

        // Pastikan semua meja punya QR
        foreach ($tables as $table) {
            $this->qrCodeService->getOrGenerateUrl($table);
        }

        // Reload setelah generate
        $tables = RestaurantTable::orderBy('table_number')->get();

        return view('admin.tables.qr-print', compact('tables'));
    }

    /**
     * Inisialisasi 15 meja default (one-time setup).
     * POST /admin/tables/initialize
     */
    public function initialize(): RedirectResponse
    {
        $created = 0;

        for ($i = 1; $i <= 15; $i++) {
            $exists = RestaurantTable::withTrashed()
                ->where('table_number', $i)
                ->exists();

            if (! $exists) {
                $table = RestaurantTable::create([
                    'table_number' => $i,
                    'status'       => TableStatus::Available,
                ]);

                // Auto-generate QR
                try {
                    $this->qrCodeService->generateForTable($table);
                } catch (\Exception $e) {
                    \Log::warning("QR generate failed for table #{$i}: " . $e->getMessage());
                }

                $created++;
            }
        }

        return redirect()->route('admin.tables.index')
            ->with('success', "{$created} meja baru berhasil diinisialisasi.");
    }
}
