<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    public function run(): void
    {
        Slider::query()->delete();

        $slides = [
            [
                'eyebrow' => 'National Addressing Council',
                'title' => 'Building a Standardised National Addressing System for Nigeria',
                'subtitle' => 'The Council is driving a unified national addressing framework to improve location identification, public service delivery, security, economic development and digital connectivity across Nigeria.',
                'image' => 'images/photos/hero-city.jpg',
                'cta_label' => 'About the Council',
                'cta_url' => '/about',
                'secondary_label' => 'Explore the system',
                'secondary_url' => '/national-addressing-system',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'eyebrow' => 'One Nation. One Standard.',
                'title' => 'Every location in Nigeria, identifiable.',
                'subtitle' => 'A reliable, standardised and digitally enabled addressing system supports emergency response, urban planning, postal services, utilities and economic participation.',
                'image' => 'images/photos/aerial.jpg',
                'cta_label' => 'Explore our programmes',
                'cta_url' => '/programmes',
                'secondary_label' => 'Access resources',
                'secondary_url' => '/resources/publications',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'eyebrow' => 'Digital addressing',
                'title' => 'A national addressing database built for the digital economy.',
                'subtitle' => 'Digital mapping, geospatial data and controlled address verification create the foundation for interoperable public and private services.',
                'image' => 'images/photos/hero-map.jpg',
                'cta_label' => 'Digital addressing',
                'cta_url' => '/digital-addressing',
                'secondary_label' => 'Address verification',
                'secondary_url' => '/address-lookup',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            Slider::create($slide);
        }
    }
}
