<?php
/**
 * Generates database/nilaani_db.sql from seed_data.php.   Run:  php backend/install/build.php
 * The website has no bundled copy of this content: it always loads it from the database.
 */
require __DIR__ . '/seed_data.php';

$root = dirname(__DIR__, 2);

function q($v) {
    if ($v === null) return 'NULL';
    return "'" . str_replace(["\\", "'", "\n", "\r"], ["\\\\", "\\'", "\\n", "\\r"], (string)$v) . "'";
}

$sql = <<<SQL
-- =========================================================
--  Nilaani Engineers Pvt Ltd - website database
--  Create/select the database first, then import this file into it:
--    Hostinger / cPanel: phpMyAdmin > choose your database > Import
--    Local MySQL:        mysql -u root -p nilaani_db < database/nilaani_db.sql
-- =========================================================
SET NAMES utf8mb4;

DROP TABLE IF EXISTS enquiries;
DROP TABLE IF EXISTS section_items;
DROP TABLE IF EXISTS settings;
DROP TABLE IF EXISTS admins;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  last_login DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE settings (
  skey VARCHAR(100) PRIMARY KEY,
  svalue MEDIUMTEXT,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE section_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  section VARCHAR(40) NOT NULL,
  title VARCHAR(255) NOT NULL DEFAULT '',
  subtitle VARCHAR(255) NOT NULL DEFAULT '',
  description TEXT,
  icon VARCHAR(60) NOT NULL DEFAULT '',
  image VARCHAR(255) NOT NULL DEFAULT '',
  image_alt VARCHAR(255) NOT NULL DEFAULT '',
  link VARCHAR(255) NOT NULL DEFAULT '',
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_section (section, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE enquiries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL,
  phone VARCHAR(40) NOT NULL,
  service VARCHAR(160) NOT NULL DEFAULT '',
  message TEXT NOT NULL,
  source VARCHAR(30) NOT NULL DEFAULT 'contact',
  meta TEXT,
  ip VARCHAR(64) NOT NULL DEFAULT '',
  user_agent VARCHAR(255) NOT NULL DEFAULT '',
  status ENUM('new','in_progress','closed') NOT NULL DEFAULT 'new',
  notes TEXT,
  email_sent TINYINT(1) NOT NULL DEFAULT 0,
  whatsapp_sent TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_status (status),
  INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin:  admin / admin123  (change it from Admin > Change Password)

SQL;

$sql .= "INSERT INTO admins (username, password_hash) VALUES ('admin', " . q(password_hash('admin123', PASSWORD_DEFAULT)) . ");\n\n";

$rows = [];
foreach ($settings as $k => $v) $rows[] = '(' . q($k) . ', ' . q($v) . ')';
$sql .= "INSERT INTO settings (skey, svalue) VALUES\n" . implode(",\n", $rows) . ";\n\n";

$cols = ['section', 'title', 'subtitle', 'description', 'icon', 'image', 'image_alt', 'link', 'sort_order'];
$rows = [];
foreach ($items as $section => $list) {
    foreach ($list as $i => $r) {
        $row = ['section' => $section, 'sort_order' => $i + 1];
        foreach ($cols as $c) if (!isset($row[$c])) $row[$c] = $r[$c] ?? '';
        $rows[] = '(' . implode(', ', array_map(fn($c) => $c === 'sort_order' ? (int)$row[$c] : q($row[$c]), $cols)) . ')';    }
}
$sql .= "INSERT INTO section_items (" . implode(', ', $cols) . ") VALUES\n" . implode(",\n", $rows) . ";\n";

file_put_contents("$root/database/nilaani_db.sql", $sql);

// Custom design icons -> frontend + admin
$icons = require dirname(__DIR__) . '/includes/custom_icons.php';
@mkdir("$root/frontend/src/data", 0777, true);
file_put_contents("$root/frontend/src/data/customIcons.json", json_encode($icons, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
@mkdir("$root/backend/admin/assets", 0777, true);
file_put_contents("$root/backend/admin/assets/custom-icons.js", 'window.NEPL_ICONS = ' . json_encode($icons, JSON_UNESCAPED_SLASHES) . ";\n");

echo "Wrote database/nilaani_db.sql, frontend/src/data/customIcons.json and admin/assets/custom-icons.js\n";
