<?php
require_once __DIR__ . '/config.php';

const PDO_OPTIONS = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

/** Local MySQL connection (from the DB_* settings in config.php). */
function mysql_connect_pdo(): PDO {
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    return new PDO($dsn, DB_USER, DB_PASS, PDO_OPTIONS);
}

/** PostgreSQL (Neon) connection from a postgresql://user:pass@host:port/db?sslmode=require URL. */
function pgsql_connect_pdo(string $url): PDO {
    $u = parse_url($url);
    if (!$u || empty($u['host'])) throw new RuntimeException('Invalid DATABASE_URL');
    parse_str($u['query'] ?? '', $q);
    $dsn = 'pgsql:host=' . $u['host'] . ';port=' . ($u['port'] ?? 5432) . ';dbname=' . ltrim($u['path'] ?? '/postgres', '/')
         . ';sslmode=' . ($q['sslmode'] ?? 'require') . ';connect_timeout=10';
    $user = urldecode($u['user'] ?? '');
    $pass = urldecode($u['pass'] ?? '');
    try {
        // Normal path (Render, any modern libpq): Neon reads the endpoint from SNI.
        return new PDO($dsn, $user, $pass, PDO_OPTIONS);
    } catch (PDOException $e) {
        // Old libpq without SNI (e.g. XAMPP on Windows): Neon asks for the endpoint id explicitly.
        // Only then pass it - sending it together with SNI makes Neon reject the connection.
        if (!str_contains($u['host'], '.neon.tech') || !str_contains($e->getMessage(), 'Endpoint ID is not specified')) throw $e;
        $endpoint = preg_replace('/-pooler$/', '', explode('.', $u['host'])[0]);
        return new PDO($dsn . ';options=endpoint=' . $endpoint, $user, $pass, PDO_OPTIONS);
    }
}

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) $pdo = DB_DRIVER === 'pgsql' ? pgsql_connect_pdo(DATABASE_URL) : mysql_connect_pdo();
    return $pdo;
}

/** Driver-specific SQL snippets. */
function sql_ago(int $n, string $unit): string {   // timestamp $n units before now
    return DB_DRIVER === 'pgsql' ? "NOW() - INTERVAL '$n $unit'" : "NOW() - INTERVAL $n " . strtoupper($unit);
}
function sql_days_ago(int $n): string {             // date $n days before today
    return DB_DRIVER === 'pgsql' ? "CURRENT_DATE - INTERVAL '$n day'" : "CURDATE() - INTERVAL $n DAY";
}
function sql_like(): string { return DB_DRIVER === 'pgsql' ? 'ILIKE' : 'LIKE'; }

/** All settings as key => value */
function settings(bool $fresh = false): array {
    static $cache = null;
    if ($cache === null || $fresh) {
        $cache = [];
        foreach (db()->query('SELECT skey, svalue FROM settings') as $r) $cache[$r['skey']] = $r['svalue'];
    }
    return $cache;
}

function setting(string $key, string $default = ''): string {
    $s = settings();
    return isset($s[$key]) ? (string)$s[$key] : $default;
}

function save_setting(string $key, string $value): void {
    $st = db()->prepare(DB_DRIVER === 'pgsql'
        ? 'INSERT INTO settings (skey, svalue) VALUES (?, ?) ON CONFLICT (skey) DO UPDATE SET svalue = EXCLUDED.svalue, updated_at = CURRENT_TIMESTAMP'
        : 'INSERT INTO settings (skey, svalue) VALUES (?, ?) ON DUPLICATE KEY UPDATE svalue = VALUES(svalue)');
    $st->execute([$key, $value]);
}

function section_items(string $section, bool $activeOnly = true): array {
    $sql = 'SELECT * FROM section_items WHERE section = ?' . ($activeOnly ? ' AND is_active = 1' : '') . ' ORDER BY sort_order, id';
    $st = db()->prepare($sql);
    $st->execute([$section]);
    return $st->fetchAll();
}
