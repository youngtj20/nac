@extends('layouts.admin')

@section('title', 'Members')
@section('heading', 'Members')

@section('content')
    <x-admin.page-header title="Leadership & Council members" subtitle="Upload photos and manage profiles for the leadership page and the public Council Members page.">
        <a href="{{ route('admin.team.create', ['group' => 'council']) }}" class="admin-btn-light">
            <x-icon name="plus" class="h-4 w-4" />
            Add council member
        </a>
        <a href="{{ route('admin.team.create', ['group' => 'leadership']) }}" class="admin-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            Add leadership profile
        </a>
    </x-admin.page-header>

    <div class="mb-5 admin-card p-5">
        <form action="{{ route('admin.team.card-size') }}" method="POST" class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            @csrf
            @method('PUT')
            <div class="max-w-xl">
                <label for="council_card_size" class="admin-label">Council member card size</label>
                <p class="mb-2 text-[11.5px] leading-relaxed text-slate-400">Controls the public Council Members page. Smaller cards show more members per row without changing the uploaded photos.</p>
                <select id="council_card_size" name="council_card_size" class="admin-input max-w-[220px]">
                    <option value="compact" @selected(setting('council_card_size', 'standard') === 'compact')>Compact — 4 per row</option>
                    <option value="standard" @selected(setting('council_card_size', 'standard') === 'standard')>Standard — 3 per row</option>
                    <option value="large" @selected(setting('council_card_size', 'standard') === 'large')>Large — 2 per row</option>
                </select>
            </div>
            <button type="submit" class="admin-btn-primary shrink-0">
                <x-icon name="check" class="h-4 w-4" />
                Save card size
            </button>
        </form>
    </div>

    <div class="mb-5 flex flex-wrap gap-2">
        <a href="{{ route('admin.team.index') }}" class="rounded-full border px-4 py-2 text-[12px] font-semibold transition {{ ! $group ? 'border-brand-700 bg-brand-700 text-white' : 'border-slate-200 bg-white text-slate-500 hover:border-brand-300 hover:text-brand-700' }}">All members</a>
        <a href="{{ route('admin.team.index', ['group' => 'leadership']) }}" class="rounded-full border px-4 py-2 text-[12px] font-semibold transition {{ $group === 'leadership' ? 'border-brand-700 bg-brand-700 text-white' : 'border-slate-200 bg-white text-slate-500 hover:border-brand-300 hover:text-brand-700' }}">Leadership &amp; Secretariat</a>
        <a href="{{ route('admin.team.index', ['group' => 'council']) }}" class="rounded-full border px-4 py-2 text-[12px] font-semibold transition {{ $group === 'council' ? 'border-brand-700 bg-brand-700 text-white' : 'border-slate-200 bg-white text-slate-500 hover:border-brand-300 hover:text-brand-700' }}">Council members</a>
        <a href="{{ route('council-members.index') }}" target="_blank" rel="noopener" class="ml-auto inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-4 py-2 text-[12px] font-semibold text-brand-700 transition hover:border-brand-300 hover:bg-brand-50">
            View Council members page
            <x-icon name="external" class="h-3.5 w-3.5" />
        </a>
    </div>

    <div class="admin-card overflow-hidden">
        @if ($members->isEmpty())
            <x-admin.empty icon="users" title="No members yet" text="Add leadership profiles or Council members, including their photos.">
                <a href="{{ route('admin.team.create', ['group' => 'council']) }}" class="admin-btn-primary">Add council member</a>
            </x-admin.empty>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[880px]">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="admin-th">Member</th>
                            <th class="admin-th">Group</th>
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
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.08em] {{ $member->member_group === 'council' ? 'bg-brand-50 text-brand-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $member->member_group === 'council' ? 'Council' : 'Leadership' }}
                                    </span>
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
