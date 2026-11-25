<?php
$host = 'localhost';
$db   = 'db_machungpress';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create table events
    $query = "
    CREATE TABLE IF NOT EXISTS `events` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `judul` VARCHAR(255) NOT NULL,
      `deskripsi` TEXT,
      `tipe_event` VARCHAR(50) DEFAULT 'Bedah Buku',
      `tanggal_mulai` DATE NOT NULL,
      `waktu_mulai` TIME NOT NULL,
      `status` ENUM('Upcoming', 'Live', 'Ended') DEFAULT 'Upcoming',
      `video_url` VARCHAR(255) DEFAULT NULL,
      `related_book_id` INT DEFAULT NULL,
      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY (`related_book_id`) REFERENCES `books`(`id`) ON DELETE SET NULL
    ) ENGINE=InnoDB;
    ";
    
    $pdo->exec($query);
    echo "Tabel events berhasil dibuat atau sudah ada.\n";
    
    // Clear old data to prevent duplication on multiple runs
    $pdo->exec("DELETE FROM events");
    
    // Get PO Book ID (Revolusi Industri 5.0)
    $stmt = $pdo->prepare("SELECT id FROM books WHERE is_preorder = 1 LIMIT 1");
    $stmt->execute();
    $poBook = $stmt->fetch();
    $poBookId = $poBook ? $poBook['id'] : null;
    
    // Insert dummy events
    $insertStmt = $pdo->prepare("INSERT INTO events (judul, deskripsi, tipe_event, tanggal_mulai, waktu_mulai, status, video_url, related_book_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    // 1. Live Event (Bedah Buku)
    $insertStmt->execute([
        'Live Exclusive: Bedah Buku & Peluncuran Kampanye POD',
        'Saksikan langsung diskusi mendalam bersama Dr. Andreas Budi mengenai masa depan Society 5.0. Dapatkan kesempatan emas mengikuti Pre-Order dengan prioritas cetak pertama selama siaran berlangsung!',
        'Bedah Buku',
        date('Y-m-d'),
        date('H:i:00', strtotime('-1 hour')), // Started 1 hr ago
        'Live',
        'https://www.youtube.com/embed/jfKfPfyJRdk?autoplay=1&mute=1', // Lofi girl stream as dummy live video
        $poBookId
    ]);
    
    // 2. Upcoming Event
    $insertStmt->execute([
        'Seminar Nasional Penulisan Monograf Ilmiah',
        'Pelajari rahasia tembus publikasi nasional dan penulisan monograf ilmiah yang berstandar dikti bersama tim reviewer ahli.',
        'Seminar',
        date('Y-m-d', strtotime('+7 days')),
        '10:00:00',
        'Upcoming',
        '',
        null
    ]);
    
    echo "Dummy Events berhasil dimasukkan.\n";

} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
