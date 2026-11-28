<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'title' => 'About the Council',
                'slug' => 'about',
                'subtitle' => 'Strategic direction, policy guidance and coordination for Nigeria\'s National Addressing System.',
                'excerpt' => 'The National Addressing Council provides strategic direction and policy guidance for a coherent, standardised framework for identifying and locating addresses across Nigeria.',
                'featured_image' => 'images/photos/about-city.jpg',
                'show_in_nav' => true,
                'show_in_footer' => true,
                'nav_order' => 1,
                'body' => <<<'HTML'
<p class="nac-lead">The National Addressing Council provides strategic direction and policy guidance for the development and implementation of Nigeria's National Addressing System. The Council seeks to establish a coherent and standardised framework for identifying, locating and managing addresses across urban and rural communities in Nigeria.</p>
<p>The Council's work is intended to strengthen the country's addressing infrastructure and support more effective delivery of public services, economic activities, security and national development.</p>
<div class="nac-callout">
<p><strong>Institutional note.</strong> The 2017 Nigerian National Addressing Standard and Guidelines describes the Council as providing strategic direction and guidelines, while the National Addressing System Committee coordinates implementation. Current institutional arrangements should be confirmed with the Secretariat before they are presented as current.</p>
</div>
<h2 id="vision">Vision</h2>
<p>A Nigeria where every property, street, business and community can be uniquely identified through a reliable, standardised and digitally enabled national addressing system.</p>
<h2 id="mission">Mission</h2>
<p>To provide strategic leadership, policy direction and stakeholder coordination for the development of an inclusive, standardised and sustainable National Addressing System that supports effective governance, service delivery and economic development.</p>
<h2 id="history">History and background</h2>
<ol class="nac-timeline">
<li><strong>2009</strong><span>A national addressing workshop brings stakeholders together to examine Nigeria's addressing challenges and opportunities.</span></li>
<li><strong>Policy development</strong><span>A National Addressing System Steering Committee is established and work begins on a national addressing policy.</span></li>
<li><strong>November 2013</strong><span>The Federal Executive Council approves the National Addressing Policy.</span></li>
<li><strong>November 2014</strong><span>The National Economic Council adopts the policy, strengthening subnational ownership.</span></li>
<li><strong>July 2017</strong><span>The Nigerian National Addressing Standard and Guidelines is published as the foundational technical reference.</span></li>
</ol>
<h2 id="governance">Leadership and governance</h2>
<p>The Council operates through a multi-stakeholder governance structure that connects federal institutions, state governments, local government councils and the private sector. The governing structure includes the Council, the National Addressing System Committee, the Secretariat and state and local government implementation structures.</p>
<p><a href="/about/leadership">Meet the leadership team</a> or read the <a href="/governance">governance structure</a>.</p>
<h2 id="members">Council members</h2>
<p>As provided in the 2017 Standard, the Council brings together institutions responsible for communications, postal services, identity, population, surveying, local government and state administration, together with private-sector representation.</p>
<table>
<thead><tr><th>Institution / role</th><th>Contribution to the Council</th></tr></thead>
<tbody>
<tr><td>Chairman</td><td>Strategic leadership and oversight of the Council.</td></tr>
<tr><td>Federal Ministry of Communications, Innovation and Digital Economy</td><td>Provides the Secretariat and policy coordination.</td></tr>
<tr><td>Nigerian Postal Service</td><td>Postal operations, postcodes and delivery networks.</td></tr>
<tr><td>National Identity Management Commission</td><td>Identity systems and address-linked verification.</td></tr>
<tr><td>National Population Commission</td><td>Population data, enumeration and planning.</td></tr>
<tr><td>Nigerian Institution of Surveyors</td><td>Surveying, mapping and geospatial standards.</td></tr>
<tr><td>Association of Local Governments of Nigeria</td><td>Local government coordination and implementation.</td></tr>
<tr><td>State governments</td><td>State implementation, committees and local delivery.</td></tr>
<tr><td>Private sector</td><td>Technology, logistics, finance and service delivery.</td></tr>
</tbody>
</table>
<div class="nac-callout">
<p><strong>Please note.</strong> Institutional composition reflects the framework described in the 2017 Standard. Names of current office holders and representatives are published only after confirmation by the Secretariat.</p>
</div>
<h2 id="secretariat">Secretariat</h2>
<p>The Secretariat provides administrative and technical support to the Council and the National Addressing System Committee. Its responsibilities include programme coordination, stakeholder engagement, reporting, implementation support and the day-to-day management of the national addressing programme.</p>
<p>For enquiries, visit the <a href="/contact">contact page</a> or email <a href="mailto:secretariat@nac.gov.ng">secretariat@nac.gov.ng</a>.</p>
HTML,
            ],
            [
                'title' => 'Our Mandate',
                'slug' => 'mandate',
                'subtitle' => 'Policy direction, national standards and stakeholder coordination.',
                'excerpt' => 'The Council provides strategic direction and policy guidance for the National Addressing System and promotes standardisation and coordination across government.',
                'featured_image' => 'images/photos/about-plan.jpg',
                'show_in_nav' => true,
                'show_in_footer' => true,
                'nav_order' => 2,
                'body' => <<<'HTML'
<p class="nac-lead">The National Addressing Council provides the strategic direction and policy guidance needed to establish a coherent national addressing framework. Its mandate focuses on policy, standards, coordination, data integration and public understanding.</p>
<h2 id="functions">Functions</h2>
<div class="nac-grid nac-grid-3">
<div class="nac-card"><span class="nac-card-num">01</span><h3>Strategic direction</h3><p>Provide policy guidance and strategic direction for the development of the National Addressing System.</p></div>
<div class="nac-card"><span class="nac-card-num">02</span><h3>National standards</h3><p>Promote standardisation and compliance with national addressing guidelines, street naming and property numbering rules.</p></div>
<div class="nac-card"><span class="nac-card-num">03</span><h3>Stakeholder coordination</h3><p>Encourage collaboration between federal, state and local governments and relevant private-sector stakeholders.</p></div>
<div class="nac-card"><span class="nac-card-num">04</span><h3>Data integration</h3><p>Support the integration, management and responsible use of addressing-related datasets.</p></div>
<div class="nac-card"><span class="nac-card-num">05</span><h3>Policy review</h3><p>Ensure that addressing policies and standards are reviewed to reflect technological change and national priorities.</p></div>
<div class="nac-card"><span class="nac-card-num">06</span><h3>Capacity development</h3><p>Promote training for addressing professionals, GIS personnel and field workers.</p></div>
<div class="nac-card"><span class="nac-card-num">07</span><h3>Public awareness</h3><p>Promote public understanding, acceptance and use of the national addressing system.</p></div>
</div>
<h2 id="policy">Policy framework</h2>
<p>The National Addressing Policy provides the policy basis for a coordinated national addressing system. It was approved by the Federal Executive Council in November 2013 and adopted by the National Economic Council in November 2014. The Nigerian National Addressing Standard and Guidelines, published in July 2017, provides the foundational technical reference.</p>
<p>The Council reviews policy and standards in light of new technology, institutional changes and national development priorities.</p>
<h2 id="legal">Legal and institutional framework</h2>
<p>Addressing responsibilities are distributed across levels of government. The framework distinguishes between strategic direction, national coordination, local data generation and technical consolidation.</p>
<table>
<thead><tr><th>Structure</th><th>Primary responsibility</th></tr></thead>
<tbody>
<tr><td>National Addressing Council</td><td>Strategic direction, policy guidance and national standards.</td></tr>
<tr><td>National Addressing System Committee</td><td>Coordination of implementation across institutions and levels of government.</td></tr>
<tr><td>Secretariat</td><td>Administration, programme coordination, reporting and stakeholder engagement.</td></tr>
<tr><td>State Addressing Committees</td><td>State-level coordination, oversight and reporting.</td></tr>
<tr><td>Local Government Addressing Implementation Committees</td><td>Street naming, property numbering, community consultation and local data generation.</td></tr>
</tbody>
</table>
<div class="nac-callout">
<p><strong>Governance note.</strong> Implementation activities are delivered by the relevant committees and government institutions. The Council's role is to provide strategic direction, policy guidance and coordination. The 2017 Standard should be read together with any subsequent policy, legislative or institutional changes confirmed by the Secretariat.</p>
</div>
<h2>Related resources</h2>
<ul>
<li><a href="/resources/publications">National Addressing Policy and National Addressing Standard</a></li>
<li><a href="/national-addressing-system">Understanding the National Addressing System</a></li>
<li><a href="/address-standards">Addressing standards and guidelines</a></li>
</ul>
HTML,
            ],
            [
                'title' => 'National Addressing System',
                'slug' => 'national-addressing-system',
                'subtitle' => 'A coordinated framework for identifying, locating and organising every place in Nigeria.',
                'excerpt' => 'Learn how physical addressing, digital addressing, postcodes and the National Addressing Database work together.',
                'featured_image' => 'images/photos/hero-map.jpg',
                'show_in_nav' => true,
                'show_in_footer' => true,
                'nav_order' => 3,
                'body' => <<<'HTML'
<p class="nac-lead">The National Addressing System is a coordinated framework for identifying, locating and organising properties, streets, buildings and geographical locations using standardised physical and electronic addressing elements.</p>
<h2 id="components">Components of the system</h2>
<div class="nac-grid nac-grid-2">
<div class="nac-card"><span class="nac-card-num">01</span><h3>Physical addressing</h3><p>Street names, road identification, property numbering and address signage that allow a place to be found on the ground.</p></div>
<div class="nac-card"><span class="nac-card-num">02</span><h3>Electronic addressing</h3><p>Digital addresses, geographic coordinates and GIS records that connect physical locations to digital systems.</p></div>
<div class="nac-card"><span class="nac-card-num">03</span><h3>Postcode system</h3><p>Integration of Nigeria's postcode structure to support postal, courier and logistics services.</p></div>
<div class="nac-card"><span class="nac-card-num">04</span><h3>National Addressing Database</h3><p>The collection, storage, management, validation and dissemination of addressing information.</p></div>
</div>
<h2 id="how-it-works">How the system works</h2>
<ol class="nac-steps">
<li><strong>Local generation</strong><span>Local government addressing teams name streets, number properties and capture records with community input.</span></li>
<li><strong>State consolidation</strong><span>State GIS units validate local records, resolve duplicates and consolidate datasets.</span></li>
<li><strong>National database</strong><span>Validated records are submitted to the National Addressing Database for national consolidation.</span></li>
<li><strong>Authorised use</strong><span>Government and approved institutions use address information through controlled access and verification arrangements.</span></li>
</ol>
<h2>Why a standardised system matters</h2>
<p>A consistent addressing system supports emergency response, urban and rural planning, postal and logistics services, digital infrastructure, utility services and economic development. It also helps citizens prove where they live and access services.</p>
<p><a href="/#why-addressing">Explore the six national priorities</a></p>
<h2 id="rural-urban">Rural and urban addressing</h2>
<div class="nac-grid nac-grid-2">
<div class="nac-card"><h3>Urban addressing</h3><p>Urban areas use formal street names, property numbers, estates, compounds and multi-storey building numbering, supported by street signage and digital records.</p></div>
<div class="nac-card"><h3>Rural addressing</h3><p>Rural addressing combines community and landmark references, property numbering, geographic coordinates and local consultation where formal street names do not exist.</p></div>
</div>
<h2>Benefits</h2>
<div class="nac-grid nac-grid-3">
<div class="nac-card"><h3>For citizens</h3><p>Easier access to services, deliveries, emergency response and official identification of a home or business.</p></div>
<div class="nac-card"><h3>For government</h3><p>Better planning, service delivery, revenue administration, security coordination and evidence for public investment.</p></div>
<div class="nac-card"><h3>For businesses</h3><p>More reliable delivery, customer verification, network planning and location intelligence.</p></div>
</div>
<h2>Continue exploring</h2>
<ul>
<li><a href="/address-standards">Addressing standards and guidelines</a></li>
<li><a href="/digital-addressing">Digital addressing and the National Addressing Database</a></li>
<li><a href="/states">Implementation across states and local governments</a></li>
</ul>
HTML,
            ],
            [
                'title' => 'Digital Addressing and the National Addressing Database',
                'slug' => 'digital-addressing',
                'subtitle' => 'Geospatial data, interoperability and controlled address verification.',
                'excerpt' => 'How digital mapping, GIS and the National Addressing Database support verification, planning and interoperability.',
                'featured_image' => 'images/photos/aerial.jpg',
                'show_in_nav' => true,
                'show_in_footer' => true,
                'nav_order' => 4,
                'body' => <<<'HTML'
<p class="nac-lead">Digital addressing and geospatial data are central to the long-term value of the National Addressing System. They allow addresses to be validated, mapped and used securely across government and the economy.</p>
<h2 id="database">National Addressing Database</h2>
<p>The National Addressing Database is the national repository for validated street, property and location records. It supports the collection, storage, processing and dissemination of addressing information in line with approved standards, security controls and privacy requirements.</p>
<h2 id="gis">Geographic Information System (GIS)</h2>
<ul>
<li>Mapping streets, buildings and administrative boundaries.</li>
<li>Identifying property locations and capturing geographic coordinates.</li>
<li>Updating address records as streets, properties and boundaries change.</li>
<li>Supporting planning, service routing and coverage analysis.</li>
</ul>
<h2 id="interoperability">Data integration and interoperability</h2>
<p>Standardised address information can support authorised institutions across government and the private sector, including:</p>
<div class="nac-grid nac-grid-3">
<div class="nac-card"><h3>Identity and population</h3><p>National Identity Management Commission, National Population Commission and the National Bureau of Statistics.</p></div>
<div class="nac-card"><h3>Public services and security</h3><p>Electoral administration, emergency response agencies and public service providers.</p></div>
<div class="nac-card"><h3>Private sector</h3><p>Financial institutions, telecommunications companies, utility providers and logistics operators.</p></div>
</div>
<h2 id="verification">Address verification</h2>
<p>An address verification portal will allow eligible users to confirm that an address exists in the national database and is correctly structured. Access will be controlled, auditable and subject to data protection requirements.</p>
<p>The Council currently operates a public lookup pilot for demonstration and planning purposes. <a href="/address-lookup">Try the address verification pilot</a>.</p>
<h2 id="governance">Data access and governance</h2>
<ul>
<li><strong>Access arrangements.</strong> Access is granted by role, purpose and authority.</li>
<li><strong>Data security.</strong> Administrative and technical safeguards protect records.</li>
<li><strong>Privacy and confidentiality.</strong> Personal information is protected and only shared where lawful.</li>
<li><strong>Data quality and validation.</strong> Records are checked, deduplicated and field-verified.</li>
<li><strong>Database maintenance.</strong> Regular updates, backups and audit trails are maintained.</li>
<li><strong>Data-sharing protocols.</strong> Institutional exchange follows agreed rules and safeguards.</li>
</ul>
<div class="nac-callout">
<p><strong>Separate systems, controlled access.</strong> The public website and the operational address database are separate but integrated systems. Not all underlying address records are publicly accessible.</p>
</div>
HTML,
            ],
            [
                'title' => 'Addressing Standards and Guidelines',
                'slug' => 'address-standards',
                'subtitle' => 'The national rules for street naming, property numbering, address formats and postcodes.',
                'excerpt' => 'A practical guide to the standards that make Nigerian addresses consistent, findable and interoperable.',
                'featured_image' => 'images/photos/about-plan.jpg',
                'show_in_nav' => false,
                'show_in_footer' => true,
                'nav_order' => 5,
                'body' => <<<'HTML'
<p class="nac-lead">The national addressing standards make it possible for a letter, a delivery, an emergency response or a verification request to reach the same place using the same information. This page summarises the approved standards and guidelines.</p>
<div class="nac-callout">
<p><strong>Foundation document.</strong> The Nigerian National Addressing Standard and Guidelines (July 2017) is the foundational technical reference. The Secretariat should confirm whether subsequent policy, legislative or institutional changes have superseded any provision.</p>
</div>
<h2 id="street-naming">7.1 Street naming standards</h2>
<ul>
<li>Every street must have one officially approved name, recorded in the local government street register.</li>
<li>Names should be unique within a local government area and should not duplicate existing names with different spellings.</li>
<li>Names should follow the national guideline on honours, commemoration and cultural sensitivity.</li>
<li>Street name signs must be installed at intersections and should be legible day and night.</li>
<li>Renaming requires public consultation and formal approval.</li>
</ul>
<h2 id="property-numbering">7.2 Property and building numbering</h2>
<ul>
<li>Numbers are assigned sequentially from the principal entrance, with odd and even numbers on opposite sides.</li>
<li>Estates, compounds and apartments follow specific numbering rules to ensure every unit is identifiable.</li>
<li>Vacant plots reserved for development receive provisional numbers.</li>
<li>Corner properties take the number of the street where the main entrance is located.</li>
<li>Property owners and local authorities share responsibility for installing and maintaining address numbers.</li>
</ul>
<h2 id="address-formats">7.3 Standard address formats</h2>
<table>
<thead><tr><th>Field</th><th>Example</th><th>Notes</th></tr></thead>
<tbody>
<tr><td>Property number</td><td>12A</td><td>Official number and approved suffix</td></tr>
<tr><td>Street name</td><td>Constitution Avenue</td><td>As approved in the street register</td></tr>
<tr><td>Area / district</td><td>Central Business District</td><td>Neighbourhood or district</td></tr>
<tr><td>Local government</td><td>Abuja Municipal Area Council</td><td>LGA of the property</td></tr>
<tr><td>State</td><td>Federal Capital Territory</td><td>State or FCT</td></tr>
<tr><td>Postcode</td><td>900211</td><td>Nigerian postcode, where applicable</td></tr>
<tr><td>Digital reference</td><td>NG-FC-AMAC-4K7Q</td><td>Pilot digital address reference</td></tr>
</tbody>
</table>
<p>Standard formats are provided for urban residential properties, rural properties, businesses, government institutions and postal deliveries.</p>
<h2 id="change-of-address">7.4 Change of address</h2>
<p>Changes arising from relocation, renumbering, street renaming or correction of an incorrect address are handled by the responsible local government authority. Supporting documentation may be required, and changes are recorded in the local register before consolidation at state and national level.</p>
<h2 id="rural-urban">7.5 Rural and urban addressing</h2>
<p>Urban addressing relies on street names, property numbers, estates and building numbering. Rural addressing combines community and landmark references, property numbers and geographic coordinates, supported by local consultation.</p>
<h2 id="postcodes">7.6 Nigerian Postcode System</h2>
<p>The Nigerian Postcode System identifies delivery areas and supports postal, courier and logistics services. Postcodes are integrated with street and property records so that addresses can be validated against the postcode structure.</p>
<div class="nac-callout">
<p><strong>Download the standard.</strong> The complete standards and guidelines are available in the <a href="/resources/publications">publications library</a>. Printed copies can be requested from the Secretariat.</p>
</div>
HTML,
            ],
            [
                'title' => 'Stakeholders and Partnerships',
                'slug' => 'stakeholders',
                'subtitle' => 'National addressing is a whole-of-government and whole-of-economy initiative.',
                'excerpt' => 'How federal, state and local government institutions, the private sector and knowledge partners contribute to the National Addressing System.',
                'featured_image' => 'images/photos/workshop.jpg',
                'show_in_nav' => false,
                'show_in_footer' => true,
                'nav_order' => 6,
                'body' => <<<'HTML'
<p class="nac-lead">National addressing is a shared responsibility. The National Addressing System depends on coordination across federal, state and local government institutions, the private sector and development and knowledge partners.</p>
<h2>Stakeholder categories</h2>
<div class="nac-grid nac-grid-3">
<div class="nac-card"><h3>Federal Government</h3><p>Relevant federal ministries, agencies and institutions responsible for communications, identity, population, statistics, planning and security.</p></div>
<div class="nac-card"><h3>State Government</h3><p>State governments, ministries, State Addressing Committees and state GIS units responsible for consolidation and oversight.</p></div>
<div class="nac-card"><h3>Local Government</h3><p>Local Government Councils and addressing teams responsible for street naming, property numbering and local data generation.</p></div>
<div class="nac-card"><h3>Private Sector</h3><p>Courier companies, telecommunications operators, financial institutions, utility providers and logistics operators.</p></div>
<div class="nac-card"><h3>Development and Knowledge Partners</h3><p>Universities, research institutions, non-governmental organisations and development organisations.</p></div>
<div class="nac-card"><h3>Professional Bodies</h3><p>Surveyors, planners, geographers, GIS professionals and other practitioners who apply addressing standards.</p></div>
</div>
<h2>Partnership opportunities</h2>
<ul>
<li>Technical collaboration on standards, GIS and address data.</li>
<li>Participation in pilots for address verification and digital addressing.</li>
<li>Support for capacity building and public awareness.</li>
<li>Research and knowledge exchange on national addressing.</li>
<li>Private-sector participation in service delivery and infrastructure.</li>
</ul>
<h2>Stakeholder engagement activities</h2>
<p>The Council convenes stakeholder forums, technical working groups and consultations on standards, implementation and data governance. These engagements provide a channel for institutions to contribute to the development of the national addressing system.</p>
<h2>Become a stakeholder</h2>
<p>Organisations interested in supporting the national addressing programme can contact the Secretariat. Tell us about your institution, your area of expertise and how you would like to contribute.</p>
<p><a href="/contact?category=Partnership%20opportunities" class="nac-button">Become a stakeholder</a> <a href="/contact" class="nac-button nac-button-outline">Contact the Council</a></p>
HTML,
            ],
            [
                'title' => 'Capacity Building and Public Awareness',
                'slug' => 'capacity-building',
                'subtitle' => 'Building the skills and public understanding needed to sustain the system.',
                'excerpt' => 'Training for addressing professionals and public awareness on why standardised addresses matter.',
                'featured_image' => 'images/photos/community.jpg',
                'show_in_nav' => false,
                'show_in_footer' => true,
                'nav_order' => 7,
                'body' => <<<'HTML'
<p class="nac-lead">A national addressing system depends on skilled professionals and an informed public. The Council promotes technical capacity and public understanding across the country.</p>
<h2>Capacity building</h2>
<ul>
<li>Training of GIS professionals.</li>
<li>Training of land surveyors and cartographers.</li>
<li>Street addressing and property numbering training.</li>
<li>GPS and geospatial data collection.</li>
<li>Address database management and data quality.</li>
<li>Training for State and Local Government Addressing Teams.</li>
</ul>
<h2>Public awareness</h2>
<ul>
<li>National sensitisation campaigns.</li>
<li>Community engagement with traditional and religious leaders.</li>
<li>Public education on the importance of addresses.</li>
<li>Awareness of the Nigerian Postcode System.</li>
<li>Educational materials and publications.</li>
<li>Media campaigns and stakeholder forums.</li>
</ul>
<h2>Media and learning materials</h2>
<p>Downloadable brochures, educational videos, infographics and presentation materials are published through the resources library as they are approved for public use.</p>
<div class="nac-callout">
<p><strong>Partner with us.</strong> Professional bodies, universities, media organisations and development partners can support training and public awareness. <a href="/contact?category=Partnership%20opportunities">Contact the Secretariat</a>.</p>
</div>
HTML,
            ],
            [
                'title' => 'Governance',
                'slug' => 'governance',
                'subtitle' => 'Clear structures, defined accountabilities and open processes.',
                'excerpt' => 'The Council, National Addressing System Committee, Secretariat and subnational structures that guide national addressing.',
                'featured_image' => 'images/photos/meeting.jpg',
                'show_in_nav' => false,
                'show_in_footer' => true,
                'nav_order' => 8,
                'body' => <<<'HTML'
<p class="nac-lead">Good governance is essential to the credibility of national address data. The national addressing framework operates through a clear structure of strategic oversight, coordination, administration and local delivery.</p>
<div class="nac-grid nac-grid-2">
<div class="nac-card"><h3>National Addressing Council</h3><p>Provides strategic direction, policy guidance and oversight for the National Addressing System.</p></div>
<div class="nac-card"><h3>National Addressing System Committee</h3><p>Coordinates implementation across federal, state and local government institutions.</p></div>
<div class="nac-card"><h3>Secretariat</h3><p>Provides administrative, technical and programme coordination support to the Council and Committee.</p></div>
<div class="nac-card"><h3>State Addressing Committees</h3><p>Coordinate implementation within states, oversee local teams and report progress.</p></div>
<div class="nac-card"><h3>Local Government Addressing Implementation Committees</h3><p>Lead street naming, property numbering, community consultation and local data generation.</p></div>
<div class="nac-card"><h3>Technical working groups</h3><p>Support standards, GIS, data governance, stakeholder engagement and capacity building.</p></div>
</div>
<h2>Accountability</h2>
<p>The Council publishes programme information, standards, reports and implementation updates. Administrative and procurement processes follow applicable public service rules, and addressing data is managed under security, privacy and confidentiality requirements.</p>
<div class="nac-callout">
<p><strong>Current arrangements.</strong> Governance structures described here reflect the framework in the 2017 Standard. The Secretariat should confirm current membership and reporting arrangements before publication of official appointments.</p>
</div>
HTML,
            ],
            [
                'title' => 'Careers',
                'slug' => 'careers',
                'subtitle' => 'Build a national institution that will outlast all of us.',
                'excerpt' => 'Join a multidisciplinary team working on one of Nigeria\'s most important public data programmes.',
                'featured_image' => 'images/photos/team.jpg',
                'show_in_nav' => false,
                'show_in_footer' => true,
                'nav_order' => 9,
                'body' => <<<'HTML'
<p>The National Addressing Council brings together surveyors, geographers, data engineers, lawyers, policy specialists and communications professionals. We are building a national institution and we hire people who want to solve hard public problems at scale.</p>
<h2>Current openings</h2>
<ul>
<li><strong>Geospatial Data Analyst</strong> — Abuja. Support the capture, validation and maintenance of street and property data.</li>
<li><strong>Address Standards Officer</strong> — Abuja. Review state street registers and advise on compliance with national standards.</li>
<li><strong>Communications Officer</strong> — Abuja. Develop public information campaigns and manage stakeholder communications.</li>
</ul>
<h2>How to apply</h2>
<p>Send a cover letter and curriculum vitae to <a href="mailto:careers@nac.gov.ng">careers@nac.gov.ng</a> quoting the role in the subject line. Only shortlisted candidates will be contacted.</p>
<p>The Council is an equal opportunity employer. We do not charge any fee at any stage of the recruitment process.</p>
HTML,
            ],
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy',
                'subtitle' => 'How the Council collects, uses and protects personal information.',
                'excerpt' => 'Our commitment to lawful, transparent and responsible handling of personal data.',
                'show_in_nav' => false,
                'show_in_footer' => true,
                'nav_order' => 10,
                'body' => <<<'HTML'
