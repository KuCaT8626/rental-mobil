-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 24, 2025 at 04:55 AM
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
-- Database: `codekop_free_rental_mobil`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id_booking` int NOT NULL,
  `kode_booking` varchar(255) NOT NULL,
  `id_login` int NOT NULL,
  `id_mobil` int NOT NULL,
  `ktp` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `no_tlp` varchar(15) NOT NULL,
  `tanggal` varchar(255) NOT NULL,
  `lama_sewa` int NOT NULL,
  `total_harga` int NOT NULL,
  `konfirmasi_pembayaran` varchar(255) NOT NULL,
  `tgl_input` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id_booking`, `kode_booking`, `id_login`, `id_mobil`, `ktp`, `nama`, `alamat`, `no_tlp`, `tanggal`, `lama_sewa`, `total_harga`, `konfirmasi_pembayaran`, `tgl_input`) VALUES
(5, '1737463028', 3, 12, '12345678910', 'Fandikk', 'Jl. Simo Kudus Gang 3 No. 22c', '0897654321', '2025-01-21', 7, 45500000, 'Pembayaran di terima', '2025-01-21'),
(6, '1737463219', 3, 11, '12345678910', 'Fandikk', 'Jl. Simo Kudus Gang 3 No. 22c', '0897654321', '2025-01-21', 5, 32500000, 'Pembayaran di terima', '2025-01-21'),
(7, '1739276701', 3, 10, '12345678910', 'Fandikk', 'Jl. Simo Kudus Gang 3 No. 22c', '0897654321', '2025-02-11', 7, 35000000, 'Pembayaran di terima', '2025-02-11'),
(8, '1739330970', 5, 11, '064567890', 'Wiwin Susanti', 'jl simo kwgaean gang buntu lor ', '088217429318', '2025-02-12', 5, 32500000, 'Pembayaran di terima', '2025-02-12'),
(32, '1740371820', 3, 16, '12345678910', 'Fandikk', 'Jl. Simo Kudus Gang 3 No. 22c', '0897654321', '2025-02-24', 1, 1200887, 'Pembayaran di terima', '2025-02-24'),
(33, '1740372047', 3, 16, '12345678910', 'Fandikk', 'Jl. Simo Kudus Gang 3 No. 22c', '0897654321', '2025-02-24', 1, 1200000, 'Sedang di proses', '2025-02-24');

-- --------------------------------------------------------

--
-- Table structure for table `infoweb`
--

CREATE TABLE `infoweb` (
  `id` int NOT NULL,
  `nama_rental` varchar(255) DEFAULT NULL,
  `telp` varchar(15) DEFAULT NULL,
  `alamat` text,
  `email` varchar(255) DEFAULT NULL,
  `no_rek` text,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `infoweb`
--

INSERT INTO `infoweb` (`id`, `nama_rental`, `telp`, `alamat`, `email`, `no_rek`, `updated_at`) VALUES
(1, 'RenTri', '088217567906', 'Jl. Belakang Bonbin Pas No. 23abc', 'muhammadtrisuhartono@gmail.com', 'BRI: 115601080857508', '2022-01-24 04:57:29');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id_login` int NOT NULL,
  `nama_pengguna` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id_login`, `nama_pengguna`, `username`, `password`, `level`) VALUES
(1, 'Tri', 'admin', '21232f297a57a5a743894a0e4a801fc3', 'admin'),
(3, 'Fandikk', 'user', 'ee11cbb19052e40b07aac0ca060c23ee', 'pengguna'),
(4, 'Lukman Wahyu', 'todd', '6d6be013e852ed8d5f44270589022fd7', 'pengguna'),
(5, 'Wiwin Susanti', 'wie', 'b6d67c9a0571394fc265616f7f47f9fb', 'pengguna');

-- --------------------------------------------------------

--
-- Table structure for table `mobil`
--

