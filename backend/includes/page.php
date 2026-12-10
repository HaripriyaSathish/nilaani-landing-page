<?php
/**
 * Sends the website page: the minimal index.html from the React build, with the SEO tags
 * (includes/seo/head.html) and the no-JavaScript text (includes/seo/noscript.html) added in.
 * All values come from the admin panel (database), so link previews and Google always match admin.
 * If the database can't be reached, the page is sent without them and with status 503,
 * so search engines retry later instead of indexing an empty page.
 */
require_once __DIR__ . '/db.php';

function render_page(string $indexFile): never {
    $html = @file_get_contents($indexFile);
    if ($html === false) {
        http_response_code(500);
        header('Content-Type: text/plain; charset=utf-8');
        exit('Website build (index.html) not found.');
    }

    try {
        $v = seo_values();
    } catch (Throwable $e) {
        error_log('page.php: ' . $e->getMessage());
        $v = null;
    }

    if ($v) {
        $seo = __DIR__ . '/seo';
        $head = seo_fill((string)@file_get_contents("$seo/head.html"), $v);
        $noscript = seo_fill((string)@file_get_contents("$seo/noscript.html"), $v);

        $esc = fn($s) => htmlspecialchars($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if ($v['seo_title'] !== '') {
            $html = preg_replace('#<title>.*?</title>#s', '<title>' . $esc($v['seo_title']) . '</title>', $html, 1);
        }
        if ($v['seo_description'] !== '') {
            $html = preg_replace('#<meta name="description" content="[^"]*"\s*/?>#', '<meta name="description" content="' . $esc($v['seo_description']) . '" />', $html, 1);
        }
        if ($head !== '') $html = preg_replace('#</head>#i', strtr($head, ['\\' => '\\\\', '$' => '\\$']) . "\n  </head>", $html, 1);
        if ($noscript !== '') $html = preg_replace('#<div id="root">\s*</div>#i', "<div id=\"root\">\n" . strtr($noscript, ['\\' => '\\\\', '$' => '\\$']) . "\n    </div>", $html, 1);
    } else {
        http_response_code(503);
        header('Retry-After: 300');
    }

    header('Content-Type: text/html; charset=utf-8');
    header('Cache-Control: no-cache');
    echo $html;
    exit;
}

/** Replaces {{name}} with HTML-escaped text and [[name]] with a JSON value. */
function seo_fill(string $tpl, array $v): string {
    $tpl = preg_replace('#<!--.*?-->\s*#s', '', $tpl, 1);   // drop the template's own help comment
    $tpl = preg_replace_callback('#\[\[(\w+)\]\]#', fn($m) => json_encode($v[$m[1]] ?? '', JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG), $tpl);
    return preg_replace_callback('#\{\{(\w+)\}\}#', fn($m) => htmlspecialchars(is_array($v[$m[1]] ?? '') ? '' : (string)($v[$m[1]] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'), $tpl);
}

/** All values the SEO templates use, read from the admin settings and the Services section. */
function seo_values(): array {
    $s = fn($k) => trim(setting($k));

    // Site address: the canonical URL from admin, else the address this request came in on.
    $canonical = $s('seo_canonical');
    if ($canonical === '') {
        $https = ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
        $canonical = ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/';
    }
    $base = rtrim(preg_replace('#^(https?://[^/]+).*$#i', '$1', $canonical), '/');
    $abs = fn($p) => $p === '' ? '' : (preg_match('#^https?://#i', $p) ? $p : $base . '/' . ltrim($p, '/'));

    // Address "DL Complex, 2nd Floor, MTH Road, Villivakkam, Chennai - 600049"
    $address = $s('contact_address');
    preg_match('/\b(\d{6})\b/', $address, $pin);
    $noPin = trim(preg_replace('/[\s,-]*\b\d{6}\b/', '', $address), " ,-");
    $parts = array_values(array_filter(array_map('trim', explode(',', $noPin)), 'strlen'));
    $locality = count($parts) > 1 ? array_pop($parts) : '';
    $region = trim(explode(',', $s('footer_region'))[0]);

    $areas = array_map(fn($c) => ['@type' => 'City', 'name' => $c], array_values(array_filter(array_map('trim', preg_split('/[•,|]/u', $s('footer_offices'))), 'strlen')));
    if ($region !== '') $areas[] = ['@type' => 'State', 'name' => $region];
    $areas[] = ['@type' => 'Country', 'name' => 'India'];

    $services = array_map(fn($r) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $r['title']]], section_items('services'));

    $phone = $s('contact_phone');
    $phone2 = $s('contact_phone2');
    $email = $s('contact_email2') ?: $s('contact_email1');   // general address; first email if not set

    return [
        'site_name'       => $s('site_name'),
        'seo_title'       => $s('seo_title'),
        'seo_description' => $s('seo_description'),
        'seo_keywords'    => $s('seo_keywords'),
        'canonical'       => $canonical,
        'org_id'          => $base . '/#organization',
        'website_id'      => $base . '/#website',
        'og_image'        => $abs($s('seo_og_image') ?: $s('hero_image')),
        'logo'            => $abs($s('logo')),
        'hero_image'      => $s('hero_image'),
        'phone'           => $phone,
        'phone2'          => $phone2 ?: $phone,
        'phones'          => implode(' / ', array_filter([$phone, $phone2], 'strlen')),
        'email'           => $email,
        'contact_address' => $address,
        'street'          => implode(', ', $parts),
        'locality'        => $locality,
        'postal_code'     => $pin[1] ?? '',
        'region'          => $region,
        'area_served'     => $areas,
        'services'        => $services,
        'hero_heading'    => trim(preg_replace('/\s+/', ' ', $s('hero_line1') . ' ' . $s('hero_highlight') . ' ' . $s('hero_line2'))),
        'hero_subtext'    => $s('hero_subtext'),
    ];
}
