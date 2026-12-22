<?php
// Pengaturan dasar HiraKitchen. Sesuaikan BASE_URL jika nama folder berbeda.
define('BASE_URL', '/hirakitchen');
define('DB_HOST', 'localhost');
define('DB_NAME', 'hirakitchen');
define('DB_USER', 'root');
define('DB_PASS', '');
define('SITE_NAME', 'HiraKitchen');

date_default_timezone_set('Asia/Jakarta');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
