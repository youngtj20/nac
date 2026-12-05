@extends('layouts.admin')

@section('title', 'Site settings')
@section('heading', 'Settings')

@section('content')
    <x-admin.page-header title="Site settings" subtitle="Organisation details, contact information, homepage statistics, announcement bar and social links.">
        <a href="{{ route('admin.content.edit') }}" class="admin-btn-light">
            <x-icon name="edit" class="h-4 w-4" />
            Site content
        </a>
        <a href="{{ route('home') }}" target="_blank" rel="noopener" class="admin-btn-light">
            <x-icon name="external" class="h-4 w-4" />
            View website
        </a>
    </x-admin.page-header>

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid gap-5 lg:grid-cols-3">
            <div class="space-y-5 lg:col-span-2">
                <div class="admin-card space-y-4 p-5 sm:p-6">
                    <h2 class="font-display text-[14px] font-semibold text-slate-900">Organisation</h2>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="site_name" class="admin-label">Site name</label>
                            <input id="site_name" name="settings[site_name]" value="{{ old('settings.site_name', $values['site_name'] ?? '') }}" class="admin-input">
                        </div>
                        <div>
                            <label for="site_short_name" class="admin-label">Short name</label>
                            <input id="site_short_name" name="settings[site_short_name]" value="{{ old('settings.site_short_name', $values['site_short_name'] ?? '') }}" class="admin-input">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="tagline" class="admin-label">Tagline</label>
                            <input id="tagline" name="settings[tagline]" value="{{ old('settings.tagline', $values['tagline'] ?? '') }}" class="admin-input">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="meta_description" class="admin-label">Meta description</label>
                            <textarea id="meta_description" name="settings[meta_description]" rows="2" class="admin-input resize-y">{{ old('settings.meta_description', $values['meta_description'] ?? '') }}</textarea>
                            <p class="mt-1 text-[11px] text-slate-400">Default description for search engines and social sharing.</p>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="about_short" class="admin-label">Short description</label>
                            <textarea id="about_short" name="settings[about_short]" rows="3" class="admin-input resize-y">{{ old('settings.about_short', $values['about_short'] ?? '') }}</textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="footer_about" class="admin-label">Footer description</label>
                            <textarea id="footer_about" name="settings[footer_about]" rows="3" class="admin-input resize-y">{{ old('settings.footer_about', $values['footer_about'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="admin-card space-y-4 p-5 sm:p-6">
                    <h2 class="font-display text-[14px] font-semibold text-slate-900">Contact details</h2>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="email" class="admin-label">Primary email</label>
                            <input id="email" name="settings[email]" type="email" value="{{ old('settings.email', $values['email'] ?? '') }}" class="admin-input">
                        </div>
                        <div>
                            <label for="support_email" class="admin-label">Secretariat email</label>
                            <input id="support_email" name="settings[support_email]" type="email" value="{{ old('settings.support_email', $values['support_email'] ?? '') }}" class="admin-input">
                        </div>
                        <div>
                            <label for="phone" class="admin-label">Telephone</label>
                            <input id="phone" name="settings[phone]" value="{{ old('settings.phone', $values['phone'] ?? '') }}" class="admin-input">
                        </div>
                        <div>
                            <label for="phone_alt" class="admin-label">Alternative telephone</label>
                            <input id="phone_alt" name="settings[phone_alt]" value="{{ old('settings.phone_alt', $values['phone_alt'] ?? '') }}" class="admin-input">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="address" class="admin-label">Secretariat address</label>
                            <textarea id="address" name="settings[address]" rows="2" class="admin-input resize-y">{{ old('settings.address', $values['address'] ?? '') }}</textarea>
                        </div>
                        <div>
                            <label for="hours" class="admin-label">Office hours</label>
                            <input id="hours" name="settings[hours]" value="{{ old('settings.hours', $values['hours'] ?? '') }}" class="admin-input">
                        </div>
                        <div>
                            <label for="portal_url" class="admin-label">NAC portal URL</label>
                            <input id="portal_url" name="settings[portal_url]" value="{{ old('settings.portal_url', $values['portal_url'] ?? '') }}" class="admin-input">
                        </div>
                    </div>
                </div>

                <div class="admin-card space-y-4 p-5 sm:p-6">
                    <div>
                        <h2 class="font-display text-[14px] font-semibold text-slate-900">Homepage statistics</h2>
                        <p class="mt-0.5 text-[11.5px] text-slate-400">Use structural figures only unless implementation data has been verified by the Secretariat.</p>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach ([
                            ['stat_jurisdictions', 'States and the FCT', '37'],
                            ['stat_lga_total', 'Local government areas', '774'],
                            ['stat_programmes', 'Priority programmes', '6'],
                            ['stat_standard', 'National standard published', '2017'],
                        ] as [$prefix, $label, $example])
                            <div class="rounded-lg border border-slate-200 p-4">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">{{ $label }}</p>
                                <div class="mt-2 grid gap-2">
                                    <div>
                                        <label for="{{ $prefix }}_value" class="mb-1 block text-[10px] text-slate-400">Value</label>
                                        <input id="{{ $prefix }}_value" name="settings[{{ $prefix }}_value]" value="{{ old('settings.'.$prefix.'_value', $values[$prefix.'_value'] ?? '') }}" class="admin-input" placeholder="{{ $example }}">
                                    </div>
                                    <div>
                                        <label for="{{ $prefix }}_label" class="mb-1 block text-[10px] text-slate-400">Label</label>
                                        <input id="{{ $prefix }}_label" name="settings[{{ $prefix }}_label]" value="{{ old('settings.'.$prefix.'_label', $values[$prefix.'_label'] ?? '') }}" class="admin-input">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="admin-card space-y-4 p-5 sm:p-6">
                    <div>
                        <h2 class="font-display text-[14px] font-semibold text-slate-900">Announcement bar</h2>
                        <p class="mt-0.5 text-[11.5px] text-slate-400">The green bar displayed above the site header. Use it for standards, consultations or major publications.</p>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="announcement_enabled" class="admin-label">Show announcement bar</label>
                            <select id="announcement_enabled" name="settings[announcement_enabled]" class="admin-input">
                                <option value="1" @selected(old('settings.announcement_enabled', $values['announcement_enabled'] ?? '1') === '1')>Enabled</option>
                                <option value="0" @selected(old('settings.announcement_enabled', $values['announcement_enabled'] ?? '1') === '0')>Disabled</option>
                            </select>
                        </div>
                        <div>
                            <label for="announcement_label" class="admin-label">Link label</label>
                            <input id="announcement_label" name="settings[announcement_label]" value="{{ old('settings.announcement_label', $values['announcement_label'] ?? '') }}" class="admin-input">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="announcement_text" class="admin-label">Announcement text</label>
                            <input id="announcement_text" name="settings[announcement_text]" value="{{ old('settings.announcement_text', $values['announcement_text'] ?? '') }}" class="admin-input">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="announcement_url" class="admin-label">Announcement URL</label>
                            <input id="announcement_url" name="settings[announcement_url]" value="{{ old('settings.announcement_url', $values['announcement_url'] ?? '') }}" class="admin-input" placeholder="/resources/publications">
                        </div>
                    </div>
                </div>

                <div class="admin-card space-y-4 p-5 sm:p-6">
                    <div>
                        <h2 class="font-display text-[14px] font-semibold text-slate-900">Header actions</h2>
                        <p class="mt-0.5 text-[11.5px] text-slate-400">Control the verification shortcut beside the main navigation.</p>
                    </div>
                    <div>
                        <label for="header_verify_enabled" class="admin-label">Show verification button</label>
                        <select id="header_verify_enabled" name="settings[header_verify_enabled]" class="admin-input">
                            <option value="1" @selected(old('settings.header_verify_enabled', $values['header_verify_enabled'] ?? '1') === '1')>Enabled</option>
                            <option value="0" @selected(old('settings.header_verify_enabled', $values['header_verify_enabled'] ?? '1') === '0')>Disabled</option>
                        </select>
                        <p class="mt-1 text-[11px] text-slate-400">The button text is editable under Site content → Brand, header and footer.</p>
                    </div>
                </div>
            </div>

            <aside class="space-y-5">
                <div class="admin-card space-y-4 p-5">
                    <h2 class="font-display text-[14px] font-semibold text-slate-900">Social media</h2>
                    @foreach ([
                        ['social_facebook', 'Facebook'],
                        ['social_x', 'X (Twitter)'],
                        ['social_linkedin', 'LinkedIn'],
                        ['social_instagram', 'Instagram'],
                        ['social_youtube', 'YouTube'],
                    ] as [$key, $label])
                        <div>
                            <label for="{{ $key }}" class="admin-label">{{ $label }}</label>
                            <input id="{{ $key }}" name="settings[{{ $key }}]" value="{{ old('settings.'.$key, $values[$key] ?? '') }}" class="admin-input" placeholder="https://">
                        </div>
                    @endforeach
                </div>

                <div class="admin-card space-y-4 p-5">
                    <h2 class="font-display text-[14px] font-semibold text-slate-900">Newsletter</h2>
                    <div>
                        <label for="newsletter_text" class="admin-label">Newsletter description</label>
                        <textarea id="newsletter_text" name="settings[newsletter_text]" rows="2" class="admin-input resize-y">{{ old('settings.newsletter_text', $values['newsletter_text'] ?? '') }}</textarea>
                    </div>
                </div>

                <div class="admin-card p-5">
                    <button type="submit" class="admin-btn-primary w-full">
                        <x-icon name="check" class="h-4 w-4" />
                        Save settings
                    </button>
                    <p class="mt-2.5 text-center text-[10.5px] text-slate-400">Changes take effect immediately on the public website.</p>
                </div>
            </aside>
        </div>
    </form>
@endsection
