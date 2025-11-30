-- phpMyAdmin SQL Dump
-- version 4.2.11
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Jan 15, 2016 at 12:15 PM
-- Server version: 5.5.27
-- PHP Version: 5.4.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `db_armani88`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbcontent_catcontent`
--

CREATE TABLE IF NOT EXISTS `tbcontent_catcontent` (
`product_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=MyISAM AUTO_INCREMENT=40 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_add_image`
--

CREATE TABLE IF NOT EXISTS `tb_add_image` (
`id` int(3) NOT NULL,
  `product_id` int(3) NOT NULL,
  `images` varchar(50) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_album`
--

CREATE TABLE IF NOT EXISTS `tb_album` (
`id` int(11) NOT NULL,
  `nama` varchar(80) NOT NULL,
  `tanggal` date NOT NULL,
  `user` varchar(80) NOT NULL,
  `status` int(120) NOT NULL DEFAULT '1'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_autorisasi`
--

CREATE TABLE IF NOT EXISTS `tb_autorisasi` (
`id` int(11) NOT NULL,
  `page` varchar(100) DEFAULT NULL,
  `groupuser` varchar(50) DEFAULT NULL
) ENGINE=MyISAM AUTO_INCREMENT=3523 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_autorisasi09062014`
--

CREATE TABLE IF NOT EXISTS `tb_autorisasi09062014` (
`id` int(11) NOT NULL,
  `grupuser` varchar(50) NOT NULL,
  `idmenu` int(11) NOT NULL,
  `linkmenu` varchar(255) NOT NULL,
  `status` varchar(2) NOT NULL,
  `tambah` varchar(2) NOT NULL,
  `ubah` varchar(2) NOT NULL,
  `hapus` varchar(2) NOT NULL,
  `tampil` varchar(2) NOT NULL,
  `cetak` varchar(2) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_bahasa`
--

CREATE TABLE IF NOT EXISTS `tb_bahasa` (
`id` int(3) NOT NULL,
  `kode` varchar(50) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `image` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_bank`
--

CREATE TABLE IF NOT EXISTS `tb_bank` (
`id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `rekening` varchar(50) NOT NULL,
  `atas_nama` varchar(50) NOT NULL,
  `logo` varchar(120) NOT NULL,
  `logo_off` varchar(120) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `golongan` varchar(10) NOT NULL,
  `jenis` varchar(10) NOT NULL,
  `url` varchar(120) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_banner`
--

CREATE TABLE IF NOT EXISTS `tb_banner` (
`id` int(5) NOT NULL,
  `title` varchar(150) NOT NULL,
  `banner` text NOT NULL,
  `jenis` varchar(10) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `keterangan` text NOT NULL,
  `flash` int(1) NOT NULL DEFAULT '0',
  `oleh` varchar(20) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=81 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_berita`
--

CREATE TABLE IF NOT EXISTS `tb_berita` (
`id` int(5) NOT NULL,
  `archive` varchar(15) COLLATE latin1_general_ci NOT NULL DEFAULT '',
  `tanggal` date NOT NULL DEFAULT '0000-00-00',
  `judul` varchar(50) COLLATE latin1_general_ci NOT NULL DEFAULT '',
  `isi` text COLLATE latin1_general_ci NOT NULL,
  `user` varchar(15) COLLATE latin1_general_ci NOT NULL DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_carts`
--

CREATE TABLE IF NOT EXISTS `tb_carts` (
`id` int(11) NOT NULL,
  `basketsession` varchar(50) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_price` int(11) DEFAULT NULL,
  `bank` varchar(12) NOT NULL,
  `atribut` text NOT NULL,
  `atribut2` text NOT NULL,
  `info` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_case`
--

CREATE TABLE IF NOT EXISTS `tb_case` (
`id` int(11) NOT NULL,
  `case` varchar(80) NOT NULL,
  `idproduk` int(11) NOT NULL,
  `tglmulai` date NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `solusi` varchar(100) NOT NULL,
  `pic` varchar(100) NOT NULL,
  `tglselesai` date NOT NULL,
  `dealer` varchar(25) NOT NULL,
  `customer` varchar(25) NOT NULL,
  `status` varchar(10) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_catcontent`
--

CREATE TABLE IF NOT EXISTS `tb_catcontent` (
`id` int(11) NOT NULL,
  `parent_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `tanggal` date NOT NULL,
  `simple` varchar(255) DEFAULT NULL,
  `description` text,
  `images` varchar(50) DEFAULT NULL,
  `status` varchar(1) NOT NULL,
  `folder` varchar(100) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_catproducts`
--

CREATE TABLE IF NOT EXISTS `tb_catproducts` (
`id` int(11) NOT NULL,
  `parent_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `tanggal` date NOT NULL,
  `simple` varchar(255) DEFAULT NULL,
  `description` text,
  `images` varchar(250) DEFAULT NULL,
  `status` varchar(1) NOT NULL,
  `folder` varchar(100) NOT NULL,
  `urut` smallint(6) NOT NULL,
  `alias` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_comment`
--

CREATE TABLE IF NOT EXISTS `tb_comment` (
`id` int(11) NOT NULL,
  `comment` longtext NOT NULL,
  `tanggal` date NOT NULL,
  `nama` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `website` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `id_news` int(11) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_confirm`
--

CREATE TABLE IF NOT EXISTS `tb_confirm` (
`id` int(5) NOT NULL,
  `kode` varchar(20) NOT NULL,
  `email` varchar(120) NOT NULL,
  `name` varchar(120) NOT NULL,
  `no_rekening` varchar(50) NOT NULL,
  `bank` varchar(80) NOT NULL,
  `inv_no` varchar(20) NOT NULL,
  `tanggal` date NOT NULL,
  `total` bigint(30) NOT NULL,
  `keterangan` text NOT NULL,
  `status` tinyint(1) NOT NULL,
  `bank_tujuan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_content`
--

CREATE TABLE IF NOT EXISTS `tb_content` (
`id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `waktu` time NOT NULL,
  `simple` varchar(250) DEFAULT NULL,
  `description` text,
  `price` varchar(50) NOT NULL,
  `special` int(11) NOT NULL,
  `images` varchar(500) DEFAULT NULL,
  `images_large` varchar(500) NOT NULL,
  `oleh` varchar(120) NOT NULL,
  `viewed` int(5) NOT NULL,
  `rate` int(5) NOT NULL,
  `status` varchar(1) NOT NULL,
  `tag` text NOT NULL,
  `title` varchar(100) NOT NULL,
  `keyword` varchar(100) NOT NULL,
  `metadesc` text NOT NULL,
  `alias` text NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=1565 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_content_catcontent`
--

CREATE TABLE IF NOT EXISTS `tb_content_catcontent` (
  `product_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_csv`
--

CREATE TABLE IF NOT EXISTS `tb_csv` (
`id` int(11) NOT NULL,
  `nama_template` varchar(50) NOT NULL,
  `nama_tabel` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_customer`
--

CREATE TABLE IF NOT EXISTS `tb_customer` (
`id` int(5) NOT NULL,
  `username` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `tgllogin` date NOT NULL,
  `grupuser` varchar(25) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `password` varchar(120) NOT NULL,
  `alamat` varchar(120) NOT NULL,
  `telpon` varchar(20) NOT NULL,
  `hp` varchar(25) NOT NULL,
  `ym` varchar(120) NOT NULL,
  `kabupaten` varchar(120) NOT NULL,
  `kota` varchar(120) NOT NULL,
  `kecamatan` varchar(120) NOT NULL,
  `kodepos` varchar(15) NOT NULL,
  `negara` varchar(120) NOT NULL,
  `tempatlahir` varchar(120) NOT NULL,
  `tgllahir` varchar(12) NOT NULL,
  `sex` varchar(8) NOT NULL,
  `ktp` varchar(120) NOT NULL,
  `tgldaftar` date NOT NULL,
  `tglaktivasi` date NOT NULL,
  `tglvalidasi` date NOT NULL,
  `aktivasi` int(1) NOT NULL,
  `status` varchar(3) NOT NULL,
  `donatur` int(12) NOT NULL,
  `validasi` int(1) NOT NULL,
  `images` varchar(120) NOT NULL,
  `profile` int(11) NOT NULL,
  `top` int(2) NOT NULL,
  `token` varchar(120) NOT NULL,
  `blacklist` int(1) NOT NULL,
  `golongan` varchar(1) NOT NULL,
  `idgames` varchar(100) NOT NULL,
  `bank` varchar(120) NOT NULL,
  `nama_rekening` varchar(120) NOT NULL,
  `no_rekening` varchar(120) NOT NULL,
  `no_telpon` varchar(120) NOT NULL,
  `produk` varchar(120) NOT NULL,
  `referral` varchar(120) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=860 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_detailcsv`
--

CREATE TABLE IF NOT EXISTS `tb_detailcsv` (
`id` int(11) NOT NULL,
  `kolom` varchar(50) NOT NULL,
  `csvid` int(2) NOT NULL,
  `urutan` int(2) NOT NULL,
  `status` int(1) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_detailtrans`
--

CREATE TABLE IF NOT EXISTS `tb_detailtrans` (
`id` int(5) NOT NULL,
  `nofak` varchar(20) NOT NULL,
  `email` varchar(160) NOT NULL,
  `qty` int(5) NOT NULL,
  `barang` varchar(80) NOT NULL,
  `harga` double NOT NULL,
  `disc` double NOT NULL,
  `disc_perc` float NOT NULL,
  `totalharga` double NOT NULL,
  `info` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_detemplate`
--

CREATE TABLE IF NOT EXISTS `tb_detemplate` (
`id` int(11) NOT NULL,
  `id_temp` int(11) NOT NULL,
  `name_field` varchar(50) NOT NULL,
  `status` varchar(1) NOT NULL,
  `urut` int(1) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_dethistory`
--

CREATE TABLE IF NOT EXISTS `tb_dethistory` (
`id` int(11) NOT NULL,
  `status` varchar(100) NOT NULL,
  `note` text NOT NULL,
  `tglkunjungan` date NOT NULL,
  `namaproduk` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_detproduk`
--

CREATE TABLE IF NOT EXISTS `tb_detproduk` (
`id` int(11) NOT NULL,
  `idproduk` int(11) NOT NULL,
  `namafield` varchar(25) NOT NULL,
  `namalabel` varchar(80) NOT NULL,
  `type` varchar(20) NOT NULL,
  `value` int(11) NOT NULL,
  `indexkey` varchar(4) NOT NULL,
  `autoincrement` varchar(4) NOT NULL,
  `primarykey` varchar(4) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=28 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_download`
--

CREATE TABLE IF NOT EXISTS `tb_download` (
`id` int(4) NOT NULL,
  `namafile` varchar(120) NOT NULL,
  `tanggal` date NOT NULL,
  `judul` varchar(120) NOT NULL,
  `kategori` bigint(20) NOT NULL,
  `keterangan` text NOT NULL,
  `status` int(1) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_dreambook`
--

CREATE TABLE IF NOT EXISTS `tb_dreambook` (
  `jenis` varchar(2) NOT NULL,
  `description` text NOT NULL,
  `nomor` varchar(120) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_faq`
--

CREATE TABLE IF NOT EXISTS `tb_faq` (
`id` int(11) NOT NULL,
  `tanya` text NOT NULL,
  `jawab` text NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=33 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_gamecustomer`
--

CREATE TABLE IF NOT EXISTS `tb_gamecustomer` (
`id` int(11) NOT NULL,
  `username` varchar(200) NOT NULL,
  `game` varchar(100) NOT NULL,
  `saldo` double NOT NULL,
  `gameid` varchar(100) NOT NULL,
  `kodeagen` varchar(100) NOT NULL,
  `transfer_dari` int(11) NOT NULL,
  `keterangan` varchar(100) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=561 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_gamecustomer_08082014`
--

CREATE TABLE IF NOT EXISTS `tb_gamecustomer_08082014` (
`id` int(11) NOT NULL,
  `username` varchar(200) NOT NULL,
  `game` varchar(100) NOT NULL,
  `saldo` double NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_gmenu`
--

CREATE TABLE IF NOT EXISTS `tb_gmenu` (
`id` int(11) NOT NULL,
  `groupmenu` varchar(80) NOT NULL,
  `images` varchar(120) NOT NULL,
  `keterangan` text NOT NULL,
  `status` varchar(1) NOT NULL,
  `urut` int(3) NOT NULL,
  `namafile` varchar(120) NOT NULL,
  `url` varchar(120) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=49 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_groupmenu`
--

CREATE TABLE IF NOT EXISTS `tb_groupmenu` (
`id` int(11) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `icon` varchar(200) NOT NULL,
  `urut` int(11) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_grupcustomer`
--

CREATE TABLE IF NOT EXISTS `tb_grupcustomer` (
`id` int(11) NOT NULL,
  `grupuser` varchar(25) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_grupuser`
--

CREATE TABLE IF NOT EXISTS `tb_grupuser` (
`id` int(11) NOT NULL,
  `grupuser` varchar(25) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_hargapulsa`
--

CREATE TABLE IF NOT EXISTS `tb_hargapulsa` (
`id` int(5) NOT NULL,
  `kartu` varchar(20) NOT NULL,
  `harga` int(20) NOT NULL,
  `hargajual` int(20) NOT NULL,
  `status` int(1) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_headcarts`
--

CREATE TABLE IF NOT EXISTS `tb_headcarts` (
`id` int(5) NOT NULL,
  `session` varchar(50) NOT NULL,
  `bank` varchar(50) NOT NULL,
  `disc` int(3) NOT NULL,
  `kulir` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `totaldisc` int(11) NOT NULL,
  `totalbayar` int(11) NOT NULL,
  `kota` varchar(50) NOT NULL,
  `alamat` varchar(50) NOT NULL,
  `kodepos` varchar(30) NOT NULL,
  `atas_nama` varchar(100) NOT NULL,
  `telepon` varchar(50) NOT NULL,
  `voucher` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_headtrans`
--

CREATE TABLE IF NOT EXISTS `tb_headtrans` (
`id` int(5) NOT NULL,
  `sumber` int(3) NOT NULL,
  `periode` varchar(20) NOT NULL,
  `bank_tujuan` int(11) NOT NULL,
  `username` varchar(80) NOT NULL,
  `idgames` varchar(100) NOT NULL,
  `nofak` varchar(16) NOT NULL,
  `games` varchar(80) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `total` int(20) NOT NULL,
  `totalmenang` int(20) NOT NULL,
  `modul` varchar(80) NOT NULL,
  `transfer` varchar(100) NOT NULL,
  `jenis` varchar(10) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=145 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_headtrans_09052014`
--

CREATE TABLE IF NOT EXISTS `tb_headtrans_09052014` (
`id` int(5) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(80) NOT NULL,
  `nofak` varchar(16) NOT NULL,
  `tanggal` date NOT NULL,
  `total` int(20) NOT NULL,
  `tracking` varchar(120) NOT NULL,
  `status` varchar(20) NOT NULL,
  `kulirservice` varchar(120) NOT NULL,
  `alamat` varchar(50) NOT NULL,
  `kota` varchar(50) NOT NULL,
  `kabupaten` varchar(50) NOT NULL,
  `kecamatan` varchar(50) NOT NULL,
  `keterangan` text NOT NULL,
  `bank` varchar(30) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_history`
--

CREATE TABLE IF NOT EXISTS `tb_history` (
`id` int(11) NOT NULL,
  `idcase` int(11) NOT NULL,
  `tglmulai` date NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `solusi` varchar(100) NOT NULL,
  `pic` varchar(50) NOT NULL,
  `note` text NOT NULL,
  `tglselesai` date NOT NULL,
  `status` varchar(50) NOT NULL,
  `idproduk` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_history1`
--

CREATE TABLE IF NOT EXISTS `tb_history1` (
  `id` int(5) NOT NULL DEFAULT '0',
  `sumber` varchar(50) NOT NULL,
  `periode` varchar(20) NOT NULL,
  `username` varchar(80) NOT NULL,
  `nofak` varchar(16) NOT NULL,
  `games` varchar(80) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `total` int(20) NOT NULL,
  `totalmenang` int(20) NOT NULL,
  `modul` varchar(80) NOT NULL,
  `transfer` varchar(100) NOT NULL,
  `jenis` varchar(10) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_history2`
--

CREATE TABLE IF NOT EXISTS `tb_history2` (
  `id` int(5) NOT NULL DEFAULT '0',
  `sumber` varchar(50) NOT NULL,
  `periode` varchar(20) NOT NULL,
  `username` varchar(80) NOT NULL,
  `nofak` varchar(16) NOT NULL,
  `games` varchar(80) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `total` int(20) NOT NULL,
  `totalmenang` int(20) NOT NULL,
  `modul` varchar(80) NOT NULL,
  `transfer` varchar(100) NOT NULL,
  `jenis` varchar(10) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_history3`
--

CREATE TABLE IF NOT EXISTS `tb_history3` (
  `id` int(5) NOT NULL DEFAULT '0',
  `sumber` varchar(50) NOT NULL,
  `periode` varchar(20) NOT NULL,
  `username` varchar(80) NOT NULL,
  `nofak` varchar(16) NOT NULL,
  `games` varchar(80) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `total` int(20) NOT NULL,
  `totalmenang` int(20) NOT NULL,
  `modul` varchar(80) NOT NULL,
  `transfer` varchar(100) NOT NULL,
  `jenis` varchar(10) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_history4`
--

CREATE TABLE IF NOT EXISTS `tb_history4` (
  `id` int(5) NOT NULL DEFAULT '0',
  `sumber` varchar(50) NOT NULL,
  `periode` varchar(20) NOT NULL,
  `username` varchar(80) NOT NULL,
  `nofak` varchar(16) NOT NULL,
  `games` varchar(80) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `total` int(20) NOT NULL,
  `totalmenang` int(20) NOT NULL,
  `modul` varchar(80) NOT NULL,
  `transfer` varchar(100) NOT NULL,
  `jenis` varchar(10) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_history5`
--

CREATE TABLE IF NOT EXISTS `tb_history5` (
  `id` int(5) NOT NULL DEFAULT '0',
  `sumber` varchar(50) NOT NULL,
  `periode` varchar(20) NOT NULL,
  `username` varchar(80) NOT NULL,
  `nofak` varchar(16) NOT NULL,
  `games` varchar(80) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `total` int(20) NOT NULL,
  `totalmenang` int(20) NOT NULL,
  `modul` varchar(80) NOT NULL,
  `transfer` varchar(100) NOT NULL,
  `jenis` varchar(10) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_history6`
--

CREATE TABLE IF NOT EXISTS `tb_history6` (
  `id` int(5) NOT NULL DEFAULT '0',
  `sumber` varchar(50) NOT NULL,
  `periode` varchar(20) NOT NULL,
  `username` varchar(80) NOT NULL,
  `nofak` varchar(16) NOT NULL,
  `games` varchar(80) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `total` int(20) NOT NULL,
  `totalmenang` int(20) NOT NULL,
  `modul` varchar(80) NOT NULL,
  `transfer` varchar(100) NOT NULL,
  `jenis` varchar(10) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_history7`
--

CREATE TABLE IF NOT EXISTS `tb_history7` (
  `id` int(5) NOT NULL DEFAULT '0',
  `sumber` varchar(50) NOT NULL,
  `periode` varchar(20) NOT NULL,
  `username` varchar(80) NOT NULL,
  `nofak` varchar(16) NOT NULL,
  `games` varchar(80) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `total` int(20) NOT NULL,
  `totalmenang` int(20) NOT NULL,
  `modul` varchar(80) NOT NULL,
  `transfer` varchar(100) NOT NULL,
  `jenis` varchar(10) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_history8`
--

CREATE TABLE IF NOT EXISTS `tb_history8` (
  `id` int(5) NOT NULL DEFAULT '0',
  `sumber` varchar(50) NOT NULL,
  `periode` varchar(20) NOT NULL,
  `username` varchar(80) NOT NULL,
  `nofak` varchar(16) NOT NULL,
  `games` varchar(80) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `total` int(20) NOT NULL,
  `totalmenang` int(20) NOT NULL,
  `modul` varchar(80) NOT NULL,
  `transfer` varchar(100) NOT NULL,
  `jenis` varchar(10) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_history9`
--

CREATE TABLE IF NOT EXISTS `tb_history9` (
  `id` int(5) NOT NULL DEFAULT '0',
  `sumber` varchar(50) NOT NULL,
  `periode` varchar(20) NOT NULL,
  `username` varchar(80) NOT NULL,
  `nofak` varchar(16) NOT NULL,
  `games` varchar(80) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `total` int(20) NOT NULL,
  `totalmenang` int(20) NOT NULL,
  `modul` varchar(80) NOT NULL,
  `transfer` varchar(100) NOT NULL,
  `jenis` varchar(10) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_history10`
--

CREATE TABLE IF NOT EXISTS `tb_history10` (
  `id` int(5) NOT NULL DEFAULT '0',
  `sumber` varchar(50) NOT NULL,
  `periode` varchar(20) NOT NULL,
  `username` varchar(80) NOT NULL,
  `nofak` varchar(16) NOT NULL,
  `games` varchar(80) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `total` int(20) NOT NULL,
  `totalmenang` int(20) NOT NULL,
  `modul` varchar(80) NOT NULL,
  `transfer` varchar(100) NOT NULL,
  `jenis` varchar(10) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_history11`
--

CREATE TABLE IF NOT EXISTS `tb_history11` (
  `id` int(5) NOT NULL DEFAULT '0',
  `sumber` varchar(50) NOT NULL,
  `periode` varchar(20) NOT NULL,
  `username` varchar(80) NOT NULL,
  `nofak` varchar(16) NOT NULL,
  `games` varchar(80) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `total` int(20) NOT NULL,
  `totalmenang` int(20) NOT NULL,
  `modul` varchar(80) NOT NULL,
  `transfer` varchar(100) NOT NULL,
  `jenis` varchar(10) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_history12`
--

CREATE TABLE IF NOT EXISTS `tb_history12` (
  `id` int(5) NOT NULL DEFAULT '0',
  `sumber` varchar(50) NOT NULL,
  `periode` varchar(20) NOT NULL,
  `username` varchar(80) NOT NULL,
  `nofak` varchar(16) NOT NULL,
  `games` varchar(80) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `total` int(20) NOT NULL,
  `totalmenang` int(20) NOT NULL,
  `modul` varchar(80) NOT NULL,
  `transfer` varchar(100) NOT NULL,
  `jenis` varchar(10) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_hotline`
--

CREATE TABLE IF NOT EXISTS `tb_hotline` (
`id` int(5) NOT NULL,
  `name` varchar(50) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(80) NOT NULL,
  `ym` varchar(80) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_jenis_transaksi`
--

CREATE TABLE IF NOT EXISTS `tb_jenis_transaksi` (
`id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis` varchar(10) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_kategorimemo`
--

CREATE TABLE IF NOT EXISTS `tb_kategorimemo` (
`id` int(5) NOT NULL,
  `tanggal` datetime NOT NULL,
  `waktu` time NOT NULL,
  `judul` varchar(120) NOT NULL,
  `name` varchar(80) NOT NULL,
  `kepada` varchar(80) NOT NULL,
  `status` int(1) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_layout`
--

CREATE TABLE IF NOT EXISTS `tb_layout` (
`id` int(4) NOT NULL,
  `name` varchar(120) NOT NULL,
  `module` varchar(80) NOT NULL,
  `posisi` varchar(120) NOT NULL,
  `status` int(1) NOT NULL,
  `image` varchar(50) NOT NULL,
  `urut` int(5) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=24 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_memo`
--

CREATE TABLE IF NOT EXISTS `tb_memo` (
`id` int(5) NOT NULL,
  `parent_id` int(5) NOT NULL,
  `name` varchar(80) NOT NULL,
  `kepada` varchar(80) NOT NULL,
  `simple` varchar(160) NOT NULL,
  `description` text NOT NULL,
  `tanggal` datetime NOT NULL,
  `waktu` time NOT NULL,
  `status` int(1) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_menu`
--

CREATE TABLE IF NOT EXISTS `tb_menu` (
`id` int(11) NOT NULL,
  `idgroup` int(5) NOT NULL,
  `namamenu` varchar(50) NOT NULL,
  `setting` varchar(80) NOT NULL,
  `tab` varchar(50) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `namamodule` varchar(255) NOT NULL,
  `linkmenu` varchar(255) NOT NULL,
  `namafile` varchar(120) NOT NULL,
  `status` varchar(2) NOT NULL,
  `tambah` varchar(2) NOT NULL,
  `ubah` varchar(2) NOT NULL,
  `hapus` varchar(2) NOT NULL,
  `tampil` varchar(2) NOT NULL,
  `cetak` varchar(2) NOT NULL,
  `urut` int(3) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=187 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_menu_link`
--

CREATE TABLE IF NOT EXISTS `tb_menu_link` (
`product_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_menu_sub`
--

CREATE TABLE IF NOT EXISTS `tb_menu_sub` (
`id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `simple` text,
  `images` varchar(50) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_menu_top`
--

CREATE TABLE IF NOT EXISTS `tb_menu_top` (
`id` int(11) NOT NULL,
  `parent_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `pageid` varchar(5) DEFAULT NULL,
  `url` varchar(160) NOT NULL,
  `images` varchar(50) DEFAULT NULL,
  `urut` int(4) NOT NULL,
  `description` varchar(120) NOT NULL,
  `status` int(1) NOT NULL,
  `page` varchar(50) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=79 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_module`
--

CREATE TABLE IF NOT EXISTS `tb_module` (
`id` int(11) NOT NULL,
  `groupmenu` varchar(50) NOT NULL,
  `menu` varchar(80) NOT NULL,
  `module` varchar(50) DEFAULT NULL,
  `deskripsi` varchar(200) DEFAULT NULL,
  `parent` int(1) NOT NULL,
  `is_menu` tinyint(1) NOT NULL,
  `urut` int(11) NOT NULL DEFAULT '1'
) ENGINE=MyISAM AUTO_INCREMENT=78 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_newletter`
--

CREATE TABLE IF NOT EXISTS `tb_newletter` (
`id` int(11) NOT NULL,
  `group` int(11) NOT NULL,
  `email` varchar(120) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_newsletter`
--

CREATE TABLE IF NOT EXISTS `tb_newsletter` (
`id` int(5) NOT NULL,
  `title` varchar(150) NOT NULL,
  `tgl` date NOT NULL,
  `to` text NOT NULL,
  `from` varchar(120) NOT NULL,
  `description` text NOT NULL,
  `status` int(1) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_option`
--

CREATE TABLE IF NOT EXISTS `tb_option` (
`id` bigint(20) NOT NULL,
  `idpoll` int(5) NOT NULL,
  `pilihan` varchar(120) NOT NULL,
  `jumlah` bigint(20) NOT NULL,
  `warna` varchar(50) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_pages`
--

CREATE TABLE IF NOT EXISTS `tb_pages` (
`id` int(5) NOT NULL,
  `tanggal` date NOT NULL,
  `page` varchar(50) COLLATE latin1_general_ci NOT NULL,
  `title` varchar(120) COLLATE latin1_general_ci NOT NULL,
  `content` longtext COLLATE latin1_general_ci,
  `lan` varchar(2) COLLATE latin1_general_ci NOT NULL,
  `status` int(11) DEFAULT NULL,
  `metatitle` varchar(100) COLLATE latin1_general_ci NOT NULL,
  `keyword` text COLLATE latin1_general_ci,
  `description` text COLLATE latin1_general_ci
) ENGINE=MyISAM AUTO_INCREMENT=76 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_pay`
--

CREATE TABLE IF NOT EXISTS `tb_pay` (
`id` int(5) NOT NULL,
  `jenis` varchar(80) NOT NULL,
  `name` varchar(80) NOT NULL,
  `keterangan` text NOT NULL,
  `nilai` varchar(80) NOT NULL,
  `namafile` varchar(120) NOT NULL,
  `status` varchar(2) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=27 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_periode`
--

CREATE TABLE IF NOT EXISTS `tb_periode` (
`id` int(20) NOT NULL,
  `sumber` int(3) NOT NULL,
  `periode` varchar(20) NOT NULL,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL,
  `nomor` varchar(4) NOT NULL,
  `status` int(1) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_pertandingan`
--

CREATE TABLE IF NOT EXISTS `tb_pertandingan` (
`id` int(11) NOT NULL,
  `jenis_liga` varchar(100) NOT NULL,
  `club_home` varchar(100) NOT NULL,
  `club_away` varchar(100) NOT NULL,
  `logo_club_home` varchar(500) NOT NULL,
  `logo_club_away` varchar(500) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `handicap` varchar(100) NOT NULL,
  `is_highlight` tinyint(1) NOT NULL,
  `simple` varchar(200) NOT NULL,
  `description` longtext NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_pesan`
--

CREATE TABLE IF NOT EXISTS `tb_pesan` (
`id` int(11) NOT NULL,
  `parent_id` int(11) NOT NULL,
  `tanggal` datetime NOT NULL,
  `dari` varchar(200) NOT NULL,
  `kepada` varchar(200) NOT NULL,
  `subjek` text NOT NULL,
  `pesan` longtext NOT NULL,
  `is_read` tinyint(1) NOT NULL,
  `is_broadcast` tinyint(1) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_products`
--

CREATE TABLE IF NOT EXISTS `tb_products` (
`id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `merek` varchar(80) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `simple` varchar(255) DEFAULT NULL,
  `description` text,
  `price` int(11) NOT NULL,
  `special` int(11) NOT NULL,
  `member` int(1) NOT NULL,
  `images` varchar(50) DEFAULT NULL,
  `images_large` varchar(80) NOT NULL,
  `status` varchar(1) NOT NULL,
  `disc` int(50) NOT NULL,
  `atribut` varchar(255) NOT NULL,
  `spesial` varchar(1) NOT NULL,
  `new` varchar(1) NOT NULL,
  `add1` varchar(50) NOT NULL,
  `add2` varchar(50) NOT NULL,
  `add3` varchar(50) NOT NULL,
  `qty` int(3) NOT NULL,
  `berat` int(3) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_products_catproducts`
--

CREATE TABLE IF NOT EXISTS `tb_products_catproducts` (
  `product_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_produk`
--

CREATE TABLE IF NOT EXISTS `tb_produk` (
`id` int(11) NOT NULL,
  `kode` varchar(20) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `logo` varchar(500) NOT NULL,
  `linkpage` varchar(200) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `id_produk_kategori` int(11) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=34 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_produk_kategori`
--

CREATE TABLE IF NOT EXISTS `tb_produk_kategori` (
`id` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL,
  `keterangan` varchar(200) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_quiz`
--

CREATE TABLE IF NOT EXISTS `tb_quiz` (
`id` int(11) NOT NULL,
  `question` text NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_referral`
--

CREATE TABLE IF NOT EXISTS `tb_referral` (
`id` int(11) NOT NULL,
  `referral` varchar(200) NOT NULL,
  `tanggal` date NOT NULL,
  `username` varchar(200) NOT NULL,
  `produk` varchar(200) NOT NULL,
  `idgames` varchar(200) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_saldotransaksi`
--

CREATE TABLE IF NOT EXISTS `tb_saldotransaksi` (
`id` int(5) NOT NULL,
  `sumber` varchar(50) NOT NULL,
  `periode` varchar(20) NOT NULL,
  `username` varchar(120) NOT NULL,
  `games` varchar(120) NOT NULL,
  `bulan1` int(25) NOT NULL,
  `bulan2` int(25) NOT NULL,
  `bulan3` int(25) NOT NULL,
  `bulan4` int(25) NOT NULL,
  `bulan5` int(25) NOT NULL,
  `bulan6` int(25) NOT NULL,
  `bulan7` int(25) NOT NULL,
  `bulan8` int(25) NOT NULL,
  `bulan9` int(25) NOT NULL,
  `bulan10` int(25) NOT NULL,
  `bulan11` int(25) NOT NULL,
  `bulan12` int(25) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_setting`
--

CREATE TABLE IF NOT EXISTS `tb_setting` (
`id` int(5) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `under` varchar(8) NOT NULL,
  `password` varchar(20) NOT NULL,
  `alamat` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `kota` varchar(120) NOT NULL,
  `telpon` varchar(20) NOT NULL,
  `bb` varchar(10) NOT NULL,
  `whatsapp` varchar(50) NOT NULL,
  `line` varchar(100) NOT NULL,
  `skype` varchar(30) NOT NULL,
  `wechat` varchar(30) NOT NULL,
  `ym` varchar(80) NOT NULL,
  `ym1` varchar(80) NOT NULL,
  `ym2` varchar(80) NOT NULL,
  `nomor` int(5) NOT NULL,
  `format` varchar(120) NOT NULL,
  `digit` int(2) NOT NULL,
  `facebook` varchar(255) NOT NULL,
  `twitter` varchar(255) NOT NULL,
  `pengumuman` text NOT NULL,
  `quotes` varchar(4) NOT NULL,
  `favico` varchar(120) NOT NULL,
  `logo` varchar(120) NOT NULL,
  `thumb_width` float(10,2) NOT NULL,
  `thumb_height` float(10,2) NOT NULL,
  `thumb_column` float(10,2) NOT NULL,
  `thumb_total` float(10,2) NOT NULL,
  `thumb_margin` float(10,2) NOT NULL,
  `maintenance` varchar(30) NOT NULL,
  `metakey` varchar(250) NOT NULL,
  `metadesc` varchar(250) NOT NULL,
  `metatitle` varchar(250) NOT NULL,
  `javascript` text,
  `setadd` int(1) NOT NULL,
  `path_user` varchar(20) NOT NULL,
  `version` varchar(12) NOT NULL,
  `serial` text,
  `bulan` varchar(2) NOT NULL,
  `note_developer` text,
  `fax` varchar(20) NOT NULL,
  `google_analytics` text,
  `shippingfee` int(11) NOT NULL,
  `contact` text NOT NULL,
  `allsettings` longtext NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_status`
--

CREATE TABLE IF NOT EXISTS `tb_status` (
`id` int(11) NOT NULL,
  `namastatus` varchar(25) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_tebakskor`
--

CREATE TABLE IF NOT EXISTS `tb_tebakskor` (
`id` int(11) NOT NULL,
  `username` varchar(200) NOT NULL,
  `email` varchar(300) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `bank` varchar(50) NOT NULL,
  `no_rekening` varchar(200) NOT NULL,
  `nama_rekening` varchar(200) NOT NULL,
  `nilai_hadiah` varchar(200) NOT NULL,
  `team1` varchar(200) NOT NULL,
  `skor1` varchar(200) NOT NULL,
  `team2` varchar(200) NOT NULL,
  `skor2` varchar(200) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_template`
--

CREATE TABLE IF NOT EXISTS `tb_template` (
`id` int(11) NOT NULL,
  `name_template` varchar(50) NOT NULL,
  `name_table` varchar(50) NOT NULL,
  `ket` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_testi`
--

CREATE TABLE IF NOT EXISTS `tb_testi` (
`id` int(5) NOT NULL,
  `tanggal` date NOT NULL,
  `nama` varchar(120) NOT NULL,
  `kota` varchar(20) NOT NULL,
  `email` varchar(120) NOT NULL,
  `pesan` varchar(250) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_togel`
--

CREATE TABLE IF NOT EXISTS `tb_togel` (
`id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `periode` varchar(11) NOT NULL,
  `hasil` varchar(4) NOT NULL,
  `gg` varchar(10) NOT NULL,
  `bk` varchar(10) NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=77 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaksi`
--

CREATE TABLE IF NOT EXISTS `tb_transaksi` (
`id` int(5) NOT NULL,
  `sumber` int(3) NOT NULL,
  `periode` varchar(20) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `username` varchar(200) NOT NULL,
  `gameid` varchar(50) NOT NULL,
  `nama` varchar(80) NOT NULL,
  `bank` varchar(20) NOT NULL,
  `no_rekening` varchar(200) NOT NULL,
  `nama_rekening` varchar(200) NOT NULL,
  `produk` varchar(20) NOT NULL,
  `produk_transfer` varchar(20) NOT NULL,
  `gameid_transfer` varchar(100) NOT NULL,
  `jenis` varchar(20) NOT NULL,
  `jumlah` int(25) NOT NULL,
  `jumlah_reject` int(30) NOT NULL,
  `approveby` varchar(80) NOT NULL,
  `approvedate` datetime NOT NULL,
  `tujuan` varchar(10) NOT NULL,
  `status` varchar(2) NOT NULL,
  `keterangan` text NOT NULL,
  `pesan` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaksi_backup`
--

CREATE TABLE IF NOT EXISTS `tb_transaksi_backup` (
`id` int(5) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `username` varchar(80) NOT NULL,
  `nama` varchar(80) NOT NULL,
  `bank` varchar(80) NOT NULL,
  `no_rekening` varchar(80) NOT NULL,
  `nama_rekening` varchar(80) NOT NULL,
  `produk` varchar(120) NOT NULL,
  `jumlah` int(30) NOT NULL,
  `jenis` varchar(20) NOT NULL,
  `approveby` varchar(80) NOT NULL,
  `approvedate` date NOT NULL,
  `status` varchar(80) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE IF NOT EXISTS `tb_user` (
`id` int(5) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `tgllogin` date NOT NULL,
  `grupuser` varchar(25) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `ym` varchar(120) NOT NULL,
  `password` varchar(120) NOT NULL,
  `alamat` varchar(180) NOT NULL,
  `telp` varchar(120) NOT NULL,
  `hp` varchar(25) NOT NULL,
  `kecamatan` int(5) NOT NULL,
  `kelurahan` int(5) NOT NULL,
  `kodepos` varchar(15) NOT NULL,
  `tempatlahir` varchar(120) NOT NULL,
  `tgllahir` varchar(12) NOT NULL,
  `sex` varchar(8) NOT NULL,
  `ktp` varchar(120) NOT NULL,
  `tgldaftar` date NOT NULL,
  `tglaktivasi` date NOT NULL,
  `tglvalidasi` date NOT NULL,
  `verifikasi` varchar(120) NOT NULL,
  `status` int(1) NOT NULL,
  `validasi` int(1) NOT NULL,
  `launch_time` varchar(120) NOT NULL,
  `sessid` varchar(120) NOT NULL,
  `profile` int(1) NOT NULL,
  `aktivasi` int(1) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_ym`
--

CREATE TABLE IF NOT EXISTS `tb_ym` (
`id` int(4) NOT NULL,
  `nama` varchar(50) COLLATE latin1_general_ci NOT NULL,
  `ymid` varchar(150) COLLATE latin1_general_ci NOT NULL DEFAULT '',
  `jabatan` varchar(80) COLLATE latin1_general_ci NOT NULL,
  `gambar_off` varchar(80) COLLATE latin1_general_ci NOT NULL,
  `gambar_on` varchar(120) COLLATE latin1_general_ci NOT NULL
) ENGINE=MyISAM AUTO_INCREMENT=34 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbcontent_catcontent`
--
ALTER TABLE `tbcontent_catcontent`
 ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `tb_add_image`
--
ALTER TABLE `tb_add_image`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_album`
--
ALTER TABLE `tb_album`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_autorisasi`
--
ALTER TABLE `tb_autorisasi`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_autorisasi09062014`
--
ALTER TABLE `tb_autorisasi09062014`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_bahasa`
--
ALTER TABLE `tb_bahasa`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_bank`
--
ALTER TABLE `tb_bank`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_banner`
--
ALTER TABLE `tb_banner`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_berita`
--
ALTER TABLE `tb_berita`
 ADD PRIMARY KEY (`id`), ADD KEY `archive` (`archive`), ADD KEY `judul` (`judul`);

--
-- Indexes for table `tb_carts`
--
ALTER TABLE `tb_carts`
 ADD PRIMARY KEY (`id`), ADD KEY `name` (`basketsession`), ADD KEY `tanggal` (`product_price`);

--
-- Indexes for table `tb_case`
--
ALTER TABLE `tb_case`
 ADD PRIMARY KEY (`id`), ADD KEY `case` (`case`);

--
-- Indexes for table `tb_catcontent`
--
ALTER TABLE `tb_catcontent`
 ADD PRIMARY KEY (`id`), ADD KEY `name` (`name`);

--
-- Indexes for table `tb_catproducts`
--
ALTER TABLE `tb_catproducts`
 ADD PRIMARY KEY (`id`), ADD KEY `name` (`name`);

--
-- Indexes for table `tb_comment`
--
ALTER TABLE `tb_comment`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_confirm`
--
ALTER TABLE `tb_confirm`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_content`
--
ALTER TABLE `tb_content`
 ADD PRIMARY KEY (`id`), ADD KEY `name` (`name`);

--
-- Indexes for table `tb_content_catcontent`
--
ALTER TABLE `tb_content_catcontent`
 ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `tb_csv`
--
ALTER TABLE `tb_csv`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_customer`
--
ALTER TABLE `tb_customer`
 ADD PRIMARY KEY (`id`), ADD KEY `email` (`email`), ADD KEY `nama` (`nama`), ADD KEY `email_2` (`email`), ADD KEY `email_3` (`email`), ADD KEY `nama_2` (`nama`), ADD KEY `email_4` (`email`);

--
-- Indexes for table `tb_detailcsv`
--
ALTER TABLE `tb_detailcsv`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_detailtrans`
--
ALTER TABLE `tb_detailtrans`
 ADD KEY `id` (`id`);

--
-- Indexes for table `tb_detemplate`
--
ALTER TABLE `tb_detemplate`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_dethistory`
--
ALTER TABLE `tb_dethistory`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_detproduk`
--
ALTER TABLE `tb_detproduk`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_download`
--
ALTER TABLE `tb_download`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_faq`
--
ALTER TABLE `tb_faq`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_gamecustomer`
--
ALTER TABLE `tb_gamecustomer`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_gamecustomer_08082014`
--
ALTER TABLE `tb_gamecustomer_08082014`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_gmenu`
--
ALTER TABLE `tb_gmenu`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_groupmenu`
--
ALTER TABLE `tb_groupmenu`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_grupcustomer`
--
ALTER TABLE `tb_grupcustomer`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_grupuser`
--
ALTER TABLE `tb_grupuser`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_hargapulsa`
--
ALTER TABLE `tb_hargapulsa`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_headcarts`
--
ALTER TABLE `tb_headcarts`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_headtrans`
--
ALTER TABLE `tb_headtrans`
 ADD KEY `id` (`id`);

--
-- Indexes for table `tb_headtrans_09052014`
--
ALTER TABLE `tb_headtrans_09052014`
 ADD KEY `id` (`id`);

--
-- Indexes for table `tb_history`
--
ALTER TABLE `tb_history`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_hotline`
--
ALTER TABLE `tb_hotline`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_jenis_transaksi`
--
ALTER TABLE `tb_jenis_transaksi`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_kategorimemo`
--
ALTER TABLE `tb_kategorimemo`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_layout`
--
ALTER TABLE `tb_layout`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_memo`
--
ALTER TABLE `tb_memo`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_menu`
--
ALTER TABLE `tb_menu`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_menu_link`
--
ALTER TABLE `tb_menu_link`
 ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `tb_menu_sub`
--
ALTER TABLE `tb_menu_sub`
 ADD PRIMARY KEY (`id`), ADD KEY `name` (`name`);

--
-- Indexes for table `tb_menu_top`
--
ALTER TABLE `tb_menu_top`
 ADD PRIMARY KEY (`id`), ADD KEY `name` (`name`);

--
-- Indexes for table `tb_module`
--
ALTER TABLE `tb_module`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_newletter`
--
ALTER TABLE `tb_newletter`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_newsletter`
--
ALTER TABLE `tb_newsletter`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_option`
--
ALTER TABLE `tb_option`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_pages`
--
ALTER TABLE `tb_pages`
 ADD PRIMARY KEY (`id`), ADD KEY `judul` (`page`);

--
-- Indexes for table `tb_pay`
--
ALTER TABLE `tb_pay`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_periode`
--
ALTER TABLE `tb_periode`
 ADD PRIMARY KEY (`id`), ADD KEY `id` (`id`);

--
-- Indexes for table `tb_pertandingan`
--
ALTER TABLE `tb_pertandingan`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_pesan`
--
ALTER TABLE `tb_pesan`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_products`
--
ALTER TABLE `tb_products`
 ADD PRIMARY KEY (`id`), ADD KEY `name` (`name`), ADD KEY `tanggal` (`tanggal`);

--
-- Indexes for table `tb_products_catproducts`
--
ALTER TABLE `tb_products_catproducts`
 ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `tb_produk`
--
ALTER TABLE `tb_produk`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_produk_kategori`
--
ALTER TABLE `tb_produk_kategori`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_quiz`
--
ALTER TABLE `tb_quiz`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_referral`
--
ALTER TABLE `tb_referral`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_saldotransaksi`
--
ALTER TABLE `tb_saldotransaksi`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_setting`
--
ALTER TABLE `tb_setting`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_status`
--
ALTER TABLE `tb_status`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_tebakskor`
--
ALTER TABLE `tb_tebakskor`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_template`
--
ALTER TABLE `tb_template`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_testi`
--
ALTER TABLE `tb_testi`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_togel`
--
ALTER TABLE `tb_togel`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
 ADD PRIMARY KEY (`id`), ADD KEY `id` (`id`);

--
-- Indexes for table `tb_transaksi_backup`
--
ALTER TABLE `tb_transaksi_backup`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
 ADD PRIMARY KEY (`id`), ADD KEY `email` (`email`), ADD KEY `nama` (`nama`), ADD KEY `email_2` (`email`), ADD KEY `email_3` (`email`), ADD KEY `nama_2` (`nama`), ADD KEY `email_4` (`email`);

--
-- Indexes for table `tb_ym`
--
ALTER TABLE `tb_ym`
 ADD PRIMARY KEY (`id`), ADD KEY `ymid` (`ymid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbcontent_catcontent`
--
ALTER TABLE `tbcontent_catcontent`
MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=40;
--
-- AUTO_INCREMENT for table `tb_add_image`
--
ALTER TABLE `tb_add_image`
MODIFY `id` int(3) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `tb_album`
--
ALTER TABLE `tb_album`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_autorisasi`
--
ALTER TABLE `tb_autorisasi`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=3523;
--
-- AUTO_INCREMENT for table `tb_autorisasi09062014`
--
ALTER TABLE `tb_autorisasi09062014`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_bahasa`
--
ALTER TABLE `tb_bahasa`
MODIFY `id` int(3) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=9;
--
-- AUTO_INCREMENT for table `tb_bank`
--
ALTER TABLE `tb_bank`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=14;
--
-- AUTO_INCREMENT for table `tb_banner`
--
ALTER TABLE `tb_banner`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=81;
--
-- AUTO_INCREMENT for table `tb_berita`
--
ALTER TABLE `tb_berita`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_carts`
--
ALTER TABLE `tb_carts`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_case`
--
ALTER TABLE `tb_case`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_catcontent`
--
ALTER TABLE `tb_catcontent`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `tb_catproducts`
--
ALTER TABLE `tb_catproducts`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_comment`
--
ALTER TABLE `tb_comment`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=13;
--
-- AUTO_INCREMENT for table `tb_confirm`
--
ALTER TABLE `tb_confirm`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_content`
--
ALTER TABLE `tb_content`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=1565;
--
-- AUTO_INCREMENT for table `tb_csv`
--
ALTER TABLE `tb_csv`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_customer`
--
ALTER TABLE `tb_customer`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=860;
--
-- AUTO_INCREMENT for table `tb_detailcsv`
--
ALTER TABLE `tb_detailcsv`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_detailtrans`
--
ALTER TABLE `tb_detailtrans`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_detemplate`
--
ALTER TABLE `tb_detemplate`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_dethistory`
--
ALTER TABLE `tb_dethistory`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_detproduk`
--
ALTER TABLE `tb_detproduk`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=28;
--
-- AUTO_INCREMENT for table `tb_download`
--
ALTER TABLE `tb_download`
MODIFY `id` int(4) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_faq`
--
ALTER TABLE `tb_faq`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=33;
--
-- AUTO_INCREMENT for table `tb_gamecustomer`
--
ALTER TABLE `tb_gamecustomer`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=561;
--
-- AUTO_INCREMENT for table `tb_gamecustomer_08082014`
--
ALTER TABLE `tb_gamecustomer_08082014`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `tb_gmenu`
--
ALTER TABLE `tb_gmenu`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=49;
--
-- AUTO_INCREMENT for table `tb_groupmenu`
--
ALTER TABLE `tb_groupmenu`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=8;
--
-- AUTO_INCREMENT for table `tb_grupcustomer`
--
ALTER TABLE `tb_grupcustomer`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `tb_grupuser`
--
ALTER TABLE `tb_grupuser`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `tb_hargapulsa`
--
ALTER TABLE `tb_hargapulsa`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_headcarts`
--
ALTER TABLE `tb_headcarts`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_headtrans`
--
ALTER TABLE `tb_headtrans`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=145;
--
-- AUTO_INCREMENT for table `tb_headtrans_09052014`
--
ALTER TABLE `tb_headtrans_09052014`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_history`
--
ALTER TABLE `tb_history`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_hotline`
--
ALTER TABLE `tb_hotline`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_jenis_transaksi`
--
ALTER TABLE `tb_jenis_transaksi`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT for table `tb_kategorimemo`
--
ALTER TABLE `tb_kategorimemo`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=10;
--
-- AUTO_INCREMENT for table `tb_layout`
--
ALTER TABLE `tb_layout`
MODIFY `id` int(4) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=24;
--
-- AUTO_INCREMENT for table `tb_memo`
--
ALTER TABLE `tb_memo`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=17;
--
-- AUTO_INCREMENT for table `tb_menu`
--
ALTER TABLE `tb_menu`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=187;
--
-- AUTO_INCREMENT for table `tb_menu_link`
--
ALTER TABLE `tb_menu_link`
MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_menu_sub`
--
ALTER TABLE `tb_menu_sub`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_menu_top`
--
ALTER TABLE `tb_menu_top`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=79;
--
-- AUTO_INCREMENT for table `tb_module`
--
ALTER TABLE `tb_module`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=78;
--
-- AUTO_INCREMENT for table `tb_newletter`
--
ALTER TABLE `tb_newletter`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_newsletter`
--
ALTER TABLE `tb_newsletter`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_option`
--
ALTER TABLE `tb_option`
MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `tb_pages`
--
ALTER TABLE `tb_pages`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=76;
--
-- AUTO_INCREMENT for table `tb_pay`
--
ALTER TABLE `tb_pay`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=27;
--
-- AUTO_INCREMENT for table `tb_periode`
--
ALTER TABLE `tb_periode`
MODIFY `id` int(20) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_pertandingan`
--
ALTER TABLE `tb_pertandingan`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_pesan`
--
ALTER TABLE `tb_pesan`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_products`
--
ALTER TABLE `tb_products`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_produk`
--
ALTER TABLE `tb_produk`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=34;
--
-- AUTO_INCREMENT for table `tb_produk_kategori`
--
ALTER TABLE `tb_produk_kategori`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT for table `tb_quiz`
--
ALTER TABLE `tb_quiz`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_referral`
--
ALTER TABLE `tb_referral`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_saldotransaksi`
--
ALTER TABLE `tb_saldotransaksi`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `tb_setting`
--
ALTER TABLE `tb_setting`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `tb_status`
--
ALTER TABLE `tb_status`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `tb_tebakskor`
--
ALTER TABLE `tb_tebakskor`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_template`
--
ALTER TABLE `tb_template`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_testi`
--
ALTER TABLE `tb_testi`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=20;
--
-- AUTO_INCREMENT for table `tb_togel`
--
ALTER TABLE `tb_togel`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=77;
--
-- AUTO_INCREMENT for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_transaksi_backup`
--
ALTER TABLE `tb_transaksi_backup`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=20;
--
-- AUTO_INCREMENT for table `tb_ym`
--
ALTER TABLE `tb_ym`
MODIFY `id` int(4) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=34;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
