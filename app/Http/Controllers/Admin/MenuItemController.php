<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MenuCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuItemRequest;
use App\Http\Requests\UpdateMenuItemRequest;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * MenuItemController (Admin) - CRUD menu items.
 */
class MenuItemController extends Controller
{
    /**
     * GET /admin/menu
     */
    public function index(): View
    {
        $menuItems  = MenuItem::withRatingStats()
            ->orderBy('category')
            ->orderBy('name')
            ->get();
        $byCategory = $menuItems->groupBy(fn ($item) => $item->category->value);
        $categories = MenuCategory::cases();

        return view('admin.menu.index', compact('menuItems', 'byCategory', 'categories'));
    }

    /**
     * GET /admin/menu/create
     */
    public function create(): View
    {
        $categories = MenuCategory::cases();

        return view('admin.menu.create', compact('categories'));
    }

    /**
     * POST /admin/menu
     */
    public function store(StoreMenuItemRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['name']);
        }

        if ($request->hasFile('image')) {
            $data['image'] = '/storage/' . $request->file('image')->store('menu', 'public');
        }

        MenuItem::forceCreate(array_merge($data, ['rating' => 0]));

        return redirect()->route('admin.menu.index')
            ->with('success', "Menu \"{$data['name']}\" berhasil ditambahkan.");
    }

    /**
     * GET /admin/menu/{menu_item}
     */
    public function show(MenuItem $menuItem): View
    {
        $menuItem->loadCount('ratings')->load('ratings.order');

        return view('admin.menu.show', compact('menuItem'));
    }

    /**
     * GET /admin/menu/{menu_item}/edit
     */
    public function edit(MenuItem $menuItem): View
    {
        $categories = MenuCategory::cases();

        return view('admin.menu.edit', compact('menuItem', 'categories'));
    }

    /**
     * PUT /admin/menu/{menu_item}
     */
    public function update(UpdateMenuItemRequest $request, MenuItem $menuItem): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = '/storage/' . $request->file('image')->store('menu', 'public');
        }

        if (isset($data['name']) && empty($data['slug'])) {
            $newSlug = Str::slug($data['name']);
            if ($newSlug !== $menuItem->slug) {
                $data['slug'] = $this->generateUniqueSlug($data['name'], $menuItem->id);
            }
        }

        $menuItem->update($data);

        return redirect()->route('admin.menu.index')
            ->with('success', "Menu \"{$menuItem->name}\" berhasil diperbarui.");
    }

    /**
     * DELETE /admin/menu/{menu_item}
     */
    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $name = $menuItem->name;
        $menuItem->delete(); // soft delete

        return redirect()->route('admin.menu.index')
            ->with('success', "Menu \"{$name}\" berhasil dihapus.");
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    private function generateUniqueSlug(string $name, ?int $excludeId = null): string
    {
        $base  = Str::slug($name);
        $slug  = $base;
        $count = 1;

        while (
            MenuItem::where('slug', $slug)
                ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
                ->exists()
        ) {
            $slug = $base . '-' . $count++;
        }

        return $slug;
    }
}
