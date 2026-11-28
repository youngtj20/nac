@extends('layouts.app')

@section('title', 'Page not found')
@section('meta_description', 'The page you are looking for could not be found.')

@section('content')
    <section class="relative overflow-hidden bg-brand-950 py-24 text-white">
        <div class="absolute inset-0 bg-grid opacity-60" aria-hidden="true"></div>
        <div class="absolute -right-20 top-10 h-72 w-72 rounded-full bg-mint-300/10 blur-3xl" aria-hidden="true"></div>

        <div class="container-x relative">
            <div class="mx-auto max-w-2xl text-center">
                <p class="font-display text-[5rem] font-extrabold leading-none text-mint-300/80 sm:text-[7rem]">404</p>
                <h1 class="display-2 mt-4 text-white">This page could not be found.</h1>
                <p class="mx-auto mt-4 max-w-lg text-[14px] leading-relaxed text-white/55">The link may be outdated, or the page may have moved. Use the links below to continue.</p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('home') }}" class="btn-mint">Back to the homepage</a>
                    <a href="{{ route('search.index') }}" class="btn-ghost-light">Search the website</a>
                </div>
                <div class="mt-10 flex flex-wrap justify-center gap-x-6 gap-y-2 text-[12px] text-white/40">
                    <a href="{{ route('address.lookup') }}" class="transition hover:text-mint-300">Address verification</a>
                    <a href="{{ route('news.index') }}" class="transition hover:text-mint-300">News &amp; media</a>
                    <a href="{{ route('publications.index') }}" class="transition hover:text-mint-300">Publications</a>
                    <a href="{{ route('contact.show') }}" class="transition hover:text-mint-300">Contact</a>
                </div>
            </div>
        </div>
    </section>
@endsection
