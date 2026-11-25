<?php
if (!session_id()) {
    session_start();
}

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/core/App.php';
require_once __DIR__ . '/app/core/Controller.php';
require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/core/Flasher.php';
require_once __DIR__ . '/app/core/Csrf.php';

// Generate token CSRF jika belum ada
Csrf::generateToken();

// Affiliate Tracking Logic
if (isset($_GET['ref'])) {
    // Simpan di session, bisa bertahan selama session aktif
    $_SESSION['aff_code'] = htmlspecialchars(trim($_GET['ref']));
    
    // Bisa juga simpan di Cookie agar bertahan 30 hari (opsional)
    // setcookie('aff_code', $_GET['ref'], time() + (86400 * 30), "/");
}

$app = new App();
