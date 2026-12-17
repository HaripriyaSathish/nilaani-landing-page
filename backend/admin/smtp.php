<?php
require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/_layout.php';
require_once __DIR__ . '/../includes/mailer.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach (['smtp_host', 'smtp_port', 'smtp_secure', 'smtp_user', 'smtp_from_email', 'smtp_from_name', 'notify_emails', 'enquiry_subject'] as $k) {
        save_setting($k, trim($_POST[$k] ?? ''));
    }
    if (($_POST['smtp_pass'] ?? '') !== '') save_setting('smtp_pass', $_POST['smtp_pass']); // keep old password if left blank
    save_setting('send_autoreply', isset($_POST['send_autoreply']) ? '1' : '0');
    settings(true);

    if (($_POST['action'] ?? '') === 'test') {
        $to = trim($_POST['test_to'] ?? '');
        try {
            if (!filter_var($to, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Enter a valid test email address');
            [$from, $name] = mail_from();
            make_mailer()->send($from, $name, [$to], 'SMTP test - NEPL website', email_template('SMTP TEST', '<p>Your SMTP settings are working. Website enquiries will be delivered to: <b>' . e(setting('notify_emails')) . '</b></p>'));
            flash('Settings saved and test email sent successfully to ' . $to . '.');
        } catch (Throwable $ex) {
            flash('Settings saved, but the test email failed: ' . $ex->getMessage(), 'error');
        }
    } else {
        flash('SMTP settings changed successfully.');
    }
    redirect('smtp.php');
}

admin_header('SMTP / Email Settings', 'smtp', 'Where website enquiries are emailed, and the server used to send them');
$s = settings();
?>
<form method="post" class="card form-card">
  <?= csrf_field() ?>
  <div class="card-head">
    <div><h2><i data-lucide="mail"></i> Outgoing mail server</h2><p>For Gmail / Google Workspace use <b>smtp.gmail.com</b>, port <b>587</b>, TLS and an <b>App Password</b>. For cPanel hosting use <b>mail.yourdomain.com</b>, port <b>465</b>, SSL.</p></div>
    <button class="btn btn-primary" name="action" value="save"><i data-lucide="save"></i> Save</button>
  </div>
  <div class="grid-fields">
    <div class="field"><label>SMTP host</label><input class="input" name="smtp_host" value="<?= e($s['smtp_host'] ?? '') ?>" placeholder="smtp.gmail.com"></div>
    <div class="field two">
      <div><label>Port</label><input class="input" name="smtp_port" value="<?= e($s['smtp_port'] ?? '587') ?>"></div>
      <div><label>Encryption</label>
        <select class="input" name="smtp_secure"><?php foreach (['tls' => 'TLS (587)', 'ssl' => 'SSL (465)', 'none' => 'None (25)'] as $k => $l): ?><option value="<?= $k ?>" <?= ($s['smtp_secure'] ?? '') === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select>
      </div>
    </div>
    <div class="field"><label>SMTP username</label><input class="input" name="smtp_user" value="<?= e($s['smtp_user'] ?? '') ?>" autocomplete="off"></div>
    <div class="field"><label>SMTP password</label><input class="input" type="password" name="smtp_pass" placeholder="<?= ($s['smtp_pass'] ?? '') !== '' ? '•••••••• (saved – leave blank to keep)' : 'Enter password / app password' ?>" autocomplete="new-password"></div>
    <div class="field"><label>From email</label><input class="input" name="smtp_from_email" value="<?= e($s['smtp_from_email'] ?? '') ?>"></div>
    <div class="field"><label>From name</label><input class="input" name="smtp_from_name" value="<?= e($s['smtp_from_name'] ?? '') ?>"></div>
    <div class="field full"><label>Send enquiry notifications to</label><input class="input" name="notify_emails" value="<?= e($s['notify_emails'] ?? '') ?>"><small class="help">Separate multiple emails with commas.</small></div>
    <div class="field full"><label>Enquiry email subject</label><input class="input" name="enquiry_subject" value="<?= e(($s['enquiry_subject'] ?? '') ?: 'New Business Enquiry - {name} (NEPL-{id})') ?>"><small class="help">Use <b>{name}</b>, <b>{service}</b> and <b>{id}</b> to insert the customer's name, the service they chose and the enquiry number.</small></div>
    <label class="field full toggle-row"><span class="switch"><input type="checkbox" name="send_autoreply" <?= ($s['send_autoreply'] ?? '') === '1' ? 'checked' : '' ?>><i></i></span><span><strong>Send a thank-you auto reply to the customer</strong><small>The customer receives a branded confirmation email.</small></span></label>
  </div>
  <div class="test-box">
    <div><h3><i data-lucide="send"></i> Send a test email</h3><p>Saves the settings above, then sends a test message.</p></div>
    <div class="test-row"><input class="input" name="test_to" type="email" placeholder="you@example.com" value="<?= e(explode(',', $s['notify_emails'] ?? '')[0]) ?>"><button class="btn btn-dark" name="action" value="test"><i data-lucide="send"></i> Send test</button></div>
  </div>
</form>
<?php admin_footer();
