<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    private const KEYS = [
        'site_name', 'site_short_name', 'tagline', 'meta_description', 'about_short', 'footer_about',
        'email', 'support_email', 'phone', 'phone_alt', 'address', 'hours', 'portal_url',
        'social_facebook', 'social_x', 'social_linkedin', 'social_instagram', 'social_youtube',
        'stat_jurisdictions_value', 'stat_jurisdictions_label', 'stat_lga_total_value', 'stat_lga_total_label',
        'stat_programmes_value', 'stat_programmes_label', 'stat_standard_value', 'stat_standard_label',
        'announcement_enabled', 'announcement_text', 'announcement_label', 'announcement_url',
        'header_verify_enabled',
        'newsletter_text',
    ];

    public function edit(): View
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        return view('admin.settings.edit', ['values' => settings()]);
    }

    public function update(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $request->validate([
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable', 'string', 'max:2000'],
            'settings.email' => ['nullable', 'email'],
            'settings.support_email' => ['nullable', 'email'],
            'settings.portal_url' => ['nullable', 'url'],
            'settings.social_facebook' => ['nullable', 'url'],
            'settings.social_x' => ['nullable', 'url'],
            'settings.social_linkedin' => ['nullable', 'url'],
            'settings.social_instagram' => ['nullable', 'url'],
            'settings.social_youtube' => ['nullable', 'url'],
        ]);

        $input = $request->input('settings', []);

        foreach (self::KEYS as $key) {
            if (! array_key_exists($key, $input)) {
                continue;
            }

            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $input[$key], 'group' => str_contains($key, 'stat_') ? 'stats' : (str_starts_with($key, 'social_') ? 'social' : 'general')]
            );
        }

        return redirect()->route('admin.settings.edit')->with('status', 'Settings saved successfully.');
    }
}
