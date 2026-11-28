@extends('layouts.admin')

@section('title', 'FAQs')
@section('heading', 'FAQs')

@section('content')
    <x-admin.page-header title="Frequently asked questions" subtitle="Questions and answers shown on the public FAQ page.">
        <a href="{{ route('admin.faqs.create') }}" class="admin-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            New question
        </a>
    </x-admin.page-header>

    <div class="admin-card overflow-hidden">
        @if ($faqs->isEmpty())
            <x-admin.empty icon="help" title="No questions yet" text="Add common questions to help visitors find answers quickly.">
                <a href="{{ route('admin.faqs.create') }}" class="admin-btn-primary">New question</a>
            </x-admin.empty>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px]">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="admin-th">Question</th>
                            <th class="admin-th">Category</th>
                            <th class="admin-th">Order</th>
                            <th class="admin-th">Status</th>
                            <th class="admin-th text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($faqs as $faq)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="admin-td">
                                    <p class="max-w-lg truncate text-[13px] font-medium text-slate-800">{{ $faq->question }}</p>
                                </td>
                                <td class="admin-td text-[12px] text-slate-500">{{ $faq->category }}</td>
                                <td class="admin-td text-[12px] text-slate-500">{{ $faq->sort_order }}</td>
                                <td class="admin-td"><x-admin.status-badge :value="$faq->is_active ? 'active' : 'inactive'" /></td>
                                <td class="admin-td">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.faqs.edit', $faq) }}" class="rounded-md p-2 text-slate-400 transition hover:bg-slate-100 hover:text-brand-700" title="Edit">
                                            <x-icon name="edit" class="h-4 w-4" />
                                        </a>
                                        <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" data-confirm="Delete this question?">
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
            <div class="border-t border-slate-200 px-5 py-4">{{ $faqs->links() }}</div>
        @endif
    </div>
@endsection
