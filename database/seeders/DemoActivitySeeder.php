<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use Illuminate\Database\Seeder;

class DemoActivitySeeder extends Seeder
{
    public function run(): void
    {
        $messages = [
            [
                'name' => 'Adaeze Nwosu',
                'organisation' => 'Geospatial Alliance Nigeria',
                'email' => 'adaeze.nwosu@example.com',
                'phone' => '+234 803 555 0186',
                'subject' => 'Partnership enquiry — geospatial data and training',
                'category' => 'Partnership opportunities',
                'message' => 'Good afternoon. Our organisation works with state governments on geospatial data collection and would like to explore how we can support the National Addressing System, particularly in capacity building and field data quality.',
                'is_read' => false,
            ],
            [
                'name' => 'Chinedu Eze',
                'organisation' => 'Independence Layout Residents Association',
                'email' => 'chinedu.eze@example.com',
                'phone' => '+234 803 555 0142',
                'subject' => 'Street naming support in Independence Layout, Enugu',
                'category' => 'State and Local Government implementation',
                'message' => 'Please advise on the process for requesting official street names and property numbers for our community. We would also like to know whether Enugu State is participating in the current implementation programme.',
                'is_read' => false,
            ],
            [
                'name' => 'Fatima Bello',
                'organisation' => 'National Daily',
                'email' => 'fatima.bello@example.com',
                'phone' => '+234 806 555 0119',
                'subject' => 'Media request: interview on the National Addressing System',
                'category' => 'Media enquiries',
                'message' => 'We are preparing a feature on national addressing and would like to request an interview with the Secretariat on the objectives of the National Addressing System and the role of states and local governments.',
                'is_read' => true,
            ],
        ];

        foreach ($messages as $message) {
            ContactMessage::firstOrCreate(
                ['email' => $message['email'], 'subject' => $message['subject']],
                [...$message, 'ip_address' => '127.0.0.1']
            );
        }

        foreach (['ada.okafor@example.com', 'ibrahim.sani@example.com', 'grace.adeyemi@example.com', 'info@geospatialalliance.ng'] as $email) {
            NewsletterSubscriber::firstOrCreate(['email' => $email], ['is_active' => true]);
        }
    }
}
