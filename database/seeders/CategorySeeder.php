<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::query()->delete();

        $categories = [
            ['Council News', 'council-news', 'Institutional news and updates from the Council.'],
            ['National Addressing Programme Updates', 'programme-updates', 'Progress across the national addressing programme.'],
            ['State Implementation Updates', 'state-implementation', 'News from state and local government implementation.'],
            ['Stakeholder Engagements', 'stakeholder-engagements', 'Forums, consultations and partnerships.'],
            ['Press Releases', 'press-releases', 'Official statements from the Council.'],
            ['Events & Conferences', 'events', 'Summits, workshops and conferences.'],
            ['Speeches & Statements', 'speeches', 'Remarks and statements by Council leadership.'],
        ];

        foreach ($categories as [$name, $slug, $description]) {
            Category::create([
                'name' => $name,
                'slug' => $slug,
                'description' => $description,
                'is_active' => true,
            ]);
        }
    }
}