CREATE TABLE `mobil` (
  `id_mobil` int NOT NULL,
  `no_plat` varchar(255) NOT NULL,
  `merk` varchar(255) NOT NULL,
  `harga` int NOT NULL,
  `deskripsi` varchar(500) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `status` varchar(255) NOT NULL,
  `gambar` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mobil`
--

INSERT INTO `mobil` (`id_mobil`, `no_plat`, `merk`, `harga`, `deskripsi`, `status`, `gambar`) VALUES
(8, 'L 0987 TT', 'ALPHARD RT', 1200000, 'Toyota Alphard adalah MPV mewah dengan desain elegan dan kabin luas yang menawarkan kenyamanan premium. Dilengkapi dengan fitur canggih seperti captain seat, dual sunroof, dan sistem hiburan modern, Alphard sangat cocok untuk perjalanan bisnis, keluarga, atau acara spesial. Performa mesin yang bertenaga serta suspensi yang nyaman menjadikan setiap perjalanan lebih menyenangkan.', 'Tersedia', '1737253187.png'),
(9, 'L 9876 PPK', 'TESLA MODEL 1', 4000000, 'Tesla Model 1 adalah sedan listrik modern dengan desain futuristik dan performa tinggi. Ditenagai oleh motor listrik bertenaga, menawarkan akselerasi cepat, berkendara tanpa emisi, dan teknologi autopilot canggih. Interiornya minimalis dengan layar sentuh besar yang mengontrol berbagai fitur. Cocok untuk perjalanan bisnis atau liburan dengan pengalaman berkendara yang nyaman dan ramah lingkungan.', 'Tersedia', '1737260788.png'),
(10, 'L 5678 KNT', 'BMW X1', 5000000, 'BMW X1 adalah SUV mewah dengan desain sporty dan performa dinamis. Ditenagai mesin bertenaga dan fitur teknologi canggih, X1 menawarkan kenyamanan berkendara di berbagai medan. Interiornya elegan dengan ruang kabin luas, sistem infotainment modern, dan fitur keselamatan lengkap. Cocok untuk perjalanan bisnis maupun liburan dengan gaya yang premium.', 'Tersedia', '1737260983.png'),
(11, 'L 5432 KKT', 'NISSAN GTR R35', 6500000, 'Nissan GTR R35 adalah mobil sport legendaris dengan desain agresif dan performa luar biasa. Ditenagai mesin 3.8L V6 Twin-Turbo, GTR R35 mampu menghasilkan tenaga besar dengan akselerasi yang cepat. Dilengkapi dengan teknologi canggih dan sistem aerodinamis yang optimal, mobil ini menawarkan pengalaman berkendara yang mendebarkan. Cocok bagi Anda yang menginginkan kecepatan dan sensasi berkendara kelas supercar.', 'Tersedia', '1737261302.png'),
(12, 'L 8626 BAI', 'TOYOTA GR SUPRA', 6500000, 'Toyota GR Supra adalah mobil sport ikonik dengan desain aerodinamis dan performa bertenaga. Ditenagai mesin 3.0L Turbocharged, GR Supra menawarkan akselerasi cepat dan handling presisi. Interiornya modern dengan fitur canggih yang meningkatkan kenyamanan dan pengalaman berkendara. Cocok bagi pecinta kecepatan yang ingin merasakan sensasi berkendara sporty dan elegan.', 'Tersedia', '1737261432.png'),
(16, 'L 3367 MMM', 'CIVIC TURBO', 1200000, 'Honda Civic Turbo adalah mobil sedan sporty dengan desain modern dan performa bertenaga. Ditenagai mesin 1.5L VTEC Turbo, Civic Turbo memberikan akselerasi responsif dan efisiensi bahan bakar yang optimal. Interiornya mewah dengan fitur canggih seperti layar infotainment, kamera belakang, dan sistem keselamatan lengkap. Cocok untuk perjalanan bisnis maupun liburan dengan gaya yang elegan dan nyaman.', 'Tersedia', '1740365093.png');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int NOT NULL,
  `id_booking` int NOT NULL,
  `no_rekening` int NOT NULL,
  `nama_rekening` varchar(255) NOT NULL,
  `nominal` int NOT NULL,
  `tanggal` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_booking`, `no_rekening`, `nama_rekening`, `nominal`, `tanggal`) VALUES
(7, 5, 987654321, 'Fandikk', 46000000, '2025-01-21'),
(8, 6, 987654321, 'Fandikk', 33000000, '2025-01-21'),
(9, 6, 987654321, 'Fandikk', 33000000, '2025-01-21'),
(10, 7, 987654321, 'Fandikk', 36000000, '2025-02-11'),
(11, 8, 983456789, 'Wiwin Susanti', 32500432, '2025-02-12'),
(19, 32, 987654321, 'Fandikk', 1200000, '2025-02-24'),
(20, 33, 987654321, 'Fandikk', 1200000, '2025-02-24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id_booking`),
  ADD KEY `fk_booking_login` (`id_login`),
  ADD KEY `fk_booking_mobil` (`id_mobil`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id_login`);

--
-- Indexes for table `mobil`
--
ALTER TABLE `mobil`
  ADD PRIMARY KEY (`id_mobil`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `fk_pembayaran_booking` (`id_booking`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id_booking` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id_login` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `mobil`
--
ALTER TABLE `mobil`
  MODIFY `id_mobil` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `fk_booking_login` FOREIGN KEY (`id_login`) REFERENCES `login` (`id_login`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_booking_mobil` FOREIGN KEY (`id_mobil`) REFERENCES `mobil` (`id_mobil`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_booking` FOREIGN KEY (`id_booking`) REFERENCES `booking` (`id_booking`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
