<?php
/**
 * Router for PHP's built-in dev server:  php -S localhost:8000 -t backend backend/router.php
 * (Apache/Nginx on the live server do not use this file.)
 */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// /admin -> /admin/ so relative links in the admin panel work
if ($path === '/admin') {
    header('Location: /admin/', true, 301);
    exit;
}

// Block private folders
if (preg_match('#^/(includes|install)(/|$)#', $path)) {
    http_response_code(403);
    exit('Forbidden');
}
// Never execute scripts from media
if (preg_match('#^/media/.*\.(php|phtml|phar)$#i', $path)) {
    http_response_code(403);
    exit('Forbidden');
}

$file = __DIR__ . $path;
if ($path !== '/' && is_file($file)) return false;                  // static file or PHP script

// Images not on disk come from the database (Neon on Render)
if (str_starts_with($path, '/media/')) {
    $_GET['f'] = rawurldecode(substr($path, 7));
    require __DIR__ . '/api/media.php';
    exit;
}
if (is_dir($file) && is_file(rtrim($file, '/') . '/index.php')) return false;

// Serve the built React site (frontend/dist) if it exists
$dist = dirname(__DIR__) . '/frontend/dist';
if (is_file($dist . $path) && $path !== '/') {
    $types = ['js' => 'text/javascript', 'css' => 'text/css', 'svg' => 'image/svg+xml', 'webp' => 'image/webp', 'png' => 'image/png', 'xml' => 'application/xml', 'txt' => 'text/plain', 'json' => 'application/json', 'ico' => 'image/x-icon'];
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    header('Content-Type: ' . ($types[$ext] ?? 'application/octet-stream'));
    readfile($dist . $path);
    exit;
}
if (is_file($dist . '/index.html')) {
    require __DIR__ . '/includes/page.php';   // adds the SEO tags + noscript text
    render_page($dist . '/index.html');
}
header('Content-Type: text/html; charset=utf-8');
echo '<p style="font-family:sans-serif">Backend is running. Open the website at <a href="http://localhost:5173">http://localhost:5173</a> and the admin at <a href="/admin/">/admin/</a>.</p>';
