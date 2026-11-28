@extends('layouts.admin')

@section('title', $slider->exists ? 'Edit slide' : 'New slide')
@section('heading', $slider->exists ? 'Edit slide' : 'New slide')

@section('content')
    <x-admin.page-header
        :title="$slider->exists ? 'Edit slide' : 'New slide'"
        subtitle="Each slide appears full-width with an image background and a short message."
        :back="route('admin.sliders.index')"
    />

    <form action="{{ $slider->exists ? route('admin.sliders.update', $slider) : route('admin.sliders.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($slider->exists) @method('PUT') @endif

        <div class="grid gap-5 lg:grid-cols-3">
            <div class="space-y-5 lg:col-span-2">
                <div class="admin-card space-y-4 p-5 sm:p-6">
                    <x-admin.text-field name="eyebrow" label="Eyebrow label" :value="$slider->eyebrow" placeholder="e.g. National Addressing Programme" />
                    <x-admin.text-field name="title" label="Headline" :value="$slider->title" required placeholder="A concise, high-impact headline" />
                    <x-admin.textarea-field name="subtitle" label="Supporting text" :value="$slider->subtitle" :rows="3" placeholder="Two or three lines of supporting copy." />
                </div>

                <div class="admin-card space-y-4 p-5 sm:p-6">
                    <h2 class="font-display text-[13.5px] font-semibold text-slate-900">Calls to action</h2>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-admin.text-field name="cta_label" label="Primary button label" :value="$slider->cta_label" placeholder="Explore our programmes" />
                        <x-admin.text-field name="cta_url" label="Primary button URL" :value="$slider->cta_url" placeholder="/programmes" />
                        <x-admin.text-field name="secondary_label" label="Secondary button label" :value="$slider->secondary_label" placeholder="Look up an address" />
                        <x-admin.text-field name="secondary_url" label="Secondary button URL" :value="$slider->secondary_url" placeholder="/address-lookup" />
                    </div>
                </div>
            </div>

            <aside class="space-y-5">
                <div class="admin-card space-y-4 p-5">
                    <h2 class="font-display text-[13.5px] font-semibold text-slate-900">Display</h2>
                    <x-admin.text-field name="sort_order" label="Sort order" type="number" :value="$slider->sort_order ?? 0" min="0" />
                    <x-admin.toggle name="is_active" label="Active" :checked="$slider->is_active" description="Inactive slides are removed from the carousel." />
                </div>

                <div class="admin-card p-5">
                    <x-admin.image-field name="image" label="Background image" :current="$slider->image" hint="Recommended: 1920 x 1080px, landscape." />
                </div>

                <div class="admin-card flex flex-col gap-2.5 p-5">
                    <button type="submit" class="admin-btn-primary w-full">
                        <x-icon name="check" class="h-4 w-4" />
                        {{ $slider->exists ? 'Save changes' : 'Create slide' }}
                    </button>
                    <a href="{{ route('admin.sliders.index') }}" class="admin-btn-light w-full">Cancel</a>
                </div>
            </aside>
        </div>
    </form>
@endsection
