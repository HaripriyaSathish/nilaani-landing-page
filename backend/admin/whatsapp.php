<?php
require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/_layout.php';
require_once __DIR__ . '/../includes/whatsapp.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $bad = [];
    foreach (['whatsapp_number' => 'WhatsApp number', 'whatsapp_notify_to' => 'Alert number'] as $k => $label) {
        $v = trim($_POST[$k] ?? '');
        if ($v !== '' && !wa_number_ok($v)) $bad[] = $label;
        save_setting($k, $v === '' ? '' : wa_clean_number($v));
    }
    $call = trim($_POST['call_number'] ?? '');
    save_setting('call_number', $call === '' ? '' : '+' . wa_clean_number($call));
    foreach (['whatsapp_float_text', 'whatsapp_enquiry_title'] as $k) save_setting($k, trim($_POST[$k] ?? ''));
    save_setting('whatsapp_phone_id', trim($_POST['whatsapp_phone_id'] ?? ''));
    if (($_POST['whatsapp_api_token'] ?? '') !== '') save_setting('whatsapp_api_token', trim($_POST['whatsapp_api_token']));
    foreach (['whatsapp_float', 'call_float', 'whatsapp_redirect', 'whatsapp_api_enabled'] as $k) save_setting($k, isset($_POST[$k]) ? '1' : '0');
    settings(true);
    if (($_POST['action'] ?? '') === 'test') {
        [$ok, $info] = wa_api_notify("✅ Test message from the NEPL website admin panel.");
        flash($ok ? 'Settings saved and WhatsApp test message sent successfully.' : 'Settings saved, but the WhatsApp test failed: ' . $info, $ok ? 'success' : 'error');
    } elseif ($bad) {
        flash(implode(' and ', $bad) . ' does not look like a valid mobile number. Use the full number with country code, e.g. 919025574617.', 'error');
    } else {
        flash('WhatsApp settings changed successfully. Tip: open your website and tap the WhatsApp button to confirm the number is on WhatsApp.');
    }
    redirect('whatsapp.php');
}

admin_header('WhatsApp & Call', 'whatsapp', 'Floating buttons, click-to-chat and automatic WhatsApp alerts');
$s = settings();
$sw = fn($k, $title, $sub) => '<label class="field full toggle-row"><span class="switch"><input type="checkbox" name="' . $k . '" ' . (($s[$k] ?? '') === '1' ? 'checked' : '') . '><i></i></span><span><strong>' . $title . '</strong><small>' . $sub . '</small></span></label>';
?>
<form method="post">
<?= csrf_field() ?>
<div class="card form-card">
  <div class="card-head">
    <div><h2><i data-lucide="message-circle"></i> Floating buttons &amp; click-to-chat</h2><p>Works instantly – no API account needed.</p></div>
    <button class="btn btn-primary" name="action" value="save"><i data-lucide="save"></i> Save</button>
  </div>
  <div class="grid-fields">
    <div class="field"><label>WhatsApp number (with country code)</label><input class="input" name="whatsapp_number" value="<?= e($s['whatsapp_number'] ?? '') ?>" placeholder="919025574617"><small class="help">Must be a number that has a WhatsApp account. Country code first, e.g. 919025574617 (91 is added automatically for 10-digit Indian numbers).</small></div>
    <div class="field"><label>Call number</label><input class="input" name="call_number" value="<?= e($s['call_number'] ?? '') ?>" placeholder="+918438887771"></div>
    <div class="field full"><label>WhatsApp button pre-filled message</label><input class="input" name="whatsapp_float_text" value="<?= e(($s['whatsapp_float_text'] ?? '') ?: 'Hello Nilaani Engineers, I would like to discuss a project.') ?>"><small class="help">The message already typed in WhatsApp when a visitor taps the green WhatsApp button.</small></div>
    <div class="field full"><label>Enquiry WhatsApp message title</label><input class="input" name="whatsapp_enquiry_title" value="<?= e(($s['whatsapp_enquiry_title'] ?? '') ?: 'New Business Enquiry - NEPL') ?>"><small class="help">First line of the WhatsApp message sent after an enquiry form is submitted (followed by the customer's name, phone, email, service and message).</small></div>
    <?= $sw('whatsapp_float', 'Show floating WhatsApp button', 'Green button on the right side of the website.') ?>
    <?= $sw('call_float', 'Show floating Call button', 'Tap-to-call button on the right side of the website.') ?>
    <?= $sw('whatsapp_redirect', 'Open WhatsApp after an enquiry is submitted', 'The customer is offered a pre-filled WhatsApp message with their enquiry details, sent to your number.') ?>
  </div>
</div>

<div class="card form-card">
  <div class="card-head">
    <div><h2><i data-lucide="bot"></i> Automatic WhatsApp alerts (optional)</h2><p>Uses the official <b>WhatsApp Cloud API</b> (Meta for Developers). Every enquiry is pushed to your WhatsApp automatically.</p></div>
    <button class="btn btn-primary" name="action" value="save"><i data-lucide="save"></i> Save</button>
  </div>
  <div class="grid-fields">
    <?= $sw('whatsapp_api_enabled', 'Enable Cloud API alerts', 'Requires a Meta Business app, a phone number ID and a permanent access token.') ?>
    <div class="field"><label>Phone number ID</label><input class="input" name="whatsapp_phone_id" value="<?= e($s['whatsapp_phone_id'] ?? '') ?>"></div>
    <div class="field"><label>Send alerts to (number with country code)</label><input class="input" name="whatsapp_notify_to" value="<?= e($s['whatsapp_notify_to'] ?? '') ?>"></div>
    <div class="field full"><label>Access token</label><input class="input" type="password" name="whatsapp_api_token" placeholder="<?= ($s['whatsapp_api_token'] ?? '') !== '' ? '•••••••• (saved – leave blank to keep)' : 'Paste permanent access token' ?>" autocomplete="new-password"></div>
  </div>
  <div class="test-box">
    <div><h3><i data-lucide="send"></i> Send a test alert</h3><p>Note: Meta only delivers free-form messages within 24h of the recipient messaging your business number.</p></div>
    <button class="btn btn-dark" name="action" value="test"><i data-lucide="send"></i> Send test</button>
  </div>
</div>
</form>
<?php admin_footer();
