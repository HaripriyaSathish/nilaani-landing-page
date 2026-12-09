<?php
/** Media Library: every website image lives in /media */
require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/_layout.php';
require_login();

// JSON list for the "Choose from Media" picker
if (isset($_GET['json'])) {
    header('Content-Type: application/json');
    echo json_encode(media_files(), JSON_UNESCAPED_SLASHES);
    exit;
}

/** Where is an image used? */
function media_usage(string $url): array {
    $used = [];
    $st = db()->prepare('SELECT skey FROM settings WHERE svalue = ?');
    $st->execute([$url]);
    foreach ($st->fetchAll() as $r) $used[] = $r['skey'];
    $st = db()->prepare('SELECT section, title FROM section_items WHERE image = ?');
    $st->execute([$url]);
    foreach ($st->fetchAll() as $r) $used[] = $r['section'] . ': ' . $r['title'];
    return $used;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $act = $_POST['action'] ?? '';
    $ajax = isset($_POST['ajax']);
    try {
        if ($act === 'upload') {
            $files = $_FILES['files'] ?? null;
            $n = 0;
            if ($files && is_array($files['name'])) {
                foreach ($files['name'] as $i => $_) {
                    $_FILES['one'] = ['name' => $files['name'][$i], 'type' => $files['type'][$i], 'tmp_name' => $files['tmp_name'][$i], 'error' => $files['error'][$i], 'size' => $files['size'][$i]];
                    if (handle_upload('one') !== null) $n++;
                }
            }
            if (!$n) throw new RuntimeException('Please choose at least one image');
            if ($ajax) { header('Content-Type: application/json'); echo json_encode(['ok' => true, 'files' => media_files()], JSON_UNESCAPED_SLASHES); exit; }
            flash($n . ' image' . ($n > 1 ? 's' : '') . ' uploaded successfully.');
        } elseif ($act === 'delete') {
            $name = basename($_POST['name'] ?? '');
            if (!media_store_exists($name)) throw new RuntimeException('Image not found');
            $used = media_usage(UPLOAD_URL . '/' . $name);
            if ($used && empty($_POST['force'])) throw new RuntimeException('This image is in use (' . implode(', ', $used) . '). Replace it there first.');
            media_store_delete($name);
            flash('Image deleted successfully.');
        }
    } catch (Throwable $ex) {
        if ($ajax) { http_response_code(400); header('Content-Type: application/json'); echo json_encode(['ok' => false, 'error' => $ex->getMessage()]); exit; }
        flash($ex->getMessage(), 'error');
    }
    redirect('media.php');
}

$files = media_files();
$total = array_sum(array_column($files, 'size'));
admin_header('Media Library', 'media', MEDIA_IN_DB ? 'All website images are stored in the database' : 'All website images are stored in the /media folder');
?>
<div class="card">
  <div class="card-head">
    <div><h2><i data-lucide="images"></i> Upload images <span class="count"><?= count($files) ?> files · <?= number_format($total / 1048576, 1) ?> MB</span></h2>
    <p>Drag &amp; drop several images at once. Tip: use WEBP or compressed JPG under 500 KB for fast pages.</p></div>
  </div>
  <form method="post" enctype="multipart/form-data" id="mediaUpload">
    <?= csrf_field() ?><input type="hidden" name="action" value="upload">
    <label class="dropzone big">
      <input type="file" name="files[]" accept="image/*" multiple onchange="this.form.submit()">
      <i data-lucide="upload-cloud"></i><span><b>Click to upload</b> or drag images here</span>
      <small>JPG, PNG, WEBP, GIF, SVG · up to <?= MAX_UPLOAD_MB ?> MB each</small>
    </label>
  </form>
</div>

<div class="card">
  <div class="toolbar">
    <div class="search"><i data-lucide="search"></i><input class="input" placeholder="Search file name…" oninput="document.querySelectorAll('.media-tile').forEach(t=>t.style.display=t.dataset.name.includes(this.value.toLowerCase())?'':'none')"></div>
  </div>
  <?php if (!$files): ?><div class="empty"><i data-lucide="image"></i><p>No images yet.</p></div><?php endif; ?>
  <div class="media-grid">
    <?php foreach ($files as $f): $used = media_usage($f['url']); ?>
    <div class="media-tile" data-name="<?= e(strtolower($f['name'])) ?>">
      <div class="media-thumb"><img src="<?= e($f['url']) ?>" alt="" loading="lazy"><?php if ($used): ?><span class="in-use" title="<?= e(implode("\n", $used)) ?>"><i data-lucide="link"></i> In use</span><?php endif; ?></div>
      <div class="media-meta">
        <strong title="<?= e($f['name']) ?>"><?= e($f['name']) ?></strong>
        <small><?= $f['w'] ? $f['w'] . '×' . $f['h'] . ' · ' : '' ?><?= number_format($f['size'] / 1024) ?> KB</small>
      </div>
      <div class="media-actions">
        <button type="button" class="icon-btn" title="Copy URL" onclick="navigator.clipboard.writeText('<?= e($f['url']) ?>');showPopup('Image URL copied: <?= e($f['url']) ?>')"><i data-lucide="copy"></i></button>
        <a class="icon-btn" href="<?= e($f['url']) ?>" target="_blank" title="Open"><i data-lucide="external-link"></i></a>
        <form method="post" data-confirm="Delete <?= e($f['name']) ?>?<?= $used ? ' It is used in: ' . e(implode(', ', $used)) . '.' : '' ?> This cannot be undone.">
          <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="name" value="<?= e($f['name']) ?>"><?php if ($used): ?><input type="hidden" name="force" value="1"><?php endif; ?>
          <button class="icon-btn danger" title="Delete"><i data-lucide="trash-2"></i></button>
        </form>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php admin_footer();
