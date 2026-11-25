-- Database Schema for Ma Chung Press
CREATE DATABASE IF NOT EXISTS `db_machungpress` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_machungpress`;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `telepon` VARCHAR(20) DEFAULT NULL,
  `alamat` TEXT DEFAULT NULL,
  `foto` VARCHAR(255) DEFAULT 'default.png',
  `role` VARCHAR(20) DEFAULT 'user',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Books Table
CREATE TABLE IF NOT EXISTS `books` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) NOT NULL,
  `penulis` VARCHAR(150) NOT NULL,
  `author_id` INT DEFAULT NULL,
  `penerbit` VARCHAR(100) DEFAULT 'Ma Chung Press',
  `isbn` VARCHAR(20) DEFAULT NULL,
  `harga` DECIMAL(10,2) NOT NULL,
  `deskripsi` TEXT DEFAULT NULL,
  `gambar` VARCHAR(255) NOT NULL,
  `file_pdf` VARCHAR(255) DEFAULT NULL,
  `kategori` VARCHAR(50) DEFAULT NULL,
  `halaman` INT DEFAULT NULL,
  `tanggal_terbit` DATE DEFAULT NULL,
  `stok` INT DEFAULT 10,
  `is_open_access` TINYINT(1) DEFAULT 0,
  `is_best_seller` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 3. News Table
CREATE TABLE IF NOT EXISTS `news` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) NOT NULL,
  `konten` TEXT NOT NULL,
  `gambar` VARCHAR(255) DEFAULT NULL,
  `kategori` VARCHAR(50) DEFAULT NULL,
  `penulis` VARCHAR(100) DEFAULT NULL,
  `tanggal` DATE DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 4. Manuscripts Table
CREATE TABLE IF NOT EXISTS `manuscripts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NULL,
  `judul` VARCHAR(255) NOT NULL,
  `nama_penulis` VARCHAR(150) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `telepon` VARCHAR(20) NOT NULL,
  `kategori` VARCHAR(50) NOT NULL,
  `abstrak` TEXT NOT NULL,
  `file_naskah` VARCHAR(255) NOT NULL,
  `status` ENUM('Pending', 'Dalam Review', 'Diterima', 'Ditolak') DEFAULT 'Pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 5. Orders Table
CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NULL,
  `invoice` VARCHAR(50) UNIQUE NOT NULL,
  `total` DECIMAL(10,2) NOT NULL,
  `nama_penerima` VARCHAR(100) NOT NULL,
  `alamat_penerima` TEXT NOT NULL,
  `telepon_penerima` VARCHAR(20) NOT NULL,
  `kota` VARCHAR(100) NOT NULL,
  `kode_pos` VARCHAR(10) NOT NULL,
  `metode_pembayaran` VARCHAR(50) NOT NULL,
  `status_pembayaran` ENUM('Belum Bayar', 'Sudah Bayar', 'Gagal') DEFAULT 'Belum Bayar',
  `status_pesanan` ENUM('Diproses', 'Dikirim', 'Selesai', 'Dibatalkan') DEFAULT 'Diproses',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 6. Order Items Table
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `book_id` INT NOT NULL,
  `qty` INT NOT NULL,
  `harga` DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`book_id`) REFERENCES `books`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 7. Wishlist Table
CREATE TABLE IF NOT EXISTS `wishlist` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `book_id` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`book_id`) REFERENCES `books`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 8. Reviews Table
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `book_id` INT NOT NULL,
  `rating` INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
  `comment` TEXT NOT NULL,
  `status` ENUM('approved', 'pending') DEFAULT 'approved',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`book_id`) REFERENCES `books`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;
-- 9. Manuscript Reviews Table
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

-- 10. Royalties Table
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

