@extends('layouts.admin')

@section('title', $item->exists ? 'Edit menu item' : 'Add menu item')
@section('heading', $item->exists ? 'Edit menu item' : 'Add menu item')

@section('content')
    <x-admin.page-header
        :title="$item->exists ? 'Edit menu item' : 'Add menu item'"
        subtitle="Menu items appear in the website header. Items with a parent become submenu links inside that dropdown."
        :back="route('admin.navigation.index')"
    />

    <form action="{{ $item->exists ? route('admin.navigation.update', $item) : route('admin.navigation.store') }}" method="POST">
        @csrf
        @if ($item->exists) @method('PUT') @endif

        <div class="grid gap-5 lg:grid-cols-3">
            <div class="space-y-5 lg:col-span-2">
                <div class="admin-card space-y-4 p-5 sm:p-6">
                    <h2 class="font-display text-[14px] font-semibold text-slate-900">Menu item</h2>

                    <div>
                        <label for="menu_id" class="admin-label">Menu</label>
                        @if ($item->exists && $item->children()->exists())
                            <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-[12px] text-slate-500">
                                This item has child links and stays in <strong>{{ $menu->name }}</strong>.
                            </div>
                            <input type="hidden" name="menu_id" value="{{ $item->menu_id }}">
                        @else
                            <select id="menu_id" name="menu_id" class="admin-input">
                                @foreach ($menus as $menuOption)
                                    <option value="{{ $menuOption->id }}" @selected((string) old('menu_id', $item->menu_id ?? $menu->id) === (string) $menuOption->id)>{{ $menuOption->name }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>

                    <x-admin.text-field name="label" label="Label" :value="$item->label" required placeholder="e.g. About the Council" />
                    <x-admin.text-field name="mobile_label" label="Mobile label" :value="$item->mobile_label" placeholder="Optional. Uses the main label when empty." hint="Useful when the desktop label is shorter than the mobile label." />
                    <x-admin.text-field name="url" label="Link URL" :value="$item->url" placeholder="/about or https://example.com" hint="Use a path beginning with / for internal links. Leave blank for a dropdown heading." />

                    <div>
                        <label for="parent_id" class="admin-label">Parent item</label>
                        @if ($item->exists && $item->children()->exists())
                            <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-[12px] text-slate-500">
                                This item has submenu items, so it must remain a top-level menu item.
                            </div>
                            <input type="hidden" name="parent_id" value="">
                        @else
                            <select id="parent_id" name="parent_id" class="admin-input">
                                <option value="">Top level</option>
                                @foreach ($parents as $parent)
                                    <option value="{{ $parent->id }}" @selected((string) old('parent_id', $item->parent_id) === (string) $parent->id)>{{ $parent->label }}</option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-[11px] text-slate-400">Choose a top-level item to place this link inside its dropdown.</p>
                        @endif
                    </div>
                </div>

                <div class="admin-card space-y-4 p-5 sm:p-6">
                    <h2 class="font-display text-[14px] font-semibold text-slate-900">Link behaviour</h2>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="target" class="admin-label">Open in</label>
                            <select id="target" name="target" class="admin-input">
                                <option value="_self" @selected(old('target', $item->target ?: '_self') === '_self')>Same window</option>
                                <option value="_blank" @selected(old('target', $item->target) === '_blank')>New window</option>
                            </select>
                        </div>
                        <x-admin.text-field name="sort_order" label="Display order" type="number" :value="$item->sort_order ?? 0" min="0" hint="Lower numbers appear first." />
                    </div>
                </div>
            </div>

            <aside class="space-y-5">
                <div class="admin-card space-y-4 p-5">
                    <h2 class="font-display text-[14px] font-semibold text-slate-900">Publishing</h2>
                    <x-admin.toggle name="is_active" label="Show in menu" :checked="$item->is_active" />
                    <p class="text-[11.5px] leading-relaxed text-slate-400">Hidden items stay in the CMS but are removed from the public header and mobile menu.</p>
                </div>

                <div class="admin-card p-5">
                    <button type="submit" class="admin-btn-primary w-full">
                        <x-icon name="check" class="h-4 w-4" />
                        {{ $item->exists ? 'Save changes' : 'Create menu item' }}
                    </button>
                    <a href="{{ route('admin.navigation.index') }}" class="admin-btn-light mt-2.5 w-full">Cancel</a>
                </div>
            </aside>
        </div>
    </form>
@endsection
