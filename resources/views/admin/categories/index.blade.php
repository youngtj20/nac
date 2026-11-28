@extends('layouts.admin')

@section('title', 'News categories')
@section('heading', 'Categories')

@section('content')
    <x-admin.page-header title="News categories" subtitle="Organise articles into sections such as announcements, press releases and events.">
        <a href="{{ route('admin.categories.create') }}" class="admin-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            New category
        </a>
    </x-admin.page-header>

    <div class="admin-card overflow-hidden">
        @if ($categories->isEmpty())
            <x-admin.empty icon="tag" title="No categories yet" text="Create a category before publishing articles.">
                <a href="{{ route('admin.categories.create') }}" class="admin-btn-primary">New category</a>
            </x-admin.empty>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px]">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="admin-th">Name</th>
                            <th class="admin-th">Slug</th>
                            <th class="admin-th">Articles</th>
                            <th class="admin-th">Status</th>
                            <th class="admin-th text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($categories as $category)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="admin-td">
                                    <p class="text-[13px] font-medium text-slate-800">{{ $category->name }}</p>
                                    @if ($category->description)
                                        <p class="mt-0.5 max-w-md truncate text-[11px] text-slate-400">{{ $category->description }}</p>
                                    @endif
                                </td>
                                <td class="admin-td text-[12px] text-slate-500">/{{ $category->slug }}</td>
                                <td class="admin-td text-[12px] text-slate-500">{{ $category->posts_count }}</td>
                                <td class="admin-td"><x-admin.status-badge :value="$category->is_active ? 'active' : 'inactive'" /></td>
                                <td class="admin-td">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="rounded-md p-2 text-slate-400 transition hover:bg-slate-100 hover:text-brand-700" title="Edit">
                                            <x-icon name="edit" class="h-4 w-4" />
                                        </a>
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" data-confirm="Delete this category? Articles will remain but become uncategorised.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-md p-2 text-slate-400 transition hover:bg-red-50 hover:text-red-600" title="Delete">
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
            <div class="border-t border-slate-200 px-5 py-4">{{ $categories->links() }}</div>
        @endif
    </div>
@endsection
