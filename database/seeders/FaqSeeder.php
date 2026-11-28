<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        Faq::query()->delete();

        $faqs = [
            ['What is the National Addressing System?', 'The National Addressing System is the coordinated framework for identifying, locating and organising properties, streets, buildings and geographical locations using standardised physical and electronic addressing elements.', 'Understanding National Addressing', 1],
            ['Why does Nigeria need a standardised addressing system?', 'Consistent addresses improve emergency response, urban and rural planning, postal and logistics services, utility management, digital services and economic participation. They also make it easier for government and businesses to identify properties and deliver services.', 'Understanding National Addressing', 2],
            ['What is the role of the National Addressing Council?', 'The Council provides strategic direction and policy guidance for the National Addressing System. It promotes standards, coordinates stakeholders and supports the integration and use of addressing data. Implementation is coordinated through the National Addressing System Committee, the Secretariat and state and local government structures.', 'Understanding National Addressing', 3],
            ['What is the difference between a physical address and a digital address?', 'A physical address describes a location using elements such as a property number, street name, area, local government and state. A digital address adds a structured digital reference and geographic coordinates so the same location can be identified and verified in digital systems.', 'Understanding National Addressing', 4],
            ['Who is responsible for naming streets?', 'Street naming is the responsibility of local government authorities, working within national standards and after appropriate public consultation. The Council provides the national framework, templates and technical guidance.', 'Addressing Standards', 5],
            ['How should houses and properties be numbered?', 'Properties are numbered sequentially from the principal entrance of the street, with odd and even numbers on opposite sides. Estates, compounds, apartments and rural settlements follow specific national guidance to ensure that every property has a clear and unique number.', 'Addressing Standards', 6],
            ['What is the role of the Nigerian Postcode System?', 'The Nigerian Postcode System identifies delivery areas and supports postal, courier and logistics services. It is integrated with street and property records as part of the national addressing framework.', 'Addressing Standards', 7],
            ['How are rural settlements addressed?', 'Rural addressing combines community and landmark references, property numbering, geographic coordinates and local consultation. The approach recognises that formal street names may not exist while still creating a reliable record for each location.', 'Addressing Standards', 8],
            ['How can I confirm my property\'s address?', 'Start with your local government addressing team or State Addressing Committee, which maintains the local street and property register. The Council is also developing a public address verification service, currently available as a pilot.', 'Citizens and Businesses', 9],
            ['What should I do if my property has an incorrect address?', 'Report the error to your local government addressing office with any supporting documents. The office will check the street and property register and correct the record in line with the national guidelines.', 'Citizens and Businesses', 10],
            ['How can I request a change of address?', 'Address changes arising from relocation, renumbering or street renaming are handled by the responsible local government authority. The Council provides guidance on the process and records the approved change in the national database.', 'Citizens and Businesses', 11],
            ['How can businesses access addressing information?', 'Businesses can use published standards, maps and reference materials. Access to operational address records is governed by data access and privacy rules, and eligible institutions can apply for verification services.', 'Citizens and Businesses', 12],
            ['What is the responsibility of State Addressing Committees?', 'State Addressing Committees coordinate implementation within the state, oversee local government addressing teams, review street and property registers, and report progress to the national Secretariat.', 'Government and Stakeholders', 13],
            ['What is the role of Local Government Councils?', 'Local Government Councils generate and maintain local street and property records, conduct community consultation, install street signage and submit approved registers for consolidation.', 'Government and Stakeholders', 14],
            ['How can government agencies access addressing data?', 'Access is provided through agreed data-sharing protocols and authorised institutional channels. Requests are assessed against purpose, security and privacy requirements.', 'Government and Stakeholders', 15],
            ['How can private-sector organisations participate?', 'Private-sector organisations can join stakeholder engagements, contribute technical expertise, participate in pilots and apply for access to verification services where eligible.', 'Government and Stakeholders', 16],
        ];

        foreach ($faqs as [$question, $answer, $category, $order]) {
            Faq::create([
                'question' => $question,
                'answer' => $answer,
                'category' => $category,
                'sort_order' => $order,
                'is_active' => true,
            ]);
        }
    }
}