<p>This policy explains how the National Addressing Council collects, uses and protects personal information in the course of delivering its mandate.</p>
<h2>Information we collect</h2>
<p>We may collect names, contact details, organisation details, property information and correspondence submitted through this website or our service channels. We collect only the information required to deliver a service or respond to an enquiry.</p>
<h2>How we use information</h2>
<ul>
<li>To respond to enquiries and service requests.</li>
<li>To operate and maintain the National Addressing Database.</li>
<li>To improve the quality and coverage of address data.</li>
<li>To meet legal and reporting obligations.</li>
</ul>
<h2>Protection of information</h2>
<p>We apply administrative and technical safeguards, restrict access on a need-to-know basis, and retain information only for as long as necessary. We do not sell personal information. Access to operational address records is controlled and audited.</p>
<h2>Your rights</h2>
<p>You may request access to, correction of, or deletion of personal information held about you, subject to legal requirements. Requests can be sent to <a href="mailto:privacy@nac.gov.ng">privacy@nac.gov.ng</a>.</p>
HTML,
            ],
            [
                'title' => 'Terms of Use',
                'slug' => 'terms',
                'subtitle' => 'Conditions governing the use of this website.',
                'excerpt' => 'Please review these terms before using the National Addressing Council website.',
                'show_in_nav' => false,
                'show_in_footer' => true,
                'nav_order' => 11,
                'body' => <<<'HTML'
<p>By accessing this website you agree to these terms of use. If you do not agree, please discontinue use of the site.</p>
<h2>Use of content</h2>
<p>Content on this website is provided for general information. You may reproduce material for non-commercial public interest purposes provided the source is acknowledged. Commercial reuse requires written permission.</p>
<h2>Accuracy</h2>
<p>We take reasonable steps to ensure that information is accurate and current. However, the Council does not warrant that all content is free of error or omission, and address data should be verified through official channels before being relied upon.</p>
<h2>Acceptable use</h2>
<ul>
<li>Do not attempt to gain unauthorised access to systems or data.</li>
<li>Do not submit false, misleading or unlawful information.</li>
<li>Do not use the site in a way that interferes with its availability or security.</li>
</ul>
<h2>Governing law</h2>
<p>These terms are governed by the laws of the Federal Republic of Nigeria.</p>
HTML,
            ],
            [
                'title' => 'Accessibility',
                'slug' => 'accessibility',
                'subtitle' => 'A website designed to work for everyone.',
                'excerpt' => 'Our accessibility commitments and how to report a barrier.',
                'show_in_nav' => false,
                'show_in_footer' => true,
                'nav_order' => 12,
                'body' => <<<'HTML'
<p>The National Addressing Council is committed to making this website accessible to the widest possible audience, including people with disabilities and users on slow connections.</p>
<h2>What we have done</h2>
<ul>
<li>Used semantic headings, landmarks and a skip-to-content link.</li>
<li>Maintained high colour contrast across text and interface elements.</li>
<li>Provided visible keyboard focus states and keyboard-operable navigation.</li>
<li>Added descriptive alternative text to meaningful images.</li>
<li>Designed responsive layouts that work on small screens.</li>
</ul>
<h2>Reporting a barrier</h2>
<p>If you experience difficulty using any part of this website, please contact <a href="mailto:accessibility@nac.gov.ng">accessibility@nac.gov.ng</a> and describe the page and the issue. We will respond within five working days.</p>
HTML,
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(
                ['slug' => $page['slug']],
                [...$page, 'status' => 'published', 'template' => 'default', 'meta_title' => $page['title'], 'meta_description' => $page['excerpt']]
            );
        }
    }
}
