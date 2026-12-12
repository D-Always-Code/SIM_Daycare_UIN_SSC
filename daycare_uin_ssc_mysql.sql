-- ============================================================
-- Schema Database MySQL - Daycare UIN SSC
-- Dihasilkan dari database/migrations Laravel
-- Siap diimpor langsung melalui phpMyAdmin (struktur tabel kosong)
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;
START TRANSACTION;
SET time_zone = "+07:00";

-- Membuat database secara otomatis (sesuai DB_DATABASE di .env)
CREATE DATABASE IF NOT EXISTS `daycare_uin_ssc_mysql` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `daycare_uin_ssc_mysql`;

-- ------------------------------------------------------------
-- 1. Tabel `migrations` (Catatan riwayat migrasi Laravel)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`migration`, `batch`) VALUES
('0001_01_01_000000_create_users_table', 1),
('0001_01_01_000001_create_cache_table', 1),
('0001_01_01_000002_create_jobs_table', 1),
('2026_10_15_000001_create_kelompoks_table', 1),
('2026_10_15_000002_create_anaks_table', 1),
('2026_10_15_000003_create_pendaftarans_table', 1),
('2026_10_15_000004_create_kehadirans_table', 1),
('2026_10_15_000005_create_aktivitas_harians_table', 1),
('2026_10_15_000006_create_penjemput_resmis_table', 1),
('2026_11_03_070853_add_berkas_to_pendaftarans_table', 1),
('2026_11_03_072848_create_kelompok_pengasuh_table', 1),
('2026_11_03_072854_add_pengasuh_id_to_anaks_table', 1),
('2026_11_04_084600_optimize_database_indexes_and_add_penjemput_to_kehadirans', 1),
('2026_11_07_211500_add_bukti_pembayaran_to_pendaftarans_table', 1),
('2026_11_21_110338_add_riwayat_alergi_to_anaks_table', 1),
('2026_11_24_175802_create_menu_makans_table', 1),
('2026_11_25_000001_create_topik_pembelajarans_table', 1),
('2026_11_25_000002_create_jadwal_pembelajarans_table', 1),
('2026_11_26_000001_create_notifikasis_table', 1),
('2026_11_27_020000_add_minggu_ke_to_menu_makans_table', 1);

-- ------------------------------------------------------------
-- 2. Tabel `users`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','pengasuh','orangtua') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'orangtua',
  `no_hp` varchar(255) COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NULL,
  `foto_profil` varchar(255) COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun Admin bawaan (Email: admin@daycare.com | Password: password)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `no_hp`, `alamat`, `foto_profil`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Daycare', 'admin@daycare.com', NULL, '$2y$12$nZlyfZB8fPyjEiZsEiE9xOngFzkwaGkdqAVE2WyQuJEZgjNAQ3B62', 'admin', '081234567890', 'Kantor Pengelola Daycare', NULL, NULL, NOW(), NOW());

-- ------------------------------------------------------------
-- 3. Tabel `password_reset_tokens`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 4. Tabel `sessions`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned NULL DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 5. Tabel `cache` & `cache_locks`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 6. Tabel `jobs`, `job_batches`, `failed_jobs`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned NULL DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci NULL,
  `cancelled_at` int NULL DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 7. Tabel `kelompoks`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `kelompoks`;
CREATE TABLE `kelompoks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_kelompok` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rentang_usia` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pengasuh_utama_id` bigint unsigned NULL DEFAULT NULL,
  `kapasitas` int NOT NULL DEFAULT 15,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kelompoks_pengasuh_utama_id_foreign` (`pengasuh_utama_id`),
  CONSTRAINT `kelompoks_pengasuh_utama_id_foreign` FOREIGN KEY (`pengasuh_utama_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 8. Tabel `kelompok_pengasuh`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `kelompok_pengasuh`;
