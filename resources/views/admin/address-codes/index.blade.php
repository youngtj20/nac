@extends('layouts.admin')

@section('title', 'Digital address register')
@section('heading', 'Digital address register')

@section('content')
    <x-admin.page-header title="Digital address register" subtitle="Manage the pilot records used by the public address verification lookup.">
        <a href="{{ route('admin.address-codes.create') }}" class="admin-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            New address record
        </a>
    </x-admin.page-header>

    <form action="{{ route('admin.address-codes.index') }}" method="GET" class="admin-card mb-5 flex flex-col gap-3 p-4 sm:flex-row sm:items-center">
        <div class="flex flex-1 items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 focus-within:border-brand-500">
            <x-icon name="search" class="h-4 w-4 text-slate-400" />
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search by code, area, LGA or state..." class="w-full bg-transparent text-[13px] focus:outline-none">
        </div>
        <button type="submit" class="admin-btn-primary">Search</button>
        @if (request()->filled('q'))
            <a href="{{ route('admin.address-codes.index') }}" class="text-[12px] font-medium text-slate-500 hover:text-slate-800">Clear</a>
        @endif
    </form>

    <div class="admin-card overflow-hidden">
        @if ($codes->isEmpty())
            <x-admin.empty icon="map-pin" title="No address records found" text="Add records or adjust your search.">
                <a href="{{ route('admin.address-codes.create') }}" class="admin-btn-primary">New address record</a>
            </x-admin.empty>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[820px]">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="admin-th">Digital reference</th>
                            <th class="admin-th">Location</th>
                            <th class="admin-th">LGA</th>
                            <th class="admin-th">State</th>
                            <th class="admin-th text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($codes as $code)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="admin-td">
                                    <span class="rounded-md bg-brand-50 px-2 py-1 font-mono text-[11.5px] font-semibold text-brand-800">{{ $code->code }}</span>
                                </td>
                                <td class="admin-td">
                                    <p class="text-[12.5px] font-medium text-slate-800">{{ $code->street ?: $code->area }}</p>
                                    <p class="mt-0.5 text-[10.5px] text-slate-400">{{ $code->area }}{{ $code->ward ? ' · '.$code->ward : '' }}</p>
                                </td>
                                <td class="admin-td text-[12px] text-slate-500">{{ $code->lga }}</td>
                                <td class="admin-td text-[12px] text-slate-500">{{ $code->state }}</td>
                                <td class="admin-td">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('address.lookup', ['q' => $code->code]) }}" target="_blank" rel="noopener" class="rounded-md p-2 text-slate-400 transition hover:bg-slate-100 hover:text-brand-700" title="View on website">
                                            <x-icon name="eye" class="h-4 w-4" />
                                        </a>
                                        <a href="{{ route('admin.address-codes.edit', $code) }}" class="rounded-md p-2 text-slate-400 transition hover:bg-slate-100 hover:text-brand-700" title="Edit">
                                            <x-icon name="edit" class="h-4 w-4" />
                                        </a>
                                        <form action="{{ route('admin.address-codes.destroy', $code) }}" method="POST" data-confirm="Delete this address record?">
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
            <div class="border-t border-slate-200 px-5 py-4">{{ $codes->links() }}</div>
        @endif
    </div>
@endsection
