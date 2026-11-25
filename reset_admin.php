<?php
$host = 'localhost';
$db   = 'db_machungpress';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Look for existing admin
    $stmt = $pdo->prepare("SELECT * FROM users WHERE role = 'admin' LIMIT 1");
    $stmt->execute();
    $admin = $stmt->fetch();

    if ($admin) {
        echo "ADMIN DITEMUKAN:\n";
        echo "Email: " . $admin['email'] . "\n";
        echo "Catatan: Kata sandi sudah ter-hash di database, jika Anda lupa, disarankan untuk mereset sandi tersebut (jalankan update password).\n";
    } else {
        echo "Tidak ada admin yang ditemukan!\n";
    }

    // Force create/update an admin to guarantee access
    $adminEmail = 'admin@machung.ac.id';
    $adminPass = 'admin123';
    $hashedPass = password_hash($adminPass, PASSWORD_DEFAULT);
    
    $checkStmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $checkStmt->execute([$adminEmail]);
    
    if ($checkStmt->rowCount() > 0) {
        $updateStmt = $pdo->prepare("UPDATE users SET password = ?, role = 'admin' WHERE email = ?");
        $updateStmt->execute([$hashedPass, $adminEmail]);
        echo "\n[Sukses] Password untuk $adminEmail telah direset menjadi: $adminPass\n";
    } else {
        $insertStmt = $pdo->prepare("INSERT INTO users (nama, email, password, role) VALUES ('Super Admin', ?, ?, 'admin')");
        $insertStmt->execute([$adminEmail, $hashedPass]);
        echo "\n[Sukses] Akun admin baru telah dibuat:\nEmail: $adminEmail\nPassword: $adminPass\n";
    }

} catch (PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
}
