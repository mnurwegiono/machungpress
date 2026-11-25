<?php
require_once 'config/database.php';

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Add columns to books
    try {
        $pdo->exec("ALTER TABLE `books` ADD COLUMN `author_id` INT NULL AFTER `penulis`;");
        $pdo->exec("ALTER TABLE `books` ADD COLUMN `file_pdf` VARCHAR(255) NULL AFTER `gambar`;");
        $pdo->exec("ALTER TABLE `books` ADD FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE SET NULL;");
    } catch (Exception $e) {
        echo "Note: books columns might already exist. " . $e->getMessage() . "\n";
    }
    
    // Create manuscript_reviews
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `manuscript_reviews` (
          `id` INT AUTO_INCREMENT PRIMARY KEY,
          `manuscript_id` INT NOT NULL,
          `reviewer_id` INT NULL,
          `reviewer_nama` VARCHAR(150) NULL,
          `catatan` TEXT NULL,
          `rekomendasi` VARCHAR(100) NULL,
          `rating` INT NULL CHECK (rating >= 1 AND rating <= 5),
          `status` ENUM('assigned', 'completed') DEFAULT 'assigned',
          `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          FOREIGN KEY (`manuscript_id`) REFERENCES `manuscripts`(`id`) ON DELETE CASCADE,
          FOREIGN KEY (`reviewer_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB;
    ");
    
    // Create royalties
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `royalties` (
          `id` INT AUTO_INCREMENT PRIMARY KEY,
          `user_id` INT NOT NULL,
          `book_id` INT NOT NULL,
          `qty_sold` INT NOT NULL DEFAULT 1,
          `amount` DECIMAL(10,2) NOT NULL,
          `status` ENUM('unpaid', 'paid') DEFAULT 'unpaid',
          `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
          FOREIGN KEY (`book_id`) REFERENCES `books`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB;
    ");
    
    echo "University Press tables created/updated successfully.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
