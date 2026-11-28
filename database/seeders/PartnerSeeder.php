<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        Partner::query()->delete();

        $partners = [
            ['Federal Ministry of Communications, Innovation and Digital Economy', 'FMCIDE', 'https://fmcide.gov.ng', 1],
            ['Nigerian Postal Service', 'NIPOST', 'https://nipost.gov.ng', 2],
            ['National Identity Management Commission', 'NIMC', 'https://nimc.gov.ng', 3],
            ['National Population Commission', 'NPC', 'https://nationalpopulation.gov.ng', 4],
            ['Independent National Electoral Commission', 'INEC', 'https://inecnigeria.org', 5],
            ['National Bureau of Statistics', 'NBS', 'https://nigerianstat.gov.ng', 6],
            ['Nigerian Institution of Surveyors', 'NIS', 'https://nisng.org', 7],
            ['Association of Local Governments of Nigeria', 'ALGON', 'https://algon.org.ng', 8],
            ['Galaxy Backbone', 'GBB', 'https://galaxybackbone.com.ng', 9],
            ['Federal Capital Territory Administration', 'FCTA', 'https://fct.gov.ng', 10],
        ];

        foreach ($partners as [$name, $acronym, $url, $order]) {
            Partner::create([
                'name' => $name,
                'acronym' => $acronym,
                'url' => $url,
                'sort_order' => $order,
                'is_active' => true,
            ]);
        }
    }
}
