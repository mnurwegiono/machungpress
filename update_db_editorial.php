<?php
$host = 'localhost';
$db   = 'db_machungpress';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Add reviewer_id and file_revisi if they don't exist
    $pdo->exec("ALTER TABLE manuscripts ADD COLUMN IF NOT EXISTS reviewer_id INT DEFAULT NULL AFTER user_id");
    $pdo->exec("ALTER TABLE manuscripts ADD COLUMN IF NOT EXISTS file_revisi VARCHAR(255) DEFAULT NULL AFTER file_naskah");
    $pdo->exec("ALTER TABLE manuscripts ADD COLUMN IF NOT EXISTS catatan_admin TEXT DEFAULT NULL AFTER editor_notes");

    echo "Kolom reviewer_id, file_revisi, dan catatan_admin berhasil ditambahkan (jika belum ada) ke tabel manuscripts.";

} catch (PDOException $e) {
    echo "Gagal memperbarui database: " . $e->getMessage();
}
