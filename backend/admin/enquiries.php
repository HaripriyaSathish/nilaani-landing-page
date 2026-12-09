<?php
require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/_layout.php';
require_once __DIR__ . '/../includes/whatsapp.php';
require_login();
$pdo = db();

// ---- Actions ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $act = $_POST['action'] ?? '';
    if ($act === 'update') {
        $status = in_array($_POST['status'] ?? '', ['new', 'in_progress', 'closed'], true) ? $_POST['status'] : 'new';
        $pdo->prepare('UPDATE enquiries SET status = ?, notes = ? WHERE id = ?')->execute([$status, trim($_POST['notes'] ?? ''), $id]);
        flash('Enquiry updated successfully.');
        redirect('enquiries.php?view=' . $id);
    }
    if ($act === 'delete') {
        $pdo->prepare('DELETE FROM enquiries WHERE id = ?')->execute([$id]);
        flash('Enquiry deleted successfully.');
    }
    if ($act === 'bulk_delete' && !empty($_POST['ids'])) {
        $ids = array_map('intval', (array)$_POST['ids']);
        $pdo->prepare('DELETE FROM enquiries WHERE id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')')->execute($ids);
        flash(count($ids) . ' enquiries deleted successfully.');
    }
    if ($act === 'mark_read' && !empty($_POST['ids'])) {
        $ids = array_map('intval', (array)$_POST['ids']);
        $pdo->prepare("UPDATE enquiries SET status='in_progress' WHERE status='new' AND id IN (" . implode(',', array_fill(0, count($ids), '?')) . ')')->execute($ids);
        flash('Marked as in progress successfully.');
    }
    redirect('enquiries.php');
}

// ---- Filters ----
$q = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';
$where = []; $args = [];
if ($q !== '') { $lk = sql_like(); $where[] = "(name $lk ? OR email $lk ? OR phone $lk ? OR message $lk ? OR service $lk ?)"; $args = array_fill(0, 5, "%$q%"); }
if (in_array($status, ['new', 'in_progress', 'closed'], true)) { $where[] = 'status = ?'; $args[] = $status; }
$sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// ---- CSV export ----
if (isset($_GET['export'])) {
    $st = $pdo->prepare("SELECT id, created_at, name, email, phone, service, source, status, message, notes FROM enquiries $sqlWhere ORDER BY id DESC");
    $st->execute($args);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="nepl-enquiries-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['ID', 'Date', 'Name', 'Email', 'Phone', 'Service', 'Source', 'Status', 'Message', 'Notes']);
    while ($r = $st->fetch()) {
        // Neutralise spreadsheet formulas
        fputcsv($out, array_map(fn($v) => preg_match('/^[=+\-@]/', (string)$v) ? "'" . $v : $v, $r));
    }
    exit;
}

$per = 15;
$page = max(1, (int)($_GET['p'] ?? 1));
$st = $pdo->prepare("SELECT COUNT(*) FROM enquiries $sqlWhere"); $st->execute($args);
$count = (int)$st->fetchColumn();
$pages = max(1, (int)ceil($count / $per));
$st = $pdo->prepare("SELECT * FROM enquiries $sqlWhere ORDER BY id DESC LIMIT $per OFFSET " . (($page - 1) * $per));
$st->execute($args);
$rows = $st->fetchAll();

$view = null;
if (!empty($_GET['view'])) {
    $st = $pdo->prepare('SELECT * FROM enquiries WHERE id = ?'); $st->execute([(int)$_GET['view']]);
    $view = $st->fetch();
}
$counts = ['' => 0, 'new' => 0, 'in_progress' => 0, 'closed' => 0];
foreach ($pdo->query('SELECT status, COUNT(*) c FROM enquiries GROUP BY status') as $r) { $counts[$r['status']] = (int)$r['c']; $counts[''] += (int)$r['c']; }

