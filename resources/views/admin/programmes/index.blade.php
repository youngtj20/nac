@extends('layouts.admin')

@section('title', 'Programmes')
@section('heading', 'Programmes')

@section('content')
    <x-admin.page-header title="Programmes" subtitle="The flagship programmes displayed across the public website.">
        <a href="{{ route('admin.programmes.create') }}" class="admin-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            New programme
        </a>
    </x-admin.page-header>

    <div class="admin-card overflow-hidden">
        @if ($programmes->isEmpty())
            <x-admin.empty icon="layers" title="No programmes yet" text="Add your first programme to display it on the website.">
                <a href="{{ route('admin.programmes.create') }}" class="admin-btn-primary">New programme</a>
            </x-admin.empty>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px]">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="admin-th">Programme</th>
                            <th class="admin-th">Order</th>
                            <th class="admin-th">Status</th>
                            <th class="admin-th text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($programmes as $programme)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="admin-td">
                                    <div class="flex items-center gap-3">
                                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                                            <x-icon :name="$programme->icon" class="h-5 w-5" />
                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-[13px] font-medium text-slate-800">{{ $programme->title }}</p>
                                            <p class="mt-0.5 max-w-md truncate text-[10.5px] text-slate-400">{{ $programme->tagline }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="admin-td text-[12px] text-slate-500">{{ $programme->sort_order }}</td>
                                <td class="admin-td"><x-admin.status-badge :value="$programme->is_active ? 'active' : 'inactive'" /></td>
                                <td class="admin-td">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('programmes.show', $programme) }}" target="_blank" rel="noopener" class="rounded-md p-2 text-slate-400 transition hover:bg-slate-100 hover:text-brand-700" title="View">
                                            <x-icon name="eye" class="h-4 w-4" />
                                        </a>
                                        <a href="{{ route('admin.programmes.edit', $programme) }}" class="rounded-md p-2 text-slate-400 transition hover:bg-slate-100 hover:text-brand-700" title="Edit">
                                            <x-icon name="edit" class="h-4 w-4" />
                                        </a>
                                        <form action="{{ route('admin.programmes.destroy', $programme) }}" method="POST" data-confirm="Delete this programme?">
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
            <div class="border-t border-slate-200 px-5 py-4">{{ $programmes->links() }}</div>
        @endif
    </div>
@endsection
