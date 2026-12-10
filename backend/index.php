<?php
/**
 * Website entry point on the live server (Hostinger / Apache / Render).
 * Sends index.html with the SEO tags and no-JavaScript text added (see includes/page.php).
 */
require __DIR__ . '/includes/page.php';

// Live server: index.html sits next to this file. Local PHP server: use the React build.
$index = is_file(__DIR__ . '/index.html') ? __DIR__ . '/index.html' : dirname(__DIR__) . '/frontend/dist/index.html';
render_page($index);
