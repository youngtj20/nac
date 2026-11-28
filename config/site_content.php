<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Editable site content
    |--------------------------------------------------------------------------
    |
    | Fields are stored in the settings table under "content.{key}". The
    | default value is used whenever no saved value exists. Image defaults
    | are paths inside the public directory.
    |
    */

    'fields' => [
        // Brand and shared interface copy
        'global.logo' => ['label' => 'Site logo', 'type' => 'image', 'default' => 'images/nac-logo.png', 'hint' => 'Used in the header, footer and CMS sidebar.'],
        'global.favicon' => ['label' => 'Browser icon', 'type' => 'image', 'default' => 'images/favicon-32.png', 'hint' => 'Square PNG recommended. Used as the browser and mobile icon.'],
        'global.login_background' => ['label' => 'Admin sign-in background', 'type' => 'image', 'default' => 'images/photos/aerial.jpg', 'hint' => 'Background photograph on the administration sign-in screen.'],
        'global.brand_name' => ['label' => 'Brand name', 'type' => 'text', 'default' => 'National Addressing Council'],
        'global.brand_parent' => ['label' => 'Parent country line', 'type' => 'text', 'default' => 'Federal Republic of Nigeria'],
        'global.share_image' => ['label' => 'Default social share image', 'type' => 'image', 'default' => 'images/photos/hero-city.jpg'],
        'global.page_eyebrow' => ['label' => 'Page hero eyebrow', 'type' => 'text', 'default' => 'National Addressing Council'],
        'global.header_verify_full' => ['label' => 'Header verification button (wide)', 'type' => 'text', 'default' => 'Address Verification'],
        'global.header_verify_short' => ['label' => 'Header verification button (compact)', 'type' => 'text', 'default' => 'Verify'],
        'global.sample_code' => ['label' => 'Sample digital address code', 'type' => 'text', 'default' => 'NG-FC-AMAC-4K7Q'],
        'global.sample_address' => ['label' => 'Sample digital address location', 'type' => 'text', 'default' => 'Constitution Avenue, Abuja'],
        'global.newsletter_eyebrow' => ['label' => 'Newsletter eyebrow', 'type' => 'text', 'default' => 'NAC updates'],
        'global.newsletter_heading' => ['label' => 'Newsletter heading', 'type' => 'text', 'default' => 'Standards, programme updates and new publications — in your inbox.'],
        'global.newsletter_placeholder' => ['label' => 'Newsletter email placeholder', 'type' => 'text', 'default' => 'Your email address'],
        'global.newsletter_button' => ['label' => 'Newsletter button label', 'type' => 'text', 'default' => 'Subscribe'],
        'global.newsletter_note' => ['label' => 'Newsletter privacy note', 'type' => 'text', 'default' => 'We respect your privacy. Unsubscribe at any time.'],
        'global.portal_label' => ['label' => 'Footer portal label', 'type' => 'text', 'default' => 'NAC Portal'],
        'global.footer_verify_label' => ['label' => 'Footer verification label', 'type' => 'text', 'default' => 'Address verification'],
        'global.footer_enquiry_label' => ['label' => 'Footer enquiry link label', 'type' => 'text', 'default' => 'Send an enquiry'],
        'global.footer_legal' => ['label' => 'Footer legal line', 'type' => 'text', 'default' => 'Official website of the Federal Republic of Nigeria'],
        'global.copyright' => ['label' => 'Footer copyright text', 'type' => 'text', 'default' => 'National Addressing Council. All rights reserved.'],

        // Homepage hero
        'home.hero.highlight' => ['label' => 'Highlighted phrase in slide titles', 'type' => 'text', 'default' => 'National Addressing System', 'hint' => 'Matched inside the slide title and styled with the mint highlight.'],
        'home.hero.fallback_image' => ['label' => 'Fallback hero image', 'type' => 'image', 'default' => 'images/photos/hero-city.jpg'],
        'home.hero.explore_label' => ['label' => 'Secondary slide label', 'type' => 'text', 'default' => 'Explore'],
        'home.hero.resources_label' => ['label' => 'Hero resources link', 'type' => 'text', 'default' => 'Access resources'],
        'home.hero.stakeholder_label' => ['label' => 'Hero stakeholder link', 'type' => 'text', 'default' => 'Become a stakeholder'],
        'home.hero.trust_one' => ['label' => 'Hero trust item 1', 'type' => 'text', 'default' => 'National institution'],
        'home.hero.trust_two' => ['label' => 'Hero trust item 2', 'type' => 'text', 'default' => 'Standards-led'],
        'home.hero.trust_three' => ['label' => 'Hero trust item 3', 'type' => 'text', 'default' => '36 states and the FCT'],
        'home.hero.image_badge_top' => ['label' => 'Hero image badge (top)', 'type' => 'text', 'default' => 'National Addressing Programme'],
        'home.hero.image_badge_bottom' => ['label' => 'Hero image badge (bottom)', 'type' => 'text', 'default' => '06 priority areas'],
        'home.hero.verify_label' => ['label' => 'Floating verification card label', 'type' => 'text', 'default' => 'Address verification'],
        'home.hero.verify_badge' => ['label' => 'Floating verification badge', 'type' => 'text', 'default' => 'Pilot'],
        'home.hero.verify_link_label' => ['label' => 'Floating verification link', 'type' => 'text', 'default' => 'Check an address'],
        'home.hero.slider_label' => ['label' => 'Slider footer label', 'type' => 'text', 'default' => 'NATIONAL ADDRESSING COUNCIL'],

        // Homepage: why addressing matters
        'home.why.eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'default' => 'Why national addressing matters'],
        'home.why.heading' => ['label' => 'Heading', 'type' => 'text', 'default' => 'Addresses are national infrastructure.'],
        'home.why.description' => ['label' => 'Description', 'type' => 'textarea', 'default' => 'A standardised address is the starting point for service delivery, planning, security and economic participation. These six priorities reflect the benefits of a reliable national addressing system.'],

        // Homepage: about
        'home.about.eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'default' => 'About the Council'],
        'home.about.heading' => ['label' => 'Heading', 'type' => 'text', 'default' => 'A coherent, standardised framework for every location.'],
        'home.about.body' => ['label' => 'Description', 'type' => 'textarea', 'default' => "The National Addressing Council provides strategic direction and policy guidance for the development and implementation of Nigeria's National Addressing System. The Council seeks to establish a coherent framework for identifying, locating and managing addresses across urban and rural communities."],
        'home.about.points' => ['label' => 'Key points', 'type' => 'textarea', 'default' => "Strategic direction and policy guidance for national addressing\nNational standards for street naming, property numbering and address data\nCoordination across federal, state and local government institutions", 'hint' => 'One point per line.'],
        'home.about.image' => ['label' => 'Section image', 'type' => 'image', 'default' => 'images/photos/street.jpg'],
        'home.about.stat_label' => ['label' => 'Coverage badge label', 'type' => 'text', 'default' => 'States and the FCT'],
        'home.about.standard_label' => ['label' => 'Standard badge label', 'type' => 'text', 'default' => 'Foundation standard'],
        'home.about.standard_value' => ['label' => 'Standard badge value', 'type' => 'text', 'default' => '2017'],
        'home.about.cta_label' => ['label' => 'Primary button label', 'type' => 'text', 'default' => 'About the Council'],
        'home.about.secondary_eyebrow' => ['label' => 'Secondary button eyebrow', 'type' => 'text', 'default' => 'Discover'],
        'home.about.secondary_label' => ['label' => 'Secondary button label', 'type' => 'text', 'default' => 'Our mandate'],

        // Homepage: programme band
        'home.band.eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'default' => 'National Addressing Programme'],
        'home.band.heading' => ['label' => 'Heading', 'type' => 'text', 'default' => 'Six priorities. One national standard.'],
        'home.band.description' => ['label' => 'Description', 'type' => 'textarea', 'default' => 'From street naming and property numbering to digital addressing and state implementation, the programme areas translate the national standard into practical delivery.'],
        'home.band.points' => ['label' => 'Checklist', 'type' => 'textarea', 'default' => "Street naming standards\nProperty numbering\nDigital and geospatial addressing\nNational postcode integration\nState and LGA implementation\nPublic awareness and capacity", 'hint' => 'One item per line.'],
        'home.band.image' => ['label' => 'Section image', 'type' => 'image', 'default' => 'images/photos/aerial.jpg'],
        'home.band.stat_value' => ['label' => 'Image badge value', 'type' => 'text', 'default' => '06'],
        'home.band.stat_label' => ['label' => 'Image badge label', 'type' => 'text', 'default' => 'Priority programme areas'],
        'home.band.cta_label' => ['label' => 'Button label', 'type' => 'text', 'default' => 'Explore all programmes'],

        // Homepage: programme list heading
        'home.programmes.eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'default' => 'Programme areas'],
        'home.programmes.title' => ['label' => 'Heading', 'type' => 'text', 'default' => 'From national standards to local delivery'],
        'home.programmes.description' => ['label' => 'Description', 'type' => 'textarea', 'default' => 'Each programme has a defined objective, implementation approach and set of partners. Together they form the delivery framework for the National Addressing System.'],
        'home.programmes.link_label' => ['label' => 'Section link label', 'type' => 'text', 'default' => 'All programmes'],

        // Homepage: coverage
        'home.coverage.eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'default' => 'National coverage'],
        'home.coverage.heading' => ['label' => 'Heading', 'type' => 'text', 'default' => 'A national system, delivered across states and LGAs.'],
        'home.coverage.description' => ['label' => 'Description', 'type' => 'textarea', 'default' => 'Implementation depends on State Addressing Committees and local government addressing teams. The tracker below provides an indicative view of engagement, assessment and implementation across the 36 states and the Federal Capital Territory.'],
        'home.coverage.stat_one_value' => ['label' => 'Statistic 1 value', 'type' => 'text', 'default' => '37'],
        'home.coverage.stat_one_label' => ['label' => 'Statistic 1 label', 'type' => 'text', 'default' => 'Jurisdictions'],
        'home.coverage.stat_two_value' => ['label' => 'Statistic 2 value', 'type' => 'text', 'default' => '774'],
        'home.coverage.stat_two_label' => ['label' => 'Statistic 2 label', 'type' => 'text', 'default' => 'Local government areas'],
        'home.coverage.stat_three_label' => ['label' => 'Statistic 3 label', 'type' => 'text', 'default' => 'Committees constituted'],
        'home.coverage.legend_advanced' => ['label' => 'Legend: advanced', 'type' => 'text', 'default' => 'Advanced'],
        'home.coverage.legend_implementation' => ['label' => 'Legend: implementation', 'type' => 'text', 'default' => 'Implementation'],
        'home.coverage.legend_assessment' => ['label' => 'Legend: assessment', 'type' => 'text', 'default' => 'Assessment'],
        'home.coverage.legend_engagement' => ['label' => 'Legend: engagement', 'type' => 'text', 'default' => 'Engagement'],
        'home.coverage.note' => ['label' => 'Tracker note', 'type' => 'textarea', 'default' => 'Indicative implementation tracker for demonstration. Verified figures are maintained by the Secretariat.'],
        'home.coverage.cta_label' => ['label' => 'Button label', 'type' => 'text', 'default' => 'Explore states and LGAs'],
        'home.coverage.map_caption' => ['label' => 'Map caption', 'type' => 'text', 'default' => 'Nigeria: 36 states and the Federal Capital Territory'],
        'home.coverage.map_attribution' => ['label' => 'Map attribution', 'type' => 'text', 'default' => 'Boundaries: geoBoundaries / GRID3 (CC BY 4.0)'],

        // Homepage: address verification
        'home.verify.eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'default' => 'Address verification · pilot'],
        'home.verify.heading' => ['label' => 'Heading', 'type' => 'text', 'default' => 'Check an address against the national register.'],
        'home.verify.description' => ['label' => 'Description', 'type' => 'textarea', 'default' => 'Search a digital address reference, street, area, LGA or state. The public lookup is a pilot service; verified institutional access will be delivered in a later phase.'],
        'home.verify.trust_one' => ['label' => 'Trust item 1', 'type' => 'text', 'default' => 'Free to search'],
        'home.verify.trust_two' => ['label' => 'Trust item 2', 'type' => 'text', 'default' => 'Privacy protected'],
        'home.verify.trust_three' => ['label' => 'Trust item 3', 'type' => 'text', 'default' => '43 pilot records'],
        'home.verify.form_label' => ['label' => 'Search field label', 'type' => 'text', 'default' => 'Find an address record'],
        'home.verify.placeholder' => ['label' => 'Search placeholder', 'type' => 'text', 'default' => 'Code, street, area or LGA'],
        'home.verify.submit_label' => ['label' => 'Search button label', 'type' => 'text', 'default' => 'Search'],
        'home.verify.sample_label' => ['label' => 'Sample label', 'type' => 'text', 'default' => 'Sample digital reference'],
        'home.verify.view_label' => ['label' => 'View record link label', 'type' => 'text', 'default' => 'View record'],

        // Homepage: news
        'home.news.eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'default' => 'News and media'],
        'home.news.title' => ['label' => 'Heading', 'type' => 'text', 'default' => 'Latest from the Council'],
        'home.news.description' => ['label' => 'Description', 'type' => 'textarea', 'default' => 'Institutional updates, programme progress, state implementation and stakeholder engagements.'],
        'home.news.link_label' => ['label' => 'Section link label', 'type' => 'text', 'default' => 'All news'],
        'home.news.view_all_label' => ['label' => 'View all label', 'type' => 'text', 'default' => 'View all news and media'],

        // Homepage: publications
        'home.publications.eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'default' => 'Resources'],
        'home.publications.title' => ['label' => 'Heading', 'type' => 'text', 'default' => 'Standards, policies and reports.'],
        'home.publications.description' => ['label' => 'Description', 'type' => 'textarea', 'default' => 'The national standard, policy documents, implementation guidance and reports are available in the publications library. All documents are free to download.'],
        'home.publications.callout_title' => ['label' => 'Featured document title', 'type' => 'text', 'default' => 'Nigerian National Addressing Standard and Guidelines (2017)'],
        'home.publications.callout_body' => ['label' => 'Featured document description', 'type' => 'textarea', 'default' => 'The foundational technical reference for street naming, property numbering, address formats and the national database.'],
        'home.publications.callout_link' => ['label' => 'Featured document link', 'type' => 'text', 'default' => 'Open the publications library'],
        'home.publications.browse_label' => ['label' => 'Browse all label', 'type' => 'text', 'default' => 'Browse all publications'],

        // Homepage: stakeholder CTA
        'home.cta.eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'default' => 'Stakeholder engagement'],
        'home.cta.heading' => ['label' => 'Heading', 'type' => 'text', 'default' => 'Building a reliable national addressing system requires collaboration.'],
        'home.cta.description' => ['label' => 'Description', 'type' => 'textarea', 'default' => 'Government, businesses, communities and citizens all have a role to play. Join the national conversation on standards, implementation and digital addressing.'],
        'home.cta.primary_label' => ['label' => 'Primary button label', 'type' => 'text', 'default' => 'Become a stakeholder'],
        'home.cta.secondary_label' => ['label' => 'Secondary button label', 'type' => 'text', 'default' => 'Contact the Council'],
        'home.cta.tertiary_label' => ['label' => 'Tertiary link label', 'type' => 'text', 'default' => 'Partnership opportunities'],

        // Homepage: partners
        'home.partners.heading' => ['label' => 'Heading', 'type' => 'text', 'default' => 'Working with institutions across government and industry'],
        'home.partners.subheading' => ['label' => 'Subheading', 'type' => 'text', 'default' => 'Coordination across the national addressing ecosystem'],

        // Page headers
        'page.news.eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'default' => 'News and media'],
        'page.news.title' => ['label' => 'Title', 'type' => 'text', 'default' => 'Council news and programme updates'],
        'page.news.subtitle' => ['label' => 'Subtitle', 'type' => 'textarea', 'default' => 'Institutional announcements, national addressing programme progress, state implementation updates, press releases, events and stakeholder engagements.'],
        'page.news.image' => ['label' => 'Header image', 'type' => 'image', 'default' => 'images/photos/workshop.jpg'],
        'page.news.article_eyebrow' => ['label' => 'Article fallback eyebrow', 'type' => 'text', 'default' => 'News & media'],
        'page.programmes.eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'default' => 'Programmes and initiatives'],
        'page.programmes.title' => ['label' => 'Title', 'type' => 'text', 'default' => 'Programme areas'],
        'page.programmes.subtitle' => ['label' => 'Subtitle', 'type' => 'textarea', 'default' => 'From national street naming and property numbering to digital addressing, postcodes, state implementation and public awareness — these are the priority areas that translate the national standard into delivery.'],
        'page.programmes.image' => ['label' => 'Header image', 'type' => 'image', 'default' => 'images/photos/aerial.jpg'],
        'page.programme_profile.eyebrow' => ['label' => 'Programme profile eyebrow', 'type' => 'text', 'default' => 'Programme'],
        'page.publications.eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'default' => 'Resources'],
        'page.publications.title' => ['label' => 'Title', 'type' => 'text', 'default' => 'Publications and resources'],
        'page.publications.subtitle' => ['label' => 'Subtitle', 'type' => 'textarea', 'default' => 'Policies, the national standard, guidelines, technical guidance, reports, toolkits and awareness materials produced by the National Addressing Council.'],
        'page.publications.image' => ['label' => 'Header image', 'type' => 'image', 'default' => 'images/photos/about-plan.jpg'],
        'page.states.eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'default' => 'States and LGAs'],
        'page.states.title' => ['label' => 'Title', 'type' => 'text', 'default' => 'National coverage'],
        'page.states.subtitle' => ['label' => 'Subtitle', 'type' => 'textarea', 'default' => 'Implementation depends on State Addressing Committees and local government addressing teams. Explore engagement, assessment and implementation across the 36 states and the Federal Capital Territory.'],
        'page.states.image' => ['label' => 'Header image', 'type' => 'image', 'default' => 'images/photos/aerial.jpg'],
        'page.state_profile.eyebrow' => ['label' => 'State profile eyebrow', 'type' => 'text', 'default' => 'State profile'],
        'page.state_profile.image' => ['label' => 'State profile header image', 'type' => 'image', 'default' => 'images/photos/hero-map.jpg'],
        'page.faqs.eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'default' => 'Resources'],
        'page.faqs.title' => ['label' => 'Title', 'type' => 'text', 'default' => 'Frequently asked questions'],
        'page.faqs.subtitle' => ['label' => 'Subtitle', 'type' => 'textarea', 'default' => 'Clear answers about the National Addressing System, addressing standards, property addresses, verification and the roles of government and stakeholders.'],
        'page.faqs.image' => ['label' => 'Header image', 'type' => 'image', 'default' => 'images/photos/meeting.jpg'],
        'page.gallery.eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'default' => 'Media centre'],
        'page.gallery.title' => ['label' => 'Title', 'type' => 'text', 'default' => 'Photo gallery'],
        'page.gallery.subtitle' => ['label' => 'Subtitle', 'type' => 'textarea', 'default' => 'Moments from our summits, field programmes and community engagements across the country.'],
        'page.gallery.image' => ['label' => 'Header image', 'type' => 'image', 'default' => 'images/photos/community.jpg'],
        'page.leadership.eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'default' => 'About the Council'],
        'page.leadership.title' => ['label' => 'Title', 'type' => 'text', 'default' => 'Leadership and governance'],
        'page.leadership.subtitle' => ['label' => 'Subtitle', 'type' => 'textarea', 'default' => 'The Council and Secretariat provide strategic direction, technical coordination and administrative support for the National Addressing System.'],
        'page.leadership.image' => ['label' => 'Header image', 'type' => 'image', 'default' => 'images/photos/team.jpg'],
        'page.contact.eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'default' => 'Contact and stakeholder engagement'],
        'page.contact.title' => ['label' => 'Title', 'type' => 'text', 'default' => 'Contact the Council'],
        'page.contact.subtitle' => ['label' => 'Subtitle', 'type' => 'textarea', 'default' => 'Reach the Secretariat for enquiries about the National Addressing System, state implementation, technical standards, partnerships, media or data access.'],
        'page.contact.image' => ['label' => 'Header image', 'type' => 'image', 'default' => 'images/photos/meeting.jpg'],
        'page.address.eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'default' => 'National Addressing Database'],
        'page.address.title' => ['label' => 'Title', 'type' => 'text', 'default' => 'Address verification'],
        'page.address.subtitle' => ['label' => 'Subtitle', 'type' => 'textarea', 'default' => 'Search the pilot register by digital address reference, street, area, local government or state. Verified institutional access will be delivered in a later phase.'],
        'page.address.image' => ['label' => 'Header image', 'type' => 'image', 'default' => 'images/photos/hero-map.jpg'],
        'page.search.eyebrow' => ['label' => 'Search page eyebrow', 'type' => 'text', 'default' => 'Search'],

        // Contact page
        'contact.form_eyebrow' => ['label' => 'Form eyebrow', 'type' => 'text', 'default' => 'Send an enquiry'],
        'contact.form_heading' => ['label' => 'Form heading', 'type' => 'text', 'default' => 'How can we help?'],
        'contact.form_intro' => ['label' => 'Form introduction', 'type' => 'textarea', 'default' => 'Complete the form and the relevant team will respond. Fields marked with an asterisk are required.'],
        'contact.categories' => ['label' => 'Enquiry categories', 'type' => 'textarea', 'default' => "General enquiry\nState and Local Government implementation\nTechnical and GIS enquiries\nPartnership opportunities\nMedia enquiries\nPolicy and standards\nData access and verification", 'hint' => 'One category per line.'],
        'contact.privacy_note' => ['label' => 'Privacy note', 'type' => 'textarea', 'default' => 'By submitting this form you agree that we may use your details to respond to your enquiry, in line with our'],
        'contact.submit_label' => ['label' => 'Submit button label', 'type' => 'text', 'default' => 'Send enquiry'],
        'contact.office_note' => ['label' => 'Office visit note', 'type' => 'textarea', 'default' => 'Visits are by appointment. Please contact the Secretariat before travelling.'],
        'contact.visit_location' => ['label' => 'Secretariat card location', 'type' => 'text', 'default' => 'Federal Capital Territory, Abuja'],
        'contact.open_maps_label' => ['label' => 'Open maps link label', 'type' => 'text', 'default' => 'Open in maps'],
        'contact.enquiry_label' => ['label' => 'Enquiry categories label', 'type' => 'text', 'default' => 'Enquiry categories'],
        'contact.secretariat_label' => ['label' => 'Secretariat card label', 'type' => 'text', 'default' => 'Secretariat'],
        'contact.media_label' => ['label' => 'Media email label', 'type' => 'text', 'default' => 'Media enquiries'],
        'contact.media_email' => ['label' => 'Media email address', 'type' => 'text', 'default' => 'press@nac.gov.ng'],
        'contact.partnership_label' => ['label' => 'Partnership email label', 'type' => 'text', 'default' => 'Partnerships'],
        'contact.partnership_email' => ['label' => 'Partnership email address', 'type' => 'text', 'default' => 'partnerships@nac.gov.ng'],
        'contact.data_label' => ['label' => 'Data access label', 'type' => 'text', 'default' => 'Data access'],
        'contact.data_email' => ['label' => 'Data access email address', 'type' => 'text', 'default' => 'data@nac.gov.ng'],

        // Address lookup page
        'address.search_placeholder' => ['label' => 'Search placeholder', 'type' => 'text', 'default' => 'Digital address reference, street, area, LGA or state'],
        'address.search_button' => ['label' => 'Search button label', 'type' => 'text', 'default' => 'Search register'],
        'address.how_eyebrow' => ['label' => 'How it works eyebrow', 'type' => 'text', 'default' => 'How it works'],
        'address.how_heading' => ['label' => 'How it works heading', 'type' => 'text', 'default' => 'Reading a digital address reference'],
        'address.how_intro' => ['label' => 'How it works introduction', 'type' => 'textarea', 'default' => 'Each reference is made up of four parts. Together they locate a place from country level down to a specific street or property in the pilot register.'],
        'address.feature_one_title' => ['label' => 'Feature 1 title', 'type' => 'text', 'default' => 'One reference per location'],
        'address.feature_one_text' => ['label' => 'Feature 1 description', 'type' => 'textarea', 'default' => 'Each registered property or landmark receives its own reference. A reference never identifies more than one place.'],
        'address.feature_two_title' => ['label' => 'Feature 2 title', 'type' => 'text', 'default' => 'Permanent and stable'],
        'address.feature_two_text' => ['label' => 'Feature 2 description', 'type' => 'textarea', 'default' => 'References are issued once and retained, giving institutions a stable identifier for verification.'],
        'address.feature_three_title' => ['label' => 'Feature 3 title', 'type' => 'text', 'default' => 'Works with any system'],
        'address.feature_three_text' => ['label' => 'Feature 3 description', 'type' => 'textarea', 'default' => 'Use the reference with maps, delivery platforms or emergency services — even where street names are informal.'],
        'address.feature_four_title' => ['label' => 'Feature 4 title', 'type' => 'text', 'default' => 'Privacy by design'],
        'address.feature_four_text' => ['label' => 'Feature 4 description', 'type' => 'textarea', 'default' => 'Personal details are protected. Public search returns location information only.'],
        'address.callout' => ['label' => 'Pilot service note', 'type' => 'textarea', 'default' => 'This public lookup uses demonstration records. It is not yet the official institutional verification service.'],
        'address.samples_label' => ['label' => 'Samples heading', 'type' => 'text', 'default' => 'Sample references'],
        'address.samples_note' => ['label' => 'Samples note', 'type' => 'text', 'default' => 'Sample records from the public pilot register.'],
        'address.coverage_label' => ['label' => 'Coverage heading', 'type' => 'text', 'default' => 'Pilot coverage'],
        'address.coverage_text' => ['label' => 'Coverage description', 'type' => 'text', 'default' => 'The register currently includes pilot records in:'],
        'address.institutions_label' => ['label' => 'Institutions eyebrow', 'type' => 'text', 'default' => 'Institutions'],
        'address.institutions_heading' => ['label' => 'Institutions heading', 'type' => 'text', 'default' => 'Need verification access?'],
        'address.institutions_body' => ['label' => 'Institutions description', 'type' => 'textarea', 'default' => 'Eligible institutions can register interest in the address verification service.'],
        'address.institutions_cta' => ['label' => 'Institutions link label', 'type' => 'text', 'default' => 'Contact the Secretariat'],
        'address.no_results_heading' => ['label' => 'No results heading', 'type' => 'text', 'default' => 'This area may not be in the pilot register yet'],
        'address.no_results_body' => ['label' => 'No results description', 'type' => 'textarea', 'default' => 'Coverage is expanding as states and local governments submit verified records. You can report a missing street or ask the Secretariat to check an area.'],
        'address.report_label' => ['label' => 'Report missing address label', 'type' => 'text', 'default' => 'Report a missing address'],
        'address.standards_label' => ['label' => 'Read standards label', 'type' => 'text', 'default' => 'Read the standards'],

        // FAQs page
        'faqs.help_heading' => ['label' => 'Help card heading', 'type' => 'text', 'default' => 'Still have a question?'],
        'faqs.help_body' => ['label' => 'Help card description', 'type' => 'textarea', 'default' => 'Our information desk can help with address records, street naming and verification.'],
        'faqs.help_cta' => ['label' => 'Help card button', 'type' => 'text', 'default' => 'Contact us'],
        'faqs.links_label' => ['label' => 'Useful links heading', 'type' => 'text', 'default' => 'Useful links'],

        // Leadership page
        'leadership.intro_eyebrow' => ['label' => 'Intro eyebrow', 'type' => 'text', 'default' => 'Institutional leadership'],
        'leadership.intro_heading' => ['label' => 'Intro heading', 'type' => 'text', 'default' => 'Experienced leadership, one national mission.'],
        'leadership.intro_body' => ['label' => 'Intro description', 'type' => 'textarea', 'default' => 'The Council brings together federal institutions, state representatives and technical experts. The Secretariat supports delivery through programme coordination, standards, stakeholder engagement and reporting.'],
        'leadership.note' => ['label' => 'Profile note', 'type' => 'textarea', 'default' => 'Official appointments, photographs and designations are published following confirmation by the Secretariat. Illustrative profiles are shown here for demonstration.'],
        'leadership.governance_heading' => ['label' => 'Governance card heading', 'type' => 'text', 'default' => 'How the Council is governed'],
        'leadership.governance_body' => ['label' => 'Governance card description', 'type' => 'text', 'default' => 'Read about the Council, Committee, Secretariat and subnational structures.'],
        'leadership.governance_cta' => ['label' => 'Governance button label', 'type' => 'text', 'default' => 'Governance structure'],

        // Programmes index
        'programmes.approach_eyebrow' => ['label' => 'Approach eyebrow', 'type' => 'text', 'default' => 'How we work'],
        'programmes.approach_heading' => ['label' => 'Approach heading', 'type' => 'text', 'default' => 'A single system, delivered in three layers'],
        'programmes.approach_description' => ['label' => 'Approach description', 'type' => 'textarea', 'default' => 'Standards, a maintained register and trusted verification are the foundation of everything we do.'],

        // Publications index
        'publications.note_heading' => ['label' => 'Information desk heading', 'type' => 'text', 'default' => 'Need a printed copy or an alternative format?'],
        'publications.note_body' => ['label' => 'Information desk description', 'type' => 'text', 'default' => 'Contact the information desk and we will assist.'],
        'publications.note_cta' => ['label' => 'Information desk button', 'type' => 'text', 'default' => 'Contact the Council'],
    ],

    'groups' => [
        'global' => ['label' => 'Brand, header and footer', 'description' => 'Site identity, shared buttons and newsletter copy.', 'fields' => [
            'global.logo', 'global.favicon', 'global.login_background', 'global.brand_name', 'global.brand_parent', 'global.share_image', 'global.page_eyebrow',
            'global.header_verify_full', 'global.header_verify_short', 'global.sample_code', 'global.sample_address',
            'global.newsletter_eyebrow', 'global.newsletter_heading', 'global.newsletter_placeholder', 'global.newsletter_button',
            'global.newsletter_note', 'global.portal_label', 'global.footer_verify_label', 'global.footer_enquiry_label',
            'global.footer_legal', 'global.copyright',
        ]],
        'home_hero' => ['label' => 'Homepage — Hero', 'description' => 'Extra labels and image around the editable hero slides.', 'fields' => [
            'home.hero.highlight', 'home.hero.fallback_image', 'home.hero.explore_label', 'home.hero.resources_label',
            'home.hero.stakeholder_label', 'home.hero.trust_one', 'home.hero.trust_two', 'home.hero.trust_three',
            'home.hero.image_badge_top', 'home.hero.image_badge_bottom', 'home.hero.verify_label', 'home.hero.verify_badge',
            'home.hero.verify_link_label', 'home.hero.slider_label',
        ]],
        'home_why' => ['label' => 'Homepage — Why addressing matters', 'fields' => ['home.why.eyebrow', 'home.why.heading', 'home.why.description']],
        'home_about' => ['label' => 'Homepage — About the Council', 'fields' => [
            'home.about.eyebrow', 'home.about.heading', 'home.about.body', 'home.about.points', 'home.about.image',
            'home.about.stat_label', 'home.about.standard_label', 'home.about.standard_value', 'home.about.cta_label',
            'home.about.secondary_eyebrow', 'home.about.secondary_label',
        ]],
        'home_band' => ['label' => 'Homepage — Programme band', 'fields' => [
            'home.band.eyebrow', 'home.band.heading', 'home.band.description', 'home.band.points', 'home.band.image',
            'home.band.stat_value', 'home.band.stat_label', 'home.band.cta_label',
        ]],
        'home_programmes' => ['label' => 'Homepage — Programme list', 'fields' => [
            'home.programmes.eyebrow', 'home.programmes.title', 'home.programmes.description', 'home.programmes.link_label',
        ]],
        'home_coverage' => ['label' => 'Homepage — National coverage', 'fields' => [
            'home.coverage.eyebrow', 'home.coverage.heading', 'home.coverage.description', 'home.coverage.stat_one_value',
            'home.coverage.stat_one_label', 'home.coverage.stat_two_value', 'home.coverage.stat_two_label',
            'home.coverage.stat_three_label', 'home.coverage.legend_advanced', 'home.coverage.legend_implementation',
            'home.coverage.legend_assessment', 'home.coverage.legend_engagement', 'home.coverage.note',
            'home.coverage.cta_label', 'home.coverage.map_caption', 'home.coverage.map_attribution',
        ]],
        'home_verification' => ['label' => 'Homepage — Address verification', 'fields' => [
            'home.verify.eyebrow', 'home.verify.heading', 'home.verify.description', 'home.verify.trust_one',
            'home.verify.trust_two', 'home.verify.trust_three', 'home.verify.form_label', 'home.verify.placeholder',
            'home.verify.submit_label', 'home.verify.sample_label', 'home.verify.view_label',
        ]],
        'home_news' => ['label' => 'Homepage — News', 'fields' => [
            'home.news.eyebrow', 'home.news.title', 'home.news.description', 'home.news.link_label', 'home.news.view_all_label',
        ]],
        'home_publications' => ['label' => 'Homepage — Publications', 'fields' => [
            'home.publications.eyebrow', 'home.publications.title', 'home.publications.description',
            'home.publications.callout_title', 'home.publications.callout_body', 'home.publications.callout_link',
            'home.publications.browse_label',
        ]],
        'home_cta' => ['label' => 'Homepage — Stakeholder call to action', 'fields' => [
            'home.cta.eyebrow', 'home.cta.heading', 'home.cta.description', 'home.cta.primary_label',
            'home.cta.secondary_label', 'home.cta.tertiary_label',
        ]],
        'home_partners' => ['label' => 'Homepage — Partners', 'fields' => ['home.partners.heading', 'home.partners.subheading']],
        'page_news' => ['label' => 'Page — News', 'fields' => ['page.news.eyebrow', 'page.news.title', 'page.news.subtitle', 'page.news.image', 'page.news.article_eyebrow']],
        'page_programmes' => ['label' => 'Page — Programmes', 'fields' => ['page.programmes.eyebrow', 'page.programmes.title', 'page.programmes.subtitle', 'page.programmes.image', 'page.programme_profile.eyebrow']],
        'page_publications' => ['label' => 'Page — Publications', 'fields' => ['page.publications.eyebrow', 'page.publications.title', 'page.publications.subtitle', 'page.publications.image']],
        'page_states' => ['label' => 'Page — States and LGAs', 'fields' => ['page.states.eyebrow', 'page.states.title', 'page.states.subtitle', 'page.states.image']],
        'page_state_profile' => ['label' => 'Page — State profile', 'fields' => ['page.state_profile.eyebrow', 'page.state_profile.image']],
        'page_faqs' => ['label' => 'Page — FAQs', 'fields' => ['page.faqs.eyebrow', 'page.faqs.title', 'page.faqs.subtitle', 'page.faqs.image']],
        'page_gallery' => ['label' => 'Page — Gallery', 'fields' => ['page.gallery.eyebrow', 'page.gallery.title', 'page.gallery.subtitle', 'page.gallery.image']],
        'page_leadership' => ['label' => 'Page — Leadership', 'fields' => ['page.leadership.eyebrow', 'page.leadership.title', 'page.leadership.subtitle', 'page.leadership.image']],
        'page_contact' => ['label' => 'Page — Contact', 'fields' => ['page.contact.eyebrow', 'page.contact.title', 'page.contact.subtitle', 'page.contact.image']],
        'page_address' => ['label' => 'Page — Address verification', 'fields' => ['page.address.eyebrow', 'page.address.title', 'page.address.subtitle', 'page.address.image']],
        'page_search' => ['label' => 'Page — Search', 'fields' => ['page.search.eyebrow']],
        'contact' => ['label' => 'Contact page copy', 'fields' => [
            'contact.form_eyebrow', 'contact.form_heading', 'contact.form_intro', 'contact.categories',
            'contact.privacy_note', 'contact.submit_label', 'contact.office_note', 'contact.visit_location', 'contact.open_maps_label',
            'contact.enquiry_label', 'contact.secretariat_label', 'contact.media_label', 'contact.media_email',
            'contact.partnership_label', 'contact.partnership_email', 'contact.data_label', 'contact.data_email',
        ]],
        'address' => ['label' => 'Address verification copy', 'fields' => [
            'address.search_placeholder', 'address.search_button', 'address.how_eyebrow', 'address.how_heading',
            'address.how_intro', 'address.feature_one_title', 'address.feature_one_text', 'address.feature_two_title',
            'address.feature_two_text', 'address.feature_three_title', 'address.feature_three_text',
            'address.feature_four_title', 'address.feature_four_text', 'address.callout', 'address.samples_label',
            'address.samples_note', 'address.coverage_label', 'address.coverage_text', 'address.institutions_label',
            'address.institutions_heading', 'address.institutions_body', 'address.institutions_cta',
            'address.no_results_heading', 'address.no_results_body', 'address.report_label', 'address.standards_label',
        ]],
        'faqs' => ['label' => 'FAQs page copy', 'fields' => ['faqs.help_heading', 'faqs.help_body', 'faqs.help_cta', 'faqs.links_label']],
        'leadership' => ['label' => 'Leadership page copy', 'fields' => [
            'leadership.intro_eyebrow', 'leadership.intro_heading', 'leadership.intro_body', 'leadership.note',
            'leadership.governance_heading', 'leadership.governance_body', 'leadership.governance_cta',
        ]],
        'programmes_index' => ['label' => 'Programmes page copy', 'fields' => ['programmes.approach_eyebrow', 'programmes.approach_heading', 'programmes.approach_description']],
        'publications_index' => ['label' => 'Publications page copy', 'fields' => ['publications.note_heading', 'publications.note_body', 'publications.note_cta']],
    ],

];
