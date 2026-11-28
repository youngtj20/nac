@extends('layouts.admin')

@section('title', 'Messages')
@section('heading', 'Messages')

@section('content')
    <x-admin.page-header title="Contact messages" subtitle="Enquiries submitted through the public contact form." />

    <form action="{{ route('admin.messages.index') }}" method="GET" class="admin-card mb-5 flex flex-col gap-3 p-4 sm:flex-row sm:items-center">
        <div class="flex flex-1 items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 focus-within:border-brand-500">
            <x-icon name="search" class="h-4 w-4 text-slate-400" />
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search by name, email or subject..." class="w-full bg-transparent text-[13px] focus:outline-none">
        </div>
        <select name="status" class="admin-input sm:w-40">
            <option value="">All messages</option>
            <option value="unread" @selected(request('status') === 'unread')>Unread</option>
            <option value="read" @selected(request('status') === 'read')>Read</option>
        </select>
        <button type="submit" class="admin-btn-primary">Filter</button>
        @if (request()->filled('q') || request()->filled('status'))
            <a href="{{ route('admin.messages.index') }}" class="text-[12px] font-medium text-slate-500 hover:text-slate-800">Clear</a>
        @endif
    </form>

    <div class="admin-card overflow-hidden">
        @if ($messages->isEmpty())
            <x-admin.empty icon="inbox" title="No messages found" text="Messages sent through the contact form will appear here." />
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[800px]">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="admin-th">From</th>
                            <th class="admin-th">Subject</th>
                            <th class="admin-th">Received</th>
                            <th class="admin-th">Status</th>
                            <th class="admin-th text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($messages as $message)
                            <tr class="{{ $message->is_read ? '' : 'bg-mint-50/60' }} transition hover:bg-slate-50/70">
                                <td class="admin-td">
                                    <p class="text-[13px] font-medium text-slate-800">{{ $message->name }}</p>
                                    <p class="mt-0.5 text-[10.5px] text-slate-400">{{ $message->email }}</p>
                                </td>
                                <td class="admin-td">
                                    <a href="{{ route('admin.messages.show', $message) }}" class="block max-w-[320px] truncate text-[12.5px] text-slate-700 hover:text-brand-700">{{ $message->subject }}</a>
                                    <p class="mt-0.5 text-[10px] text-slate-400">{{ $message->category }}</p>
                                </td>
                                <td class="admin-td text-[11.5px] text-slate-500">{{ $message->created_at->format('d M Y, H:i') }}</td>
                                <td class="admin-td"><x-admin.status-badge :value="$message->is_read ? 'read' : 'unread'" /></td>
                                <td class="admin-td">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.messages.show', $message) }}" class="rounded-md p-2 text-slate-400 transition hover:bg-slate-100 hover:text-brand-700" title="Open message">
                                            <x-icon name="eye" class="h-4 w-4" />
                                        </a>
                                        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" data-confirm="Delete this message?">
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
            <div class="border-t border-slate-200 px-5 py-4">{{ $messages->links() }}</div>
        @endif
    </div>
@endsection
