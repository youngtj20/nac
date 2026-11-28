@extends('layouts.admin')

@section('title', $programme->exists ? 'Edit programme' : 'New programme')
@section('heading', $programme->exists ? 'Edit programme' : 'New programme')

@section('content')
    <x-admin.page-header
        :title="$programme->exists ? 'Edit programme' : 'New programme'"
        subtitle="Programmes appear in the homepage grid, the programmes index and the navigation."
        :back="route('admin.programmes.index')"
    />

    @php
        $iconOptions = [
            'map-pin' => 'Map pin', 'database' => 'Database', 'network' => 'Network', 'check-badge' => 'Verification',
            'building' => 'Building', 'megaphone' => 'Megaphone', 'layers' => 'Layers', 'shield' => 'Shield',
            'globe' => 'Globe', 'map' => 'Map', 'users' => 'People', 'target' => 'Target', 'book' => 'Book',
            'briefcase' => 'Briefcase', 'compass' => 'Compass', 'document' => 'Document', 'home' => 'Home',
            'mail-open' => 'Postal', 'truck' => 'Logistics', 'zap' => 'Utilities',
        ];
    @endphp

    <form action="{{ $programme->exists ? route('admin.programmes.update', $programme) : route('admin.programmes.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($programme->exists) @method('PUT') @endif

        <div class="grid gap-5 lg:grid-cols-3">
            <div class="space-y-5 lg:col-span-2">
                <div class="admin-card space-y-4 p-5 sm:p-6">
                    <x-admin.text-field name="title" label="Programme title" :value="$programme->title" required />
                    <x-admin.text-field name="slug" label="URL slug" :value="$programme->slug" placeholder="leave-blank-to-generate" hint="Leave blank to generate automatically." />
                    <x-admin.text-field name="tagline" label="Tagline" :value="$programme->tagline" placeholder="A short line shown above the title." />
                    <x-admin.textarea-field name="summary" label="Summary" :value="$programme->summary" :rows="3" hint="Displayed on programme cards. Keep it concise." />
                    <x-admin.editor name="body" label="Programme content" :value="$programme->body" />
                </div>
            </div>

            <aside class="space-y-5">
                <div class="admin-card space-y-4 p-5">
                    <h2 class="font-display text-[13.5px] font-semibold text-slate-900">Display</h2>
                    <x-admin.select-field name="icon" label="Icon" :options="$iconOptions" :selected="$programme->icon" />
                    <x-admin.text-field name="sort_order" label="Sort order" type="number" :value="$programme->sort_order ?? 0" min="0" />
                    <x-admin.toggle name="is_active" label="Active" :checked="$programme->is_active" description="Inactive programmes are hidden from the public website." />
                </div>

                <div class="admin-card p-5">
                    <x-admin.image-field name="image" label="Programme image" :current="$programme->image" hint="Recommended size: 1600 x 800px." />
                </div>

                <div class="admin-card flex flex-col gap-2.5 p-5">
                    <button type="submit" class="admin-btn-primary w-full">
                        <x-icon name="check" class="h-4 w-4" />
                        {{ $programme->exists ? 'Save changes' : 'Create programme' }}
                    </button>
                    <a href="{{ route('admin.programmes.index') }}" class="admin-btn-light w-full">Cancel</a>
                </div>
            </aside>
        </div>
    </form>
@endsection
