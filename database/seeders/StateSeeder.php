<?php

namespace Database\Seeders;

use App\Models\State;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StateSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['Abia', 'AB', 'Umuahia', 'South East', 17, 'Implementation', 'Constituted', 8],
            ['Adamawa', 'AD', 'Yola', 'North East', 21, 'Assessment', 'In progress', 3],
            ['Akwa Ibom', 'AK', 'Uyo', 'South South', 31, 'Implementation', 'Constituted', 12],
            ['Anambra', 'AN', 'Awka', 'South East', 21, 'Implementation', 'Constituted', 9],
            ['Bauchi', 'BA', 'Bauchi', 'North East', 20, 'Assessment', 'In progress', 2],
            ['Bayelsa', 'BY', 'Yenagoa', 'South South', 8, 'Assessment', 'In progress', 1],
            ['Benue', 'BE', 'Makurdi', 'North Central', 23, 'Assessment', 'In progress', 3],
            ['Borno', 'BO', 'Maiduguri', 'North East', 27, 'Engagement', 'Not yet constituted', 0],
            ['Cross River', 'CR', 'Calabar', 'South South', 18, 'Implementation', 'Constituted', 7],
            ['Delta', 'DE', 'Asaba', 'South South', 25, 'Implementation', 'Constituted', 10],
            ['Ebonyi', 'EB', 'Abakaliki', 'South East', 13, 'Assessment', 'In progress', 2],
            ['Edo', 'ED', 'Benin City', 'South South', 18, 'Implementation', 'Constituted', 7],
            ['Ekiti', 'EK', 'Ado Ekiti', 'South West', 16, 'Assessment', 'In progress', 3],
            ['Enugu', 'EN', 'Enugu', 'South East', 17, 'Implementation', 'Constituted', 8],
            ['Federal Capital Territory', 'FC', 'Abuja', 'North Central', 6, 'Advanced', 'Constituted', 6],
            ['Gombe', 'GO', 'Gombe', 'North East', 11, 'Assessment', 'In progress', 2],
            ['Imo', 'IM', 'Owerri', 'South East', 27, 'Assessment', 'In progress', 4],
            ['Jigawa', 'JI', 'Dutse', 'North West', 27, 'Assessment', 'In progress', 2],
            ['Kaduna', 'KD', 'Kaduna', 'North West', 23, 'Advanced', 'Constituted', 15],
            ['Kano', 'KN', 'Kano', 'North West', 44, 'Advanced', 'Constituted', 26],
            ['Katsina', 'KT', 'Katsina', 'North West', 34, 'Assessment', 'In progress', 5],
            ['Kebbi', 'KE', 'Birnin Kebbi', 'North West', 21, 'Assessment', 'In progress', 2],
            ['Kogi', 'KO', 'Lokoja', 'North Central', 21, 'Assessment', 'In progress', 4],
            ['Kwara', 'KW', 'Ilorin', 'North Central', 16, 'Implementation', 'Constituted', 6],
            ['Lagos', 'LA', 'Ikeja', 'South West', 20, 'Advanced', 'Constituted', 18],
            ['Nasarawa', 'NA', 'Lafia', 'North Central', 13, 'Assessment', 'In progress', 3],
            ['Niger', 'NI', 'Minna', 'North Central', 25, 'Implementation', 'Constituted', 9],
            ['Ogun', 'OG', 'Abeokuta', 'South West', 20, 'Implementation', 'Constituted', 8],
            ['Ondo', 'ON', 'Akure', 'South West', 18, 'Assessment', 'In progress', 4],
            ['Osun', 'OS', 'Osogbo', 'South West', 30, 'Assessment', 'In progress', 6],
            ['Oyo', 'OY', 'Ibadan', 'South West', 33, 'Advanced', 'Constituted', 20],
            ['Plateau', 'PL', 'Jos', 'North Central', 17, 'Implementation', 'Constituted', 7],
            ['Rivers', 'RI', 'Port Harcourt', 'South South', 23, 'Advanced', 'Constituted', 16],
            ['Sokoto', 'SO', 'Sokoto', 'North West', 23, 'Implementation', 'Constituted', 8],
            ['Taraba', 'TA', 'Jalingo', 'North East', 16, 'Engagement', 'Not yet constituted', 0],
            ['Yobe', 'YO', 'Damaturu', 'North East', 17, 'Engagement', 'Not yet constituted', 0],
            ['Zamfara', 'ZA', 'Gusau', 'North West', 14, 'Engagement', 'Not yet constituted', 0],
        ];

        foreach ($rows as $index => [$name, $code, $capital, $zone, $lgas, $status, $committee, $participating]) {
            $slug = Str::slug($name);

            State::updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'code' => $code,
                'capital' => $capital,
                'zone' => $zone,
                'lgas_total' => $lgas,
                'lgas_participating' => $participating,
                'committee_status' => $committee,
                'implementation_status' => $status,
                'summary' => $name === 'Federal Capital Territory'
                    ? 'The Federal Capital Territory Administration coordinates street naming, property numbering and address data activities across the six area councils, working with the national Secretariat and the National Addressing System Committee.'
                    : "The {$name} State Addressing Committee coordinates street naming, property numbering and address data activities across {$lgas} local government areas. The profile is maintained by the Secretariat and updated as implementation progresses.",
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }
    }
}
