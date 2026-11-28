@extends('layouts.admin')

@section('title', $image->exists ? 'Edit photo' : 'Upload photo')
@section('heading', $image->exists ? 'Edit photo' : 'Upload photo')

@section('content')
    <x-admin.page-header
        :title="$image->exists ? 'Edit photo' : 'Upload photo'"
        subtitle="Photos are grouped by album on the public gallery page."
        :back="route('admin.gallery.index')"
    />

    <form action="{{ $image->exists ? route('admin.gallery.update', $image) : route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="max-w-3xl">
        @csrf
        @if ($image->exists) @method('PUT') @endif

        <div class="admin-card space-y-4 p-5 sm:p-6">
            <x-admin.image-field name="image" label="Photo" :current="$image->image" :hint="$image->exists ? 'Leave empty to keep the current photo.' : 'Recommended size: 1600 x 1200px.'" />
            <x-admin.text-field name="title" label="Photo title" :value="$image->title" required placeholder="e.g. National Addressing Summit, Abuja" />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.text-field name="album" label="Album" :value="$image->album" required list="album-options" placeholder="e.g. Events" />
                <datalist id="album-options">
                    @foreach ($albums as $album)
                        <option value="{{ $album }}"></option>
                    @endforeach
                </datalist>
                <x-admin.text-field name="sort_order" label="Sort order" type="number" :value="$image->sort_order ?? 0" min="0" />
            </div>
            <x-admin.textarea-field name="caption" label="Caption" :value="$image->caption" :rows="3" placeholder="Optional caption describing the photograph." />
            <x-admin.toggle name="is_active" label="Active" :checked="$image->is_active" description="Inactive photos are hidden from the public gallery." />
        </div>

        <div class="mt-5 flex items-center gap-2.5">
            <button type="submit" class="admin-btn-primary">
                <x-icon name="check" class="h-4 w-4" />
                {{ $image->exists ? 'Save changes' : 'Upload photo' }}
            </button>
            <a href="{{ route('admin.gallery.index') }}" class="admin-btn-light">Cancel</a>
        </div>
    </form>
@endsection
