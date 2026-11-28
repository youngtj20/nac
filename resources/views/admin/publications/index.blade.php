@extends('layouts.admin')

@section('title', 'Publications')
@section('heading', 'Publications')

@section('content')
    <x-admin.page-header title="Publications" subtitle="Policies, guidelines, reports and toolkits available for download.">
        <a href="{{ route('admin.publications.create') }}" class="admin-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            Add publication
        </a>
    </x-admin.page-header>

    <div class="admin-card overflow-hidden">
        @if ($publications->isEmpty())
            <x-admin.empty icon="document" title="No publications yet" text="Upload your first document to make it available on the website.">
                <a href="{{ route('admin.publications.create') }}" class="admin-btn-primary">Add publication</a>
            </x-admin.empty>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[820px]">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="admin-th">Document</th>
                            <th class="admin-th">Category</th>
                            <th class="admin-th">Date</th>
                            <th class="admin-th">Downloads</th>
                            <th class="admin-th">Status</th>
                            <th class="admin-th text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($publications as $publication)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="admin-td">
                                    <div class="flex items-center gap-3">
                                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                                            <x-icon name="document" class="h-4 w-4" />
                                        </span>
                                        <div class="min-w-0">
                                            <p class="max-w-[300px] truncate text-[13px] font-medium text-slate-800">{{ $publication->title }}</p>
                                            <p class="mt-0.5 text-[10.5px] text-slate-400">{{ format_bytes($publication->file_size) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="admin-td text-[12px] text-slate-500">{{ $publication->category }}</td>
                                <td class="admin-td text-[12px] text-slate-500">{{ $publication->published_at?->format('d M Y') }}</td>
                                <td class="admin-td text-[12px] text-slate-500">{{ number_format($publication->downloads) }}</td>
                                <td class="admin-td"><x-admin.status-badge :value="$publication->is_active ? 'active' : 'inactive'" /></td>
                                <td class="admin-td">
                                    <div class="flex items-center justify-end gap-1">
                                        @if ($publication->file_path)
                                            <a href="{{ route('publications.download', $publication) }}" class="rounded-md p-2 text-slate-400 transition hover:bg-slate-100 hover:text-brand-700" title="Download">
                                                <x-icon name="download" class="h-4 w-4" />
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.publications.edit', $publication) }}" class="rounded-md p-2 text-slate-400 transition hover:bg-slate-100 hover:text-brand-700" title="Edit">
                                            <x-icon name="edit" class="h-4 w-4" />
                                        </a>
                                        <form action="{{ route('admin.publications.destroy', $publication) }}" method="POST" data-confirm="Delete this publication and its file?">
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
            <div class="border-t border-slate-200 px-5 py-4">{{ $publications->links() }}</div>
        @endif
    </div>
@endsection
