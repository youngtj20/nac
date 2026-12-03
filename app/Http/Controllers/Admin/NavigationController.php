<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NavigationController extends Controller
{
    public function index(): View
    {
        $menu = $this->primaryMenu();

        return view('admin.navigation.index', [
            'menu' => $menu,
            'items' => $menu->topItems()->with('children')->get(),
        ]);
    }

    public function create(): View
    {
        $menu = $this->primaryMenu();

        return view('admin.navigation.form', [
            'menu' => $menu,
            'item' => new MenuItem(['target' => '_self', 'is_active' => true, 'sort_order' => ($menu->items()->max('sort_order') ?? 0) + 1]),
            'parents' => $menu->topItems()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $menu = $this->primaryMenu();
        $data = $this->validated($request);
        $data['menu_id'] = $menu->id;
        $data['parent_id'] = $this->validParent($menu, $data['parent_id'] ?? null);

        MenuItem::create($data);

        return redirect()->route('admin.navigation.index')->with('status', 'Menu item created.');
    }

    public function edit(MenuItem $navigation): View
    {
        $menu = $this->primaryMenu();
        abort_unless($navigation->menu_id === $menu->id, 404);

        return view('admin.navigation.form', [
            'menu' => $menu,
            'item' => $navigation,
            'parents' => $menu->topItems()->whereKeyNot($navigation->id)->get(),
        ]);
    }

    public function update(Request $request, MenuItem $navigation): RedirectResponse
    {
        $menu = $this->primaryMenu();
        abort_unless($navigation->menu_id === $menu->id, 404);

        $data = $this->validated($request);
        $data['parent_id'] = $this->validParent($menu, $data['parent_id'] ?? null, $navigation);

        if ($navigation->children()->exists()) {
            $data['parent_id'] = null;
        }

        $navigation->update($data);

        return redirect()->route('admin.navigation.index')->with('status', 'Menu item updated.');
    }

    public function destroy(MenuItem $navigation): RedirectResponse
    {
        $menu = $this->primaryMenu();
        abort_unless($navigation->menu_id === $menu->id, 404);

        $navigation->children()->update(['parent_id' => null]);
        $navigation->delete();

        return redirect()->route('admin.navigation.index')->with('status', 'Menu item deleted. Its child items were moved to the top level.');
    }

    private function primaryMenu(): Menu
    {
        return Menu::firstOrCreate(
            ['location' => 'primary'],
            ['name' => 'Primary navigation']
        );
    }

    private function validParent(Menu $menu, ?int $parentId, ?MenuItem $item = null): ?int
    {
        if (! $parentId) {
            return null;
        }

        $parent = MenuItem::query()
            ->where('menu_id', $menu->id)
            ->whereNull('parent_id')
            ->whereKey($parentId)
            ->first();

        if (! $parent || ($item && $parent->id === $item->id)) {
            return null;
        }

        return $parent->id;
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'mobile_label' => ['nullable', 'string', 'max:100'],
            'url' => ['nullable', 'string', 'max:255'],
            'parent_id' => ['nullable', 'integer', 'exists:menu_items,id'],
            'target' => ['required', Rule::in(['_self', '_blank'])],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['url'] = $data['url'] ?: null;
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
