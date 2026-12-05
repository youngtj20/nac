@extends('layouts.admin')

@section('title', 'Navigation')
@section('heading', 'Navigation')

@section('content')
    <x-admin.page-header title="Navigation" subtitle="Manage the primary header menu, its dropdown submenus and the footer menu columns.">
        <a href="{{ route('admin.navigation.create', ['menu_id' => $menus->first()?->id]) }}" class="admin-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            Add menu item
        </a>
    </x-admin.page-header>

    <div class="mb-5 admin-card p-5 sm:p-6">
        <form action="{{ route('admin.navigation.spacing') }}" method="POST" class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            @csrf
            @method('PUT')
            <div class="max-w-xl">
                <label for="nav_item_spacing" class="admin-label">Desktop menu item spacing</label>
                <p class="mb-2 text-[11.5px] leading-relaxed text-slate-400">Adds horizontal space between top-level header items. Values from 0–8px. Spacing scales up on wider screens and stays compact at 1280px to prevent overlap.</p>
                <input id="nav_item_spacing" name="nav_item_spacing" type="number" min="0" max="8" value="{{ old('nav_item_spacing', setting('nav_item_spacing', 0)) }}" class="admin-input max-w-[140px]">
            </div>
            <button type="submit" class="admin-btn-primary shrink-0">
                <x-icon name="check" class="h-4 w-4" />
                Save spacing
            </button>
        </form>
    </div>

    <div class="space-y-5">
        @foreach ($menus as $menu)
            <div class="admin-card overflow-hidden">
                <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="font-display text-[15px] font-semibold text-slate-900">{{ $menu->name }}</h2>
                        <p class="mt-0.5 text-[12px] text-slate-400">
                            @if ($menu->location === 'primary')
                                Top-level items appear in the header. Items with children open a dropdown submenu.
                            @else
                                Top-level items become footer column headings. Their children become footer links.
                            @endif
                        </p>
                    </div>
                    <a href="{{ route('admin.navigation.create', ['menu_id' => $menu->id]) }}" class="admin-btn-light shrink-0">
                        <x-icon name="plus" class="h-4 w-4" />
                        Add item
                    </a>
                </div>

                @if ($menu->topItems->isEmpty())
                    <div class="px-5 py-10 text-center">
                        <p class="text-[13px] font-semibold text-slate-700">No items in this menu yet</p>
                        <a href="{{ route('admin.navigation.create', ['menu_id' => $menu->id]) }}" class="admin-btn-primary mt-3">Add the first item</a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="border-b border-slate-200 bg-slate-50 text-[10.5px] uppercase tracking-[0.1em] text-slate-400">
                                    <th class="px-5 py-3 font-semibold">Label</th>
                                    <th class="px-4 py-3 font-semibold">Link</th>
                                    <th class="px-4 py-3 font-semibold">Type</th>
                                    <th class="px-4 py-3 font-semibold">Order</th>
                                    <th class="px-4 py-3 font-semibold">Status</th>
                                    <th class="px-5 py-3 text-right font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($menu->topItems as $item)
                                    <tr class="bg-white">
                                        <td class="px-5 py-3.5">
                                            <p class="text-[13px] font-semibold text-slate-800">{{ $item->label }}</p>
                                            @if ($item->mobile_label)
                                                <p class="mt-0.5 text-[10.5px] text-slate-400">Mobile: {{ $item->mobile_label }}</p>
                                            @endif
                                        </td>
                                        <td class="max-w-[260px] truncate px-4 py-3.5 font-mono text-[11.5px] text-slate-500">{{ $item->url ?: '—' }}</td>
                                        <td class="px-4 py-3.5 text-[11.5px] text-slate-500">
                                            {{ $item->children->isNotEmpty() ? ($menu->location === 'footer' ? 'Footer column' : 'Dropdown') : ($item->url ? 'Link' : 'Group') }}
                                        </td>
                                        <td class="px-4 py-3.5 text-[12px] tabular-nums text-slate-500">{{ $item->sort_order }}</td>
                                        <td class="px-4 py-3.5">
                                            <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.08em] {{ $item->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                                {{ $item->is_active ? 'Active' : 'Hidden' }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-3.5">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <a href="{{ route('admin.navigation.edit', $item) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-[11.5px] font-semibold text-slate-600 transition hover:border-brand-300 hover:text-brand-700">Edit</a>
                                                <form action="{{ route('admin.navigation.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this menu item? Its child items will be moved to the top level.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-lg border border-red-200 px-3 py-1.5 text-[11.5px] font-semibold text-red-600 transition hover:bg-red-50">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @foreach ($item->children as $child)
                                        <tr class="bg-slate-50/60">
                                            <td class="px-5 py-3 pl-12">
                                                <span class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Submenu</span>
                                                <p class="mt-0.5 text-[12.5px] font-medium text-slate-700">{{ $child->label }}</p>
                                            </td>
                                            <td class="max-w-[260px] truncate px-4 py-3 font-mono text-[11px] text-slate-500">{{ $child->url ?: '—' }}</td>
                                            <td class="px-4 py-3 text-[11.5px] text-slate-500">{{ $menu->location === 'footer' ? 'Footer link' : 'Submenu link' }}</td>
                                            <td class="px-4 py-3 text-[12px] tabular-nums text-slate-500">{{ $child->sort_order }}</td>
                                            <td class="px-4 py-3">
                                                <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.08em] {{ $child->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                                    {{ $child->is_active ? 'Active' : 'Hidden' }}
                                                </span>
                                            </td>
                                            <td class="px-5 py-3">
                                                <div class="flex items-center justify-end gap-1.5">
                                                    <a href="{{ route('admin.navigation.edit', $child) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-[11px] font-semibold text-slate-600 transition hover:border-brand-300 hover:text-brand-700">Edit</a>
                                                    <form action="{{ route('admin.navigation.destroy', $child) }}" method="POST" onsubmit="return confirm('Delete this submenu item?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="rounded-lg border border-red-200 px-3 py-1.5 text-[11px] font-semibold text-red-600 transition hover:bg-red-50">Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <p class="mt-4 text-[11.5px] leading-relaxed text-slate-400">Changes apply immediately to the public website. The Primary menu controls the header and mobile menu; the Footer menu controls the footer columns.</p>
@endsection
