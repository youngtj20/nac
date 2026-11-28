@extends('layouts.admin')

@section('title', $member->exists ? 'Edit team member' : 'Add team member')
@section('heading', $member->exists ? 'Edit team member' : 'Add team member')

@section('content')
    <x-admin.page-header
        :title="$member->exists ? 'Edit team member' : 'Add team member'"
        subtitle="Team profiles appear on the leadership page and the homepage."
        :back="route('admin.team.index')"
    />

    <form action="{{ $member->exists ? route('admin.team.update', $member) : route('admin.team.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($member->exists) @method('PUT') @endif

        <div class="grid gap-5 lg:grid-cols-3">
            <div class="space-y-5 lg:col-span-2">
                <div class="admin-card space-y-4 p-5 sm:p-6">
                    <x-admin.text-field name="name" label="Full name" :value="$member->name" required />
                    <x-admin.text-field name="position" label="Position / designation" :value="$member->position" required placeholder="e.g. Director, Standards and Guidelines" />
                    <x-admin.text-field name="organisation" label="Representing institution" :value="$member->organisation" placeholder="e.g. Federal Ministry of Communications" />
                    <x-admin.textarea-field name="bio" label="Biography" :value="$member->bio" :rows="5" placeholder="A short professional biography." />
                </div>
            </div>

            <aside class="space-y-5">
                <div class="admin-card space-y-4 p-5">
                    <x-admin.text-field name="email" label="Email address" type="email" :value="$member->email" />
                    <x-admin.text-field name="linkedin" label="LinkedIn URL" :value="$member->linkedin" placeholder="https://linkedin.com/in/..." />
                    <x-admin.text-field name="sort_order" label="Sort order" type="number" :value="$member->sort_order ?? 0" min="0" />
                    <x-admin.toggle name="is_active" label="Active" :checked="$member->is_active" description="Inactive members are hidden from the public website." />
                </div>

                <div class="admin-card p-5">
                    <x-admin.image-field name="photo" label="Profile photo" :current="$member->photo" hint="Square image recommended. If empty, initials are shown." />
                </div>

                <div class="admin-card flex flex-col gap-2.5 p-5">
                    <button type="submit" class="admin-btn-primary w-full">
                        <x-icon name="check" class="h-4 w-4" />
                        {{ $member->exists ? 'Save changes' : 'Add member' }}
                    </button>
                    <a href="{{ route('admin.team.index') }}" class="admin-btn-light w-full">Cancel</a>
                </div>
            </aside>
        </div>
    </form>
@endsection
