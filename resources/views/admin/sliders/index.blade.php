@extends('layouts.admin')

@section('title', 'Homepage slides')
@section('heading', 'Homepage slides')

@section('content')
    <x-admin.page-header title="Homepage slides" subtitle="Control the hero carousel on the homepage. The first active slide is shown by default.">
        <a href="{{ route('admin.sliders.create') }}" class="admin-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            New slide
        </a>
    </x-admin.page-header>

    <div class="admin-card overflow-hidden">
        @if ($sliders->isEmpty())
            <x-admin.empty icon="sliders" title="No slides yet" text="Add a slide to populate the homepage hero.">
                <a href="{{ route('admin.sliders.create') }}" class="admin-btn-primary">New slide</a>
            </x-admin.empty>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px]">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="admin-th">Slide</th>
                            <th class="admin-th">Call to action</th>
                            <th class="admin-th">Order</th>
                            <th class="admin-th">Status</th>
                            <th class="admin-th text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($sliders as $slider)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="admin-td">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ media_url($slider->image, asset('images/placeholder.svg')) }}" alt="" class="h-11 w-16 shrink-0 rounded-md object-cover">
                                        <div class="min-w-0">
                                            <p class="text-[10px] font-semibold uppercase tracking-[0.1em] text-brand-600">{{ $slider->eyebrow }}</p>
                                            <p class="mt-0.5 max-w-md truncate text-[12.5px] font-medium text-slate-800">{{ $slider->title }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="admin-td text-[11.5px] text-slate-500">{{ $slider->cta_label ?? '—' }}</td>
                                <td class="admin-td text-[12px] text-slate-500">{{ $slider->sort_order }}</td>
                                <td class="admin-td"><x-admin.status-badge :value="$slider->is_active ? 'active' : 'inactive'" /></td>
                                <td class="admin-td">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.sliders.edit', $slider) }}" class="rounded-md p-2 text-slate-400 transition hover:bg-slate-100 hover:text-brand-700" title="Edit">
                                            <x-icon name="edit" class="h-4 w-4" />
                                        </a>
                                        <form action="{{ route('admin.sliders.destroy', $slider) }}" method="POST" data-confirm="Delete this slide?">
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
            <div class="border-t border-slate-200 px-5 py-4">{{ $sliders->links() }}</div>
        @endif
    </div>
@endsection
