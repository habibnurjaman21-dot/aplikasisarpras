-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 17, 2025 at 07:08 AM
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
-- Database: `sarpras`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id` int(11) NOT NULL,
  `kode_barang` varchar(25) NOT NULL,
  `nama_barang` varchar(60) NOT NULL,
  `merk` varchar(100) NOT NULL,
  `spesifikasi` varchar(255) NOT NULL,
  `Jumlah_barang` int(11) NOT NULL,
  `Harga_total` int(11) NOT NULL,
  `Sumber` varchar(60) NOT NULL,
  `Ruang` varchar(60) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `Kondisi` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id`, `kode_barang`, `nama_barang`, `merk`, `spesifikasi`, `Jumlah_barang`, `Harga_total`, `Sumber`, `Ruang`, `foto`, `Kondisi`) VALUES
(1, '1.3.2.10.002.003.002', 'Monitor', 'Monitor', '-', 1, 650, 'HIBAH 2003', 'GUDANG', '', 'RUSAK'),
(2, '1.3.2.05.001.005.043', ' LCD Projector/Infocus', 'LCD Projector', '-', 1, 6000, 'HIBAH 2015', 'GUDANG', '', 'RUSAK'),
(3, '1.3.2.05.002.006.012', 'Wireless', 'Wireless Router', '-', 1, 2500, 'HIBAH 2015', 'GUDANG', '', 'RUSAK'),
(4, '1.3.2.06.001.001.048', 'Uninterruptible Power  Supply (UPS)', '-', '-', 1, 6000, 'HIBAH 2015', 'GUDANG', '', 'RUSAK'),
(5, '1.3.2.06.001.002.003', 'Camera Electronic', 'IP Camera', '-', 1, 800, 'HIBAH 2015', 'GUDANG', '', 'RUSAK'),
(6, '1.3.2.10.001.002.002', 'Laptop', 'Laptop', '-', 1, 50000, 'PEMBELIAN 2015', 'GUDANG', '', 'RUSAK'),
(7, '1.3.2.10.002.004.001', 'Server', '-', '-', 2, 20000, 'HIBAH 2015', 'LAB KOMPUTER 2', '', 'BAIK'),
(8, '1.3.2.10.002.004.033', 'Peralatan Jaringan lainnya', '-', '-', 1, 5500, 'HIBAH 2015', 'GUDANG', '', 'BAIK'),
(9, '1.3.2.05.001.005.043', 'LCD Projector/Infocus', 'EPSON /  EB-X400', 'EPSON / \r\nEB-X400', 1, 6675, 'PSG 2018', 'RUANG TATA USAHA', '', 'BAIK'),
(10, '1.3.2.05.001.005.077', 'Papan Pengumuman', '-', '-', 3, 1500, 'PSG 2018', 'RUANG TATA USAHA', '', 'BAIK'),
(11, '1.3.2.05.002.001.023', 'Meja Sekolah', 'Meja Sekolah', 'Bahan Kayu', 1, 1160, 'BOS REGULER 2018', 'RUANG TATA USAHA', '', 'BAIK'),
(12, '1.3.2.05.002.001.043', 'Rak Sepatu', '-', 'Bahan Besi Holo', 25, 16250, 'PSG 2018', 'GUDANG', '', 'BAIK'),
(13, '1.3.2.05.002.004.006', 'Kipas Angin', 'Cosmos ', 'Kipas Angin Plapon/ Orbit', 16, 10400, 'PSG 2018', 'GUDANG', '', 'BAIK'),
(14, '1.3.2.05.002.006.018', 'Unit Power Supply', '-', '-', 6, 12167, 'DAK 2018', 'GUDANG', '', 'RUSAK'),
(15, '1.3.2.06.001.001.048', 'Uninterruptible Power  Supply (UPS)', 'APC ', 'APC / \r\nBX1100LI-MS', 3, 4055, 'DAK 2018', 'GUDANG', '', 'BAIK'),
(16, '1.3.2.08.003.009.004', 'Diesel engin', '-', 'alat peraga praktek sekolah bidang studi : keterampilan lainnya (dst)\r\n', 1, 56626, 'DAK 2018', 'BENGKEL TKR 1', '', 'BAIK'),
(17, '1.3.2.08.003.009.004', 'Advance  manual', '-', 'alat peraga praktek sekolah bidang studi : keterampilan lainnya (dst)', 1, 31940, 'DAK 2018', 'BENGKEL TKR 1', '', 'BAIK'),
(18, '1.3.2.08.003.009.004', 'Electronic', '-', 'alat peraga praktek sekolah bidang studi : keterampilan lainnya (dst)', 1, 66479, 'DAK 2018', 'BENGKEL TKR 1', '', 'BAIK'),
(19, '1.3.2.08.003.009.004', 'lighting', '-', 'alat peraga praktek sekolah bidang studi : keterampilan lainnya (dst)', 1, 44608, 'DAK 2018', 'BENGKEL TKR 1', '', 'BAIK'),
(20, '1.3.2.08.003.009.004', 'engine', '-', 'alat peraga praktek sekolah bidang studi : keterampilan lainnya (dst)', 1, 3579, 'DAK 2018', 'BENGKEL TKR 1', '', 'BAIK'),
(21, '1.3.2.10.001.002.001', 'P.C Unit', 'LENOVO /  T460', '-', 2, 70900, 'DAK 2018', 'LAB KOMPUTER 1', '', 'BAIK'),
(22, '1.3.2.10.001.002.001', 'P.C Unit', 'LENOVO /  M710T', '-', 18, 336600, 'DAK 2018', 'LAB KOMPUTER 1', '', 'BAIK'),
(23, '1.3.2.10.001.002.001', 'P.C Unit', 'LENOVO /  520-221 KU  (F0D5000CID)', '-', 2, 19970, 'DAK 2018', 'LAB KOMPUTER 1', '', 'BAIK'),
(24, '1.3.2.10.001.002.002', 'Laptop', 'laptop', '-', 1, 10000, 'BOS REGULER 2018', 'LAB KOMPUTER 1', '', 'BAIK'),
(25, '1.3.2.10.001.002.002', 'Laptop', 'ACER /  E5-475g', '-', 2, 17500, 'BOS REGULER 2018', 'LAB KOMPUTER 1', '', 'BAIK'),
(26, '1.3.2.10.002.003.003', 'Printer', '-', '-', 1, 2560, 'BOS REGULER 2018', 'GUDANG', '', 'RUSAK'),
(27, '1.3.2.10.002.003.018', 'Komputer Destop/ All in One', '-', '-', 4, 39940, 'BOS REGULER 2018', 'LAB KOMPUTER 3', '', 'BAIK'),
(28, '1.3.2.05.001.005.005', 'White Board', 'polywood', '-', 8, 4200, 'BOS REGULER 2019', 'GUDANG', '', 'BAIK'),
(29, '1.3.2.05.001.005.012', 'Mesin Absensi', 'Geisa /  FingerPrint  GW800', '-', 1, 3800, 'BOS REGULER 2019', 'RUANG TATA USAHA', '', 'BAIK'),
(30, '1.3.2.05.002.006.018', 'Unit Power Supply ', 'prolink / pro  1201 sfcu', '-', 15, 22126, 'DAK 2019', 'LAB KOMPUTER 1', '', 'BAIK'),
(31, '1.3.2.10.001.002.001', 'P.C Unit', 'acer / verition', '-', 20, 273600, 'DAK 2019', 'LAB KOMPUTER 2', '', 'BAIK'),
(32, '1.3.2.10.001.002.003', 'Laptop / Note Book', 'lenovo / v330', 'Procesor 7th Gen Intel® Core i5-7200U 4 GB onboard DDR4 + 4 GB (optional) Windows 10 Home 14” FHD (1920 x 1080)', 20, 306000, 'DAK 2019', 'WAKIL KEPSEK', 'http://localhost/aplikasisarpras/uploads/files/sa18dezg6pb49i_.jpg', 'BAIK'),
(33, '1.3.2.10.002.003.003', 'Printer', 'Brother /  DPC-T310', 'Printer Multifungsi Colour\r\nPrint, Scan, Copy\r\nKecepatan Cetak 27/10 ppm ( Fast Mode Print Speed ) 12/6 ipm ( ISO Print Speed )\r\nResolusi Cetak 1200 x 6000 dpi (Dot Per Inch)\r\nTinta Yang Digunakan Tinta BTD6000 Black (6500 Halaman), Tinta BT5000 C M Y (50', 1, 2560, 'BOS REGULER 2019', 'LAB KOMPUTER 2', 'http://localhost/aplikasisarpras/uploads/files/9b4gcnltyqo1kfi.jpg', 'BAIK'),
(34, '1.3.2.10.002.004.001', 'Server', 'Asus /  TS500-E8/PS4', 'Prosesor: 2x 8Cores E5-2609v4,\r\nRAM: 2x8GB DDR4 Registered ,\r\nStorage: 480 GB SATA3 Enterprise SSD Hotplug HDD,\r\nKBM: Asus Wired Keyboard-Mouse,\r\nODD: DVDRW,\r\nKonektivitas: 2x Intel Gigabit i210AT,\r\nModel: Tower.\r\nWarranty includes 3-Years Parts, 3-Years ', 2, 232800, 'DAK 2019', 'LAB KOMPUTER 2', 'http://localhost/aplikasisarpras/uploads/files/_c5q7iswdg26bt1.jpg', 'BAIK'),
(35, '1.3.2.04.001.004.005', 'Lemari Penyimpanan', '-', 'Lemari \r\npenyimpanan \r\nBerkas / Bahan \r\nHPL Dimensi \r\n470x60x80 cm', 1, 5000, 'BOS REGULER 2020', 'RUANG TATA USAHA', '', 'BAIK'),
(36, '1.3.2.05.001.004.001', 'Lemari Besi/Metal', '-', 'Bahan Besi', 15, 45000, 'DAK 2020', 'LAB KOMPUTER 3', '', 'BAIK'),
(37, '1.3.2.05.001.004.001', 'Lemari Besi/Metal/ Kayu', '-', 'Bahan Playwood dengan kaca', 10, 35000, 'DAK 2020', 'LAB KOMPUTER 2', '', 'BAIK'),
(38, '1.3.2.05.001.004.027', 'Lemari Kaca', '-', 'Bahan Almunium \r\nUukuran 2 m2', 1, 2500, 'BOS REGULER 2020', 'RUANG BK', '', 'BAIK'),
(39, '1.3.2.05.001.004.027', 'Lemari Kaca', '-', 'Almunium & \r\nKaca Dimensi 2 \r\nx 1,2 x 0,6 m\r\n(Lemari Penyimpan Piala)', 2, 10000, 'BOS REGULER 2020', 'RUANG BK', '', 'BAIK'),
(40, '1.3.2.05.001.004.027', 'Lemari Kaca', '-', 'Rakitan Desain Interior / Bahan Partikel Board & Kaca \r\nDimensi 40x80x200cm\r\n', 1, 5500, 'BOS REGULER 2020', 'RUANG TATA USAHA', '', 'BAIK'),
(41, '1.3.2.05.001.004.027', 'Lemari Kaca', '-', 'Lemari Piala Kaca / Almunium & \r\nKaca Dimensi \r\n2x 1,2 x 0,6\r\n(Etalase Koprasi Sekolah )', 2, 11000, 'BOS REGULER 2020', 'KOPRASI SEKOLAH', '', 'BAIK'),
(42, '1.3.2.05.001.005.012', 'Mesin Absensi', 'Solution', 'Solution X105 / AC 1 Relay \r\noutput 2A 12 V user 1500 sidik jari', 6, 12000, 'BOS REGULER 2020', 'LAB KOMPUTER 2', '', 'BAIK'),
(43, '1.3.2.05.001.005.012', 'Mesin Absensi', 'Fingersport', 'Dua Verivikasi : Wajah & Sidik \r\nJari', 1, 6500, 'BOS REGULER 2020', 'RUANG TATA USAHA', '', 'BAIK'),
(44, '1.3.2.05.001.005.043', 'LCD Projector/Infocus', 'LED Proyektor ', 'Aspect Rasio : 16 :9/4:3 \r\nUkuran 310x229x103 cm 10 LCD Projector/Infocus', 3, 13500, 'BOS REGULER 2020', 'WAKIL KEPSEK', '', 'BAIK'),
(45, '1.3.2.05.001.005.078', 'Papan Tulis', '-', '-', 5, 4500, 'DAK 2020', 'LAB KOMPUTER 3', '', 'BAIK'),
(46, '1.3.2.05.002.001.002', 'Meja Kerja Kayu', '-', '-', 6, 9000, 'DAK 2020', 'LAB KOMPUTER 3', '', 'BAIK'),
(47, '1.3.2.05.002.001.008', 'Meja Rapat', '-', 'Dimensi 200 x 400 80 cm. \r\nBahan HPL (Taco/Wiston)', 1, 17500, 'BOS REGULER 2020', 'RUANG TAMU', '', 'BAIK'),
(48, '1.3.2.05.002.001.009', 'Tempat Tidur Besi', '-', 'Bahan Besi, busa Dimensi 70x80x250cm\r\n', 2, 7000, 'BOS REGULER 2020', 'RUANG UKS', '', 'BAIK'),
(49, '1.3.2.05.002.001.014', 'Meja Resepsionis', '-', 'Meja Resepsionis & Back Drop / \r\nBahan HPL (Taco/wiston) \r\nDimensi 350x10x240cm', 1, 20000, 'BOS REGULER 2020', 'RUANG TATA USAHA', '', 'BAIK'),
(50, '1.3.2.05.002.001.023', 'Meja Sekolah ', '-', 'Bahan Kayu & Kaki Besi Hollo', 30, 33000, 'DAK 2020', 'LAB KOMPUTER 3', '', 'BAIK'),
(51, '1.3.2.05.002.004.006', 'Kipas Angin', 'Maspion', 'PW-501 W \r\nUkuran 20&#34; 80 \r\nWatt 3 Speed', 5, 3750, 'BOS REGULER 2020', 'LAB KOMPUTER 3', '', 'BAIK'),
(52, '1.3.2.05.002.006.021', 'Camera Video', 'Sony', 'Sony / HRX-MC2500', 1, 14000, 'BOS REGULER 2020', 'WAKIL KEPSEK', '', 'BAIK'),
(53, '1.3.2.05.002.006.039', 'Mimbar/Podium', '-', 'Mimbar Jati Jepara / Mimbat Jati & \r\nKursi jatI', 1, 5500, 'BOS REGULER 2020', 'Masjid', '', 'BAIK'),
(54, '1.3.2.06.001.001.036', 'Microphone/Wireless MIC', 'ASLEY', 'Model Super Voice Wireless UHF 2', 1, 2000, 'BOS REGULER 2020', 'RUANG TATA USAHA', '', 'BAIK'),
(55, '1.3.2.06.001.001.036', 'Microphone/Wireless MIC', 'BMA SR 862', 'BMA SR 862 / \r\nTwo Chenel \r\nmicrophone', 1, 1350, 'BOS REGULER 2020', 'Masjid', '', 'BAIK'),
(56, '1.3.2.06.001.001.048', 'Uninterruptible Power Supply (UPS)', 'APS', '1100 VA 550 Watt', 4, 7800, 'BOS REGULER 2020', 'LAB KOMPUTER 2', '', 'BAIK'),
(57, '1.3.2.06.001.002.133', 'LCD Monitor', 'ACER ', 'LCD \r\n18,5&#34;/47CM \r\n19Hd Led \r\nEB192Q EB2 \r\nSeries', 10, 10000, 'BOS REGULER 2020', 'LAB KOMPUTER 3', '', 'BAIK'),
(58, '1.3.2.08.001.019.060', 'Power Mixer', 'ASLEY  NR8000', 'Power Mixer \r\nAsley / ASLEY \r\nNR8000', 1, 4400, 'BOS REGULER 2020', 'RUANG TATA USAHA', '', 'BAIK'),
(59, '1.3.2.08.003.014.005', ' Automotive  Scannner / Diagnostic Too', ' Automotive  Scannner / Diagnostic Too', 'alat peraga kejuruan lainnya (dst)', 1, 16609, 'DAK SMK 2020', 'BENGKEL TKR 2', '', 'BAIK'),
(61, '1.3.2.08.003.014.005', 'Air Compressor', 'Air Compressor', 'alat peraga kejuruan lainnya (dst)', 1, 12689, 'DAK 2020', 'BENGKEL TKR 2', '', 'BAIK'),
(62, '1.3.2.08.003.014.005', 'Injector  Cleaner Tester  and Analyzer', 'Injector  Cleaner Tester  and Analyzer', 'alat peraga kejuruan lainnya  (dst)', 2, 30631, 'DAK 2020', 'BENGKEL TKR 2', '', 'BAIK'),
(63, '1.3.2.08.003.014.005', 'Heavy Duty  Hydraulic Press', 'Heavy Duty  Hydraulic Press', 'alat peraga kejuruan lainnya (dst)', 1, 11144, 'DAK 2020', 'BENGKEL TKR 2', '', 'BAIK'),
(64, ' 1.3.2.08.003.014.005', 'Tyre Changer', 'Tyre Changer', 'alat peraga kejuruan lainnya  (dst)', 1, 31131, 'DAK 2020', 'BENGKEL TKR 2', '', 'BAIK'),
(65, '1.3.2.08.003.014.005', 'Wheel Balancer', 'Wheel Balancer', 'alat peraga kejuruan lainnya (dst)', 1, 19112, 'DAK 2020', 'BENGKEL TKR 2', '', 'BAIK'),
(66, '1.3.2.08.003.014.005', 'Two Post Lift', 'Two Post Lift', 'alat peraga kejuruan lainnya (dst)', 1, 53770, 'DAK 2020', 'BENGKEL TKR 2', '', 'BAIK'),
(67, '1.3.2.08.003.014.005', 'Engine Crane', 'Engine Crane', 'alat peraga kejuruan lainnya (dst', 1, 5575, 'DAK 2020', 'BENGKEL TKR 2', '', 'BAIK'),
(68, '1.3.2.08.003.014.005', 'Alignment  Scissor Car Lift', 'Alignment  Scissor Car Lift', 'alat peraga kejuruan lainnya (dst)', 1, 179644, 'DAK 2020', 'BENGKEL TKR 2', '', 'BAIK'),
(69, '1.3.2.08.003.014.005', 'Brake Drum  and Disk Lathe', 'Brake Drum  and Disk Lathe', 'alat peraga kejuruan lainnya (dst)', 1, 130685, 'DAK 2020', 'BENGKEL TKR 2', '', 'BAIK'),
(70, '1.3.2.08.003.014.005', 'Conventional  Diesel Nozzle  Tester', 'Conventional  Diesel Nozzle  Tester', 'alat peraga kejuruan lainnya (dst)', 1, 4949, 'DAK 2020', 'BENGKEL TKR 2', '', 'BAIK'),
(71, '1.3.2.08.003.014.005', 'Valve Grinder', 'Valve Grinder', 'alat peraga kejuruan lainnya (dst)', 1, 88253, 'DAK 2020', 'BENGKEL TKR 2', '', 'BAIK'),
(72, '1.3.2.08.003.014.005', 'Engine Fuel  System  Cleaning  Machine  (five-in-one)', 'Engine Fuel  System  Cleaning  Machine  (five-in-one)', 'alat peraga kejuruan lainnya (dst)', 1, 31989, 'DAK 2020', 'BENGKEL TKR 2', '', 'BAIK'),
(73, '1.3.2.08.003.014.005', 'Conventional  Diesel Test  Bench', 'Conventional  Diesel Test  Bench', 'alat peraga kejuruan lainnya (dst)', 1, 170688, 'DAK 2020', 'BENGKEL TKR 2', '', 'BAIK'),
(74, '1.3.2.08.003.014.005', 'Common Rail  Injectors  Repair Tools', 'Common Rail  Injectors  Repair Tools', 'alat peraga kejuruan lainnya (dst)', 1, 18754, 'DAK 2020', 'BENGKEL TKR 2', '', 'BAIK'),
(75, 'Lap Top', 'Laptop', 'ACER', ' Intel  Core  i7-10510U', 1, 14905, 'BOS REGULER 2020', 'LAB KOMPUTER 1', '', 'BAIK'),
(76, '1.3.2.10.001.002.010', 'Komputer Destop/ All in One', 'HP', 'HP (All in One ) \r\n/ Processor \r\nCore i3 Hard \r\ndrive 1 TB, \r\nMemory 4 GB', 7, 52500, 'BOS REGULER 2020', 'LAB KOMPUTER 3', '', 'BAIK'),
(77, '1.3.2.10.002.003.003', 'Printer', 'Epson / L3110', '-', 4, 10260, 'BOS REGULER 2020', 'WAKIL KEPSEK', '', 'BAIK'),
(78, '1.3.2.10.002.004.021', 'Kabel UTP / Jaringan Inet ', '-', 'Kabel Fiber Optic & Tiang \r\nBesi / Kabel Fiber Optic & Tiang Besi', 1, 5250, 'BOS REGULER 2020', 'LAB KOMPUTER 1', '', 'BAIK'),
(79, '1.3.2.15.003.002.005', 'Tenda', '-', 'Tenda Pramuka \r\n/ Tenda \r\nPramuka 300D Ukuran 3 x 4 m\r\n', 4, 14000, 'BOS REGULER 2020', 'WAKIL KEPSEK', '', 'BAIK'),
(80, '1.3.2.18.001.002.009', 'Rambu_rambu Penunjuk Arah Ruangan', '-', '-', 2, 3680, 'BOS REGULER 2020', 'Taman Sekolak', 'http://localhost/aplikasisarpras/uploads/files/ibhndaekzmr06vo.jpg', 'BAIK'),
(81, '1.3.2.05.001.004.002', 'Lemari Kayu', 'Hand Made', 'Warna Coklat & \r\nAbu-abu Bahan \r\nHPL, Playwood \r\n9 -12 m', 3, 15750, 'BOS REGULER 2021', 'LAB KOMPUTER 1', 'http://localhost/aplikasisarpras/uploads/files/nf8g1e76pdovyzq.png', 'BAIK');

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL,
  `tanggal_beli` date NOT NULL,
  `judul_buku` varchar(120) NOT NULL,
  `pengarang` varchar(50) NOT NULL,
  `harga_satuan` varchar(255) NOT NULL,
  `Jumlah` int(11) NOT NULL,
  `Foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id_buku`, `tanggal_beli`, `judul_buku`, `pengarang`, `harga_satuan`, `Jumlah`, `Foto`) VALUES
