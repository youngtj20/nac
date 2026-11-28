@props(['value'])

@php
    $styles = [
        'published' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'draft' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'active' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'inactive' => 'bg-slate-100 text-slate-500 ring-slate-200',
        'admin' => 'bg-brand-50 text-brand-700 ring-brand-200',
        'editor' => 'bg-slate-100 text-slate-600 ring-slate-200',
        'read' => 'bg-slate-100 text-slate-500 ring-slate-200',
        'unread' => 'bg-mint-100 text-brand-800 ring-mint-200',
    ];

    $labels = [
        'published' => 'Published',
        'draft' => 'Draft',
        'active' => 'Active',
        'inactive' => 'Inactive',
        'admin' => 'Administrator',
        'editor' => 'Editor',
        'read' => 'Read',
        'unread' => 'Unread',
    ];
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-1 text-[10.5px] font-semibold capitalize ring-1 ring-inset {{ $styles[$value] ?? 'bg-slate-100 text-slate-600 ring-slate-200' }}">
    {{ $labels[$value] ?? ucfirst($value) }}
</span>
