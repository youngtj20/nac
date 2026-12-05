<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NavigationController extends Controller
{
    public function index(): View
    {
        return view('admin.navigation.index', [
            'menus' => Menu::query()->with(['topItems.children'])->orderBy('id')->get(),
        ]);
    }

    public function updateSpacing(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nav_item_spacing' => ['required', 'integer', 'min:0', 'max:15'],
        ]);

        Setting::updateOrCreate(
            ['key' => 'nav_item_spacing'],
            ['value' => (string) $data['nav_item_spacing'], 'group' => 'general']
        );

        return redirect()->route('admin.navigation.index')->with('status', 'Menu item spacing updated.');
    }

    public function create(Request $request): View
    {
        $menus = Menu::query()->orderBy('id')->get();
        $menu = $menus->firstWhere('id', (int) $request->query('menu_id')) ?? $menus->first();

        abort_unless($menu, 404);

        return view('admin.navigation.form', [
            'menus' => $menus,
            'menu' => $menu,
            'item' => new MenuItem([
                'menu_id' => $menu->id,
                'target' => '_self',
                'is_active' => true,
                'sort_order' => ($menu->items()->max('sort_order') ?? 0) + 1,
            ]),
            'parents' => $this->parents($menu),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $menu = Menu::findOrFail($data['menu_id']);
        $data['parent_id'] = $this->validParent($menu, $data['parent_id'] ?? null);

        MenuItem::create($data);

        return redirect()->route('admin.navigation.index')->with('status', 'Menu item created.');
    }

    public function edit(MenuItem $navigation): View
    {
        return view('admin.navigation.form', [
            'menus' => Menu::query()->orderBy('id')->get(),
            'menu' => $navigation->menu,
            'item' => $navigation,
            'parents' => $this->parents($navigation->menu, $navigation),
        ]);
    }

    public function update(Request $request, MenuItem $navigation): RedirectResponse
    {
        $data = $this->validated($request);
        $menu = Menu::findOrFail($data['menu_id']);
        $data['parent_id'] = $this->validParent($menu, $data['parent_id'] ?? null, $navigation);

        if ($navigation->children()->exists() && $data['parent_id'] !== null) {
            $data['parent_id'] = null;
        }

        $navigation->update($data);

        return redirect()->route('admin.navigation.index')->with('status', 'Menu item updated.');
    }

    public function destroy(MenuItem $navigation): RedirectResponse
    {
        $navigation->children()->update(['parent_id' => null]);
        $navigation->delete();

        return redirect()->route('admin.navigation.index')->with('status', 'Menu item deleted. Its child items were moved to the top level.');
    }

    private function parents(Menu $menu, ?MenuItem $item = null)
    {
        return $menu->topItems()
            ->when($item, fn ($query) => $query->whereKeyNot($item->id))
            ->get();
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
            'menu_id' => ['required', 'integer', 'exists:menus,id'],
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
