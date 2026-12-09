<?php
/**
 * Copy all data + images from local MySQL into Neon (PostgreSQL).
 *
 *   php backend/install/migrate_to_neon.php "postgresql://user:pass@host/db?sslmode=require"
 *   (or set the DATABASE_URL environment variable and run without an argument)
 *
 * Add --replace to overwrite Neon when it already has data.
 *
 * MySQL is only READ: the connection is switched to READ ONLY mode, so nothing in MySQL
 * can be changed or deleted by this script.
 */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('CLI only'); }

$args = array_slice($argv, 1);
$replace = in_array('--replace', $args, true);
$url = '';
foreach ($args as $a) if (preg_match('#^postgres(ql)?://#i', $a)) $url = $a;
if ($url === '') $url = (string)getenv('DATABASE_URL');
if (!preg_match('#^postgres(ql)?://#i', $url)) {
    fwrite(STDERR, "Usage: php backend/install/migrate_to_neon.php \"postgresql://...\" [--replace]\n");
    exit(1);
}
putenv('RENDER'); putenv('DATABASE_URL');   // config.php must keep the local MySQL settings for the source
require_once __DIR__ . '/../includes/db.php';

if (!extension_loaded('pdo_pgsql')) {
    fwrite(STDERR, "The pdo_pgsql extension is not enabled. Run with:  php -d extension=pdo_pgsql backend/install/migrate_to_neon.php ...\n");
    exit(1);
}

function say(string $m): void { echo $m, PHP_EOL; }

// ---- Source: MySQL, read-only ----
$my = mysql_connect_pdo();
$my->exec('SET SESSION TRANSACTION READ ONLY');
$my->exec('START TRANSACTION READ ONLY');    // one consistent snapshot of every table
say('MySQL  : connected (read-only) to ' . DB_NAME);

// ---- Target: Neon ----
$pg = pgsql_connect_pdo($url);
say('Neon   : connected (' . preg_replace('/\s.*$/', '', $pg->query('SELECT version()')->fetchColumn()) . ' ' . $pg->query('SHOW server_version')->fetchColumn() . ')');

$pg->exec(file_get_contents(dirname(__DIR__, 2) . '/database/neon_schema.sql'));
say('Schema : tables ready');

// Store times in Indian time, like the local MySQL server (database-wide, works through the pooler)
try {
    $dbName = $pg->query('SELECT current_database()')->fetchColumn();
    $pg->exec('ALTER DATABASE "' . str_replace('"', '""', $dbName) . "\" SET timezone TO 'Asia/Kolkata'");
    $pg->exec("SET TIME ZONE 'Asia/Kolkata'");
} catch (Throwable $e) {
    say('Note   : could not set the database time zone (' . $e->getMessage() . ')');
}

$tables = ['admins', 'settings', 'section_items', 'enquiries', 'media_files'];
$existing = 0;
foreach ($tables as $t) $existing += (int)$pg->query("SELECT COUNT(*) FROM $t")->fetchColumn();
if ($existing && !$replace) {
    fwrite(STDERR, "Neon already has $existing rows. Re-run with --replace to overwrite Neon with the MySQL data.\n");
    exit(1);
}

$pg->beginTransaction();
try {
    $pg->exec('TRUNCATE ' . implode(', ', $tables) . ' RESTART IDENTITY');

    // ---- Tables ----
    foreach (['admins', 'settings', 'section_items', 'enquiries'] as $t) {
        $pgCols = $pg->query("SELECT column_name FROM information_schema.columns WHERE table_schema = 'public' AND table_name = '$t'")
                     ->fetchAll(PDO::FETCH_COLUMN);
        $rows = $my->query("SELECT * FROM `$t`")->fetchAll();
        $n = 0; $ins = null; $cols = [];
        foreach ($rows as $r) {
            if ($ins === null) {
                $cols = array_values(array_intersect(array_keys($r), $pgCols));
                $ins = $pg->prepare("INSERT INTO $t (" . implode(', ', $cols) . ') VALUES (' . implode(', ', array_fill(0, count($cols), '?')) . ')');
            }
            $vals = [];
            foreach ($cols as $c) {
                $v = $r[$c];
                if (is_string($v) && str_starts_with($v, '0000-00-00')) $v = null;   // MySQL zero dates
                $vals[] = $v;
            }
            $ins->execute($vals);
            $n++;
        }
        if (in_array('id', $pgCols, true)) {
            $pg->exec("SELECT setval(pg_get_serial_sequence('$t', 'id'), COALESCE(MAX(id), 1), MAX(id) IS NOT NULL) FROM $t");
        }
        say(str_pad($t, 14) . ": $n rows");
    }

    // ---- Images: everything in backend/media ----
    $ins = $pg->prepare('INSERT INTO media_files (name, mime, size, width, height, data, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $n = 0; $bytes = 0;
    foreach (glob(UPLOAD_DIR . '/*') ?: [] as $p) {
        $name = basename($p);
        if (!is_file($p) || !preg_match('/\.(jpe?g|png|webp|gif|svg|ico)$/i', $name)) continue;
        $data = file_get_contents($p);
        $sz = @getimagesizefromstring($data) ?: [0, 0];
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $mime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp',
                 'gif' => 'image/gif', 'svg' => 'image/svg+xml', 'ico' => 'image/x-icon'][$ext];
        $ins->bindValue(1, $name); $ins->bindValue(2, $mime);
        $ins->bindValue(3, strlen($data), PDO::PARAM_INT);
        $ins->bindValue(4, (int)$sz[0], PDO::PARAM_INT); $ins->bindValue(5, (int)$sz[1], PDO::PARAM_INT);
        $ins->bindValue(6, $data, PDO::PARAM_LOB);
        $ins->bindValue(7, date('Y-m-d H:i:s', filemtime($p)));
        $ins->execute();
        $n++; $bytes += strlen($data);
    }
    say(str_pad('media_files', 14) . ": $n images (" . number_format($bytes / 1048576, 2) . ' MB)');

    $pg->commit();
} catch (Throwable $e) {
    $pg->rollBack();
    fwrite(STDERR, 'Failed, Neon was left unchanged: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}
$my->exec('COMMIT');   // ends the read-only snapshot (no changes were made)

say('Done   : all data and images copied to Neon. MySQL was not modified.');
