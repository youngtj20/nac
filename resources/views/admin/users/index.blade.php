@extends('layouts.admin')

@section('title', 'Users')
@section('heading', 'Users')

@section('content')
    <x-admin.page-header title="User accounts" subtitle="Manage who can sign in to the administration area and what they can access.">
        <a href="{{ route('admin.users.create') }}" class="admin-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            New user
        </a>
    </x-admin.page-header>

    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px]">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="admin-th">User</th>
                        <th class="admin-th">Role</th>
                        <th class="admin-th">Status</th>
                        <th class="admin-th">Last sign-in</th>
                        <th class="admin-th text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($users as $user)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="admin-td">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-800 text-[10.5px] font-semibold text-white">{{ initials($user->name) }}</span>
                                    <div>
                                        <p class="text-[13px] font-medium text-slate-800">{{ $user->name }}@if ($user->id === auth()->id()) <span class="ml-1 text-[10px] font-normal text-slate-400">(you)</span>@endif</p>
                                        <p class="mt-0.5 text-[10.5px] text-slate-400">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="admin-td"><x-admin.status-badge :value="$user->role" /></td>
                            <td class="admin-td"><x-admin.status-badge :value="$user->is_active ? 'active' : 'inactive'" /></td>
                            <td class="admin-td text-[11.5px] text-slate-500">{{ $user->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                            <td class="admin-td">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="rounded-md p-2 text-slate-400 transition hover:bg-slate-100 hover:text-brand-700" title="Edit">
                                        <x-icon name="edit" class="h-4 w-4" />
                                    </a>
                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" data-confirm="Delete this user account?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-md p-2 text-slate-400 transition hover:bg-red-50 hover:text-red-600" title="Delete">
                                                <x-icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-5 py-4">{{ $users->links() }}</div>
    </div>
@endsection
