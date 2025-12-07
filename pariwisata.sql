-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Des 2024 pada 17.44
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pariwisata`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `admin_ID` char(2) NOT NULL,
  `admin_USER` char(30) NOT NULL,
  `admin_PASS` char(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`admin_ID`, `admin_USER`, `admin_PASS`) VALUES
('A1', 'cel', '202cb962ac59075b964b07152d234b70');

-- --------------------------------------------------------

--
-- Struktur dari tabel `berita`
--

CREATE TABLE `berita` (
  `berita_ID` char(4) NOT NULL,
  `berita_JUDUL` varchar(120) NOT NULL,
  `berita_ISI` text NOT NULL,
  `berita_SUMBER` varchar(120) NOT NULL,
  `kategori_ID` char(4) NOT NULL,
  `berita_FOTO` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `berita`
--

INSERT INTO `berita` (`berita_ID`, `berita_JUDUL`, `berita_ISI`, `berita_SUMBER`, `kategori_ID`, `berita_FOTO`) VALUES
('BT01', 'Menyelami Keindahan Tarian Tradisional Bali', 'Bali dikenal dengan seni budaya yang kaya, salah satunya adalah tarian tradisional yang memukau', 'The Jakarta Post', 'KT01', 'BT01.jpeg'),
('BT02', 'Keindahan Pantai Pink di Labuan Bajo', 'Keindahannya yang luar biasa menjadikannya tujuan wisata yang wajib dikunjungi bagi para pencinta alam', 'Bali TV', 'KT03', 'BT02.jpeg'),
('BT03', 'Mencicipi Kuliner Khas Padang: Rendang', 'Rendang, makanan khas Minangkabau dari Padang, Sumatra Barat, dikenal sebagai salah satu kuliner terlezat di dunia', 'Tribun News', 'KT02', 'BT03.webp');

-- --------------------------------------------------------

--
-- Struktur dari tabel `booking`
--

CREATE TABLE `booking` (
  `booking_JUDUL` varchar(120) NOT NULL,
  `booking_SUB` text NOT NULL,
  `booking_KAT1` varchar(120) NOT NULL,
  `booking_ISI1` text NOT NULL,
  `booking_KAT2` varchar(120) NOT NULL,
  `booking_ISI2` text NOT NULL,
  `booking_KAT3` varchar(120) NOT NULL,
  `booking_ISI3` text NOT NULL,
  `booking_FOTO` text NOT NULL,
  `booking_TRIP` varchar(120) NOT NULL,
  `booking_TANGGAL` varchar(120) NOT NULL,
  `booking_NAME` varchar(120) NOT NULL,
  `booking_KUOTA` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `booking`
--

INSERT INTO `booking` (`booking_JUDUL`, `booking_SUB`, `booking_KAT1`, `booking_ISI1`, `booking_KAT2`, `booking_ISI2`, `booking_KAT3`, `booking_ISI3`, `booking_FOTO`, `booking_TRIP`, `booking_TANGGAL`, `booking_NAME`, `booking_KUOTA`) VALUES
('3 Tips Penting Untuk Hiking Yang Aman Dan Menyenangkan', '#SafetyFirst', 'Pilih Peralatan yang Tepat', 'Sebelum memulai hiking, pastikan Anda memilih peralatan yang sesuai dengan kebutuhan dan medan yang akan dilalui.', 'Rencanakan Rute Hiking Anda', 'Sebelum berangkat, penting untuk merencanakan rute hiking Anda. Cek tingkat kesulitan jalur yang akan dilalui, estimasi waktu tempuh, dan kondisi cuaca.', 'Tetap Terhidrasi dan Ambil Waktu untuk Istirahat', 'Selama perjalanan, pastikan Anda tetap terhidrasi dengan sering meminum air. Jangan tunggu sampai merasa haus untuk minum', 'hiking.jpeg', 'Hiking Gunung Lawu', '2024-12-10', 'Celvin', '20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `destinasi`
--

CREATE TABLE `destinasi` (
  `destinasi_ID` char(4) NOT NULL,
  `kategori_ID` char(4) NOT NULL,
  `kabupaten_ID` char(4) NOT NULL,
  `destinasi_NAMA` char(60) NOT NULL,
  `destinasi_ALAMAT` varchar(160) NOT NULL,
  `destinasi_FOTO` char(160) NOT NULL,
  `destinasi_TRIP` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `destinasi`
--

INSERT INTO `destinasi` (`destinasi_ID`, `kategori_ID`, `kabupaten_ID`, `destinasi_NAMA`, `destinasi_ALAMAT`, `destinasi_FOTO`, `destinasi_TRIP`) VALUES
('DW01', 'KT03', 'KA01', 'Pantai Kuta', 'Jl. Pantai Kuta', 'DW01.jpeg', 'Pantai Kuta adalah salah satu destinasi wisata paling terkenal di Bali. Pantai ini memiliki pasir putih yang lembut, ombak yang cocok untuk berselancar, dan suasana yang santai, menjadikannya tempat favorit bagi wisatawan lokal maupun internasional. Pantai Kuta sering disebut sebagai pusat hiburan Bali karena memiliki banyak restoran, bar, dan toko di sekitarnya.'),
('DW02', 'KT01', 'KA02', 'Candi Borobudur', 'Jl. Badrawati', 'DW02.jpeg', 'Candi Borobudur adalah candi Buddha terbesar di dunia dan salah satu situs warisan budaya dunia UNESCO. Candi ini dibangun pada abad ke-8 oleh dinasti Syailendra dan menjadi simbol kebesaran arsitektur kuno. Dengan struktur berbentuk stupa yang terdiri dari 9 tingkat, Borobudur menawarkan pengalaman spiritual sekaligus keindahan pemandangan dari puncaknya.'),
('DW03', 'KT02', 'KA03', 'Taman Mini Indonesia Indah', 'Jl. Raya Taman Mini', 'DW03.jpeg', 'Taman Mini Indonesia Indah (TMII) adalah taman budaya yang mewakili keragaman budaya Indonesia. Di dalamnya terdapat paviliun-paviliun dari 34 provinsi di Indonesia, yang menampilkan arsitektur tradisional, pakaian adat, dan budaya khas dari masing-masing daerah. TMII juga memiliki berbagai museum, taman hiburan, dan teater.'),
('DW04', 'KT03', 'KA04', 'Gunung Bromo', 'Desa Ngadisari', 'DW04.jpeg', 'Gunung Bromo menawarkan pemandangan menakjubkan, termasuk kawah aktif, lautan pasir luas, dan sunrise spektakuler yang dapat dinikmati dari spot Penanjakan. Di sekitar Gunung Bromo, pengunjung juga dapat menjelajahi Bukit Teletubbies, Padang Savana, serta mengunjungi Pura Luhur Poten, pusat spiritual suku Tengger yang kaya tradisi budaya.'),
('DW05', 'KT04', 'KA04', 'Rafting Sungai Citarik', 'Desa Citarik', 'DW05.jpeg', 'Sungai Citarik terletak di Desa Citarik, Kecamatan Cikidang, Kabupaten Sukabumi, Jawa Barat. Letaknya yang dikelilingi oleh alam pegunungan memberikan suasana yang sangat asri dan menawan. Sungai ini mengalir melalui lembah dengan pemandangan alam yang sangat indah, menjadikannya tempat yang ideal untuk aktivitas rafting.'),
('DW06', 'KT04', 'KA06', 'Pendakian Gunung Rinjani', 'Taman Nasional Gunung Rinjani', 'DW06.jpeg', 'Gunung Rinjani adalah gunung berapi tertinggi kedua di Indonesia yang terletak di pulau Lombok, Nusa Tenggara Barat. Dengan ketinggian 3.726 meter di atas permukaan laut, Gunung Rinjani menawarkan salah satu pendakian yang paling menantang dan spektakuler di Indonesia. Pendakian ini terkenal karena pemandangan yang luar biasa, termasuk Danau Segara Anak yang terletak di kawah gunung, serta pemandangan matahari terbit yang sangat indah.'),
('DW07', 'KT01', 'KA07', 'Keraton Yogyakarta', 'Jalan Rotowijayan Blok No.1', 'DW07.jpeg', 'Istana resmi Kesultanan Yogyakarta yang masih berfungsi sebagai pusat budaya Jawa. Di dalamnya terdapat museum yang menyimpan berbagai koleksi kesenian, sejarah, dan adat istiadat.'),
('DW08', 'KT01', 'KA08', 'Tana Toraja', 'Kecamatan Rantepao', 'DW08.jpg', 'Kawasan budaya dengan tradisi unik seperti upacara pemakaman Rambu Solo dan rumah adat Tongkonan. Tana Toraja dikenal sebagai salah satu destinasi budaya yang menawarkan pengalaman mendalam tentang tradisi kuno.'),
('DW09', 'KT01', 'KA07', 'Kampung Naga', 'Desa Neglasari', 'DW09.jpeg', 'Kampung tradisional Sunda yang masih mempertahankan adat dan budaya nenek moyang. Rumah-rumah di Kampung Naga dibangun dengan arsitektur khas Sunda dan berada di tengah alam yang asri.'),
('DW10', 'KT03', 'KA10', 'Danau Toba', 'Jalan Prapat', 'DW10.jpeg', 'Danau vulkanik terbesar di Asia Tenggara yang dikelilingi oleh pegunungan. Di tengah danau terdapat Pulau Samosir yang menjadi pusat budaya Batak.'),
('DW11', 'KT03', 'KA11', 'Kawah Ijen', 'Desa Tamansari', 'DW11.jpeg', 'Kawah yang terkenal dengan fenomena api biru (blue fire) dan tambang belerangnya. Tempat ini juga menyajikan pemandangan matahari terbit yang menakjubkan.'),
('DW12', 'KT02', 'KA12', 'Sate Maranggi', 'Jalan Raya Cibungur', 'DW12.jpeg', 'Sate khas Purwakarta yang terbuat dari daging sapi atau kambing yang direndam dengan bumbu khas dan disajikan dengan nasi timbel atau ketan bakar.'),
('DW13', 'KT02', 'KA09', 'Gudeg Yu Djum', 'Jalan Wijilan No.167', 'DW13.jpeg', 'Gudeg khas Yogyakarta yang dimasak dengan santan kental dan disajikan bersama ayam kampung, telur pindang, dan sambal krecek.'),
('DW14', 'KT02', 'KA13', 'Nasi Padang', 'Jalan Ir. H. Juanda No.27', 'DW14.jpeg', 'Hidangan khas Minang yang terdiri dari nasi putih, rendang, gulai, dan lauk pauk lainnya dengan cita rasa pedas dan gurih.'),
('DW15', 'KT04', 'KA02', 'Arung Jeram Sungai Elo', 'Jalan Blabak', 'DW15.jpeg', 'Aktivitas arung jeram di Sungai Elo yang cocok untuk pemula dan keluarga. Jalur ini menawarkan pemandangan alam yang asri dan tantangan jeram kelas ringan.'),
('DW16', 'KT04', 'KA14', 'Cave Tubing Goa Pindul', 'Desa Bejiharjo', 'DW16.jpeg', 'Petualangan menyusuri Goa Pindul menggunakan ban pelampung. Wisata ini menggabungkan aktivitas air dengan keindahan stalaktit dan stalagmit di dalam gua.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `destinasiwisata`
--

CREATE TABLE `destinasiwisata` (
  `destinasi_KODE` char(4) NOT NULL,
  `destinasi_NAMA` char(30) NOT NULL,
  `destinasi_ALAMAT` varchar(50) NOT NULL,
  `destinasi_KET` varchar(120) NOT NULL,
  `kecamatan_KODE` char(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `destinasiwisata`
--

INSERT INTO `destinasiwisata` (`destinasi_KODE`, `destinasi_NAMA`, `destinasi_ALAMAT`, `destinasi_KET`, `kecamatan_KODE`) VALUES
('DT01', 'Pantai Kuta', 'Jl. Pantai Kuta', 'Pantai Kuta adalah salah satu destinasi wisata paling terkenal di Bali yang dikenal dengan ombaknya yang besar', 'KC01'),
('DT02', 'Candi Borobudur', 'Jl. Badrawati', 'Candi Borobudur adalah candi Buddha terbesar di dunia yang menjadi situs warisan dunia UNESCO', 'KC02'),
('DT03', 'Taman Mini Indonesia Indah', 'Jl. Raya Taman Mini', 'Taman Mini Indonesia Indah adalah taman budaya yang menampilkan berbagai paviliun dari setiap provinsi di Indonesia', 'KC03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kabupaten`
--

