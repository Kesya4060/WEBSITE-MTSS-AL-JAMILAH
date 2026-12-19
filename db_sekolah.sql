-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2026 at 05:05 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_sekolah`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi_guru`
--

CREATE TABLE `absensi_guru` (
  `id_absensi` int(11) NOT NULL,
  `nama_guru` varchar(150) NOT NULL,
  `mata_pelajaran` varchar(150) NOT NULL,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL,
  `jenis_absensi` enum('Masuk','Pulang') NOT NULL,
  `foto` varchar(255) NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `status` varchar(30) DEFAULT 'Hadir',
  `waktu_dibuat` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absensi_guru`
--

INSERT INTO `absensi_guru` (`id_absensi`, `nama_guru`, `mata_pelajaran`, `tanggal`, `jam`, `jenis_absensi`, `foto`, `latitude`, `longitude`, `status`, `waktu_dibuat`) VALUES
(1, 'KESYA SORAYA', 'TEKNIK INFORMATIKA', '2026-12-19', '16:08:30', 'Masuk', 'images/absensi/absensi_34f08b55c86b1fac0be5fdca.jpg', 3.87037187, 98.32947770, 'Hadir', '2026-12-19 15:08:30'),
(2, 'SURAHMAN S.Pdi', 'SEJARAH KEBUDAYAAN ISLAM', '2026-12-19', '16:21:00', 'Masuk', 'images/absensi/absensi_69cea8f40e639d6296c521ca.jpg', 3.87037187, 98.32947770, 'Hadir', '2026-12-19 15:21:00');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama_admin` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama_admin`, `username`, `password`) VALUES
(1, 'Kesya Soraya', 'key', 'keys123'),
(2, 'Syafrizal', 'admin321', '12345'),
(3, 'EDY KURNIAWAN S.Pd', 'admin456', 'Jamilah!23');

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id_berita` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `tanggal_dibuat` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id_berita`, `judul`, `tanggal`, `isi`, `gambar`, `tanggal_dibuat`) VALUES
(1, 'Yayasan Husin Al-Jamilah Mengadakan Kegiatan Khitanan Massal', '2026-06-13', 'Pada hari Sabtu, 13 Juni 2026, Yayasan Husin Al-Jamilah kembali menunjukkan kepeduliannya terhadap masyarakat dengan sukses mengadakan kegiatan Khitanan Massal yang berlangsung dengan sangat lancar, tertib, dan penuh kehangatan, dimana kegiatan tersebut diikuti oleh puluhan anak dari masyarakat sekitar yang didampingi langsung oleh orang tua mereka, serta mendapat dukungan penuh dari berbagai pihak, mulai dari panitia yayasan, tenaga medis yang profesional dan berpengalaman, para donatur, hingga tokoh masyarakat dan perangkat desa yang turut hadir untuk memberikan semangat dan doa, sehingga kegiatan ini tidak hanya meringankan beban ekonomi keluarga, tetapi juga menjadi bentuk nyata dari kepedulian sosial, kebersamaan, dan rasa kekeluargaan yang selama ini selalu dijaga dan ditumbuhkan di lingkungan Yayasan Husin Al-Jamilah.', 'images/khitanan2.jpeg', '2026-12-18 08:05:41'),
(2, 'Memperingati 10 Muharram 1448 Hijriah', '2026-06-22', 'Pada hari Senin, 22 Juni 2026, keluarga besar Yayasan Husin Al-Jamilah dengan penuh khidmat dan kebersamaan memperingati 10 Muharram 1448 Hijriah melalui sebuah kegiatan yang berlangsung dengan sangat lancar, meriah, dan menyenangkan, dimana seluruh siswa, guru, orang tua, serta masyarakat sekitar berkumpul menjadi satu untuk membuat bubur asyura secara bersama-sama, mulai dari menyiapkan bahan-bahan, memasak di tungku besar dengan api kayu, hingga membagikannya kepada seluruh warga yang hadir, sehingga momen tersebut tidak hanya menjadi ajang untuk mengenang peristiwa bersejarah di bulan Muharram, tetapi juga menjadi sarana untuk mempererat tali silaturahmi, menumbuhkan rasa gotong royong, serta mengajarkan kepada para siswa tentang pentingnya berbagi, kebersamaan, dan kepedulian terhadap sesama.', 'images/suro.jpeg', '2026-12-18 08:05:41'),
(3, 'Sistem Penerimaan Murid Baru', '2026-05-20', 'Halo Sobat Pendidikan! Bersiaplah, karena kabar gembira telah datang untuk kalian semua, dimana Sistem Penerimaan Murid Baru (SPMB) MTs Al-Jamilah Tahun Ajaran 2026/2027 telah resmi dibuka, sehingga bagi kalian yang ingin melanjutkan pendidikan ke jenjang yang lebih tinggi dengan suasana belajar yang nyaman, didampingi oleh guru-guru yang ramah, berkompeten, dan peduli, serta lingkungan sekolah yang religius, disiplin, dan penuh dengan kegiatan positif yang dapat mengembangkan bakat dan akhlak mulia, maka inilah saat yang tepat untuk segera mendaftarkan diri kalian di MTs Al-Jamilah yang beralamat di Alur Gadung, Kecamatan Sawit Seberang, Kabupaten Langkat, dengan motto \"Datang untuk belajar, pulang membawa ilmu\", karena kuota yang tersedia sangat terbatas dan pendaftaran akan segera ditutup apabila telah memenuhi jumlah yang telah ditentukan.', 'images/banner.jpeg', '2026-12-18 08:05:41');

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `id_guru` int(11) NOT NULL,
  `nip` varchar(30) DEFAULT NULL,
  `nama_guru` varchar(100) NOT NULL,
  `jenis_kelamin` varchar(20) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `mata_pelajaran` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`id_guru`, `nip`, `nama_guru`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `mata_pelajaran`, `no_hp`, `email`, `foto`) VALUES
(2, '09887', 'HAMLIS HANDAYANI S.Ag', 'Perempuan', 'Langkat', '1995-02-15', 'Dusun Pancuran', 'AL-QUR\'AN HADIST & SENI BUDAYA & MULOK', '085360723383', 'hamlis@gmail.com', 'guru_f9fa3907e99f84c86ab2e17f.jpg'),
(3, '77878778', 'EDY KURNIAWAN S.Pd', 'Laki-laki', 'Medan', '1999-04-12', 'Serapuh ABC', 'MATEMATIKA', '57558', 'edykurniawan@gmail.com', 'guru_85e927f2967d8b8b3ee0d284.jpg'),
(4, '80980790', 'SYAFRIZAL S.Pd', 'Laki-laki', 'Serapuh ABC', '1996-12-05', 'Serapuh ABC', 'MATEMATIKA', '085373870257', 'Syafrizal@gmail.com', 'guru_686b47685a92f98853a3b063.jpg'),
(5, '8908778', 'FARIDA HANUM', 'Perempuan', 'Langkat', '2000-05-12', 'Buluh Telang', 'PPKN & IPS', '085370453694', 'Farida@gmail.com', 'guru_d81fa16d810a0e68f1bc341d.jpg'),
(6, '9723424', 'SRI MINARNI S.Pd', 'Perempuan', 'Langkat', '2000-01-12', 'Dusun Pancuran', 'BAHASA INGGRIS & IPA', '081396664505', 'Minar@gmail.com', 'guru_979b5a084bad80916dd184bb.jpg'),
(7, '108383', 'Dra. DEWI RATNA MISWATI S.Pd', 'Perempuan', 'Medan', '1989-05-13', 'Tj. Selamat', 'BAHASA INDONESIA', '085262176012', 'dewi@gmail.com', 'guru_2b0fe3b7bc55f1c939715e95.jpg'),
(8, '4675756', 'SURAHMAN S.Pdi', 'Laki-laki', 'Langkat', '2000-10-10', 'Bukit Payung', 'SEJARAH KEBUDAYAAN ISLAM', '081372766299', 'rahman@gmail.com', 'guru_3cda05ed4e866e917ed57021.jpg'),
(9, '2343535', 'AZHAR S.Pdi', 'Laki-laki', 'Langkat', '1980-02-05', 'Tj. Selamat', 'AQIDAH AKHLAK ', '085275002710', 'azhar@gmail.com', 'guru_7ecc67514acd0d161f810234.jpg'),
(10, '1065657656', 'SELLY SYAFITRI S.Sos', 'Perempuan', 'Darat Hulu', '2002-10-07', 'Darat Hulu', 'FIQIH ', '081262698087', 'selly@gmail.com', 'guru_6d4093c6c5f7f6af6d1da17b.jpg'),
(11, '-', 'KESYA SORAYA', 'Perempuan', 'Cinta Dapat/Binjai', '2007-01-28', 'Dusun Pancuran Desa Buluh Telang', 'TEKNIK INFORMATIKA', '081360243327', 'kesyasuraya@gmail.com', 'guru_76f5263af70ace148bdb599e.jpg'),
(12, '055343453', 'JULIANI PUTRI', 'Perempuan', 'Langkat', '2003-03-06', 'Dusun Pancuran Desa Buluh Telang', 'BAHASA ARAB ', '082339170842', 'putri@gmail.com', 'guru_e1d86ae8ee04d9005f0574c4.jpg'),
(13, '77678', 'ANNISA YUHIBA QOYYIM BR SIREGAR S.Pd', 'Perempuan', 'Sei Mati', '1994-01-28', 'Dusun Sei Mati Desa Alur Gadung', 'PJOK', '082285598502', 'annisayuhibaqoyyimbrsiregar@gmail.com', 'guru_023b4a1adc616a29b0f132e2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran_siswa`
--

CREATE TABLE `pendaftaran_siswa` (
  `id_siswa` int(11) NOT NULL,
  `nisn` varchar(20) NOT NULL,
  `nama_siswa` varchar(100) NOT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `asal_sekolah` varchar(100) DEFAULT NULL,
  `nama_orang_tua` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `tanggal_daftar` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendaftaran_siswa`
--

INSERT INTO `pendaftaran_siswa` (`id_siswa`, `nisn`, `nama_siswa`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `asal_sekolah`, `nama_orang_tua`, `no_hp`, `tanggal_daftar`) VALUES
(1, '-', 'Hafizullah', 'Langkat', '2010-02-01', 'Laki-laki', 'Dusun Pancuran', 'SDN 050682', 'Wati', '081325778940', '2026-12-12 14:34:12'),
(3, '-', 'Budi Candra', 'binjai', '2026-08-12', 'Laki-laki', 'Binjai', 'MIS Al Jamilah', 'Anto Wijaya', '081243219870', '2026-12-12 14:35:53');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int(11) NOT NULL,
  `nisn` varchar(20) NOT NULL,
  `nama_siswa` varchar(100) NOT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `kelas` varchar(10) DEFAULT NULL,
  `asal_sekolah` varchar(100) DEFAULT NULL,
  `nama_orang_tua` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `nisn`, `nama_siswa`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `kelas`, `asal_sekolah`, `nama_orang_tua`, `no_hp`) VALUES
(1, '7879', 'Raja Alfarisi', 'Buluh Telang', '2010-06-09', 'Laki-laki', 'Buluh Telang', 'VII', 'SDN 050682 Buluh Telang', '-', '095282694790'),
(5, '65557', 'Seroja Okrivani', 'Alur Gadung', '2010-05-01', 'Perempuan', 'Dusun Pancuran', 'VII', 'MIS Al Jamilah', '-', '081267893327');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi_guru`
--
ALTER TABLE `absensi_guru`
  ADD PRIMARY KEY (`id_absensi`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id_berita`);

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id_guru`),
  ADD UNIQUE KEY `nip` (`nip`);

--
-- Indexes for table `pendaftaran_siswa`
--
ALTER TABLE `pendaftaran_siswa`
  ADD PRIMARY KEY (`id_siswa`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`),
  ADD UNIQUE KEY `nisn` (`nisn`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi_guru`
--
ALTER TABLE `absensi_guru`
  MODIFY `id_absensi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id_berita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `id_guru` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `pendaftaran_siswa`
--
ALTER TABLE `pendaftaran_siswa`
  MODIFY `id_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
