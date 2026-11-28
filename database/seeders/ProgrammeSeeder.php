<?php

namespace Database\Seeders;

use App\Models\Programme;
use Illuminate\Database\Seeder;

class ProgrammeSeeder extends Seeder
{
    public function run(): void
    {
        Programme::query()->delete();

        $programmes = [
            [
                'title' => 'National Street Naming Programme',
                'slug' => 'national-street-naming-programme',
                'tagline' => 'One approved name for every street.',
                'icon' => 'network',
                'image' => 'images/photos/street.jpg',
                'sort_order' => 1,
                'summary' => 'Standardising street names, signage and access routes so that every street can be identified and found consistently across Nigeria.',
                'body' => <<<'HTML'
<p>The National Street Naming Programme supports states and local governments to establish complete, consistent and publicly accessible street registers. It translates the national standard into practical procedures that local addressing teams can apply.</p>
<h2>Objectives</h2>
<ul>
<li>Ensure that every street has one officially approved name.</li>
<li>Align street naming practice across all 36 states and the Federal Capital Territory.</li>
<li>Improve the visibility and legibility of street name signage.</li>
<li>Make street registers available for national consolidation and public use.</li>
</ul>
<h2>Activities</h2>
<ul>
<li>Model bye-laws and procedures for naming and renaming streets.</li>
<li>Street register templates for local government authorities.</li>
<li>Guidance on public consultation and community acceptance.</li>
<li>Signage specifications and maintenance standards.</li>
<li>Technical review of state street registers before consolidation.</li>
</ul>
<h2>Implementation approach</h2>
<p>Each participating state establishes a State Addressing Committee and nominates focal officers. The Committee works with local government addressing teams to audit existing names, resolve duplicates, consult communities and publish the approved register.</p>
<h2>Partners</h2>
<p>State governments, local government councils, traditional institutions, the Nigerian Institution of Surveyors and the Nigerian Postal Service.</p>
HTML,
            ],
            [
                'title' => 'Property Numbering Programme',
                'slug' => 'property-numbering-programme',
                'tagline' => 'A consistent number for every property.',
                'icon' => 'home',
                'image' => 'images/photos/houses.jpg',
                'sort_order' => 2,
                'summary' => 'Promoting consistent numbering of residential, commercial, institutional and public properties in urban and rural communities.',
                'body' => <<<'HTML'
<p>Property numbering gives every building a unique, official identifier within its street. The programme supports local governments to apply national numbering rules and to maintain property schedules that can be consolidated into the National Addressing Database.</p>
<h2>Objectives</h2>
<ul>
<li>Apply consistent numbering principles across residential, commercial and institutional properties.</li>
<li>Resolve duplicate, missing and conflicting property numbers.</li>
<li>Provide provisional numbers for vacant plots and new developments.</li>
<li>Record property data in a standard format for national use.</li>
</ul>
<h2>Activities</h2>
<ul>
<li>Field surveys and property schedules for local government areas.</li>
<li>Numbering of estates, compounds, apartments and multi-storey buildings.</li>
<li>Procedures for rural and hard-to-reach settlements.</li>
<li>Guidance on the installation and maintenance of address numbers.</li>
<li>Quality assurance and dispute resolution.</li>
</ul>
<h2>Implementation approach</h2>
<p>Local government teams capture property records using standard field sheets and mobile tools. The state GIS unit validates the records and forwards approved schedules to the national Secretariat for inclusion in the National Addressing Database.</p>
<h2>Partners</h2>
<p>Local government councils, state GIS units, surveyors, urban planners and property developers.</p>
HTML,
            ],
            [
                'title' => 'Digital and Geospatial Addressing',
                'slug' => 'digital-geospatial-addressing',
                'tagline' => 'Location intelligence for national development.',
                'icon' => 'map',
                'image' => 'images/photos/hero-map.jpg',
                'sort_order' => 3,
                'summary' => 'Supporting digital mapping, GPS-based location identification and geospatial address databases that connect physical places to digital systems.',
                'body' => <<<'HTML'
<p>Digital and geospatial addressing connects physical locations to digital records. It enables address verification, map-based planning, service routing and the secure exchange of location data between authorised institutions.</p>
<h2>Objectives</h2>
<ul>
<li>Capture geographic coordinates for streets and properties.</li>
<li>Maintain consistent geospatial datasets across states and local governments.</li>
<li>Enable address verification and map-based public services.</li>
<li>Support interoperability between government and private-sector systems.</li>
</ul>
<h2>Activities</h2>
<ul>
<li>Geospatial data standards and capture procedures.</li>
<li>Technical guidance on GIS architecture and address databases.</li>
<li>Integration of satellite imagery, field data and administrative records.</li>
<li>Pilot digital address verification services.</li>
<li>Data quality assurance and record maintenance.</li>
</ul>
<h2>Implementation approach</h2>
<p>The programme works with state GIS units to build local datasets that are validated and consolidated nationally. Access to operational address records is controlled, audited and subject to data protection requirements.</p>
<h2>Partners</h2>
<p>National Space Research and Development Agency, state GIS units, Galaxy Backbone, technology partners and geospatial professional bodies.</p>
HTML,
            ],
            [
                'title' => 'National Postcode Integration',
                'slug' => 'national-postcode-integration',
                'tagline' => 'Connecting postcodes to every address.',
                'icon' => 'mail-open',
                'image' => 'images/photos/aerial.jpg',
                'sort_order' => 4,
                'summary' => 'Promoting the Nigerian Postcode System as an integral part of national addressing and delivery infrastructure.',
                'body' => <<<'HTML'
<p>The Nigerian Postcode System provides a structured way to identify delivery areas. Integrating postcodes with street and property records strengthens postal services, logistics and national planning.</p>
<h2>Objectives</h2>
<ul>
<li>Align postcode boundaries with administrative and street records.</li>
<li>Embed postcodes in national address formats and databases.</li>
<li>Improve the accuracy of postal and courier deliveries.</li>
<li>Make postcode information available to citizens and institutions.</li>
</ul>
<h2>Activities</h2>
<ul>
<li>Joint technical work with the Nigerian Postal Service.</li>
<li>Verification of postcode coverage against state and local government records.</li>
<li>Guidance on postcode use in address capture systems.</li>
<li>Public information on the postcode system.</li>
<li>Publication of postcode reference materials.</li>
</ul>
<h2>Implementation approach</h2>
<p>The Council and the Nigerian Postal Service maintain a shared reference dataset. Postcode information is linked to street and property records so that addresses can be validated against both systems.</p>
<h2>Partners</h2>
<p>Nigerian Postal Service, logistics operators, e-commerce platforms and state planning agencies.</p>
HTML,
            ],
            [
                'title' => 'State and Local Government Implementation',
                'slug' => 'state-local-government-implementation',
                'tagline' => 'Delivery through states, local governments and communities.',
                'icon' => 'building',
                'image' => 'images/photos/team.jpg',
                'sort_order' => 5,
                'summary' => 'Supporting coordination, technical capacity and implementation of national addressing standards at state and local government levels.',
                'body' => <<<'HTML'
<p>Addressing is delivered on the ground. This programme supports state governments and local government councils to establish the committees, teams and technical capacity required to implement the national standard.</p>
<h2>Objectives</h2>
<ul>
<li>Establish functional State Addressing Committees and local government teams.</li>
<li>Build technical capacity for street naming, property numbering and data capture.</li>
<li>Support readiness assessment and implementation planning.</li>
<li>Monitor progress and report implementation status.</li>
</ul>
<h2>Activities</h2>
<ul>
<li>Establishment and orientation of State Addressing Committees.</li>
<li>Technical advisers for participating states.</li>
<li>Training for local government addressing teams and GIS officers.</li>
<li>Standard operating procedures and field tools.</li>
<li>Quarterly implementation reporting.</li>
</ul>
<h2>Implementation approach</h2>
<p>Each state follows a structured pathway: mobilise, assess, build, verify and publish. The Council provides guidance and quality assurance, while states and local governments retain responsibility for local naming, numbering and data generation.</p>
<h2>Partners</h2>
<p>State governments, local government councils, ALGON, state GIS units and development partners.</p>
HTML,
            ],
            [
                'title' => 'Public Awareness and Capacity Building',
                'slug' => 'public-awareness-capacity-building',
                'tagline' => 'A system that people understand and use.',
                'icon' => 'megaphone',
                'image' => 'images/photos/community.jpg',
                'sort_order' => 6,
                'summary' => 'Training addressing personnel and building public understanding of why standardised addressing matters.',
                'body' => <<<'HTML'
<p>A national addressing system depends on people: the professionals who capture and maintain records, and the citizens and organisations that use addresses every day. This programme builds both technical capacity and public awareness.</p>
<h2>Capacity building</h2>
<ul>
<li>Training for GIS professionals, land surveyors and cartographers.</li>
<li>Street addressing and property numbering training.</li>
<li>GPS and geospatial data collection.</li>
<li>Address database management and data quality.</li>
<li>Training for state and local government addressing teams.</li>
</ul>
<h2>Public awareness</h2>
<ul>
<li>National sensitisation campaigns on the value of addresses.</li>
<li>Community engagement with traditional and religious leaders.</li>
<li>Public education on the National Addressing System and postcodes.</li>
<li>Educational materials, brochures and infographics.</li>
<li>Media campaigns and stakeholder forums.</li>
</ul>
<h2>Learning resources</h2>
<p>The Council publishes guidance notes, presentations and training materials for state and local government teams. These are available through the publications library and the stakeholder engagement programme.</p>
<h2>Partners</h2>
<p>Professional bodies, universities, media organisations, civil society and development partners.</p>
HTML,
            ],
        ];

        foreach ($programmes as $programme) {
            Programme::create([...$programme, 'is_active' => true]);
        }
    }
}
