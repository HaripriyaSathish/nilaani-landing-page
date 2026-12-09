<?php
/**
 * Database + app configuration.
 * On the live server, edit these values (or set environment variables).
 */
define('DB_HOST', getenv('NEPL_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('NEPL_DB_PORT') ?: '3306');
define('DB_NAME', getenv('NEPL_DB_NAME') ?: 'nilaani_db');
define('DB_USER', getenv('NEPL_DB_USER') ?: 'root');
define('DB_PASS', getenv('NEPL_DB_PASS') !== false ? getenv('NEPL_DB_PASS') : 'Root123$');

// Which database?
//   - Local machine  -> always MySQL (settings above), images in backend/media/.
//   - Render         -> always Neon PostgreSQL from the DATABASE_URL environment variable,
//                       images stored in the database. Render sets RENDER=true automatically.
define('ON_RENDER', getenv('RENDER') === 'true');
define('DATABASE_URL', ON_RENDER ? (string)(getenv('DATABASE_URL') ?: '') : '');
if (ON_RENDER && !preg_match('#^postgres(ql)?://#i', DATABASE_URL)) {
    http_response_code(500);
    error_log('NEPL: DATABASE_URL (Neon connection string) is not set in the Render environment.');
    exit('DATABASE_URL (Neon connection string) is not set on Render.');
}
define('DB_DRIVER', ON_RENDER ? 'pgsql' : 'mysql');
define('MEDIA_IN_DB', DB_DRIVER === 'pgsql');

// Origins allowed to call the API (Vite dev server). Same-origin requests always work.
define('ALLOWED_ORIGINS', ['http://localhost:5173', 'http://127.0.0.1:5173']);

// Uploads
define('UPLOAD_DIR', dirname(__DIR__) . '/media');
define('UPLOAD_URL', '/media');
define('MAX_UPLOAD_MB', 5);

date_default_timezone_set('Asia/Kolkata');
