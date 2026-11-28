@extends('layouts.admin')

@section('title', $faq->exists ? 'Edit question' : 'New question')
@section('heading', $faq->exists ? 'Edit question' : 'New question')

@section('content')
    <x-admin.page-header
        :title="$faq->exists ? 'Edit question' : 'New question'"
        subtitle="Questions are grouped by category on the public FAQ page."
        :back="route('admin.faqs.index')"
    />

    <form action="{{ $faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" method="POST" class="max-w-3xl">
        @csrf
        @if ($faq->exists) @method('PUT') @endif

        <div class="admin-card space-y-4 p-5 sm:p-6">
            <x-admin.text-field name="question" label="Question" :value="$faq->question" required />
            <x-admin.textarea-field name="answer" label="Answer" :value="$faq->answer" :rows="6" required />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.text-field name="category" label="Category" :value="$faq->category" required placeholder="e.g. Address Codes" list="faq-categories" />
                <datalist id="faq-categories">
                    @foreach (['General', 'Address Codes', 'Street Naming', 'Verification'] as $category)
                        <option value="{{ $category }}"></option>
                    @endforeach
                </datalist>
                <x-admin.text-field name="sort_order" label="Sort order" type="number" :value="$faq->sort_order ?? 0" min="0" />
            </div>
            <x-admin.toggle name="is_active" label="Active" :checked="$faq->is_active" />
        </div>

        <div class="mt-5 flex items-center gap-2.5">
            <button type="submit" class="admin-btn-primary">
                <x-icon name="check" class="h-4 w-4" />
                {{ $faq->exists ? 'Save changes' : 'Create question' }}
            </button>
            <a href="{{ route('admin.faqs.index') }}" class="admin-btn-light">Cancel</a>
        </div>
    </form>
@endsection
