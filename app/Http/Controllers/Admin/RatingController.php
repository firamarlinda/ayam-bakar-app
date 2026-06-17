<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\OrderItemRating;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * RatingController (Admin) - Analytics rating, moderasi, export.
 */
class RatingController extends Controller
{
    /**
     * Halaman analytics semua rating.
     * GET /admin/ratings
     */
    public function index(Request $request): View
    {
        $trash = $request->boolean('trash');

        $ratings = $this->filteredQuery($request)
            ->paginate(10)
            ->withQueryString();

        $topRated = $trash
            ? collect()
            : MenuItem::withRatingStats()
                ->where('rating', '>', 0)
                ->orderByDesc('rating')
                ->limit(10)
                ->get();

        $menuItems = MenuItem::orderBy('name')->get(['id', 'name']);

        $trashedCount = OrderItemRating::onlyTrashed()->count();

        return view('admin.ratings.index', compact(
            'ratings',
            'topRated',
            'menuItems',
            'trash',
            'trashedCount',
        ));
    }

    /**
     * Export CSV sesuai filter aktif.
     * GET /admin/ratings/export
     */
    public function export(Request $request): StreamedResponse
    {
        $ratings = $this->filteredQuery($request)->get();

        $filename = 'ratings-' . now()->format('Y-m-d-His') . '.csv';

        return Response::streamDownload(function () use ($ratings) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['ID', 'Tanggal', 'Menu', 'Pelanggan', 'Order ID', 'Bintang', 'Komentar']);

            foreach ($ratings as $rating) {
                fputcsv($handle, [
                    $rating->id,
                    $rating->created_at->format('Y-m-d H:i'),
                    $rating->menuItem?->name ?? 'Menu dihapus',
                    $rating->order?->customer_name ?? 'Anonim',
                    $rating->order_id,
                    $rating->rating,
                    $rating->comment ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Soft delete rating (moderasi).
     * DELETE /admin/ratings/{orderItemRating}
     */
    public function destroy(Request $request, OrderItemRating $orderItemRating): RedirectResponse
    {
        $menuId = $orderItemRating->menu_id;
        $orderItemRating->delete();
        MenuItem::find($menuId)?->updateAverageRating();

        return redirect()
            ->route('admin.ratings.index', $request->only(['menu_id', 'rating', 'date_from', 'date_to', 'search']))
            ->with('success', 'Rating berhasil dihapus.');
    }

    /**
     * Pulihkan rating dari trash.
     * PATCH /admin/ratings/{id}/restore
     */
    public function restore(int $id): RedirectResponse
    {
        $rating = OrderItemRating::onlyTrashed()->findOrFail($id);
        $rating->restore();
        MenuItem::find($rating->menu_id)?->updateAverageRating();

        return redirect()
            ->route('admin.ratings.index', ['trash' => 1])
            ->with('success', 'Rating berhasil dipulihkan.');
    }

    /**
     * Hapus permanen rating.
     * DELETE /admin/ratings/{id}/force
     */
    public function forceDelete(int $id): RedirectResponse
    {
        $rating = OrderItemRating::withTrashed()->findOrFail($id);
        $menuId = $rating->menu_id;
        $rating->forceDelete();
        MenuItem::find($menuId)?->updateAverageRating();

        return redirect()
            ->route('admin.ratings.index', ['trash' => 1])
            ->with('success', 'Rating berhasil dihapus permanen.');
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = OrderItemRating::with([
            'menuItem:id,name,image,category',
            'order:id,customer_name,created_at',
        ]);

        if ($request->boolean('trash')) {
            return $query->onlyTrashed()->orderByDesc('deleted_at');
        }

        if ($request->filled('menu_id')) {
            $query->where('menu_id', $request->integer('menu_id'));
        }

        if ($request->filled('rating')) {
            $stars = (int) $request->rating;
            if ($stars >= 1 && $stars <= 5) {
                $query->where('rating', $stars);
            }
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $term = '%' . $request->search . '%';
            $query->where(function (Builder $q) use ($term) {
                $q->where('comment', 'like', $term)
                    ->orWhereHas('order', fn (Builder $o) => $o->where('customer_name', 'like', $term));
            });
        }

        return $query->orderByDesc('created_at');
    }
}
