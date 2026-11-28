@extends('layouts.admin')

@section('title', $partner->exists ? 'Edit partner' : 'Add partner')
@section('heading', $partner->exists ? 'Edit partner' : 'Add partner')

@section('content')
    <x-admin.page-header
        :title="$partner->exists ? 'Edit partner' : 'Add partner'"
        subtitle="Partners are displayed in the homepage partner strip."
        :back="route('admin.partners.index')"
    />

    <form action="{{ $partner->exists ? route('admin.partners.update', $partner) : route('admin.partners.store') }}" method="POST" enctype="multipart/form-data" class="max-w-3xl">
        @csrf
        @if ($partner->exists) @method('PUT') @endif

        <div class="admin-card space-y-4 p-5 sm:p-6">
            <x-admin.text-field name="name" label="Institution name" :value="$partner->name" required />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.text-field name="acronym" label="Acronym" :value="$partner->acronym" placeholder="e.g. NIPOST" />
                <x-admin.text-field name="sort_order" label="Sort order" type="number" :value="$partner->sort_order ?? 0" min="0" />
            </div>
            <x-admin.text-field name="url" label="Website URL" :value="$partner->url" placeholder="https://example.gov.ng" />
            <x-admin.image-field name="logo" label="Logo" :current="$partner->logo" accept="image/jpeg,image/png,image/webp" hint="Optional. If no logo is uploaded, the acronym is shown." />
            <x-admin.toggle name="is_active" label="Active" :checked="$partner->is_active" description="Inactive partners are hidden from the website." />
        </div>

        <div class="mt-5 flex items-center gap-2.5">
            <button type="submit" class="admin-btn-primary">
                <x-icon name="check" class="h-4 w-4" />
                {{ $partner->exists ? 'Save changes' : 'Add partner' }}
            </button>
            <a href="{{ route('admin.partners.index') }}" class="admin-btn-light">Cancel</a>
        </div>
    </form>
@endsection
