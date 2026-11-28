@extends('layouts.admin')

@section('title', $user->exists ? 'Edit user' : 'New user')
@section('heading', $user->exists ? 'Edit user' : 'New user')

@section('content')
    <x-admin.page-header
        :title="$user->exists ? 'Edit user account' : 'New user account'"
        subtitle="Administrators can manage everything; editors can manage content but not users or settings."
        :back="route('admin.users.index')"
    />

    <form action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST" class="max-w-3xl">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        <div class="admin-card space-y-4 p-5 sm:p-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.text-field name="name" label="Full name" :value="$user->name" required />
                <x-admin.text-field name="email" label="Email address" type="email" :value="$user->email" required />
                <x-admin.select-field name="role" label="Role" :options="['editor' => 'Editor', 'admin' => 'Administrator']" :selected="$user->role" required />
                <x-admin.text-field name="password" label="Password" type="password" :required="! $user->exists" :hint="$user->exists ? 'Leave blank to keep the current password.' : 'Minimum 8 characters.'" autocomplete="new-password" />
                <x-admin.text-field name="password_confirmation" label="Confirm password" type="password" :required="! $user->exists" autocomplete="new-password" />
            </div>
            <x-admin.toggle name="is_active" label="Account active" :checked="$user->is_active" description="Inactive accounts cannot sign in." />
            @if ($user->exists && $user->id === auth()->id())
                <p class="rounded-lg bg-amber-50 px-4 py-3 text-[11.5px] leading-relaxed text-amber-800">You are editing your own account. You cannot remove your own administrator access or deactivate yourself.</p>
            @endif
        </div>

        <div class="mt-5 flex items-center gap-2.5">
            <button type="submit" class="admin-btn-primary">
                <x-icon name="check" class="h-4 w-4" />
                {{ $user->exists ? 'Save changes' : 'Create account' }}
            </button>
            <a href="{{ route('admin.users.index') }}" class="admin-btn-light">Cancel</a>
        </div>
    </form>
@endsection
