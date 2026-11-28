@extends('layouts.admin')

@section('title', 'Team')
@section('heading', 'Team')

@section('content')
    <x-admin.page-header title="Leadership & team" subtitle="The people displayed on the homepage and leadership page.">
        <a href="{{ route('admin.team.create') }}" class="admin-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            Add team member
        </a>
    </x-admin.page-header>

    <div class="admin-card overflow-hidden">
        @if ($members->isEmpty())
            <x-admin.empty icon="users" title="No team members yet" text="Add members of the board and management team.">
                <a href="{{ route('admin.team.create') }}" class="admin-btn-primary">Add team member</a>
            </x-admin.empty>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px]">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="admin-th">Member</th>
                            <th class="admin-th">Position</th>
                            <th class="admin-th">Order</th>
                            <th class="admin-th">Status</th>
                            <th class="admin-th text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($members as $member)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="admin-td">
                                    <div class="flex items-center gap-3">
                                        @if ($member->photo)
                                            <img src="{{ media_url($member->photo) }}" alt="" class="h-10 w-10 rounded-full object-cover">
                                        @else
                                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-800 text-[11px] font-semibold text-white">{{ initials($member->name) }}</span>
                                        @endif
                                        <div>
                                            <p class="text-[13px] font-medium text-slate-800">{{ $member->name }}</p>
                                            <p class="mt-0.5 text-[10.5px] text-slate-400">{{ $member->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="admin-td">
                                    <p class="text-[12px] text-slate-600">{{ $member->position }}</p>
                                    @if ($member->organisation)
                                        <p class="mt-0.5 text-[10.5px] text-slate-400">{{ $member->organisation }}</p>
                                    @endif
                                </td>
                                <td class="admin-td text-[12px] text-slate-500">{{ $member->sort_order }}</td>
                                <td class="admin-td"><x-admin.status-badge :value="$member->is_active ? 'active' : 'inactive'" /></td>
                                <td class="admin-td">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.team.edit', $member) }}" class="rounded-md p-2 text-slate-400 transition hover:bg-slate-100 hover:text-brand-700" title="Edit">
                                            <x-icon name="edit" class="h-4 w-4" />
                                        </a>
                                        <form action="{{ route('admin.team.destroy', $member) }}" method="POST" data-confirm="Remove this team member?">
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
            <div class="border-t border-slate-200 px-5 py-4">{{ $members->links() }}</div>
        @endif
    </div>
@endsection
