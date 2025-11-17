-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 17, 2025 at 02:14 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cv_suci`
--

-- --------------------------------------------------------

--
-- Table structure for table `biodata`
--

CREATE TABLE `biodata` (
  `id` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tempat_lahir` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_general_ci,
  `email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci,
  `foto` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `profesi` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tentang` text COLLATE utf8mb4_general_ci,
  `cta` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `biodata`
--

INSERT INTO `biodata` (`id`, `nama`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `email`, `no_hp`, `deskripsi`, `foto`, `profesi`, `tentang`, `cta`) VALUES
(1, 'Suci Oktavia Ramadhani', 'Sukabumi', '2004-10-21', 'Pelabuhan Ratu, Kabupaten Sukabumi', 'scioktaviaaa@gmail.com', '082125937773', 'Mahasiswa Teknik Informatika yang memiliki ketertarikan pada desain antarmuka yang bersih, pengalaman pengguna yang intuitif, dan pengembangan aplikasi web yang modern.', 'uciw.jpg', '', 'Saya adalah mahasiswa S1 Teknik Informatika semester 5 yang memiliki ketertarikan besar pada dunia teknologi dan pengembangan sistem. Selama masa studi, saya telah mempelajari berbagai konsep dasar seperti algoritma, struktur data, basis data, dan pemrograman berbasis objek. Saya senang memecahkan masalah secara logis, mencoba hal baru, serta mengembangkan project kecil untuk menambah pengalaman.\r\nSaya juga memiliki kemampuan bekerja dalam tim, berkomunikasi dengan baik, dan beradaptasi dengan cepat di lingkungan baru. Saya terus berusaha memperluas wawasan dan meningkatkan keterampilan agar dapat berkontribusi secara maksimal di dunia teknologi.', '\r\nSaya terbuka untuk diskusi, ide, atau peluang profesional. Jangan ragu untuk menghubungi saya.');

-- --------------------------------------------------------

--
-- Table structure for table `keahlian`
--

