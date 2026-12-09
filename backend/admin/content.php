<?php
require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/_layout.php';
require_login();

$pages = require __DIR__ . '/_sections.php';
$key = $_GET['page'] ?? 'hero';
if (!isset($pages[$key])) redirect('dashboard.php');
$page = $pages[$key];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        db()->beginTransaction();
        foreach ($page['fields'] as $name => $f) {
            if ($f['type'] === 'image') {
                $url = handle_upload($name);
                if ($url !== null) save_setting($name, $url);
                elseif (isset($_POST[$name . '_url'])) save_setting($name, trim($_POST[$name . '_url']));
            } elseif ($f['type'] === 'toggle') {
                save_setting($name, isset($_POST[$name]) ? '1' : '0');
            } else {
                $v = str_replace("\r\n", "\n", (string)($_POST[$name] ?? ''));
                if ($f['type'] === 'lines') $v = implode("\n", array_filter(array_map('trim', explode("\n", $v)), 'strlen'));
                save_setting($name, trim($v));
            }
        }
        db()->commit();
        flash($page['title'] . ' changes saved successfully.');
    } catch (Throwable $ex) {
        if (db()->inTransaction()) db()->rollBack();
        flash($ex->getMessage(), 'error');
    }
    redirect('content.php?page=' . urlencode($key));
}

$icons = require __DIR__ . '/_icons.php';
admin_header($page['title'], 'content:' . $key, $page['desc']);
$s = settings();
?>
<form method="post" enctype="multipart/form-data" class="card form-card" data-dirty-guard>
  <?= csrf_field() ?>
  <div class="card-head">
    <div><h2><i data-lucide="<?= e($page['icon']) ?>"></i> Section Content</h2><p>Edit texts and images, then press Save.</p></div>
    <button class="btn btn-primary"><i data-lucide="save"></i> Save Changes</button>
  </div>
  <div class="grid-fields">
  <?php foreach ($page['fields'] as $name => $f): $v = $s[$name] ?? ''; ?>
    <?php if ($f['type'] === 'toggle'): ?>
      <label class="field full toggle-row">
        <span class="switch"><input type="checkbox" name="<?= e($name) ?>" <?= $v === '1' ? 'checked' : '' ?>><i></i></span>
        <span><strong><?= e($f['label']) ?></strong><small>Turn off to hide the whole section from the website.</small></span>
      </label>
    <?php elseif ($f['type'] === 'image'): ?>
      <div class="field full">
        <label><?= e($f['label']) ?></label>
        <div class="img-field">
          <div class="img-preview"><?php if ($v): ?><img src="<?= e(admin_img($v)) ?>" alt=""><?php else: ?><i data-lucide="image"></i><?php endif; ?></div>
          <div class="img-controls">
            <label class="dropzone">
              <input type="file" name="<?= e($name) ?>" accept="image/*" data-preview>
              <i data-lucide="upload-cloud"></i><span><b>Click to upload</b> or drag an image here</span>
              <small><?= e($f['help'] ?: 'JPG, PNG or WEBP up to ' . MAX_UPLOAD_MB . ' MB') ?></small>
            </label>
            <div class="url-row"><input type="text" name="<?= e($name) ?>_url" value="<?= e($v) ?>" class="input sm" placeholder="/media/…" data-media-url><button type="button" class="btn btn-light sm" onclick="openMediaPicker(this)"><i data-lucide="images"></i> Choose from Media</button></div>
          </div>
        </div>
      </div>
    <?php else: $long = in_array($f['type'], ['textarea', 'lines'], true); ?>
      <div class="field <?= $long ? 'full' : '' ?>">
        <label for="f_<?= e($name) ?>"><?= e($f['label']) ?></label>
        <?php if ($long): ?>
          <textarea id="f_<?= e($name) ?>" name="<?= e($name) ?>" class="input" rows="<?= $f['type'] === 'lines' ? 5 : 3 ?>" <?= str_starts_with($name, 'seo_') ? 'data-count' : '' ?>><?= e($v) ?></textarea>
        <?php else: ?>
          <input id="f_<?= e($name) ?>" type="text" name="<?= e($name) ?>" value="<?= e($v) ?>" class="input" <?= str_starts_with($name, 'seo_') ? 'data-count' : '' ?>>
        <?php endif; ?>
        <?php if ($f['help']): ?><small class="help"><?= e($f['help']) ?></small><?php endif; ?>
      </div>
    <?php endif; ?>
  <?php endforeach; ?>
  </div>
  <div class="form-actions"><button class="btn btn-primary"><i data-lucide="save"></i> Save Changes</button></div>
</form>

<?php foreach (($page['items'] ?? []) as $section => $cfg):
    $rows = section_items($section, false); $fields = $cfg['fields']; ?>
