<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        Setting::whereIn('key', [
            'stat_states_value', 'stat_states_label', 'stat_streets_value', 'stat_streets_label',
            'stat_addresses_value', 'stat_addresses_label', 'stat_lgas_value', 'stat_lgas_label',
        ])->delete();

        $settings = [
            ['site_name', 'National Addressing Council', 'general'],
            ['site_short_name', 'NAC', 'general'],
            ['tagline', 'One Nation. One Standard. Every Location Identifiable.', 'general'],
            ['meta_description', 'The National Addressing Council provides strategic direction and policy guidance for the development of a standardised, inclusive and digitally enabled National Addressing System for Nigeria.', 'general'],
            ['about_short', 'The National Addressing Council (NAC) provides strategic direction and policy guidance for the development and implementation of Nigeria\'s National Addressing System.', 'general'],
            ['footer_about', 'A unified national addressing framework that makes every property, street, business and community in Nigeria identifiable, accessible and connected.', 'general'],
            ['email', 'info@nac.gov.ng', 'contact'],
            ['support_email', 'secretariat@nac.gov.ng', 'contact'],
            ['phone', '+234 209 000 1234', 'contact'],
            ['phone_alt', '+234 800 000 0000', 'contact'],
            ['address', 'National Addressing Council Secretariat, Federal Capital Territory, Abuja, Nigeria', 'contact'],
            ['hours', 'Monday – Friday, 8:00am – 4:00pm', 'contact'],
            ['portal_url', 'https://portal.nac.gov.ng', 'general'],
            ['social_facebook', 'https://facebook.com', 'social'],
            ['social_x', 'https://x.com', 'social'],
            ['social_linkedin', 'https://linkedin.com', 'social'],
            ['social_instagram', 'https://instagram.com', 'social'],
            ['social_youtube', 'https://youtube.com', 'social'],
            ['stat_jurisdictions_value', '37', 'stats'],
            ['stat_jurisdictions_label', 'States and the FCT', 'stats'],
            ['stat_lga_total_value', '774', 'stats'],
            ['stat_lga_total_label', 'Local government areas', 'stats'],
            ['stat_programmes_value', '6', 'stats'],
            ['stat_programmes_label', 'Priority programmes', 'stats'],
            ['stat_standard_value', '2017', 'stats'],
            ['stat_standard_label', 'National standard published', 'stats'],
            ['announcement_enabled', '1', 'general'],
            ['announcement_text', 'The Nigerian National Addressing Standard and Guidelines (2017) is available for download.', 'general'],
            ['announcement_label', 'Download the standard', 'general'],
            ['announcement_url', '/resources/publications', 'general'],
            ['newsletter_text', 'Standards, programme updates and publications — in your inbox.', 'general'],
        ];

        foreach ($settings as [$key, $value, $group]) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
        }
    }
}
