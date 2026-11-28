@extends('layouts.admin')

@section('title', 'States & LGAs')
@section('heading', 'States & LGAs')

@section('content')
    <x-admin.page-header title="States and LGAs" subtitle="Implementation profiles for the 36 states and the Federal Capital Territory.">
        <a href="{{ route('admin.states.create') }}" class="admin-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            New state profile
        </a>
    </x-admin.page-header>

    <div class="admin-card overflow-hidden">
        @if ($states->isEmpty())
            <x-admin.empty icon="map" title="No state profiles yet" text="Add the first state profile.">
                <a href="{{ route('admin.states.create') }}" class="admin-btn-primary">New state profile</a>
            </x-admin.empty>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px]">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="admin-th">State</th>
                            <th class="admin-th">Zone</th>
                            <th class="admin-th">LGAs</th>
                            <th class="admin-th">Committee</th>
                            <th class="admin-th">Status</th>
                            <th class="admin-th text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($states as $state)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="admin-td">
                                    <div class="flex items-center gap-3">
                                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 font-mono text-[10px] font-bold text-brand-800">{{ $state->code }}</span>
                                        <div>
                                            <p class="text-[13px] font-medium text-slate-800">{{ $state->name }}</p>
                                            <p class="mt-0.5 text-[10.5px] text-slate-400">{{ $state->capital }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="admin-td text-[12px] text-slate-500">{{ $state->zone }}</td>
                                <td class="admin-td text-[12px] text-slate-500">
                                    {{ $state->lgas_total }}
                                    @if ($state->lgas_participating !== null)
                                        <span class="text-slate-400">/ {{ $state->lgas_participating }} participating</span>
                                    @endif
                                </td>
                                <td class="admin-td text-[11.5px] text-slate-500">{{ $state->committee_status }}</td>
                                <td class="admin-td"><x-state-status :state="$state" /></td>
                                <td class="admin-td">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('states.show', $state) }}" target="_blank" rel="noopener" class="rounded-md p-2 text-slate-400 transition hover:bg-slate-100 hover:text-brand-700" title="View profile">
                                            <x-icon name="eye" class="h-4 w-4" />
                                        </a>
                                        <a href="{{ route('admin.states.edit', $state) }}" class="rounded-md p-2 text-slate-400 transition hover:bg-slate-100 hover:text-brand-700" title="Edit">
                                            <x-icon name="edit" class="h-4 w-4" />
                                        </a>
                                        <form action="{{ route('admin.states.destroy', $state) }}" method="POST" data-confirm="Delete this state profile?">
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
            <div class="border-t border-slate-200 px-5 py-4">{{ $states->links() }}</div>
        @endif
    </div>
@endsection