<div class="card items-card" data-section="<?= e($section) ?>">
  <div class="card-head">
    <div><h2><i data-lucide="list"></i> <?= e($cfg['label']) ?> <span class="count"><?= count($rows) ?></span></h2><p>Drag <i data-lucide="grip-vertical" class="inline"></i> to reorder. Hidden items are not shown on the website.</p></div>
    <button class="btn btn-primary" onclick='openItem(<?= json_encode(['section' => $section, 'fields' => $fields, 'label' => $cfg['label']], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i data-lucide="plus"></i> Add New</button>
  </div>
  <?php if (!$rows): ?>
    <div class="empty"><i data-lucide="inbox"></i><p>No items yet. Click <b>Add New</b> to create one.</p></div>
  <?php else: ?>
  <ul class="item-list" data-sortable data-section="<?= e($section) ?>">
    <?php foreach ($rows as $r): ?>
    <li class="item-row<?= $r['is_active'] ? '' : ' is-hidden' ?>" draggable="true" data-id="<?= (int)$r['id'] ?>">
      <span class="handle"><i data-lucide="grip-vertical"></i></span>
      <?php if (isset($fields['image'])): ?>
        <span class="thumb"><?php if ($r['image']): ?><img src="<?= e(admin_img($r['image'])) ?>" alt=""><?php else: ?><i data-lucide="image"></i><?php endif; ?></span>
      <?php elseif (isset($fields['icon'])): ?>
        <span class="icon-chip" data-icon="<?= e($r['icon']) ?>"></span>
      <?php elseif ($r['subtitle'] !== ''): ?>
        <span class="num-chip"><?= e($r['subtitle']) ?></span>
      <?php endif; ?>
      <div class="item-text">
        <strong><?= e($r['title'] ?: '(untitled)') ?></strong>
        <small><?= e(mb_strimwidth($r['description'] ?: ($r['subtitle'] ?: $r['link']), 0, 110, '…')) ?></small>
      </div>
      <div class="item-actions">
        <form method="post" action="items.php">
          <?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="back" value="<?= e($key) ?>">
          <button class="pill <?= $r['is_active'] ? 'on' : 'off' ?>" title="Show / hide"><i data-lucide="<?= $r['is_active'] ? 'eye' : 'eye-off' ?>"></i><?= $r['is_active'] ? 'Visible' : 'Hidden' ?></button>
        </form>
        <button class="icon-btn" title="Edit" onclick='openItem(<?= json_encode(['section' => $section, 'fields' => $fields, 'label' => $cfg['label'], 'item' => array_merge($r, ['preview' => admin_img($r['image'])])], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) ?>)'><i data-lucide="pencil"></i></button>
        <form method="post" action="items.php" data-confirm="Delete “<?= e($r['title']) ?>”? This cannot be undone.">
          <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="back" value="<?= e($key) ?>">
          <button class="icon-btn danger" title="Delete"><i data-lucide="trash-2"></i></button>
        </form>
      </div>
    </li>
    <?php endforeach; ?>
  </ul>
  <?php endif; ?>
</div>
<?php endforeach; ?>

<!-- Item editor modal -->
<div class="modal-backdrop" id="itemModal" aria-hidden="true">
  <form class="modal" method="post" action="items.php" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="section" id="im_section">
    <input type="hidden" name="id" id="im_id">
    <input type="hidden" name="back" value="<?= e($key) ?>">
    <div class="modal-head"><h3 id="im_title">Add item</h3><button type="button" class="icon-btn" onclick="closeItem()"><i data-lucide="x"></i></button></div>
    <div class="modal-body">
      <div class="field" data-f="subtitle"><label id="lbl_subtitle">Subtitle</label><input class="input" name="subtitle" id="im_subtitle"></div>
      <div class="field" data-f="title"><label id="lbl_title">Title</label><input class="input" name="title" id="im_title_in"></div>
      <div class="field" data-f="description"><label id="lbl_description">Description</label><textarea class="input" rows="4" name="description" id="im_description"></textarea></div>
      <div class="field" data-f="link"><label id="lbl_link">Link</label><input class="input" name="link" id="im_link"></div>
      <div class="field" data-f="icon">
        <label>Icon</label>
        <input type="hidden" name="icon" id="im_icon">
        <input class="input sm" placeholder="Search icons…" oninput="filterIcons(this.value)">
        <div class="icon-grid" id="iconGrid">
          <?php foreach ($icons as $ic): ?><button type="button" class="ic" data-name="<?= e($ic) ?>" title="<?= e($ic) ?>" onclick="pickIcon('<?= e($ic) ?>')"></button><?php endforeach; ?>
        </div>
      </div>
      <div class="field" data-f="image">
        <label id="lbl_image">Image</label>
        <div class="img-field">
          <div class="img-preview" id="im_preview"><i data-lucide="image"></i></div>
          <div class="img-controls">
            <label class="dropzone"><input type="file" name="image" accept="image/*" data-preview="#im_preview"><i data-lucide="upload-cloud"></i><span><b>Click to upload</b> or drag here</span><small>JPG, PNG or WEBP up to <?= MAX_UPLOAD_MB ?> MB</small></label>
            <div class="url-row"><input class="input sm" name="image_url" id="im_image" placeholder="/media/…" data-media-url><button type="button" class="btn btn-light sm" onclick="openMediaPicker(this)"><i data-lucide="images"></i> Choose from Media</button></div>
          </div>
        </div>
        <label style="margin-top:10px">Image alt text (SEO)</label><input class="input" name="image_alt" id="im_image_alt">
      </div>
      <label class="toggle-row"><span class="switch"><input type="checkbox" name="is_active" id="im_active" checked><i></i></span><span><strong>Visible on website</strong></span></label>
    </div>
    <div class="modal-foot"><button type="button" class="btn btn-light" onclick="closeItem()">Cancel</button><button class="btn btn-primary"><i data-lucide="save"></i> Save</button></div>
  </form>
</div>
<?php admin_footer();
