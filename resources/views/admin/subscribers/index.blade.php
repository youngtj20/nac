@extends('layouts.admin')

@section('title', 'Subscribers')
@section('heading', 'Subscribers')

@section('content')
    <x-admin.page-header title="Newsletter subscribers" subtitle="People who have subscribed to receive Council updates by email." />

    <div class="admin-card overflow-hidden">
        @if ($subscribers->isEmpty())
            <x-admin.empty icon="mail-open" title="No subscribers yet" text="Newsletter sign-ups from the website will appear here." />
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px]">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="admin-th">Email address</th>
                            <th class="admin-th">Subscribed</th>
                            <th class="admin-th">Status</th>
                            <th class="admin-th text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($subscribers as $subscriber)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="admin-td text-[13px] font-medium text-slate-800">{{ $subscriber->email }}</td>
                                <td class="admin-td text-[11.5px] text-slate-500">{{ $subscriber->created_at->format('d M Y') }}</td>
                                <td class="admin-td"><x-admin.status-badge :value="$subscriber->is_active ? 'active' : 'inactive'" /></td>
                                <td class="admin-td">
                                    <div class="flex justify-end">
                                        <form action="{{ route('admin.subscribers.destroy', $subscriber) }}" method="POST" data-confirm="Remove this subscriber?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-md p-2 text-slate-400 transition hover:bg-red-50 hover:text-red-600" title="Remove subscriber">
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
            <div class="border-t border-slate-200 px-5 py-4">{{ $subscribers->links() }}</div>
        @endif
    </div>
@endsection
