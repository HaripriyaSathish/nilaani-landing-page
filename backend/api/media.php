<?php
/**
 * Serves /media/<name> from the database (Render + Neon). Apache's .htaccess and router.php
 * send /media/* here when the file is not on disk.
 */
require_once __DIR__ . '/../includes/media_store.php';

$name = basename((string)($_GET['f'] ?? ''));
try {
    $img = media_valid_name($name) ? media_store_get($name) : null;
} catch (Throwable $e) {
    $img = null;
}
if (!$img) {
    http_response_code(404);
    header('Content-Type: text/plain');
    exit('Not found');
}

$etag = '"' . md5($name . $img['time'] . strlen($img['data'])) . '"';
header('ETag: ' . $etag);
header('Cache-Control: public, max-age=2592000');
header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $img['time']) . ' GMT');
header('X-Content-Type-Options: nosniff');
if ($img['mime'] === 'image/svg+xml') header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'");
if (trim($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) { http_response_code(304); exit; }
header('Content-Type: ' . $img['mime']);
header('Content-Length: ' . strlen($img['data']));
echo $img['data'];