-- 11. Promos Table
CREATE TABLE IF NOT EXISTS `promos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(50) NOT NULL UNIQUE,
  `discount_amount` DECIMAL(10,2) NOT NULL,
  `min_purchase` DECIMAL(10,2) DEFAULT 0,
  `valid_until` DATE NOT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 12. Password Resets Table
CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(150) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- CLEAR TABLES
DELETE FROM password_resets;
DELETE FROM promos;
DELETE FROM royalties;
DELETE FROM manuscript_reviews;
DELETE FROM reviews;
DELETE FROM wishlist;
DELETE FROM order_items;
DELETE FROM orders;
DELETE FROM manuscripts;
DELETE FROM news;
DELETE FROM books;
DELETE FROM users;

-- SEED DATA
-- Promos
INSERT INTO `promos` (`code`, `discount_amount`, `min_purchase`, `valid_until`, `is_active`) VALUES
('MACHUNG10', 10000.00, 50000.00, '2026-12-31', 1),
('MERDEKA50', 50000.00, 150000.00, '2026-08-31', 1);

-- Users
INSERT INTO `users` (`nama`, `email`, `password`, `telepon`, `alamat`, `foto`, `role`) VALUES
('Budi Santoso', 'budi@machung.ac.id', '$2y$10$W2ZLzegXop1meFo9vdZVEuD0qQ..xKxlcF4kfj8bhqhtc/6IeMktm', '081234567890', 'Jl. Villa Puncak Tidar N-01, Malang, Jawa Timur', 'https://lh3.googleusercontent.com/aida-public/AB6AXuD64HE1RAQkHcRu5kYzck67RV08z7JY7ovjrF8YMoYfYZPaxrY0SUBvBLq56dZRz50CJyasr4yzxb7thyDgcoGoNbf_3gdBVUTmKuuSabIQQF33IxsQMiNneIWb_WnV2RvsX4CT_Q9fQsl0CBSFqKpUumNdtWDVnZr1CGnLZVuP5588q2ItXlu_RLzHHdjDrLRgjbvO4ZMvZg2Sum81xBet1fl9hFRmK4_Ia5jUAZHC01hiMeO-iJHX-aAi_Gihkn_ouY0Rd5fRM7E7', 'user');

-- Real Books from press.machung.ac.id with working covers
INSERT INTO `books` (`judul`, `penulis`, `penerbit`, `isbn`, `harga`, `deskripsi`, `gambar`, `kategori`, `halaman`, `tanggal_terbit`, `stok`, `is_open_access`, `is_best_seller`) VALUES
('Rapid Test Of Happiness: Jangankan Galau, Sedih saja tak Punya', 'Wahyu Kris A.W · Dewi R. Maulidah · Ardi Wina Saputra dkk', 'Ma Chung Press', '9786029155242', 27750.00, 'Buku kumpulan esai yang berisi perenungan orang-orang yang menyiasati kondisi pandemi COVID 19.', 'https://books.google.com/books/publisher/content/images/frontcover/pcsQEAAAQBAJ?fife=w240-h345', 'Esai', 142, '2020-05-15', 10, 0, 1),
('Pengembangan Teknologi Terapan Berwawasan Lingkungan: Menjawab Tantangan Industri 4.0', 'Syamsuri · Minto Basuki · Agus Budianto dkk', 'Ma Chung Press', '9786029155235', 36852.00, 'Buku ini menyajikan studi numerik dan teknologi terapan berwawasan lingkungan untuk menjawab tantangan industri.', 'https://books.google.com/books/publisher/content/images/frontcover/RmnuDwAAQBAJ?fife=w240-h345', 'Ekonomi & Bisnis', 280, '2020-11-20', 12, 0, 0),
('Belajar Zahir Bukan Sihir', 'Rino Tam Cahyadi, Yuswanto', 'Ma Chung Press', '9786025432181', 100000.00, 'Buku ini sangat tepat dijadikan sebagai rujukan bagi para pembaca yang ingin membuat laporan keuangan dengan menggunakan Zahir Accounting 6.0.', 'http://localhost/machungpress/public/uploads/zahir.png', 'Ekonomi & Bisnis', 160, '2020-08-10', 15, 0, 0),
('Instagram Post Design Guide Book', 'Lina Kusuma, S.Ds', 'Ma Chung Press', '9786025432204', 65000.00, 'Buku panduan desain visual praktis untuk meningkatkan engagement media sosial melalui pembuatan konten Instagram yang estetik.', 'https://images.unsplash.com/photo-1611162617213-7d7a39e9b1d7?auto=format&fit=crop&w=600&q=80', 'Design', 98, '2021-01-12', 20, 0, 0),
('Belajar Coding dengan SCRATCH untuk Anak Sekolah Dasar', 'Andi Wijaya, M.Kom', 'Ma Chung Press', '9786025432228', 50000.00, 'Memperkenalkan logika pemrograman komputer dasar secara interaktif dan menyenangkan untuk anak-anak menggunakan platform Scratch.', 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=600&q=80', 'Engineering', 110, '2021-04-05', 30, 1, 0),
('Pemrograman Deep Learning Menggunakan Python dan Keras', 'Prof. Dr. Eng. Daniel', 'Ma Chung Press', '9786025432259', 150000.00, 'Panduan tingkat lanjut implementasi neural network, convolutional neural network (CNN), dan deep learning menggunakan framework Keras Python.', 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=600&q=80', 'Engineering', 340, '2021-09-01', 8, 0, 1),
('Jalan-jalan ke Candi Bersama Pakde', 'Dra. Rina Wijaya', 'Ma Chung Press', '9786025432303', 45000.00, 'Buku fiksi cerita bergambar anak-anak yang mengedukasi sejarah percandian di Jawa Timur secara ringan dan penuh petualangan.', 'http://localhost/machungpress/public/uploads/candi.png', 'Fiksi', 75, '2021-03-22', 25, 0, 0);

-- News
INSERT INTO `news` (`judul`, `konten`, `gambar`, `kategori`, `penulis`, `tanggal`) VALUES
('Ma Chung Press Luncurkan Platform Penerbitan Satu Atap', 'Guna mendukung perluasan layanan dan efisiensi publikasi akademik dosen, Ma Chung Press mengintegrasikan sistem review, pendaftaran ISBN, serta distribusi penjualan secara digital satu atap.', 'http://localhost/machungpress/public/uploads/logo.png', 'Rilis Pers', 'Redaksi Press', '2024-03-10'),
('Workshop Penulisan Monograf LPPM Universitas Ma Chung', 'LPPM Universitas Ma Chung bekerjasama dengan Ma Chung Press menyelenggarakan pelatihan penulisan naskah monograf ilmiah bagi para peneliti agar sukses terindeks dan dipublikasikan.', 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=600&q=80', 'Akademik', 'LPPM Humas', '2024-02-28');
