-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 09 Des 2023 pada 09.30
-- Versi server: 10.4.11-MariaDB
-- Versi PHP: 7.4.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sia2`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `akun`
--

CREATE TABLE `akun` (
  `id_akun` char(11) NOT NULL,
  `nama_akun` varchar(255) DEFAULT NULL,
  `tipe_akun` enum('nominal','rill') DEFAULT NULL COMMENT 'tipe akun dalam akuntansi'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `akun`
--

INSERT INTO `akun` (`id_akun`, `nama_akun`, `tipe_akun`) VALUES
('23082500001', 'Aset Lancar-Aktiva', 'rill'),
('23082500002', 'Aset Tidak Lancar-Aktiva', 'rill'),
('23082500003', 'Kewajiban Lancar-Hutang', 'rill'),
('23082500004', 'Kewajiban Tidak Lancar-Hutang', 'rill'),
('23082500005', 'Modal', 'rill'),
('23082500006', 'Pendapatan', 'nominal'),
('23082500007', 'Biaya', 'nominal');

-- --------------------------------------------------------

--
-- Struktur dari tabel `bahan`
--

CREATE TABLE `bahan` (
  `id_bahan` char(11) NOT NULL,
  `nama_bahan` varchar(255) DEFAULT NULL,
  `harga_satuan` decimal(10,0) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `bahan`
--

INSERT INTO `bahan` (`id_bahan`, `nama_bahan`, `harga_satuan`, `stok`) VALUES
('150820231', 'Tepung Beras', '14000', 193),
('1508202332', 'Tepung Tapioka', '13000', 200),
('1508202333', 'Bawang putih', '12000', 203),
('1508202335', 'Penyedap rasa', '3500', 21),
('1508202336', 'Minyak goreng', '14000', 20),
('1508202337', 'Kulit patin', '14000', 201),
('1508202338', 'Ikan Lele', '18000', 35),
('1508202339', 'Ikan Teri', '16000', 210),
('1508202340', 'Ikan Wader', '23000', 201),
('1508202341', 'Tepung maizena 200 grm', '2500', 42),
('1508202342', 'Jahe 1 kg', '17000', 24),
('1508202343', 'Kunyit', '12000', 209),
('1508202344', 'Ketumbar', '9000', 133),
('1508202345', 'Pewarna Makanan Putih', '34000', 25),
('1508202346', 'Baking Powder', '9000', 184),
('25112023047', 'Garam 100 gr', '5000', 1021);

-- --------------------------------------------------------

--
-- Struktur dari tabel `bukti_transaksi`
--

CREATE TABLE `bukti_transaksi` (
  `id_bukti` char(11) NOT NULL,
  `id_transaksi` char(11) NOT NULL,
  `tanggal_bukti` datetime NOT NULL,
  `foto` varchar(100) NOT NULL,
  `keterangan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `bukti_transaksi`
--

