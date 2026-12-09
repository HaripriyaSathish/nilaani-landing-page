<?php
require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/_layout.php';
require_once __DIR__ . '/../includes/mailer.php';
require_login();

$pdo = db();
$stat = fn($sql) => (int)$pdo->query($sql)->fetchColumn();
$total = $stat('SELECT COUNT(*) FROM enquiries');
$new = $stat("SELECT COUNT(*) FROM enquiries WHERE status='new'");
// CURRENT_DATE works in both MySQL and PostgreSQL; month start is computed in PHP (same Asia/Kolkata time zone)
$today = $stat('SELECT COUNT(*) FROM enquiries WHERE DATE(created_at) = CURRENT_DATE');
$st = $pdo->prepare('SELECT COUNT(*) FROM enquiries WHERE created_at >= ?'); $st->execute([date('Y-m-01 00:00:00')]);
$month = (int)$st->fetchColumn();

$days = [];
for ($i = 13; $i >= 0; $i--) $days[date('Y-m-d', strtotime("-$i day"))] = 0;
foreach ($pdo->query('SELECT DATE(created_at) d, COUNT(*) c FROM enquiries WHERE created_at >= ' . sql_days_ago(13) . ' GROUP BY d') as $r) $days[$r['d']] = (int)$r['c'];
$max = max(1, max($days));

$byService = $pdo->query("SELECT COALESCE(NULLIF(service,''),'Not specified') s, COUNT(*) c FROM enquiries GROUP BY s ORDER BY c DESC LIMIT 6")->fetchAll();
$recent = $pdo->query('SELECT * FROM enquiries ORDER BY id DESC LIMIT 6')->fetchAll();
$items = $stat('SELECT COUNT(*) FROM section_items WHERE is_active=1');

admin_header('Dashboard', 'dashboard', 'Overview of your website and enquiries');
?>
<div class="welcome card">
  <div>
    <h2>Hello, <?= e($_SESSION['admin_user']) ?> 👋</h2>
    <p>Here is what is happening on <b>nilaaniengineers.com</b> today.</p>
  </div>
  <div class="welcome-actions">
    <a href="content.php?page=hero" class="btn btn-light"><i data-lucide="pencil"></i> Edit Website</a>
    <a href="enquiries.php" class="btn btn-primary"><i data-lucide="inbox"></i> View Enquiries</a>
  </div>
</div>

<div class="stats-grid">
  <?php foreach ([
    ['Total Enquiries', $total, 'inbox', 'blue'],
    ['New / Unread', $new, 'bell-ring', 'amber'],
    ['Today', $today, 'calendar-check', 'green'],
    ['This Month', $month, 'trending-up', 'violet'],
  ] as $i => [$l, $v, $ic, $c]): ?>
  <div class="stat card tone-<?= $c ?>" style="--d:<?= $i * 80 ?>ms">
    <div class="stat-icon"><i data-lucide="<?= $ic ?>"></i></div>
    <div><span><?= $l ?></span><strong data-count-to="<?= $v ?>">0</strong></div>
  </div>
  <?php endforeach; ?>
</div>

<div class="dash-grid">
  <div class="card">
    <div class="card-head"><div><h2><i data-lucide="bar-chart-3"></i> Enquiries – last 14 days</h2></div></div>
    <div class="bars">
      <?php foreach ($days as $d => $c): ?>
        <div class="bar" title="<?= date('d M', strtotime($d)) ?>: <?= $c ?>"><i style="--h:<?= round($c / $max * 100) ?>%"><?php if ($c): ?><b><?= $c ?></b><?php endif; ?></i><span><?= date('d', strtotime($d)) ?></span></div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="card">
    <div class="card-head"><div><h2><i data-lucide="pie-chart"></i> By service</h2></div></div>
    <?php if (!$byService): ?><div class="empty sm"><p>No enquiries yet</p></div><?php endif; ?>
    <ul class="hbars">
      <?php foreach ($byService as $r): ?>
        <li><span><?= e($r['s']) ?></span><div><i style="--w:<?= round($r['c'] / max(1, $total) * 100) ?>%"></i></div><b><?= (int)$r['c'] ?></b></li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>

<div class="dash-grid">
  <div class="card">
    <div class="card-head"><div><h2><i data-lucide="clock"></i> Recent enquiries</h2></div><a href="enquiries.php" class="btn btn-light sm">View all</a></div>
    <?php if (!$recent): ?><div class="empty"><i data-lucide="inbox"></i><p>No enquiries yet. They will appear here as soon as someone submits the form.</p></div>
    <?php else: ?>
    <div class="table-wrap"><table class="table">
      <thead><tr><th>Name</th><th>Service</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
      <?php foreach ($recent as $r): ?>
        <tr onclick="location='enquiries.php?view=<?= (int)$r['id'] ?>'" class="click">
          <td><strong><?= e($r['name']) ?></strong><small><?= e($r['phone']) ?></small></td>
          <td><?= e($r['service'] ?: '—') ?></td>
          <td><span class="status s-<?= e($r['status']) ?>"><?= e(str_replace('_', ' ', $r['status'])) ?></span></td>
          <td><?= date('d M, h:i A', strtotime($r['created_at'])) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php endif; ?>
  </div>
  <div class="card">
    <div class="card-head"><div><h2><i data-lucide="activity"></i> System status</h2></div></div>
    <ul class="checklist">
      <li class="<?= 'ok' ?>"><i data-lucide="database"></i><span>Database connected</span><b>OK</b></li>
      <li class="<?= smtp_configured() && setting('smtp_pass') !== '' ? 'ok' : 'warn' ?>"><i data-lucide="mail"></i><span>SMTP email</span><b><?= smtp_configured() && setting('smtp_pass') !== '' ? 'Configured' : '<a href="smtp.php">Set up</a>' ?></b></li>
      <li class="<?= setting('whatsapp_number') ? 'ok' : 'warn' ?>"><i data-lucide="message-circle"></i><span>WhatsApp click-to-chat</span><b><?= setting('whatsapp_number') ? 'On' : '<a href="whatsapp.php">Set up</a>' ?></b></li>
      <li class="<?= setting('whatsapp_api_enabled') === '1' ? 'ok' : 'muted' ?>"><i data-lucide="bot"></i><span>WhatsApp Cloud API alerts</span><b><?= setting('whatsapp_api_enabled') === '1' ? 'On' : 'Optional' ?></b></li>
      <li class="ok"><i data-lucide="layers"></i><span>Active content items</span><b><?= $items ?></b></li>
    </ul>
  </div>
</div>
<?php admin_footer();
