@extends('layouts.admin')

@section('title', 'Partners')
@section('heading', 'Partners')

@section('content')
    <x-admin.page-header title="Partners" subtitle="Institutions and organisations shown in the partners strip on the homepage.">
        <a href="{{ route('admin.partners.create') }}" class="admin-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            Add partner
        </a>
    </x-admin.page-header>

    <div class="admin-card overflow-hidden">
        @if ($partners->isEmpty())
            <x-admin.empty icon="link" title="No partners yet" text="Add partner institutions to display their names on the homepage.">
                <a href="{{ route('admin.partners.create') }}" class="admin-btn-primary">Add partner</a>
            </x-admin.empty>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px]">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="admin-th">Partner</th>
                            <th class="admin-th">Website</th>
                            <th class="admin-th">Order</th>
                            <th class="admin-th">Status</th>
                            <th class="admin-th text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($partners as $partner)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="admin-td">
                                    <div class="flex items-center gap-3">
                                        @if ($partner->logo)
                                            <img src="{{ media_url($partner->logo) }}" alt="" class="h-9 w-9 rounded-md object-contain ring-1 ring-slate-200">
                                        @else
                                            <span class="flex h-9 w-9 items-center justify-center rounded-md bg-brand-50 text-[10px] font-bold text-brand-700">{{ $partner->acronym }}</span>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="text-[13px] font-medium text-slate-800">{{ $partner->name }}</p>
                                            @if ($partner->acronym)
                                                <p class="mt-0.5 text-[10.5px] text-slate-400">{{ $partner->acronym }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="admin-td text-[11.5px] text-slate-500">{{ $partner->url ? Str::limit($partner->url, 32) : '—' }}</td>
                                <td class="admin-td text-[12px] text-slate-500">{{ $partner->sort_order }}</td>
                                <td class="admin-td"><x-admin.status-badge :value="$partner->is_active ? 'active' : 'inactive'" /></td>
                                <td class="admin-td">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.partners.edit', $partner) }}" class="rounded-md p-2 text-slate-400 transition hover:bg-slate-100 hover:text-brand-700" title="Edit">
                                            <x-icon name="edit" class="h-4 w-4" />
                                        </a>
                                        <form action="{{ route('admin.partners.destroy', $partner) }}" method="POST" data-confirm="Delete this partner?">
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
            <div class="border-t border-slate-200 px-5 py-4">{{ $partners->links() }}</div>
        @endif
    </div>
@endsection