INSERT INTO `bukti_transaksi` (`id_bukti`, `id_transaksi`, `tanggal_bukti`, `foto`, `keterangan`) VALUES
('23111100001', '150820231', '2023-11-11 00:00:00', 'db2.png', 'Penjualan Produk'),
('23111100002', '150820231', '2023-11-11 00:00:00', 'screen-05_34_4327_02_20222.png', 'Pembelian Bahan Produk'),
('23111100003', '150820231', '2023-11-11 00:00:00', 'a.png', 'Penjualan Produk'),
('23111100004', '150820231', '2023-11-11 00:00:00', '26.png', 'Pembelian Bahan Produk'),
('23111100005', '150820231', '2023-11-11 00:00:00', '', 'Penjualan Produk'),
('23111100006', '150820231', '2023-11-11 00:00:00', '', 'Penjualan Produk'),
('23111100007', '150820231', '2023-11-11 00:00:00', '112.png', 'Penjualan Produk'),
('23111100008', '150820231', '2023-11-11 00:00:00', '27.png', 'Penjualan Produk'),
('23111100009', '150820231', '2023-11-11 00:00:00', '28.png', 'Pembelian Bahan Produk'),
('23111100010', '150820231', '2023-11-11 00:00:00', '', 'Penjualan Produk'),
('23111100011', '150820231', '2023-11-11 00:00:00', '113.png', 'Penjualan Produk'),
('23111100012', '150820231', '2023-11-11 00:00:00', '', 'Pembelian Bahan Produk'),
('23111100013', '150820231', '2023-11-11 00:00:00', '', 'Pembelian Bahan Produk'),
('23111100014', '150820231', '2023-11-11 00:00:00', '', 'Penjualan Produk'),
('23111100015', '150820231', '2023-11-11 00:00:00', '', 'Penjualan Produk'),
('23111100016', '150820231', '2023-11-11 00:00:00', '', 'Penjualan Produk'),
('23111100017', '150820231', '2023-11-11 00:00:00', '', 'Pembelian Bahan Produk'),
('23111100018', '150820231', '2023-11-11 00:00:00', '29.png', 'Penjualan Produk'),
('23111100019', '150820231', '2023-11-11 00:00:00', '', 'Pembelian Bahan Produk'),
('23111100020', '150820231', '2023-11-11 00:00:00', '', 'Penjualan Produk'),
('23111100021', '150820231', '2023-11-11 00:00:00', '', 'Penjualan Produk'),
('23111100022', '150820231', '2023-11-11 00:00:00', '', 'Penjualan Produk'),
('23111100023', '150820231', '2023-11-11 00:00:00', '', 'Penjualan Produk'),
('23111100024', '150820231', '2023-11-11 00:00:00', '', 'Penjualan Produk'),
('23111100025', '150820231', '2023-11-11 00:00:00', '', 'Pembelian Bahan Produk'),
('23111100026', '150820231', '2023-11-11 00:00:00', '', 'Penjualan Produk'),
('23111100027', '150820231', '2023-11-11 00:00:00', '', 'Pembelian Bahan Produk'),
('23111100028', '150820231', '2023-11-11 00:00:00', '210.png', 'Penjualan Produk'),
('23111200001', '150820231', '2023-11-12 00:00:00', '', 'Pembelian Bahan Produk'),
('23111300001', '150820231', '2023-11-13 00:00:00', '', 'Penjualan Produk'),
('23111300002', '150820231', '2023-11-13 00:00:00', '', 'Pembelian Bahan Produk'),
('23111400001', '150820231', '2023-11-14 00:00:00', '114.png', 'Pembelian Bahan Produk'),
('23111700001', '150820231', '2023-11-17 00:00:00', '', 'Penjualan Produk'),
('23111800001', '150820231', '2023-11-18 00:00:00', '', 'Pembelian Bahan Produk'),
('23111900001', '150820231', '2023-11-19 00:00:00', '', 'Penjualan Produk'),
('23112500001', '25112023001', '2023-11-25 00:00:00', '', 'Penjualan Produk'),
('23112600001', '25112023001', '2023-11-26 00:00:00', '', 'Pembelian Bahan Produk'),
('23112600002', '25112023001', '2023-11-26 00:00:00', '', 'Pembelian Bahan Produk'),
('23112600003', '25112023001', '2023-11-26 00:00:00', '', 'Penjualan Produk'),
('23112600004', '25112023001', '2023-11-26 00:00:00', '', 'Pembelian Bahan Produk'),
('23112600005', '25112023001', '2023-11-26 00:00:00', '', 'Penjualan Produk'),
('23112600006', '25112023001', '2023-11-26 00:00:00', '', 'Penjualan Produk'),
('23112700001', '25112023001', '2023-11-27 00:00:00', '', 'Pembelian Bahan Produk'),
('23112800001', '25112023001', '2023-11-28 00:00:00', '', 'Pembelian Bahan Produk'),
('23112800002', '25112023001', '2023-11-28 00:00:00', '', 'Pembelian Bahan Produk'),
('23112800003', '25112023001', '2023-11-28 00:00:00', '', 'Pembelian Bahan Produk'),
('23112800004', '25112023001', '2023-11-28 00:00:00', '', 'Pembelian Bahan Produk'),
('23112800005', '25112023001', '2023-11-28 00:00:00', '', 'Penjualan Produk'),
('23113000001', '25112023001', '2023-11-30 00:00:00', '', 'Pembelian Bahan Produk'),
('23113000002', '25112023001', '2023-11-30 00:00:00', '', 'Pembelian Bahan Produk'),
('23113000003', '25112023001', '2023-11-30 00:00:00', '', 'Pembelian Bahan Produk'),
('23113000004', '25112023001', '2023-11-30 00:00:00', '', 'Pembelian Bahan Produk'),
('23113000005', '25112023001', '2023-11-30 00:00:00', '', 'Pembelian Bahan Produk'),
('23113000006', '25112023001', '2023-11-30 00:00:00', '', 'Pembelian Bahan Produk'),
('23113000007', '25112023001', '2023-11-30 00:00:00', '', 'Pembelian Bahan Produk'),
('23113000008', '25112023001', '2023-11-30 00:00:00', '', 'Pembelian Bahan Produk'),
('23113000009', '25112023001', '2023-11-30 00:00:00', '', 'Pembelian Bahan Produk'),
('23113000010', '25112023001', '2023-11-30 00:00:00', '', 'Pembelian Bahan Produk'),
('23113000011', '25112023001', '2023-11-30 00:00:00', '', 'Pembelian Bahan Produk'),
('23113000012', '25112023001', '2023-11-30 00:00:00', '', 'Pembelian Bahan Produk'),
('23113000013', '25112023001', '2023-11-30 00:00:00', '', 'Penjualan Produk'),
('23113000014', '25112023001', '2023-11-30 00:00:00', '', 'Pembelian Bahan Produk'),
('23113000015', '25112023001', '2023-11-30 00:00:00', '', 'Pembelian Bahan Produk'),
('23113000016', '25112023001', '2023-11-30 00:00:00', '', 'Pembelian Bahan Produk'),
('23113000017', '25112023001', '2023-11-30 00:00:00', '', 'Pembelian Bahan Produk'),
('23113000018', '25112023001', '2023-11-30 00:00:00', '', 'Pembelian Bahan Produk'),
('23113000019', '25112023001', '2023-11-30 00:00:00', '', 'Pembelian Bahan Produk'),
('23113000020', '25112023001', '2023-11-30 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100001', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100002', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100003', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100004', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100005', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100006', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100007', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100008', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100009', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100010', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100011', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100012', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100013', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100014', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100015', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100016', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100017', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100018', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100019', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100020', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100021', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100022', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100023', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100024', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100025', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100026', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100027', '25112023001', '2023-12-01 00:00:00', '', 'Pembelian Bahan Produk'),
('23120100028', '25112023001', '2023-12-01 00:00:00', '115.png', 'Pembelian Bahan Produk'),
('23120100029', '25112023001', '2023-12-01 00:00:00', 'db3.png', 'Penjualan Produk'),
('23120200001', '25112023001', '2023-12-02 00:00:00', '', 'Pembelian Bahan Produk'),
('23120200002', '25112023001', '2023-12-02 00:00:00', '', 'Pembelian Bahan Produk'),
('23120200003', '25112023001', '2023-12-02 00:00:00', '', 'Pembelian Bahan Produk'),
('23120200004', '25112023001', '2023-12-02 00:00:00', '', 'Pembelian Bahan Produk'),
('23120200005', '25112023001', '2023-12-02 00:00:00', '', 'Pembelian Bahan Produk'),
('23120200006', '25112023001', '2023-12-02 00:00:00', '', 'Pembelian Bahan Produk'),
('23120200007', '25112023001', '2023-12-02 00:00:00', '', 'Pembelian Bahan Produk'),
('23120200008', '25112023001', '2023-12-02 00:00:00', '', 'Pembelian Bahan Produk'),
('23120200009', '25112023001', '2023-12-02 00:00:00', '', 'Penjualan Produk'),
('23120200010', '25112023001', '2023-12-02 00:00:00', '', 'Penjualan Produk'),
('23120200011', '25112023001', '2023-12-02 00:00:00', '', 'Penjualan Produk'),
('23120200012', '25112023001', '2023-12-02 00:00:00', '', 'Pembelian Bahan Produk'),
('23120200013', '25112023001', '2023-12-02 00:00:00', '', 'Penjualan Produk'),
('23120200014', '25112023001', '2023-12-02 00:00:00', '', 'Pembelian Bahan Produk'),
('23120200015', '25112023001', '2023-12-02 11:09:59', '', 'Pembelian Bahan Produk'),
('23120400001', '25112023001', '2023-12-04 08:57:54', '', 'Penjualan Produk'),
('23120400002', '25112023001', '2023-12-04 09:28:17', '', 'Pembelian Bahan Produk'),
('23120400003', '25112023001', '2023-12-04 09:28:31', '', 'Penjualan Produk'),
('23120700001', '25112023001', '2023-12-07 09:06:57', '', 'Penjualan Produk'),
('23120700002', '25112023001', '2023-12-07 09:07:36', '', 'Penjualan Produk'),
('23120700003', '25112023001', '2023-12-07 11:02:52', '', 'Penjualan Produk'),
('23120700004', '25112023001', '2023-12-07 21:38:28', '', 'Penjualan Produk'),
('23120700005', '25112023001', '2023-12-07 21:38:48', '', 'Penjualan Produk'),
('23120800001', '25112023001', '2023-12-08 08:03:21', '', 'Penjualan Produk'),
('23120900001', '25112023001', '2023-12-09 09:14:30', 'screen-05_45_4127_02_2022_-_Copy.png', 'Penjualan Produk');

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku_besar`
--

CREATE TABLE `buku_besar` (
  `id_buku_besar` char(11) NOT NULL,
  `id_akun` char(11) DEFAULT NULL,
  `tanggal_transaksi` datetime DEFAULT NULL,
  `saldo_awal` decimal(10,0) DEFAULT NULL,
  `debit` decimal(10,0) DEFAULT NULL,
  `kredit` decimal(10,0) DEFAULT NULL,
  `saldo_akhir` decimal(10,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `buku_besar`
--

INSERT INTO `buku_besar` (`id_buku_besar`, `id_akun`, `tanggal_transaksi`, `saldo_awal`, `debit`, `kredit`, `saldo_akhir`) VALUES
('23120100001', '23082500001', '2023-12-01 21:26:02', '0', '2000', '0', '2000'),
('23120200001', '23082500001', '2023-12-02 03:32:07', '2000', '1000', '0', '3000'),
('23120200002', '23082500001', '2023-12-02 03:32:33', '3000', '2500', '0', '5500'),
('23120200003', '23082500001', '2023-12-02 08:05:26', '5500', '5000', '0', '10500'),
('23120200004', '23082500001', '2023-12-02 08:06:06', '10500', '0', '3500', '7000'),
('23120200005', '23082500001', '2023-12-02 08:06:54', '7000', '2000', '0', '9000'),
('23120200006', '23082500001', '2023-12-02 08:12:49', '9000', '0', '2500', '6500'),
('23120200007', '23082500001', '2023-12-02 11:09:59', '6500', '0', '3000', '3500'),
('23120200008', '23082500001', '2023-12-02 00:00:00', '3500', '0', '5000', '-1500'),
('23120200009', '23082500001', '2023-12-02 15:18:11', '3500', '0', '1000', '2500'),
('23120200010', '23082500001', '2023-12-02 15:22:25', '2500', '80000', '0', '82500'),
('23120200011', '23082500001', '2023-12-02 15:23:18', '82500', '80000', '0', '162500'),
('23120200012', '23082500001', '2023-12-02 22:12:17', '162500', '0', '1000', '161500'),
('23120200013', '23082500001', '2023-12-02 22:14:17', '161500', '0', '1', '161499'),
('23120200014', '23082500001', '2023-12-02 22:25:50', '161499', '0', '1', '161498'),
('23120300001', '23082500001', '2023-12-03 05:13:52', '161498', '0', '123', '161375'),
('23120300002', '23082500001', '2023-12-03 07:08:08', '161375', '0', '1000', '160375'),
('23120300003', '23082500001', '2023-12-03 07:12:44', '160375', '0', '123', '160252'),
('23120300004', '23082500001', '2023-12-03 07:18:46', '160252', '90000', '0', '250252'),
('23120300005', '23082500001', '2023-12-03 07:21:27', '250252', '20000', '0', '270252'),
('23120400001', '23082500001', '2023-12-04 08:57:54', '270252', '1000', '0', '271252'),
('23120400002', '23082500001', '2023-12-04 08:58:26', '271252', '0', '5000', '266252'),
('23120400003', '23082500001', '2023-12-04 09:28:17', '266252', '0', '5000', '261252'),
('23120400004', '23082500001', '2023-12-04 09:28:31', '261252', '0', '0', '261252'),
('23120400005', '23082500001', '2023-12-04 09:29:06', '261252', '0', '5000', '256252'),
('23120700001', '23082500001', '2023-12-07 09:06:57', '256252', '3500', '0', '259752'),
('23120700002', '23082500005', '2023-12-07 09:07:36', '0', '7500', '0', '7500'),
('23120700003', '23082500001', '2023-12-07 11:02:52', '259752', '1000', '0', '260752'),
('23120700004', '23082500001', '2023-12-07 21:38:28', '260752', '4500', '0', '265252'),
('23120700005', '23082500001', '2023-12-07 21:38:48', '265252', '0', '0', '265252'),
('23120800001', '23082500001', '2023-12-08 08:03:21', '265252', '25000', '0', '290252'),
('23120900001', '23082500001', '2023-12-09 09:03:00', '290252', '20000', '0', '310252'),
('23120900002', '23082500001', '2023-12-09 09:14:30', '310252', '4500', '0', '314752'),
('23120900003', '23082500001', '2023-12-09 09:15:05', '314752', '0', '20000', '294752');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_jurnal_penutup`
--

