@extends('layouts.admin')

@section('title', 'My profile')
@section('heading', 'My profile')

@section('content')
    <x-admin.page-header title="My profile" subtitle="Update your account details and password." />

    <form action="{{ route('admin.profile.update') }}" method="POST" class="max-w-3xl">
        @csrf
        @method('PUT')

        <div class="admin-card space-y-4 p-5 sm:p-6">
            <h2 class="font-display text-[14px] font-semibold text-slate-900">Account details</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.text-field name="name" label="Full name" :value="$user->name" required />
                <x-admin.text-field name="email" label="Email address" type="email" :value="$user->email" required />
            </div>
            <div class="flex items-center gap-3 rounded-lg bg-slate-50 px-4 py-3 text-[11.5px] text-slate-500">
                <x-icon name="shield" class="h-4 w-4 text-brand-600" />
                <span>Role: <strong class="font-semibold text-slate-700">{{ ucfirst($user->role) }}</strong> &middot; Last sign-in: {{ $user->last_login_at?->format('d M Y, H:i') ?? 'Never' }}</span>
            </div>
        </div>

        <div class="admin-card mt-5 space-y-4 p-5 sm:p-6">
            <h2 class="font-display text-[14px] font-semibold text-slate-900">Change password</h2>
            <p class="text-[11.5px] text-slate-400">Leave these fields empty if you do not want to change your password.</p>
            <div class="grid gap-4 sm:grid-cols-3">
                <x-admin.text-field name="current_password" label="Current password" type="password" autocomplete="current-password" />
                <x-admin.text-field name="password" label="New password" type="password" hint="Minimum 8 characters." autocomplete="new-password" />
                <x-admin.text-field name="password_confirmation" label="Confirm new password" type="password" autocomplete="new-password" />
            </div>
        </div>

        <div class="mt-5 flex items-center gap-2.5">
            <button type="submit" class="admin-btn-primary">
                <x-icon name="check" class="h-4 w-4" />
                Save changes
            </button>
            <a href="{{ route('admin.dashboard') }}" class="admin-btn-light">Cancel</a>
        </div>
    </form>
@endsection
