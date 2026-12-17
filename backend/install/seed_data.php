<?php
/**
 * Single source of default content.
 * `php backend/install/build.php` turns this into database/nilaani_db.sql.
 */

$settings = [
  // ---------- Brand ----------
  'site_name'        => 'NILAANI ENGINEERS PVT LTD',
  'site_tagline'     => 'ELECTRICAL • EPC • SOLAR • HT & SUBSTATIONS',
  'logo'             => '/media/logo.webp',
  'logo_alt'         => 'Nilaani Engineers Pvt Ltd (NEPL) logo, electrical contractor and solar EPC company in Chennai',
  'nav_cta'          => 'Contact Us',

  // ---------- Hero ----------
  'hero_line1'       => 'Electrical Contractor &',
  'hero_highlight'   => 'Solar',
  'hero_line2'       => 'Powering Progress. Engineering Excellence.',
  'hero_subtext'     => "Electrical Engineering| Solar EPC| Power Infrastructure.                                  \nTurnkey substation engineering, HT/LT electrical works, rooftop solar and solar power plant EPC for industries and businesses across Tamil Nadu.",
  'hero_btn1'        => 'Request Consultation',
  'hero_btn2'        => 'Our Services',
  'hero_image'       => '/media/hero.webp',
  'hero_image_alt'   => 'Two engineers in hard hats and high-visibility vests inspecting a solar power plant beside high-voltage transmission towers at sunset',

  // ---------- About ----------
  'about_enabled'    => '1',
  'about_eyebrow'    => 'ABOUT US',
  'about_heading'    => 'Electrical Engineering Company, Built on Excellence Since 2017',
  'about_p1'         => 'Nilaani Engineers Private Limited (NEPL) has evolved from the combined experience and expertise of **Nilani Power System** and **ABLUE EELS Power System**, established in 2017. Building on our foundation as a proprietorship business, we have taken the next step in our growth journey by transitioning into a Private Limited Company.',
  'about_p2'         => 'We are an electrical engineering company and contractor providing electrical services across solar power, industrial electrical infrastructure and building services. From supply and installation to testing, commissioning and annual maintenance, NEPL handles the complete project lifecycle for substations, HT/LT panels, rooftop solar installations and solar power plants.',
  'about_gstin'      => 'GSTIN: 33AABCN1234F1Z5',
  'about_image'      => '/media/about-substation.webp',
  'about_image_hover' => '/media/switchyard.webp',
  'about_image_hover_alt' => 'Outdoor electrical switchyard with power transformers, isolators and gantry structures',
  'about_image_alt'  => 'Galvanised steel structure with isolators and insulators at an outdoor electrical substation under construction',

  // ---------- Services ----------
  'services_enabled' => '1',
  'services_eyebrow' => 'OUR SERVICES',
  'services_heading' => 'Electrical Services & High-Voltage Practice Areas',
  'services_subtext' => '',
  'services_bg'      => '/media/services-bg.webp',
  'services_bg_alt'  => 'Solar panels and high-voltage transmission towers under a blue sky',

  // ---------- Solar capacities ----------
  'solar_enabled'    => '1',
  'solar_eyebrow'    => 'SOLAR CAPACITIES',
  'solar_heading'    => 'Solar Power Plants for Every Capacity',
  'solar_subtext'    => 'From commercial rooftop solar to utility-scale ground-mounted plants, NEPL delivers on-grid solar power plants as a complete solar EPC contractor.',
  'solar_closing'    => 'Want to know the 500 kW solar plant cost, 1 MW solar power plant cost or solar panel installation cost for your site? Share your location and monthly power bill and we will send a quotation.',
  'solar_button'     => 'Request a Quotation',
  'solar_button_service' => 'Solar Power Solutions',

  // ---------- Substation ----------
  'substation_enabled' => '1',
  'substation_eyebrow' => 'SUBSTATION WORKS',
  'substation_heading' => 'Substation Engineering by Voltage Level',
  'substation_subtext' => 'Design, supply, installation, testing and commissioning of electrical substations, switchgear and power transformers from LT up to 230 kV.',
  'substation_closing' => 'Every substation includes testing and commissioning, relay coordination and protection setting, and optional AMC for substation maintenance.',
  'substation_button'  => 'Discuss Your Substation Project',
  'substation_button_service' => 'Switchgear & Substation Works',
  'substation_image'   => '/media/switchyard.webp',
  'substation_image_alt' => 'Outdoor power substation with transformers, isolators and gantry structures at dusk',

  // ---------- Industries ----------
  'industries_enabled' => '1',
  'industries_eyebrow' => 'INDUSTRIES WE SERVE',
  'industries_heading' => 'Industrial Electrical Contractors for Every Sector',
  'industries_subtext' => 'NEPL provides industrial electrical services, solar installation and MEP contracting to factories, commercial buildings, data centres and solar developers.',
  'industries_closing' => 'Looking for an electrical contractor near you? NEPL works from Chennai and Coimbatore. Tell us your site and requirement and our engineers will get back to you.',
  'industries_button'  => 'Request Consultation',

  // ---------- Projects ----------
  'projects_enabled' => '1',
  'projects_eyebrow' => 'OUR PROJECTS',
  'projects_heading' => 'Our Recent Solar & Substation Projects',
  'projects_subtext' => 'Substation, grid interconnection and solar plant works delivered by NEPL.',

  // ---------- Gallery ----------
  'gallery_enabled'  => '1',
  'gallery_eyebrow'  => 'ON SITE',
  'gallery_heading'  => 'From Our Project Sites',
  'gallery_subtext'  => 'A look at NEPL engineers at work across solar plants, substations and panel rooms in Tamil Nadu.',

  // ---------- Process ----------
  'process_enabled'  => '1',
  'process_eyebrow'  => 'HOW WE WORK',
  'process_heading'  => 'How NEPL Delivers Electrical & Solar EPC Projects: Survey to AMC',
  'process_subtext'  => 'One team for electrical contracting, substation engineering and solar EPC, so your project stays on schedule and on specification.',
  'process_button'   => 'Start Your Project',

  // ---------- Estimator ----------
  'estimator_enabled'  => '1',
  'estimator_eyebrow'  => 'QUICK ESTIMATOR',
  'estimator_heading'  => 'Electrical Load & Arc Flash Study Estimator',
  'estimator_subtext'  => 'Use our electrical load calculator to get a quick estimate for your arc flash study, relay coordination and system study requirements.',
  'estimator_button'   => 'Get Estimate',
  'estimator_bg'       => '/media/estimator-bg.webp',
  'estimator_voltages'   => "LT (415 V)\n11 kV\n22 kV\n33 kV\n66 kV\n110 kV\n132 kV\n220 kV\n230 kV",
  'estimator_categories' => "Industrial Plant\nCommercial Building\nSolar Power Plant\nSubstation\nMEP / Building Services",
  'estimator_loads'      => "Up to 100 kW\n100 kW to 500 kW\n500 kW to 1 MW\nAbove 1 MW",

  // ---------- FAQ ----------
  'faq_enabled'      => '1',
  'faq_eyebrow'      => 'COMMON QUESTIONS',
  'faq_heading'      => 'Electrical Contractor & Solar EPC: Frequently Asked Questions',
  'faq_subtext'      => 'Straight answers for industries, businesses and developers planning electrical, substation or solar power projects.',

  // ---------- Contact ----------
  'contact_enabled'  => '1',
  'contact_eyebrow'  => 'GET IN TOUCH',
  'contact_heading'  => 'Consult with NEPL Project Engineers',
  'contact_subtext'  => 'Discuss your electrical contracting, substation or solar power plant requirements with our experts and request a quotation for your project.',
  'contact_phone'    => '+91 90255 74617',
  'contact_phone2'   => '+91 84388 87771',
  'contact_email1'   => 'purchase@nilaaniengineers.com',
  'contact_email2'   => 'admin@nilaaniengineers.com',
  'contact_address'  => 'DL Complex, 2nd Floor, MTH Road, Villivakkam, Chennai - 600049',
  'contact_bg'       => '/media/contact-bg.webp',
  'contact_bg_alt'   => 'Solar panels with high-voltage transmission towers in the background at sunset',
  'form_title'       => 'Send Your Enquiry',
  'form_message_placeholder' => 'Tell us your project type, location and capacity (kW, MW or kV)...',
  'form_services'    => "Solar Power Solutions\nSwitchgear & Substation Works\nHT/LT Electrical Works\nTesting & Commissioning\nMEP Services\nOperation & Maintenance (O&M)\nOther",
  'form_button'      => 'Submit Enquiry',
  'form_success'     => 'Thank you! Your enquiry has been received. Our project engineers will contact you shortly.',

  // ---------- Footer ----------
  'footer_brand'     => 'NILAANI ENGINEERS PVT LTD (NEPL)',
  'footer_about'     => 'NEPL is a Chennai-based electrical contractor and solar EPC company, evolved from Nilani Power System and ABLUE ELES Power System (est. 2017). Comprehensive electrical engineering across renewable energy, industrial infrastructure and building services.',
  'footer_offices'   => 'Chennai • Coimbatore',
  'footer_region'    => 'Tamil Nadu, India',
  'footer_email'     => 'projects@nilaaniengineers.com',
  'footer_copyright' => '© 2026 Nilaani Engineers Pvt Ltd. All rights reserved.',
  'footer_credit_text' => 'Designed & Developed by',
  'footer_credit_name' => 'Vetri IT Systems',
  'footer_credit_url'  => 'https://vetriitsystems.com/',

  // ---------- SEO ----------
  'seo_title'        => 'Electrical Contractor & Solar EPC Company Chennai | NEPL',
  'seo_description'  => 'Nilaani Engineers (NEPL) is a licensed electrical contractor and solar EPC company in Chennai. Rooftop solar, substations, HT/LT panels, MEP and O&M.',
  'seo_keywords'     => 'electrical contractor Chennai, solar EPC company, substation works, HT LT electrical works, rooftop solar, solar power plant, MEP contractors, electrical maintenance AMC, Coimbatore',
  'seo_canonical'    => 'https://nilaaniengineers.com/',
  'seo_og_image'     => '/media/hero.webp',

  // ---------- WhatsApp ----------
  'whatsapp_number'      => '919025574617',
  'call_number'          => '+918438887771',
  'call_float'           => '1',
  'whatsapp_float'       => '1',
  'whatsapp_redirect'    => '1',
  'whatsapp_float_text'  => 'Hello Nilaani Engineers, I would like to discuss a project.',
  'whatsapp_enquiry_title' => 'New Business Enquiry - NEPL',
  'whatsapp_api_enabled' => '0',
  'whatsapp_api_token'   => '',
  'whatsapp_phone_id'    => '',
  'whatsapp_notify_to'   => '919025574617',

  // ---------- SMTP ----------
  'smtp_host'        => 'smtp.gmail.com',
  'smtp_port'        => '587',
  'smtp_secure'      => 'tls',
  'smtp_user'        => 'admin@nilaaniengineers.com',
  'smtp_pass'        => '',
  'smtp_from_email'  => 'admin@nilaaniengineers.com',
  'smtp_from_name'   => 'NEPL Website',
  'notify_emails'    => 'admin@nilaaniengineers.com',
  'send_autoreply'   => '1',
  'enquiry_subject'  => 'New Business Enquiry - {name} (NEPL-{id})',
];

