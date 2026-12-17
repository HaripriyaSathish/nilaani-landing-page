<?php
/** GET /api/content.php  -> all public website content (settings + section items) */
require_once __DIR__ . '/../includes/api.php';
api_headers();

try {
    $private = '/^(smtp_|whatsapp_api|whatsapp_phone_id|whatsapp_notify|notify_emails|send_autoreply|enquiry_subject|whatsapp_enquiry_title)/';
    $settings = [];
    foreach (settings() as $k => $v) if (!preg_match($private, $k)) $settings[$k] = $v;

    $items = [];
    $rows = db()->query('SELECT id, section, title, subtitle, description, icon, image, image_alt, link FROM section_items WHERE is_active = 1 ORDER BY section, sort_order, id')->fetchAll();
    foreach ($rows as $r) { $s = $r['section']; unset($r['section']); $items[$s][] = $r; }

    header('Cache-Control: public, max-age=60');
    json_out(['settings' => $settings, 'items' => $items]);
} catch (Throwable $e) {
    error_log('content.php: ' . $e->getMessage());
    json_out(['error' => 'Content unavailable'], 500);
}
