<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/media_store.php';

ini_set('session.use_strict_mode', '1');
session_name('nepl_admin');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();

header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function is_logged_in(): bool { return !empty($_SESSION['admin_id']); }

function require_login(): void {
    if (!is_logged_in()) { header('Location: index.php'); exit; }
    // 2 hour idle timeout
    if (time() - ($_SESSION['last_seen'] ?? 0) > 7200) { session_destroy(); header('Location: index.php?expired=1'); exit; }
    $_SESSION['last_seen'] = time();
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function verify_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Security token expired. Please go back and refresh the page.');
    }
}

/** Flash shown as the centered popup on next page load. type: success | error */
function flash(string $msg, string $type = 'success'): void { $_SESSION['flash'] = ['msg' => $msg, 'type' => $type]; }
function take_flash(): ?array { $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }

function redirect(string $url): never { header('Location: ' . $url); exit; }

/**
 * Handle an image upload. Returns public URL or null when no file was sent.
 * Throws RuntimeException on invalid files.
 */
function handle_upload(string $field): ?string {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return null;
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Upload failed (code ' . $f['error'] . ')');
    if ($f['size'] > MAX_UPLOAD_MB * 1024 * 1024) throw new RuntimeException('Image must be under ' . MAX_UPLOAD_MB . ' MB');
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif', 'image/svg+xml' => 'svg', 'image/x-icon' => 'ico', 'image/vnd.microsoft.icon' => 'ico'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if (!isset($types[$mime])) throw new RuntimeException('Only JPG, PNG, WEBP, GIF, SVG or ICO images are allowed');
    if ($types[$mime] === 'svg') {
        $svg = file_get_contents($f['tmp_name']);
        if (preg_match('/<script|on\w+\s*=|javascript:/i', $svg)) throw new RuntimeException('SVG contains unsafe content');
    } elseif (!in_array($types[$mime], ['ico'], true) && @getimagesize($f['tmp_name']) === false) {
        throw new RuntimeException('File is not a valid image');
    }
    $name = date('Ymd') . '-' . bin2hex(random_bytes(6)) . '.' . $types[$mime];
    if (!is_uploaded_file($f['tmp_name'])) throw new RuntimeException('Could not store the uploaded file');
    media_store_put($name, file_get_contents($f['tmp_name']), $mime);   // disk locally, Neon on Render
    return UPLOAD_URL . '/' . $name;
}

/** Image URL for <img> inside admin (all images live in /media). */
function admin_img(string $src): string { return $src; }

/** List of images in the Media Library, newest first. */
function media_files(): array { return media_store_list(); }
