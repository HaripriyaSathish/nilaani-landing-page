<?php
/**
 * Admin content pages. Each page = settings fields + optional repeatable item lists.
 * Field types: text | textarea | image | toggle | lines (one option per line)
 */

$T = fn($label, $type = 'text', $help = '') => ['label' => $label, 'type' => $type, 'help' => $help];
$sectionHead = fn($p) => [
    "{$p}_enabled" => $T('Show this section on website', 'toggle'),
    "{$p}_eyebrow" => $T('Eyebrow (small label above heading)'),
    "{$p}_heading" => $T('Heading (H2)'),
    "{$p}_subtext" => $T('Sub-text', 'textarea'),
];

return [
  'brand' => [
    'title' => 'Brand & Navigation', 'icon' => 'badge', 'group' => 'Website',
    'desc' => 'Logo, company name, tagline and the top menu.',
    'fields' => [
      'site_name' => $T('Company name'),
      'site_tagline' => $T('Tagline'),
      'logo' => $T('Logo', 'image'),
      'logo_alt' => $T('Logo alt text (SEO)'),
      'nav_cta' => $T('Header button text'),
    ],
    'items' => ['nav' => ['label' => 'Menu Links', 'fields' => ['title' => 'Menu label', 'link' => 'Link (e.g. #about)']]],
  ],
  'hero' => [
    'title' => 'Hero & Stats', 'icon' => 'monitor', 'group' => 'Website',
    'desc' => 'The first screen visitors see: heading, buttons, background and the stats card.',
    'fields' => [
      'hero_line1' => $T('Heading line 1'),
      'hero_highlight' => $T('Highlighted word (sky blue)'),
      'hero_line2' => $T('Heading line 2 (after highlighted word)'),
      'hero_subtext' => $T('Sub-text', 'textarea'),
      'hero_btn1' => $T('Primary button'),
      'hero_btn2' => $T('Secondary button'),
      'hero_image' => $T('Background image', 'image', 'Recommended 2000×800px'),
      'hero_image_alt' => $T('Background image alt text'),
    ],
    'items' => ['stats' => ['label' => 'Stats Card', 'fields' => ['title' => 'Value (e.g. 50+ MW)', 'subtitle' => 'Label', 'icon' => 'Icon']]],
  ],
  'about' => [
    'title' => 'About Us', 'icon' => 'info', 'group' => 'Website',
    'desc' => 'Company story, GSTIN, image and value cards.',
    'fields' => [
      'about_enabled' => $T('Show this section on website', 'toggle'),
      'about_eyebrow' => $T('Eyebrow'),
      'about_heading' => $T('Heading (H2)'),
      'about_p1' => $T('Paragraph 1', 'textarea', 'Wrap words in **double stars** to make them bold.'),
      'about_p2' => $T('Paragraph 2', 'textarea'),
      'about_gstin' => $T('GSTIN pill text'),
      'about_image' => $T('Image', 'image'),
      'about_image_alt' => $T('Image alt text'),
      'about_image_hover' => $T('Hover image (shown when the mouse is over the image)', 'image'),
      'about_image_hover_alt' => $T('Hover image alt text'),
    ],
    'items' => ['about_cards' => ['label' => 'Value Cards', 'fields' => ['title' => 'Heading', 'description' => 'Description', 'icon' => 'Icon']]],
  ],
  'services' => [
    'title' => 'Services', 'icon' => 'zap', 'group' => 'Sections',
    'desc' => 'Core practice area cards.',
    'fields' => $sectionHead('services') + ['services_bg' => $T('Background image', 'image'), 'services_bg_alt' => $T('Background alt text')],
    'items' => ['services' => ['label' => 'Service Cards', 'fields' => ['title' => 'Service name', 'description' => 'Description', 'icon' => 'Icon']]],
  ],
  'solar' => [
    'title' => 'Solar Capacities', 'icon' => 'sun', 'group' => 'Sections',
    'desc' => 'Solar plants by capacity cards.',
    'fields' => $sectionHead('solar') + [
      'solar_closing' => $T('Closing line under cards', 'textarea'),
      'solar_button' => $T('Button text'),
      'solar_button_service' => $T('Service preselected in enquiry form'),
    ],
    'items' => ['solar' => ['label' => 'Capacity Cards', 'fields' => ['title' => 'Heading', 'subtitle' => 'Capacity badge (e.g. 1 MW)', 'description' => 'Description', 'icon' => 'Icon', 'image' => 'Image']]],
  ],
  'substation' => [
    'title' => 'Substation Works', 'icon' => 'server', 'group' => 'Sections',
    'desc' => 'Voltage ladder tiles.',
    'fields' => $sectionHead('substation') + [
      'substation_closing' => $T('Closing line under tiles', 'textarea'),
      'substation_button' => $T('Button text'),
      'substation_button_service' => $T('Service preselected in enquiry form'),
      'substation_image' => $T('Side image', 'image'),
      'substation_image_alt' => $T('Side image alt text'),
    ],
    'items' => ['substation' => ['label' => 'Voltage Tiles', 'fields' => ['subtitle' => 'Voltage (big number)', 'title' => 'Tile heading', 'description' => 'Description']]],
  ],
  'industries' => [
    'title' => 'Industries', 'icon' => 'factory', 'group' => 'Sections',
    'desc' => 'Industries we serve tiles.',
    'fields' => $sectionHead('industries') + [
      'industries_closing' => $T('Closing line', 'textarea'),
      'industries_button' => $T('Button text'),
    ],
    'items' => ['industries' => ['label' => 'Industry Tiles', 'fields' => ['title' => 'Industry', 'description' => 'Description', 'icon' => 'Icon']]],
  ],
  'projects' => [
    'title' => 'Projects', 'icon' => 'briefcase', 'group' => 'Sections',
    'desc' => 'Recent works cards with photos.',
    'fields' => $sectionHead('projects'),
    'items' => ['projects' => ['label' => 'Project Cards', 'fields' => ['title' => 'Project name', 'description' => 'Short description (shown on hover)', 'icon' => 'Icon', 'image' => 'Photo']]],
  ],
  'gallery' => [
    'title' => 'Site Gallery', 'icon' => 'images', 'group' => 'Sections',
    'desc' => 'Photo gallery from project sites.',
    'fields' => $sectionHead('gallery'),
    'items' => ['gallery' => ['label' => 'Photos', 'fields' => ['title' => 'Caption', 'image' => 'Photo']]],
  ],
  'process' => [
    'title' => 'Our Process', 'icon' => 'workflow', 'group' => 'Sections',
    'desc' => 'Numbered project delivery steps.',
    'fields' => $sectionHead('process') + ['process_button' => $T('Button text')],
    'items' => ['process' => ['label' => 'Steps', 'fields' => ['subtitle' => 'Step number', 'title' => 'Heading', 'description' => 'Description', 'icon' => 'Icon']]],
  ],
  'estimator' => [
    'title' => 'Estimator & Trust', 'icon' => 'calculator', 'group' => 'Sections',
    'desc' => 'Quick estimator form options and the trust strip.',
    'fields' => $sectionHead('estimator') + [
      'estimator_button' => $T('Button text'),
      'estimator_bg' => $T('Background image', 'image'),
      'estimator_voltages' => $T('Voltage Level options', 'lines', 'One option per line'),
      'estimator_categories' => $T('Project Category options', 'lines', 'One option per line'),
      'estimator_loads' => $T('Block Load options', 'lines', 'One option per line'),
    ],
    'items' => ['trust' => ['label' => 'Trust Strip', 'fields' => ['title' => 'Text', 'icon' => 'Icon']]],
  ],
  'faq' => [
    'title' => 'FAQs', 'icon' => 'circle-help', 'group' => 'Sections',
    'desc' => 'Frequently asked questions (also published as FAQ rich results for Google).',
    'fields' => $sectionHead('faq'),
    'items' => ['faqs' => ['label' => 'Questions', 'fields' => ['title' => 'Question', 'description' => 'Answer']]],
  ],
  'contact' => [
    'title' => 'Contact & Form', 'icon' => 'phone', 'group' => 'Sections',
    'desc' => 'Contact details and the enquiry form texts.',
    'fields' => $sectionHead('contact') + [
      'contact_phone' => $T('Phone 1'),
      'contact_phone2' => $T('Phone 2'),
      'contact_email1' => $T('Email 1'),
      'contact_email2' => $T('Email 2'),
      'contact_address' => $T('Address', 'textarea'),
      'contact_bg' => $T('Background image', 'image'),
      'form_title' => $T('Form title'),
      'form_message_placeholder' => $T('Message placeholder'),
      'form_services' => $T('"Service Required" options', 'lines', 'One option per line'),
      'form_button' => $T('Submit button text'),
      'form_success' => $T('Success message', 'textarea'),
    ],
  ],
  'footer' => [
    'title' => 'Footer', 'icon' => 'panel-bottom', 'group' => 'Sections',
    'desc' => 'Footer text, links and certifications.',
    'fields' => [
      'footer_brand' => $T('Brand line'),
      'footer_about' => $T('About text', 'textarea'),
      'footer_offices' => $T('Offices'),
      'footer_region' => $T('Region'),
      'footer_email' => $T('Email'),
      'footer_copyright' => $T('Copyright line'),
      'footer_credit_text' => $T('Credit text (e.g. Designed & Developed by)'),
      'footer_credit_name' => $T('Credit company name'),
      'footer_credit_url' => $T('Credit link URL'),
    ],
    'items' => [
      'practice_links' => ['label' => 'Practice Area Links', 'fields' => ['title' => 'Text', 'link' => 'Link']],
      'certifications' => ['label' => 'Statutory Certifications', 'fields' => ['title' => 'Text', 'icon' => 'Icon']],
      'footer_links' => ['label' => 'Bottom Links (NERC, Security, Disclosures…)', 'fields' => ['title' => 'Text', 'link' => 'Link (e.g. #disclosures)', 'description' => 'Popup content (optional). Start a line with ## for a heading or - for a bullet']],
    ],
  ],
  'seo' => [
    'title' => 'SEO Settings', 'icon' => 'search', 'group' => 'Settings',
    'desc' => 'Meta title, description and social sharing image.',
    'fields' => [
      'seo_title' => $T('Meta title', 'text', 'Ideal: 50–60 characters'),
      'seo_description' => $T('Meta description', 'textarea', 'Ideal: 140–160 characters'),
      'seo_keywords' => $T('Meta keywords', 'textarea'),
      'seo_canonical' => $T('Canonical URL'),
      'seo_og_image' => $T('Social share image', 'image', '1200×630px recommended'),
    ],
  ],
];
