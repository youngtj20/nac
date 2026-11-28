@extends('layouts.app')

@section('title', 'Access denied')
@section('meta_description', 'You do not have permission to access this page.')

@section('content')
    <section class="relative overflow-hidden bg-brand-950 py-24 text-white">
        <div class="absolute inset-0 bg-grid opacity-60" aria-hidden="true"></div>
        <div class="absolute -left-20 bottom-0 h-72 w-72 rounded-full bg-mint-300/10 blur-3xl" aria-hidden="true"></div>

        <div class="container-x relative">
            <div class="mx-auto max-w-xl text-center">
                <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-full border border-white/15 bg-white/5 text-mint-300">
                    <x-icon name="lock" class="h-6 w-6" />
                </span>
                <p class="mt-6 text-[11px] font-semibold uppercase tracking-[0.2em] text-mint-300">Error 403</p>
                <h1 class="display-2 mt-4 text-white">Access denied</h1>
                <p class="mt-4 text-[14px] leading-relaxed text-white/55">Your account does not have permission to view this page. If you believe this is an error, contact the website administrator.</p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ auth()->check() ? route('admin.dashboard') : route('home') }}" class="btn-mint">Go to {{ auth()->check() ? 'dashboard' : 'homepage' }}</a>
                    <a href="{{ route('contact.show') }}" class="btn-ghost-light">Contact support</a>
                </div>
            </div>
        </div>
    </section>
@endsection
