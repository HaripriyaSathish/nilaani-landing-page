<?php
require_once __DIR__ . '/_bootstrap.php';
if (is_logged_in()) redirect('dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $_SESSION['login_attempts'] = $_SESSION['login_attempts'] ?? [];
    $_SESSION['login_attempts'] = array_filter($_SESSION['login_attempts'], fn($t) => $t > time() - 600);
    if (count($_SESSION['login_attempts']) >= 8) {
        $error = 'Too many attempts. Please wait 10 minutes.';
    } else {
        $u = trim($_POST['username'] ?? '');
        $p = (string)($_POST['password'] ?? '');
        try {
            $st = db()->prepare('SELECT * FROM admins WHERE username = ?');
            $st->execute([$u]);
            $a = $st->fetch();
            if ($a && password_verify($p, $a['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int)$a['id'];
                $_SESSION['admin_user'] = $a['username'];
                $_SESSION['last_seen'] = time();
                unset($_SESSION['login_attempts']);
                db()->prepare('UPDATE admins SET last_login = NOW() WHERE id = ?')->execute([$a['id']]);
                flash('Welcome back, ' . $a['username'] . '! You have logged in successfully.');
                redirect('dashboard.php');
            }
            $_SESSION['login_attempts'][] = time();
            $error = 'Invalid username or password';
        } catch (Throwable $ex) {
            $error = 'Database connection failed. Check includes/config.local.php (or config.php)';
        }
    }
}
$logo = admin_img(setting_safe('logo', '/images/logo.webp'));
function setting_safe($k, $d) { try { return setting($k, $d); } catch (Throwable $e) { return $d; } }
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Admin Login · NEPL</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/admin.css?v=3">
<script src="assets/lucide.min.js"></script>
</head>
<body class="login-page">
  <canvas id="grid-canvas" aria-hidden="true"></canvas>
  <div class="login-orb o1"></div><div class="login-orb o2"></div><div class="login-orb o3"></div>

  <div class="login-wrap">
    <section class="login-art">
      <div class="art-inner">
        <span class="art-eyebrow"><i></i> ADMIN CONSOLE</span>
        <h1>Power your <span>website</span><br>with one dashboard.</h1>
        <p>Manage content, projects, enquiries, SMTP email and WhatsApp alerts for Nilaani Engineers Pvt Ltd.</p>
        <svg class="art-tower" viewBox="0 0 200 260" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path class="draw" d="M100 10v20M70 250 100 30l30 220M40 80h120M52 130h96M40 80v14M160 80v14M52 130v14M148 130v14M86 80l22 50M114 80l-22 50M80 130l44 70M120 130l-44 70M74 200h52M60 250h80"/>
          <path class="wire w1" d="M0 70 Q 20 90 40 80"/><path class="wire w2" d="M160 80 Q 180 92 200 72"/>
          <circle class="spark" cx="100" cy="30" r="4" fill="currentColor"/>
        </svg>
        <ul class="art-points">
          <li><i data-lucide="layout-dashboard"></i> Every section is editable</li>
          <li><i data-lucide="mail"></i> Enquiries by email &amp; WhatsApp</li>
          <li><i data-lucide="shield-check"></i> Secure, session-based access</li>
        </ul>
      </div>
    </section>

    <section class="login-card-wrap">
      <form method="post" class="login-card<?= $error ? ' shake' : '' ?>" autocomplete="on">
        <?= csrf_field() ?>
        <img src="<?= e($logo) ?>" alt="NEPL" class="login-logo">
        <h2>Welcome back <span class="wave">👋</span></h2>
        <p class="muted">Sign in to manage your website</p>

        <?php if ($error): ?><div class="alert error"><i data-lucide="circle-alert"></i><?= e($error) ?></div><?php endif; ?>
        <?php if (isset($_GET['expired'])): ?><div class="alert info"><i data-lucide="clock"></i>Session expired, please sign in again.</div><?php endif; ?>
        <?php if (isset($_GET['bye'])): ?><div class="alert ok"><i data-lucide="circle-check"></i>You have been logged out.</div><?php endif; ?>

        <label class="float-field">
          <i data-lucide="user"></i>
          <input type="text" name="username" placeholder=" " required autofocus value="<?= e($_POST['username'] ?? '') ?>">
          <span>Username</span>
        </label>
        <label class="float-field">
          <i data-lucide="lock"></i>
          <input type="password" name="password" id="pw" placeholder=" " required>
          <span>Password</span>
          <button type="button" class="eye" onclick="const p=document.getElementById('pw');p.type=p.type==='password'?'text':'password';this.classList.toggle('on')" aria-label="Show password"><i data-lucide="eye"></i></button>
        </label>

        <button class="btn btn-primary btn-block login-btn"><span>Sign In</span><i data-lucide="arrow-right"></i></button>
        <a href="/" class="back-link"><i data-lucide="arrow-left"></i> Back to website</a>
      </form>
    </section>
  </div>
<script>
lucide.createIcons();
// Animated energy grid background
(function () {
  const c = document.getElementById('grid-canvas'), x = c.getContext('2d');
  let w, h, pts = [];
  function size() { w = c.width = innerWidth; h = c.height = innerHeight; pts = Array.from({ length: Math.min(70, Math.floor(w * h / 18000)) }, () => ({ x: Math.random() * w, y: Math.random() * h, vx: (Math.random() - .5) * .4, vy: (Math.random() - .5) * .4 })); }
  size(); addEventListener('resize', size);
  (function tick() {
    x.clearRect(0, 0, w, h);
    for (const p of pts) { p.x += p.vx; p.y += p.vy; if (p.x < 0 || p.x > w) p.vx *= -1; if (p.y < 0 || p.y > h) p.vy *= -1; }
    for (let i = 0; i < pts.length; i++) for (let j = i + 1; j < pts.length; j++) {
      const a = pts[i], b = pts[j], d = Math.hypot(a.x - b.x, a.y - b.y);
      if (d < 140) { x.strokeStyle = `rgba(56,189,248,${(1 - d / 140) * .35})`; x.lineWidth = 1; x.beginPath(); x.moveTo(a.x, a.y); x.lineTo(b.x, b.y); x.stroke(); }
    }
    for (const p of pts) { x.fillStyle = 'rgba(125,211,252,.8)'; x.beginPath(); x.arc(p.x, p.y, 1.6, 0, 6.3); x.fill(); }
    requestAnimationFrame(tick);
  })();
})();
document.querySelector('.login-card').addEventListener('submit', e => e.currentTarget.querySelector('.login-btn').classList.add('loading'));
</script>
</body>
</html>
