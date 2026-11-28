@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    <x-admin.page-header title="Welcome back, {{ auth()->user()->name }}" subtitle="Here is what is happening across the National Addressing Council website.">
        <a href="{{ route('admin.posts.create') }}" class="admin-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            New article
        </a>
        <a href="{{ route('home') }}" target="_blank" rel="noopener" class="admin-btn-light">
            <x-icon name="external" class="h-4 w-4" />
            View website
        </a>
    </x-admin.page-header>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-admin.stat-card label="News & articles" :value="number_format($counts['posts'])" icon="newspaper" :meta="$counts['posts'] > 0 ? 'Published and draft articles' : 'No articles yet'" :href="route('admin.posts.index')" />
        <x-admin.stat-card label="Unread messages" :value="number_format($counts['unread'])" icon="inbox" :meta="$counts['messages'].' '.Str::plural('message', $counts['messages']).' in total'" :href="route('admin.messages.index')" accent="mint" />
        <x-admin.stat-card label="States & LGAs" :value="number_format($counts['states'])" icon="map" :meta="$counts['committees'].' committees constituted'" :href="route('admin.states.index')" />
        <x-admin.stat-card label="Subscribers" :value="number_format($counts['subscribers'])" icon="mail-open" meta="Newsletter audience" :href="route('admin.subscribers.index')" />
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-3">
        <div class="admin-card p-5 sm:p-6 lg:col-span-2 lg:self-start">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-[15px] font-semibold text-slate-900">Content published</h2>
                    <p class="mt-0.5 text-[12px] text-slate-500">Articles created over the last six months</p>
                </div>
                <a href="{{ route('admin.posts.index') }}" class="text-[11.5px] font-semibold text-brand-700 hover:text-brand-900">View all</a>
            </div>

            <div class="mt-7 flex h-44 items-end gap-3 sm:gap-5">
                @foreach ($months as $month)
                    <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                        <span class="text-[11px] font-semibold text-slate-500">{{ $month['total'] }}</span>
                        <div class="flex w-full flex-1 items-end">
                            <div class="w-full rounded-t-md bg-gradient-to-t from-brand-800 to-brand-400 transition-all" style="height: {{ max(4, round(($month['total'] / $maxMonthly) * 100)) }}%" title="{{ $month['total'] }} articles in {{ $month['label'] }}"></div>
                        </div>
                        <span class="text-[10.5px] font-medium uppercase tracking-[0.06em] text-slate-400">{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="admin-card p-5 sm:p-6">
            <h2 class="font-display text-[15px] font-semibold text-slate-900">Quick actions</h2>
            <p class="mt-0.5 text-[12px] text-slate-500">Jump straight to common tasks</p>
            <div class="mt-5 grid gap-2.5 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
                @foreach ([
                    ['New article', 'newspaper', route('admin.posts.create')],
                    ['State profile', 'map', route('admin.states.create')],
                    ['Focus area', 'target', route('admin.focus-areas.create')],
                    ['Publication', 'document', route('admin.publications.create')],
                    ['Upload photo', 'image', route('admin.gallery.create')],
                    ['Site settings', 'settings', route('admin.settings.edit')],
                ] as [$label, $icon, $url])
                    <a href="{{ $url }}" class="flex items-center gap-2.5 rounded-lg border border-slate-200 px-3 py-2.5 text-[12px] font-medium text-slate-600 transition hover:border-brand-300 hover:bg-brand-50/40 hover:text-brand-800">
                        <x-icon :name="$icon" class="h-4 w-4 text-slate-400" />
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <div class="mt-5 rounded-xl bg-brand-950 p-4 text-white">
                <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-mint-300">National coverage</p>
                <div class="mt-2 flex items-end justify-between">
                    <p class="font-display text-[1.4rem] font-extrabold leading-none">{{ $counts['states'] }}</p>
                    <p class="text-[10.5px] text-white/40">states and the FCT</p>
                </div>
                <div class="mt-3 flex flex-wrap items-center gap-x-3.5 gap-y-1 text-[10.5px] text-white/50">
                    <span>{{ number_format($counts['lgas']) }} LGAs</span>
                    <span class="h-1 w-1 rounded-full bg-mint-300"></span>
                    <span>{{ $counts['committees'] }} committees</span>
                    <span class="h-1 w-1 rounded-full bg-mint-300"></span>
                    <span>{{ $counts['focus_areas'] }} focus areas</span>
                </div>
                <a href="{{ route('admin.states.index') }}" class="mt-3 inline-flex items-center gap-1.5 text-[10.5px] font-semibold text-mint-300">
                    Manage coverage
                    <x-icon name="arrow-right" class="h-3 w-3" />
                </a>
            </div>
        </div>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-3">
        <div class="admin-card overflow-hidden lg:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <h2 class="font-display text-[14px] font-semibold text-slate-900">Recent articles</h2>
                <a href="{{ route('admin.posts.index') }}" class="text-[11.5px] font-semibold text-brand-700 hover:text-brand-900">Manage articles</a>
            </div>

            @if ($recentPosts->isEmpty())
                <x-admin.empty icon="newspaper" title="No articles yet" text="Publish your first news article to see it here.">
                    <a href="{{ route('admin.posts.create') }}" class="admin-btn-primary">Create article</a>
                </x-admin.empty>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($recentPosts as $post)
                        <div class="flex items-center gap-4 px-5 py-3.5">
                            <img src="{{ media_url($post->featured_image, asset('images/placeholder.svg')) }}" alt="" class="h-10 w-10 shrink-0 rounded-lg object-cover">
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('admin.posts.edit', $post) }}" class="block truncate text-[13px] font-medium text-slate-800 hover:text-brand-700">{{ $post->title }}</a>
                                <p class="mt-0.5 text-[11px] text-slate-400">{{ $post->category?->name ?? 'Uncategorised' }} &middot; {{ ($post->published_at ?? $post->created_at)?->format('d M Y') }}</p>
                            </div>
                            <x-admin.status-badge :value="$post->status" />
                            <a href="{{ route('admin.posts.edit', $post) }}" class="text-slate-400 transition hover:text-brand-700" aria-label="Edit article">
                                <x-icon name="edit" class="h-4 w-4" />
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="admin-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <h2 class="font-display text-[14px] font-semibold text-slate-900">Recent messages</h2>
                <a href="{{ route('admin.messages.index') }}" class="text-[11.5px] font-semibold text-brand-700 hover:text-brand-900">Inbox</a>
            </div>

            @if ($recentMessages->isEmpty())
                <x-admin.empty icon="inbox" title="No messages yet" text="Enquiries from the contact form will appear here." />
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($recentMessages as $message)
                        <a href="{{ route('admin.messages.show', $message) }}" class="block px-5 py-3.5 transition hover:bg-slate-50">
                            <div class="flex items-center justify-between gap-3">
                                <p class="truncate text-[12.5px] font-semibold text-slate-800">{{ $message->name }}</p>
                                @if (! $message->is_read)
                                    <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-brand-500"></span>
                                @endif
                            </div>
                            <p class="mt-0.5 truncate text-[12px] text-slate-500">{{ $message->subject }}</p>
                            <p class="mt-1 text-[10.5px] text-slate-400">{{ $message->category }} &middot; {{ $message->created_at->diffForHumans() }}</p>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
