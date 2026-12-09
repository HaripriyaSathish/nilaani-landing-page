<?php
function admin_header(string $title, string $active, string $subtitle = ''): void {
    $pages = require __DIR__ . '/_sections.php';
    try { $newCount = (int)db()->query("SELECT COUNT(*) FROM enquiries WHERE status='new'")->fetchColumn(); } catch (Throwable $e) { $newCount = 0; }
    $groups = ['Overview' => [
        ['dashboard.php', 'layout-dashboard', 'Dashboard', 'dashboard', 0],
        ['enquiries.php', 'inbox', 'Enquiries', 'enquiries', $newCount],
        ['media.php', 'images', 'Media Library', 'media', 0],
    ]];
    foreach ($pages as $key => $p) $groups[$p['group']][] = ['content.php?page=' . $key, $p['icon'], $p['title'], 'content:' . $key, 0];
    $groups['Settings'][] = ['smtp.php', 'mail', 'SMTP / Email', 'smtp', 0];
    $groups['Settings'][] = ['whatsapp.php', 'message-circle', 'WhatsApp', 'whatsapp', 0];
    $groups['Settings'][] = ['password.php', 'key-round', 'Change Password', 'password', 0];
    $flash = take_flash();
    ?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title) ?> · NEPL Admin</title>
<link rel="icon" href="<?= e(admin_img(setting('logo', '/images/logo.webp'))) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/admin.css?v=3">
<script src="assets/lucide.min.js"></script>
<script src="assets/custom-icons.js"></script>
</head>
<body class="admin">
<div class="shell">
  <aside class="sidebar" id="sidebar">
    <div class="sb-brand">
      <img src="<?= e(admin_img(setting('logo', '/images/logo.webp'))) ?>" alt="NEPL">
      <div><strong>NEPL Admin</strong><span>Website Manager</span></div>
    </div>
    <nav class="sb-nav">
      <?php foreach ($groups as $g => $links): ?>
        <div class="sb-group"><?= e($g) ?></div>
        <?php foreach ($links as [$href, $icon, $label, $key, $badge]): ?>
          <a href="<?= e($href) ?>" class="sb-link<?= $active === $key ? ' active' : '' ?>" title="<?= e($label) ?>">
            <i data-lucide="<?= e($icon) ?>"></i><span><?= e($label) ?></span>
            <?php if ($badge): ?><em class="badge"><?= $badge ?></em><?php endif; ?>
          </a>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </nav>
    <div class="sb-foot">
      <a href="/" target="_blank" class="sb-link"><i data-lucide="external-link"></i><span>View Website</span></a>
      <a href="logout.php" class="sb-link logout"><i data-lucide="log-out"></i><span>Logout</span></a>
    </div>
  </aside>
  <div class="sb-overlay" onclick="document.body.classList.remove('sb-open')"></div>
  <main class="main">
    <header class="topbar">
      <button class="icon-btn menu-btn" onclick="document.body.classList.toggle('sb-open')" aria-label="Menu"><i data-lucide="menu"></i></button>
      <button class="icon-btn collapse-btn" onclick="toggleCollapse()" aria-label="Collapse sidebar"><i data-lucide="panel-left"></i></button>
      <div class="tb-title"><h1><?= e($title) ?></h1><?php if ($subtitle): ?><p><?= e($subtitle) ?></p><?php endif; ?></div>
      <div class="tb-user">
        <a href="enquiries.php?status=new" class="icon-btn bell" title="New enquiries"><i data-lucide="bell"></i><?php if ($newCount): ?><em><?= $newCount ?></em><?php endif; ?></a>
        <div class="avatar"><?= e(strtoupper(substr($_SESSION['admin_user'] ?? 'A', 0, 1))) ?></div>
        <div class="tb-name"><strong><?= e($_SESSION['admin_user'] ?? 'admin') ?></strong><span>Administrator</span></div>
      </div>
    </header>
    <div class="content fade-in">
<?php
    if ($flash) {
        echo '<script>window.__flash=' . json_encode($flash, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . ';</script>';
    }
}

function admin_footer(): void { ?>
    </div>
  </main>
</div>

<!-- Centered result popup -->
<div class="popup-backdrop" id="popup" aria-hidden="true">
  <div class="popup" role="alertdialog" aria-live="assertive">
    <div class="popup-icon success">
      <svg viewBox="0 0 52 52"><circle cx="26" cy="26" r="24" fill="none"/><path fill="none" d="M15 27l7 7 15-16"/></svg>
    </div>
    <div class="popup-icon error">
      <svg viewBox="0 0 52 52"><circle cx="26" cy="26" r="24" fill="none"/><path fill="none" d="M18 18l16 16M34 18L18 34"/></svg>
    </div>
    <h3 id="popup-title">Changed Successfully</h3>
    <p id="popup-msg"></p>
    <button class="btn btn-primary" onclick="closePopup()">OK</button>
    <div class="popup-bar"></div>
  </div>
</div>

<!-- Confirm dialog -->
<div class="popup-backdrop" id="confirm" aria-hidden="true">
  <div class="popup">
    <div class="popup-icon warn show"><i data-lucide="triangle-alert"></i></div>
    <h3>Are you sure?</h3>
    <p id="confirm-msg">This cannot be undone.</p>
    <div class="popup-actions">
      <button class="btn btn-light" onclick="closeConfirm()">Cancel</button>
      <button class="btn btn-danger" id="confirm-yes">Yes, delete</button>
    </div>
  </div>
</div>
<!-- Media picker -->
<div class="modal-backdrop" id="mediaPicker" aria-hidden="true">
  <div class="modal wide">
    <div class="modal-head"><h3><i data-lucide="images"></i> Choose from Media Library</h3><button type="button" class="icon-btn" onclick="closeMediaPicker()"><i data-lucide="x"></i></button></div>
    <div class="modal-body">
      <label class="dropzone"><input type="file" accept="image/*" multiple id="mpUpload"><i data-lucide="upload-cloud"></i><span><b>Upload new</b> or drag images here</span></label>
      <input class="input sm" placeholder="Search…" oninput="filterMedia(this.value)">
      <div class="media-grid picker" id="mpGrid"><div class="empty sm"><p>Loading…</p></div></div>
    </div>
  </div>
</div>
<script>window.__csrf = '<?= csrf_token() ?>';</script>
<script src="assets/admin.js?v=3"></script>
</body>
</html>
<?php }