CREATE TABLE `kelompok_pengasuh` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kelompok_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kelompok_pengasuh_kelompok_id_user_id_unique` (`kelompok_id`, `user_id`),
  KEY `kelompok_pengasuh_user_id_foreign` (`user_id`),
  CONSTRAINT `kelompok_pengasuh_kelompok_id_foreign` FOREIGN KEY (`kelompok_id`) REFERENCES `kelompoks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `kelompok_pengasuh_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 9. Tabel `anaks`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `anaks`;
CREATE TABLE `anaks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `kelompok_id` bigint unsigned NULL DEFAULT NULL,
  `pengasuh_id` bigint unsigned NULL DEFAULT NULL,
  `nama_lengkap` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_panggilan` varchar(255) COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `nik` varchar(20) COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `catatan_medis` text COLLATE utf8mb4_unicode_ci NULL,
  `riwayat_alergi` text COLLATE utf8mb4_unicode_ci NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `anaks_user_id_foreign` (`user_id`),
  KEY `anaks_kelompok_id_foreign` (`kelompok_id`),
  KEY `anaks_pengasuh_id_foreign` (`pengasuh_id`),
  KEY `anaks_status_aktif_index` (`status_aktif`),
  CONSTRAINT `anaks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `anaks_kelompok_id_foreign` FOREIGN KEY (`kelompok_id`) REFERENCES `kelompoks` (`id`) ON DELETE SET NULL,
  CONSTRAINT `anaks_pengasuh_id_foreign` FOREIGN KEY (`pengasuh_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 10. Tabel `pendaftarans`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `pendaftarans`;
CREATE TABLE `pendaftarans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `anak_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `paket_layanan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `berkas_akta` varchar(255) COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `berkas_kk` varchar(255) COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `bukti_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `tanggal_daftar` date NOT NULL,
  `status` enum('menunggu','diverifikasi','diterima','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `catatan_admin` text COLLATE utf8mb4_unicode_ci NULL,
  `tanggal_diverifikasi` timestamp NULL DEFAULT NULL,
  `diverifikasi_oleh` bigint unsigned NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pendaftarans_anak_id_foreign` (`anak_id`),
  KEY `pendaftarans_user_id_foreign` (`user_id`),
  KEY `pendaftarans_diverifikasi_oleh_foreign` (`diverifikasi_oleh`),
  KEY `pendaftarans_status_index` (`status`),
  CONSTRAINT `pendaftarans_anak_id_foreign` FOREIGN KEY (`anak_id`) REFERENCES `anaks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pendaftarans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pendaftarans_diverifikasi_oleh_foreign` FOREIGN KEY (`diverifikasi_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 11. Tabel `penjemput_resmis`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `penjemput_resmis`;
CREATE TABLE `penjemput_resmis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `anak_id` bigint unsigned NOT NULL,
  `nama_penjemput` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hubungan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_telepon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `penjemput_resmis_anak_id_foreign` (`anak_id`),
  CONSTRAINT `penjemput_resmis_anak_id_foreign` FOREIGN KEY (`anak_id`) REFERENCES `anaks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 12. Tabel `kehadirans`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `kehadirans`;
CREATE TABLE `kehadirans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `anak_id` bigint unsigned NOT NULL,
  `pengasuh_id` bigint unsigned NULL DEFAULT NULL,
  `tanggal` date NOT NULL,
  `status` enum('hadir','izin','sakit','alpa') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'hadir',
  `jam_masuk` time NULL DEFAULT NULL,
  `jam_pulang` time NULL DEFAULT NULL,
  `dijemput_oleh` varchar(255) COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `penjemput_resmi_id` bigint unsigned NULL DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kehadirans_anak_id_tanggal_unique` (`anak_id`, `tanggal`),
  KEY `kehadirans_pengasuh_id_foreign` (`pengasuh_id`),
  KEY `kehadirans_penjemput_resmi_id_foreign` (`penjemput_resmi_id`),
  KEY `kehadirans_tanggal_index` (`tanggal`),
  CONSTRAINT `kehadirans_anak_id_foreign` FOREIGN KEY (`anak_id`) REFERENCES `anaks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `kehadirans_pengasuh_id_foreign` FOREIGN KEY (`pengasuh_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `kehadirans_penjemput_resmi_id_foreign` FOREIGN KEY (`penjemput_resmi_id`) REFERENCES `penjemput_resmis` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 13. Tabel `aktivitas_harians`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `aktivitas_harians`;
CREATE TABLE `aktivitas_harians` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `anak_id` bigint unsigned NOT NULL,
  `pengasuh_id` bigint unsigned NULL DEFAULT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `kategori` enum('aktivitas','makan','tidur','kesehatan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NULL,
  `foto_url` varchar(255) COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `detail` json NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aktivitas_harians_pengasuh_id_foreign` (`pengasuh_id`),
  KEY `aktivitas_harians_anak_id_tanggal_index` (`anak_id`, `tanggal`),
  KEY `aktivitas_harians_tanggal_kategori_index` (`tanggal`, `kategori`),
  CONSTRAINT `aktivitas_harians_anak_id_foreign` FOREIGN KEY (`anak_id`) REFERENCES `anaks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `aktivitas_harians_pengasuh_id_foreign` FOREIGN KEY (`pengasuh_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 14. Tabel `menu_makans`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `menu_makans`;
CREATE TABLE `menu_makans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `minggu_ke` tinyint unsigned NOT NULL DEFAULT 1,
  `hari` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sesi` enum('pagi','siang','sore') COLLATE utf8mb4_unicode_ci NOT NULL,
  `kelompok_id` bigint unsigned NULL DEFAULT NULL,
  `nama_menu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint unsigned NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `menu_makans_minggu_ke_index` (`minggu_ke`),
  KEY `menu_makans_hari_index` (`hari`),
  KEY `menu_makans_sesi_index` (`sesi`),
  KEY `menu_makans_kelompok_id_foreign` (`kelompok_id`),
  KEY `menu_makans_created_by_foreign` (`created_by`),
  KEY `menu_makans_hari_sesi_kelompok_id_index` (`hari`, `sesi`, `kelompok_id`),
  KEY `menu_makans_minggu_ke_hari_sesi_kelompok_id_index` (`minggu_ke`, `hari`, `sesi`, `kelompok_id`),
  CONSTRAINT `menu_makans_kelompok_id_foreign` FOREIGN KEY (`kelompok_id`) REFERENCES `kelompoks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `menu_makans_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 15. Tabel `topik_pembelajarans`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `topik_pembelajarans`;
CREATE TABLE `topik_pembelajarans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `semester` tinyint unsigned NOT NULL,
  `urutan` tinyint unsigned NOT NULL DEFAULT 1,
  `nama_topik` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_aktif` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` bigint unsigned NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `topik_pembelajarans_is_aktif_index` (`is_aktif`),
  KEY `topik_pembelajarans_created_by_foreign` (`created_by`),
  KEY `topik_pembelajarans_semester_urutan_index` (`semester`, `urutan`),
  CONSTRAINT `topik_pembelajarans_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 16. Tabel `jadwal_pembelajarans`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `jadwal_pembelajarans`;
CREATE TABLE `jadwal_pembelajarans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `hari` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `topik_pembelajaran_id` bigint unsigned NULL DEFAULT NULL,
  `kelompok_id` bigint unsigned NULL DEFAULT NULL,
  `waktu` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '09:00',
  `nama_kegiatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NULL,
  `created_by` bigint unsigned NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `jadwal_pembelajarans_hari_index` (`hari`),
  KEY `jadwal_pembelajarans_topik_pembelajaran_id_foreign` (`topik_pembelajaran_id`),
  KEY `jadwal_pembelajarans_kelompok_id_foreign` (`kelompok_id`),
  KEY `jadwal_pembelajarans_created_by_foreign` (`created_by`),
  KEY `jadwal_pembelajarans_hari_kelompok_id_index` (`hari`, `kelompok_id`),
  CONSTRAINT `jadwal_pembelajarans_topik_pembelajaran_id_foreign` FOREIGN KEY (`topik_pembelajaran_id`) REFERENCES `topik_pembelajarans` (`id`) ON DELETE SET NULL,
  CONSTRAINT `jadwal_pembelajarans_kelompok_id_foreign` FOREIGN KEY (`kelompok_id`) REFERENCES `kelompoks` (`id`) ON DELETE SET NULL,
  CONSTRAINT `jadwal_pembelajarans_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 17. Tabel `notifikasis`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `notifikasis`;
CREATE TABLE `notifikasis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pesan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'info',
  `level` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'info',
  `tautan` varchar(255) COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `dibaca_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifikasis_tipe_index` (`tipe`),
  KEY `notifikasis_dibaca_pada_index` (`dibaca_pada`),
  KEY `notifikasis_user_id_dibaca_pada_index` (`user_id`, `dibaca_pada`),
  CONSTRAINT `notifikasis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;
