@extends('layouts.admin')

@section('title', $category->exists ? 'Edit category' : 'New category')
@section('heading', $category->exists ? 'Edit category' : 'New category')

@section('content')
    <x-admin.page-header
        :title="$category->exists ? 'Edit category' : 'New category'"
        subtitle="Categories group articles across the news section."
        :back="route('admin.categories.index')"
    />

    <form action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" class="max-w-2xl">
        @csrf
        @if ($category->exists) @method('PUT') @endif

        <div class="admin-card space-y-4 p-5 sm:p-6">
            <x-admin.text-field name="name" label="Category name" :value="$category->name" required placeholder="e.g. Announcements" />
            <x-admin.text-field name="slug" label="URL slug" :value="$category->slug" placeholder="leave-blank-to-generate" hint="Leave blank to generate automatically." />
            <x-admin.textarea-field name="description" label="Description" :value="$category->description" :rows="3" placeholder="Optional description for this category." />
            <x-admin.toggle name="is_active" label="Active" :checked="$category->is_active" description="Inactive categories are hidden from the public news filters." />
        </div>

        <div class="mt-5 flex items-center gap-2.5">
            <button type="submit" class="admin-btn-primary">
                <x-icon name="check" class="h-4 w-4" />
                {{ $category->exists ? 'Save changes' : 'Create category' }}
            </button>
            <a href="{{ route('admin.categories.index') }}" class="admin-btn-light">Cancel</a>
        </div>
    </form>
@endsection
