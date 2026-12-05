@extends('layouts.admin')

@section('title', $member->exists ? 'Edit member' : 'Add member')
@section('heading', $member->exists ? 'Edit member' : 'Add member')

@section('content')
    <x-admin.page-header
        :title="$member->exists ? 'Edit member' : 'Add member'"
        subtitle="Leadership and Council member profiles appear on their respective public pages."
        :back="route('admin.team.index')"
    />

    <form action="{{ $member->exists ? route('admin.team.update', $member) : route('admin.team.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($member->exists) @method('PUT') @endif

        <div class="grid gap-5 lg:grid-cols-3">
            <div class="space-y-5 lg:col-span-2">
                <div class="admin-card space-y-4 p-5 sm:p-6">
                    <div>
                        <label for="member_group" class="admin-label">Member group</label>
                        <select id="member_group" name="member_group" class="admin-input" required>
                            <option value="leadership" @selected(old('member_group', $member->member_group ?: 'leadership') === 'leadership')>Leadership &amp; Secretariat</option>
                            <option value="council" @selected(old('member_group', $member->member_group) === 'council')>Council member</option>
                        </select>
                        <p class="mt-1 text-[11px] text-slate-400">Leadership profiles appear on the leadership page. Council members appear on the Council Members page.</p>
                    </div>
                    <x-admin.text-field name="name" label="Full name" :value="$member->name" required />
                    <x-admin.text-field name="position" label="Position / designation" :value="$member->position" required placeholder="e.g. Director, Standards and Guidelines" />
                    <x-admin.text-field name="organisation" label="Representing institution" :value="$member->organisation" placeholder="e.g. Federal Ministry of Communications" />
                    <x-admin.textarea-field name="bio" label="Biography" :value="$member->bio" :rows="5" placeholder="A short professional biography." />
                </div>
            </div>

            <aside class="space-y-5">
                <div class="admin-card space-y-4 p-5">
                    <x-admin.text-field name="email" label="Email address" type="email" :value="$member->email" />
                    <x-admin.text-field name="linkedin" label="LinkedIn URL" :value="$member->linkedin" placeholder="https://linkedin.com/in/..." />
                    <x-admin.text-field name="sort_order" label="Sort order" type="number" :value="$member->sort_order ?? 0" min="0" />
                    <x-admin.toggle name="is_active" label="Active" :checked="$member->is_active" description="Inactive members are hidden from the public website." />
                </div>

                <div class="admin-card p-5">
                    <x-admin.image-field name="photo" label="Member photo" :current="$member->photo" hint="Portrait image recommended. You can upload up to 10 MB." />

                    <div class="mt-4 rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.1em] text-slate-500">Manual image size</p>
                        <div class="mt-3 grid grid-cols-3 gap-2.5">
                            <div>
                                <label for="photo_width" class="mb-1 block text-[10px] font-medium text-slate-500">Width (px)</label>
                                <input id="photo_width" name="photo_width" type="number" min="200" max="2000" value="{{ old('photo_width', 1000) }}" class="admin-input !py-2 !text-[12px]">
                            </div>
                            <div>
                                <label for="photo_height" class="mb-1 block text-[10px] font-medium text-slate-500">Height (px)</label>
                                <input id="photo_height" name="photo_height" type="number" min="200" max="2500" value="{{ old('photo_height', 1250) }}" class="admin-input !py-2 !text-[12px]">
                            </div>
                            <div>
                                <label for="photo_quality" class="mb-1 block text-[10px] font-medium text-slate-500">Quality</label>
                                <input id="photo_quality" name="photo_quality" type="number" min="50" max="95" value="{{ old('photo_quality', 82) }}" class="admin-input !py-2 !text-[12px]">
                            </div>
                        </div>
                        <label class="mt-3 flex cursor-pointer items-start gap-2.5 text-[11px] leading-relaxed text-slate-600">
                            <input type="checkbox" name="photo_crop" value="1" @checked(old('photo_crop')) class="mt-0.5 rounded border-slate-300 text-brand-700 focus:ring-brand-500">
                            <span>Crop to fill these exact dimensions. Leave unchecked to fit the whole image within them.</span>
                        </label>
                        <p class="mt-2 text-[10.5px] leading-relaxed text-slate-400">These settings apply when you upload a new photo or click “Re-optimise current photo”. Width max 2000px, height max 2500px, quality 50–95.</p>
                    </div>

                    <label class="mt-4 flex cursor-pointer items-start gap-3 rounded-lg border border-slate-200 bg-white px-4 py-3">
                        <input type="checkbox" name="optimize_photo" value="1" checked class="mt-0.5 rounded border-slate-300 text-brand-700 focus:ring-brand-500">
                        <span class="text-[11.5px] leading-relaxed text-slate-600">
                            <strong class="block text-[12px] text-slate-800">Optimise photo for web</strong>
                            Resize and compress the uploaded photo using the dimensions above. Uncheck to keep the original file.
                        </span>
                    </label>

                    @if ($member->exists && $member->photo)
                        <button type="submit" name="reoptimize_photo" value="1" class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-[11.5px] font-semibold text-slate-600 transition hover:border-brand-300 hover:text-brand-700">
                            <x-icon name="image" class="h-4 w-4" />
                            Re-optimise current photo
                        </button>
                        <p class="mt-1.5 text-[11px] text-slate-400">Use this to resize the existing photo with the settings above, without uploading it again.</p>
                    @endif
                </div>

                <div class="admin-card flex flex-col gap-2.5 p-5">
                    <button type="submit" class="admin-btn-primary w-full">
                        <x-icon name="check" class="h-4 w-4" />
                        {{ $member->exists ? 'Save changes' : 'Add member' }}
                    </button>
                    <a href="{{ route('admin.team.index') }}" class="admin-btn-light w-full">Cancel</a>
                </div>
            </aside>
        </div>
    </form>
@endsection
