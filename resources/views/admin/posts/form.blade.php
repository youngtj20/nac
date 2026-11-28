@extends('layouts.admin')

@section('title', $post->exists ? 'Edit article' : 'New article')
@section('heading', $post->exists ? 'Edit article' : 'New article')

@section('content')
    <x-admin.page-header
        :title="$post->exists ? 'Edit article' : 'New article'"
        subtitle="Write and publish news, press releases and programme updates."
        :back="route('admin.posts.index')"
    />

    <form action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($post->exists) @method('PUT') @endif

        <div class="grid gap-5 lg:grid-cols-3">
            <div class="space-y-5 lg:col-span-2">
                <div class="admin-card space-y-4 p-5 sm:p-6">
                    <x-admin.text-field name="title" label="Title" :value="$post->title" required placeholder="Enter a clear, descriptive headline" />
                    <x-admin.text-field name="slug" label="URL slug" :value="$post->slug" placeholder="leave-blank-to-generate" hint="Leave blank to generate automatically from the title." />
                    <x-admin.textarea-field name="excerpt" label="Summary" :value="$post->excerpt" :rows="3" placeholder="A short summary shown on listings and previews." hint="Keep it under 300 characters for best results." />
                    <x-admin.editor name="body" label="Article content" :value="$post->body" required />
                </div>
            </div>

            <aside class="space-y-5">
                <div class="admin-card space-y-4 p-5">
                    <h2 class="font-display text-[13.5px] font-semibold text-slate-900">Publishing</h2>
                    <x-admin.select-field name="status" label="Status" :options="['draft' => 'Draft', 'published' => 'Published']" :selected="$post->status" required />
                    <x-admin.select-field name="category_id" label="Category" :options="$categories->pluck('name', 'id')->toArray()" :selected="$post->category_id" placeholder="Uncategorised" />
                    <x-admin.text-field name="published_at" label="Publish date" type="datetime-local" :value="$post->published_at?->format('Y-m-d\TH:i')" hint="Defaults to now when published." />
                    <x-admin.toggle name="is_featured" label="Feature on homepage" :checked="$post->is_featured" description="Featured articles appear in the homepage news section." />
                </div>

                <div class="admin-card p-5">
                    <x-admin.image-field name="featured_image" label="Featured image" :current="$post->featured_image" hint="Recommended size: 1600 x 900px. JPG, PNG or WebP." />
                </div>

                <div class="admin-card flex flex-col gap-2.5 p-5">
                    <button type="submit" class="admin-btn-primary w-full">
                        <x-icon name="check" class="h-4 w-4" />
                        {{ $post->exists ? 'Save changes' : 'Create article' }}
                    </button>
                    <a href="{{ route('admin.posts.index') }}" class="admin-btn-light w-full">Cancel</a>
                    @if ($post->exists && $post->status === 'published')
                        <a href="{{ route('news.show', $post) }}" target="_blank" rel="noopener" class="mt-1 text-center text-[11.5px] font-medium text-slate-400 hover:text-brand-700">View article on website</a>
                    @endif
                </div>
            </aside>
        </div>
    </form>
@endsection
