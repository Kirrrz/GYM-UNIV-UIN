-- Database SQL untuk Project Kelompok 7 - Gym Kampus
-- Disarankan menjalankan: php artisan migrate --seed
-- File ini disediakan sebagai alternatif import manual MySQL/MariaDB.

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+07:00";

CREATE TABLE IF NOT EXISTS `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` VARCHAR(255) NOT NULL DEFAULT 'user',
  `remember_token` VARCHAR(100) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `members` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `member_code` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `nim` VARCHAR(255) NOT NULL,
  `status` ENUM('mahasiswa','dosen','tendik','umum') NOT NULL DEFAULT 'mahasiswa',
  `phone` VARCHAR(255) DEFAULT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `gender` VARCHAR(255) DEFAULT NULL,
  `birth_date` DATE DEFAULT NULL,
  `address` TEXT DEFAULT NULL,
  `package` ENUM('harian','bulanan') NOT NULL,
  `registration_type` ENUM('baru','renewal') NOT NULL DEFAULT 'baru',
  `duration` VARCHAR(255) NOT NULL DEFAULT '1 bulan',
  `payment_method` VARCHAR(255) NOT NULL DEFAULT 'QRIS',
  `payment_status` VARCHAR(255) NOT NULL DEFAULT 'Menunggu Verifikasi',
  `paid_at` DATE DEFAULT NULL,
  `payment_proof` VARCHAR(255) DEFAULT NULL,
  `admin_note` TEXT DEFAULT NULL,
  `price` DECIMAL(12,2) NOT NULL,
  `joined_at` DATE NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `members_member_code_unique` (`member_code`),
  UNIQUE KEY `members_nim_unique` (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `gym_stories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_name` VARCHAR(255) NOT NULL,
  `nim` VARCHAR(255) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `quote` TEXT NOT NULL,
  `youtube_url` VARCHAR(255) DEFAULT NULL,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `lost_found_reports` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reporter_name` VARCHAR(255) NOT NULL,
  `nim` VARCHAR(255) DEFAULT NULL,
  `report_type` VARCHAR(255) NOT NULL DEFAULT 'barang_hilang',
  `item_name` VARCHAR(255) NOT NULL,
  `last_location` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `status` ENUM('terbuka','diproses','selesai') NOT NULL DEFAULT 'terbuka',
  `priority` VARCHAR(255) NOT NULL DEFAULT 'normal',
  `reported_at` DATETIME NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `gym_visits` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `visitor_name` VARCHAR(255) NOT NULL,
  `nim` VARCHAR(255) DEFAULT NULL,
  `checked_in_at` DATETIME NOT NULL,
  `checked_out_at` DATETIME DEFAULT NULL,
  `notes` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
('Admin Gym', 'admin@gym.test', '$2y$12$vdJBB5Y53x1PazalBxSkYue9YR1kaEwHsOZxbsJ5xriSyeFTTyD96', 'admin', NOW(), NOW());

INSERT INTO `members` (`member_code`, `name`, `nim`, `status`, `package`, `registration_type`, `duration`, `payment_method`, `payment_status`, `price`, `joined_at`, `is_active`, `created_at`, `updated_at`) VALUES
('GYM-2026052001', 'Ahmad Fauzi', '221230001', 'mahasiswa', 'bulanan', 'renewal', '1 bulan', 'QRIS', 'Lunas', 50000, '2026-05-20', 1, NOW(), NOW()),
('GYM-2026052002', 'Siti Aisyah', '221230002', 'mahasiswa', 'harian', 'renewal', '1 hari', 'QRIS', 'Lunas', 10000, '2026-05-20', 1, NOW(), NOW()),
('GYM-2026052003', 'Rizky Maulana', '221230003', 'mahasiswa', 'bulanan', 'baru', '1 bulan', 'QRIS', 'Lunas', 70000, '2026-05-19', 1, NOW(), NOW()),
('GYM-2026052004', 'Nadia Putri', '221230004', 'mahasiswa', 'harian', 'baru', '1 hari', 'QRIS', 'Menunggu Verifikasi', 25000, '2026-05-18', 1, NOW(), NOW());

INSERT INTO `gym_stories` (`student_name`, `nim`, `title`, `quote`, `youtube_url`, `is_published`, `created_at`, `updated_at`) VALUES
('Ahmad Fauzi', '221230001', 'Perjalanan Turun 10 kg', 'Konsistensi harian membuat hasil besar terasa mungkin.', 'https://www.youtube.com/', 1, NOW(), NOW());

INSERT INTO `lost_found_reports` (`reporter_name`, `nim`, `report_type`, `item_name`, `last_location`, `description`, `status`, `priority`, `reported_at`, `created_at`, `updated_at`) VALUES
('Resepsionis Gym', NULL, 'barang_hilang', 'Botol Minum Hitam', 'Ruang Cardio', 'Botol minum hitam ditemukan dekat treadmill.', 'diproses', 'normal', NOW(), NOW(), NOW()),
('Petugas Gym', NULL, 'maintenance_alat', 'Treadmill 02', 'Area Cardio', 'Sabuk treadmill terasa berat dan perlu dicek.', 'terbuka', 'tinggi', NOW(), NOW(), NOW());

COMMIT;
