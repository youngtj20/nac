<?php

namespace Database\Seeders;

use App\Models\Publication;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PublicationSeeder extends Seeder
{
    public function run(): void
    {
        Publication::query()->delete();
        Storage::disk('public')->deleteDirectory('publications');

        $publications = [
            [
                'title' => 'Nigerian National Addressing Standard and Guidelines (2017)',
                'slug' => 'nigerian-national-addressing-standard-2017',
                'category' => 'Standards',
                'date' => '2017-07-01',
                'downloads' => 4820,
                'description' => 'The foundational national technical standard for street naming, property numbering, address formats and the national addressing database.',
                'summary' => [
                    'The Nigerian National Addressing Standard and Guidelines was published in July 2017 as the foundational technical reference for the National Addressing System.',
                    'It sets out principles and procedures for street naming, property numbering, address formats, postcodes, rural and urban addressing, and the management of addressing databases.',
                    'This document should be read together with any subsequent policy, legislative or institutional changes confirmed by the Secretariat.',
                ],
            ],
            [
                'title' => 'National Addressing Policy',
                'slug' => 'national-addressing-policy',
                'category' => 'Policies',
                'date' => '2013-11-01',
                'downloads' => 3116,
                'description' => 'The policy basis for a coordinated national addressing system, approved by the Federal Executive Council and adopted by the National Economic Council.',
                'summary' => [
                    'The National Addressing Policy provides the policy foundation for a coordinated and standardised national addressing system in Nigeria.',
                    'It establishes the institutional rationale for addressing reform and sets out the roles of federal, state and local government institutions.',
                    'The policy was approved by the Federal Executive Council in November 2013 and adopted by the National Economic Council in November 2014.',
                ],
            ],
            [
                'title' => 'Street Naming and Property Numbering Guidelines',
                'slug' => 'street-naming-property-numbering-guidelines',
                'category' => 'Guidelines',
                'date' => '2026-02-15',
                'downloads' => 2431,
                'description' => 'Practical procedures, templates and signage specifications for local governments implementing street naming and property numbering.',
                'summary' => [
                    'These guidelines provide local governments with a complete set of procedures for naming streets and numbering properties.',
                    'They include model bye-laws, consultation requirements, street register templates, numbering rules and signage specifications.',
                    'The document is designed for street naming committees, survey teams and local government administrators.',
                ],
            ],
            [
                'title' => 'National Addressing Database: Technical Guidance',
                'slug' => 'national-addressing-database-technical-guidance',
                'category' => 'Standards',
                'date' => '2026-04-10',
                'downloads' => 1876,
                'description' => 'Technical guidance on address data fields, validation rules, geospatial data and interoperability with the National Addressing Database.',
                'summary' => [
                    'This guidance defines the data fields, validation rules and quality requirements for records submitted to the National Addressing Database.',
                    'It covers geospatial data, duplicate detection, address normalisation and recommended patterns for institutional integration.',
                    'Developers, data officers and GIS teams should read this document before submitting or integrating address datasets.',
                ],
            ],
            [
                'title' => 'State Implementation Toolkit',
                'slug' => 'state-implementation-toolkit',
                'category' => 'Guidelines',
                'date' => '2026-05-20',
                'downloads' => 1128,
                'description' => 'Templates, checklists and guidance to help states and local governments deliver addressing programmes.',
                'summary' => [
                    'The State Implementation Toolkit brings together the templates and checklists needed to deliver an addressing programme.',
                    'It covers mobilisation, readiness assessment, street naming, property numbering, data capture, verification and publication.',
                    'The toolkit is designed for state focal officers, local government administrators and technical advisers.',
                ],
            ],
            [
                'title' => 'National Addressing Council Annual Report 2025',
                'slug' => 'national-addressing-council-annual-report-2025',
                'category' => 'Reports',
                'date' => '2026-03-01',
                'downloads' => 1502,
                'description' => 'A review of the Council\'s programmes, achievements, finances and priorities for the year ahead.',
                'summary' => [
                    'The 2025 annual report reviews the Council\'s programmes, achievements and financial performance.',
                    'It reports progress on standards, stakeholder engagement, state implementation support and institutional development.',
                    'The report also sets out priorities for the coming year and the key risks to delivery.',
                ],
            ],
            [
                'title' => 'Address Verification and Data Access Framework',
                'slug' => 'address-verification-data-access-framework',
                'category' => 'Policies',
                'date' => '2026-06-01',
                'downloads' => 964,
                'description' => 'Proposed access, security and privacy rules for address verification and institutional data exchange.',
                'summary' => [
                    'This framework sets out proposed arrangements for address verification and access to national address data.',
                    'It covers eligibility, authentication, audit trails, privacy, confidentiality and data-sharing protocols.',
                    'The framework is intended for government institutions, private-sector organisations and data protection officers.',
                ],
            ],
            [
                'title' => 'National Postcode Integration Brief',
                'slug' => 'national-postcode-integration-brief',
                'category' => 'Guidelines',
                'date' => '2026-06-20',
                'downloads' => 742,
                'description' => 'A briefing on integrating the Nigerian Postcode System with street, property and national address records.',
                'summary' => [
                    'This briefing explains the relationship between the Nigerian Postcode System and the National Addressing System.',
                    'It covers postcode structure, alignment with administrative boundaries and practical integration with address records.',
                    'The brief is intended for postal operators, logistics providers, planners and data teams.',
                ],
            ],
            [
                'title' => 'Public Awareness and Stakeholder Engagement Materials',
                'slug' => 'public-awareness-stakeholder-engagement-materials',
                'category' => 'Media',
                'date' => '2026-06-30',
                'downloads' => 531,
                'description' => 'Approved brochures, presentation slides and campaign materials on the National Addressing System.',
                'summary' => [
                    'This pack contains public information materials on the National Addressing System and the work of the Council.',
                    'It includes an overview brochure, stakeholder presentation slides and community engagement messages.',
                    'The materials may be used by state committees, partners and community organisations with attribution.',
                ],
            ],
        ];

        foreach ($publications as $publication) {
            $path = 'publications/'.$publication['slug'].'.pdf';
            $pdf = simple_pdf($publication['title'], $publication['summary']);

            Storage::disk('public')->put($path, $pdf);

            Publication::create([
                'title' => $publication['title'],
                'slug' => $publication['slug'],
                'description' => $publication['description'],
                'category' => $publication['category'],
                'file_path' => $path,
                'file_size' => strlen($pdf),
                'published_at' => $publication['date'],
                'downloads' => $publication['downloads'],
                'is_active' => true,
            ]);
        }
    }
}
