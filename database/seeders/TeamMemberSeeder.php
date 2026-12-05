<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        TeamMember::query()->delete();

        $members = [
            [
                'name' => 'Dr. Amina Bello',
                'position' => 'Chairman, National Addressing Council',
                'organisation' => 'National Addressing Council',
                'bio' => 'Provides strategic leadership for the Council and oversees the development of national addressing policy, standards and intergovernmental coordination.',
                'email' => 'chairman@nac.gov.ng',
                'sort_order' => 1,
            ],
            [
                'name' => 'Engr. Musa Danjuma',
                'position' => 'Secretary, National Addressing System Committee',
                'organisation' => 'Federal Ministry of Communications, Innovation and Digital Economy',
                'bio' => 'Coordinates implementation across federal, state and local government institutions and leads the technical work of the National Addressing System Committee.',
                'email' => 'secretary@nac.gov.ng',
                'sort_order' => 2,
            ],
            [
                'name' => 'Barr. Chioma Okafor',
                'position' => 'Director, Secretariat',
                'organisation' => 'National Addressing Council Secretariat',
                'bio' => 'Leads the Secretariat and is responsible for programme coordination, stakeholder engagement, reporting and institutional administration.',
                'email' => 'secretariat@nac.gov.ng',
                'sort_order' => 3,
            ],
            [
                'name' => 'Dr. Ibrahim Sule',
                'position' => 'Director, Standards and Guidelines',
                'organisation' => 'National Addressing Council Secretariat',
                'bio' => 'Oversees the review and publication of addressing standards, technical guidelines and compliance guidance for states and local governments.',
                'email' => 'standards@nac.gov.ng',
                'sort_order' => 4,
            ],
            [
                'name' => 'Mrs. Funmi Adeyemi',
                'position' => 'Director, GIS and National Addressing Database',
                'organisation' => 'National Addressing Council Secretariat',
                'bio' => 'Leads the technical architecture, geospatial data, security and maintenance of the National Addressing Database.',
                'email' => 'database@nac.gov.ng',
                'sort_order' => 5,
            ],
            [
                'name' => 'Mr. Tunde Balogun',
                'position' => 'Head, Stakeholder Engagement and Communications',
                'organisation' => 'National Addressing Council Secretariat',
                'bio' => 'Leads public awareness, stakeholder engagement, media relations and the Council\'s digital communications.',
                'email' => 'communications@nac.gov.ng',
                'sort_order' => 6,
            ],
        ];

        foreach ($members as $member) {
            TeamMember::create([...$member, 'member_group' => 'leadership', 'is_active' => true]);
        }
    }
}
