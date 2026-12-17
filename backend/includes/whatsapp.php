<?php
/**
 * WhatsApp helpers.
 *  1. wa_link()       -> click-to-chat link (used by the website after an enquiry, no API needed)
 *  2. wa_api_notify() -> optional automatic notification via the official WhatsApp Cloud API (Meta)
 */

/** Digits only, in international format. Indian numbers without a country code get 91. */
function wa_clean_number(string $n): string {
    $d = preg_replace('/\D+/', '', $n);
    if (str_starts_with($d, '00')) $d = substr($d, 2);                       // 0091...
    if (strlen($d) === 11 && $d[0] === '0') $d = substr($d, 1);              // 08438887771
    if (strlen($d) === 10 && preg_match('/^[6-9]/', $d)) $d = '91' . $d;     // 8438887771
    return $d;
}

/** True when the number looks like a valid international mobile number (10-15 digits). */
function wa_number_ok(string $n): bool {
    $d = wa_clean_number($n);
    return (bool)preg_match('/^[1-9]\d{9,14}$/', $d) && (!str_starts_with($d, '91') || preg_match('/^91[6-9]\d{9}$/', $d));
}

function wa_link(string $number, string $text): string {
    return 'https://wa.me/' . wa_clean_number($number) . '?text=' . rawurlencode($text);
}

function enquiry_whatsapp_text(array $e): string {
    $lines = [
        '*' . (setting('whatsapp_enquiry_title') ?: 'New Business Enquiry - NEPL') . '*',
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
