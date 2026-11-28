<?php

namespace Database\Seeders;

use App\Models\GalleryImage;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $images = [
            ['Events', 'National Addressing Summit, Abuja', 'images/photos/workshop.jpg', 'Delegates at the national summit on addressing and digital identity.', 1],
            ['Events', 'Policy dialogue with state governments', 'images/photos/meeting.jpg', 'State focal officers review the national implementation pathway.', 2],
            ['Field Work', 'Aerial mapping of metropolitan corridors', 'images/photos/aerial.jpg', 'Mapping teams capture street alignments for the national register.', 3],
            ['Field Work', 'Street signage pilot', 'images/photos/street.jpg', 'New street name signs installed during a local government pilot.', 4],
            ['Field Work', 'Residential addressing pilot', 'images/photos/houses.jpg', 'Property numbering exercise in a residential district.', 5],
            ['Stakeholder Engagement', 'Community engagement session', 'images/photos/community.jpg', 'Residents discuss street naming and property numbering with the project team.', 6],
            ['Stakeholder Engagement', 'Technical working session', 'images/photos/team.jpg', 'NAC technical advisers working with local government data officers.', 7],
            ['Our Work', 'NAC headquarters, Abuja', 'images/photos/about-city.jpg', 'The Council secretariat in the Central Business District, Abuja.', 8],
        ];

        GalleryImage::query()->delete();

        foreach ($images as [$album, $title, $image, $caption, $order]) {
            GalleryImage::create([
                'album' => $album,
                'title' => $title,
                'image' => $image,
                'caption' => $caption,
                'sort_order' => $order,
                'is_active' => true,
            ]);
        }
    }
}