CREATE TABLE `keahlian` (
  `id` int NOT NULL,
  `nama_skill` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `level` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `urutan` int DEFAULT NULL,
  `persen` bigint DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `keahlian`
--

INSERT INTO `keahlian` (`id`, `nama_skill`, `level`, `urutan`, `persen`) VALUES
(1, 'HTML', 'Advanced', 1, 85),
(2, 'CSS', 'Advancaed', 2, 85),
(4, 'Figma', 'Intermediate', 4, 70),
(5, 'PHP', 'Intermediate', 5, 75);

-- --------------------------------------------------------

--
-- Table structure for table `keahlian_detail`
--

CREATE TABLE `keahlian_detail` (
  `id` int NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `nama_skill` varchar(100) NOT NULL,
  `level` varchar(50) DEFAULT NULL,
  `persen` int DEFAULT NULL,
  `deskripsi` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Dumping data for table `keahlian_detail`
--

INSERT INTO `keahlian_detail` (`id`, `kategori`, `nama_skill`, `level`, `persen`, `deskripsi`) VALUES
(1, 'Front-End Development', 'HTML', 'Advanced', 85, 'Menguasai semantic HTML untuk struktur web yang rapi.'),
(2, 'Front-End Development', 'CSS', 'Advanced', 85, 'Menggunakan Tailwind & Bootstrap untuk UI modern.'),
(3, 'Front-End Development', 'JavaScript', 'Intermediate', 70, 'Membuat komponen interaktif dan fungsi dinamis.'),
(4, 'Front-End Development', 'Figma', 'Intermediate', 75, 'Mendesain UI/UX aplikasi dan website.'),
(5, 'Back-End Development', 'PHP', 'Intermediate', 75, 'Membangun logic server dan sistem autentikasi.'),
(6, 'Back-End Development', 'CodeIgniter 4', 'Intermediate', 80, 'Membuat sistem CV Online dan CRUD.'),
(7, 'Back-End Development', 'REST API', 'Basic', 55, 'Membuat API sederhana untuk aplikasi kecil.'),
(8, 'Database', 'MySQL', 'Intermediate', 80, 'Merancang tabel, relasi, dan query CRUD.'),
(9, 'Mobile Development', 'Kotlin', 'Intermediate', 70, 'Mengembangkan aplikasi MyResep berbasis Android.'),
(10, 'Mobile Development', 'Room Database', 'Intermediate', 75, 'Implementasi penyimpanan lokal aplikasi Android.'),
(11, 'Tools & Workflow', 'Git & GitHub', 'Advancaed', 90, 'Version control untuk project kuliah & pribadi.'),
(12, 'Tools & Workflow', 'VS Code', 'Advanced', 85, 'Editor utama dalam pengembangan web.'),
(13, 'Tools & Workflow', 'Postman', 'Basic', 50, 'Testing API sederhana.');

-- --------------------------------------------------------

--
-- Table structure for table `pendidikan`
--

CREATE TABLE `pendidikan` (
  `id` int NOT NULL,
  `jenjang` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `instansi` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tahun_mulai` year DEFAULT NULL,
  `tahun_selesai` year DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_general_ci,
  `ipk` decimal(3,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendidikan`
--

INSERT INTO `pendidikan` (`id`, `jenjang`, `instansi`, `tahun_mulai`, `tahun_selesai`, `keterangan`, `ipk`) VALUES
(1, 'S1 Teknik Informatika', 'Universitas Muhammadiyah Sukabumi', 2023, 2027, 'Mengembangkan kemampuan pada bidang rekayasa perangkat lunak, desain antarmuka (UI/UX), serta pengembangan aplikasi berbasis web dan mobile.', '3.70'),
(2, ' IPA (Ilmu Pengetahuan Alam)', 'MAN 2 Sukabumi', 2020, 2023, 'Aktif dalam organisasi OSKA (OSIS & MPK).', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pendidikan_detail`
--

CREATE TABLE `pendidikan_detail` (
  `id` int NOT NULL,
  `jenjang` varchar(50) NOT NULL,
  `instansi` varchar(150) NOT NULL,
  `tahun_mulai` year DEFAULT NULL,
  `tahun_selesai` year DEFAULT NULL,
  `ipk` decimal(3,2) DEFAULT NULL,
  `keterangan` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Dumping data for table `pendidikan_detail`
--

INSERT INTO `pendidikan_detail` (`id`, `jenjang`, `instansi`, `tahun_mulai`, `tahun_selesai`, `ipk`, `keterangan`) VALUES
(1, 'TK', 'RA Alhidayah', 2010, 2011, NULL, 'Menempuh pendidikan dasar awal di RA Alhidayah.'),
(2, 'SD', 'SDN Loji', 2011, 2017, NULL, 'Aktif berpartisipasi dalam berbagai perlombaan akademik di tingkat sekolah dan kecamatan, termasuk calistung dan cerdas cermat.'),
(3, 'SMP', 'SMPN 1 Simpenan', 2017, 2020, NULL, 'Aktif dalam ekstrakurikuler basket dan paduan suara.'),
(4, 'SMA', 'MAN 2 Sukabumi', 2020, 2023, NULL, 'Aktif sebagai anggota OSKA (OSIS & MPK) dan mengikuti ekstrakurikuler paduan suara.'),
(5, 'Perguruan Tinggi', 'Universitas Muhammadiyah Sukabumi — S1 Teknik Informatika', 2023, 2027, '3.70', 'Mengembangkan kemampuan pada bidang rekayasa perangkat lunak, desain antarmuka (UI/UX), serta pengembangan aplikasi berbasis web dan mobile. Aktif mengikuti kegiatan HMIF (Himpunan Mahasiswa Informatika).');

-- --------------------------------------------------------

--
-- Table structure for table `pengalaman`
--

CREATE TABLE `pengalaman` (
  `id` int NOT NULL,
  `judul` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `posisi` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tempat` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tahun` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengalaman`
--

INSERT INTO `pengalaman` (`id`, `judul`, `posisi`, `tempat`, `tahun`, `deskripsi`) VALUES
(1, 'MOTIF (Masa Orientasi Teknik Informatika)', 'Divisi Kesehatan', 'Universitas Muhammadiyah Sukabumi', '2023', 'Menjadi panitia bidang kesehatan selama kegiatan orientasi mahasiswa baru.'),
(3, 'OSKA (OSIS & MPK)', 'Anggota MPK', 'MAN 2 Sukabumi', '2021–2022', 'Berperan aktif sebagai anggota MPK dalam pengawasan dan pengembangan program kerja sekolah.');

-- --------------------------------------------------------

--
-- Table structure for table `pengalaman_detail`
--

CREATE TABLE `pengalaman_detail` (
  `id` int NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `nama_kegiatan` varchar(150) DEFAULT NULL,
  `peran` varchar(100) DEFAULT NULL,
  `tahun_mulai` year DEFAULT NULL,
  `tahun_selesai` year DEFAULT NULL,
  `deskripsi` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Dumping data for table `pengalaman_detail`
--

INSERT INTO `pengalaman_detail` (`id`, `kategori`, `nama_kegiatan`, `peran`, `tahun_mulai`, `tahun_selesai`, `deskripsi`) VALUES
(1, 'Organisasi', 'HARTIK(Hari Teknik Informatika)', 'Divisi Kesehatan', 2024, 2024, 'Bertanggung jawab memantau kesehatan peserta, menyiapkan P3K, serta memberikan pertolongan pertama selama kegiatan berlangsung. Berkoordinasi dengan divisi keamanan dan acara untuk menjaga keselamatan seluruh peserta.'),
(2, 'Organisasi', 'MOTIF (Masa Orientasi Teknik Informatika)', 'Divisi Kesehatan', 2025, 2025, 'Mengawasi kondisi fisik mahasiswa baru selama kegiatan orientasi. Memberikan pertolongan pertama dan mendampingi peserta ketika aktivitas outdoor seperti trekking.'),
(3, 'Organisasi', 'OSKA — OSIS dan MPK', 'Anggota Aktif', 2021, 2022, 'Berpartisipasi dalam organisasi sekolah, mengikuti rapat, membantu pelaksanaan kegiatan internal, dan mendukung berbagai program kerja OSIS serta MPK.'),
(4, 'Proyek', 'MyResep — Aplikasi CRUD Resep Makanan (Android)', 'Android Developer', 2025, 2025, 'Membangun aplikasi Android CRUD menggunakan Kotlin dan Room Database. Fitur meliputi tambah resep, edit, hapus, unggah gambar, serta halaman detail resep dengan UI modern.'),
(5, 'Proyek', 'Sistem Informasi Manajemen Kosan', 'Fullstack Developer', 2025, 2025, 'Mengembangkan sistem web manajemen kosan yang mencakup CRUD data penghuni, pembayaran, dan laporan. Dibuat menggunakan PHP, HTML, CSS, dan MySQL.');

-- --------------------------------------------------------

--
-- Table structure for table `portofolio`
--

CREATE TABLE `portofolio` (
  `id` int NOT NULL,
  `judul` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tech` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tahun` year DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci,
  `link` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `portofolio`
--

INSERT INTO `portofolio` (`id`, `judul`, `tech`, `tahun`, `deskripsi`, `link`, `gambar`) VALUES
(1, 'MyResep (Aplikasi CRUD Resep)', 'Kotlin, Android', 2025, 'Aplikasi CRUD resep makanan dengan fitur tambah, edit, hapus, dan lihat detail resep menggunakan Kotlin.', 'https://github.com/SuciOktavia02/myresep.git', 'myresep.jpg'),
(2, 'BMI Calculator Web', 'HTML, JavaScript', 2024, 'Aplikasi web sederhana untuk menghitung Body Mass Index (BMI) dengan tampilan responsif.', 'https://github.com/SuciOktavia02/BMI.git', 'cbmi.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `biodata`
--
ALTER TABLE `biodata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `keahlian`
--
ALTER TABLE `keahlian`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `keahlian_detail`
--
ALTER TABLE `keahlian_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pendidikan_detail`
--
ALTER TABLE `pendidikan_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengalaman_detail`
--
ALTER TABLE `pengalaman_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `portofolio`
--
ALTER TABLE `portofolio`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `biodata`
--
ALTER TABLE `biodata`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `keahlian`
--
ALTER TABLE `keahlian`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `keahlian_detail`
--
ALTER TABLE `keahlian_detail`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `pendidikan`
--
ALTER TABLE `pendidikan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pendidikan_detail`
--
ALTER TABLE `pendidikan_detail`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pengalaman`
--
ALTER TABLE `pengalaman`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pengalaman_detail`
--
ALTER TABLE `pengalaman_detail`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `portofolio`
--
ALTER TABLE `portofolio`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
