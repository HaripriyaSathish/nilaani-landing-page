<?php
/**
 * WhatsApp helpers.
 *  1. wa_link()       -> click-to-chat link (used by the website after an enquiry, no API needed)
 *  2. wa_api_notify() -> optional automatic notification via the official WhatsApp Cloud API (Meta)
 */

function wa_clean_number(string $n): string {
    return preg_replace('/\D+/', '', $n);
}

function wa_link(string $number, string $text): string {
    return 'https://wa.me/' . wa_clean_number($number) . '?text=' . rawurlencode($text);
}

function enquiry_whatsapp_text(array $e): string {
    $lines = [
        '*New Website Enquiry - NEPL*',
        'Name: ' . $e['name'],
        'Phone: ' . $e['phone'],
        'Email: ' . $e['email'],
    ];
    if (!empty($e['service'])) $lines[] = 'Service: ' . $e['service'];
    $lines[] = 'Message: ' . $e['message'];
    return implode("\n", $lines);
}

/** Returns [bool ok, string info] */
function wa_api_notify(string $text): array {
    if (setting('whatsapp_api_enabled') !== '1') return [false, 'Cloud API disabled'];
    $token = setting('whatsapp_api_token');
    $phoneId = setting('whatsapp_phone_id');
    $to = wa_clean_number(setting('whatsapp_notify_to'));
    if (!$token || !$phoneId || !$to) return [false, 'Cloud API not configured'];
    if (!function_exists('curl_init')) return [false, 'PHP cURL extension missing'];

    $ch = curl_init('https://graph.facebook.com/v20.0/' . rawurlencode($phoneId) . '/messages');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $token, 'Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode([
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => 'text',
            'text' => ['preview_url' => false, 'body' => $text],
        ]),
    ]);
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);
    if ($res === false) return [false, $err];
    return [$code >= 200 && $code < 300, $code . ' ' . substr((string)$res, 0, 300)];
}
