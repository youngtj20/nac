@extends('layouts.admin')

@section('title', 'Focus areas')
@section('heading', 'Focus areas')

@section('content')
    <x-admin.page-header title="Why addressing matters" subtitle="The six focus areas displayed on the homepage and used to explain the value of the National Addressing System.">
        <a href="{{ route('admin.focus-areas.create') }}" class="admin-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            New focus area
        </a>
    </x-admin.page-header>

    @php
        $iconOptions = ['alert' => 'Alert', 'building' => 'Building', 'truck' => 'Truck', 'network' => 'Network', 'zap' => 'Energy', 'trending' => 'Trending', 'map' => 'Map', 'users' => 'People', 'shield' => 'Shield', 'globe' => 'Globe'];
    @endphp

    <div class="admin-card overflow-hidden">
        @if ($areas->isEmpty())
            <x-admin.empty icon="target" title="No focus areas yet" text="Add the first focus area for the homepage.">
                <a href="{{ route('admin.focus-areas.create') }}" class="admin-btn-primary">New focus area</a>
            </x-admin.empty>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px]">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="admin-th">Focus area</th>
                            <th class="admin-th">Order</th>
                            <th class="admin-th">Status</th>
                            <th class="admin-th text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($areas as $area)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="admin-td">
                                    <div class="flex items-center gap-3">
                                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                                            <x-icon :name="$area->icon" class="h-4 w-4" />
                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-[13px] font-medium text-slate-800">{{ $area->title }}</p>
                                            <p class="mt-0.5 max-w-md truncate text-[11px] text-slate-400">{{ $area->description }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="admin-td text-[12px] text-slate-500">{{ $area->sort_order }}</td>
                                <td class="admin-td"><x-admin.status-badge :value="$area->is_active ? 'active' : 'inactive'" /></td>
                                <td class="admin-td">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.focus-areas.edit', $area) }}" class="rounded-md p-2 text-slate-400 transition hover:bg-slate-100 hover:text-brand-700" title="Edit">
                                            <x-icon name="edit" class="h-4 w-4" />
                                        </a>
                                        <form action="{{ route('admin.focus-areas.destroy', $area) }}" method="POST" data-confirm="Delete this focus area?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-md p-2 text-slate-400 transition hover:bg-red-50 hover:text-red-600" title="Delete">
                                                <x-icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-200 px-5 py-4">{{ $areas->links() }}</div>
        @endif
    </div>
@endsection
