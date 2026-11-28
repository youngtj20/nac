@extends('layouts.admin')

@section('title', 'Message')
@section('heading', 'Message')

@section('content')
    <x-admin.page-header title="Message from {{ $message->name }}" subtitle="Received {{ $message->created_at->format('d F Y \a\t H:i') }}" :back="route('admin.messages.index')">
        <form action="{{ route('admin.messages.read', $message) }}" method="POST">
            @csrf
            <button type="submit" class="admin-btn-light">
                <x-icon name="check" class="h-4 w-4" />
                Mark as {{ $message->is_read ? 'unread' : 'read' }}
            </button>
        </form>
        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" data-confirm="Delete this message permanently?">
            @csrf
            @method('DELETE')
            <button type="submit" class="admin-btn-danger">
                <x-icon name="trash" class="h-4 w-4" />
                Delete
            </button>
        </form>
    </x-admin.page-header>

    <div class="grid gap-5 lg:grid-cols-3">
        <div class="admin-card p-5 sm:p-7 lg:col-span-2">
            <div class="flex flex-wrap items-center gap-3 border-b border-slate-200 pb-4">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-800 text-[11px] font-semibold text-white">{{ initials($message->name) }}</span>
                <div class="min-w-0">
                    <p class="text-[13.5px] font-semibold text-slate-800">{{ $message->name }}</p>
                    <p class="text-[11px] text-slate-400">{{ $message->organisation ?: $message->email }}</p>
                </div>
                <span class="ml-auto flex items-center gap-2">
                    <span class="rounded-full bg-brand-50 px-2.5 py-1 text-[10px] font-semibold text-brand-800">{{ $message->category }}</span>
                    <x-admin.status-badge :value="$message->is_read ? 'read' : 'unread'" />
                </span>
            </div>

            <h2 class="mt-6 font-display text-[1.15rem] font-semibold text-slate-900">{{ $message->subject }}</h2>
            <p class="mt-4 whitespace-pre-line text-[13.5px] leading-relaxed text-slate-600">{{ $message->message }}</p>
        </div>

        <aside class="space-y-5">
            <div class="admin-card p-5">
                <h3 class="font-display text-[13px] font-semibold text-slate-900">Sender details</h3>
                <dl class="mt-4 space-y-3 text-[12.5px]">
                    <div>
                        <dt class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Organisation</dt>
                        <dd class="mt-0.5">{{ $message->organisation ?: 'Not provided' }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Category</dt>
                        <dd class="mt-0.5">{{ $message->category }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Email</dt>
                        <dd class="mt-0.5 break-all"><a href="mailto:{{ $message->email }}" class="text-brand-700 hover:text-brand-900">{{ $message->email }}</a></dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Phone</dt>
                        <dd class="mt-0.5">{{ $message->phone ?: 'Not provided' }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">IP address</dt>
                        <dd class="mt-0.5">{{ $message->ip_address ?: 'Unknown' }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Received</dt>
                        <dd class="mt-0.5">{{ $message->created_at->format('d M Y, H:i') }}</dd>
                    </div>
                </dl>
                <a href="mailto:{{ $message->email }}?subject=Re: {{ rawurlencode($message->subject) }}" class="admin-btn-primary mt-5 w-full">
                    <x-icon name="mail" class="h-4 w-4" />
                    Reply by email
                </a>
            </div>

            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-[11.5px] leading-relaxed text-slate-500">
                <p class="font-semibold text-slate-700">Handling enquiries</p>
                <p class="mt-1">Respond within two working days. Escalate media or legal enquiries to the Director of Corporate Communications.</p>
            </div>
        </aside>
    </div>
@endsection
