@extends('layouts.admin')

@section('title', $area->exists ? 'Edit focus area' : 'New focus area')
@section('heading', $area->exists ? 'Edit focus area' : 'New focus area')

@section('content')
    <x-admin.page-header
        :title="$area->exists ? 'Edit focus area' : 'New focus area'"
        subtitle="Focus areas appear in the 'Why national addressing matters' section on the homepage."
        :back="route('admin.focus-areas.index')"
    />

    @php
        $iconOptions = ['alert' => 'Emergency response', 'building' => 'Urban planning', 'truck' => 'Postal and logistics', 'network' => 'Digital infrastructure', 'zap' => 'Utility services', 'trending' => 'Economic development', 'map' => 'Mapping', 'users' => 'People', 'shield' => 'Security', 'globe' => 'National coverage'];
    @endphp

    <form action="{{ $area->exists ? route('admin.focus-areas.update', $area) : route('admin.focus-areas.store') }}" method="POST" class="max-w-3xl">
        @csrf
        @if ($area->exists) @method('PUT') @endif

        <div class="admin-card space-y-4 p-5 sm:p-6">
            <x-admin.text-field name="title" label="Title" :value="$area->title" required />
            <x-admin.textarea-field name="description" label="Description" :value="$area->description" :rows="3" required />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.select-field name="icon" label="Icon" :options="$iconOptions" :selected="$area->icon" />
                <x-admin.text-field name="sort_order" label="Sort order" type="number" :value="$area->sort_order ?? 0" min="0" />
            </div>
            <x-admin.toggle name="is_active" label="Active" :checked="$area->is_active" description="Inactive focus areas are hidden from the homepage." />
        </div>

        <div class="mt-5 flex items-center gap-2.5">
            <button type="submit" class="admin-btn-primary">
                <x-icon name="check" class="h-4 w-4" />
                {{ $area->exists ? 'Save changes' : 'Create focus area' }}
            </button>
            <a href="{{ route('admin.focus-areas.index') }}" class="admin-btn-light">Cancel</a>
        </div>
    </form>
@endsection
