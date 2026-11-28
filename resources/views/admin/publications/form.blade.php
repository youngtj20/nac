@extends('layouts.admin')

@section('title', $publication->exists ? 'Edit publication' : 'New publication')
@section('heading', $publication->exists ? 'Edit publication' : 'New publication')

@section('content')
    <x-admin.page-header
        :title="$publication->exists ? 'Edit publication' : 'New publication'"
        subtitle="Upload PDF or Word documents for the public publications library."
        :back="route('admin.publications.index')"
    />

    <form action="{{ $publication->exists ? route('admin.publications.update', $publication) : route('admin.publications.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($publication->exists) @method('PUT') @endif

        <div class="grid gap-5 lg:grid-cols-3">
            <div class="space-y-5 lg:col-span-2">
                <div class="admin-card space-y-4 p-5 sm:p-6">
                    <x-admin.text-field name="title" label="Document title" :value="$publication->title" required />
                    <x-admin.text-field name="slug" label="URL slug" :value="$publication->slug" placeholder="leave-blank-to-generate" hint="Leave blank to generate automatically." />
                    <x-admin.textarea-field name="description" label="Description" :value="$publication->description" :rows="4" placeholder="Summarise what the document covers." />
                </div>

                <div class="admin-card p-5 sm:p-6">
                    <h2 class="font-display text-[13.5px] font-semibold text-slate-900">Document file</h2>
                    @if ($publication->file_path)
                        <div class="mt-3 flex items-center gap-3 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3">
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-white text-brand-700 shadow-sm"><x-icon name="document" class="h-4 w-4" /></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[12px] font-medium text-slate-700">{{ basename($publication->file_path) }}</p>
                                <p class="text-[10.5px] text-slate-400">{{ format_bytes($publication->file_size) }}</p>
                            </div>
                            <a href="{{ route('publications.download', $publication) }}" class="text-[11.5px] font-semibold text-brand-700 hover:text-brand-900">Download</a>
                        </div>
                    @endif
                    <div class="mt-4">
                        <x-admin.image-field
                            name="file"
                            label="{{ $publication->file_path ? 'Replace file' : 'Upload file' }}"
                            accept="application/pdf,.doc,.docx"
                            :hint="'PDF, DOC or DOCX up to 20MB.'"
                        />
                    </div>
                </div>
            </div>

            <aside class="space-y-5">
                <div class="admin-card space-y-4 p-5">
                    <h2 class="font-display text-[13.5px] font-semibold text-slate-900">Details</h2>
                    <x-admin.text-field name="category" label="Category" :value="$publication->category" required placeholder="e.g. Policy, Guidelines, Report" />
                    <x-admin.text-field name="published_at" label="Publication date" type="date" :value="$publication->published_at?->format('Y-m-d')" />
                    <x-admin.toggle name="is_active" label="Active" :checked="$publication->is_active" description="Inactive publications are hidden from the library." />
                </div>

                <div class="admin-card flex flex-col gap-2.5 p-5">
                    <button type="submit" class="admin-btn-primary w-full">
                        <x-icon name="check" class="h-4 w-4" />
                        {{ $publication->exists ? 'Save changes' : 'Create publication' }}
                    </button>
                    <a href="{{ route('admin.publications.index') }}" class="admin-btn-light w-full">Cancel</a>
                </div>
            </aside>
        </div>
    </form>
@endsection
