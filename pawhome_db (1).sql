-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2026 at 03:43 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pawhome_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `adoptions`
--

CREATE TABLE `adoptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `adoption_code` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `pet_id` bigint(20) UNSIGNED NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `reason` text NOT NULL,
  `status` enum('Menunggu Verifikasi','Disetujui','Ditolak') NOT NULL DEFAULT 'Menunggu Verifikasi',
  `admin_note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `adoptions`
--

INSERT INTO `adoptions` (`id`, `adoption_code`, `user_id`, `pet_id`, `phone`, `address`, `reason`, `status`, `admin_note`, `created_at`, `updated_at`) VALUES
(1, 'PAW-2026-0001', 2, 2, '0812-0000-0101', 'Jl. Sam Ratulangi No. 12, Wenang, Manado', 'Saya tinggal bersama dua anak yang menyukai kucing dan sudah menyiapkan kandang serta perlengkapan makan.', 'Disetujui', 'Kunjungan rumah sudah dilakukan dan lingkungan dinilai layak. Silakan datang ke shelter untuk serah terima.', '2026-10-05 02:07:00', '2026-10-07 04:07:00'),
(3, 'PAW-2026-0003', 4, 3, '0812-0000-0103', 'Perumahan Citraland Blok C-7, Manado', 'Saya ingin memelihara kucing agar tidak merasa kesepian di kos.', 'Ditolak', 'Tempat tinggal berupa kos yang tidak mengizinkan hewan peliharaan.', '2026-10-10 04:21:00', '2026-10-11 06:21:00'),
(4, 'PAW-2026-0004', 5, 8, '0812-0000-0104', 'Jl. Bethesda No. 8, Tikala, Manado', 'Saya bekerja dari rumah sehingga bisa menemani dan merawat kucing sepanjang hari.', 'Disetujui', 'Jadwal kerja fleksibel dan sudah menyiapkan dokter hewan langganan.', '2026-10-14 05:28:00', '2026-10-16 07:28:00'),
(5, 'PAW-2026-0005', 6, 23, '0812-0000-0105', 'Jl. Walanda Maramis No. 21, Airmadidi, Minahasa Utara', 'Adik saya sangat menyukai kelinci dan kami sudah menyiapkan kandang di teras belakang.', 'Disetujui', 'Kandang dan pakan sudah diperiksa. Pengajuan disetujui.', '2026-10-20 06:35:00', '2026-10-23 08:35:00'),
(7, 'PAW-2026-0007', 8, 1, '0812-0000-0107', 'Kompleks Taman Ria Blok B-3, Malalayang, Manado', 'Saya ingin mengadopsi anak kucing untuk menemani anak saya belajar bertanggung jawab.', 'Ditolak', 'Kunjungan rumah sudah dijadwalkan dua kali tetapi belum bisa dilaksanakan.', '2026-11-02 02:49:00', '2026-11-04 04:49:00'),
(8, 'PAW-2026-0008', 9, 29, '0812-0000-0108', 'Jl. Kawasan Megamas No. 5, Manado', 'Saya menyukai burung berkicau dan sudah memiliki sangkar besar dengan tempat bertengger.', 'Disetujui', 'Sangkar dan lingkungan sesuai kebutuhan lovebird.', '2026-11-04 03:56:00', '2026-11-07 05:56:00'),
(11, 'PAW-2026-0011', 4, 33, '0812-0000-0103', 'Perumahan Citraland Blok C-7, Manado', 'Saya sudah menyiapkan kandang hamster lengkap dengan roda putar dan serbuk kayu.', 'Disetujui', 'Perlengkapan lengkap. Disetujui.', '2026-11-10 06:17:00', '2026-11-13 08:17:00'),
(15, 'PAW-2026-0015', 8, 17, '0812-0000-0107', 'Kompleks Taman Ria Blok B-3, Malalayang, Manado', 'Kami punya halaman berpagar tinggi dan anak-anak yang ingin bermain bersama anjing.', 'Menunggu Verifikasi', NULL, '2026-11-18 04:45:00', '2026-11-18 04:45:00'),
(16, 'PAW-2026-0016', 9, 3, '0812-0000-0108', 'Jl. Kawasan Megamas No. 5, Manado', 'Saya terbiasa merawat kucing berbulu panjang dan menyiapkan alat sisir khusus.', 'Menunggu Verifikasi', NULL, '2026-11-20 05:52:00', '2026-11-20 05:52:00'),
(17, 'PAW-2026-0017', 2, 16, '0812-0000-0101', 'Jl. Sam Ratulangi No. 12, Wenang, Manado', 'Milo terlihat lucu dan cocok untuk rumah kami yang tidak terlalu besar.', 'Ditolak', 'Pemohon belum melampirkan izin pemilik rumah.', '2026-11-21 06:59:00', '2026-11-24 08:59:00'),
(18, 'PAW-2026-0018', 3, 1, '0812-0000-0102', 'Jl. Piere Tendean No. 45, Sario, Manado', 'Saya sudah punya pasir kucing dan tempat makan, tinggal menunggu persetujuan.', 'Menunggu Verifikasi', NULL, '2026-11-23 01:06:00', '2026-11-23 01:06:00'),
(19, 'PAW-2026-0019', 4, 31, '0812-0000-0103', 'Perumahan Citraland Blok C-7, Manado', 'Saya ingin mendengar kicauan burung kenari setiap pagi dan sudah menyiapkan sangkar luas.', 'Menunggu Verifikasi', NULL, '2026-11-25 02:13:00', '2026-11-25 02:13:00'),
(20, 'PAW-2026-0020', 5, 24, '0812-0000-0104', 'Jl. Bethesda No. 8, Tikala, Manado', 'Saya ingin kelinci sebagai teman belajar dan sudah menyiapkan kandang.', 'Menunggu Verifikasi', NULL, '2026-11-27 03:20:00', '2026-11-27 03:20:00'),
(21, 'PAW-2026-0021', 6, 18, '0812-0000-0105', 'Jl. Walanda Maramis No. 21, Airmadidi, Minahasa Utara', 'Anak anjing cocok untuk dilatih sejak dini, dan keluarga siap merawatnya.', 'Menunggu Verifikasi', NULL, '2026-11-29 04:27:00', '2026-11-29 04:27:00'),
(22, 'PAW-2026-0022', 7, 10, '0812-0000-0106', 'Jl. Raya Tomohon No. 33, Tomohon', 'Saya suka kucing yang aktif dan ingin menjadikannya teman bermain.', 'Ditolak', 'Rumah tidak memiliki ruang gerak yang cukup untuk kucing yang sangat aktif.', '2026-11-30 05:34:00', '2026-12-02 07:34:00'),
(23, 'PAW-2026-0023', 8, 32, '0812-0000-0107', 'Kompleks Taman Ria Blok B-3, Malalayang, Manado', 'Saya suka parkit dan sudah menyiapkan sangkar kecil di ruang tamu.', 'Menunggu Verifikasi', NULL, '2026-12-01 06:41:00', '2026-12-01 06:41:00'),
(24, 'PAW-2026-0024', 9, 26, '0812-0000-0108', 'Jl. Kawasan Megamas No. 5, Manado', 'Kelinci cocok untuk dipelihara di halaman belakang kami.', 'Menunggu Verifikasi', NULL, '2026-12-02 01:48:00', '2026-12-02 01:48:00'),
(25, 'ADP-2026-025', 10, 17, '082347329196', 'perum unima', 'suka', 'Disetujui', 'jadwal pada 5 desember di perumahan perum', '2026-12-04 09:25:27', '2026-12-05 13:26:09'),
(26, 'ADP-2026-026', 11, 1, '082347329196', 'perum', 'penghasilan 4 jt jadi bisalah untuk berbagii dan merawat', 'Disetujui', NULL, '2026-12-05 13:27:20', '2026-12-07 14:49:25'),
(27, 'PAW-2026-0009', 2, 37, '0812-0000-0101', 'Jl. Sam Ratulangi No. 12, Wenang, Manado', 'Kucing dewasa lebih cocok untuk keluarga kami yang sibuk, dan Garfield tampak tenang.', 'Menunggu Verifikasi', NULL, '2026-11-06 04:03:00', '2026-11-06 04:03:00'),
(28, 'ADP-2026-023', 11, 39, '082347329196', 'perum', 'Alasan Utama: Ingin menyelamatkan dan merawat hewan terlantar dengan penuh kasih sayang\r\n\r\nKomitmen Screening & Kesiapan:\r\n✓ Kesiapan Finansial Mandiri: Sanggup menanggung biaya rutin pakan berkualitas, vaksinasi tahunan, sterilisasi, serta biaya dokter hewan jika sakit mendadak.\r\n✓ Screening Ketat & Survei Rumah: Bersedia mengikuti sesi wawancara singkat serta survei lokasi tempat tinggal oleh pengurus shelter.\r\n✓ Perjanjian Moral & Hukum: Berjanji menandatangani surat perjanjian adopsi (dilarang menelantarkan, memperjualbelikan kembali, atau membiakkan sembarangan).\r\n✓ Persetujuan Keluarga & Update Berkala: Seluruh penghuni rumah menyetujui adopsi dan siap mengirim kabar foto perkembangan hewan pasca-adopsi.', 'Menunggu Verifikasi', NULL, '2026-12-07 20:40:19', '2026-12-07 20:40:19'),
(29, 'ADP-2026-024', 23, 37, '082347329196', 'perum', 'Alasan Utama: Mencari sahabat atau teman pendamping di rumah\r\n\r\nKomitmen Screening & Kesiapan:\r\n✓ Screening Ketat & Survei Rumah: Bersedia mengikuti sesi wawancara singkat serta survei lokasi tempat tinggal oleh pengurus shelter.\r\n✓ Kesiapan Finansial Mandiri: Sanggup menanggung biaya rutin pakan berkualitas, vaksinasi tahunan, sterilisasi, serta biaya dokter hewan jika sakit mendadak.\r\n✓ Perjanjian Moral & Hukum: Berjanji menandatangani surat perjanjian adopsi (dilarang menelantarkan, memperjualbelikan kembali, atau membiakkan sembarangan).\r\n✓ Persetujuan Keluarga & Update Berkala: Seluruh penghuni rumah menyetujui adopsi dan siap mengirim kabar foto perkembangan hewan pasca-adopsi.', 'Disetujui', 'buat skejul segera', '2026-12-07 22:14:55', '2026-12-07 22:25:04'),
(31, 'ADP-2026-030', 24, 39, '082347329196', 'perum', 'Alasan Utama: Mencari sahabat atau teman pendamping di rumah\r\n\r\nKomitmen Screening & Kesiapan:\r\n✓ Kesiapan Finansial Mandiri: Sanggup menanggung biaya rutin pakan berkualitas, vaksinasi tahunan, sterilisasi, serta biaya dokter hewan jika sakit mendadak.\r\n✓ Screening Ketat & Survei Rumah: Bersedia mengikuti sesi wawancara singkat serta survei lokasi tempat tinggal oleh pengurus shelter.\r\n✓ Perjanjian Moral & Hukum: Berjanji menandatangani surat perjanjian adopsi (dilarang menelantarkan, memperjualbelikan kembali, atau membiakkan sembarangan).\r\n✓ Persetujuan Keluarga & Update Berkala: Seluruh penghuni rumah menyetujui adopsi dan siap mengirim kabar foto perkembangan hewan pasca-adopsi.\r\n\r\nCatatan Tambahan Pemohon:\r\nmemiliki pagar', 'Disetujui', NULL, '2026-12-08 12:59:13', '2026-12-08 13:31:09');

-- --------------------------------------------------------

--
-- Table structure for table `adoption_updates`
--

CREATE TABLE `adoption_updates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `adoption_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `pet_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `story` text DEFAULT NULL,
  `condition` varchar(255) DEFAULT NULL,
  `caption` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `adoption_updates`
--

INSERT INTO `adoption_updates` (`id`, `adoption_id`, `user_id`, `pet_id`, `title`, `story`, `condition`, `caption`, `notes`, `description`, `image`, `photo`, `created_at`, `updated_at`) VALUES
(1, 29, 23, 37, 'minggu pertama kesulitan beradaptasi dengan rumah yang baru', 'lumayan bisa aktif bermain', NULL, NULL, NULL, NULL, NULL, 'updates/ZCQN5y4QLswpxPyH19rzxjVezuOOTRP9V6CdRlby.jpg', '2026-12-07 23:05:00', '2026-12-07 23:05:00');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Kucing', 'kucing', '2026-12-04 08:22:37', '2026-12-04 08:22:37'),
(2, 'Anjing', 'anjing', '2026-12-04 08:22:37', '2026-12-04 08:22:37'),
(3, 'Kelinci', 'kelinci', '2026-12-04 08:22:37', '2026-12-04 08:22:37'),
(4, 'Burung', 'burung', '2026-12-04 08:22:37', '2026-12-04 08:22:37'),
(5, 'Hamster', 'hamster', '2026-12-04 08:22:37', '2026-12-04 08:22:37');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `pet_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_10_13_195254_create_permission_tables', 1),
(5, '2026_12_03_223512_create_categories_table', 1),
(6, '2026_12_03_223514_create_pets_table', 1),
(7, '2026_12_03_223516_create_adoptions_table', 1),
(8, '2026_12_04_182929_create_favorites_table', 2),
(10, '2026_12_06_194948_add_details_to_pets_table', 4),
(11, '2026_12_08_004024_add_adopter_profile_fields_to_users_table', 5),
(13, '2026_12_04_212650_create_adoption_updates_table', 6);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(1, 'App\\Models\\User', 11),
(2, 'App\\Models\\User', 2),
(2, 'App\\Models\\User', 3),
(2, 'App\\Models\\User', 4),
(2, 'App\\Models\\User', 5),
(2, 'App\\Models\\User', 6),
(2, 'App\\Models\\User', 7),
(2, 'App\\Models\\User', 8),
(2, 'App\\Models\\User', 9),
(3, 'App\\Models\\User', 10),
(3, 'App\\Models\\User', 12),
(3, 'App\\Models\\User', 13),
(3, 'App\\Models\\User', 14),
(3, 'App\\Models\\User', 15),
(3, 'App\\Models\\User', 16),
(3, 'App\\Models\\User', 17),
(3, 'App\\Models\\User', 18),
(3, 'App\\Models\\User', 19),
(3, 'App\\Models\\User', 20),
(3, 'App\\Models\\User', 21),
(3, 'App\\Models\\User', 22),
(3, 'App\\Models\\User', 23),
(3, 'App\\Models\\User', 24);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('lolichanluv@gmail.com', '$2y$12$M9wTU5SlrL6PV7Z8tsK3..VC5cOE1vobGSANP0KzTXMffNWjcZoZe', '2026-12-08 10:20:56');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'categories.manage', 'web', '2026-12-04 08:22:34', '2026-12-04 08:22:34'),
(2, 'pets.manage', 'web', '2026-12-04 08:22:34', '2026-12-04 08:22:34'),
(3, 'adoptions.manage', 'web', '2026-12-04 08:22:34', '2026-12-04 08:22:34'),
(4, 'adoptions.apply', 'web', '2026-12-04 08:22:34', '2026-12-04 08:22:34');

-- --------------------------------------------------------

--
-- Table structure for table `pets`
--

CREATE TABLE `pets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `breed` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `gender` enum('Jantan','Betina') NOT NULL,
  `vaccine_status` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('Tersedia','Sudah Diadopsi') NOT NULL DEFAULT 'Tersedia',
  `adoption_fee` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `location` varchar(255) NOT NULL DEFAULT 'Shelter PawHome',
  `health_info` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(255) DEFAULT NULL,
  `views_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pets`
--

INSERT INTO `pets` (`id`, `category_id`, `name`, `slug`, `breed`, `age`, `gender`, `vaccine_status`, `description`, `image`, `status`, `adoption_fee`, `location`, `health_info`, `whatsapp`, `views_count`, `is_featured`, `created_at`, `updated_at`) VALUES
(1, 1, 'Phuwin', 'mochi', 'Domestik Kampung', '4 bulan', 'Betina', 'Vaksin 1 dari 3', 'Anak kucing yang manja dan suka bermain gulungan benang. Sudah terbiasa memakai pasir kucing.', 'pets/XHwV2lif4rfOik5EBB2emyEgQGVDrGXOXquws1qp.jpg', 'Tersedia', 0, 'Shelter PawHome', NULL, NULL, 2, 1, '2026-12-04 08:22:38', '2026-12-08 09:04:05'),
(2, 1, 'Oyen', 'oyen', 'Domestik Oranye', '1 tahun', 'Jantan', 'Lengkap', 'Kucing oranye yang ramah dan suka tidur di pangkuan. Cocok untuk keluarga dengan anak.', 'pets/wuPHvtVz56rDk4r56XsRa8HvEgG0gz4fGXt3Re6F.jpg', 'Sudah Diadopsi', 0, 'Shelter PawHome', NULL, NULL, 0, 0, '2026-12-04 08:22:38', '2026-12-07 20:31:19'),
(3, 1, 'pipor', 'luna', 'Persia Mix', '2 tahun', 'Betina', 'Lengkap', 'Berbulu panjang dan tenang. Perlu disisir rutin agar bulunya tidak kusut.', 'pets/5r4MrvodqaZfguON71MItgrgQP1yZf5G4Hvt3WEF.jpg', 'Tersedia', 0, 'Shelter PawHome', NULL, NULL, 3, 0, '2026-12-04 08:22:38', '2026-12-08 09:07:59'),
(7, 1, 'Jena', 'pusi', 'Domestik Belang Tiga', '6 bulan', 'Betina', 'Vaksin 1 dari 3', 'Kucing belang tiga yang lincah dan selalu penasaran dengan barang baru.', 'pets/D6M2h8984ne5nPPy6l4IYWOCnF9NAYOIK2zStkry.jpg', 'Tersedia', 0, 'Shelter PawHome', NULL, NULL, 0, 0, '2026-12-04 08:22:38', '2026-12-08 09:12:04'),
(8, 1, 'Hana', 'bella', 'Ragdoll Mix', '2 tahun', 'Betina', 'Lengkap', 'Lemas dan penyayang saat digendong, cocok untuk pemilik kucing pemula.', 'pets/HBpuOlz9cS3nqUWgeV3WU7gm0YnCGoaSQRJ9ahxv.jpg', 'Sudah Diadopsi', 0, 'Shelter PawHome', NULL, NULL, 0, 0, '2026-12-04 08:22:38', '2026-12-08 09:11:49'),
(10, 1, 'Yeon', 'nala', 'Bengal Mix', '1 tahun', 'Betina', 'Lengkap', 'Sangat aktif dan membutuhkan ruang bermain serta mainan panjat.', 'pets/FCd6zEOXXAGF3LDXjn6paLkuf3Ow1OcMK2tNDrUU.jpg', 'Tersedia', 0, 'Shelter PawHome', NULL, NULL, 0, 0, '2026-12-04 08:22:38', '2026-12-08 09:14:53'),
(16, 2, 'Milo', 'milo', 'Pomeranian', '2 tahun', 'Jantan', 'Lengkap', 'Bertubuh kecil, berisik saat ada tamu, tetapi sangat manja pada pemiliknya.', 'pets/L5CBS2Iw1R7ffQFF2A4liALER7m2BS1tefCjt6Vp.jpg', 'Tersedia', 0, 'Shelter PawHome', NULL, NULL, 2, 1, '2026-12-04 08:22:39', '2026-12-07 20:17:23'),
(17, 2, 'Bonon', 'daisy', 'Beagle Mix', '1,5 tahun', 'Betina', 'Lengkap', 'Penciumannya tajam dan suka menjelajah. Butuh halaman dengan pagar yang aman.', 'pets/1aqO81UvWfQ20jfMiE8jy1bkKQxYtaCi2METcTi9.jpg', 'Tersedia', 0, 'Shelter PawHome', NULL, NULL, 4, 1, '2026-12-04 08:22:39', '2026-12-08 09:05:15'),
(18, 2, 'felix', 'rocky', 'Kampung', '5 bulan', 'Jantan', 'Vaksin 2 dari 3', 'Anak anjing yang cepat belajar dan suka bermain lempar bola.', 'pets/Sj9fJ71FQXogxugk30T2KrS7XfwTI7KhZKnud9Gy.jpg', 'Tersedia', 0, 'Shelter PawHome', NULL, NULL, 7, 0, '2026-12-04 08:22:39', '2026-12-07 20:19:28'),
(19, 2, 'Gohan', 'choco', 'Shih Tzu Mix', '4 tahun', 'Betina', 'Lengkap', 'Tenang dan cocok tinggal di rumah kecil. Perlu perawatan bulu secara rutin.', 'pets/QkfBhGmRjyAmzxtCZcIv4Hj9lXomLWEDfGARIuvv.jpg', 'Tersedia', 0, 'Shelter PawHome', NULL, NULL, 3, 0, '2026-12-04 08:22:39', '2026-12-07 22:19:47'),
(21, 2, 'Woojin', 'lucky', 'Kampung', '8 bulan', 'Jantan', 'Vaksin 2 dari 3', 'Pernah terluka karena kecelakaan, kini sudah pulih dan sehat sepenuhnya.', 'pets/W454n4ZZ49FBivd94x6djhbMKulGRTuVxhMYXifw.jpg', 'Tersedia', 0, 'Shelter PawHome', NULL, NULL, 0, 0, '2026-12-04 08:22:39', '2026-12-07 20:22:58'),
(22, 2, 'Molly', 'molly', 'Dachshund Mix', '3 tahun', 'Betina', 'Lengkap', 'Setia mengikuti pemiliknya ke mana pun di dalam rumah.', 'pets/bgt61opXMkwZacv3T7Ue8YHchzbTjIxbLkJLHoyL.jpg', 'Tersedia', 0, 'Shelter PawHome', NULL, NULL, 8, 0, '2026-12-04 08:22:39', '2026-12-07 20:20:55'),
(23, 3, 'Wonbin', 'snowy', 'Holland Lop', '6 bulan', 'Betina', 'Tidak diperlukan', 'Kelinci putih berkuping jatuh yang jinak dan suka dielus.', 'pets/Kh57cFUBiIjTBGlhJjo99p0J9oDDBYtJpSYoeiwJ.jpg', 'Sudah Diadopsi', 0, 'Shelter PawHome', NULL, NULL, 1, 0, '2026-12-04 08:22:39', '2026-12-08 09:01:56'),
(24, 3, 'Renjun', 'choki', 'Rex', '1 tahun', 'Jantan', 'Tidak diperlukan', 'Bulunya halus seperti beludru. Suka makan wortel dan sayuran hijau.', 'pets/EIB7Bhw8DGBAbLNAZ02YUsSZOTBWz0cfar0j6Pmf.jpg', 'Tersedia', 0, 'Shelter PawHome', NULL, NULL, 0, 0, '2026-12-04 08:22:39', '2026-12-07 20:29:21'),
(26, 3, 'Candy', 'cotton', 'Dutch', '1 tahun', 'Jantan', 'Tidak diperlukan', 'Kelinci berpola dua warna yang aktif melompat di pagi hari.', 'pets/V9OU7jUorUyK0tMPWUrCkuDdj18Aj2RBily5Pql7.jpg', 'Tersedia', 0, 'Shelter PawHome', NULL, NULL, 0, 0, '2026-12-04 08:22:39', '2026-12-07 20:30:34'),
(29, 4, 'Kiko', 'kiko', 'Lovebird', '1 tahun', 'Jantan', 'Tidak diperlukan', 'Burung lovebird yang rajin berkicau dan mulai jinak dengan tangan.', 'pets/8o0BRspHOd7A9r1IIkBa39bqbQsGPtowQO0qgX94.jpg', 'Sudah Diadopsi', 0, 'Shelter PawHome', NULL, NULL, 0, 0, '2026-12-04 08:22:39', '2026-12-07 20:23:27'),
(30, 4, 'Yujin', 'mimi', 'Lovebird', '8 bulan', 'Betina', 'Tidak diperlukan', 'Berwarna hijau cerah dan suka bertengger di bahu.', 'pets/ni2h4zcI8d3aWVSJVIuXsQIE2Te4cijwnBXEiOcH.jpg', 'Tersedia', 0, 'Shelter PawHome', NULL, NULL, 0, 0, '2026-12-04 08:22:39', '2026-12-08 09:01:34'),
(31, 4, 'Cuwi', 'kenzo', 'Kenari', '2 tahun', 'Jantan', 'Tidak diperlukan', 'Kicauannya merdu setiap pagi. Perlu sangkar yang luas dan bersih.', 'pets/W2Z4SjHZsfRLFshcPx2ozwfw0xT960bhAlEPKt4R.jpg', 'Tersedia', 0, 'Shelter PawHome', NULL, NULL, 0, 0, '2026-12-04 08:22:39', '2026-12-07 20:26:44'),
(32, 4, 'Elsa', 'pipi', 'Parkit', '6 bulan', 'Betina', 'Tidak diperlukan', 'Parkit kecil yang ceria dan mudah beradaptasi dengan lingkungan baru.', 'pets/gsqbqUFIKpXu8u7CbD6ZRHIdHoNN0WlwJc87tdnB.jpg', 'Tersedia', 0, 'Shelter PawHome', NULL, NULL, 0, 1, '2026-12-04 08:22:39', '2026-12-07 20:27:07'),
(33, 5, 'Hammy', 'hammy', 'Syrian', '4 bulan', 'Jantan', 'Tidak diperlukan', 'Hamster berukuran besar yang aktif berlari di roda saat malam hari.', 'pets/yRjTZzc8nvmsJRoaGQIm9MUCPErO0GxAcJgCLHME.jpg', 'Sudah Diadopsi', 0, 'Shelter PawHome', NULL, NULL, 0, 0, '2026-12-04 08:22:39', '2026-12-08 09:00:46'),
(34, 5, 'Kyungmin', 'nugget', 'Winter White', '5 bulan', 'Betina', 'Tidak diperlukan', 'Bulunya putih keabu-abuan dan bersikap tenang saat dipegang.', 'pets/3dEZhZdog9FXLw9ZOlyPLx6XBr6q6FLhYq17fihd.webp', 'Tersedia', 0, 'Shelter PawHome', NULL, NULL, 0, 0, '2026-12-04 08:22:39', '2026-12-08 09:17:22'),
(35, 5, 'Hann', 'oreo', 'Campbell', '3 bulan', 'Jantan', 'Tidak diperlukan', 'Berwarna hitam putih dan gesit. Perlu kandang dengan tempat bersembunyi.', 'pets/o4WThbj1tFxZHos8BDRhfipIvQIdIUODjzfbZfrQ.jpg', 'Tersedia', 0, 'Shelter PawHome', NULL, NULL, 0, 0, '2026-12-04 08:22:39', '2026-12-08 09:15:50'),
(36, 5, 'Woonhak', 'tofu', 'Roborovski', '6 bulan', 'Betina', 'Tidak diperlukan', 'Hamster paling kecil dan sangat cepat. Lebih cocok diamati daripada digendong.', 'pets/GpWAcVFPCzMLByGYlojy5UHnfcgkOGyVdwE2zFM5.jpg', 'Tersedia', 0, 'Shelter PawHome', NULL, NULL, 0, 0, '2026-12-04 08:22:39', '2026-12-08 09:18:43'),
(37, 1, 'Sohee', 'garfield', 'Domestik Oranye', '5 tahun', 'Jantan', 'Lengkap', 'Kucing dewasa yang tenang, suka makan, dan senang bersantai di sofa.', 'pets/Q14nGZfwmT2Ki6AcxMZLnlEugBJA6fQES7nsp2OQ.jpg', 'Sudah Diadopsi', 0, 'Shelter PawHome', NULL, NULL, 2, 0, '2026-12-07 20:03:02', '2026-12-08 09:02:13'),
(38, 3, 'Yubibi', 'bunbun', 'Anggora', '8 bulan', 'Betina', 'Tidak diperlukan', 'Berbulu lebat dan perlu disisir seminggu dua kali.', 'pets/w2CmFTclMI3QyzAACyEmOrNaRGYJ3NKSt66DdHNa.jpg', 'Tersedia', 0, 'Shelter PawHome', NULL, NULL, 0, 0, '2026-12-07 20:03:02', '2026-12-07 20:28:05'),
(39, 1, 'Shota', 'wonbin-803', 'Netherland Dwarf', '1 tahun', 'Jantan', 'Vaksin 2 dari 3', 'imup menggemaskan baik suka menyalim', 'pets/RG6m6QO60LC89VN6JAzF7sm2jkn2roOllROFeB8S.jpg', 'Sudah Diadopsi', 0, 'Shelter PawHome', NULL, NULL, 8, 0, '2026-12-07 20:25:22', '2026-12-08 13:31:10'),
(40, 1, 'daotok', 'daotok-530', 'anngora', '1 bulan', 'Betina', 'Tidak diperlukan', 'sangat lincah berenang di air yang banyak', 'pets/uoKu8KlVl0wFIHolbqKvhVGOMAIBJ9tXW22oHbFf.jpg', 'Tersedia', 0, 'Shelter PawHome', NULL, NULL, 5, 1, '2026-12-07 22:22:39', '2026-12-08 13:28:46'),
(41, 1, 'gisel', 'gisel-990', 'yubibi', '1 bulan', 'Jantan', 'Lengkap', 'sehat bugar aktif', 'pets/2vyFu4TVDY1F2QlggGo68CoB5ugRkK5WRusoVIA0.jpg', 'Tersedia', 0, 'Shelter PawHome', NULL, NULL, 1, 0, '2026-12-07 22:23:56', '2026-12-08 08:58:46');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'web', '2026-12-04 08:22:34', '2026-12-04 08:22:34'),
(2, 'adopter', 'web', '2026-12-04 08:22:34', '2026-12-04 08:22:34'),
(3, 'user', 'web', '2026-12-04 09:24:42', '2026-12-04 09:24:42');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(4, 2);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('CQSP0cJF5tbQM58doQvOWeutDYu5Y99ViyRNclE7', 24, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiSTFBMXY1MWdHSGRUNGVYRUo5T1dXV0tMM3RmQ2JaMFpueDJXZGNtdCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MjQ7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6IjE0YzczYzA3YzliNzhmZDViNjQ3MTAxMjllMjlhMjM2ZGYzMTU2ZmRkMWRjNTJlOGQ2NTRlOTM3NjU3YzdhMTIiO30=', 1796740826);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(25) DEFAULT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `housing_type` varchar(100) DEFAULT NULL,
  `pet_experience` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `ktp_image` varchar(255) DEFAULT NULL,
  `is_verified_adopter` tinyint(1) NOT NULL DEFAULT 0,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `nik`, `occupation`, `housing_type`, `pet_experience`, `address`, `avatar`, `ktp_image`, `is_verified_adopter`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin PawHome', 'admin@pawhome.test', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$VpmdFk2bqn4Pl9dH3YsiUuD/e6fhTpVRRkk6OBHvru3jiMKWnJbwW', NULL, '2026-12-04 08:22:34', '2026-12-04 08:22:34'),
(2, 'Rina Mandagi', 'rina@pawhome.test', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$YdzSB3PfXkfzCKCp6CxvDuowQZrlxPuq55HR99SXwKX3w0lP4yuiO', NULL, '2026-12-04 08:22:35', '2026-12-04 08:22:35'),
(3, 'Dimas Pratama', 'dimas@pawhome.test', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$uXbLYy4cEKlSAhU5kgk27OKhl0AEI2SQSylygeBUlnSvsuR6J1Vx.', NULL, '2026-12-04 08:22:35', '2026-12-04 08:22:35'),
(4, 'Sinta Wowor', 'sinta@pawhome.test', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$FVzpK5SFDLOsWVBE5qDTU.88Q7Ts6MJwecxrdpcyIfiS2EIA.dqBu', NULL, '2026-12-04 08:22:35', '2026-12-04 08:22:35'),
(5, 'Kevin Lumentut', 'kevin@pawhome.test', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$oRG02booVtwa0JzvMxCzlutwAfiXOE0ksHUAik2LcEdfz3GkysiJG', NULL, '2026-12-04 08:22:36', '2026-12-04 08:22:36'),
(6, 'Putri Rumengan', 'putri@pawhome.test', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$ODlTurvrelN6XpFPrCmKDevTgcytSss5EI1zhOAAxrJ5HYRwYMcY6', NULL, '2026-12-04 08:22:36', '2026-12-04 08:22:36'),
(7, 'Andre Tumbelaka', 'andre@pawhome.test', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$R8iwLYI46jhk/z/IPmRTw.1wnOrbNFkr/f3EuvPFcLnH6Uu5zhXFa', NULL, '2026-12-04 08:22:37', '2026-12-04 08:22:37'),
(8, 'Maya Kalalo', 'maya@pawhome.test', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$BWCYUdZ0EuHS/IvP4NEwfe6pADz0SrLXbVAhHy9s.i5uHmaLre12i', NULL, '2026-12-04 08:22:37', '2026-12-04 08:22:37'),
(9, 'Fajar Ramadhan', 'fajar@pawhome.test', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$TkJn0vB4D8GuKrBMwQ/ugex3AGw7D7wYzYeaB/ikv2891LiK757Ai', NULL, '2026-12-04 08:22:37', '2026-12-04 08:22:37'),
(10, 'intan', 'lolichanluv@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$aUPyEQ6yDrtyd5Krxq70G.pLPlnd1Omj8yHke4l0y8avcrKAe5g0O', NULL, '2026-12-04 09:24:42', '2026-12-04 09:24:42'),
(11, 'Admin PawHome', 'admin@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$oI19OcPjR0baz4k8yJxfaeb7dG5r0OhNnVe8jO3TRsDO8BwyHsXGi', NULL, '2026-12-04 13:50:34', '2026-12-07 20:02:57'),
(12, 'Rina', 'rina@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$Wd9QRWHwR9Kol7Rp/5VpG.3b9CMk0Z/Nkf0dz1A5U1hEnV.7OuNC6', NULL, '2026-12-04 13:50:34', '2026-12-07 20:02:57'),
(13, 'Intan Loli', 'user@pawhome.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$IatTpnhSsxwH/1Dxs4KsyO8FQ4KsL5mvz3RPVznXIcWiBYceVEvSi', NULL, '2026-12-04 13:50:35', '2026-12-07 20:02:58'),
(14, 'Elicia', 'elicia@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$.PgBU0CwI3hRH4.foqRvl.7gr6FpF.RXfgOoR9.J9KiwK8H6iZB3S', NULL, '2026-12-04 13:50:35', '2026-12-07 20:02:58'),
(15, 'Sinta Tumbo', 'sinta@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$iZhyfPGaoLOj2o2fs8Hsi.qQxb3JbsuqBTl83RZW4o31HE4gvZLvO', NULL, '2026-12-04 13:50:35', '2026-12-07 20:02:59'),
(16, 'Kevin Sambo', 'kevin@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$ufovMhaH9gvbIoO.Q/XADOmUgLzUlPxdNw69TQQ9rodofWak.mG0m', NULL, '2026-12-04 13:50:36', '2026-12-07 20:02:59'),
(17, 'Intan Jelita', 'intan@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$CcYUcpwxiMCuCbErqDkm8eEwovlYiM8m8QhHOcfqoUmBJTOixNpvO', NULL, '2026-12-04 13:50:36', '2026-12-07 20:02:59'),
(18, 'Andre Datuela', 'andre@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$MBZuPFdia.1q.znhRbqqT.svoO71gx4THoaCvVqCr6qfI6YWS5DCa', NULL, '2026-12-04 13:50:37', '2026-12-07 20:03:00'),
(19, 'Selmi Sagita', 'selmi@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$2MN2AAJw3.D0e44snuBDdeJP67xQZWoZVCmlRCQCo2vrkvnvFu4z6', NULL, '2026-12-04 13:50:39', '2026-12-07 20:03:00'),
(20, 'Adelia Anggel', 'adelia@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$0wQrrA28d3JHv30d1ZiZmO/ehZurknqn.Jsc5hV7w18b/z6QjkLNO', NULL, '2026-12-04 13:50:39', '2026-12-07 20:03:01'),
(21, 'jeli', 'jelita@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$YnVnqXRKHrcduDNm3/pnKu49cjNX5XC.qV42DPo2mTnhhBawzrrre', NULL, '2026-12-06 12:28:24', '2026-12-06 12:28:24'),
(22, 'Jelita', 'jeli@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '$2y$12$pToX379h0istcFfLBFK98uBxRLFDiY9sbTKyAQkDPhyEbNUQsso.u', NULL, '2026-12-07 20:07:56', '2026-12-07 20:07:56'),
(23, 'Felix', 'felix@gmail.com', '082347329196', NULL, 'karyawan swasta', 'Rumah Pribadi (Berpagar / Aman)', 'Pernah Merawat Hewan Keluarga', 'perum kecamatan minahasa selatan', 'profiles/fzzO9TrQR4bzeLcpJPRmvfr9tYQoBD7UNQrbqnwJ.jpg', NULL, 1, NULL, '$2y$12$fa5GPGlO8HiT.cBiCsfx6enqXDN5TbGfv5qDdxZtceOYstlc/eXVe', NULL, '2026-12-07 22:13:20', '2026-12-07 22:17:02'),
(24, 'Intan', 'intanjelitaloli07@gmail.com', '082347329196', NULL, 'karyawan swasta', 'Rumah Pribadi (Berpagar / Aman)', 'Sudah Berpengalaman (Pernah / Sedang Memelihara)', 'perum', 'profiles/mULSlRJLclsK0k28cXlg4PMM8eXvJbUuTnAZaccY.jpg', NULL, 1, NULL, '$2y$12$bduW.cuGc1FASOw57Q9WCuREby7OtUPB.FNT2.hn.yHUe5nlQ.Pl2', NULL, '2026-12-08 09:20:18', '2026-12-08 13:27:30');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adoptions`
--
ALTER TABLE `adoptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `adoptions_adoption_code_unique` (`adoption_code`),
  ADD KEY `adoptions_user_id_foreign` (`user_id`),
  ADD KEY `adoptions_pet_id_foreign` (`pet_id`);

--
-- Indexes for table `adoption_updates`
--
ALTER TABLE `adoption_updates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `adoption_updates_adoption_id_foreign` (`adoption_id`),
  ADD KEY `adoption_updates_user_id_foreign` (`user_id`),
  ADD KEY `adoption_updates_pet_id_foreign` (`pet_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `favorites_user_id_pet_id_unique` (`user_id`,`pet_id`),
  ADD KEY `favorites_pet_id_foreign` (`pet_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `pets`
--
ALTER TABLE `pets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pets_slug_unique` (`slug`),
  ADD KEY `pets_category_id_foreign` (`category_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adoptions`
--
ALTER TABLE `adoptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `adoption_updates`
--
ALTER TABLE `adoption_updates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pets`
--
ALTER TABLE `pets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `adoptions`
--
ALTER TABLE `adoptions`
  ADD CONSTRAINT `adoptions_pet_id_foreign` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `adoptions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `adoption_updates`
--
ALTER TABLE `adoption_updates`
  ADD CONSTRAINT `adoption_updates_adoption_id_foreign` FOREIGN KEY (`adoption_id`) REFERENCES `adoptions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `adoption_updates_pet_id_foreign` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `adoption_updates_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_pet_id_foreign` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pets`
--
ALTER TABLE `pets`
  ADD CONSTRAINT `pets_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