CREATE TABLE `kabupaten` (
  `kabupaten_KODE` char(4) NOT NULL,
  `kabupaten_NAMA` char(30) NOT NULL,
  `provinsi_KODE` char(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kabupaten`
--

INSERT INTO `kabupaten` (`kabupaten_KODE`, `kabupaten_NAMA`, `provinsi_KODE`) VALUES
('KA01', 'Badung', 'PV03'),
('KA02', 'Magelang', 'PV02'),
('KA03', 'Jakarta Timur', 'PV01'),
('KA04', 'Probolinggo', 'PV04'),
('KA05', 'Sukabumi', 'PV05'),
('KA06', 'Lombok Timur', 'PV06'),
('KA07', 'Tasikmalaya', 'PV05'),
('KA08', 'Toraja Utara', 'PV08'),
('KA09', 'Kota Yogyakarta', 'PV07'),
('KA10', 'Toba', 'PV10'),
('KA11', 'Banyuwangi', 'PV04'),
('KA12', 'Purwakarta', 'PV05'),
('KA13', 'Kota Padang', 'PV12'),
('KA14', 'Gunungkidul', 'PV07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `kategori_ID` char(4) NOT NULL,
  `kategori_NAMA` char(30) NOT NULL,
  `kategori_KET` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`kategori_ID`, `kategori_NAMA`, `kategori_KET`) VALUES
('KT01', 'Budaya', 'Kumpulan nilai, norma, adat, dan kebiasaan yang berkembang'),
('KT02', 'Kuliner', 'Segala jenis makanan dan minuman yang khas dari suatu daerah'),
('KT03', 'Alam', 'Menikmati keindahan alam seperti pegunungan, pantai, dan taman nasional'),
('KT04', 'Petualangan', 'Wisata yang menawarkan aktivitas fisik dan tantangan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kecamatan`
--

CREATE TABLE `kecamatan` (
  `kecamatan_KODE` char(4) NOT NULL,
  `kecamatan_NAMA` char(30) NOT NULL,
  `kabupaten_KODE` char(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kecamatan`
--

INSERT INTO `kecamatan` (`kecamatan_KODE`, `kecamatan_NAMA`, `kabupaten_KODE`) VALUES
('KC01', 'Kuta', 'KA01'),
('KC02', 'Borobudur', 'KA02'),
('KC03', 'Cipayung', 'KA03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `provinsi`
--

CREATE TABLE `provinsi` (
  `provinsi_KODE` char(4) NOT NULL,
  `provinsi_NAMA` char(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `provinsi`
--

INSERT INTO `provinsi` (`provinsi_KODE`, `provinsi_NAMA`) VALUES
('PV01', 'DKI Jakarta'),
('PV02', 'Jawa Tengah'),
('PV03', 'Bali'),
('PV04', 'Jawa Timur'),
('PV05', 'Jawa Barat'),
('PV06', 'Nusa Tenggara Barat'),
('PV07', 'Daerah Istimewa Yogyakarta'),
('PV08', 'Sulawesi Selatan'),
('PV09', 'Jawa Barat'),
('PV10', 'Sumatera Utara'),
('PV11', 'Kota Padang'),
('PV12', 'Sumatera Barat');

-- --------------------------------------------------------

--
-- Struktur dari tabel `testimoni`
--

CREATE TABLE `testimoni` (
  `testimoni_ID` char(4) NOT NULL,
  `testimoni_FOTO` text NOT NULL,
  `testimoni_ISI` text NOT NULL,
  `testimoni_NAMA` varchar(120) NOT NULL,
  `kecamatan_ID` char(4) NOT NULL,
  `kabupaten_ID` char(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `testimoni`
--

INSERT INTO `testimoni` (`testimoni_ID`, `testimoni_FOTO`, `testimoni_ISI`, `testimoni_NAMA`, `kecamatan_ID`, `kabupaten_ID`) VALUES
('T001', 'testi1.png', '\"Saya dan teman-teman memutuskan untuk melakukan perjalanan ke Gunung Bromo melalui situs ini, dan pengalaman kami luar biasa! Proses pemesanan sangat mudah, dan petunjuk perjalanan yang diberikan sangat jelas. Kami juga mendapat rekomendasi spot terbaik untuk melihat matahari terbit, dan benar-benar terpesona dengan pemandangan alamnya. Saya pasti akan menggunakan website ini lagi untuk liburan berikutnya!\"', 'Sarah', 'KC01', 'KA01'),
('T002', 'testi2.png', '\"Pengalaman rafting di Sungai Citarik yang diorganisir oleh situs ini sangat menyenangkan! Tim yang memandu kami sangat profesional dan membuat pengalaman kami semakin seru dan aman. Paket wisata yang ditawarkan juga sangat lengkap dengan harga yang sangat terjangkau. Saya sangat merekomendasikan tempat ini untuk para pencinta petualangan!\"', 'Dedi', 'KC02', 'KA02'),
('T003', 'testi3.png', '\"Paket wisata ke Pulau Komodo benar-benar melebihi harapan saya. Semua pengaturan mulai dari transportasi hingga akomodasi diatur dengan sangat baik. Pemandu lokal yang sangat berpengetahuan membawa kami mengelilingi pulau dan melihat komodo langsung di habitat alami mereka. Tidak ada kata lain selain \'memukau!\' Terima kasih atas pengalaman luar biasa ini!\"', 'Melisa', 'KC03', 'KA03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `y`
--

CREATE TABLE `y` (
  `y_JUDUL` varchar(120) NOT NULL,
  `y_SUB` varchar(120) NOT NULL,
  `y_KET` text NOT NULL,
  `y_LINK` text NOT NULL,
  `y_FOTO` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `y`
--

INSERT INTO `y` (`y_JUDUL`, `y_SUB`, `y_KET`, `y_LINK`, `y_FOTO`) VALUES
('Wisata Alam di Pulau Komodo', 'Menyaksikan Komodo dan Keindahan Alam Nusa Tenggara', 'Pulau Komodo, yang terletak di Nusa Tenggara Timur, adalah salah satu destinasi wisata yang paling terkenal di Indonesia. Pulau ini menjadi rumah bagi komodo, kadal terbesar di dunia yang hanya ditemukan di Indonesia. Selain berkesempatan melihat komodo secara langsung, wisatawan juga bisa menikmati keindahan alam sekitar yang memukau, termasuk pantai-pantai pasir putih yang indah dan spot snorkeling yang luar biasa. Pulau Komodo juga dikenal dengan pemandangan bawah lautnya yang kaya akan keanekaragaman hayati, menjadikannya salah satu tempat terbaik untuk menyelam dan snorkeling di dunia.', 'https://www.youtube.com/embed/SlokSiuY_2g?si=sXZO_CQWsZf7olX3', 'komodo.jpeg');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_ID`);

--
-- Indeks untuk tabel `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`berita_ID`);

--
-- Indeks untuk tabel `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`booking_JUDUL`);

--
-- Indeks untuk tabel `destinasi`
--
ALTER TABLE `destinasi`
  ADD PRIMARY KEY (`destinasi_ID`);

--
-- Indeks untuk tabel `destinasiwisata`
--
ALTER TABLE `destinasiwisata`
  ADD PRIMARY KEY (`destinasi_KODE`);

--
-- Indeks untuk tabel `kabupaten`
--
ALTER TABLE `kabupaten`
  ADD PRIMARY KEY (`kabupaten_KODE`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`kategori_ID`);

--
-- Indeks untuk tabel `kecamatan`
--
ALTER TABLE `kecamatan`
  ADD PRIMARY KEY (`kecamatan_KODE`);

--
-- Indeks untuk tabel `provinsi`
--
ALTER TABLE `provinsi`
  ADD PRIMARY KEY (`provinsi_KODE`);

--
-- Indeks untuk tabel `testimoni`
--
ALTER TABLE `testimoni`
  ADD PRIMARY KEY (`testimoni_ID`);

--
-- Indeks untuk tabel `y`
--
ALTER TABLE `y`
  ADD PRIMARY KEY (`y_JUDUL`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