/** Repeating content. section => list of rows */
$items = [
  'stats' => [
    ['title' => '50+ MW',   'subtitle' => 'Solar Projects',       'icon' => 'NeplBolt'],
    ['title' => '230 kV',   'subtitle' => 'Substation Works',     'icon' => 'NeplStack'],
    ['title' => '11+ Years','subtitle' => 'of Experience',        'icon' => 'NeplGear'],
    ['title' => '400 kV',   'subtitle' => 'Industrial Projects',  'icon' => 'NeplBuilding'],
  ],
  'about_cards' => [
    ['title' => 'Quality & Safety First', 'description' => "Grade 'A' CEIG licensed and ISO 9001:2015 certified electrical works.", 'icon' => 'NeplShield'],
    ['title' => 'Experienced Team',       'description' => 'Field-tested engineers delivering electrical and solar projects since 2017.', 'icon' => 'NeplUsers'],
    ['title' => 'Long-Term Partnership',  'description' => 'Lifecycle support from commissioning to AMC and solar PV O&M.', 'icon' => 'NeplHand'],
  ],
  'services' => [
    ['title' => 'Solar Power Solutions', 'description' => 'Rooftop solar and ground-mounted solar power plants: solar EPC from design and installation to grid connection.', 'icon' => 'NeplBolt'],
    ['title' => 'Switchgear & Substation Works', 'description' => 'Design, supply and commissioning of substations and switchgear up to 230 kV.', 'icon' => 'NeplSwitchgear'],
    ['title' => 'HT/LT Electrical Works', 'description' => 'HT/LT panels, VCB panels, capacitor banks and power factor correction for industry.', 'icon' => 'NeplTower'],
    ['title' => 'Testing & Commissioning', 'description' => 'Electrical testing and commissioning, transformer oil testing and thermography.', 'icon' => 'NeplPinCheck'],
    ['title' => 'MEP Services', 'description' => 'MEP design, engineering and contracting for industrial and commercial buildings.', 'icon' => 'NeplGear'],
    ['title' => 'Operation & Maintenance (O&M)', 'description' => 'Electrical maintenance, AMC and solar PV O&M to keep your plant running.', 'icon' => 'NeplTools'],
  ],
  'solar' => [
    ['title' => '500 kW Commercial Rooftop Solar', 'subtitle' => '500 kW', 'description' => 'Commercial rooftop solar for factories, warehouses and campuses, cutting your daily grid power use.', 'icon' => 'NeplBuilding', 'image' => '/media/rooftop-solar.webp', 'image_alt' => 'Rooftop solar installation on a factory roof with rows of solar panels and grid-tied inverters'],
    ['title' => '1 MW On-Grid Solar Plant', 'subtitle' => '1 MW', 'description' => 'A 1 MW solar plant, rooftop or ground-mounted, with grid-tied inverters, power evacuation and commissioning.', 'icon' => 'NeplSolarPanel', 'image' => '/media/ground-solar.webp', 'image_alt' => 'Aerial view of a 1 MW on-grid solar power plant with panel arrays and an inverter station'],
    ['title' => '10 MW+ Ground-Mounted Solar', 'subtitle' => '10 MW+', 'description' => 'Utility-scale ground mounted solar with substation, evacuation line and long-term PV O&M.', 'icon' => 'NeplTower', 'image' => '/media/solar-large.webp', 'image_alt' => 'Large ground-mounted solar power plant with rows of panels and a transmission tower'],
  ],
  'substation' => [
    ['subtitle' => '11 kV',       'title' => '11 kV Substation',  'description' => 'HT VCB panels, transformers and LV switchgear for industries and commercial buildings.'],
    ['subtitle' => '33 kV',       'title' => '33 kV Substation',  'description' => '33 kV substations and switchyards for solar plants and industrial power evacuation.'],
    ['subtitle' => '132 kV',      'title' => '132 kV Substation', 'description' => '132 kV power substation works: equipment erection, cabling, earthing and testing.'],
    ['subtitle' => '220 / 230 kV','title' => '230 kV Substation', 'description' => '230 kV substation works including bay equipment, protection and commissioning.'],
    ['subtitle' => 'GIS',         'title' => 'GIS & Switchgear',  'description' => 'Gas insulated switchgear (GIS), HT and LT switchgear panels, with testing and commissioning.'],
  ],
  'industries' => [
    ['title' => 'Manufacturing & Industrial Plants', 'description' => 'Industrial electrical contractors for HT/LT distribution, panels and power factor correction.', 'icon' => 'Factory'],
    ['title' => 'Textile & Process Industries', 'description' => 'Electrical installation services and maintenance for continuous-process plants in Coimbatore and across Tamil Nadu.', 'icon' => 'NeplGear'],
    ['title' => 'Commercial Buildings & Real Estate', 'description' => 'MEP contractors for offices, malls and residential projects: power, lighting and building services.', 'icon' => 'NeplBuilding'],
    ['title' => 'Warehouses & Logistics Parks', 'description' => 'Commercial rooftop solar and electrical installation for large-roof facilities.', 'icon' => 'Warehouse'],
    ['title' => 'Data Centres & Critical Facilities', 'description' => 'Dual-redundant substations and switchgear designed for uninterrupted power.', 'icon' => 'NeplSwitchgear'],
    ['title' => 'Solar Developers & Utilities', 'description' => 'Solar EPC, interconnection substations and evacuation works for solar power companies.', 'icon' => 'NeplSolarPanel'],
  ],
  'projects' => [
    ['title' => '500kW Interconnection Substation', 'description' => 'Power transformer installation and HT interconnection for a solar project site.', 'icon' => 'NeplBoltOutline', 'image' => '/media/project-transformer.webp', 'image_alt' => '500 kW interconnection substation with a power transformer on a concrete plinth at a solar project site'],
    ['title' => 'Tier IV Dual-Redundant Substation', 'description' => 'LV switchgear line-up with dual incomers for uninterrupted critical power.', 'icon' => 'NeplStack', 'image' => '/media/project-panels.webp', 'image_alt' => 'Control room of a dual-redundant substation with rows of LV switchgear panels'],
    ['title' => 'Grid-Tied Solar & BESS Intertie', 'description' => 'Ground-mounted solar structures with grid intertie and storage-ready evacuation.', 'icon' => 'NeplGrid', 'image' => '/media/ground-solar.webp', 'image_alt' => 'Aerial view of a grid-tied solar power plant with a battery energy storage system and substation'],
  ],
  'gallery' => [
    ['title' => 'Outdoor switchyard',        'image' => '/media/switchyard.webp', 'image_alt' => 'Outdoor electrical switchyard with power transformers and gantry structures'],
    ['title' => 'Site team briefing',        'image' => '/media/gallery-team.webp',      'image_alt' => 'NEPL engineers in safety vests during a site briefing at a solar project'],
    ['title' => 'Rooftop solar array',       'image' => '/media/rooftop-solar.webp',     'image_alt' => 'Rows of rooftop solar panels on an industrial building'],
    ['title' => 'LT panel room',             'image' => '/media/gallery-panels.webp',    'image_alt' => 'LT switchgear panels with indicator lamps in an electrical panel room'],
    ['title' => 'HT line pole erection',     'image' => '/media/gallery-pole.webp',      'image_alt' => 'HT distribution pole erected at a solar plant boundary'],
    ['title' => 'Structure erection',        'image' => '/media/gallery-structure.webp', 'image_alt' => 'Galvanised steel structure under erection inside an industrial building'],
  ],
  'process' => [
    ['subtitle' => '01', 'title' => 'Site Survey & Study',      'description' => 'Site visit, requirement study and electrical load calculation to size the system.', 'icon' => 'ClipboardList'],
    ['subtitle' => '02', 'title' => 'Design & Engineering',     'description' => 'Single line diagrams, substation design, arc flash study and relay coordination study.', 'icon' => 'PenTool'],
    ['subtitle' => '03', 'title' => 'Supply & Installation',    'description' => 'Procurement of switchgear, transformers, panels and solar equipment, installed to safety standards.', 'icon' => 'Truck'],
    ['subtitle' => '04', 'title' => 'Testing & Commissioning',  'description' => 'Electrical testing and commissioning, transformer oil testing and thermography.', 'icon' => 'NeplPinCheck'],
    ['subtitle' => '05', 'title' => 'Handover & O&M',           'description' => 'Documentation, operator training, and AMC or PV O&M after handover.', 'icon' => 'NeplTools'],
  ],
  'trust' => [
    ['title' => 'Licensed Electrical Contractor', 'icon' => 'NeplShield'],
    ['title' => 'On-Time Delivery',               'icon' => 'NeplClock'],
    ['title' => 'Safety Compliant',               'icon' => 'NeplShieldPlain'],
    ['title' => 'Customer Focused',               'icon' => 'NeplHand'],
  ],
  'faqs' => [
    ['title' => 'What electrical and solar services does Nilaani Engineers (NEPL) offer?', 'description' => 'NEPL provides solar power solutions (rooftop solar and ground-mounted solar power plants), switchgear and substation works, HT/LT electrical works, electrical testing and commissioning, MEP services, and electrical maintenance with AMC and solar PV O&M.'],
    ['title' => 'Is NEPL a licensed electrical contractor?', 'description' => "Yes. NEPL is a Grade 'A' CEIG licensed electrical contractor, ISO 9001:2015 certified, and an MNRE approved solar EPC company."],
    ['title' => 'What does a solar EPC company do?', 'description' => 'A solar EPC company handles engineering, procurement and construction in one contract. For a solar power plant, NEPL covers design, equipment supply, installation, grid connection, testing and commissioning, and can continue with O&M after handover.'],
    ['title' => 'How much does a solar power plant cost?', 'description' => 'Solar plant cost, solar installation cost and solar panel cost depend on capacity (kW or MW), rooftop or ground-mounted design, on-grid or battery storage, equipment make, structure and the grid connection or substation needed. Send us your site, connected load and monthly consumption, and we will prepare a quotation for solar panel installation after a site survey.'],
    ['title' => 'What is the difference between rooftop solar and ground-mounted solar?', 'description' => 'Rooftop solar uses the roof of a factory, warehouse or building to offset your own power use. Ground-mounted solar is built on open land for larger capacities. Both can be on-grid (grid-tied) systems that feed your plant and the grid, and NEPL designs and installs both.'],
    ['title' => 'Which substation works can NEPL handle?', 'description' => 'NEPL designs, supplies and commissions electrical substations and switchgear, with 230 kV substation works in our experience and interconnection substations for solar projects.'],
    ['title' => 'What is power factor correction and why does it matter?', 'description' => 'Power factor correction uses capacitor banks and an automatic power factor controller to supply reactive power locally. It reduces utility power factor penalties and line losses and frees up capacity on your HT/LT distribution. NEPL supplies and installs power factor correction panels as part of HT/LT electrical works.'],
    ['title' => 'Do you offer testing, commissioning and annual maintenance contracts?', 'description' => 'Yes. We carry out electrical testing and commissioning, including transformer oil testing and thermography (infrared) testing, and provide AMC for electrical systems, panel maintenance, substation maintenance and solar PV O&M.'],
  ],
  'practice_links' => [
    ['title' => 'Solar Power Solutions (Rooftop & Ground)', 'link' => '#services'],
    ['title' => 'HT / LT Distribution & Panels',            'link' => '#services'],
    ['title' => 'Substations & Switchgear Works',           'link' => '#substation'],
    ['title' => 'Testing, Commissioning & AMC',             'link' => '#process'],
  ],
  'certifications' => [
    ['title' => "Grade 'A' CEIG Licensed",   'icon' => 'NeplRosette'],
    ['title' => 'ISO 9001:2015 Certified',   'icon' => 'NeplCircleCheck'],
    ['title' => 'MNRE Approved Solar EPC',   'icon' => 'NeplSolarPanel'],
    ['title' => 'CPRI Type Tested Standards','icon' => 'NeplBoltOutline'],
  ],
  'nav' => [
    ['title' => 'About Us',                'link' => '#about'],
    ['title' => 'Services',                'link' => '#services'],
    ['title' => 'Projects',                'link' => '#projects'],
    ['title' => 'Testing & Commissioning', 'link' => '#process'],
    ['title' => 'Enquiry',                 'link' => '#contact'],
  ],
  // Bottom links: when "description" has text, the link opens a popup with that content.
  // Lines starting with "## " become sub-headings, lines starting with "- " become bullet points.
  'footer_links' => [
    ['title' => 'NERC Compliance', 'link' => '#nerc-compliance', 'description' =>
"NEPL designs, installs, tests and commissions substations, switchgear and solar power plants to the reliability and protection practices expected by utilities and grid operators.

## Standards we work to
- Central Electricity Authority (CEA) Regulations, including Measures relating to Safety and Electric Supply, and Technical Standards for Connectivity to the Grid
- Indian Electricity Rules and the relevant IS / IEC standards for switchgear, transformers, cables and earthing
- Practices aligned with NERC reliability standards (for example protection system coordination, maintenance and testing, and disturbance monitoring) on projects for international clients or EPC partners that require them
- State transmission utility (TANTRANSCO / TANGEDCO) and DISCOM interconnection requirements for solar power evacuation

## How we support compliance
- Relay coordination and protection setting studies, with documented settings
- Pre-commissioning and commissioning test records for every bay and panel
- Periodic maintenance and testing under AMC, with reports for audits
- Single line diagrams, as-built drawings and handover documentation

NEPL is not registered with NERC (North America). References to NERC describe engineering practices adopted where a client specification requires them."],
    ['title' => 'Security Protocol', 'link' => '#security-protocol', 'description' =>
"Safety and security are built into every NEPL project, on site and online.

## Site safety protocol
- Permit-to-work system and Lock-Out / Tag-Out (LOTO) before any work on HT/LT equipment
- Arc flash risk assessment, with PPE matched to the incident energy category
- Supervision by licensed electrical supervisors and CEIG-approved procedures
- Toolbox talks, safety induction and emergency response plans for every site
- Use of tested and calibrated tools, insulated equipment and earthing kits

## Information & data security
- Drawings, SLDs and client data are shared only with project team members who need them
- Enquiries submitted on this website are stored securely and used only to respond to you
- We never sell or share your personal details with third parties for marketing
- The website admin area is protected by encrypted passwords, session time-outs and access controls

To report a safety or security concern, email admin@nilaaniengineers.com."],
    ['title' => 'Disclosures', 'link' => '#disclosures', 'description' =>
"## Company information
Nilaani Engineers Private Limited (NEPL), DL Complex, 2nd Floor, MTH Road, Villivakkam, Chennai - 600049, Tamil Nadu, India. NEPL evolved from Nilani Power System and ABLUE ELES Power System (established 2017).

## Website content
- Project figures, capacities and photos describe work delivered by NEPL and its predecessor firms
- Results from the Quick Estimator are indicative only. Final scope, timelines and fees are confirmed in a written quotation after a site survey or review of your single line diagram
- Licences and certifications mentioned (CEIG, ISO 9001:2015, MNRE) are held by NEPL. Copies are available on request

## Enquiries & privacy
- Information you submit is used only to answer your enquiry and prepare quotations
- By contacting us on WhatsApp you agree to receive replies on WhatsApp from our team

## Liability
Content on this website is provided for general information. It does not replace a detailed engineering study for your site. Trademarks and brand names belong to their respective owners."],
  ],
];