CREATE TABLE `detail_jurnal_penutup` (
  `id_detail_jurnal_penutup` char(11) NOT NULL,
  `id_jurnal_penutup` char(11) DEFAULT NULL,
  `id_akun` char(11) DEFAULT NULL,
  `debit` decimal(10,0) DEFAULT NULL,
  `kredit` decimal(10,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_pembelian`
--

CREATE TABLE `detail_pembelian` (
  `id_detail_pembelian` char(11) NOT NULL,
  `id_pembelian` char(11) DEFAULT NULL,
  `id_bahan` char(11) DEFAULT NULL,
  `nama_bahan` varchar(255) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `harga_beli` decimal(10,0) DEFAULT NULL,
  `sub_total` decimal(10,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `detail_pembelian`
--

INSERT INTO `detail_pembelian` (`id_detail_pembelian`, `id_pembelian`, `id_bahan`, `nama_bahan`, `jumlah`, `harga_beli`, `sub_total`) VALUES
('23120200001', '23120200001', '1508202335', 'Penyedap rasa', 1, '3500', '3500'),
('23120200002', '23120200002', '1508202341', 'Tepung maizena 200 grm', 1, '2500', '2500'),
('23120200003', '23120200003', '25112023047', 'Garam 100 gr', 1, '3000', '3000'),
('23120400001', '23120400001', '25112023047', 'Garam 100 gr', 1, '5000', '5000');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_penjualan`
--

CREATE TABLE `detail_penjualan` (
  `id_detail_penjualan` char(11) NOT NULL,
  `id_penjualan` char(11) DEFAULT NULL,
  `id_produk` char(11) DEFAULT NULL,
  `nama_produk` varchar(20) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `harga_jual` decimal(10,0) DEFAULT NULL,
  `sub_total` decimal(10,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `detail_penjualan`
--

INSERT INTO `detail_penjualan` (`id_detail_penjualan`, `id_penjualan`, `id_produk`, `nama_produk`, `jumlah`, `harga_jual`, `sub_total`) VALUES
('23120100001', '23120100001', '25112023100', 'Tahu gembos', 1, '1000', '1000'),
('23120100002', '23120100001', '2147483647', 'Tahu Lele', 1, '1000', '1000'),
('23120200001', '23120200001', '2147483647', 'Tahu Lele', 1, '1000', '1000'),
('23120200002', '23120200002', '1691376197', 'Keripik tulang lele', 1, '2500', '2500'),
('23120200003', '23120200003', '1691376197', 'Keripik tulang lele', 1, '2500', '2500'),
('23120200004', '23120200003', '1691376182', 'Keripik kulit patin', 1, '2500', '2500'),
('23120200005', '23120200004', '2147483647', 'Tahu Lele', 1, '1000', '1000'),
('23120200006', '23120200004', '25112023100', 'Tahu gembos', 1, '1000', '1000'),
('23120400001', '23120400001', '2147483647', 'Tahu Lele', 1, '1000', '1000'),
('23120400002', '23120400002', '25112023100', 'Tahu gembos', 1, '1000', '1000'),
('23120700001', '23120700001', '2147483647', 'Tahu Lele', 1, '1000', '1000'),
('23120700002', '23120700001', '1691376182', 'Keripik kulit patin', 1, '2500', '2500'),
('23120700003', '23120700002', '1691376162', 'Lele crispy', 1, '2500', '2500'),
('23120700004', '23120700002', '0', 'Teri crispy', 1, '5000', '5000'),
('23120700005', '23120700003', '2147483647', 'Tahu Lele', 1, '1000', '1000'),
('23120700006', '23120700003', '1691376214', 'Basreng 62', 1, '3500', '3500'),
('23120700007', '23120700004', '2147483647', 'Tahu Lele', 1, '1000', '1000'),
('23120700008', '23120700004', '1691376214', 'Basreng 62', 1, '3500', '3500'),
('23120800001', '23120800001', '1691376182', 'Keripik kulit patin', 10, '2500', '25000'),
('23120900001', '23120900001', '2147483647', 'Tahu Lele', 1, '1000', '1000'),
('23120900002', '23120900001', '1691376214', 'Basreng 62', 1, '3500', '3500');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis_transaksi`
--

CREATE TABLE `jenis_transaksi` (
  `id` char(11) NOT NULL,
  `nama` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `jenis_transaksi`
--

INSERT INTO `jenis_transaksi` (`id`, `nama`) VALUES
('25112023001', 'Tunai'),
('25112023002', 'Kredit');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jurnal`
--

CREATE TABLE `jurnal` (
  `id_jurnal` char(11) NOT NULL,
  `id_transaksi` char(11) DEFAULT NULL,
  `tanggal_jurnal` datetime DEFAULT NULL,
  `id_akun` char(11) DEFAULT NULL,
  `debet` double DEFAULT NULL,
  `kredit` double DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `jurnal`
--

INSERT INTO `jurnal` (`id_jurnal`, `id_transaksi`, `tanggal_jurnal`, `id_akun`, `debet`, `kredit`, `keterangan`) VALUES
('23120100001', '25112023001', '2023-12-01 21:26:02', '23082500001', 2000, 0, 'Penjualan Produk'),
('23120100002', '25112023001', '2023-12-01 21:26:02', '23082500001', 0, 2000, 'Saldo Debet Penjualan Produk'),
('23120200001', '25112023001', '2023-12-02 03:32:07', '23082500001', 1000, 0, 'Penjualan Produk'),
('23120200002', '25112023001', '2023-12-02 03:32:07', '23082500001', 0, 1000, 'Saldo Debet Penjualan Produk'),
('23120200003', '25112023001', '2023-12-02 03:32:33', '23082500001', 2500, 0, 'Penjualan Produk'),
('23120200004', '25112023001', '2023-12-02 03:32:33', '23082500001', 0, 2500, 'Saldo Debet Penjualan Produk'),
('23120200005', '25112023001', '2023-12-02 08:05:26', '23082500001', 5000, 0, 'Penjualan Produk'),
('23120200006', '25112023001', '2023-12-02 08:05:26', '23082500001', 0, 5000, 'Saldo Debet Penjualan Produk'),
('23120200007', '25112023001', '2023-12-02 08:06:06', '23082500001', 0, 3500, 'Pembelian Bahan Produk'),
('23120200008', '25112023001', '2023-12-02 08:06:06', '23082500001', 3500, 0, 'Saldo Kredit Pembelian Bahan Produk'),
('23120200009', '25112023001', '2023-12-02 08:06:54', '23082500001', 2000, 0, 'Penjualan Produk'),
('23120200010', '25112023001', '2023-12-02 08:06:54', '23082500001', 0, 2000, 'Saldo Debet Penjualan Produk'),
('23120200011', '25112023001', '2023-12-02 08:12:49', '23082500001', 0, 2500, 'Pembelian Bahan Produk'),
('23120200012', '25112023001', '2023-12-02 08:12:49', '23082500001', 2500, 0, 'Saldo Kredit Pembelian Bahan Produk'),
('23120200013', '25112023001', '2023-12-02 11:09:59', '23082500001', 0, 3000, 'Pembelian Bahan Produk'),
('23120200014', '25112023001', '2023-12-02 11:09:59', '23082500001', 3000, 0, 'Saldo Kredit Pembelian Bahan Produk'),
('23120200015', '25112023001', '2023-12-02 00:00:00', '23082500001', 0, 5000, 'Saldo Kredit -'),
('23120200016', '25112023001', '2023-12-02 00:00:00', '23082500001', 5000, 0, 'Saldo Debit -'),
('23120200017', '25112023001', '2023-12-02 15:18:11', '23082500001', 0, 1000, 'Saldo Kredit Gaji Karyawan'),
('23120200018', '25112023001', '2023-12-02 15:18:11', '23082500001', 1000, 0, 'Saldo Debit Gaji Karyawan'),
('23120200019', '25112023001', '2023-12-02 15:22:25', '23082500001', 80000, 0, 'Saldo Debit -'),
('23120200020', '25112023001', '2023-12-02 15:22:25', '23082500001', 0, 80000, 'Saldo Kredit -'),
('23120200021', '25112023001', '2023-12-02 15:23:18', '23082500001', 80000, 0, 'Saldo Debit -'),
('23120200022', '25112023001', '2023-12-02 15:23:18', '23082500001', 0, 80000, 'Saldo Kredit -'),
('23120200023', '25112023001', '2023-12-02 22:12:17', '23082500001', 0, 1000, 'Saldo Kredit Gaji Karyawan'),
('23120200024', '25112023001', '2023-12-02 22:12:17', '23082500001', 1000, 0, 'Saldo Debit Gaji Karyawan'),
('23120200025', '25112023001', '2023-12-02 22:14:17', '23082500001', 0, 1, 'Saldo Kredit a'),
('23120200026', '25112023001', '2023-12-02 22:14:17', '23082500001', 1, 0, 'Saldo Debit a'),
('23120200027', '25112023001', '2023-12-02 22:25:50', '23082500001', 0, 1, 'Saldo Kredit q'),
('23120200028', '25112023001', '2023-12-02 22:25:50', '23082500001', 1, 0, 'Saldo Debit q'),
('23120300001', '25112023001', '2023-12-03 05:13:52', '23082500001', 0, 123, 'Saldo Kredit a'),
('23120300002', '25112023001', '2023-12-03 05:13:52', '23082500001', 123, 0, 'Saldo Debit a'),
('23120300003', '25112023001', '2023-12-03 07:08:08', '23082500001', 0, 1000, 'Saldo Kredit a'),
('23120300004', '25112023001', '2023-12-03 07:08:08', '23082500001', 1000, 0, 'Saldo Debit a'),
('23120300005', '25112023001', '2023-12-03 07:12:44', '23082500001', 0, 123, 'Saldo Kredit a'),
('23120300006', '25112023001', '2023-12-03 07:12:44', '23082500001', 123, 0, 'Saldo Debit a'),
('23120300007', '25112023001', '2023-12-03 07:18:46', '23082500001', 90000, 0, 'Saldo Debit a'),
('23120300008', '25112023001', '2023-12-03 07:18:46', '23082500001', 0, 90000, 'Saldo Kredit a'),
('23120300009', '25112023001', '2023-12-03 07:21:27', '23082500001', 20000, 0, 'Saldo Debit -'),
('23120300010', '25112023001', '2023-12-03 07:21:27', '23082500001', 0, 20000, 'Saldo Kredit -'),
('23120400001', '25112023001', '2023-12-04 08:57:54', '23082500001', 1000, 0, 'Penjualan Produk'),
('23120400002', '25112023001', '2023-12-04 08:57:54', '23082500001', 0, 1000, 'Saldo Debet Penjualan Produk'),
('23120400003', '25112023001', '2023-12-04 08:58:26', '23082500001', 0, 5000, 'Saldo Kredit a'),
('23120400004', '25112023001', '2023-12-04 08:58:26', '23082500001', 5000, 0, 'Saldo Debit a'),
('23120400005', '25112023001', '2023-12-04 09:28:17', '23082500001', 0, 5000, 'Pembelian Bahan Produk'),
('23120400006', '25112023001', '2023-12-04 09:28:17', '23082500001', 5000, 0, 'Saldo Kredit Pembelian Bahan Produk'),
('23120400007', '25112023001', '2023-12-04 09:28:31', '23082500001', 0, 0, 'Penjualan Produk'),
('23120400008', '25112023001', '2023-12-04 09:28:31', '23082500001', 0, 0, 'Saldo Debet Penjualan Produk'),
('23120400009', '25112023001', '2023-12-04 09:29:06', '23082500001', 0, 5000, 'Saldo Kredit a'),
('23120400010', '25112023001', '2023-12-04 09:29:06', '23082500001', 5000, 0, 'Saldo Debit a'),
('23120700001', '25112023001', '2023-12-07 09:06:57', '23082500001', 3500, 0, 'Penjualan Produk'),
('23120700002', '25112023001', '2023-12-07 09:06:57', '23082500001', 0, 3500, 'Saldo Debet Penjualan Produk'),
('23120700003', '25112023001', '2023-12-07 09:07:36', '23082500005', 7500, 0, 'Penjualan Produk'),
('23120700004', '25112023001', '2023-12-07 09:07:36', '23082500005', 0, 7500, 'Saldo Debet Penjualan Produk'),
('23120700005', '25112023001', '2023-12-07 11:02:52', '23082500001', 1000, 0, 'Penjualan Produk'),
('23120700006', '25112023001', '2023-12-07 11:02:52', '23082500001', 0, 1000, 'Saldo Debet Penjualan Produk'),
('23120700007', '25112023001', '2023-12-07 21:38:28', '23082500001', 4500, 0, 'Penjualan Produk'),
('23120700008', '25112023001', '2023-12-07 21:38:28', '23082500001', 0, 4500, 'Saldo Debet Penjualan Produk'),
('23120700009', '25112023001', '2023-12-07 21:38:48', '23082500001', 0, 0, 'Penjualan Produk'),
('23120700010', '25112023001', '2023-12-07 21:38:48', '23082500001', 0, 0, 'Saldo Debet Penjualan Produk'),
('23120800001', '25112023001', '2023-12-08 08:03:21', '23082500001', 25000, 0, 'Penjualan Produk'),
('23120800002', '25112023001', '2023-12-08 08:03:21', '23082500001', 0, 25000, 'Saldo Debet Penjualan Produk'),
('23120900001', '25112023001', '2023-12-09 09:03:00', '23082500001', 20000, 0, 'Saldo Debit Gaji Karyawan'),
('23120900002', '25112023001', '2023-12-09 09:03:00', '23082500001', 0, 20000, 'Saldo Kredit Gaji Karyawan'),
('23120900003', '25112023001', '2023-12-09 09:14:30', '23082500001', 4500, 0, 'Penjualan Produk'),
('23120900004', '25112023001', '2023-12-09 09:14:30', '23082500001', 0, 4500, 'Saldo Debet Penjualan Produk'),
('23120900005', '25112023001', '2023-12-09 09:15:05', '23082500001', 0, 20000, 'Saldo Kredit a'),
('23120900006', '25112023001', '2023-12-09 09:15:05', '23082500001', 20000, 0, 'Saldo Debit a');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jurnal_penutup`
--

CREATE TABLE `jurnal_penutup` (
  `id_jurnal_penutup` char(11) NOT NULL,
  `tanggal_jurnal` date DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `laba_rugi`
--

CREATE TABLE `laba_rugi` (
  `id_laba_rugi` char(11) NOT NULL,
  `tanggal_laporan` datetime NOT NULL,
  `pendapatan` decimal(10,0) NOT NULL,
  `biaya_penjualan` decimal(10,0) NOT NULL,
  `biaya_operasional` decimal(10,0) NOT NULL,
  `laba_kotor` decimal(10,0) NOT NULL,
  `laba_bersih` decimal(10,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `laba_rugi`
--

INSERT INTO `laba_rugi` (`id_laba_rugi`, `tanggal_laporan`, `pendapatan`, `biaya_penjualan`, `biaya_operasional`, `laba_kotor`, `laba_bersih`) VALUES
('23120800001', '2023-12-08 07:46:49', '1775525', '14000', '13248', '1761525', '1748277'),
('23120800002', '2023-12-08 08:02:04', '0', '14000', '13248', '-14000', '-27248'),
('23120800003', '2023-12-08 08:03:37', '0', '14000', '13248', '-14000', '-27248'),
('23120800004', '2023-12-08 08:09:36', '245000', '14000', '13248', '231000', '217752'),
('23120800005', '2023-12-08 08:10:48', '245000', '14000', '13248', '231000', '217752'),
('23120800006', '2023-12-08 08:23:11', '245000', '14000', '13248', '231000', '217752'),
('23120800007', '2023-12-08 08:28:59', '245000', '14000', '13248', '231000', '217752'),
('23120800008', '2023-12-08 08:30:27', '245000', '14000', '13248', '231000', '217752'),
('23120800009', '2023-12-08 08:30:51', '245000', '14000', '13248', '231000', '217752');

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_bahan_terbeli`
--

CREATE TABLE `laporan_bahan_terbeli` (
  `id_laporan` char(11) NOT NULL,
  `id_pembelian` char(11) NOT NULL,
  `tanggal_beli` datetime NOT NULL,
  `id_bahan` char(11) NOT NULL,
  `nama_bahan` varchar(225) NOT NULL,
  `stok_awal` int(11) NOT NULL,
  `jumlah_beli` int(11) NOT NULL,
  `stok_akhir` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `laporan_bahan_terbeli`
--

INSERT INTO `laporan_bahan_terbeli` (`id_laporan`, `id_pembelian`, `tanggal_beli`, `id_bahan`, `nama_bahan`, `stok_awal`, `jumlah_beli`, `stok_akhir`) VALUES
('23120200001', '23120200005', '2023-12-02 03:01:27', '25112023047', 'Garam 100 gr', 1018, 1, 1019),
('23120200002', '23120200001', '2023-12-02 08:06:06', '1508202335', 'Penyedap rasa', 20, 1, 21),
('23120200003', '23120200002', '2023-12-02 08:12:49', '1508202341', 'Tepung maizena 200 grm', 41, 1, 42),
('23120200004', '23120200003', '2023-12-02 11:09:59', '25112023047', 'Garam 100 gr', 1019, 1, 1020),
('23120400001', '23120400001', '2023-12-04 09:28:17', '25112023047', 'Garam 100 gr', 1020, 1, 1021);

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_keuangan`
--

CREATE TABLE `laporan_keuangan` (
  `id_laporan` int(11) NOT NULL,
  `tanggal_laporan` date DEFAULT NULL,
  `pendapatan` decimal(10,0) DEFAULT NULL,
  `harga_pokok_penjualan` decimal(10,0) DEFAULT NULL,
  `laba_kotor` decimal(10,0) DEFAULT NULL,
  `biaya_operasional` decimal(10,0) DEFAULT NULL,
  `laba_bersih` decimal(10,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `laporan_keuangan`
--

INSERT INTO `laporan_keuangan` (`id_laporan`, `tanggal_laporan`, `pendapatan`, `harga_pokok_penjualan`, `laba_kotor`, `biaya_operasional`, `laba_bersih`) VALUES
(1690532018, '2023-07-20', '1000', '1000', '1000', '1000', '1000'),
(1690532075, '2023-07-20', '1000', '1000', '1000', '1000', '1000');

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_penjualan`
--

CREATE TABLE `laporan_penjualan` (
  `id_laporan` char(11) NOT NULL,
  `tanggal_laporan` date NOT NULL,
  `id_penjualan` char(11) NOT NULL,
  `total_penjualan` decimal(10,0) NOT NULL,
  `jumlah_produk_terjual` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `laporan_penjualan`
--

INSERT INTO `laporan_penjualan` (`id_laporan`, `tanggal_laporan`, `id_penjualan`, `total_penjualan`, `jumlah_produk_terjual`) VALUES
('23092900001', '2023-09-30', '23092800003', '3500', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_produk_terjual`
--

CREATE TABLE `laporan_produk_terjual` (
  `id_laporan` char(11) NOT NULL,
  `id_penjualan` char(11) NOT NULL,
  `tanggal_terjual` datetime NOT NULL,
  `id_produk` char(11) NOT NULL,
  `nama_produk` varchar(225) NOT NULL,
  `stok_awal` int(11) NOT NULL,
  `jumlah_terjual` int(11) NOT NULL,
  `stok_akhir` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `laporan_produk_terjual`
--

INSERT INTO `laporan_produk_terjual` (`id_laporan`, `id_penjualan`, `tanggal_terjual`, `id_produk`, `nama_produk`, `stok_awal`, `jumlah_terjual`, `stok_akhir`) VALUES
('23120100001', '23120100001', '2023-12-01 21:26:02', '25112023100', 'Tahu gembos', 994, 1, 993),
('23120100002', '23120100001', '2023-12-01 21:26:02', '2147483647', 'Tahu Lele', 989, 1, 988),
('23120200001', '23120200001', '2023-12-02 03:32:07', '2147483647', 'Tahu Lele', 988, 1, 987),
('23120200002', '23120200002', '2023-12-02 03:32:33', '1691376197', 'Keripik tulang lele', 19676, 1, 19675),
('23120200003', '23120200003', '2023-12-02 08:05:26', '1691376197', 'Keripik tulang lele', 19675, 1, 19674),
('23120200004', '23120200003', '2023-12-02 08:05:26', '1691376182', 'Keripik kulit patin', 19771, 1, 19770),
('23120200005', '23120200004', '2023-12-02 08:06:54', '2147483647', 'Tahu Lele', 987, 1, 986),
('23120200006', '23120200004', '2023-12-02 08:06:54', '25112023100', 'Tahu gembos', 993, 1, 992),
('23120400001', '23120400001', '2023-12-04 08:57:54', '2147483647', 'Tahu Lele', 986, 1, 985),
('23120400002', '23120400002', '2023-12-04 09:28:31', '25112023100', 'Tahu gembos', 992, 1, 991),
('23120700001', '23120700001', '2023-12-07 09:06:57', '2147483647', 'Tahu Lele', 985, 1, 984),
('23120700002', '23120700001', '2023-12-07 09:06:57', '1691376182', 'Keripik kulit patin', 19770, 1, 19769),
('23120700003', '23120700002', '2023-12-07 09:07:36', '1691376162', 'Lele crispy', 19933, 1, 19932),
('23120700004', '23120700002', '2023-12-07 09:07:36', '0', 'Teri crispy', 986, 1, 985),
('23120700005', '23120700003', '2023-12-07 11:02:52', '2147483647', 'Tahu Lele', 984, 1, 983),
('23120700006', '23120700003', '2023-12-07 11:02:52', '1691376214', 'Basreng 62', 19759, 1, 19758),
('23120700007', '23120700004', '2023-12-07 21:38:28', '2147483647', 'Tahu Lele', 983, 1, 982),
('23120700008', '23120700004', '2023-12-07 21:38:28', '1691376214', 'Basreng 62', 19758, 1, 19757),
('23120800001', '23120800001', '2023-12-08 08:03:21', '1691376182', 'Keripik kulit patin', 19769, 10, 19759),
('23120900001', '23120900001', '2023-12-09 09:14:30', '2147483647', 'Tahu Lele', 982, 1, 981),
('23120900002', '23120900001', '2023-12-09 09:14:30', '1691376214', 'Basreng 62', 19757, 1, 19756);

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_stok_bahan`
--

CREATE TABLE `laporan_stok_bahan` (
  `id_laporan` char(11) NOT NULL,
  `id_bahan` int(11) NOT NULL,
  `nama_bahan` varchar(255) NOT NULL,
  `stok_awal` int(11) NOT NULL,
  `jumlah_beli` int(11) NOT NULL,
  `stok_akhir` int(11) NOT NULL,
  `tanggal_laporan` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_stok_produk`
--

CREATE TABLE `laporan_stok_produk` (
  `id_laporan` char(11) NOT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `nama_produk` varchar(255) DEFAULT NULL,
  `stok_awal` int(11) DEFAULT NULL,
  `jumlah_terjual` int(11) DEFAULT NULL,
  `stok_akhir` int(11) DEFAULT NULL,
  `tanggal_laporan` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `neraca_lajur`
--

CREATE TABLE `neraca_lajur` (
  `id_neraca_lajur` char(11) NOT NULL,
  `id_buku_besar` char(11) DEFAULT NULL,
  `tanggal_transaksi` datetime DEFAULT NULL,
  `debit` decimal(10,0) DEFAULT NULL,
  `kredit` decimal(10,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `neraca_lajur`
--

INSERT INTO `neraca_lajur` (`id_neraca_lajur`, `id_buku_besar`, `tanggal_transaksi`, `debit`, `kredit`) VALUES
('23120100001', '23120100001', '2023-12-01 21:26:02', '2000', '0'),
('23120200001', '23120200001', '2023-12-02 03:32:07', '1000', '0'),
('23120200002', '23120200002', '2023-12-02 03:32:33', '2500', '0'),
('23120200003', '23120200003', '2023-12-02 08:05:26', '5000', '0'),
('23120200004', '23120200004', '2023-12-02 08:06:06', '0', '3500'),
('23120200005', '23120200005', '2023-12-02 08:06:54', '2000', '0'),
('23120200006', '23120200006', '2023-12-02 08:12:49', '0', '2500'),
('23120200007', '23120200007', '2023-12-02 11:09:59', '0', '3000'),
('23120200008', '23120200008', '2023-12-02 00:00:00', '0', '5000'),
('23120200009', '23120200009', '2023-12-02 15:18:11', '0', '1000'),
('23120200010', '23120200010', '2023-12-02 15:22:25', '80000', '0'),
('23120200011', '23120200011', '2023-12-02 15:23:18', '80000', '0'),
('23120200012', '23120200012', '2023-12-02 22:12:17', '0', '1000'),
('23120200013', '23120200013', '2023-12-02 22:14:17', '0', '1'),
('23120200014', '23120200014', '2023-12-02 22:25:50', '0', '1'),
('23120300001', '23120300001', '2023-12-03 05:13:52', '0', '123'),
('23120300002', '23120300002', '2023-12-03 07:08:08', '0', '1000'),
('23120300003', '23120300003', '2023-12-03 07:12:44', '0', '123'),
('23120300004', '23120300004', '2023-12-03 07:18:46', '90000', '0'),
('23120300005', '23120300005', '2023-12-03 07:21:27', '20000', '0'),
('23120400001', '23120400001', '2023-12-04 08:57:54', '1000', '0'),
('23120400002', '23120400002', '2023-12-04 08:58:26', '0', '5000'),
('23120400003', '23120400003', '2023-12-04 09:28:17', '0', '5000'),
('23120400004', '23120400004', '2023-12-04 09:28:31', '0', '0'),
('23120400005', '23120400005', '2023-12-04 09:29:06', '0', '5000'),
('23120700001', '23120700001', '2023-12-07 09:06:57', '3500', '0'),
('23120700002', '23120700002', '2023-12-07 09:07:36', '7500', '0'),
('23120700003', '23120700003', '2023-12-07 11:02:52', '1000', '0'),
('23120700004', '23120700004', '2023-12-07 21:38:28', '4500', '0'),
('23120700005', '23120700005', '2023-12-07 21:38:48', '0', '0'),
('23120800001', '23120800001', '2023-12-08 08:03:21', '25000', '0'),
('23120900001', '23120900001', '2023-12-09 09:03:00', '20000', '0'),
('23120900002', '23120900002', '2023-12-09 09:14:30', '4500', '0'),
('23120900003', '23120900003', '2023-12-09 09:15:05', '0', '20000');

-- --------------------------------------------------------

--
-- Struktur dari tabel `neraca_saldo`
--

CREATE TABLE `neraca_saldo` (
  `id_neraca_saldo` char(11) NOT NULL,
  `id_akun` char(11) DEFAULT NULL,
  `tanggal_laporan` datetime DEFAULT NULL,
  `total_debit` decimal(10,0) NOT NULL,
  `total_kredit` decimal(10,0) NOT NULL,
  `saldo` decimal(10,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `neraca_saldo`
--

INSERT INTO `neraca_saldo` (`id_neraca_saldo`, `id_akun`, `tanggal_laporan`, `total_debit`, `total_kredit`, `saldo`) VALUES
('23120700017', '23082500001', '2023-12-31 21:16:39', '288000', '32248', '255752'),
('23120700018', '23082500005', '2023-12-31 21:16:39', '7500', '0', '7500');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian`
--

CREATE TABLE `pembelian` (
  `id_pembelian` char(11) NOT NULL,
  `id_transaksi` char(11) DEFAULT NULL,
  `id_akun` char(11) DEFAULT NULL,
  `tanggal_pembelian` datetime DEFAULT NULL,
  `total` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pembelian`
--

INSERT INTO `pembelian` (`id_pembelian`, `id_transaksi`, `id_akun`, `tanggal_pembelian`, `total`) VALUES
('23120200001', '25112023001', '23082500001', '2023-12-02 08:06:06', 3500),
('23120200002', '25112023001', '23082500001', '2023-12-02 08:12:49', 2500),
('23120200003', '25112023001', '23082500001', '2023-12-02 11:09:59', 3000),
('23120400001', '25112023001', '23082500001', '2023-12-04 09:28:17', 5000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `penjualan`
--

CREATE TABLE `penjualan` (
  `id_penjualan` char(11) NOT NULL,
  `id_transaksi` char(11) DEFAULT NULL,
  `id_akun` char(11) DEFAULT NULL,
  `tanggal_penjualan` datetime DEFAULT NULL,
  `total` decimal(10,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `penjualan`
--

INSERT INTO `penjualan` (`id_penjualan`, `id_transaksi`, `id_akun`, `tanggal_penjualan`, `total`) VALUES
('23120100001', '25112023001', '23082500001', '2023-12-01 21:26:02', '2000'),
('23120200001', '25112023001', '23082500001', '2023-12-02 03:32:07', '1000'),
('23120200002', '25112023001', '23082500001', '2023-12-02 03:32:33', '2500'),
('23120200003', '25112023001', '23082500001', '2023-12-02 08:05:26', '5000'),
('23120200004', '25112023001', '23082500001', '2023-12-02 08:06:54', '2000'),
('23120400001', '25112023001', '23082500001', '2023-12-04 08:57:54', '1000'),
('23120400002', '25112023001', '23082500001', '2023-12-04 09:28:31', '0'),
('23120700001', '25112023001', '23082500001', '2023-12-07 09:06:57', '3500'),
('23120700002', '25112023001', '23082500005', '2023-12-07 09:07:36', '7500'),
('23120700003', '25112023001', '23082500001', '2023-12-07 11:02:52', '1000'),
('23120700004', '25112023001', '23082500001', '2023-12-07 21:38:28', '4500'),
('23120700005', '25112023001', '23082500001', '2023-12-07 21:38:48', '0'),
('23120800001', '25112023001', '23082500001', '2023-12-08 08:03:21', '25000'),
('23120900001', '25112023001', '23082500001', '2023-12-09 09:14:30', '4500');

-- --------------------------------------------------------

--
-- Struktur dari tabel `perubahan_modal`
--

CREATE TABLE `perubahan_modal` (
  `id_perubahan_modal` char(11) NOT NULL,
  `tanggal_perubahan` datetime NOT NULL,
  `modal_awal` decimal(10,0) NOT NULL,
  `total_laba_bersih` decimal(10,0) NOT NULL,
  `modal_akhir` decimal(10,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `perubahan_modal`
--

INSERT INTO `perubahan_modal` (`id_perubahan_modal`, `tanggal_perubahan`, `modal_awal`, `total_laba_bersih`, `modal_akhir`) VALUES
('23120900001', '2023-12-31 15:01:50', '0', '3000293', '3000293');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id_produk` char(11) NOT NULL,
  `nama_produk` varchar(255) DEFAULT NULL,
  `harga_satuan` decimal(10,0) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `harga_satuan`, `stok`) VALUES
('0', 'Teri crispy', '5000', 985),
('04122023100', 'A', '1000', 1),
('1691376099', 'Wader crispy', '2500', 19919),
('1691376162', 'Lele crispy', '2500', 19932),
('1691376182', 'Keripik kulit patin', '2500', 19759),
('1691376197', 'Keripik tulang lele', '2500', 19674),
('1691376214', 'Basreng 62', '3500', 19756),
('2147483647', 'Tahu Lele', '1000', 981),
('25112023100', 'Tahu gembos', '1000', 991);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_ambil_bahan`
--

CREATE TABLE `tbl_ambil_bahan` (
  `id_ambil_bahan` char(11) NOT NULL,
  `id_bahan` char(11) NOT NULL,
  `tgl_ambil` date NOT NULL,
  `jumlah` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_ambil_bahan`
--

INSERT INTO `tbl_ambil_bahan` (`id_ambil_bahan`, `id_bahan`, `tgl_ambil`, `jumlah`) VALUES
('23112600001', '150820231', '2023-11-26', 1),
('23120300001', '150820231', '2023-12-03', 2),
('23120400001', '1508202332', '2023-12-04', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_hak_akses`
--

CREATE TABLE `tbl_hak_akses` (
  `id` int(11) NOT NULL,
  `id_user_level` int(11) NOT NULL,
  `id_menu` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_hak_akses`
--

INSERT INTO `tbl_hak_akses` (`id`, `id_user_level`, `id_menu`) VALUES
(15, 1, 1),
(19, 1, 3),
(21, 2, 1),
(28, 2, 3),
(29, 2, 2),
(30, 1, 2),
(31, 1, 10),
(32, 1, 14),
(33, 1, 15),
(34, 1, 16),
(35, 1, 11),
(36, 1, 12),
(37, 1, 13),
(38, 1, 17),
(39, 1, 26),
(40, 1, 25),
(41, 1, 24),
(42, 1, 23),
(43, 1, 22),
(44, 1, 21),
(45, 1, 20),
(46, 1, 19),
(47, 1, 27),
(48, 1, 28),
(49, 1, 30),
(50, 1, 29),
(51, 1, 31),
(52, 1, 32),
(53, 1, 33),
(54, 2, 10),
(55, 2, 11),
(56, 2, 12),
(57, 2, 13),
(58, 2, 14),
(59, 2, 15),
(60, 2, 16),
(61, 2, 17),
(62, 2, 19),
(63, 2, 20),
(64, 2, 21),
(65, 2, 22),
(66, 2, 23),
(67, 2, 24),
(68, 2, 25),
(69, 2, 26),
(70, 2, 27),
(71, 2, 28),
(72, 2, 29),
(73, 2, 33),
(74, 2, 32),
(75, 3, 14),
(76, 3, 15),
(77, 3, 16),
(78, 3, 29),
(79, 3, 32),
(80, 3, 33),
(81, 1, 34);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_hutang`
--

CREATE TABLE `tbl_hutang` (
  `id_hutang` char(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `nominal` double NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_menu`
--

CREATE TABLE `tbl_menu` (
  `id_menu` int(11) NOT NULL,
  `title` varchar(50) NOT NULL,
  `url` varchar(30) NOT NULL,
  `icon` varchar(30) NOT NULL,
  `is_main_menu` int(11) NOT NULL,
  `is_aktif` enum('y','n') NOT NULL COMMENT 'y=yes,n=no'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_menu`
--

INSERT INTO `tbl_menu` (`id_menu`, `title`, `url`, `icon`, `is_main_menu`, `is_aktif`) VALUES
(1, 'KELOLA MENU', 'kelolamenu', 'fa fa-server', 0, 'y'),
(2, 'KELOLA PENGGUNA', 'user', 'fa fa-user-o', 0, 'y'),
(3, 'level PENGGUNA', 'userlevel', 'fa fa-users', 0, 'y'),
(9, 'Contoh Form', 'welcome/form', 'fa fa-id-card', 0, 'y'),
(10, 'Data Master', 'Data Master', 'fa fa-id-card', 0, 'y'),
(11, 'Data Akun', 'Akun', 'fa fa-id-card', 10, 'y'),
(12, 'Data Produk', 'Produk', 'fa fa-id-card', 10, 'y'),
(13, 'Data Bahan', 'Bahan', 'fa fa-id-card', 10, 'y'),
(14, 'Data Transaksi', 'Data Transaksi', 'fa fa-id-card', 0, 'y'),
(15, 'Pembelian', 'Pembelian', 'fa fa-id-card', 14, 'y'),
(16, 'Penjualan', 'Penjualan', 'fa fa-id-card', 14, 'y'),
(17, 'Data Laporan', 'Data Laporan', 'fa fa-id-card', 0, 'y'),
(19, 'Jurnal Umum', 'Jurnal', 'fa fa-id-card', 17, 'y'),
(20, 'Buku Besar', 'Buku_besar', 'fa fa-id-card', 17, 'y'),
(21, 'Neraca Lajur', 'Neraca_lajur', 'fa fa-id-card', 17, 'y'),
(22, 'Laba Rugi', 'Laba_rugi', 'fa fa-id-card', 17, 'y'),
(23, 'Perubahan Modal', 'Perubahan_modal', 'fa fa-id-card', 17, 'y'),
(24, 'Neraca Saldo', 'Neraca_saldo', 'fa fa-id-card', 17, 'y'),
(25, 'Jurnal Penutup', 'Jurnal_penutup', 'fa fa-id-card', 17, 'y'),
(26, 'Catatan Atas Lap. Keuangan', 'catatan', 'fa fa-id-card', 17, 'y'),
(27, 'Jenis Transaksi', 'Jenis_transaksi', 'fa fa-id-card', 10, 'y'),
(28, 'Bukti Transaksi', 'Bukti_transaksi', 'fa fa-id-card', 0, 'y'),
(29, 'Pengeluaran', 'Tbl_pengeluaran', 'fa fa-id-card', 14, 'y'),
(32, 'Pengambilan Bahan', 'Tbl_ambil_bahan', 'fa fa-id-card', 14, 'y'),
(33, 'Pemasukan', 'Tbl_pemasukan', 'fa fa-id-card', 14, 'y'),
(34, 'Retur Bahan', 'Tbl_retur_bahan', 'fa fa-id-card', 14, 'y'),
(37, 'Laporan Penjualan', 'Laporan_penjualan', 'fa fa-id-card', 17, 'n'),
(38, 'Laporan Stok Produk', 'Laporan_stok_produk', 'fa fa-id-card', 17, 'n'),
(39, 'Laporan Stok Bahan', 'Laporan_stok_bahan', 'fa fa-id-card', 17, 'n'),
(41, 'History Penjualan Produk', 'Laporan_produk_terjual', 'fa fa-id-card', 17, 'y'),
(42, 'History Pembelian Bahan', 'Laporan_bahan_terbeli', 'fa fa-id-card', 17, 'y');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_pemasukan`
--

CREATE TABLE `tbl_pemasukan` (
  `id_pemasukan` char(11) NOT NULL,
  `nama_pemasukan` varchar(255) NOT NULL,
  `id_akun` char(11) NOT NULL,
  `jenis_transaksi` char(11) NOT NULL,
  `tgl_pemasukan` date NOT NULL,
  `nominal` double DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_pemasukan`
--

INSERT INTO `tbl_pemasukan` (`id_pemasukan`, `nama_pemasukan`, `id_akun`, `jenis_transaksi`, `tgl_pemasukan`, `nominal`, `keterangan`) VALUES
('23111100001', 'Hibah', '23082500001', '150820231', '2023-11-11', 80000, 'Hibah dari ........'),
('23111100002', 'Coba', '23082500001', '150820231', '2023-11-11', 20000, 'as'),
('23111100003', 'Cek', '23082500001', '150820231', '2023-11-11', 700000, '-'),
('23111100004', 'Hibah', '23082500001', '150820231', '2023-11-11', 80000, 'a'),
('23111100005', 'Hibah', '', '', '2023-11-11', 80000, 'a'),
('23111100006', 'Hibah', '23082500001', '150820231', '2023-11-11', 100000, 'Hibah'),
('23111400001', 'Coba', '23082500001', '150820231', '2023-11-14', 24000, 'cobalah'),
('23111400002', 'j', '23082500001', '150820231', '2023-11-14', 88000, '-'),
('23111400003', 'a', '23082500001', '150820231', '2023-11-14', 3000, 'a'),
('23111400004', 'a', '23082500001', '150820231', '2023-11-13', 2000, 'a'),
('23111500001', 'Ta', '23082500001', '150820231', '2023-11-15', 4000, 'a'),
('23111500002', 'a', '23082500001', '150820231', '2023-11-15', 23500, 'a'),
('23111500003', 'Pegel', '23082500001', '150820231', '2023-11-15', 80000, '-'),
('23111600001', 'j', '23082500001', '150820231', '2023-11-16', 90, 'j'),
('23111600002', 'Hibah', '23082500001', '150820231', '2023-11-16', 1000, '-'),
('23111600003', 'Clllll', '23082500001', '150820231', '2023-11-16', 50000, 'Kal'),
('23111600004', 'a', '23082500001', '150820231', '2023-11-16', 3000, 'a'),
('23111600005', 'Hibah', '23082500001', '150820231', '2023-11-16', 3, 'n'),
('23111600006', 'a', '23082500001', '150820231', '2023-11-16', 9, 'Gaji Karyawan'),
('23111600007', 'Cek', '23082500001', '150820231', '2023-11-16', 5400, 'Gaji Karyawan'),
('23111600008', 'Hibah', '23082500001', '150820231', '2023-11-16', 18000, 'a'),
('23111600009', 'Hibah', '23082500001', '150820231', '2023-11-16', 1200, 'a'),
('23111600010', 'Hibah', '23082500001', '150820231', '2023-11-16', 20000, 'a'),
('23111600011', 'Hibah', '23082500001', '150820231', '2023-11-16', 23000, 'a'),
('23111600012', 'Hibah', '23082500001', '150820231', '2023-11-16', 20000, 'a'),
('23111600013', 'Hibah', '23082500001', '150820231', '2023-11-16', 1000, 'a'),
('23111600014', 'Hibah', '23082500001', '150820231', '2023-11-16', 1200, '-'),
('23111600015', 'Hibah', '23082500001', '150820231', '2023-11-16', 20000, 'a'),
('23111600016', 'Hibah', '23082500001', '150820231', '2023-11-16', 6000, 'a'),
('23111600017', 'Hibah', '23082500001', '150820231', '2023-11-16', 5000, 'a'),
('23111600018', 'Hibah', '23082500001', '150820231', '2023-11-16', 5000, 'Gaji Karyawan'),
('23111600019', 'Hibah', '23082500001', '150820231', '2023-11-16', 80000, 'a'),
('23111600020', 'Hibah', '23082500001', '150820231', '2023-11-16', 3000, 'a'),
('23111600021', 'Hibah', '23082500001', '150820231', '2023-11-16', 1000, 'Hibah dari ........'),
('23111600022', 'Hibah', '23082500001', '150820231', '2023-11-23', 1000, 'Hibah dari ........'),
('23111600023', 'Hibah', '23082500001', '150820231', '2023-11-17', 123, 'Hibah dari ........'),
('23111700001', 'Hibah', '23082500001', '150820231', '2023-11-17', 5000, 'Hibah dari ........'),
('23111700002', 'Hibah', '23082500001', '150820231', '2023-11-17', 1000, 'Gaji Karyawan'),
('23120200001', 'Hibah', '23082500001', '25112023001', '2023-12-02', 80000, '-'),
('23120300001', 'Cekk', '23082500001', '25112023001', '2023-12-03', 90000, 'a'),
('23120300002', 'Cobaa', '23082500001', '25112023001', '2023-12-03', 20000, '-'),
('23120900001', 'Cek', '23082500001', '25112023001', '2023-12-09', 20000, 'Gaji Karyawan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_pengeluaran`
--

CREATE TABLE `tbl_pengeluaran` (
  `id_pengeluaran` char(11) NOT NULL,
  `nama_pengeluaran` varchar(255) NOT NULL,
  `id_akun` char(11) NOT NULL,
  `jenis_transaksi` char(11) NOT NULL,
  `tgl_pengeluaran` date NOT NULL,
  `nominal` double DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_pengeluaran`
--

INSERT INTO `tbl_pengeluaran` (`id_pengeluaran`, `nama_pengeluaran`, `id_akun`, `jenis_transaksi`, `tgl_pengeluaran`, `nominal`, `keterangan`) VALUES
('23120200001', 'Pengeluaran Gaji Karyawan Bulan Juli', '23082500001', '25112023001', '2023-12-02', 1000, 'Gaji Karyawan'),
('23120200002', 'Pengeluaran Gaji Karyawan Bulan Desember', '23082500001', '25112023001', '2023-12-02', 1000, 'Gaji Karyawan'),
('23120200003', 'A', '23082500001', '25112023001', '2023-12-02', 1, 'a'),
('23120200004', 'Pengeluaran Gaji Karyawan Bulan Juli', '23082500001', '25112023001', '2023-12-02', 1, 'q'),
('23120300001', 'A', '23082500001', '25112023001', '2023-12-03', 123, 'a'),
('23120300002', 'sa', '23082500001', '25112023001', '2023-12-03', 1000, 'a'),
('23120300003', 'Ak', '23082500001', '25112023001', '2023-12-03', 123, 'a'),
('23120400001', 'An', '23082500001', '25112023001', '2023-12-04', 5000, 'a'),
('23120400002', 'h', '23082500001', '25112023001', '2023-12-04', 5000, 'a'),
('23120900001', 'Pengeluaran Gaji Karyawan Bulan Desember', '23082500001', '25112023001', '2023-12-21', 20000, 'a');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_retur_bahan`
--

CREATE TABLE `tbl_retur_bahan` (
  `id_retur_bahan` char(11) NOT NULL,
  `id_bahan` char(11) NOT NULL,
  `tgl_retur` date NOT NULL,
  `jumlah` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_retur_bahan`
--

INSERT INTO `tbl_retur_bahan` (`id_retur_bahan`, `id_bahan`, `tgl_retur`, `jumlah`) VALUES
('23112600001', '150820231', '2023-11-26', 2),
('23120300001', '1508202332', '2023-12-01', 1),
('23120400001', '150820231', '2023-12-04', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_setting`
--

CREATE TABLE `tbl_setting` (
  `id_setting` int(11) NOT NULL,
  `nama_setting` varchar(50) NOT NULL,
  `value` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_setting`
--

INSERT INTO `tbl_setting` (`id_setting`, `nama_setting`, `value`) VALUES
(1, 'Tampil Menu', 'ya');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id_users` int(11) NOT NULL,
  `full_name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `images` text NOT NULL,
  `id_user_level` int(11) NOT NULL,
  `is_aktif` enum('y','n') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_user`
--

INSERT INTO `tbl_user` (`id_users`, `full_name`, `email`, `password`, `images`, `id_user_level`, `is_aktif`) VALUES
(1, 'Agus Sifaunajah M.Kom', 'admin@gmail.com', '$2y$04$Wbyfv4xwihb..POfhxY5Y.jHOJqEFIG3dLfBYwAmnOACpH0EWCCdq', 'atomix_user31.png', 1, 'y'),
(3, 'Muhammad hafidz Muzaki', 'hafid@gmail.com', '$2y$04$Wbyfv4xwihb..POfhxY5Y.jHOJqEFIG3dLfBYwAmnOACpH0EWCCdq', '7.png', 2, 'y'),
(4, 'Jaka Purnama', 'jaka@gmail.com', '$2y$04$xUNcn1jfNixuiphPFLRzU.UmG347rFtYOE6JCo7jtIHoPjqwaB1yi', 'atomix_user311.png', 3, 'y');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_user_level`
--

CREATE TABLE `tbl_user_level` (
  `id_user_level` int(11) NOT NULL,
  `nama_level` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_user_level`
--

INSERT INTO `tbl_user_level` (`id_user_level`, `nama_level`) VALUES
(1, 'Super Admin'),
(2, 'Admin'),
(3, 'Operator');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `akun`
--
ALTER TABLE `akun`
  ADD PRIMARY KEY (`id_akun`);

--
-- Indeks untuk tabel `bahan`
--
ALTER TABLE `bahan`
  ADD PRIMARY KEY (`id_bahan`);

--
-- Indeks untuk tabel `bukti_transaksi`
--
ALTER TABLE `bukti_transaksi`
  ADD PRIMARY KEY (`id_bukti`);

--
-- Indeks untuk tabel `buku_besar`
--
ALTER TABLE `buku_besar`
  ADD PRIMARY KEY (`id_buku_besar`),
  ADD KEY `id_akun` (`id_akun`);

--
-- Indeks untuk tabel `detail_jurnal_penutup`
--
ALTER TABLE `detail_jurnal_penutup`
  ADD PRIMARY KEY (`id_detail_jurnal_penutup`),
  ADD KEY `id_jurnal_penutup` (`id_jurnal_penutup`),
  ADD KEY `id_akun` (`id_akun`);

--
-- Indeks untuk tabel `detail_pembelian`
--
ALTER TABLE `detail_pembelian`
  ADD PRIMARY KEY (`id_detail_pembelian`),
  ADD KEY `id_pembelian` (`id_pembelian`),
  ADD KEY `id_produk` (`id_bahan`);

--
-- Indeks untuk tabel `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD PRIMARY KEY (`id_detail_penjualan`),
  ADD KEY `id_penjualan` (`id_penjualan`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indeks untuk tabel `jenis_transaksi`
--
ALTER TABLE `jenis_transaksi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jurnal`
--
ALTER TABLE `jurnal`
  ADD PRIMARY KEY (`id_jurnal`),
  ADD KEY `id_transaksi` (`id_transaksi`);

--
-- Indeks untuk tabel `jurnal_penutup`
--
ALTER TABLE `jurnal_penutup`
  ADD PRIMARY KEY (`id_jurnal_penutup`);

--
-- Indeks untuk tabel `laba_rugi`
--
ALTER TABLE `laba_rugi`
  ADD PRIMARY KEY (`id_laba_rugi`);

--
-- Indeks untuk tabel `laporan_bahan_terbeli`
--
ALTER TABLE `laporan_bahan_terbeli`
  ADD PRIMARY KEY (`id_laporan`);

--
-- Indeks untuk tabel `laporan_keuangan`
--
ALTER TABLE `laporan_keuangan`
  ADD PRIMARY KEY (`id_laporan`);

--
-- Indeks untuk tabel `laporan_penjualan`
--
ALTER TABLE `laporan_penjualan`
  ADD PRIMARY KEY (`id_laporan`);

--
-- Indeks untuk tabel `laporan_produk_terjual`
--
ALTER TABLE `laporan_produk_terjual`
  ADD PRIMARY KEY (`id_laporan`);

--
-- Indeks untuk tabel `laporan_stok_bahan`
--
ALTER TABLE `laporan_stok_bahan`
  ADD PRIMARY KEY (`id_laporan`);

--
-- Indeks untuk tabel `laporan_stok_produk`
--
ALTER TABLE `laporan_stok_produk`
  ADD PRIMARY KEY (`id_laporan`);

--
-- Indeks untuk tabel `neraca_lajur`
--
ALTER TABLE `neraca_lajur`
  ADD PRIMARY KEY (`id_neraca_lajur`),
  ADD KEY `id_buku_besar` (`id_buku_besar`);

--
-- Indeks untuk tabel `neraca_saldo`
--
ALTER TABLE `neraca_saldo`
  ADD PRIMARY KEY (`id_neraca_saldo`),
  ADD KEY `id_akun` (`id_akun`);

--
-- Indeks untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  ADD PRIMARY KEY (`id_pembelian`),
  ADD KEY `id_transaksi` (`id_transaksi`);

--
-- Indeks untuk tabel `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`id_penjualan`),
  ADD KEY `id_transaksi` (`id_transaksi`);

--
-- Indeks untuk tabel `perubahan_modal`
--
ALTER TABLE `perubahan_modal`
  ADD PRIMARY KEY (`id_perubahan_modal`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indeks untuk tabel `tbl_ambil_bahan`
--
ALTER TABLE `tbl_ambil_bahan`
  ADD PRIMARY KEY (`id_ambil_bahan`);

--
-- Indeks untuk tabel `tbl_hak_akses`
--
ALTER TABLE `tbl_hak_akses`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tbl_hutang`
--
ALTER TABLE `tbl_hutang`
  ADD PRIMARY KEY (`id_hutang`);

--
-- Indeks untuk tabel `tbl_menu`
--
ALTER TABLE `tbl_menu`
  ADD PRIMARY KEY (`id_menu`);

--
-- Indeks untuk tabel `tbl_pemasukan`
--
ALTER TABLE `tbl_pemasukan`
  ADD PRIMARY KEY (`id_pemasukan`);

--
-- Indeks untuk tabel `tbl_pengeluaran`
--
ALTER TABLE `tbl_pengeluaran`
  ADD PRIMARY KEY (`id_pengeluaran`);

--
-- Indeks untuk tabel `tbl_retur_bahan`
--
ALTER TABLE `tbl_retur_bahan`
  ADD PRIMARY KEY (`id_retur_bahan`);

--
-- Indeks untuk tabel `tbl_setting`
--
ALTER TABLE `tbl_setting`
  ADD PRIMARY KEY (`id_setting`);

--
-- Indeks untuk tabel `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id_users`);

--
-- Indeks untuk tabel `tbl_user_level`
--
ALTER TABLE `tbl_user_level`
  ADD PRIMARY KEY (`id_user_level`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tbl_hak_akses`
--
ALTER TABLE `tbl_hak_akses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT untuk tabel `tbl_menu`
--
ALTER TABLE `tbl_menu`
  MODIFY `id_menu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT untuk tabel `tbl_setting`
--
ALTER TABLE `tbl_setting`
  MODIFY `id_setting` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id_users` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tbl_user_level`
--
ALTER TABLE `tbl_user_level`
  MODIFY `id_user_level` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `buku_besar`
--
ALTER TABLE `buku_besar`
  ADD CONSTRAINT `buku_besar_ibfk_1` FOREIGN KEY (`id_akun`) REFERENCES `akun` (`id_akun`);

--
-- Ketidakleluasaan untuk tabel `detail_jurnal_penutup`
--
ALTER TABLE `detail_jurnal_penutup`
  ADD CONSTRAINT `detail_jurnal_penutup_ibfk_1` FOREIGN KEY (`id_jurnal_penutup`) REFERENCES `jurnal_penutup` (`id_jurnal_penutup`),
  ADD CONSTRAINT `detail_jurnal_penutup_ibfk_2` FOREIGN KEY (`id_akun`) REFERENCES `akun` (`id_akun`);

--
-- Ketidakleluasaan untuk tabel `detail_pembelian`
--
ALTER TABLE `detail_pembelian`
  ADD CONSTRAINT `detail_pembelian_ibfk_2` FOREIGN KEY (`id_bahan`) REFERENCES `bahan` (`id_bahan`),
  ADD CONSTRAINT `detail_pembelian_ibfk_3` FOREIGN KEY (`id_pembelian`) REFERENCES `pembelian` (`id_pembelian`);

--
-- Ketidakleluasaan untuk tabel `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD CONSTRAINT `detail_penjualan_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`),
  ADD CONSTRAINT `detail_penjualan_ibfk_3` FOREIGN KEY (`id_penjualan`) REFERENCES `penjualan` (`id_penjualan`);

--
-- Ketidakleluasaan untuk tabel `neraca_lajur`
--
ALTER TABLE `neraca_lajur`
  ADD CONSTRAINT `neraca_lajur_ibfk_1` FOREIGN KEY (`id_buku_besar`) REFERENCES `buku_besar` (`id_buku_besar`);

--
-- Ketidakleluasaan untuk tabel `neraca_saldo`
--
ALTER TABLE `neraca_saldo`
  ADD CONSTRAINT `neraca_saldo_ibfk_1` FOREIGN KEY (`id_akun`) REFERENCES `akun` (`id_akun`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
