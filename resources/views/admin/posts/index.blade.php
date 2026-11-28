@extends('layouts.admin')

@section('title', 'News & articles')
@section('heading', 'News & articles')

@section('content')
    <x-admin.page-header title="News & articles" subtitle="Publish announcements, press releases, programme updates and stories.">
        <a href="{{ route('admin.posts.create') }}" class="admin-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            New article
        </a>
    </x-admin.page-header>

    <form action="{{ route('admin.posts.index') }}" method="GET" class="admin-card mb-5 flex flex-col gap-3 p-4 sm:flex-row sm:items-center">
        <div class="flex flex-1 items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 focus-within:border-brand-500">
            <x-icon name="search" class="h-4 w-4 text-slate-400" />
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search by title..." class="w-full bg-transparent text-[13px] focus:outline-none">
        </div>
        <select name="status" class="admin-input sm:w-44">
            <option value="">All statuses</option>
            <option value="published" @selected(request('status') === 'published')>Published</option>
            <option value="draft" @selected(request('status') === 'draft')>Draft</option>
        </select>
        <button type="submit" class="admin-btn-primary">Filter</button>
        @if (request()->filled('q') || request()->filled('status'))
            <a href="{{ route('admin.posts.index') }}" class="text-[12px] font-medium text-slate-500 hover:text-slate-800">Clear</a>
        @endif
    </form>

    <div class="admin-card overflow-hidden">
        @if ($posts->isEmpty())
            <x-admin.empty icon="newspaper" title="No articles found" text="Create your first article or adjust the filters above.">
                <a href="{{ route('admin.posts.create') }}" class="admin-btn-primary">New article</a>
            </x-admin.empty>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[860px]">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="admin-th">Article</th>
                            <th class="admin-th">Category</th>
                            <th class="admin-th">Status</th>
                            <th class="admin-th">Published</th>
                            <th class="admin-th">Views</th>
                            <th class="admin-th text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($posts as $post)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="admin-td">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ media_url($post->featured_image, asset('images/placeholder.svg')) }}" alt="" class="h-10 w-10 shrink-0 rounded-lg object-cover">
                                        <div class="min-w-0">
                                            <p class="max-w-[300px] truncate text-[13px] font-medium text-slate-800">{{ $post->title }}</p>
                                            <p class="mt-0.5 max-w-[300px] truncate text-[10.5px] text-slate-400">/{{ $post->slug }}</p>
                                        </div>
                                        @if ($post->is_featured)
                                            <x-icon name="star" class="h-3.5 w-3.5 shrink-0 text-brand-600" title="Featured" />
                                        @endif
                                    </div>
                                </td>
                                <td class="admin-td text-[12px]">{{ $post->category?->name ?? '—' }}</td>
                                <td class="admin-td"><x-admin.status-badge :value="$post->status" /></td>
                                <td class="admin-td text-[12px] text-slate-500">{{ ($post->published_at ?? $post->created_at)?->format('d M Y') }}</td>
                                <td class="admin-td text-[12px] text-slate-500">{{ number_format($post->views) }}</td>
                                <td class="admin-td">
                                    <div class="flex items-center justify-end gap-1">
                                        @if ($post->status === 'published')
                                            <a href="{{ route('news.show', $post) }}" target="_blank" rel="noopener" class="rounded-md p-2 text-slate-400 transition hover:bg-slate-100 hover:text-brand-700" title="View article">
                                                <x-icon name="eye" class="h-4 w-4" />
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.posts.edit', $post) }}" class="rounded-md p-2 text-slate-400 transition hover:bg-slate-100 hover:text-brand-700" title="Edit article">
                                            <x-icon name="edit" class="h-4 w-4" />
                                        </a>
                                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" data-confirm="Delete this article permanently?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-md p-2 text-slate-400 transition hover:bg-red-50 hover:text-red-600" title="Delete article">
                                                <x-icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-200 px-5 py-4">{{ $posts->links() }}</div>
        @endif
    </div>
@endsection
