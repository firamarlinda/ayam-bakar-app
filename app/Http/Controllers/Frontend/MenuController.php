<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * MenuController - Halaman menu publik.
 */
class MenuController extends Controller
{
    /**
     * GET /menu
     */
    public function index(Request $request): View
    {
        $query = MenuItem::orderBy('category')->orderBy('name');

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $menuItems  = $query->get();
        $byCategory = $menuItems->groupBy(fn ($item) => $item->category->value);
        $categories = ['all', 'main', 'sides', 'drinks', 'bundles'];

        $seo = (new SeoService())->set(
            title: 'Daftar Menu',
            description: 'Jelajahi lengkap semua menu andalan dari paket bundle hingga minuman. Pilih favorit Anda sekarang!',
        );

        return view('frontend.menu.index', compact('menuItems', 'byCategory', 'categories', 'seo'));
    }

    /**
     * GET /menu/{slug}
     */
    public function show(string $slug): View
    {
        $menuItem = MenuItem::withRatingStats()
            ->where('slug', $slug)
            ->firstOrFail();

        $seo = (new SeoService())->set(
            title: $menuItem->name,
            description: $menuItem->short_desc ?? $menuItem->tagline ?? 'Menu spesial dari Ayam Bakarin!',
            ogImage: $menuItem->image,
            ogType: 'product',
        );

        return view('frontend.menu.show', compact('menuItem', 'seo'));
    }

    /**
     * POST /menu/{menuItem}/add-to-cart
     */
    public function addToCart(Request $request, MenuItem $menuItem): RedirectResponse
    {
        if (! $menuItem->isInStock()) {
            return redirect()->back()
                ->with('error', "Maaf, stok {$menuItem->name} sedang habis.");
        }

        $request->validate([
            'quantity'     => ['required', 'integer', 'min:1', 'max:99'],
            'notes'        => ['nullable', 'string', 'max:1000'],
            'options_json' => ['nullable', 'string', 'max:2000'],
            'addon_price'  => ['nullable', 'integer', 'min:0'],
        ]);

        // Decode structured options
        $optionsJson = $request->input('options_json');
        $options = [];
        if ($optionsJson) {
            $decoded = json_decode($optionsJson, true);
            if (is_array($decoded)) {
                $options = $decoded;
            }
        }

        // Harga satuan = harga menu + addon (tambahan opsional berbayar)
        $addonPrice = (int) $request->input('addon_price', 0);
        $unitPrice  = (float) $menuItem->price + $addonPrice;

        $cart    = session('cart', []);
        $cartKey = $menuItem->id . '_' . md5($optionsJson ?? '');

        $cartItem = [
            'id'          => $menuItem->id,
            'name'        => $menuItem->name,
            'price'       => $unitPrice,
            'base_price'  => (float) $menuItem->price,
            'addon_price' => $addonPrice,
            'qty'         => (int) $request->quantity,
            'image'       => $menuItem->image,
            'notes'       => $request->input('notes'),
            'options'     => $options,
        ];

        // Jika ada edit_cart_key (user klik Edit dari cart), replace item lama
        $editCartKey = $request->input('edit_cart_key');
        if ($editCartKey && isset($cart[$editCartKey])) {
            unset($cart[$editCartKey]);
            $cart[$cartKey] = $cartItem;
        } elseif (isset($cart[$cartKey])) {
            $cart[$cartKey]['qty'] += (int) $request->quantity;
        } else {
            $cart[$cartKey] = $cartItem;
        }

        session(['cart' => $cart]);

        return redirect()->route('menu.index')
            ->with('success', "{$menuItem->name} berhasil ditambahkan ke keranjang!");
    }
}
