@extends('layouts.admin')

@section('title', $page->exists ? 'Edit page' : 'New page')
@section('heading', $page->exists ? 'Edit page' : 'New page')

@section('content')
    <x-admin.page-header
        :title="$page->exists ? 'Edit page' : 'New page'"
        subtitle="Pages are standalone sections of the public website."
        :back="route('admin.pages.index')"
    />

    <form action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($page->exists) @method('PUT') @endif

        <div class="grid gap-5 lg:grid-cols-3">
            <div class="space-y-5 lg:col-span-2">
                <div class="admin-card space-y-4 p-5 sm:p-6">
                    <x-admin.text-field name="title" label="Page title" :value="$page->title" required placeholder="e.g. Our Mandate" />
                    <x-admin.text-field name="slug" label="URL slug" :value="$page->slug" placeholder="leave-blank-to-generate" hint="Leave blank to generate automatically." />
                    <x-admin.text-field name="subtitle" label="Subtitle" :value="$page->subtitle" placeholder="Shown beneath the page title in the header." />
                    <x-admin.textarea-field name="excerpt" label="Short summary" :value="$page->excerpt" :rows="2" placeholder="Used in search results and listings." />
                    <x-admin.editor name="body" label="Page content" :value="$page->body" />
                </div>

                <div class="admin-card space-y-4 p-5 sm:p-6">
                    <h2 class="font-display text-[13.5px] font-semibold text-slate-900">Search engine listing</h2>
                    <x-admin.text-field name="meta_title" label="Meta title" :value="$page->meta_title" hint="Defaults to the page title when empty." />
                    <x-admin.textarea-field name="meta_description" label="Meta description" :value="$page->meta_description" :rows="2" hint="Recommended length: under 160 characters." />
                </div>
            </div>

            <aside class="space-y-5">
                <div class="admin-card space-y-4 p-5">
                    <h2 class="font-display text-[13.5px] font-semibold text-slate-900">Publishing</h2>
                    <x-admin.select-field name="status" label="Status" :options="['draft' => 'Draft', 'published' => 'Published']" :selected="$page->status" required />
                    <x-admin.select-field name="template" label="Template" :options="['default' => 'Default page', 'wide' => 'Wide content']" :selected="$page->template ?: 'default'" />
                    <x-admin.text-field name="nav_order" label="Navigation order" type="number" :value="$page->nav_order ?? 0" min="0" />
                    <x-admin.toggle name="show_in_nav" label="Show in main menu" :checked="$page->show_in_nav" />
                    <x-admin.toggle name="show_in_footer" label="Show in footer" :checked="$page->show_in_footer" />
                </div>

                <div class="admin-card p-5">
                    <x-admin.image-field name="featured_image" label="Header image" :current="$page->featured_image" hint="Used as the banner image on this page." />
                </div>

                <div class="admin-card flex flex-col gap-2.5 p-5">
                    <button type="submit" class="admin-btn-primary w-full">
                        <x-icon name="check" class="h-4 w-4" />
                        {{ $page->exists ? 'Save changes' : 'Create page' }}
                    </button>
                    <a href="{{ route('admin.pages.index') }}" class="admin-btn-light w-full">Cancel</a>
                    @if ($page->exists && $page->status === 'published')
                        <a href="{{ route('page.show', $page->slug) }}" target="_blank" rel="noopener" class="mt-1 text-center text-[11.5px] font-medium text-slate-400 hover:text-brand-700">View page on website</a>
                    @endif
                </div>
            </aside>
        </div>
    </form>
@endsection