(1, '2025-05-09', 'Luffy Chap3000', 'Susanto', '19000', 5, 'lufy.png'),
(2, '2025-05-09', 'Luffy Chap30002', 'Susantoe', '20000', 9, 'zz.png'),
(3, '2025-06-11', 'Juanda', 'Roman', '1000000', 10, '684975a421b48_Screenshot 2025-06-11 191544.png'),
(4, '2025-06-12', 'HABIB NEW', 'HABIB', '100000000000000000', 20, '684977491281f_Screenshot (3).png'),
(5, '2025-06-11', 'HABIB NEW2', 'RomanB', '100000000000000000', 10000, '68497d7dbf586_Screenshot (4).png'),
(6, '2025-06-13', 'HABIB NEW23', 'RomanB2', '100000000000000000', 2222, '68498075d40d7_Screenshot 2025-06-10 183437.png');

-- --------------------------------------------------------

--
-- Table structure for table `gedung`
--

CREATE TABLE `gedung` (
  `id_gedung` int(11) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `kode_gedung` varchar(55) NOT NULL,
  `register` varchar(25) NOT NULL,
  `kondisi_bangunan` varchar(50) NOT NULL,
  `bertingkat` varchar(10) NOT NULL,
  `beton` varchar(10) NOT NULL,
  `luas_lantai` varchar(50) NOT NULL,
  `letak_alamat` varchar(150) NOT NULL,
  `tanggal` date NOT NULL,
  `luas_m2` varchar(20) NOT NULL,
  `status_tanah` varchar(25) NOT NULL,
  `tahun` varchar(4) NOT NULL,
  `asal_usul` varchar(50) NOT NULL,
  `harga` int(11) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `nama_gedung` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gedung`
--

INSERT INTO `gedung` (`id_gedung`, `nama_barang`, `kode_gedung`, `register`, `kondisi_bangunan`, `bertingkat`, `beton`, `luas_lantai`, `letak_alamat`, `tanggal`, `luas_m2`, `status_tanah`, `tahun`, `asal_usul`, `harga`, `keterangan`, `nama_gedung`) VALUES
(1, 'Barang A', 'G001', 'Reg001', 'Baik', '1', '1', '100', 'Jl. Raya No. 1', '2025-05-11', '150', 'Milik', '2025', 'Pembelian', 5000000, 'Gedung Baru', 'Gedung A'),
(2, 'Barang A', 'G001', 'Reg001', 'Baik', '1', '1', '100', 'Jl. Raya No. 1', '2025-05-11', '150', 'Milik', '2025', 'Pembelian', 5000000, 'Gedung Baru', 'Gedung A');

-- --------------------------------------------------------

--
-- Table structure for table `kib_d`
--

CREATE TABLE `kib_d` (
  `id_kib_d` int(11) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `kode_barang` varchar(25) NOT NULL,
  `jumlah_barang` int(11) NOT NULL,
  `harga_satuan` decimal(15,2) NOT NULL,
  `register` varchar(25) NOT NULL,
  `konstruksi` varchar(50) NOT NULL,
  `spesifikasi` varchar(255) NOT NULL,
  `letak_alamat` varchar(150) NOT NULL,
  `dokumen` varchar(50) NOT NULL,
  `tahun` varchar(4) NOT NULL,
  `asal_usul` varchar(50) NOT NULL,
  `kondisi` varchar(25) NOT NULL,
  `harga` int(11) NOT NULL,
  `keterangan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kib_d`
--

INSERT INTO `kib_d` (`id_kib_d`, `nama_barang`, `kode_barang`, `jumlah_barang`, `harga_satuan`, `register`, `konstruksi`, `spesifikasi`, `letak_alamat`, `dokumen`, `tahun`, `asal_usul`, `kondisi`, `harga`, `keterangan`) VALUES
(3, 'ab', 'a', 2, 200.00, 'Reg002', 'dsa', 'dsa', 'dsa', 'dsa', '2001', 'Pembelian', 'Baik', 20001, 'dsa'),
(4, 'a', 'a', 2, 200.00, 'Reg002', 'dsa', 'adsa', 'adsa', 'ad', '2001', 'Pembelian', 'Baik', 20001, 'dsaads');

-- --------------------------------------------------------

--
-- Table structure for table `kondisi_barang`
--

CREATE TABLE `kondisi_barang` (
  `id` int(11) NOT NULL,
  `kondisi` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kondisi_barang`
--

INSERT INTO `kondisi_barang` (`id`, `kondisi`) VALUES
(1, 'BAIK'),
(2, 'RUSAK'),
(3, 'HILANG');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int(11) NOT NULL,
  `tgl_peminjaman` date NOT NULL,
  `tgl_pengembalian` date NOT NULL,
  `kode_barang` varchar(60) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `Keterangan` text NOT NULL,
  `nama_peminjam` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`) VALUES
(1, 'Administrator'),
(2, 'User');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `permission_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `page_name` varchar(255) NOT NULL,
  `action_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`permission_id`, `role_id`, `page_name`, `action_name`) VALUES
(382, 1, 'barang', 'list'),
(383, 1, 'barang', 'view'),
(384, 1, 'barang', 'add'),
(385, 1, 'barang', 'edit'),
(386, 1, 'barang', 'editfield'),
(387, 1, 'barang', 'delete'),
(388, 1, 'barang', 'import_data'),
(389, 1, 'ruangan', 'list'),
(390, 1, 'ruangan', 'view'),
(391, 1, 'ruangan', 'add'),
(392, 1, 'ruangan', 'edit'),
(393, 1, 'ruangan', 'editfield'),
(394, 1, 'ruangan', 'delete'),
(395, 1, 'kondisi_barang', 'list'),
(396, 1, 'kondisi_barang', 'view'),
(397, 1, 'kondisi_barang', 'add'),
(398, 1, 'kondisi_barang', 'edit'),
(399, 1, 'kondisi_barang', 'editfield'),
(400, 1, 'kondisi_barang', 'delete'),
(401, 1, 'user', 'list'),
(402, 1, 'user', 'view'),
(403, 1, 'user', 'add'),
(404, 1, 'user', 'edit'),
(405, 1, 'user', 'editfield'),
(406, 1, 'user', 'delete'),
(407, 1, 'user', 'userregister'),
(408, 1, 'user', 'accountedit'),
(409, 1, 'user', 'accountview'),
(410, 1, 'role_permissions', 'list'),
(411, 1, 'role_permissions', 'view'),
(412, 1, 'role_permissions', 'add'),
(413, 1, 'role_permissions', 'edit'),
(414, 1, 'role_permissions', 'editfield'),
(415, 1, 'role_permissions', 'delete'),
(416, 1, 'roles', 'list'),
(417, 1, 'roles', 'view'),
(418, 1, 'roles', 'add'),
(419, 1, 'roles', 'edit'),
(420, 1, 'roles', 'editfield'),
(421, 1, 'roles', 'delete'),
(422, 1, 'peminjaman', 'list'),
(423, 1, 'peminjaman', 'view'),
(424, 1, 'peminjaman', 'add'),
(425, 1, 'peminjaman', 'edit'),
(426, 1, 'peminjaman', 'editfield'),
(427, 1, 'peminjaman', 'delete'),
(428, 1, 'buku', 'list'),
(429, 1, 'buku', 'view'),
(430, 1, 'buku', 'add'),
(431, 1, 'buku', 'edit'),
(432, 1, 'buku', 'editfield'),
(433, 1, 'buku', 'delete'),
(434, 1, 'tanah', 'list'),
(435, 1, 'tanah', 'view'),
(436, 1, 'tanah', 'add'),
(437, 1, 'tanah', 'edit'),
(438, 1, 'tanah', 'editfield'),
(439, 1, 'tanah', 'delete'),
(440, 2, 'barang', 'list'),
(441, 2, 'barang', 'view'),
(442, 2, 'barang', 'add'),
(443, 2, 'barang', 'edit'),
(444, 2, 'barang', 'editfield'),
(445, 2, 'barang', 'import_data'),
(446, 2, 'ruangan', 'list'),
(447, 2, 'ruangan', 'view'),
(448, 2, 'ruangan', 'add'),
(449, 2, 'ruangan', 'edit'),
(450, 2, 'ruangan', 'editfield'),
(468, 1, 'kib_d', 'list'),
(469, 1, 'kib_d', 'edit'),
(470, 1, 'kib_d', 'add'),
(471, 1, 'kib_d', 'view'),
(472, 1, 'kib_d', 'delete');

-- --------------------------------------------------------

--
-- Table structure for table `ruangan`
--

CREATE TABLE `ruangan` (
  `id` int(11) NOT NULL,
  `nama_ruangan` varchar(100) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `Kode_Gedung` varchar(55) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ruangan`
--

INSERT INTO `ruangan` (`id`, `nama_ruangan`, `foto`, `Kode_Gedung`) VALUES
(1, 'KEPALA SEKOLAH', '', ''),
(2, 'WAKIL KEPSEK', '', ''),
(3, 'RUANG TATA USAHA', '', ''),
(4, 'RUANG TAMU', '', ''),
(5, 'RUANG BK', '', ''),
(6, 'RUANG UKS', '', ''),
(7, 'KOPRASI SEKOLAH', '', ''),
(8, 'LAB KOMPUTER 1', '', ''),
(9, 'LAB KOMPUTER 2', '', ''),
(10, 'LAB KOMPUTER 3', '', ''),
(11, 'GUDANG', '', ''),
(12, 'BENGKEL TKR 1', '', ''),
(13, 'BENGKEL TKR 2', '', ''),
(14, 'BENGKEL TSM 1', '', ''),
(15, 'BENGKEL TSM 2', '', ''),
(16, 'Masjid', '', ''),
(17, 'Taman Sekolak', '', ''),
(18, 'Lapangan Upacara', '', ''),
(19, 'APAPONITU', '6849919b73afa_Screenshot 2025-06-11 173537.png', 'APAAPAAAJAAA'),
(20, 'OBLOOA', '684991a125a5c_Screenshot 2025-06-11 185339.png', '1223332A'),
(21, 'OBLOOAaas', '', '1223332A'),
(31, 'OBLOOAzzxc', '68499148aedb0_Screenshot (7).png', '1223332A22');

-- --------------------------------------------------------

--
-- Table structure for table `tanah`
--

CREATE TABLE `tanah` (
  `id_tanah` int(11) NOT NULL,
  `nama_lokasi` varchar(50) NOT NULL,
  `kode_lokasi` varchar(25) NOT NULL,
  `luas_tanah` varchar(25) NOT NULL,
  `tahun_pengadaan` varchar(12) NOT NULL,
  `letak_alamat` varchar(150) NOT NULL,
  `tgl_sertifikat` date NOT NULL,
  `no_sertifikat` varchar(255) NOT NULL,
  `asal` varchar(255) NOT NULL,
  `harga` int(11) NOT NULL,
  `keterangan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tanah`
--

INSERT INTO `tanah` (`id_tanah`, `nama_lokasi`, `kode_lokasi`, `luas_tanah`, `tahun_pengadaan`, `letak_alamat`, `tgl_sertifikat`, `no_sertifikat`, `asal`, `harga`, `keterangan`) VALUES
(1, 'Tanah Bangunan Pendidikan ', '1.3.1.01.001.004.002', ' 21.000,00', '2007', 'Jl. Jend Sudirman Kel. Tambah Asri Kec. Tugu Mulyo Kab. Musi Rawas', '0000-00-00', 'Akte No. 594/52/TGM/2006', 'Pembelian', 112800, 'Tanah Sekolah SMKN Tugumulyo');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `login_session_key` varchar(255) DEFAULT NULL,
  `email_status` varchar(255) DEFAULT NULL,
  `password_expire_date` datetime DEFAULT '2022-03-05 00:00:00',
  `password_reset_key` varchar(255) DEFAULT NULL,
  `account_status` varchar(255) DEFAULT 'Pending',
  `user_role_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `email`, `photo`, `login_session_key`, `email_status`, `password_expire_date`, `password_reset_key`, `account_status`, `user_role_id`) VALUES
(1, 'admin', '$2y$10$AUhfAs.n3KAykI8KiVhy0OV4/2tQvCqklsdS3ZTU3FhJtyj00EQve', 'zulkhaidir82@gmail.com', 'http://localhost/aplikasisarpras/uploads/files/yumci_kt42197fq.png', NULL, NULL, '2022-03-05 00:00:00', NULL, 'Active', 1),
(3, 'user', '$2y$10$gbsPeoI17DvQfbMMWmq/guBEfnBlX3riGNe1jm4sr6ahEMsETrNsu', 'user@gmail.com', 'http://localhost/aplikasisarpras/uploads/files/jbwv0me95ca4r_2.png', NULL, NULL, '2022-03-05 00:00:00', NULL, 'Active', 2),
(4, 'Admin1', '$2y$10$lWYI8bObEPnCYQQDx2SyK.7wvaMmBWLvlM8g2F2X1eiyKr23Q.lxG', 'gabib@gmail.com', 'http://localhost/aplikasisarpras/uploads/files/th1kds_an2fbliz.jpg', NULL, NULL, '2022-03-05 00:00:00', NULL, 'Active', 1),
(5, 'habib12', '$2y$10$SchNQ8Sr5/UGF6nTj/XS3eyj4izMYNT1bmWB8e5iACP6oaA5IZpmO', 'Jhon@gmail.com', 'http://localhost/aplikasisarpras/uploads/files/7mdwhsnb3j9e4lq.jpg', NULL, NULL, '2022-03-05 00:00:00', NULL, 'Active', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`);

--
-- Indexes for table `gedung`
--
ALTER TABLE `gedung`
  ADD PRIMARY KEY (`id_gedung`);

--
-- Indexes for table `kib_d`
--
ALTER TABLE `kib_d`
  ADD PRIMARY KEY (`id_kib_d`);

--
-- Indexes for table `kondisi_barang`
--
ALTER TABLE `kondisi_barang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`),
  ADD UNIQUE KEY `role_name` (`role_name`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`permission_id`);

--
-- Indexes for table `ruangan`
--
ALTER TABLE `ruangan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tanah`
--
ALTER TABLE `tanah`
  ADD PRIMARY KEY (`id_tanah`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `gedung`
--
ALTER TABLE `gedung`
  MODIFY `id_gedung` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `kib_d`
--
ALTER TABLE `kib_d`
  MODIFY `id_kib_d` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `kondisi_barang`
--
ALTER TABLE `kondisi_barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `role_permissions`
--
ALTER TABLE `role_permissions`
  MODIFY `permission_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=477;

--
-- AUTO_INCREMENT for table `ruangan`
--
ALTER TABLE `ruangan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `tanah`
--
ALTER TABLE `tanah`
  MODIFY `id_tanah` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
