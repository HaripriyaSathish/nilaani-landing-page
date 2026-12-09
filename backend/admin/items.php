<?php
/** Create / update / delete / toggle / reorder section items. */
require_once __DIR__ . '/_bootstrap.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('dashboard.php');
verify_csrf();

$pages = require __DIR__ . '/_sections.php';
$back = $_POST['back'] ?? '';
$backUrl = isset($pages[$back]) ? 'content.php?page=' . urlencode($back) : 'dashboard.php';
$allowed = [];
foreach ($pages as $p) foreach (array_keys($p['items'] ?? []) as $s) $allowed[] = $s;

$action = $_POST['action'] ?? '';
$pdo = db();

try {
    switch ($action) {
        case 'save':
            $section = $_POST['section'] ?? '';
            if (!in_array($section, $allowed, true)) throw new RuntimeException('Unknown section');
            $id = (int)($_POST['id'] ?? 0);
            $img = handle_upload('image');
            if ($img === null) $img = trim($_POST['image_url'] ?? '');
            $data = [
                'title' => mb_substr(trim($_POST['title'] ?? ''), 0, 255),
                'subtitle' => mb_substr(trim($_POST['subtitle'] ?? ''), 0, 255),
                'description' => trim(str_replace("\r\n", "\n", $_POST['description'] ?? '')),
                'icon' => preg_replace('/[^A-Za-z0-9]/', '', $_POST['icon'] ?? ''),
                'image' => mb_substr($img, 0, 255),
                'image_alt' => mb_substr(trim($_POST['image_alt'] ?? ''), 0, 255),
                'link' => mb_substr(trim($_POST['link'] ?? ''), 0, 255),
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
            ];
            if ($data['title'] === '' && $data['image'] === '') throw new RuntimeException('Please enter a title');
            if ($id) {
                $set = implode(', ', array_map(fn($k) => "$k = ?", array_keys($data)));
                $pdo->prepare("UPDATE section_items SET $set WHERE id = ? AND section = ?")->execute([...array_values($data), $id, $section]);
                flash('Item updated successfully.');
            } else {
                $st = $pdo->prepare('SELECT COALESCE(MAX(sort_order),0)+1 FROM section_items WHERE section = ?');
                $st->execute([$section]);
                $data['sort_order'] = (int)$st->fetchColumn();
                $data['section'] = $section;
                $cols = implode(', ', array_keys($data));
                $qs = implode(', ', array_fill(0, count($data), '?'));
                $pdo->prepare("INSERT INTO section_items ($cols) VALUES ($qs)")->execute(array_values($data));
                flash('New item added successfully.');
            }
            break;

        case 'delete':
            $pdo->prepare('DELETE FROM section_items WHERE id = ?')->execute([(int)$_POST['id']]);
            flash('Item deleted successfully.');
            break;

        case 'toggle':
            $pdo->prepare('UPDATE section_items SET is_active = 1 - is_active WHERE id = ?')->execute([(int)$_POST['id']]);
            flash('Visibility changed successfully.');
            break;

        case 'reorder':
            $ids = array_map('intval', (array)($_POST['ids'] ?? []));
            $st = $pdo->prepare('UPDATE section_items SET sort_order = ? WHERE id = ?');
            foreach ($ids as $i => $id) $st->execute([$i + 1, $id]);
            header('Content-Type: application/json');
            echo json_encode(['ok' => true]);
            exit;

        default:
            throw new RuntimeException('Unknown action');
    }
} catch (Throwable $ex) {
    if ($action === 'reorder') { http_response_code(400); echo json_encode(['ok' => false]); exit; }
    flash($ex->getMessage(), 'error');
}
redirect($backUrl);
