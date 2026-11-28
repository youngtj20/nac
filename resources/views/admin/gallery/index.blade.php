@extends('layouts.admin')

@section('title', 'Gallery')
@section('heading', 'Gallery')

@section('content')
    <x-admin.page-header title="Photo gallery" subtitle="Upload and organise photographs from events, field work and engagements.">
        <a href="{{ route('admin.gallery.create') }}" class="admin-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            Upload photo
        </a>
    </x-admin.page-header>

    @if ($images->isEmpty())
        <div class="admin-card">
            <x-admin.empty icon="image" title="No photos yet" text="Upload photographs to build the public gallery.">
                <a href="{{ route('admin.gallery.create') }}" class="admin-btn-primary">Upload photo</a>
            </x-admin.empty>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($images as $image)
                <div class="group admin-card overflow-hidden">
                    <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
                        <img src="{{ media_url($image->image) }}" alt="{{ $image->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        <span class="absolute left-3 top-3 rounded-full bg-white/95 px-2.5 py-1 text-[10px] font-semibold text-brand-800 shadow-sm">{{ $image->album }}</span>
                        @if (! $image->is_active)
                            <span class="absolute right-3 top-3 rounded-full bg-slate-900/80 px-2.5 py-1 text-[10px] font-semibold text-white">Hidden</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-3 p-4">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-[12.5px] font-medium text-slate-800">{{ $image->title }}</p>
                            <p class="mt-0.5 text-[10.5px] text-slate-400">Order {{ $image->sort_order }}</p>
                        </div>
                        <a href="{{ route('admin.gallery.edit', $image) }}" class="rounded-md p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-brand-700" title="Edit">
                            <x-icon name="edit" class="h-4 w-4" />
                        </a>
                        <form action="{{ route('admin.gallery.destroy', $image) }}" method="POST" data-confirm="Delete this photo?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-md p-1.5 text-slate-400 transition hover:bg-red-50 hover:text-red-600" title="Delete">
                                <x-icon name="trash" class="h-4 w-4" />
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pagination-wrap mt-8">{{ $images->links() }}</div>
    @endif
@endsection