admin_header('Enquiries', 'enquiries', 'Every enquiry submitted from the website');
$qs = fn($extra) => '?' . http_build_query(array_merge(['q' => $q, 'status' => $status], $extra));
?>
<div class="card">
  <div class="toolbar">
    <div class="tabs">
      <?php foreach (['' => 'All', 'new' => 'New', 'in_progress' => 'In Progress', 'closed' => 'Closed'] as $k => $l): ?>
        <a href="<?= e($qs(['status' => $k, 'p' => 1])) ?>" class="tab<?= $status === $k ? ' active' : '' ?>"><?= $l ?> <em><?= $counts[$k] ?></em></a>
      <?php endforeach; ?>
    </div>
    <form class="search" method="get">
      <input type="hidden" name="status" value="<?= e($status) ?>">
      <i data-lucide="search"></i><input class="input" name="q" value="<?= e($q) ?>" placeholder="Search name, phone, email…">
    </form>
    <a class="btn btn-light" href="<?= e($qs(['export' => 1])) ?>"><i data-lucide="download"></i> Export CSV</a>
  </div>

  <?php if (!$rows): ?>
    <div class="empty"><i data-lucide="inbox"></i><p>No enquiries found.</p></div>
  <?php else: ?>
  <form method="post" id="bulkForm">
    <?= csrf_field() ?>
    <div class="bulk-bar" id="bulkBar">
      <span id="bulkCount">0 selected</span>
      <button name="action" value="mark_read" class="btn btn-light sm"><i data-lucide="check"></i> Mark in progress</button>
      <button name="action" value="bulk_delete" class="btn btn-danger sm" data-confirm-btn="Delete the selected enquiries? This cannot be undone."><i data-lucide="trash-2"></i> Delete</button>
    </div>
    <div class="table-wrap"><table class="table">
      <thead><tr><th class="chk"><input type="checkbox" id="chkAll"></th><th>Customer</th><th>Service</th><th>Message</th><th>Status</th><th>Alerts</th><th>Date</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr class="<?= $r['status'] === 'new' ? 'unread' : '' ?>">
          <td class="chk"><input type="checkbox" name="ids[]" value="<?= (int)$r['id'] ?>" class="chk-row"></td>
          <td><strong><?= e($r['name']) ?></strong><small><?= e($r['email']) ?> · <?= e($r['phone']) ?></small></td>
          <td><?= e($r['service'] ?: '—') ?><?php if ($r['source'] === 'estimator'): ?><span class="tag">Estimator</span><?php endif; ?></td>
          <td class="msg"><?= e(mb_strimwidth($r['message'], 0, 70, '…')) ?></td>
          <td><span class="status s-<?= e($r['status']) ?>"><?= e(str_replace('_', ' ', $r['status'])) ?></span></td>
          <td class="alerts"><i data-lucide="mail" class="<?= $r['email_sent'] ? 'on' : '' ?>" title="Email <?= $r['email_sent'] ? 'sent' : 'not sent' ?>"></i><i data-lucide="message-circle" class="<?= $r['whatsapp_sent'] ? 'on' : '' ?>" title="WhatsApp API <?= $r['whatsapp_sent'] ? 'sent' : 'not sent' ?>"></i></td>
          <td class="nowrap"><?= date('d M Y', strtotime($r['created_at'])) ?><small><?= date('h:i A', strtotime($r['created_at'])) ?></small></td>
          <td><a class="icon-btn" href="<?= e($qs(['view' => $r['id'], 'p' => $page])) ?>" title="Open"><i data-lucide="eye"></i></a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </form>
  <?php if ($pages > 1): ?>
    <div class="pager">
      <?php for ($i = 1; $i <= $pages; $i++): ?><a href="<?= e($qs(['p' => $i])) ?>" class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a><?php endfor; ?>
    </div>
  <?php endif; ?>
  <?php endif; ?>
</div>

<?php if ($view): $meta = $view['meta'] ? json_decode($view['meta'], true) : null; ?>
<div class="modal-backdrop show" id="viewModal">
  <div class="modal wide">
    <div class="modal-head">
      <h3>Enquiry #<?= (int)$view['id'] ?> <span class="status s-<?= e($view['status']) ?>"><?= e(str_replace('_', ' ', $view['status'])) ?></span></h3>
      <a class="icon-btn" href="<?= e($qs(['p' => $page])) ?>"><i data-lucide="x"></i></a>
    </div>
    <div class="modal-body">
      <div class="detail-grid">
        <div><span>Name</span><strong><?= e($view['name']) ?></strong></div>
        <div><span>Phone</span><strong><a href="tel:<?= e($view['phone']) ?>"><?= e($view['phone']) ?></a></strong></div>
        <div><span>Email</span><strong><a href="mailto:<?= e($view['email']) ?>"><?= e($view['email']) ?></a></strong></div>
        <div><span>Service</span><strong><?= e($view['service'] ?: '—') ?></strong></div>
        <div><span>Received</span><strong><?= date('d M Y, h:i A', strtotime($view['created_at'])) ?></strong></div>
        <div><span>Source</span><strong><?= e(ucfirst($view['source'])) ?></strong></div>
        <?php if ($meta) foreach ($meta as $k => $v): ?><div><span><?= e(ucwords(str_replace('_', ' ', $k))) ?></span><strong><?= e($v) ?></strong></div><?php endforeach; ?>
      </div>
      <div class="message-box"><?= nl2br(e($view['message'])) ?></div>
      <div class="quick-actions">
        <a class="btn btn-wa" target="_blank" rel="noopener" href="<?= e(wa_link($view['phone'], 'Hello ' . $view['name'] . ', thank you for contacting Nilaani Engineers. ')) ?>"><i data-lucide="message-circle"></i> WhatsApp</a>
        <a class="btn btn-light" href="tel:<?= e($view['phone']) ?>"><i data-lucide="phone"></i> Call</a>
        <a class="btn btn-light" href="mailto:<?= e($view['email']) ?>?subject=<?= rawurlencode('Re: Your enquiry with NEPL') ?>"><i data-lucide="mail"></i> Email</a>
      </div>
      <form method="post" class="grid-fields">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$view['id'] ?>"><input type="hidden" name="action" value="update">
        <div class="field"><label>Status</label>
          <select name="status" class="input"><?php foreach (['new' => 'New', 'in_progress' => 'In Progress', 'closed' => 'Closed'] as $k => $l): ?><option value="<?= $k ?>" <?= $view['status'] === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select>
        </div>
        <div class="field full"><label>Internal notes</label><textarea name="notes" class="input" rows="3" placeholder="Follow-up notes (only visible to admins)"><?= e($view['notes']) ?></textarea></div>
        <div class="form-actions full">
          <button class="btn btn-primary"><i data-lucide="save"></i> Save</button>
        </div>
      </form>
      <form method="post" data-confirm="Delete this enquiry? This cannot be undone." class="del-form">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$view['id'] ?>"><input type="hidden" name="action" value="delete">
        <button class="btn btn-danger-ghost"><i data-lucide="trash-2"></i> Delete enquiry</button>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>
<?php admin_footer();
