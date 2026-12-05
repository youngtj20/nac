@extends('layouts.admin')

@section('title', 'Site content')
@section('heading', 'Site content')

@section('content')
    <x-admin.page-header title="Site content" subtitle="Edit the public website's headings, descriptions, labels, calls to action and images. Changes take effect immediately.">
        <a href="{{ route('home') }}" target="_blank" rel="noopener" class="admin-btn-light">
            <x-icon name="external" class="h-4 w-4" />
            View website
        </a>
    </x-admin.page-header>

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-[13px] text-red-800">
            {{ $errors->first() }}
        </div>
    @endif

    @php
        $storageRoot = storage_path('app/public');
        $storageLink = public_path('storage');
        $storageRootReal = realpath($storageRoot);
        $storageLinkReal = realpath($storageLink);
        $diskUrl = (string) config('filesystems.disks.public.url');
        $diskUrlCheck = preg_replace('#^https?://#i', '', $diskUrl) ?? '';
        $storageIssues = [];

        if (! is_writable($storageRoot)) {
            $storageIssues[] = 'The storage/app/public folder is not writable by the web server.';
        }

        if (! file_exists($storageLink) || $storageRootReal === false || $storageLinkReal !== $storageRootReal) {
            $storageIssues[] = 'public/storage is missing or does not point to storage/app/public. Run php artisan storage:link.';
        }

        if (str_contains($diskUrlCheck, '//')) {
            $storageIssues[] = 'The public storage URL contains a duplicate slash. Check APP_URL and clear the config cache.';
        }
    @endphp

    @if ($storageIssues !== [])
        <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3.5 text-[12.5px] text-amber-900">
            <p class="font-semibold">Image storage needs attention</p>
            <ul class="mt-1 list-disc space-y-0.5 pl-4">
                @foreach ($storageIssues as $issue)
                    <li>{{ $issue }}</li>
                @endforeach
            </ul>
            <p class="mt-2 text-[11.5px] text-amber-800">Run <code class="rounded bg-white/60 px-1 py-0.5">php artisan storage:diagnose</code> on the server for a full check.</p>
        </div>
    @endif

    <form action="{{ route('admin.content.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid items-start gap-5 lg:grid-cols-[240px_minmax(0,1fr)]">
            <aside class="admin-card p-2.5 lg:sticky lg:top-5">
                <p class="px-3 pb-2 pt-1 text-[10.5px] font-semibold uppercase tracking-[0.14em] text-slate-400">Content sections</p>
                <nav class="max-h-[calc(100vh-12rem)] space-y-0.5 overflow-y-auto pr-1">
                    @foreach ($groups as $groupKey => $group)
                        <a href="#group-{{ $groupKey }}" class="block rounded-lg px-3 py-2 text-[12.5px] font-medium text-slate-600 transition hover:bg-brand-50 hover:text-brand-800">
                            {{ $group['label'] }}
                        </a>
                    @endforeach
                </nav>
            </aside>

            <div class="space-y-5">
                @foreach ($groups as $groupKey => $group)
                    <section id="group-{{ $groupKey }}" class="admin-card scroll-mt-24 p-5 sm:p-6">
                        <h2 class="font-display text-[15px] font-semibold text-slate-900">{{ $group['label'] }}</h2>
                        @if (! empty($group['description']))
                            <p class="mt-1 text-[12px] leading-relaxed text-slate-400">{{ $group['description'] }}</p>
                        @endif

                        <div class="mt-5 grid gap-4 sm:grid-cols-2">
                            @foreach ($group['fields'] as $key => $field)
                                @if (($field['type'] ?? 'text') === 'toggle')
                                    <div class="sm:col-span-2 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3">
                                        <label class="flex cursor-pointer items-start gap-3">
                                            <input type="checkbox" name="content[{{ $key }}]" value="1" @checked(old('content.'.$key, $field['value']) === '1') class="mt-0.5 rounded border-slate-300 text-brand-700 focus:ring-brand-500">
                                            <span>
                                                <span class="block text-[12.5px] font-semibold text-slate-800">{{ $field['label'] }}</span>
                                                @if (! empty($field['hint']))
                                                    <span class="mt-0.5 block text-[11px] text-slate-400">{{ $field['hint'] }}</span>
                                                @endif
                                            </span>
                                        </label>
                                    </div>
                                @elseif (($field['type'] ?? 'text') === 'image')
                                    <div class="sm:col-span-2 rounded-lg border border-slate-200 p-4">
                                        <label class="admin-label" for="{{ $field['id'] }}">{{ $field['label'] }}</label>
                                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                            <div class="h-24 w-36 shrink-0 overflow-hidden rounded-lg border border-slate-200 bg-slate-50">
                                                <img src="{{ $field['stored'] ? media_url($field['stored']) : asset($field['default']) }}" alt="" class="h-full w-full object-cover">
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <input id="{{ $field['id'] }}" name="content[{{ $key }}]" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-[12px] text-slate-500 file:mr-3 file:rounded-md file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:text-[11.5px] file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                                                <p class="mt-1.5 text-[11px] text-slate-400">
                                                    {{ $field['stored'] ? 'Leave empty to keep the current image.' : 'Leave empty to use the default image.' }}
                                                    Recommended: JPG, PNG or WebP, up to 5 MB.
                                                </p>
                                                @if ($field['stored'])
                                                    <label class="mt-2 inline-flex items-center gap-2 text-[11.5px] text-slate-500">
                                                        <input type="checkbox" name="remove[{{ $key }}]" value="1" class="rounded border-slate-300 text-brand-700 focus:ring-brand-500">
                                                        Reset to the default image
                                                    </label>
                                                @endif
                                            </div>
                                        </div>
                                        @if (! empty($field['hint']))
                                            <p class="mt-2 text-[11px] text-slate-400">{{ $field['hint'] }}</p>
                                        @endif
                                    </div>
                                @elseif (($field['type'] ?? 'text') === 'textarea')
                                    <div class="sm:col-span-2">
                                        <label for="{{ $field['id'] }}" class="admin-label">{{ $field['label'] }}</label>
                                        <textarea id="{{ $field['id'] }}" name="content[{{ $key }}]" rows="3" class="admin-input resize-y">{{ old('content.'.$key, $field['value']) }}</textarea>
                                        @if (! empty($field['hint']))
                                            <p class="mt-1 text-[11px] text-slate-400">{{ $field['hint'] }}</p>
                                        @endif
                                    </div>
                                @else
                                    <div>
                                        <label for="{{ $field['id'] }}" class="admin-label">{{ $field['label'] }}</label>
                                        <input id="{{ $field['id'] }}" name="content[{{ $key }}]" value="{{ old('content.'.$key, $field['value']) }}" class="admin-input">
                                        @if (! empty($field['hint']))
                                            <p class="mt-1 text-[11px] text-slate-400">{{ $field['hint'] }}</p>
                                        @endif
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </section>
                @endforeach

                <div class="admin-card sticky bottom-4 flex flex-col gap-3 p-4 shadow-lift sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-[11.5px] text-slate-400">Changes take effect immediately on the public website.</p>
                    <button type="submit" class="admin-btn-primary">
                        <x-icon name="check" class="h-4 w-4" />
                        Save site content
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection
