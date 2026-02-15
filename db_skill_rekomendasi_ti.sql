-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 12, 2026 at 03:39 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_skill_rekomendasi_ti`
--

-- --------------------------------------------------------

--
-- Table structure for table `assessment`
--

CREATE TABLE `assessment` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `skill_id` int(11) DEFAULT NULL,
  `skor` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assessment`
--

INSERT INTO `assessment` (`id`, `user_id`, `skill_id`, `skor`) VALUES
(4, 2, 1, 90),
(5, 2, 2, 85),
(6, 2, 3, 70),
(30, 5, 4, 100),
(31, 5, 2, 0),
(32, 5, 12, 0),
(33, 5, 6, 100),
(34, 5, 7, 100),
(69, 3, 4, 100),
(70, 3, 2, 25),
(71, 3, 12, 25),
(72, 3, 1, 100),
(73, 3, 3, 25),
(74, 3, 5, 25),
(75, 3, 6, 100),
(76, 3, 7, 50),
(77, 3, 8, 100),
(78, 3, 9, 75),
(79, 3, 10, 25),
(80, 3, 11, 25),
(181, 6, 4, 100),
(182, 1, 1, 100),
(183, 1, 2, 40);

-- --------------------------------------------------------

--
-- Table structure for table `assessment_answers`
--

CREATE TABLE `assessment_answers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `skill_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `user_answer` enum('a','b','c','d') NOT NULL,
  `is_correct` tinyint(1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assessment_answers`
--

INSERT INTO `assessment_answers` (`id`, `user_id`, `skill_id`, `question_id`, `user_answer`, `is_correct`, `created_at`) VALUES
(7, 6, 4, 2, 'b', 1, '2026-02-11 08:58:15'),
(8, 6, 4, 1, 'a', 1, '2026-02-11 08:58:15'),
(9, 6, 4, 3, 'b', 1, '2026-02-11 08:58:15'),
(10, 1, 1, 3, 'a', 1, '2026-02-12 01:08:03'),
(11, 1, 1, 2, 'a', 1, '2026-02-12 01:08:03'),
(12, 1, 1, 5, 'a', 1, '2026-02-12 01:08:03'),
(13, 1, 1, 4, 'a', 1, '2026-02-12 01:08:03'),
(14, 1, 1, 1, 'a', 1, '2026-02-12 01:08:03'),
(15, 1, 2, 8, 'a', 1, '2026-02-12 01:08:38'),
(16, 1, 2, 6, 'c', 0, '2026-02-12 01:08:38'),
(17, 1, 2, 10, 'a', 1, '2026-02-12 01:08:38'),
(18, 1, 2, 9, 'd', 0, '2026-02-12 01:08:38'),
(19, 1, 2, 7, 'b', 0, '2026-02-12 01:08:38');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa_profile`
--

CREATE TABLE `mahasiswa_profile` (
  `user_id` int(11) NOT NULL,
  `ipk` decimal(3,2) DEFAULT NULL,
  `semester` int(11) DEFAULT NULL,
  `minat` enum('Web','Data','Mobile','AI','Cyber','Game','DevOps') DEFAULT NULL,
  `target_karir` enum('Web Developer','Data Scientist','Mobile Developer','AI Engineer','Cyber Security','Full Stack Developer','Frontend Developer','Backend Developer','DevOps Engineer') DEFAULT NULL,
  `gaya_belajar` enum('Visual','Auditory','Kinesthetic') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa_profile`
--

INSERT INTO `mahasiswa_profile` (`user_id`, `ipk`, `semester`, `minat`, `target_karir`, `gaya_belajar`) VALUES
(1, 3.75, 5, 'Mobile', 'Mobile Developer', 'Visual'),
(2, 3.60, 5, 'Web', 'Web Developer', 'Kinesthetic'),
(3, 3.40, 6, 'Mobile', 'Mobile Developer', 'Auditory');

-- --------------------------------------------------------

--
-- Table structure for table `rekomendasi`
--

CREATE TABLE `rekomendasi` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `skill_id` int(11) DEFAULT NULL,
  `skor_rekomendasi` decimal(5,2) DEFAULT NULL,
  `alasan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rekomendasi`
--

INSERT INTO `rekomendasi` (`id`, `user_id`, `skill_id`, `skor_rekomendasi`, `alasan`, `created_at`) VALUES
(107, 3, 8, 50.00, 'Keahlian Anda di <b>Problem Solving</b> sudah sangat baik. Sebagai calon <b>Mobile Developer</b>, kami menyarankan Anda untuk tetap mengasah skill ini melalui case study yang lebih kompleks.', '2026-02-05 04:11:57'),
(108, 3, 9, 62.50, 'Keahlian Anda di <b>Cloud Computing</b> sudah sangat baik. Sebagai calon <b>Mobile Developer</b>, kami menyarankan Anda untuk tetap mengasah skill ini melalui case study yang lebih kompleks.', '2026-02-05 04:11:57'),
(109, 3, 11, 87.50, 'Skill <b>Mobile App Development</b> adalah kompetensi inti untuk menjadi seorang <b>Mobile Developer</b>. Saat ini penguasaan Anda masih di level dasar. Kami sangat merekomendasikan Anda untuk fokus mempelajari fundamental skill ini terlebih dahulu.', '2026-02-05 04:11:57'),
(110, 3, 2, 87.50, 'Skill <b>JavaScript</b> adalah kompetensi inti untuk menjadi seorang <b>Mobile Developer</b>. Saat ini penguasaan Anda masih di level dasar. Kami sangat merekomendasikan Anda untuk fokus mempelajari fundamental skill ini terlebih dahulu.', '2026-02-05 04:11:57'),
(145, 6, 9, 100.00, 'Skill <b>Cloud Computing</b> adalah kompetensi inti untuk menjadi seorang <b>Web Developer</b>. Saat ini penguasaan Anda masih di level dasar. Kami sangat merekomendasikan Anda untuk fokus mempelajari fundamental skill ini terlebih dahulu.', '2026-02-11 08:58:15'),
(146, 6, 12, 100.00, 'Skill <b>Java Programming</b> adalah kompetensi inti untuk menjadi seorang <b>Web Developer</b>. Saat ini penguasaan Anda masih di level dasar. Kami sangat merekomendasikan Anda untuk fokus mempelajari fundamental skill ini terlebih dahulu.', '2026-02-11 08:58:15'),
(147, 6, 3, 100.00, 'Skill <b>Laravel</b> adalah kompetensi inti untuk menjadi seorang <b>Web Developer</b>. Saat ini penguasaan Anda masih di level dasar. Kami sangat merekomendasikan Anda untuk fokus mempelajari fundamental skill ini terlebih dahulu.', '2026-02-11 08:58:15'),
(148, 6, 2, 100.00, 'Skill <b>JavaScript</b> adalah kompetensi inti untuk menjadi seorang <b>Web Developer</b>. Saat ini penguasaan Anda masih di level dasar. Kami sangat merekomendasikan Anda untuk fokus mempelajari fundamental skill ini terlebih dahulu.', '2026-02-11 08:58:15'),
(149, 6, 1, 100.00, 'Skill <b>HTML & CSS</b> adalah kompetensi inti untuk menjadi seorang <b>Web Developer</b>. Saat ini penguasaan Anda masih di level dasar. Kami sangat merekomendasikan Anda untuk fokus mempelajari fundamental skill ini terlebih dahulu.', '2026-02-11 08:58:15'),
(152, 1, 5, 100.00, 'Skill <b>Internet of Things (IoT)</b> adalah kompetensi inti untuk menjadi seorang <b>Mobile Developer</b>. Saat ini penguasaan Anda masih di level <b>Basic</b>. Kami memprioritaskan ini untuk segera Anda kembangkan agar memenuhi standar kompetensi.', '2026-02-12 01:08:38'),
(153, 1, 7, 100.00, 'Skill <b>Teknologi Digital Lainnya</b> adalah kompetensi inti untuk menjadi seorang <b>Mobile Developer</b>. Saat ini penguasaan Anda masih di level <b>Basic</b>. Kami memprioritaskan ini untuk segera Anda kembangkan agar memenuhi standar kompetensi.', '2026-02-12 01:08:38');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'site_name', 'Skill Rec', '2026-02-04 08:19:01'),
(2, 'footer_text', '© 2026 SkillPath AI — Sistem Rekomendasi Skill Mahasiswa TI', '2026-01-31 06:13:36'),
(3, 'maintenance_mode', 'off', '2026-01-31 06:13:36');

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` int(11) NOT NULL,
  `nama_skill` varchar(100) DEFAULT NULL,
  `kategori` enum('Hard','Soft','Emerging') DEFAULT NULL,
  `domain` enum('Web','Data','AI','Mobile','Cyber') DEFAULT NULL,
  `level` enum('Basic','Intermediate','Advanced') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `nama_skill`, `kategori`, `domain`, `level`) VALUES
(1, 'Artificial Intelligence (AI)', NULL, 'AI', NULL),
(2, 'Big Data Analytics', NULL, 'Data', NULL),
(3, 'Cybersecurity', NULL, 'Cyber', NULL),
(4, 'Robotics', NULL, 'AI', NULL),
(5, 'Internet of Things (IoT)', NULL, '', NULL),
(6, 'Cloud Computing', NULL, '', NULL),
(7, 'Teknologi Digital Lainnya', NULL, 'Web', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `skill_questions`
--

CREATE TABLE `skill_questions` (
  `id` int(11) NOT NULL,
  `skill_id` int(11) NOT NULL,
  `question_text` text NOT NULL,
  `option_a` varchar(255) NOT NULL,
  `option_b` varchar(255) NOT NULL,
  `option_c` varchar(255) NOT NULL,
  `option_d` varchar(255) NOT NULL,
  `correct_option` enum('a','b','c','d') NOT NULL,
  `difficulty` enum('basic','intermediate','expert') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skill_questions`
--

INSERT INTO `skill_questions` (`id`, `skill_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `difficulty`, `created_at`) VALUES
(1, 1, 'Apa yang menjadi fokus utama dari Artificial Intelligence?', 'Membuat mesin yang bisa berpikir seperti manusia', 'Membuat mesin yang lebih cepat dari manusia', 'Membuat mesin yang lebih kuat dari manusia', 'Membuat mesin yang bisa terbang', 'a', 'basic', '2026-02-12 01:06:08'),
(2, 1, 'Manakah yang merupakan cabang dari AI yang fokus pada pembelajaran data?', 'Machine Learning', 'Web Development', 'Graphic Design', 'Network Engineering', 'a', 'basic', '2026-02-12 01:06:08'),
(3, 1, 'Apa itu Neural Network dalam konteks AI?', 'Sistem komputer yang terinspirasi oleh otak manusia', 'Jaringan kabel telepon', 'Sistem keamanan data', 'Pusat data server', 'a', 'intermediate', '2026-02-12 01:06:08'),
(4, 1, 'Algoritma mana yang sering digunakan untuk klasifikasi gambar?', 'Convolutional Neural Network (CNN)', 'Linear Regression', 'Bubble Sort', 'Dijkstra Algorithm', 'a', 'expert', '2026-02-12 01:06:08'),
(5, 1, 'Apa peran \"Inference\" dalam AI?', 'Proses model memberikan prediksi berdasarkan data baru', 'Proses pengumpulan data', 'Proses penghapusan data', 'Proses pembuatan hardware', 'a', 'intermediate', '2026-02-12 01:06:08'),
(6, 2, 'Apa yang dimaksud dengan \"3V\" dalam Big Data?', 'Volume, Velocity, Variety', 'Value, Vision, Virtual', 'Vector, Valve, Voice', 'Version, View, Valid', 'a', 'basic', '2026-02-12 01:06:08'),
(7, 2, 'Teknologi mana yang populer untuk pemrosesan data terdistribusi?', 'Apache Hadoop', 'Microsoft Word', 'Adobe Photoshop', 'Winamp', 'a', 'basic', '2026-02-12 01:06:08'),
(8, 2, 'Apa kegunaan NoSQL dalam Big Data?', 'Menyimpan data tidak terstruktur', 'Membuat file PDF', 'Mengedit video', 'Menghitung rumus matematika', 'a', 'intermediate', '2026-02-12 01:06:08'),
(9, 2, 'Apa peran Apache Spark dalam ekosistem Big Data?', 'Pemrosesan data real-time dan in-memory', 'Penyimpanan data jangka panjang', 'Visualisasi data grafik', 'Sistem operasi server', 'a', 'expert', '2026-02-12 01:06:08'),
(10, 2, 'Apa kepanjangan dari ETL?', 'Extract, Transform, Load', 'Enter, Type, Log', 'Edit, Trace, List', 'Export, Transfer, Lab', 'a', 'intermediate', '2026-02-12 01:06:08'),
(11, 3, 'Apa tujuan utama dari Cybersecurity?', 'Melindungi sistem dan data dari serangan digital', 'Meningkatkan kecepatan internet', 'Memperbaiki hardware komputer', 'Membuat website yang indah', 'a', 'basic', '2026-02-12 01:06:08'),
(12, 3, 'Apa itu Malware?', 'Perangkat lunak berbahaya yang merusak sistem', 'Perangkat lunak gratis', 'Perangkat lunak pengolah kata', 'Perangkat lunak desain grafis', 'a', 'basic', '2026-02-12 01:06:08'),
(13, 3, 'Apa kepanjangan dari VPN?', 'Virtual Private Network', 'Very Private Number', 'Virtual Personal Node', 'Visual Protocol Network', 'a', 'intermediate', '2026-02-12 01:06:08'),
(14, 3, 'Apa itu SQL Injection?', 'Serangan dengan memasukkan kode SQL berbahaya ke input form', 'Cara mempercepat database', 'Metode backup data', 'Teknik desain database', 'a', 'expert', '2026-02-12 01:06:08'),
(15, 3, 'Apa peran enkripsi dalam Cybersecurity?', 'Mengubah data menjadi kode rahasia agar tidak bisa dibaca pihak lain', 'Menghapus data sampah', 'Meningkatkan resolusi layar', 'Mempercepat booting komputer', 'a', 'intermediate', '2026-02-12 01:06:08'),
(16, 4, 'Apa komponen utama yang bertindak sebagai \"otak\" pada robot?', 'Microcontroller / Controller', 'Roda', 'Baterai', 'Layar', 'a', 'basic', '2026-02-12 01:06:08'),
(17, 4, 'Apa fungsi sensor pada robot?', 'Menerima informasi dari lingkungan sekitar', 'Menghasilkan suara', 'Menggerakkan motor', 'Menyimpan energi', 'a', 'basic', '2026-02-12 01:06:08'),
(18, 4, 'Apa itu Actuator dalam robotika?', 'Komponen yang menghasilkan gerakan (seperti motor)', 'Komponen pengolah data', 'Komponen penyimpan data', 'Komponen pendeteksi cahaya', 'a', 'intermediate', '2026-02-12 01:06:08'),
(19, 4, 'Apa yang dimaksud dengan Kinematika dalam robotika?', 'Studi tentang gerakan robot tanpa memperhatikan gaya', 'Studi tentang berat robot', 'Studi tentang warna robot', 'Studi tentang harga robot', 'a', 'expert', '2026-02-12 01:06:08'),
(20, 4, 'Manakah yang merupakan bahasa pemrograman populer untuk robotika?', 'C++ / Python (ROS)', 'HTML', 'CSS', 'PHP', 'a', 'intermediate', '2026-02-12 01:06:08'),
(21, 5, 'Apa kepanjangan dari IoT?', 'Internet of Things', 'Internet of Technology', 'Internal of Traffic', 'Input of Things', 'a', 'basic', '2026-02-12 01:06:08'),
(22, 5, 'Komponen apa yang memungkinkan IoT terhubung ke internet?', 'Wi-Fi / Ethernet Module', 'Speaker', 'Keyboard', 'Mouse', 'a', 'basic', '2026-02-12 01:06:08'),
(23, 5, 'Apa contoh penerapan IoT di rumah tangga?', 'Smart Lamp yang bisa dikontrol via HP', 'Televisi tabung', 'Kulkas tanpa listrik', 'Sapu lidi', 'a', 'intermediate', '2026-02-12 01:06:08'),
(24, 5, 'Protokol komunikasi apa yang ringan dan sering digunakan di IoT?', 'MQTT', 'HTTP', 'FTP', 'SMTP', 'a', 'expert', '2026-02-12 01:06:08'),
(25, 5, 'Apa peran Cloud dalam ekosistem IoT?', 'Menyimpan dan menganalisis data dari sensor secara terpusat', 'Menjadi baterai cadangan', 'Menghilangkan kebutuhan sensor', 'Membuat hardware jadi dingin', 'a', 'intermediate', '2026-02-12 01:06:08'),
(26, 6, 'Apa keuntungan utama menggunakan Cloud Computing?', 'Akses data dari mana saja melalui internet', 'Tidak butuh akses internet', 'Harga komputer jadi lebih mahal', 'Mengurangi kapasitas penyimpanan', 'a', 'basic', '2026-02-12 01:06:08'),
(27, 6, 'Manakah contoh layanan Cloud Storage?', 'Google Drive', 'NotePad', 'Calculator', 'Paint', 'a', 'basic', '2026-02-12 01:06:08'),
(28, 6, 'Apa perbedaan IaaS dan SaaS?', 'IaaS adalah infrastruktur, SaaS adalah aplikasi siap pakai', 'Sama saja', 'IaaS hanya untuk game, SaaS untuk kantor', 'IaaS gratis, SaaS berbayar', 'a', 'intermediate', '2026-02-12 01:06:08'),
(29, 6, 'Apa itu Serverless Computing?', 'Menjalankan kode tanpa harus mengelola server fisik sendiri', 'Menjalankan komputer tanpa CPU', 'Menyimpan data di kertas', 'Menggunakan server milik sendiri terus menerus', 'a', 'expert', '2026-02-12 01:06:08'),
(30, 6, 'Layanan Cloud milik Microsoft disebut dengan...', 'Azure', 'AWS', 'GCP', 'DigitalOcean', 'a', 'intermediate', '2026-02-12 01:06:08'),
(31, 7, 'Apa itu Blockchain?', 'Buku besar digital terdesentralisasi yang mencatat transaksi', 'Rantai besi asli', 'Jenis mata uang baru', 'Software pengolah kata', 'a', 'basic', '2026-02-12 01:06:08'),
(32, 7, 'Apa tujuan dari Augmented Reality (AR)?', 'Menambahkan elemen digital ke dunia nyata', 'Membuat dunia nyata jadi gelap', 'Mengganti dunia nyata sepenuhnya', 'Merekam video saja', 'a', 'basic', '2026-02-12 01:06:08'),
(33, 7, 'Apa kepanjangan dari UI/UX?', 'User Interface / User Experience', 'User Internal / User Extra', 'Unity Interface / Unity Xtra', 'Unique Idea / Unique Xperience', 'a', 'intermediate', '2026-02-12 01:06:08'),
(34, 7, 'Apa itu Low-Code Development?', 'Membuat aplikasi dengan sedikit penulisan kode manual', 'Membuat kode yang sangat pendek', 'Menghapus kode program', 'Membuat hardware komputer', 'a', 'expert', '2026-02-12 01:06:08'),
(35, 7, 'Apa peran Virtual Reality (VR)?', 'Menciptakan simulasi lingkungan yang sepenuhnya baru secara digital', 'Memperbaiki layar monitor', 'Menghapus virus komputer', 'Meningkatkan kecepatan RAM', 'a', 'intermediate', '2026-02-12 01:06:08');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','mahasiswa','dosen','kaprodi','dekan') DEFAULT 'mahasiswa',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Ayu Rianti', 'ayu@umc.ac.id', '$2y$10$Um8A2fmiCnqjZL4PrA/WjOapnVGlA9r1N/.tGRecyQ6piRXFSHnSS', 'mahasiswa', '2026-01-28 07:21:24'),
(2, 'Naylah Tazkiyatul', 'naylah@umc.ac.id', '202cb962ac59075b964b07152d234b70', 'mahasiswa', '2026-01-28 07:21:24'),
(3, 'Andre Maulana', 'andre@umc.ac.id', '$2y$10$/vcelf7gsgm7jbhogArFfOYUYffLaE/ukDmhFkaEjzWQ2of8dhUyS', 'mahasiswa', '2026-01-28 07:21:24'),
(4, 'Admin Sistem', 'admin@umc.ac.id', '$2y$10$dP45pzMQG5TQ/V.F9BiCDef/7JXMaYTqqq5biMckA6G8YEmulbxsK', 'admin', '2026-01-28 07:21:24'),
(5, NULL, 'Lutunggawwbeibih@yahoo.com', '$2y$10$fyCgWP8zHgCvi2AM/mYs/uEfVW/0sSSRkrgGPZQyJBgzNnm16GJLa', 'mahasiswa', '2026-01-31 08:46:34'),
(6, NULL, 'paisjomok@gmail.com', '$2y$10$T2PLSLYajowN68vIIRCVlek61ZvluO/JGJCJPc.KqgNkV3Y24fI/m', 'mahasiswa', '2026-02-11 08:29:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assessment`
--
ALTER TABLE `assessment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `skill_id` (`skill_id`);

--
-- Indexes for table `assessment_answers`
--
ALTER TABLE `assessment_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `skill_id` (`skill_id`),
  ADD KEY `question_id` (`question_id`);

--
-- Indexes for table `mahasiswa_profile`
--
ALTER TABLE `mahasiswa_profile`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `rekomendasi`
--
ALTER TABLE `rekomendasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `skill_id` (`skill_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `skill_questions`
--
ALTER TABLE `skill_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `skill_id` (`skill_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `assessment`
--
ALTER TABLE `assessment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=184;

--
-- AUTO_INCREMENT for table `assessment_answers`
--
ALTER TABLE `assessment_answers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `rekomendasi`
--
ALTER TABLE `rekomendasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=154;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `skill_questions`
--
ALTER TABLE `skill_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `assessment`
--
ALTER TABLE `assessment`
  ADD CONSTRAINT `assessment_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assessment_ibfk_2` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `assessment_answers`
--
ALTER TABLE `assessment_answers`
  ADD CONSTRAINT `assessment_answers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assessment_answers_ibfk_2` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assessment_answers_ibfk_3` FOREIGN KEY (`question_id`) REFERENCES `skill_questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mahasiswa_profile`
--
ALTER TABLE `mahasiswa_profile`
  ADD CONSTRAINT `mahasiswa_profile_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rekomendasi`
--
ALTER TABLE `rekomendasi`
  ADD CONSTRAINT `rekomendasi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rekomendasi_ibfk_2` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `skill_questions`
--
ALTER TABLE `skill_questions`
  ADD CONSTRAINT `skill_questions_ibfk_1` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
