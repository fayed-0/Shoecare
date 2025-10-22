-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 29 Bulan Mei 2025 pada 13.08
-- Versi server: 10.4.11-MariaDB
-- Versi PHP: 7.4.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `Solevance`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `Layanan`
--

CREATE TABLE `Layanan` (
  `ID_Layanan` int(11) NOT NULL,
  `Nama_Layanan` varchar(100) NOT NULL,
  `Harga` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `Layanan`
--

INSERT INTO `Layanan` (`ID_Layanan`, `Nama_Layanan`, `Harga`) VALUES
(1, 'Fast Cleaning', '50000'),
(2, 'Deep Cleaning', '100000'),
(3, 'Premium Treatment', '120000'),
(4, 'Unyellowing', '140000');

-- --------------------------------------------------------

--
-- Struktur dari tabel `Pelanggan`
--

CREATE TABLE `Pelanggan` (
  `ID_Pelanggan` int(11) NOT NULL,
  `Nama_Lengkap` varchar(100) NOT NULL,
  `Alamat` text DEFAULT NULL,
  `No_HP` varchar(15) NOT NULL,
  `Email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `Pelanggan`
--

INSERT INTO `Pelanggan` (`ID_Pelanggan`, `Nama_Lengkap`, `Alamat`, `No_HP`, `Email`) VALUES
(1, 'Andi Wijayaya', 'Jl. Merdeka No. 12, Jakarta', '081234567890', 'andi.wijaya@gmail.com'),
(2, 'Budi Santoso', 'Jl. Sudirman No. 45, Bandung', '081298765432', 'budi.santoso@gmail.com'),
(3, 'Citra Dewi', 'Jl. Pahlawan No. 67, Surabaya', '081312345678', 'citra.dewi@gmail.com'),
(4, 'Dedi Pratama', 'Jl. Gatot Subroto No. 89, Medan', '081323456789', 'dedi.pratama@gmail.com'),
(5, 'Eka Sari', 'Jl. Diponegoro No. 34, Yogyakarta', '081334567890', 'eka.sari@gmail.com'),
(6, 'Fajar Nugroho', 'Jl. Ahmad Yani No. 56, Semarang', '081345678901', 'fajar.nugroho@gmail.com'),
(7, 'Gita Permata', 'Jl. Thamrin No. 78, Makassar', '081356789012', 'gita.permata@gmail.com'),
(8, 'Hadi Susanto', 'Jl. Hayam Wuruk No. 90, Malang', '081367890123', 'hadi.susanto@gmail.com'),
(9, 'Indah Kusuma', 'Jl. Surya Kencana No. 23, Bogor', '081378901234', 'indah.kusuma@gmail.com'),
(10, 'Joko Prasetyo', 'Jl. Kebon Jeruk No. 11, Tangerang', '081389012345', 'joko.prasetyo@gmail.com'),
(11, 'Kurniawan', 'Jl. Cendana No. 22, Bekasi', '081390123456', 'kurniawan@gmail.com'),
(12, 'Lina Marlina', 'Jl. Melati No. 33, Depok', '081301234567', 'lina.marlina@gmail.com'),
(13, 'Mulyadi', 'Jl. Anggrek No. 44, Palembang', '081312345679', 'mulyadi@gmail.com'),
(14, 'Nia Fitriani', 'Jl. Mawar No. 55, Balikpapan', '081323456780', 'nia.fitriani@gmail.com'),
(15, 'Oki Setiawan', 'Jl. Kenanga No. 66, Samarinda', '081334567891', 'oki.setiawan@gmail.com'),
(16, 'Putri Ayu', 'Jl. Flamboyan No. 77, Manado', '081345678902', 'putri.ayu@gmail.com'),
(17, 'Rudi Hermawan', 'Jl. Dahlia No. 88, Pekanbaru', '081356789013', 'rudi.hermawan@gmail.com'),
(18, 'Sari Indah', 'Jl. Teratai No. 99, Banjarmasin', '081367890124', 'sari.indah@gmail.com'),
(19, 'Tono Wijaya', 'Jl. Kamboja No. 10, Denpasar', '081378901235', 'tono.wijaya@gmail.com'),
(20, 'Umi Kalsum', 'Jl. Sakura No. 20, Mataram', '081389012346', 'umi.kalsum@gmail.com'),
(22, 'fayed abdul hakim', 'jalan Cove 1 no 18', '08967654321', 'fayedabdulhakim@gmail.com'),
(25, 'ahmad fauzi', 'jalan Cove 1 no 19', '08967654456', 'fauzi@gmail.com'),
(26, 'ahmad fauziii', 'jalan Cove 1 no 11', '08967654826', 'fauziii@gmail.com'),
(27, 'Andi Wijayanto', 'jalan Cove 1 no 111', '08967654937', 'admilan@gmail.com'),
(28, 'rasya', 'graha bintaro jl kiwi 5 ', '081293093375', 'rasya@gmail.com'),
(29, 'Tiffani', 'komp BSD Foresta blok N 1', '089676542265', 'tiffani@gmail.com'),
(30, 'via', 'komp BSD Foresta blok N 2', '08736654321', 'via@gmail.com'),
(31, 'lisda', 'komp BSD Foresta blok N 3', '08969304456', 'lisda@gmail.com'),
(32, 'julia', 'komp BSD Foresta blok N 6', '081202893375', 'julia@gmail.com'),
(33, 'lita', 'komp BSD Foresta blok N 1', '08967658276', 'lita@gmail.com'),
(34, 'rackur', 'graha bintaro jl kiwi 12', '085215591828', 'rackur@gmail.com'),
(35, 'yusa', 'komp BSD Foresta blok N 13', '08967654936', 'yuuusa@gmail.com'),
(36, 'yuskurr', 'komp BSD Foresta blok N 13', '08967654086', 'yuskur@gmail.com'),
(37, 'yuskurrr', 'komp BSD Foresta blok N 19', '081293093089', 'yuskurrr@gmail.com'),
(38, 'yuskurrr', 'komp BSD Foresta blok N 12', '089676593734', 'yuskurr@gmail.com'),
(44, 'fayed abdul Haaa', 'jalan Cove 1 no 18', '08967658203', 'fayedabduljsjshakim@gmail.com'),
(45, 'fayed abdul hakimgh', 'komp BSD Foresta blok N 1', '08967075937', 'fayedabdulhakimsdfghjk@gmail.com'),
(46, 'rezana', 'komp BSD Foresta blok N 19', '08967656391', 'rezana@gmail.com'),
(47, 'samkur', 'komp BSD Foresta blok N 12', '089676542222', 'samkur@gmail.com'),
(49, 'samkur', 'komp BSD Foresta blok N 12', '089676541111', 'samkurrr@gmail.com'),
(52, 'samkurrrrrr', 'komp BSD Foresta blok N 12', '081116541111', 'samuelkurr@gmail.com'),
(53, 'ratna', 'komp BSD Foresta blok N 23', '08983046321', 'ratna@gmail.com'),
(54, 'faris', 'graha bintaro jl kiwi 2 no 32', '089603784620', 'faris@gmail.com');

-- --------------------------------------------------------

--
-- Struktur dari tabel `Pembayaran`
--

CREATE TABLE `Pembayaran` (
  `ID_Pembayaran` int(11) NOT NULL,
  `ID_Pesanan` int(11) NOT NULL,
  `ID_Pelanggan` int(11) NOT NULL,
  `Nama_Lengkap` varchar(100) NOT NULL,
  `Metode_Pembayaran` enum('COD','Transfer') NOT NULL,
  `Jumlah` decimal(10,2) NOT NULL,
  `Tanggal_Pembayaran` date DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `Pembayaran`
--

INSERT INTO `Pembayaran` (`ID_Pembayaran`, `ID_Pesanan`, `ID_Pelanggan`, `Nama_Lengkap`, `Metode_Pembayaran`, `Jumlah`, `Tanggal_Pembayaran`) VALUES
(10, 3, 3, 'Citra Dewi', 'COD', '120000.00', '2025-05-11'),
(11, 1, 1, 'Andi Wijaya', 'COD', '50000.00', '2025-05-11'),
(12, 2, 2, 'Budi Santoso', 'COD', '100000.00', '2025-05-11'),
(17, 32, 33, 'lita', 'COD', '50000.00', '2025-05-14'),
(18, 10, 10, 'Joko Prasetyo', 'COD', '100000.00', '2025-05-14'),
(19, 33, 34, 'rackur', 'COD', '140000.00', '2025-05-14'),
(20, 38, 52, 'samkurrrrrr', 'COD', '140000.00', '2025-05-24'),
(21, 30, 31, 'lisda', 'COD', '100000.00', '2025-05-24');

-- --------------------------------------------------------

--
-- Struktur dari tabel `Pesanan`
--

CREATE TABLE `Pesanan` (
  `ID_Pesanan` int(11) NOT NULL,
  `ID_Pelanggan` int(11) NOT NULL,
  `ID_Layanan` int(11) NOT NULL,
  `Tanggal_Pesanan` date NOT NULL,
  `Nama_Layanan` varchar(100) NOT NULL,
  `Harga` decimal(10,2) NOT NULL,
  `Status` enum('Menunggu','Diproses','Selesai') DEFAULT 'Menunggu',
  `Nama_Lengkap` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `Pesanan`
--

INSERT INTO `Pesanan` (`ID_Pesanan`, `ID_Pelanggan`, `ID_Layanan`, `Tanggal_Pesanan`, `Nama_Layanan`, `Harga`, `Status`, `Nama_Lengkap`) VALUES
(1, 1, 1, '2025-05-01', 'Fast Cleaning', '50000.00', 'Selesai', 'Andi Wijaya'),
(2, 2, 2, '2025-05-02', 'Deep Cleaning', '100000.00', 'Selesai', 'Budi Santoso'),
(3, 3, 3, '2025-05-03', 'Premium Treatment', '120000.00', 'Selesai', 'Citra Dewi'),
(4, 4, 4, '2025-05-07', 'Unyellowing', '130000.00', 'Diproses', 'Dedi Pratama'),
(5, 5, 1, '2025-05-10', 'Fast Cleaning', '50000.00', 'Diproses', 'Eka Sari'),
(6, 6, 2, '2025-05-10', 'Deep Cleaning', '100000.00', 'Menunggu', 'Fajar Nugroho'),
(7, 7, 3, '2025-05-10', 'Premium Treatment', '120000.00', 'Menunggu', 'Gita Permata'),
(8, 8, 4, '2025-05-11', 'Unyellowing', '130000.00', 'Diproses', 'Hadi Susanto'),
(9, 9, 1, '2025-05-11', 'Fast Cleaning', '50000.00', 'Menunggu', 'Indah Kusuma'),
(10, 10, 2, '2025-05-11', 'Deep Cleaning', '100000.00', 'Selesai', 'Joko Prasetyo'),
(11, 11, 3, '2025-05-12', 'Premium Treatment', '120000.00', 'Diproses', 'Kurniawan'),
(12, 12, 4, '2025-05-12', 'Unyellowing', '130000.00', 'Menunggu', 'Lina Marlina'),
(13, 13, 1, '2025-05-13', 'Fast Cleaning', '50000.00', 'Menunggu', 'Mulyadi'),
(14, 14, 2, '2025-05-13', 'Deep Cleaning', '100000.00', 'Diproses', 'Nia Fitriani'),
(15, 15, 3, '2025-05-13', 'Premium Treatment', '120000.00', 'Menunggu', 'Oki Setiawan'),
(16, 16, 4, '2025-05-13', 'Unyellowing', '130000.00', 'Menunggu', 'Putri Ayu'),
(17, 17, 1, '2025-05-13', 'Fast Cleaning', '50000.00', 'Menunggu', 'Rudi Hermawan'),
(18, 18, 2, '2025-05-09', 'Deep Cleaning', '100000.00', 'Menunggu', 'Sari Indah'),
(19, 19, 3, '2025-05-09', 'Premium Treatment', '120000.00', 'Menunggu', 'Tono Wijaya'),
(20, 20, 4, '2025-05-09', 'Unyellowing', '130000.00', 'Menunggu', 'Umi Kalsum'),
(30, 31, 2, '2025-05-10', 'Deep Cleaning', '100000.00', 'Selesai', 'lisda'),
(31, 32, 1, '2025-05-12', 'Fast Cleaning', '50000.00', 'Menunggu', 'julia'),
(32, 33, 1, '2025-05-01', 'Fast Cleaning', '50000.00', 'Selesai', 'lita'),
(33, 34, 4, '2025-05-19', 'Unyellowing', '140000.00', 'Selesai', 'rackur'),
(36, 45, 3, '2025-05-16', 'Premium Treatment', '120000.00', 'Menunggu', 'fayed abdul hakimgh'),
(37, 46, 4, '2025-05-16', 'Unyellowing', '140000.00', 'Menunggu', 'rezana'),
(38, 52, 4, '2025-05-16', 'Unyellowing', '140000.00', 'Selesai', 'samkurrrrrr'),
(39, 53, 1, '2025-05-22', 'Fast Cleaning', '50000.00', 'Diproses', 'ratna'),
(40, 54, 2, '2025-05-24', 'Deep Cleaning', '100000.00', 'Menunggu', 'faris');

--
-- Trigger `Pesanan`
--
DELIMITER $$
CREATE TRIGGER `after_pesanan_update` AFTER UPDATE ON `Pesanan` FOR EACH ROW BEGIN
    -- Cek jika status diubah menjadi 'Selesai'
    IF NEW.Status = 'Selesai' AND OLD.Status != 'Selesai' THEN
        -- Masukkan data ke tabel Pembayaran
        INSERT INTO Pembayaran (ID_Pesanan, ID_Pelanggan, Nama_Lengkap, Metode_Pembayaran, Jumlah)
        SELECT 
            NEW.ID_Pesanan,
            NEW.ID_Pelanggan,
            Pelanggan.Nama_Lengkap,
            'COD', -- Metode pembayaran default (bisa diubah sesuai kebutuhan)
            NEW.Harga
        FROM 
            Pelanggan
        WHERE 
            Pelanggan.ID_Pelanggan = NEW.ID_Pelanggan;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `birth_date` date NOT NULL,
  `address` text NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `full_name`, `birth_date`, `address`, `email`, `phone_number`, `password`, `created_at`) VALUES
(1, 'admin1', '2025-05-29', 'universitas multimedia nusantara', 'admin1@gmail.com', '089000000000', '$2y$10$KjxB6cgY0S1nnwrtZzMuhOGv69RnivrZztRqFN9uwyJ8gxdmxMDYy', '2025-05-29 10:05:58');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `Layanan`
--
ALTER TABLE `Layanan`
  ADD PRIMARY KEY (`ID_Layanan`);

--
-- Indeks untuk tabel `Pelanggan`
--
ALTER TABLE `Pelanggan`
  ADD PRIMARY KEY (`ID_Pelanggan`),
  ADD UNIQUE KEY `No_HP` (`No_HP`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indeks untuk tabel `Pembayaran`
--
ALTER TABLE `Pembayaran`
  ADD PRIMARY KEY (`ID_Pembayaran`),
  ADD KEY `ID_Pesanan` (`ID_Pesanan`),
  ADD KEY `ID_Pelanggan` (`ID_Pelanggan`);

--
-- Indeks untuk tabel `Pesanan`
--
ALTER TABLE `Pesanan`
  ADD PRIMARY KEY (`ID_Pesanan`),
  ADD KEY `ID_Pelanggan` (`ID_Pelanggan`),
  ADD KEY `pesanan_ibfk_2` (`ID_Layanan`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `Layanan`
--
ALTER TABLE `Layanan`
  MODIFY `ID_Layanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `Pelanggan`
--
ALTER TABLE `Pelanggan`
  MODIFY `ID_Pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT untuk tabel `Pembayaran`
--
ALTER TABLE `Pembayaran`
  MODIFY `ID_Pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `Pesanan`
--
ALTER TABLE `Pesanan`
  MODIFY `ID_Pesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `Pembayaran`
--
ALTER TABLE `Pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`ID_Pesanan`) REFERENCES `Pesanan` (`ID_Pesanan`),
  ADD CONSTRAINT `pembayaran_ibfk_2` FOREIGN KEY (`ID_Pelanggan`) REFERENCES `Pelanggan` (`ID_Pelanggan`);

--
-- Ketidakleluasaan untuk tabel `Pesanan`
--
ALTER TABLE `Pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`ID_Pelanggan`) REFERENCES `Pelanggan` (`ID_Pelanggan`),
  ADD CONSTRAINT `pesanan_ibfk_2` FOREIGN KEY (`ID_Layanan`) REFERENCES `Layanan` (`ID_Layanan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
