@extends('layouts.admin')

@section('title', 'Pages')
@section('heading', 'Pages')

@section('content')
    <x-admin.page-header title="Pages" subtitle="Manage the content of the public website, including About, Mandate and policy pages.">
        <a href="{{ route('admin.pages.create') }}" class="admin-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            New page
        </a>
    </x-admin.page-header>

    <div class="admin-card overflow-hidden">
        @if ($pages->isEmpty())
            <x-admin.empty icon="file-check" title="No pages yet" text="Create the first page of the website.">
                <a href="{{ route('admin.pages.create') }}" class="admin-btn-primary">New page</a>
            </x-admin.empty>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[820px]">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="admin-th">Page</th>
                            <th class="admin-th">Status</th>
                            <th class="admin-th">Navigation</th>
                            <th class="admin-th">Updated</th>
                            <th class="admin-th text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($pages as $page)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="admin-td">
                                    <p class="text-[13px] font-medium text-slate-800">{{ $page->title }}</p>
                                    <p class="mt-0.5 text-[10.5px] text-slate-400">/{{ $page->slug }}</p>
                                </td>
                                <td class="admin-td"><x-admin.status-badge :value="$page->status" /></td>
                                <td class="admin-td">
                                    <span class="text-[11.5px] text-slate-500">{{ $page->show_in_nav ? 'Main menu' : ($page->show_in_footer ? 'Footer' : '—') }}</span>
                                </td>
                                <td class="admin-td text-[12px] text-slate-500">{{ $page->updated_at?->format('d M Y') }}</td>
                                <td class="admin-td">
                                    <div class="flex items-center justify-end gap-1">
                                        @if ($page->status === 'published')
                                            <a href="{{ route('page.show', $page->slug) }}" target="_blank" rel="noopener" class="rounded-md p-2 text-slate-400 transition hover:bg-slate-100 hover:text-brand-700" title="View page">
                                                <x-icon name="eye" class="h-4 w-4" />
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.pages.edit', $page) }}" class="rounded-md p-2 text-slate-400 transition hover:bg-slate-100 hover:text-brand-700" title="Edit page">
                                            <x-icon name="edit" class="h-4 w-4" />
                                        </a>
                                        <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" data-confirm="Delete this page permanently?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-md p-2 text-slate-400 transition hover:bg-red-50 hover:text-red-600" title="Delete page">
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
            <div class="border-t border-slate-200 px-5 py-4">{{ $pages->links() }}</div>
        @endif
    </div>
@endsection
