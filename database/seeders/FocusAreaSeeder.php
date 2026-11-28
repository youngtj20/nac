<?php

namespace Database\Seeders;

use App\Models\FocusArea;
use Illuminate\Database\Seeder;

class FocusAreaSeeder extends Seeder
{
    public function run(): void
    {
        FocusArea::query()->delete();

        $areas = [
            ['Emergency Response', 'Enabling emergency services to locate homes, businesses and communities quickly.', 'alert', 1],
            ['Urban Planning', 'Supporting effective urban and rural planning through reliable address information.', 'building', 2],
            ['Postal and Logistics Services', 'Improving the identification of delivery locations and the movement of goods.', 'truck', 3],
            ['Digital Infrastructure', 'Supporting digital mapping, geospatial data and address verification.', 'network', 4],
            ['Utility Services', 'Helping utility providers identify properties and manage service networks.', 'zap', 5],
            ['Economic Development', 'Providing reliable address information for financial, commercial and business services.', 'trending', 6],
        ];

        foreach ($areas as [$title, $description, $icon, $sort]) {
            FocusArea::create([
                'title' => $title,
                'description' => $description,
                'icon' => $icon,
                'sort_order' => $sort,
                'is_active' => true,
            ]);
        }
    }
}
