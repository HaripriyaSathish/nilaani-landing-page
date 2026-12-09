<?php
require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/_layout.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $st = db()->prepare('SELECT * FROM admins WHERE id = ?');
    $st->execute([$_SESSION['admin_id']]);
    $a = $st->fetch();
    $new = (string)($_POST['new'] ?? '');
    $username = trim($_POST['username'] ?? $a['username']);
    if (!$a || !password_verify((string)($_POST['current'] ?? ''), $a['password_hash'])) flash('Current password is incorrect.', 'error');
    elseif (!preg_match('/^[A-Za-z0-9_.@-]{3,60}$/', $username)) flash('Username must be 3–60 letters, numbers or . _ @ -', 'error');
    elseif ($new !== '' && strlen($new) < 8) flash('New password must be at least 8 characters.', 'error');
    elseif ($new !== ($_POST['confirm'] ?? '')) flash('New passwords do not match.', 'error');
    else {
        try {
            $hash = $new !== '' ? password_hash($new, PASSWORD_DEFAULT) : $a['password_hash'];
            db()->prepare('UPDATE admins SET username = ?, password_hash = ? WHERE id = ?')->execute([$username, $hash, $a['id']]);
            $_SESSION['admin_user'] = $username;
            flash('Login details changed successfully.');
        } catch (PDOException $ex) { flash('That username is already taken.', 'error'); }
    }
    redirect('password.php');
}

admin_header('Change Password', 'password', 'Update your admin login');
?>
<form method="post" class="card form-card narrow">
  <?= csrf_field() ?>
  <div class="card-head"><div><h2><i data-lucide="key-round"></i> Login details</h2><p>Leave the new password blank to only change the username.</p></div></div>
  <div class="grid-fields one">
    <div class="field"><label>Username</label><input class="input" name="username" value="<?= e($_SESSION['admin_user']) ?>" required></div>
    <div class="field"><label>Current password</label><input class="input" type="password" name="current" required autocomplete="current-password"></div>
    <div class="field"><label>New password</label><input class="input" type="password" name="new" minlength="8" autocomplete="new-password" data-strength><div class="strength"><i></i></div></div>
    <div class="field"><label>Confirm new password</label><input class="input" type="password" name="confirm" autocomplete="new-password"></div>
  </div>
  <div class="form-actions"><button class="btn btn-primary"><i data-lucide="save"></i> Update</button></div>
</form>
<?php admin_footer();
