<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            SettingsSeeder::class,
            CategorySeeder::class,
            PageSeeder::class,
            FocusAreaSeeder::class,
            StateSeeder::class,
            ProgrammeSeeder::class,
            SliderSeeder::class,
            TeamMemberSeeder::class,
            PartnerSeeder::class,
            FaqSeeder::class,
            GallerySeeder::class,
            PostSeeder::class,
            PublicationSeeder::class,
            AddressCodeSeeder::class,
            DemoActivitySeeder::class,
        ]);
    }
}
