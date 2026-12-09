<?php
/**
 * Image storage.
 *  - Local (MySQL): files live in backend/media/ on disk.
 *  - Render (Neon / PostgreSQL): files live in the `media_files` table, because Render's disk
 *    is wiped on every deploy. They are served at the same /media/<name> URLs by api/media.php.
 */
require_once __DIR__ . '/db.php';

const MEDIA_EXT_RE = '/\.(jpe?g|png|webp|gif|svg|ico)$/i';

function media_valid_name(string $name): bool {
    return $name !== '' && $name === basename($name) && preg_match(MEDIA_EXT_RE, $name) === 1;
}

function media_mime_for(string $name): string {
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    return ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif',
            'svg' => 'image/svg+xml', 'ico' => 'image/x-icon'][$ext] ?? 'application/octet-stream';
}

/** Save image bytes under $name (insert or replace). */
function media_store_put(string $name, string $bytes, ?string $mime = null): void {
    if (!media_valid_name($name)) throw new RuntimeException('Invalid file name');
    $mime = $mime ?: media_mime_for($name);
    if (MEDIA_IN_DB) {
        $sz = @getimagesizefromstring($bytes) ?: [0, 0];
        $st = db()->prepare('INSERT INTO media_files (name, mime, size, width, height, data) VALUES (?, ?, ?, ?, ?, ?)
            ON CONFLICT (name) DO UPDATE SET mime = EXCLUDED.mime, size = EXCLUDED.size, width = EXCLUDED.width,
            height = EXCLUDED.height, data = EXCLUDED.data, created_at = CURRENT_TIMESTAMP');
        $st->bindValue(1, $name); $st->bindValue(2, $mime); $st->bindValue(3, strlen($bytes), PDO::PARAM_INT);
        $st->bindValue(4, (int)$sz[0], PDO::PARAM_INT); $st->bindValue(5, (int)$sz[1], PDO::PARAM_INT);
        $st->bindValue(6, $bytes, PDO::PARAM_LOB);
        $st->execute();
        return;
    }
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
    if (file_put_contents(UPLOAD_DIR . '/' . $name, $bytes) === false) throw new RuntimeException('Could not store the file');
}

function media_store_exists(string $name): bool {
    if (!media_valid_name($name)) return false;
    if (MEDIA_IN_DB) {
        $st = db()->prepare('SELECT 1 FROM media_files WHERE name = ?'); $st->execute([$name]);
        return (bool)$st->fetchColumn();
    }
    return is_file(UPLOAD_DIR . '/' . $name);
}

function media_store_delete(string $name): void {
    if (!media_valid_name($name)) return;
    if (MEDIA_IN_DB) { db()->prepare('DELETE FROM media_files WHERE name = ?')->execute([$name]); return; }
    if (is_file(UPLOAD_DIR . '/' . $name)) unlink(UPLOAD_DIR . '/' . $name);
}

/** One image: ['mime','data','time'] or null. */
function media_store_get(string $name): ?array {
    if (!media_valid_name($name)) return null;
    if (MEDIA_IN_DB) {
        $st = db()->prepare('SELECT mime, data, created_at FROM media_files WHERE name = ?'); $st->execute([$name]);
        $r = $st->fetch();
        if (!$r) return null;
        $data = is_resource($r['data']) ? stream_get_contents($r['data']) : (string)$r['data'];
        return ['mime' => $r['mime'], 'data' => $data, 'time' => strtotime((string)$r['created_at']) ?: time()];
    }
    $p = UPLOAD_DIR . '/' . $name;
    return is_file($p) ? ['mime' => media_mime_for($name), 'data' => file_get_contents($p), 'time' => filemtime($p)] : null;
}

/** All images, newest first: name, url, size, time, w, h. */
function media_store_list(): array {
    $out = [];
    if (MEDIA_IN_DB) {
        foreach (db()->query('SELECT name, size, width, height, created_at FROM media_files') as $r) {
            $out[] = ['name' => $r['name'], 'url' => UPLOAD_URL . '/' . $r['name'], 'size' => (int)$r['size'],
                      'time' => strtotime((string)$r['created_at']) ?: 0, 'w' => (int)$r['width'], 'h' => (int)$r['height']];
        }
    } else {
        foreach (glob(UPLOAD_DIR . '/*') ?: [] as $p) {
            if (!preg_match(MEDIA_EXT_RE, $p)) continue;
            $sz = @getimagesize($p);
            $out[] = ['name' => basename($p), 'url' => UPLOAD_URL . '/' . basename($p), 'size' => filesize($p),
                      'time' => filemtime($p), 'w' => $sz[0] ?? 0, 'h' => $sz[1] ?? 0];
        }
    }
    usort($out, fn($a, $b) => [$b['time'], $a['name']] <=> [$a['time'], $b['name']]);
    return $out;
}
