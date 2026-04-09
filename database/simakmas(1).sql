-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 07, 2022 at 09:11 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 7.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `simakmas`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_bank`
--

CREATE TABLE `tbl_bank` (
  `sandi_bank` varchar(3) NOT NULL,
  `nm_bank` text NOT NULL,
  `website` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_bank`
--

INSERT INTO `tbl_bank` (`sandi_bank`, `nm_bank`, `website`) VALUES
('002', 'PT BANK RAKYAT INDONESIA (PERSERO) Tbk', 'www.bri.co.id'),
('008', 'PT BANK MANDIRI (PERSERO) Tbk', 'www.bankmandiri.co.id'),
('009', 'PT BANK NEGARA INDONESIA (PERSERO) Tbk', 'www.bni.co.id'),
('011', 'PT BANK DANAMON INDONESIA Tbk', 'www.danamon.co.id'),
('013', 'PT BANK PERMATA Tbk', 'www.permatabank.com'),
('014', 'PT BANK CENTRAL ASIA Tbk', 'www.bca.co.id'),
('016', 'PT BANK MAYBANK  INDONESIA Tbk', 'www.maybank.co.id'),
('019', 'PT PAN INDONESIA BANK Tbk', 'www.panin.co.id'),
('022', 'PT BANK CIMB NIAGA Tbk', 'www.cimbniaga.com'),
('023', 'PT BANK UOB INDONESIA', 'www.uob.co.id'),
('028', 'PT BANK OCBC NISP Tbk', 'www.ocbcnisp.com'),
('031', 'CITIBANK N.A.', 'www.citibank.co.id'),
('032', 'JP MORGAN CHASE BANK NA', 'www.jpmorganchase.com'),
('033', 'BANK OF AMERICA N.A', 'www.bankofamerica.com'),
('036', 'PT BANK CHINA CONSTRUCTION BANK INDONESIA Tbk', 'http://idn.ccb.com/'),
('037', 'PT BANK ARTHA GRAHA INTERNASIONAL Tbk', 'www.arthagraha.com'),
('040', 'BANGKOK BANK PCL', 'www.bangkokbank.co.id'),
('042', 'MUFG BANK LTD', 'www.mufg.co.id'),
('046', 'PT BANK DBS INDONESIA', 'www.dbs.com'),
('047', 'PT BANK RESONA PERDANIA', 'www.perdania.co.id'),
('048', 'PT BANK MIZUHO INDONESIA', 'www.mizuhocbk.co.id'),
('050', 'STANDARD CHARTERED BANK', 'www.standardchartered.com'),
('054', 'PT BANK CAPITAL INDONESIA Tbk', 'www.bankcapital.co.id'),
('057', 'PT BANK BNP PARIBAS INDONESIA', 'www.bnpparibas.co.id'),
('061', 'PT BANK ANZ INDONESIA', 'www.anz.com'),
('067', 'DEUTSCHE BANK AG', 'www.deutsche-bank.co.id/indonesia'),
('069', 'BANK OF CHINA (HONG KONG) LIMITED CABANG JAKARTA', 'www.bankofchina.co.id'),
('076', 'PT BANK BUMI ARTA Tbk', 'www.bankbba.co.id'),
('087', 'PT BANK HSBC INDONESIA', 'www.hsbc.co.id'),
('095', 'PT BANK JTRUST INDONESIA Tbk', 'www.jtrustbank.co.id'),
('097', 'PT BANK MAYAPADA INTERNATIONAL Tbk', 'www.bankmayapada.com'),
('110', 'PT BPD JAWA BARAT DAN BANTEN Tbk', 'www.bankjabar.co.id'),
('111', 'PT BPD DKI', 'www.bankdki.co.id'),
('112', 'PT BPD DAERAH ISTIMEWA YOGYAKARTA', 'www.bpddiy.co.id'),
('113', 'PT BPD JAWA TENGAH', 'www.bankjateng.co.id'),
('114', 'PT BPD JAWA TIMUR Tbk', 'www.bankjatim.co.id'),
('115', 'PT BPD JAMBI', 'www.bankjambi.co.id'),
('116', 'PT BANK ACEH SYARIAH', 'www.bankaceh.co.id'),
('117', 'PT BPD SUMATERA UTARA', 'www.banksumut.com'),
('118', 'PT BANK NAGARI', 'www.banknagari.co.id'),
('119', 'PT BPD RIAU KEPRI', 'www.bankriau.co.id'),
('120', 'PT BPD SUMATERA SELATAN DAN BANGKA BELITUNG', 'www.banksumselbabel.com'),
('121', 'PT BPD LAMPUNG', 'www.banklampung.co.id'),
('122', 'PT BPD KALIMANTAN SELATAN', 'www.bankbpdkalsel.co.id'),
('123', 'PT BPD KALIMANTAN BARAT', 'www.bankkalbar.co.id'),
('124', 'PT BPD KALIMANTAN TIMUR DAN KALIMANTAN UTARA', 'www.bankkaltim.com'),
('125', 'PT BPD KALIMANTAN TENGAH', 'www.bp-kalteng.com'),
('126', 'PT BPD SULAWESI SELATAN DAN SULAWESI BARAT', 'www.banksulsel.co.id'),
('127', 'PT BPD SULAWESI UTARA DAN  GORONTALO', 'www.banksulutgo.co.id'),
('128', 'PT BANK NTB SYARIAH', 'www.bankntb.co.id'),
('129', 'PT BPD BALI', 'www.bpdbali.co.id'),
('130', 'PT BPD NUSA TENGGARA TIMUR', 'www.bpdntt.co.id'),
('131', 'PT BPD MALUKU DAN MALUKU UTARA', 'www.bankmaluku.co.id'),
('132', 'PT BPD PAPUA', 'www.bankpapua.com'),
('133', 'PT BPD BENGKULU', 'www.bankbengkulu.co.id'),
('134', 'PT BPD SULAWESI TENGAH', 'www.sulteng.go.id'),
('135', 'PT BPD SULAWESI TENGGARA', 'www.banksultra.co.id'),
('137', 'PT BPD BANTEN Tbk', 'www.bankbanten.co.id'),
('146', 'PT BANK OF INDIA INDONESIA Tbk', 'www.boiindonesia.co.id'),
('147', 'PT BANK MUAMALAT INDONESIA Tbk', 'www.muamalatbank.com'),
('151', 'PT BANK MESTIKA DHARMA Tbk', 'www.bankmestika.co.id'),
('152', 'PT BANK SHINHAN INDONESIA', 'www.shinhan.co.id'),
('153', 'PT BANK SINARMAS Tbk', 'www.banksinarmas .co.id'),
('157', 'PT BANK MASPION INDONESIA Tbk', 'www.bankmaspion.co.id'),
('161', 'PT BANK GANESHA Tbk', 'www.bankganesha.co.id'),
('164', 'PT BANK ICBC INDONESIA', 'www.icbcindo.com'),
('167', 'PT BANK QNB INDONESIA Tbk', 'www.qnb.co.id'),
('200', 'PT BANK TABUNGAN NEGARA (PERSERO) Tbk', 'www.btn.co.id'),
('212', 'PT BANK WOORI SAUDARA INDONESIA 1906 Tbk', 'www.banksaudara.com'),
('213', 'PT BANK BTPN Tbk', 'www.btpn.com'),
('405', 'PT BANK VICTORIA SYARIAH', 'www.bankvictoriasyariah.co.id'),
('425', 'PT BANK JABAR BANTEN SYARIAH', 'www.bjbsyariah.co.id'),
('426', 'PT BANK MEGA Tbk', 'www.bankmega.com'),
('441', 'PT BANK KB BUKOPIN Tbk', 'www.bukopin.co.id'),
('451', 'PT BANK SYARIAH INDONESIA Tbk *)', 'www.bankbsi.co.id/'),
('459', 'PT BANK BISNIS INTERNASIONAL', 'www.bankbisnis.com'),
('472', 'PT BANK JASA JAKARTA', 'www.bjj.co.id'),
('484', 'PT BANK KEB HANA INDONESIA', 'www.hanabank.co.id'),
('485', 'PT BANK MNC INTERNASIONAL Tbk', 'www.mncbank.co.id'),
('490', 'PT BANK NEO COMMERCE Tbk', 'www.yudhabhakti.co.id'),
('494', 'PT BANK RAYA INDONESIA Tbk', 'www.bankagro.co.id'),
('498', 'PT BANK SBI INDONESIA', 'www.sbiindo.com'),
('501', 'PT BANK DIGITAL BCA', 'www.bcadigital.co.id'),
('503', 'PT BANK NATIONALNOBU Tbk', 'www.nobubank.com'),
('506', 'PT BANK MEGA SYARIAH', 'www.megasyariah.co.id'),
('513', 'PT BANK INA PERDANA Tbk', 'www.bankina.co.id'),
('517', 'PT BANK PANIN DUBAI SYARIAH Tbk', 'www.paninbanksyariah.co.id'),
('520', 'PT PRIMA MASTER BANK', 'www.primamasterbank.co.id'),
('521', 'PT BANK KB BUKOPIN SYARIAH ****)', 'wwww.syariahbukopin.co.id'),
('523', 'PT BANK SAHABAT SAMPOERNA', 'www.banksampoerna.com'),
('526', 'PT BANK OKE INDONESIA Tbk', 'www.okbank.co.id'),
('531', 'PT BANK AMAR INDONESIA', 'www.anglomasbank.co.id'),
('535', 'PT BANK SEABANK INDONESIA', 'www.bankkesejahteraan.co.id'),
('536', 'PT BANK BCA SYARIAH', 'www.bcasyariah.co.id'),
('542', 'PT BANK JAGO TBK', 'www.jago.com'),
('547', 'PT BANK BTPN SYARIAH Tbk', 'www.btpnsyariah.com'),
('548', 'PT BANK MULTIARTA SENTOSA Tbk', 'www.bankmas.co.id'),
('553', 'PT BANK MAYORA', 'www.bankmayora.com'),
('555', 'PT BANK INDEX SELINDO', 'www.bankindex.co.id'),
('562', 'PT BANK FAMA INTERNASIONAL', 'www.bankfama.co.id'),
('564', 'PT BANK MANDIRI TASPEN', 'www.bankmantap.co.id'),
('566', 'PT BANK VICTORIA INTERNATIONAL Tbk', 'www.victoriabank.co.id'),
('567', 'PT ALLO BANK INDONESIA ***)', 'www.bankbhi.co.id'),
('945', 'PT BANK IBK INDONESIA Tbk', 'www.bankagris.co.id'),
('947', 'PT BANK ALADIN SYARIAH Tbk **)', 'www.maybanksyariah.co.id'),
('949', 'PT BANK CTBC INDONESIA', 'www.chinatrust.co.id'),
('950', 'PT BANK COMMONWEALTH', 'www.commbank.co.id');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kegstat`
--

CREATE TABLE `tbl_kegstat` (
  `kd_kegstat` varchar(5) NOT NULL,
  `jenis_survei` varchar(100) DEFAULT NULL,
  `jenis_kegstat` varchar(100) DEFAULT NULL,
  `nama` text NOT NULL,
  `rangewaktu` text DEFAULT NULL,
  `max_volume` int(11) DEFAULT NULL,
  `satuan` varchar(10) DEFAULT NULL,
  `harga` double DEFAULT NULL,
  `beban` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_kegstat`
--

INSERT INTO `tbl_kegstat` (`kd_kegstat`, `jenis_survei`, `jenis_kegstat`, `nama`, `rangewaktu`, `max_volume`, `satuan`, `harga`, `beban`) VALUES
('KS001', 'Survei', 'Pencacahan', 'Dokumen BL (SBH)', '1-28 Februari 2022', 440, 'DOK', 72000, '2903.BMA.009.052.A.521213'),
('KS002', 'Survei', 'Pemeriksaan', 'Dokumen BL (SBH)', '1-31 Januari 2022', 440, 'DOK', 28000, '2903.BMA.009.052.A.521213'),
('KS003', 'Survei', 'Pengolahan', 'Dokumen BL (SBH)', '1-7 Februari 2022', 1000, 'DOK', 22000, '2903.BMA.009.053.A.521213'),
('KS004', 'Survei', 'Pencacahan', 'Dokumen Harian (SBH)', '1-31 Maret 2022', 1000, 'DOK', 74000, '2903.BMA.009.052.A.521213'),
('KS005', 'Survei', 'Pemeriksaan', 'dokumen HR ke LK SBH', '', 1000, '', 0, '2903.BMA.009.052.A.521213'),
('KS006', 'Survei', 'Pemeriksaan', 'Dokumen LK (SBH)', '1-31 Maret 2022', 1000, 'DOK', 4000, '2903.BMA.009.052.A.521213'),
('KS007', 'Survei', 'Pengolahan', 'Dokumen LK (SBH)', '1-30 April 2022', 1000, 'DOK', 13500, '2903.BMA.009.053.A.521213'),
('KS008', 'Survei', 'Pencacahan', 'Dokumen S (SBH)', '1-31 Maret 2022', 1000, 'DOK', 74000, '2903.BMA.009.052.A.521213'),
('KS009', 'Survei', 'Pemeriksaan', 'Dokumen S (SBH)', '1-31 Maret 2022', 1000, 'DOK', 28000, '2903.BMA.009.052.A.521213'),
('KS010', 'Survei', 'Pengolahan', 'Dokumen S (SBH)', '1-30 April 2022', 1000, 'DOK', 22000, '2903.BMA.009.053.A.521213'),
('KS011', 'Survei', 'Pencacahan', 'E-Commerce Survey', '', 1000, 'DOK', 70000, ''),
('KS012', 'Survei', 'Pencacahan', 'Harga Tahun Dasar 60 Kota IHK Baru (SBH)', '', 1000, 'DOK', 74000, '2903.BMA.009.052.A.521213'),
('KS013', 'Survei', 'Pengolahan', 'Harga Tahun Dasar 60 Kota IHK Baru (SBH)', '', 1000, 'DOK', 22000, '2903.BMA.009.052.A.521213'),
('KS014', 'Survei', 'Pencacahan', 'HP HPBG HPG HPJ Integrasi HD1 dan HPG', '1-31 Januari 2022', 1000, 'DOK', 55000, '2903.BMA.009.052.A.521213'),
('KS015', 'Survei', 'Pencacahan', 'Indeks Kemahalan Konstruksi (IKK)', '', 1000, '', 0, '2903.BMA.009.052.A.521213'),
('KS016', 'Survei', 'Pencacahan', 'In-Depth Study Sisnerling', '', 1000, '', 0, '2898.BMA.007.052.A.521213'),
('KS017', 'Survei', 'Pencacahan', 'Lapangan (Kerangka Sampel Area) KSA Padi', '', 1000, 'SEGMEN', 126000, '2909.BMA.005.052.A.521213'),
('KS018', 'Survei', 'Pencacahan', 'Lapangan KSA Jagung', '', 1000, 'SEGMEN', 64000, ''),
('KS019', 'Survei', 'Pencacahan', 'Listing Blok Sensus Survei Komoditi Strategis', '', 1000, 'BS', 197000, '2910.BMA.008.052.A.521213'),
('KS020', 'Survei', 'Pencacahan', 'Listing Blok Sensus VIMK Triwulanan 2022', '', 1000, 'DOK', 197000, '2904.BMA.006.052.A.521213'),
('KS021', 'Survei', 'Pemeriksaan', 'Listing Blok Sensus VIMK Triwulanan 2022', '', 1000, 'BS', 54000, '2904.BMA.006.052.A.521213'),
('KS022', 'Survei', 'Pengolahan', 'Listing Blok Sensus VIMK Triwulanan 2022', '', 1000, 'DOK', 29000, '2904.BMA.006.053.A.521213'),
('KS023', 'Survei', 'Pengolahan', 'Listing Sakernas Agustus 2022', '1-31 Agustus 2022', 1000, '', 0, '2905.BMA.004.053.A.521213'),
('KS024', 'Survei', 'Pengolahan', 'Listing Sakernas Februari 2022', '', 1000, 'DOK', 29000, '2905.BMA.004.053.A.521213'),
('KS025', 'Survei', 'Pencacahan', 'Listing Survei Perusahaan Restoran/Rumah Makan (V-REST) UMK', '', 1000, 'DOK', 110000, '2908.BMA.004.052.A.521213'),
('KS026', 'Survei', 'Pemeriksaan', 'Listing Survei Perusahaan Restoran/Rumah Makan (V-REST) UMK', '', 1000, 'DOK', 34000, '2908.BMA.004.052.A.521213'),
('KS027', 'Survei', 'Pengolahan', 'Listing Susenas Maret 2022', '', 1000, 'DOK', 29000, ''),
('KS028', 'Survei', 'Pengolahan', 'Listing Susenas September 2022', '', 1000, 'RUTA', 72000, '2907.BMA.008.052.A.521213'),
('KS029', 'Sensus', 'Pengolahan', 'Muatan Pemetaan ST 2023', '31 Januari - 4 Februari 2022', 1000, '', 0, '2905.BMA.004.053.A.521213'),
('KS030', 'Survei', 'Pencacahan', 'Passenger Exit Survey', '', 1000, '', 0, '2905.BMA.004.052.A.521213'),
('KS031', 'Sensus', 'Pencacahan', 'Pemetaan ST 2023', '1-30 Juni 2022', 1000, '', 0, '2910.QMA.006.702.A.521213'),
('KS032', 'Sensus', 'Pemeriksaan', 'Pemetaan ST 2023', '', 1000, '', 0, ''),
('KS033', 'Sensus', 'Pengolahan', 'Pemetaan ST 2023', '', 1000, 'Peta', 10000, ''),
('KS034', 'Sensus', 'Pencacahan', 'Pemutakhiran LFSP2020', '', 1000, '', 0, '2899.BMA.006.052.A.521213'),
('KS035', 'Sensus', 'Pemeriksaan', 'Pemutakhiran LFSP2020', '', 1000, 'RUTA', 139000, '2907.BMA.006.052.A.521213'),
('KS036', 'Sensus', 'Pengolahan', 'Pemutakhiran LFSP2020', '', 1000, 'DOK', 29000, ''),
('KS037', 'Survei', 'Pencacahan', 'Pendataan Konversi ke Pasar/KK (SBH)', '1-31 Maret 2022', 1000, '', 0, '2903.BMA.009.052.A.521213'),
('KS038', 'Survei', 'Pencacahan', 'Pendataan Potensi Desa', '', 1000, '', 0, ''),
('KS039', 'Survei', 'Pencacahan', 'Pengecekan lapangan direktori di Kab/Kota Industri Besar Sedang Tahunan', '', 1000, '', 90000, '2904.BMA.006.052.A.521213'),
('KS040', 'Survei', 'Pencacahan', 'Pengumpulan Data Bill of Quantity (BOQ)', '', 1000, '', 0, '2903.BMA.009.052.A.521213'),
('KS041', 'Survei', 'Pencacahan', 'Pengumpulan Data KPPT', '', 1000, 'DOK', 100000, '2904.BMA.006.052.A.521213'),
('KS042', 'Survei', 'Pencacahan', 'Pengumpulan data luas panen setahun/SP Padi Palawija', '', 1000, '', 0, '2910.BMA.008.052.A.521213'),
('KS043', 'Survei', 'Pencacahan', 'Pengumpulan data rata-rata produksi tanaman pangan', '', 1000, 'DOK', 93000, '2910.QMA.007.052.A.521213'),
('KS044', 'Survei', 'Pencacahan', 'Pengumpulan Data Survei APBD dan Realisasi Kabupaten/Kota (APBD-2/K-2)', '', 1000, '', 0, '2908.BMA.004.052.A.521213'),
('KS045', 'Survei', 'Pencacahan', 'Pengumpulan data Survei Karakteristik Usaha (SKU)', '', 1000, 'DOK', 48000, '2905.BMA.004.052.A.521213'),
('KS046', 'Survei', 'Pencacahan', 'Pengumpulan data Survei Perusahaan Hortikultura', '', 1000, '', 0, '2909.BMA.005.052.A.521213'),
('KS047', 'Survei', 'Pencacahan', 'Pengumpulan Data Survei Perusahaan Perikanan TPI/PPI/PP', '', 1000, '', 0, '2904.BMA.006.052.A.521213'),
('KS048', 'Survei', 'Pencacahan', 'Pengumpulan Data Survei Perusahaan Peternakan Dan RPH', '', 1000, '', 0, '2910.QMA.010.052.A.521213'),
('KS049', 'Survei', 'Pencacahan', 'Pengumpulan Data Survei Statistik Keuangan Desa (K-3)', '', 1000, '', 0, ''),
('KS050', 'Survei', 'Pencacahan', 'Pengumpulan data Survei Statistik Lembaga Keuangan', '', 1000, 'DOK', 67000, '2908.QMA.007.052.A.521213'),
('KS051', 'Survei', 'Pencacahan', 'Pengumpulan Fenomena PDRB Triwulanan', '6-12 Maret 2022', 1000, '', 0, '2906.BMA.004.053.A.521213'),
('KS052', 'Survei', 'Pencacahan', 'Pengumpulan Statistik Badan Usaha Milik Negara (BUMD)', '', 1000, '', 0, '2908.BMA.004.052.A.521213'),
('KS053', 'Survei', 'Pencacahan', 'Pengutipan Konstruksi', '', 1000, '', 0, '2909.BMA.005.052.A.521213'),
('KS054', 'Survei', 'Pencacahan', 'Penyusunan PDRB Komponen Pengeluaran Tahunan', '', 1000, '', 0, ''),
('KS055', 'Survei', 'Pencacahan', 'Penyusunan PDRB Lapangan Usaha Tahunan', '', 1000, '', 0, ''),
('KS056', 'Survei', 'Pencacahan', 'Penyusunan Statistik Daerah', '1-28 Februari 2022', 1000, '', 0, '2905.BMA.004.053.A.521213'),
('KS057', 'Survei', 'Pencacahan', 'Penyusunan Statistik Politik Dan Keamanan', '', 1000, '', 0, '2906.BMA.004.052.A.521213'),
('KS058', 'Survei', 'Pencacahan', 'Ruta Survei Komoditi Stategis', '', 1000, 'DOK', 70000, '2910.BMA.008.052.A.521213'),
('KS059', 'Survei', 'Pencacahan', 'Sakernas Agustus', '', 1000, 'DOK', 76000, ''),
('KS060', 'Survei', 'Pemeriksaan', 'Sakernas Agustus', '', 1000, 'DOK', 26000, ''),
('KS061', 'Survei', 'Pengolahan', 'Sakernas Agustus', '1-30 September 2022', 1000, '', 0, '2906.BMA.004.053.A.521213'),
('KS062', 'Survei', 'Pencacahan', 'Sakernas Februari', '', 1000, 'DOK', 76000, '2906.BMA.004.052.A.521213'),
('KS063', 'Survei', 'Pemeriksaan', 'Sakernas Februari', '', 1000, 'DOK', 26000, '2906.BMA.004.052.A.521213'),
('KS064', 'Survei', 'Pengolahan', 'Sakernas Februari', '6 Maret - 5 April 2022', 1000, 'DOK', 15000, '2906.BMA.004.053.A.521213'),
('KS065', 'Survei', 'Pencacahan', 'Statistik Ekonomi Bidang Produksi', '25-31 Januari 2022', 1000, '', 0, '2910.QMA.010.052.A.521213'),
('KS066', 'Survei', 'Pencacahan', 'Statistik Neraca Pengeluaran', '', 1000, '', 0, '2898.BMA.007.052.A.521213'),
('KS067', 'Survei', 'Pencacahan', 'Survei Angkatan Kerja Nasional (Sakernas) Tahunan', '1-31 Januari 2022', 1000, '', 0, '2910.QMA.007.052.A.521213'),
('KS068', 'Survei', 'Pencacahan', 'Survei Angkutan jalan raya/ AJR', '', 1000, '', 0, ''),
('KS069', 'Survei', 'Pencacahan', 'Survei Angkutan Penumpang dan Barang di Terminal dan Jembatan Timbang', '', 1000, 'DOK', 33000, '2902.BMA.004.052.A.521213'),
('KS070', 'Survei', 'Pencacahan', 'Survei Biaya Hidup (SBH)', '', 1000, '', 0, '2903.BMA.009.052.A.521213'),
('KS071', 'Survei', 'Pencacahan', 'Survei Captive Power', '', 1000, '', 0, '2904.BMA.006.052.A.521213'),
('KS072', 'Survei', 'Pencacahan', 'Survei Daya Tarik Wisata (V-DTW)', '', 1000, '', 0, '2905.BMA.004.052.A.521213'),
('KS073', 'Survei', 'Pencacahan', 'Survei Harga Konsumen Perdesaan (HKD)', '', 1000, 'DOK', 70000, '2903.BMA.009.052.A.521213'),
('KS074', 'Survei', 'Pencacahan', 'Survei Harga Perdagangan Besar', '1-31 Januari 2022', 1000, 'DOK', 55000, '2903.BMA.009.052.A.521213'),
('KS075', 'Survei', 'Pencacahan', 'Survei Harga Perdagangan Internasional (SHPI)', '', 1000, '', 0, '2903.BMA.009.052.A.521213'),
('KS076', 'Survei', 'Pencacahan', 'Survei Harga Produsen (HP)', '', 1000, 'DOK', 55000, '2903.BMA.009.052.A.521213'),
('KS077', 'Survei', 'Pencacahan', 'Survei Harga Produsen Perdesaan (HPD) Di Tingkat Kab/Kota', '', 1000, '', 0, '2903.BMA.009.052.A.521213'),
('KS078', 'Survei', 'Pencacahan', 'Survei Harga Produsen Sektor Jasa Air Bersih (HPJ-A)', '', 1000, '', 0, '2903.BMA.009.052.A.521213'),
('KS079', 'Survei', 'Pencacahan', 'Survei Harga Produsen Sektor Jasa Pelayanan Makanan/Minuman (HPJ-R)', '', 1000, '', 0, '2903.BMA.009.052.A.521213'),
('KS080', 'Survei', 'Pencacahan', 'Survei Harga Produsen Sektor Jasa Pendidikan (HPJ-P)', '', 1000, '', 0, '2903.BMA.009.052.A.521213'),
('KS081', 'Survei', 'Pencacahan', 'Survei Harga Produsen Sektor JasaTransportasi Barang (HPJ-TB)', '', 1000, '', 0, '2903.BMA.009.052.A.521213'),
('KS082', 'Survei', 'Pencacahan', 'Survei Hotel Tahunan (VHT-L)', '', 1000, '', 0, '2908.BMA.004.052.A.521213'),
('KS083', 'Survei', 'Pencacahan', 'Survei Industri Besar/Sedang Bulanan', '3-14 Januari 2022', 1000, 'DOK', 75000, '2904.BMA.006.052.A.521213'),
('KS084', 'Survei', 'Pencacahan', 'Survei Industri Besar/Sedang Tahunan', '3-10 Januari 2022', 1000, '', 0, '2904.BMA.006.052.A.521213'),
('KS085', 'Survei', 'Pencacahan', 'Survei Industri Mikro Dan Kecil (VIMK) Tahunan', '', 1000, '', 0, '2898.BMA.007.052.A.521213'),
('KS086', 'Survei', 'Pemeriksaan', 'Survei Industri Mikro dan Kecil (VIMK) Tahunan', '', 1000, '', 0, '2898.BMA.007.052.A.521213'),
('KS087', 'Survei', 'Pencacahan', 'Survei Industri Mikro Dan Kecil (VIMK) Triwulanan', '', 1000, 'DOK', 60000, ''),
('KS088', 'Survei', 'Pemeriksaan', 'Survei Industri Mikro dan Kecil (VIMK) Triwulanan', '', 1000, 'DOK', 18000, ''),
('KS089', 'Survei', 'Pencacahan', 'Survei Khusus Konsumsi Rumah Tangga Triwulanan (SKKRT)', '1-10 Januari 2022', 1000, '', 70000, '2899.BMA.006.052.A.521213'),
('KS090', 'Survei', 'Pencacahan', 'Survei Khusus Lembaga Non Profit Tahuhan (SKLNP)', '', 1000, '', 0, '2899.BMA.006.052.A.521213'),
('KS091', 'Survei', 'Pencacahan', 'Survei Khusus Lembaga Non Profit Triwulanan (SKLNPRT)', '', 1000, '', 70000, '2899.BMA.006.052.A.521213'),
('KS092', 'Survei', 'Pencacahan', 'Survei Khusus Neraca Produksi (SKNP)', '', 1000, '', 0, '2898.BMA.007.052.A.521213'),
('KS093', 'Survei', 'Pencacahan', 'Survei Khusus Perubahan Pembentukan Inventori (SKPPI)', '', 1000, '', 0, '2898.BMA.007.052.A.521213'),
('KS094', 'Survei', 'Pencacahan', 'Survei Khusus Perusahaan Swasta Non Finansial (SKPS)', '', 1000, '', 0, '2898.BMA.007.052.A.521213'),
('KS095', 'Survei', 'Pencacahan', 'Survei Khusus Tabungan Investasi Rumah Tangga (SKTIR)', '', 1000, '', 0, '2898.BMA.007.052.A.521213'),
('KS096', 'Survei', 'Pencacahan', 'Survei Khusus Triwulanan Indikator Produksi (SKTIP)', '', 1000, '', 0, '2898.BMA.007.052.A.521213'),
('KS097', 'Survei', 'Pencacahan', 'Survei Khusus Triwulanan Neraca Produksi (SKTNP) Barang', '', 1000, 'RESP', 60000, '2899.BMA.006.052.A.521213'),
('KS098', 'Survei', 'Pencacahan', 'Survei Khusus Triwulanan Neraca Produksi (SKTNP) Jasa', '', 1000, 'RESP', 60000, '2899.BMA.006.052.A.521213'),
('KS099', 'Survei', 'Pencacahan', 'Survei Konstruksi Tahunan (SKTH)', '22-28 Februari 2022', 1000, '', 0, '2904.BMA.006.052.A.521213'),
('KS100', 'Survei', 'Pencacahan', 'Survei Konstruksi Triwulanan (SKTR)', '1-20 Januari 2022', 1000, 'DOK', 65000, '2904.BMA.006.052.A.521213'),
('KS101', 'Survei', 'Pencacahan', 'Survei Matriks Arus Komoditas (SMAK)', '', 1000, '', 0, '2898.BMA.007.052.A.521213'),
('KS102', 'Survei', 'Pencacahan', 'Survei Monitoring Harga Gabah di Penggilingan (HPBG)', '', 1000, '', 0, '2903.BMA.009.052.A.521213'),
('KS103', 'Survei', 'Pencacahan', 'Survei Monitoring Harga Gabah di Petani (HPG)', '', 1000, '', 0, '2903.BMA.009.052.A.521213'),
('KS104', 'Survei', 'Pencacahan', 'Survei Neraca Terintergrasi', '', 1000, 'DOK', 65000, ''),
('KS105', 'Survei', 'Pencacahan', 'Survei Panjang Jalan /PJ', '', 1000, '', 0, ''),
('KS106', 'Survei', 'Pencacahan', 'Survei Penyusunan Matrik PMTB (Perusahaan)', '', 1000, '', 0, '2898.BMA.007.052.A.521213'),
('KS107', 'Survei', 'Pencacahan', 'Survei Perdagangan Antar Wilayah', '', 1000, 'DOK', 65000, '2902.BMA.004.052.A.521213'),
('KS108', 'Survei', 'Pencacahan', 'Survei Perilaku Anti Korupsi', '', 1000, 'DOK', 60000, '2905.BMA.004.052.A.521213'),
('KS109', 'Survei', 'Pencacahan', 'Survei Pertanian Hortikultura bulanan triwulanan tahunan Survei Hortikultura', '', 1000, '', 0, '2910.BMA.008.052.A.521213'),
('KS110', 'Survei', 'Pencacahan', 'Survei Pertanian Tanaman Pangan Dan Ubinan', '25-31 Januari 2022', 1000, 'DOK', 93000, '2910.QMA.010.052.A.521213'),
('KS111', 'Survei', 'Pencacahan', 'Survei Pertanian Terintegrasi', '3-31 Januari 2022', 1000, '', 0, '2904.BMA.006.052.A.521213'),
('KS112', 'Survei', 'Pencacahan', 'Survei Perusahaan Kehutanan', '', 1000, '', 0, '2909.BMA.005.052.A.521213'),
('KS113', 'Survei', 'Pencacahan', 'Survei Perusahaan Restoran/Rumah Makan (V-REST) UMK', '', 1000, 'DOK', 55000, ''),
('KS114', 'Survei', 'Pemeriksaan', 'Survei Perusahaan Restoran/Rumah Makan (V-REST) UMK', '', 1000, 'DOK', 10000, ''),
('KS115', 'Survei', 'Pencacahan', 'Survei Pola Distribusi Perdagangan Beberapa Komoditi', '', 1000, 'DOK', 65000, '2902.BMA.004.052.A.521213'),
('KS116', 'Survei', 'Pencacahan', 'Survei Profil Pasar Pusat Perdagangan dan Toko Modern', '', 1000, '', 0, ''),
('KS117', 'Survei', 'Pencacahan', 'Survei Triwulanan Kegiatan Usaha Terintegrasi', '1-31 Januari 2022', 1000, 'DOK', 70000, '2902.BMA.004.052.A.521213'),
('KS118', 'Survei', 'Pencacahan', 'Susenas Maret', '', 1000, '', 0, ''),
('KS119', 'Survei', 'Pemeriksaan', 'Susenas Maret', '', 1000, '', 0, ''),
('KS120', 'Survei', 'Pengolahan', 'Susenas Maret', '1-31 Agustus 2022', 1000, 'DOK', 27500, '2905.BMA.004.053.A.521213'),
('KS121', 'Survei', 'Pencacahan', 'Susenas September', '', 1000, '', 0, ''),
('KS122', 'Survei', 'Pemeriksaan', 'Susenas September', '', 1000, '', 0, ''),
('KS123', 'Survei', 'Pengolahan', 'Susenas September', '1-30 April 2022', 1000, '', 0, '2910.QMA.006.702.A.521213'),
('KS124', 'Survei', 'Pemeriksaan', 'Updating BS (SBH)', '16-20 Februari 2022', 1000, 'DOK', 34000, '2903.BMA.009.052.A.521213'),
('KS125', 'Survei', 'Pencacahan', 'Updating BS Sakernas Semesteran', '', 1000, 'DOK', 110000, '2905.BMA.004.052.A.521213'),
('KS126', 'Survei', 'Pengolahan', 'Updating BS SBH', '20-28 Februari 2022', 1000, 'DOK', 29000, '2903.BMA.009.052.A.521213'),
('KS127', 'Survei', 'Pencacahan', 'Updating BS SBH2022', '16-20 Februari 2022', 1000, 'DOK', 105000, '2903.BMA.009.052.A.521213'),
('KS128', 'Survei', 'Pencacahan', 'Updating BS Susenas', '', 1000, 'BS', 11000, '2906.BMA.004.052.A.521213'),
('KS129', 'Survei', 'Pemeriksaan', 'Updating BS Susenas', '', 1000, 'BS', 34000, '2907.BMA.006.052.A.521213'),
('KS130', 'Survei', 'Pencacahan', 'Updating Desa Penggalian', '1-10 Januari 2022', 1000, '', 0, '2899.BMA.006.052.A.521213'),
('KS131', 'Survei', 'Pencacahan', 'Updating Direktori LNPRT', '', 1000, '', 0, '2899.BMA.006.052.A.521213'),
('KS132', 'Survei', 'Pencacahan', 'Updating Direktori Perusahaan', '', 1000, 'RESP', 55000, '2904.BMA.006.052.A.521213'),
('KS133', 'Survei', 'Pengolahan', 'Updating Direktori Perusahaan Konstruksi 2022', '', 1000, 'DOK', 11000, ''),
('KS134', 'Survei', 'Pencacahan', 'Updating Pariwisata', '1-31 Januari 2022', 1000, 'DOK', 35000, '2908.BMA.004.052.A.521213'),
('KS135', 'Survei', 'Pencacahan', 'Updating Perusahaan Pertanian dan Usaha Tani Lainnya', '', 1000, 'DOK', 67000, ''),
('KS136', 'Survei', 'Pencacahan', 'Updating Sakernas Semesteran', '', 1000, 'BS', 0, ''),
('KS137', 'Survei', 'Pemeriksaan', 'Updating Sakernas Semesteran', '', 1000, 'DOK', 34000, '2906.BMA.004.052.A.521213'),
('KS138', 'Survei', 'Pengolahan', 'Updating Sakernas Semesteran', '', 1000, 'DOK', 0, ''),
('KS139', 'Survei', 'Pencacahan', 'VHTS SBJ Pariwisata', '1-31 Januari 2022', 1000, 'DOK', 40000, '2908.BMA.004.052.A.521213'),
('KS140', 'Survei', 'Pemeriksaan', 'VHTS SBJ Pariwisata', '1-31 Januari 2022', 1000, 'DOK', 12000, '2908.BMA.004.052.A.521213'),
('KS141', 'Survei', 'Pengolahan', 'VHTS SBJ Pariwisata', '1-31 Januari 2022', 1000, 'DOK', 8000, '2908.BMA.004.052.A.521213'),
('KS142', 'Survei', 'Pengolahan', 'VIMK Triwulanan 2022', '', 1000, 'DOK', 12000, '2904.BMA.006.053.A.521213');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kkhonor`
--

CREATE TABLE `tbl_kkhonor` (
  `id_kkhonor` int(11) NOT NULL,
  `kd_kegstat` varchar(5) NOT NULL,
  `kd_mitra` varchar(10) NOT NULL,
  `bulan` varchar(10) NOT NULL,
  `volume` int(11) NOT NULL,
  `jumlah` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_kkhonor`
--

INSERT INTO `tbl_kkhonor` (`id_kkhonor`, `kd_kegstat`, `kd_mitra`, `bulan`, `volume`, `jumlah`) VALUES
(1, 'KS126', 'MS001', 'II', 5, 145000),
(2, 'KS126', 'MS001', 'II', 7, 203000),
(3, 'KS028', 'MS001', 'II', 40, 540000),
(5, 'KS017', 'MS100', 'III', 20, 1440000),
(7, 'KS027', 'MS001', 'III', 40, 880000),
(8, 'KS001', 'MS001', 'III', 12, 864000),
(9, 'KS001', 'MS001', 'II', 10, 720000),
(11, 'KS010', 'MS063', 'II', 34, 748000);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kontrak`
--

CREATE TABLE `tbl_kontrak` (
  `id` int(11) NOT NULL,
  `no_kontrak` varchar(100) DEFAULT NULL,
  `kd_mitra` varchar(10) DEFAULT NULL,
  `bulan` varchar(10) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `terbilang` text DEFAULT NULL,
  `hari` text NOT NULL,
  `tanggal` text NOT NULL,
  `range_kontrak` text NOT NULL,
  `tahun` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_kontrak`
--

INSERT INTO `tbl_kontrak` (`id`, `no_kontrak`, `kd_mitra`, `bulan`, `jumlah`, `terbilang`, `hari`, `tanggal`, `range_kontrak`, `tahun`) VALUES
(466, '1/SPK/III/2022', 'MS063', 'III', 770000, 'Tujuh Ratus Tujuh Puluh  Ribu', 'Selasa', 'Satu', '', 'Dua Ribu Dua Puluh Dua'),
(468, '2/SPK/III/2022', 'MS100', 'III', 1440000, 'Satu Juta Empat Ratus Empat Puluh  Ribu', 'Senin', 'Delapan', '03 Agustus 2022 sampai dengan tanggal 03 Agustus 2022', 'Dua Ribu Dua Puluh Dua'),
(469, '1/SPK/V/2022', 'MS044', 'V', 4000000, 'Empat Juta', 'Senin', '0', '', 'Dua Ribu Dua Puluh Dua'),
(471, '1/SPK/III/2022', 'MS001', 'III', 1744000, 'Satu Juta Tujuh Ratus Empat Puluh Empat Ribu', 'Senin', 'Delapan', '03 Agustus 2022 sampai dengan tanggal 03 Agustus 2022', 'Dua Ribu Dua Puluh Dua'),
(473, '1/SPK/II/2022', 'MS001', 'II', 1608000, 'Satu Juta Enam Ratus Delapan Ribu', 'Selasa', 'Delapan', '02 Agustus 2022 sampai dengan tanggal 31 Agustus 2022', 'Dua Ribu Dua Puluh Dua'),
(474, '2/SPK/II/2022', 'MS063', 'II', 748000, 'Tujuh Ratus Empat Puluh Delapan Ribu', 'Selasa', 'Delapan', '02 Agustus 2022 sampai dengan tanggal 31 Agustus 2022', 'Dua Ribu Dua Puluh Dua');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_mitra`
--

CREATE TABLE `tbl_mitra` (
  `kd_mitra` varchar(10) NOT NULL,
  `nama` text NOT NULL,
  `alamat` text NOT NULL,
  `pendidikan` varchar(8) DEFAULT NULL,
  `no_telp` text DEFAULT NULL,
  `pekerjaan` text DEFAULT NULL,
  `smartphone` text DEFAULT NULL,
  `no_rekening` text DEFAULT NULL,
  `bank` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_mitra`
--

INSERT INTO `tbl_mitra` (`kd_mitra`, `nama`, `alamat`, `pendidikan`, `no_telp`, `pekerjaan`, `smartphone`, `no_rekening`, `bank`) VALUES
('MS001', 'A A Ngr Gde Surya Prawira', 'Mangupura', 'D4/S1', '0', '0', '0', '0', '0'),
('MS002', 'Ayu Setyowati', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS003', 'Umi Halimatus Sakdiyah', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS004', 'Vebrianti Merta Utami', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS005', 'Yuniatiningsih', 'Dalung Pemai Blok Q No.102', 'NULL', '0', '0', '0', '0', '0'),
('MS006', 'Muhammad Raul Hafizd Asshiddiq', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS007', 'I Ketut Adi Purnama', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS008', 'Ida Ayu Putu Laksmiyanti', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS009', 'Ida Kade Wirata', 'Jln. Sultan Agung Amlapura', 'NULL', '0', '0', '0', '0', '0'),
('MS010', 'Kadek Gita Dwi Utami', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS011', 'Ni Wayan Rumini', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS012', 'Desak Putu Widiasih', 'Jl. Gelogor Carik 124 DPS', 'NULL', '0', '0', '0', '0', '0'),
('MS013', 'Putu Wina Pradnyaningrum', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS014', 'I Made Aryanda Kharmasana', 'Jl. Letda Made Putra GG.III No.7', 'NULL', '0', '0', '0', '0', '0'),
('MS015', 'Ni Putu Juniyasariyati', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS016', 'A A Putra Adnyana', 'Dalung Permai Blok LL/04 Br. Bhineka Nusa Kangin', 'NULL', '0', '0', '0', '0', '0'),
('MS017', 'Putu Ginanti Sonia', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS018', 'A A Ngr Bagus Wira Ari Prabawa', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS019', 'A. A. Ayu Paramithadewi', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS020', 'Ni Putu Figlia Ayu Salsa Dimita', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS021', 'Ni Luh Ayu Shintia Dewi', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS022', 'I Nyoman Arie Indrawan', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS023', 'Devi Gita Ananda', 'Perum Dalung Permai Blok DD/10', 'NULL', '0', '0', '0', '0', '0'),
('MS024', 'I Gusti Made Ari Putra Sahadewa', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS025', 'Ni Kadek Apong Yesica Julia', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS026', 'A.A.Istri Darani Dewi', 'Jl. Gn. Muliawan XII No 9 DPS', 'NULL', '0', '0', '0', '0', '0'),
('MS027', 'Jordian Syach Alfadilla Medelu', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS028', 'Ni Komang Triandewi', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS029', 'I Made Bendesa Wirakusuma', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS030', 'I Wayan Ari Saputra', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS031', 'Noval Wahyu Adi', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS032', 'Muhammad Al Khuwaristmi', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS033', 'Gede Juliana', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS034', 'Dewa Ayu Indah Lestari', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS035', 'Ni Made Trisnayanti', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS036', 'Ni Made Nova Karismayanti', 'Br. Pengembungan Ds. Tegaljadi Kec. Marga Kab. Tabanan', 'NULL', '0', '0', '0', '0', '0'),
('MS037', 'I Made Adi Artawan', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS038', 'Komang Putri Rahayu Mawardhani', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS039', 'I Putu Eka Suardana Yasa', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS040', 'I Putu Ari Wisnaya', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS041', 'I Made Suarjana Dwi Saputra', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS042', 'I Made Sudiana', 'Br. Baler Pasar Desa Darmasaba', 'NULL', '0', '0', '0', '0', '0'),
('MS043', 'Edyama Vasabri Genta Maulana', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS044', 'Fauzi Kurniawan', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS045', 'Gede Windu Swastika', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS046', 'Gunawan Tanjaya', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS047', 'I Gede Angga Pratama Putra', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS048', 'I Gede Komang Bayu Pratama', 'Jl. Raya Kuta No. 110 Link. Pemamoran Kuta', 'NULL', '0', '0', '0', '0', '0'),
('MS049', 'A A Sagung Setiawati', 'Dalung Permai Blok LL/04 Br. Bhineka Nusa Kangin', 'NULL', '0', '0', '0', '0', '0'),
('MS050', 'I Gede Ruparna', 'Br. Munggu Mengwi', 'NULL', '0', '0', '0', '0', '0'),
('MS051', 'I Gst Ag Ngr Bayu Iswara', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS052', 'I Gst Bagus Upa Dwi Yuliana', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS053', 'AA Sagung Citra PP', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS054', 'I Gusti Ayu Novi Agustini', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS055', 'I Gusti Ayu Sri Wiadnyani', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS056', 'I Gusti Ayu Sukerti', 'Jl. Imam Bonjol/Air Mancur II No.2', 'NULL', '0', '0', '0', '0', '0'),
('MS057', 'I Gusti Ngurah Agung Widiantara', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS058', 'I Gusti Putu Sadi', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS059', 'I Kadek Rai Hendrayana', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS060', 'I Ketut Gede Wiryasa', 'Br. Angkeb Canging Gulingan', 'NULL', '0', '0', '0', '0', '0'),
('MS061', 'A.A.Putra Adnyana', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS062', 'I Ketut Jon Ang P.M', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS063', 'I Made Ari Priantara', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS064', 'I Made Artana', 'Br piakan desa sibangkaja', 'NULL', '0', '0', '0', '0', '0'),
('MS065', 'I Made Karsana', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS066', 'I Made Perno', 'Lingkungan Pande Benoa', 'NULL', '0', '0', '0', '0', '0'),
('MS067', 'I Made Suada', 'Br. Tengah Kelod Gulingan', 'NULL', '0', '0', '0', '0', '0'),
('MS068', 'I Made Sugiana', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS069', 'I Nyoman Sudana', 'Br. Banjaran Abiansemal Dauh Yeh Cani', 'NULL', '0', '0', '0', '0', '0'),
('MS070', 'I Nyoman Sudita', 'Link Puseh Pengalasan Jl. Raya Sading No 147', 'NULL', '0', '0', '0', '0', '0'),
('MS071', 'I Putu Suarja', 'Br Semanik Pelaga', 'NULL', '0', '0', '0', '0', '0'),
('MS072', 'A.A.Sagung Darani Dewi', 'Jl. Gn. Muliawan XII No 9 DPS', 'NULL', '0', '0', '0', '0', '0'),
('MS073', 'I Wayan Agus Astawa', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS074', 'I Wayan Agus Wirawan', 'Jl. By Pass Ngr Rai No. 20 Lingk. Kelan Desa', 'NULL', '0', '0', '0', '0', '0'),
('MS075', 'I Wayan Arka Winaya', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS076', 'I Wayan Arnawan', 'Br Nungnung Pelaga', 'NULL', '0', '0', '0', '0', '0'),
('MS077', 'I Wayan Panggil', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS078', 'I Wayan Sudiarjana', 'Br Dalem Angantaka abiansemal', 'NULL', '0', '0', '0', '0', '0'),
('MS079', 'I Wayan Sumadi', 'Br. Kuwum Kuwum Mengwi', 'NULL', '0', '0', '0', '0', '0'),
('MS080', 'I Wayan Widyantara', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS081', 'Ida Ayu Lilawati', 'Jl. Gn. GUntur GG XI Blok A', 'NULL', '0', '0', '0', '0', '0'),
('MS082', 'Ida Bagus Made Puniayasa', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS083', 'Achmad Sukrih Hatib', 'Asrama Praja Raksaka Blok H-27', 'NULL', '0', '0', '0', '0', '0'),
('MS084', 'Ida Bagus Made Widyamukti', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS085', 'Imam Faqih Bhagaskara', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS086', 'Kadek Rika Aripawan', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS087', 'Kadek Robert Raditya', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS088', 'Kadek Wendi Perdana', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS089', 'Katna Wulandari', 'Jl. Plawa No. 92 A DPS', 'NULL', '0', '0', '0', '0', '0'),
('MS090', 'Ketut Sri Susilawati', 'Jl. Kori Agung C6 Lingkungan Kawang Suwung Sading', 'NULL', '0', '0', '0', '0', '0'),
('MS091', 'Kindu Selma Nabilla', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS092', 'Komang Ayu Dwarawathi', 'Lingk. Gegadon Kapal Mengwi', 'NULL', '0', '0', '0', '0', '0'),
('MS093', 'Komang Ayu Pradnya Lestari Sangging', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS094', 'Ahmad Fajarudin', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS095', 'Kurniawan', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS096', 'Made Amanda Haresvari', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS097', 'Made Andika Verdiana', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS098', 'Made Chandra Nirmala Buana', 'Jl. Anggrek No.5 Br. Sedang Kaja Desa Sedang', 'NULL', '0', '0', '0', '0', '0'),
('MS099', 'Marcelino Silva Da Costa', 'Jl. Plawa No. 92/A Pagan Klod', 'NULL', '0', '0', '0', '0', '0'),
('MS100', 'Mimpaniwati', 'Perum Dalung Permai Blok DD/10', 'NULL', '0', '0', '0', '0', '0'),
('MS101', 'Ni Kadek Supadmini', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS102', 'Ni Ketut Ayu Rustiani', 'Jl. Raya Kerobokan - Kuta Lingk. Tegeh', 'NULL', '0', '0', '0', '0', '0'),
('MS103', 'Ni Ketut Sukaseni', 'Jl. Gn Lebah 4 Gg. Majeggau 1 Sari Buana', 'NULL', '0', '0', '0', '0', '0'),
('MS104', 'Ni Komang Indrawati', 'Br. Pengadangan Mengwitani', 'NULL', '0', '0', '0', '0', '0'),
('MS105', 'Anak Agung Sagung Mas Rani', 'Jl. Tukad Irawadi No. 58', 'NULL', '0', '0', '0', '0', '0'),
('MS106', 'Ni Komang Tri Jali Fitri Pebriyanthi', 'Jl. Gn Lebah 4 GG. Majeggau 1 Sari Buana', 'NULL', '0', '0', '0', '0', '0'),
('MS107', 'I Gede Bayu Dana Putra', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS108', 'Ni Luh Mega Purnamasari', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS109', 'Ni Luh Nonik Suprayanti', 'Br. Sibang Desa Jagapati', 'NULL', '0', '0', '0', '0', '0'),
('MS110', 'Ni Luh Gede Padmawati', 'Jl. Buana Kubu GG Asam VI No. 15', 'NULL', '0', '0', '0', '0', '0'),
('MS111', 'Ni Luh Putu Linda Yuniari Astuti', 'Br. Pemaron Munggu', 'NULL', '0', '0', '0', '0', '0'),
('MS112', 'Ni Luh Wayan Isma Yanti', 'Br. Nyelati Kuwum Mengwi', 'NULL', '0', '0', '0', '0', '0'),
('MS113', 'Ni Made Manik Yuliastuti', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS114', 'Ni Made Mariani', 'Br. Lebah Sari Gulingan Mengwi Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS115', 'Ni Made Meri', 'Lingk. Tegeh Kerobokan', 'NULL', '0', '0', '0', '0', '0'),
('MS116', 'Anak Agung Sagung Yuliani', 'Jl. Gunung Guntur GG XI/A No.25 Taman Harum', 'NULL', '0', '0', '0', '0', '0'),
('MS117', 'Ni Made Rahma Setiahati', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS118', 'Ni Made Rupani', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS119', 'Ni Nengah Sariyati', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS120', 'Ni Putu Desy Dewanti', 'Br. Batu Lumbung Gulingan', 'NULL', '0', '0', '0', '0', '0'),
('MS121', 'Ni Putu Prawita Dewi', 'Br. Dalem Angantaka Abiansemal', 'NULL', '0', '0', '0', '0', '0'),
('MS122', 'Ni Putu Sisilia Dewi', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS123', 'Ni Wayan Dewi Lestari', 'Jl. Arca No. 11 Br Sedang Kelod', 'NULL', '0', '0', '0', '0', '0'),
('MS124', 'Ni Wayan Juniasih', 'Perum Taman Muding Mekar B/16 Ling. Kesambi', 'NULL', '0', '0', '0', '0', '0'),
('MS125', 'Ni Wayan Simiasih', 'Jl. Taman Sekar X No. 21 DPS', 'NULL', '0', '0', '0', '0', '0'),
('MS126', 'Apriyani Bilki Samosir', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS127', 'Nova Suliyanti Sianturi', 'Jalan Runding', 'NULL', '0', '0', '0', '0', '0'),
('MS128', 'Pt.Adhika Satria Utama W. A. A.', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS129', 'Putu Arya Krisna Wibawa', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS130', 'Putu Chadya Wahyu Pramasta', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS131', 'Putu Liana Dewi', 'Banjar Dinas Alas Harum', 'NULL', '0', '0', '0', '0', '0'),
('MS132', 'Putu Lusiana Sari', 'Br. Anyar Desa Sembung Mengwi', 'NULL', '0', '0', '0', '0', '0'),
('MS133', 'Putu Nandito Narayana', 'Perum Villa Ayung Blok G No 5 Br. Pane', 'NULL', '0', '0', '0', '0', '0'),
('MS134', 'Putu Novi Terima Rapayani', 'Jl. Kediri Wantilan 3 Rusun Lantai 4 No. 10 Lingk. Segara', 'NULL', '0', '0', '0', '0', '0'),
('MS135', 'Putu Zalsa Swandari Putri', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS136', 'Tita Lattifia', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS137', 'Ni Kadek Widi Parwati', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS138', 'Ni Luh Puspa Pradnyani', 'Jalan Beringin Ayu no.6 Kedonganan', 'NULL', '0', '0', '0', '0', '0'),
('MS139', 'Ririn Sunarwati', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS140', 'Birgitta Yenny Wahyu Pudyastari', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS141', 'Anak Agung Shinta Devi', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS142', 'Putu Ayu Septiana Putri', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS143', 'I Gede Made Okta Saputra', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS144', 'AA Ngurah Gede Ari Indrajaya', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS145', 'Ni Putu Ayu Shintia Arya Dewi', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS146', 'I Gusti Agung Ayu Widari', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS147', 'Ni Wayan Sukasih', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS148', 'Ni Putu Erika Dwiyani Agustya', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS149', 'I Nyoman Yudha Permana', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS150', 'Ade Andriani Septania', 'Dusun Tawang Sari', 'NULL', '0', '0', '0', '0', '0'),
('MS151', 'Putu Rama Erlangga', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS152', 'Made Sukma Arnesi', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS153', 'Made Ananda Pradnyanita Swari', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS154', 'Luh gede Ida Restiani', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS155', 'I Putu Artana Widnyana', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS156', 'Yusningtyas', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS157', 'I Putu Eka Suardana', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS158', 'A.A Ketut Putri Susilaningsih', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS159', 'Ni Putu Anggraeni', 'Br. Lebah Pangkung Mengwi', 'NULL', '0', '0', '0', '0', '0'),
('MS160', 'I Wayan Eka Adi Putra', 'Br. Kembangsari Blahkiuh', 'NULL', '0', '0', '0', '0', '0'),
('MS161', 'Ni Wayan Suningsih', 'Br Tengah Darmasaba', 'NULL', '0', '0', '0', '0', '0'),
('MS162', 'I Putu Dita Kariyana', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS163', 'I Putu Wahyudi Cahaya Putra', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS164', 'Komang Adi Natalia', 'Jl. Pura Dalem No2 Kedonganan', 'NULL', '0', '0', '0', '0', '0'),
('MS165', 'I Made Yudistira', 'Br. Sibang', 'NULL', '0', '0', '0', '0', '0'),
('MS166', 'I Kadek Kamajaya Putra', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS167', 'Ida Bagus Sudarmayasa', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS168', 'Ni Putu Ariani Widiatmi Tinas', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS169', 'I Gusti Putra Bhaskara Megantara', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS170', 'I Wayan Suditha', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS171', 'I Made Rai Yuliarta', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS172', 'Luh Devi Clarayanti', 'Jln.pudak sari no 20 KedongananKutaBadung Bali', 'NULL', '0', '0', '0', '0', '0'),
('MS173', 'Kadek Dani Ambarawati', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS174', 'I Putu Yogi Indra Permana', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS175', 'I Wayan Siung Darmaja', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS176', 'Ni Putu Widiyani Sukma', 'Br. Agung Desa Mambal Kecamatan Abiansemal', 'NULL', '0', '0', '0', '0', '0'),
('MS177', 'Ni Putu Mira Sri Artini', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS178', 'I Gst Nym Diah Darmayanti', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS179', 'I Ketut Suastina', 'Br. Belok Sidan', 'NULL', '0', '0', '0', '0', '0'),
('MS180', 'I Wayan Yoga Pratama Putra', 'BR SENAPAN CARANGSARI PETANG BADUNG', 'NULL', '0', '0', '0', '0', '0'),
('MS181', 'I Nyoman Dusmanta', 'Br Senapan CARANGSARI PETANG BADUNG', 'NULL', '0', '0', '0', '0', '0'),
('MS182', 'I Gede Wega Putra', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS183', 'I Wayan Sudiksa', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS184', 'I Dewa Ketut Alit Wirata', 'Br Pelaga Desa Pelaga Kec Petang Kab Badung.', 'NULL', '0', '0', '0', '0', '0'),
('MS185', 'I Putu Yoga Pertama Yasa', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS186', 'Gede Rudi Harta Pratama Giri', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS187', 'I Gusti Ngurah Made Putra Eryawan', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS188', 'Ni Made Ayu Bintang Lestari', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS189', 'A A Ayu Paramithadewi', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS190', 'Noval Hadi Pangestu', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS191', 'I Nyoman Rinata', 'Jln.taman giri link mumbul', 'NULL', '0', '0', '0', '0', '0'),
('MS192', 'Komang Surya Wiratama', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS193', 'AA Putu Lestari Dewi', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS194', 'Dian Sonia', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS195', 'Ni Kadek Indira Rahmayanti Indrawan', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS196', 'I Kadek Dwipayana', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS197', 'Rizkyna Jihan Alqirana', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS198', 'Ni Wayan Putri Widya Arsani Silfia', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS199', 'I Komang Surya Wiratama', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS200', 'Ni Putu Dian Sonia Putri Arini', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS201', 'Galuh Alisha Yasmine', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS202', 'Kadek Dwipayana', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS203', 'Eryke Fitria Fitaloka', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS204', 'I PUTU EKA PUTRA WIRAWAN', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS205', 'Kadek Windy Astari', 'Lingk. Gede Sempidi', 'NULL', '0', '0', '0', '0', '0'),
('MS206', 'Ni Made Ayu Yuli Kristina', 'Br. Gede Sempidi', 'NULL', '0', '0', '0', '0', '0'),
('MS207', 'Ni Kadek Rastiti Rahayu', 'Br Serangan Jl I Gst Kt Jelantik Gg Salak No 5 Mengwi Badung Bali', 'NULL', '0', '0', '0', '0', '0'),
('MS208', 'Ni Kadek Yulia Prasetya Darmayanti', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS209', 'Ni Nyoman Ega Sanggita', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS210', 'I Putu Pande Baskara Yana', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS211', 'Gusti Ayu Putu Murniasih', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS212', 'Ni Wayan Santiari', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS213', 'Ni Putu Windi Masyundari', 'Br. Batu Lumbung Gulingan', 'NULL', '0', '0', '0', '0', '0'),
('MS214', 'Ni Luh Putu Ratih Widyastuti', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS215', 'Kadek Erik Mulya Arta', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS216', 'Kadek Dewi Cahaya Wati', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS217', 'Putu Ayu Paramitha Devi', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS218', 'Kadek Ari Sanjaya', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS219', 'Komang Trisna Prawiradinatha', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS220', 'Ni Kadek Dwi Antari', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS221', 'Ni Made Mita Ariastuti', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS222', 'Ni Putu Eva Ardiantari', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS223', 'Dewa Gede Astika', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS224', 'Ni Komang Sekar Sari', 'Jl. Arca No. 11Br.Sedang Kelod Sedang', 'NULL', '0', '0', '0', '0', '0'),
('MS225', 'I Kadek Satria Apriyudana', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS226', 'I Wayan Yoga Adi Saputra', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS227', 'I Nyoman Gunawan', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS228', 'I Gusti Ngurah Adi Wiguna', 'BR PEMIJIAN CARANGSARI', 'NULL', '0', '0', '0', '0', '0'),
('MS229', 'Ni Kadek Darmara Padma Nirmala', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS230', 'Ni Wayan Sucita', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS231', 'Ni Nyoman Ekanadi', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS232', 'Ni Wayan Suci Diantari', 'Br. Jaba Pura Kutuh', 'NULL', '0', '0', '0', '0', '0'),
('MS233', 'Ni Wayan Diah Purnamawati', 'Perum Kampial Indah A/59 Link. Peken', 'NULL', '0', '0', '0', '0', '0'),
('MS234', 'Deva Sumarjaya Putra', 'Jl. Ulun Siwi No.10 Jimbaran', 'NULL', '0', '0', '0', '0', '0'),
('MS235', 'Ni Kadek Diah Antari', 'Jl. Srikandi GG Pagerwesi No 2A', 'NULL', '0', '0', '0', '0', '0'),
('MS236', 'Ni Kadek Rosita Dewi', 'Br. Kutaraga Bongkasa', 'NULL', '0', '0', '0', '0', '0'),
('MS237', 'Kadek Agus Aswirantara', 'Jl. Petasikan II Gg. Lohan No.1', 'NULL', '0', '0', '0', '0', '0'),
('MS238', 'Ni Gusti Ayu Putu Yustina Ari', 'Br. Kelod Kauh Beringkit Mengwitani', 'NULL', '0', '0', '0', '0', '0'),
('MS239', 'Ni Putu Kariasih', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS240', 'Ni Komang Rismania Cahyani', 'Umacandi Buduk', 'NULL', '0', '0', '0', '0', '0'),
('MS241', 'Ni Nyoman Budiasih', 'Perum Cempaka Indah Blok D No. 3 Banjar Bernasi Buduk', 'NULL', '0', '0', '0', '0', '0'),
('MS242', 'Ni Putu Yulianiari', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS243', 'Putu Ayu Rina Pradnya', 'Br. Munggu Mengwi', 'NULL', '0', '0', '0', '0', '0'),
('MS244', 'Ni Wayan Eka Putriani', 'Br. Piakan Sibang Kaja', 'NULL', '0', '0', '0', '0', '0'),
('MS245', 'Ni Putu Melia Utami Dewi', 'Br Mulukbabi Ds Sangeh Kec Abiansemal', 'NULL', '0', '0', '0', '0', '0'),
('MS246', 'Ni Komang Rika Pradnya Dianti', 'Br. Senggu Sibanggede', 'NULL', '0', '0', '0', '0', '0'),
('MS247', 'Revan Dwi Hansa', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS248', 'Gede Ariel Christian', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS249', 'Oktavianus Kadek Dwi Elpasatvira', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS250', 'A.A Diah Puspa Dewi', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS251', 'I Gusti Ayu Dwipayani', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS252', 'Ni Kadek Ayu Antari', 'Br. Saren Sibangkaja', 'NULL', '0', '0', '0', '0', '0'),
('MS253', 'Ni Luh Putu Eva Wahyuni', 'Br. Batu Lumbung Gulingan', 'NULL', '0', '0', '0', '0', '0'),
('MS254', 'Ni Made Dwi Santiyani', 'Dalung Permai Blok YY/53 Lingk. Blubuh Sari', 'NULL', '0', '0', '0', '0', '0'),
('MS255', 'Made Sukerti', 'Jl. Antasura GG Sutra II A No. 1', 'NULL', '0', '0', '0', '0', '0'),
('MS256', 'Ni Putu Ayu Chandra Dewi', 'Lingk. Negara Sading', 'NULL', '0', '0', '0', '0', '0'),
('MS257', 'Hoffman S Parsaoran', 'Banjar Sedahan Gulingan', 'NULL', '0', '0', '0', '0', '0'),
('MS258', 'Ni Made Suarsini', 'Jln. Raya Sesetan Gg. Kelapa No. 7A Banjar Gaduh Kelurahan Sesetan Denpasar', 'NULL', '0', '0', '0', '0', '0'),
('MS259', 'Ni Made Diana Paramita Ratnawati', 'Br.Nungnung Pelaga', 'NULL', '0', '0', '0', '0', '0'),
('MS260', 'Ni Wayan Sri Cahya Pratiwi', 'Br. Anggas Sari Ungasan', 'NULL', '0', '0', '0', '0', '0'),
('MS261', 'Ni Putu Sri Puspita Widi Yanthi', 'Br. Beng Carangsari Petang', 'NULL', '0', '0', '0', '0', '0'),
('MS262', 'I Gusti Ayu Putri Astrini', 'Br. Padang Linjong', 'NULL', '0', '0', '0', '0', '0'),
('MS263', 'Putu Ayu Asih', 'Tegalbadeng Timur', 'NULL', '0', '0', '0', '0', '0'),
('MS264', 'Ni Made Dwi Febrianti', 'Jl. Tibungsari GG Titiang No. 4 Br. Kwanji', 'NULL', '0', '0', '0', '0', '0'),
('MS265', 'Made Ricky Antara Diputra', 'Br. Dukuh Sengguan Munggu', 'NULL', '0', '0', '0', '0', '0'),
('MS266', 'A.A Made Putra Anggriani', 'Jl. P Ambon GG Merpati', 'NULL', '0', '0', '0', '0', '0'),
('MS267', 'Putu Ayu Dian Astarina', 'Jl. Ambon No. 53 Lingk Batu Bintang', 'NULL', '0', '0', '0', '0', '0'),
('MS268', 'Putu Ida Ari Damayanthi', 'Br. Kuwum Kuwum', 'NULL', '0', '0', '0', '0', '0'),
('MS269', 'Ni Made Sugiartini', 'Lingk. Semate Abianbase', 'NULL', '0', '0', '0', '0', '0'),
('MS270', 'Ni Ketut Indrawati', 'Jl Diponegoro IV/6 Lingk. Suci', 'NULL', '0', '0', '0', '0', '0'),
('MS271', 'Indah Kukuh Purnamasari', 'Ling. Anyar Gede Kedonganan', 'NULL', '0', '0', '0', '0', '0'),
('MS272', 'Wayan Arya Renawa', 'Br. Tenagh Pecatu', 'NULL', '0', '0', '0', '0', '0'),
('MS273', 'I.A Citra Kusuma', 'Jl. Durian No. 27 Tabanan', 'NULL', '0', '0', '0', '0', '0'),
('MS274', 'I Wayan Darwin', 'Jalan turi no. 86 denpasar', 'NULL', '0', '0', '0', '0', '0'),
('MS275', 'Hartati Tri Tunggal Jayanti', 'Br kerta payangan gianyar', 'NULL', '0', '0', '0', '0', '0'),
('MS276', 'I Gusti Kadek Adi Widada', 'Jalan. Salya No.36', 'NULL', '0', '0', '0', '0', '0'),
('MS277', 'I Putu Dicky Ariana', 'Jl gunung mas Gg ijen no 02. Br Tegal buah. Padang sambian kelod denpasar barat', 'NULL', '0', '0', '0', '0', '0'),
('MS278', 'Komang Adi Natalia', 'Br. Dukuh Sengguan Munggu Mengwi Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS279', 'Putu Yudha Karuniawan', 'Jl. Pura Dalem No2 Kedonganan', 'NULL', '0', '0', '0', '0', '0'),
('MS280', 'I Putu Aden Wirabuana', 'Br. Mengening Cemagi Mengwi Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS281', 'Ni Kadek Ayu Verayanti Putri', 'Br batulumbanggeranasangeh', 'NULL', '0', '0', '0', '0', '0'),
('MS282', 'I Gusti Ngurah Bagus Arya Gemilang', 'Jalan By Pass Ngurah Rai Gg Buntu Sari V no 3 Br. Pesanggaran Pedungan Denpasar Selatan.', 'NULL', '0', '0', '0', '0', '0'),
('MS283', 'I Nyoman Gilang Radwithama', 'Jln Kaswari Gg Ceroring No.1 Penatih Denpasar Timur', 'NULL', '0', '0', '0', '0', '0'),
('MS284', 'Ida Bagus Dedy Suryawijaya Se', 'JL. P. GALANG GG IE /3 DPS BR/LINK ABIAN TIMBUL', 'NULL', '0', '0', '0', '0', '0'),
('MS285', 'Diva Ditya Mersita Wandara', 'Br Lebah B Bukian Payangan Gianyar', 'NULL', '0', '0', '0', '0', '0'),
('MS286', 'Dandy Clevert Aditya', 'Jl. Taman Pancing No. 50 Dps Br/Link Gelogor Carik', 'NULL', '0', '0', '0', '0', '0'),
('MS287', 'Ni Komang Triandewi', 'Jl.Gunung Andakasa Gg.Matahari 1a No.08', 'NULL', '0', '0', '0', '0', '0'),
('MS288', 'I Kadek Adi Wisnawa', 'Jalan Raya Sesetan Gang Pipit I No. 8 Denpasar Selatan', 'NULL', '0', '0', '0', '0', '0'),
('MS289', 'Luh Devi Clarayanti', 'Jl. Sedap Malam Gg. Nusa Indah I No.3 Sanur Kaja Denpasar', 'NULL', '0', '0', '0', '0', '0'),
('MS290', 'Ni Wayan Ani Yulinda', 'Jln.pudak sari no 20 KedongananKutaBadung Bali', 'NULL', '0', '0', '0', '0', '0'),
('MS291', 'Ida Bagus Agung Surya Pujalaksana', 'Jl. Benesari Gg. Kamini No. 3 Kuta Bali', 'NULL', '0', '0', '0', '0', '0'),
('MS292', 'I Made Agusthana', 'jl drupadi no 18 denpasar', 'NULL', '0', '0', '0', '0', '0'),
('MS293', 'Anggoro Rahman Muhamad', 'Jl. Pudak sari Gg III no 07X Link. Banjar Kubu Alit Kedonganan', 'NULL', '0', '0', '0', '0', '0'),
('MS294', 'Ayu Eka Fanny Devi', 'BTN Lukluk Indah Blok B-10 Lingk. Umahanayar Lukluk', 'NULL', '0', '0', '0', '0', '0'),
('MS295', 'I Putu Arianta Suadewa', 'Jalan Rama No 1A pedungan', 'NULL', '0', '0', '0', '0', '0'),
('MS296', 'I Gusti Ngurah Abhiseka Putra P', 'Lukluk', 'NULL', '0', '0', '0', '0', '0'),
('MS297', 'Made Thomas Susila Phunarbawa', 'Br. Pemijian Carangsari Petang Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS298', 'I Gede Pancho Satria Wirananda', 'Wisma Nusa Permai Blok E.39', 'NULL', '0', '0', '0', '0', '0'),
('MS299', 'I Made Bendesa Wirakusuma', 'jalan sanggar alit no 05 jimbaran', 'NULL', '0', '0', '0', '0', '0'),
('MS300', 'I Nyoman Sunata', 'Jl. Tukad Batanghari IV No. 6A Panjer Denpasar Selatan', 'NULL', '0', '0', '0', '0', '0'),
('MS301', 'I Kadek Adi Suputra', 'Jalan taman giri Linkungan Mumbul', 'NULL', '0', '0', '0', '0', '0'),
('MS302', 'I Komang Artana Yasa', 'Jl. Taman Giri Gang Waru No. 1 link. Mumbul benoa', 'NULL', '0', '0', '0', '0', '0'),
('MS303', 'I Gede Sucipta', 'JL. TAMAN GIRI LINGK MUMBUL KEL. BENOA', 'NULL', '0', '0', '0', '0', '0'),
('MS304', 'I Made Suastika', 'Jl. Tukad Batanghari IV No. 6A Panjer Denpasar Selatan', 'NULL', '0', '0', '0', '0', '0'),
('MS305', 'Pande Darma Kesuma', 'Jalan Taman Sari gang duku no.25 Tanjung Benoa Nusa Dua. Bali', 'NULL', '0', '0', '0', '0', '0'),
('MS306', 'I Komag Boby Darma Yuda', 'Br. Busana Kaja  Baha Mengwi', 'NULL', '0', '0', '0', '0', '0'),
('MS307', 'I Wayan Dodik Putra Prayoga', 'Jln. segara kidul GG 1 no.15', 'NULL', '0', '0', '0', '0', '0'),
('MS308', 'Agustinus Meta Hanoe', 'Lingk. Purwa Shanti Tanjung Benoa', 'NULL', '0', '0', '0', '0', '0'),
('MS309', 'Ida Bagus Ketut Ravidhya Krisna Sekar', 'Link Wisma Permai Kelurahan Benoa Kuta Selatan', 'NULL', '0', '0', '0', '0', '0'),
('MS310', 'Ni Kadek Deni Abrianti', 'Kost Bala Ayu Jalan Raya Kampus Unud Bukit Jimbrana Kec. Kuta Selatan Kab. Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS311', 'Ni Made Ayu Jati Sattwi Suciningsih', 'Br. Lambing Mekar Bhuwana Abiansemal. Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS312', 'I Nyoman Eri Marjaya', 'Jln Tukad Batang Hari XaNo 4 Panjer Denpasar', 'NULL', '0', '0', '0', '0', '0'),
('MS313', 'I Made Didik Juliarta', 'Jln Sekuta GG Melati No 15b', 'NULL', '0', '0', '0', '0', '0'),
('MS314', 'Toto Mulyadi', 'Jin Gunung Sari no 14 Br Angabaya Kel penatihDenpasar', 'NULL', '0', '0', '0', '0', '0'),
('MS315', 'Hoffmans Parsaoran', 'Wisma Nusa PermaiKutaSelatan', 'NULL', '0', '0', '0', '0', '0'),
('MS316', 'I Gde Prayoga Wibawa', 'Jln raya Sesetan Gn Kelapa No 7ABanjar Gaduh Kel SesetanDenpasar', 'NULL', '0', '0', '0', '0', '0'),
('MS317', 'I Made Arif Gunawan Pratama', 'Jln waturenggong GGVIIB/2 PanjerDenpasar', 'NULL', '0', '0', '0', '0', '0'),
('MS318', 'I Wayan Ari Prajanata', 'Peruahan Buana Asri No 32Br Banjar Perang Lukluk Mengwi', 'NULL', '0', '0', '0', '0', '0'),
('MS319', 'Kadek Deddy Darmawan SKom', 'Jln Taman Giri Perum Pesona Giri Paramitha 1 Kav 16MumbulBenoaKuta Selatan', 'NULL', '0', '0', '0', '0', '0'),
('MS320', 'Ni Made Yovi Maheni', 'Perum Kampial Indah A/59Lingk Peken', 'NULL', '0', '0', '0', '0', '0'),
('MS321', 'Ni Luh Putu Iin Kurnia Dewi', 'BR Baler PasarDesa DarmasabaAbiansemal-Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS322', 'Mahmud Budianto', 'Br Dinas TengahDesa Pecatu', 'NULL', '0', '0', '0', '0', '0'),
('MS323', 'A.A.Ngurah Bagus Cahya Saputra', 'Br. Aseman Kangin Tibubeneng Kuta Utara Badung - Bali', 'NULL', '0', '0', '0', '0', '0'),
('MS324', 'Chrivan Agung Novanto Matahelmual', 'Jalan bila dalung perumahan pesona no 9', 'NULL', '0', '0', '0', '0', '0'),
('MS325', 'M Solahchudin', 'Jalan Cempaka Biru Selatan II no 9A Denpasar Utara - Bali 80118', 'NULL', '0', '0', '0', '0', '0'),
('MS326', 'I Made Fajar Wyantara Satya', 'jl Ahmad Yani no`62 Denpasar utara', 'NULL', '0', '0', '0', '0', '0'),
('MS327', 'Ni Putu Merliana Listya Dewi', 'Jl.Raya Kayutulang No.12A Br.Kayutulang Canggu Kuta Utara Badung Bali', 'NULL', '0', '0', '0', '0', '0'),
('MS328', 'I Nyoman Wardana', 'Br Dinas Penebel Kaja', 'NULL', '0', '0', '0', '0', '0'),
('MS329', 'I Gusti Ngurah Dwi Prajanatha Dauh', 'Br.Dukuh Desa.DalungKec.Kuta UtaraKab.Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS330', 'I Putu Darmawan', 'Perumahan Taman Muding Mekar B20', 'NULL', '0', '0', '0', '0', '0'),
('MS331', 'I Putu Parta Wijaya', 'Br. Babakan Canggu no. 108', 'NULL', '0', '0', '0', '0', '0'),
('MS332', 'Ni Nyoman Suryantini', 'Perum griya tansa trisna jln cendana VII cc 17', 'NULL', '0', '0', '0', '0', '0'),
('MS333', 'I Putu Wahyu Dirgayusa', 'Jln padang indah VII No 4', 'NULL', '0', '0', '0', '0', '0'),
('MS334', 'A. A. Ketut Andhy Dharma Laksana', 'JL. SURYA BHUANA XIV NO.3 KEROBOKAN KAJA KUTA UTARA BADUNG', 'NULL', '0', '0', '0', '0', '0'),
('MS335', 'Sheliana Nugraha Muslim S.Si.', 'Jalan buana raya gang kali ayu no 3 Padangsambian', 'NULL', '0', '0', '0', '0', '0'),
('MS336', 'Mikha Heni Purwanti', 'Jl. Arjuna No. 2 Br. Kurubaya Kel. Lukluk Kec. Mengwi Kab. Badung Bali 80351', 'NULL', '0', '0', '0', '0', '0'),
('MS337', 'I Wayan Wira Adnyana', 'canggu permai gang garuda III Blok B28', 'NULL', '0', '0', '0', '0', '0'),
('MS338', 'I Putu Dharmayasa Sukasa', 'Jl. Sokasati No. 5 Kelurahan kesiman denpasar timur', 'NULL', '0', '0', '0', '0', '0'),
('MS339', 'I Nyoman Adi Wibawa', 'Jalan Pura Beji Buana Graha no 12 Kerobokan Kaja', 'NULL', '0', '0', '0', '0', '0'),
('MS340', 'I Nyoman Agus Arsana', 'Jl.Panji No 27 Br.Kwanji Dalung', 'NULL', '0', '0', '0', '0', '0'),
('MS341', 'Christopher Rizky Aditya', 'Brpemebetan kapal Mengwi Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS342', 'Teguh Ardhiwilaga', 'Jln.Gunung Andakasa Gg.Matahari 1A No.8', 'NULL', '0', '0', '0', '0', '0'),
('MS343', 'Refan Dedy Setiawan', 'Perum. Pegending Permai Blol XIV/9 Dalung Kuta Utara Badung - Bali', 'NULL', '0', '0', '0', '0', '0'),
('MS344', 'I Gusti Agung Ayu Intan Septiariani', 'Jl.Wayan Gentuh VIII NO.7 Br.Kwanji Dalung Kuta Utara Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS345', 'I Made Novi Yana', 'Perum BTN Pesona Anyar Mandiri Blok III No.2 Lingk. Gadon Kerobokan Kuta Utara Badung Bali.', 'NULL', '0', '0', '0', '0', '0'),
('MS346', 'Ni Kadek Budiasih', 'Jln Gunung Catur no 117 Robokan Padangsambian Kaja Denpasar Barat', 'NULL', '0', '0', '0', '0', '0'),
('MS347', 'Anak Agung Kompiang Wira Adi Kusuma', 'BJR kaja buduk', 'NULL', '0', '0', '0', '0', '0'),
('MS348', 'Deva Krishna Ananda', 'Jalan Buana Raya NO.48 Padangsambian', 'NULL', '0', '0', '0', '0', '0'),
('MS349', 'I Made Rai Sanjita', 'Dalung Permai Blok DD No. 10 Kuta Utara', 'NULL', '0', '0', '0', '0', '0'),
('MS350', 'Ikhsan Mughni Farhan', 'Br. Sigaran mekar bhuwana abiansemal', 'NULL', '0', '0', '0', '0', '0'),
('MS351', 'I Made Gunarsa', 'Jl. Lempuyang Raya No 10 Monang Maning Desa Tegal Kertha Kecamatan Denpasar Barat', 'NULL', '0', '0', '0', '0', '0'),
('MS352', 'Ni Putu Sri Puspita Widi Yanthi', 'Br. Padang Linjong no.30D Jl. Batu Mejan Desa Canggu', 'NULL', '0', '0', '0', '0', '0'),
('MS353', 'I Gusti Ayu Sita Prabandari', 'Jalan Pantai Batu Mejan no.30D Br. Padang Linjong Canggu', 'NULL', '0', '0', '0', '0', '0'),
('MS354', 'Putu Heri Wiranata', 'Jl. I Gusti Ngurah Gentuh No. 29 Br. Lebak Dalung Kuta Utara Badung Bali', 'NULL', '0', '0', '0', '0', '0'),
('MS355', 'Putri Theresya Palandima', 'Jl.Krisnantara 1 gang 3 no 15 Br Tandeg', 'NULL', '0', '0', '0', '0', '0'),
('MS356', 'Pratista Herly Bhagaskara Djalimoen', 'Perum. Wahyu Graha no. 11 Br. Tengah Buduk', 'NULL', '0', '0', '0', '0', '0'),
('MS357', 'I Putu Gede Ari Karisma PutraSe.M.Si', 'Perumahan Graha Pengilian Permai Gg. VI No. 45 Br. Pengilian Kuta Utara Badung Bali', 'NULL', '0', '0', '0', '0', '0'),
('MS358', 'I Gusti Ngurah Pramana Gupta', 'Br Serangan Mengwi', 'NULL', '0', '0', '0', '0', '0'),
('MS359', 'I Gusti Putu Wira Saputra', 'Br Kelodan Punggul Abiansemal Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS360', 'I Made Pradnyana Artha', 'BANJAR TEGAL DESA SELAT', 'NULL', '0', '0', '0', '0', '0'),
('MS361', 'I Gusti Ayu Sri Susila Devi', 'BR. GUNUNG ABIANSEMAL', 'NULL', '0', '0', '0', '0', '0'),
('MS362', 'I Gusti Ngurah Putu Arya Sentosa', 'Br. Dalem No 84 Angantaka Abiansemal Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS363', 'Ni Luh Rosita Dewi', 'Jln. Letda A.A Alit Retha no 19 Br. Tegal Desa Selat Kecamatan Abiansemal Kabupaten Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS364', 'Ni Komang Devi Andriani', 'Banjar Kutaraga Desa Bongkasa Kecamatan Abiansemal Kabupaten Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS365', 'A.A Ayu Dinda Andini Putri', 'Jl.Trijata Gg.Nusa Indah No.14', 'NULL', '0', '0', '0', '0', '0'),
('MS366', 'Ni Kadek Sutiari', 'Jl. Kusuma Bangsa VI No.5', 'NULL', '0', '0', '0', '0', '0'),
('MS367', 'Putu Bayu Putra Pratama', 'Jl Kopral I Gst Putu Monongan no 16. Br Kelodan Punggul Abiansemal', 'NULL', '0', '0', '0', '0', '0'),
('MS368', 'I Gusti Agung Bagus Diatmika', 'Br gulingan Tegal Darmasaba Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS369', 'Gede Donny Subala Ekayanto', 'Br. Karang Dalem I Desa Bongkasa Pertiwi Kec. Abiansemal Kab. Badung Prov. Bali', 'NULL', '0', '0', '0', '0', '0'),
('MS370', 'Ni Made Mega Perdayanti', 'Br. Sayan Delodan Desa Werdi Bhuwana Kecamatan Mengwi Kabupaten Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS371', 'Ni Kadek Darmiyanti', 'Br. Bucu darmasaba', 'NULL', '0', '0', '0', '0', '0'),
('MS372', 'Gusti Rama Dewa', 'Br. Penenjoan Darmasaba', 'NULL', '0', '0', '0', '0', '0'),
('MS373', 'I Putu Wira Adi Saputra', 'Jalan raya sibangkaja banjar piakan no2 abiansemal badung', 'NULL', '0', '0', '0', '0', '0'),
('MS374', 'Putu Agus Yudi Wijayakusuma', 'Jalan Oleg 10 Abiansemal Dauh Yeh Cani Kab.Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS375', 'I Putu Sudana', 'Jl. Barong Br. Kedampal Abiansemal Dauh Yeh Cani Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS376', 'Putu Agek Virgiyana', 'Br.LatengSibangkajaAbiansemalBadung', 'NULL', '0', '0', '0', '0', '0'),
('MS377', 'I Gusti Agung Gede Ary Putra', 'Br. Piakan Sibangkaja Abiansemal', 'NULL', '0', '0', '0', '0', '0'),
('MS378', 'Ni Putu Septya Bening Sari', 'Br.BatusariSangehAbiansemalBadungBali', 'NULL', '0', '0', '0', '0', '0'),
('MS379', 'I Gede Susila Dharma', 'Jalan puputan badung No. 12 Banjar Kedampal Abiansemal Dauh Yeh Cani Abiansemal Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS380', 'I Kadek Arimbawa Negara', 'Jalan Lembusura 1 Gang IV no 1 Ubung Kaja Denpasar Utara', 'NULL', '0', '0', '0', '0', '0'),
('MS381', 'I Putu Eka Santana Putra', 'Jalan Jatayu No. 3 Br. Anggabaya Kelurahan Penatih Kecamatan Denpasar Timur Kota Denpasar', 'NULL', '0', '0', '0', '0', '0'),
('MS382', 'Ni Luh Eka Serika Novi', 'Gang Perkutut No. 2 Banjar Pandean Desa Munggu Mengwi Badung Bali.', 'NULL', '0', '0', '0', '0', '0'),
('MS383', 'I Wayan Murdinama Sudarmawan', 'Br Sayan Baleran Werdi Bhuwana Mengwi Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS384', 'I Putu Resa Gaura Premananda', 'Br nyelati kuum mengwi badung', 'NULL', '0', '0', '0', '0', '0'),
('MS385', 'Ni Putu Angarini Sasmita', 'Jln.Arjuna no 2 Br.Madia Sari Umahanyar Kaja Sading Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS386', 'I Komang Bayu Purnawa', 'Br bernasi buduk', 'NULL', '0', '0', '0', '0', '0'),
('MS387', 'I Kadek Andi Suarjayasa', 'Br. Balangan Kuwum Mengwi Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS388', 'I Gusti Ayu Ratna Sudewi', 'Br. Munggu Mengwi', 'NULL', '0', '0', '0', '0', '0'),
('MS389', 'I Putu Gede Darma Tenaya', 'BR PEKEN DELODAN KAPAL', 'NULL', '0', '0', '0', '0', '0'),
('MS390', 'Ni Ketut Nopi Ariani', 'Br.Dukuh Sengguan Munggu Mengwi Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS391', 'Ayu Wini Antari', 'Banjar Gegaran Desa Baha Mengwi Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS392', 'I Putu Eka Darmawanta', 'BR. LEBAH SARI DESA GULINGAN MENGWI', 'NULL', '0', '0', '0', '0', '0'),
('MS393', 'Ni Made Indah Novita Dewi', 'Br. Gelagah Puwun Kekeran Mengwi Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS394', 'I Gusti Ngurah Wisnu Wardana', 'Lingk Badung Lukluk', 'NULL', '0', '0', '0', '0', '0'),
('MS395', 'Agus Hendra Kusuma', 'Br Cemenggon Desa Penarungan Kec Mengwi Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS396', 'Ni Kadek Ayu Arsaweni', 'Jl tunjung no 20 Br Muncan Kelurahan Kapal Kecamatan Mengwi Kabupaten Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS397', 'Made Triana Putra', 'Br. Gambang Munggu', 'NULL', '0', '0', '0', '0', '0'),
('MS398', 'Ni Luh Mulya Dewi', 'Br. Baler Pasar des. Darmasaba kec. Abiansemal kab. Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS399', 'I Ketut Alit Bambang Wirawan', 'Br. Balangan Desa Kuwum Kecamatan Mengwi Kabupaten Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS400', 'I Gede Mahendra Juliana S.E.', 'Br.lebah sari gulingan mengwi badung', 'NULL', '0', '0', '0', '0', '0'),
('MS401', 'Ida Bagus Pratama Kemenuh', 'Jalan Sandat no 26 Lingk. Celuk Kapal.', 'NULL', '0', '0', '0', '0', '0'),
('MS402', 'I Putu Pande BaskarayanaS.T', 'Br. Denkayu Baleran Desa Werdi Bhuwana Kec. Mengwi Badung Bali', 'NULL', '0', '0', '0', '0', '0'),
('MS403', 'Ni Putu Natalia Kesuma Dewi', 'Br. Ulun Uma Badung Gulingan', 'NULL', '0', '0', '0', '0', '0'),
('MS404', 'Ni Putu Riska Novia Sari', 'Br. Badung Desa Gulingan kecamatan Mengwi Badung Bali Indonesia.', 'NULL', '0', '0', '0', '0', '0'),
('MS405', 'Ni Putu Trisna Dewi', 'Br. Badung  Desa Gulingan Kec. Mengwi Kab. Badung Bali', 'NULL', '0', '0', '0', '0', '0'),
('MS406', 'Ni Made Mirah Dwi Lestari', 'Br.tengah lukluk', 'NULL', '0', '0', '0', '0', '0'),
('MS407', 'I Gede Angga Hary Pradesca', 'banjar umegunung sempidimengwibadung', 'NULL', '0', '0', '0', '0', '0'),
('MS408', 'I Putu Sujana Setiawan', 'Banjar Cengkok Desa Baha. Kec. Mengwi', 'NULL', '0', '0', '0', '0', '0'),
('MS409', 'Putu Ginanti Sonia', 'Br Pengadangan. Mengwitani', 'NULL', '0', '0', '0', '0', '0'),
('MS410', 'Ni Luh Putu Dianti Angga Dewi', 'Br. Pemanis Desa Biaung Penebel - Tabanan', 'NULL', '0', '0', '0', '0', '0'),
('MS411', 'Ni Kadek Oktariani', 'Br. Nyelati ds. Kuwum kec. Mengwi kab. Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS412', 'Ni Luh Gede Upik Damayanti', 'BR. Dukuh Pandean Desa Munggu Kecamatan Mengwi', 'NULL', '0', '0', '0', '0', '0'),
('MS413', 'I Made Satrya Prawira Rusta', 'Jl. Tunjung No. 10 Br. Busana Kelod Desa Baha Kec. Mengwi Kab. Badung 80351', 'NULL', '0', '0', '0', '0', '0'),
('MS414', 'I Wayan Agus Suryawan', 'Jl. Raya Sading No 147 Mengwi Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS415', 'I Putu Angga Ari Marta', 'Br. Nyelati Kuwum Mengwi Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS416', 'I Made Agus Bayu Antara', 'BANJAR TITIH KAPAL MENGWI BADUNG BALI', 'NULL', '0', '0', '0', '0', '0'),
('MS417', 'I Gusti Ngurah Gede Dwi Darmayudha', 'Jln. I Gusti Ngurah Rai No. 34. Br. Delod Bale Agung Mengwi Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS418', 'I Wayan Sastrawan', 'Br pemijian carangsari petang badung', 'NULL', '0', '0', '0', '0', '0'),
('MS419', 'I Ketut Edi Darmika', 'Br pelaga', 'NULL', '0', '0', '0', '0', '0'),
('MS420', 'Ni Kadek Sofi Dwiyanti', 'Brbukian dspelaga kecpetang kabbadung', 'NULL', '0', '0', '0', '0', '0'),
('MS421', 'I Made Dedik Juni Pranata', 'Br.Pacung Sangeh Abiansemal Badung Bali', 'NULL', '0', '0', '0', '0', '0'),
('MS422', 'I Gusti Ngurah Wahyu Cahyadi', 'Br. Sangut Desa Carangsari Kecamatan Petang Kabupaten Badung Bali', 'NULL', '0', '0', '0', '0', '0'),
('MS423', 'Ni Gusti Ayu Hari Suandari', 'Banjar Pemijian Carangsari Petang Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS424', 'Ni Luh Gede Candra Dewi', 'Br. Nungnung DS Pelaga Kec Petang Kab Badung', 'NULL', '0', '0', '0', '0', '0'),
('MS425', 'Vera Mulia Ningsih', 'Batungsel Pupuan', 'NULL', '0', '0', '0', '0', '0'),
('MS426', 'Fitri Sukmawati', 'Cermee', 'NULL', '0', '0', '0', '0', '0'),
('MS427', 'I Made Agus Artawan', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS428', 'Yohanes R Putra Darma Yuda', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS429', 'Mery Merlinda Kristin', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS430', 'I Gede Billy Ambara', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS431', 'Kadek Agus Sudianto', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS432', 'A.A. NGURAH BAGUS WIRA ARI PRABAWA', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS433', 'Sang Putu Budhi Parthama Putra', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS434', 'Christy', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS435', 'Joy Rema', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS436', 'I Wayan Sukadana', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS437', 'Ni Kadek Intan Dwi Rizkyani', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS438', 'Dewa Ayu Indra Dewi', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS439', 'Desak Putu Apthi Fortuna Wirianjani', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS440', 'Ni Kadek Meliani Asih Tayasa', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS441', 'Ni Ayu Lestari', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS442', 'Nadila Intan Salsabilah J Lebe', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS443', 'Ni Made Dwi Anggirawati', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS444', 'Dina Anggarani Sushanti', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS445', 'I kadek Yogi Wiantara', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS446', 'Ni Made Rai Dwi Nuraeni', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS447', 'Ni Kadek Rai Kusumaningsih', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS448', 'A.A. Made Adi Pradnyana', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS449', 'Nyoman Tria Prameswari', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS450', 'Ni Luh Wikaryani Putri', 'Mangupura', 'NULL', '0', '0', '0', '0', '0'),
('MS451', 'I Gede Dedi Purnawan', 'Mangupura', 'NULL', '0', '0', '0', '0', '0');

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_honor`
-- (See below for the actual view)
--
CREATE TABLE `vw_honor` (
`id_kkhonor` int(11)
,`nm_mitra` text
,`kd_mitra` varchar(10)
,`nm_kegstat` text
,`kd_kegstat` varchar(5)
,`jenis_survei` varchar(100)
,`jenis_kegstat` varchar(100)
,`rangekeg` text
,`bulan` varchar(10)
,`volume` int(11)
,`satuan` varchar(10)
,`harga` double
,`jml_honor` double
,`beban` text
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_kontrak`
-- (See below for the actual view)
--
CREATE TABLE `vw_kontrak` (
`id` int(11)
,`no_kontrak` varchar(100)
,`bulan` varchar(10)
,`kd_mitra` varchar(10)
,`nm_mitra` text
,`alamat` text
,`jml_honor` int(11)
,`terbilang` text
,`hari` text
,`tanggal` text
,`tahun` text
);

-- --------------------------------------------------------

--
-- Structure for view `vw_honor`
--
DROP TABLE IF EXISTS `vw_honor`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_honor`  AS SELECT `tbl_kkhonor`.`id_kkhonor` AS `id_kkhonor`, `tbl_mitra`.`nama` AS `nm_mitra`, `tbl_mitra`.`kd_mitra` AS `kd_mitra`, `tbl_kegstat`.`nama` AS `nm_kegstat`, `tbl_kegstat`.`kd_kegstat` AS `kd_kegstat`, `tbl_kegstat`.`jenis_survei` AS `jenis_survei`, `tbl_kegstat`.`jenis_kegstat` AS `jenis_kegstat`, `tbl_kegstat`.`rangewaktu` AS `rangekeg`, `tbl_kkhonor`.`bulan` AS `bulan`, `tbl_kkhonor`.`volume` AS `volume`, `tbl_kegstat`.`satuan` AS `satuan`, `tbl_kegstat`.`harga` AS `harga`, `tbl_kkhonor`.`jumlah` AS `jml_honor`, `tbl_kegstat`.`beban` AS `beban` FROM ((`tbl_kkhonor` join `tbl_mitra` on(`tbl_kkhonor`.`kd_mitra` = `tbl_mitra`.`kd_mitra`)) join `tbl_kegstat` on(`tbl_kkhonor`.`kd_kegstat` = `tbl_kegstat`.`kd_kegstat`)) ;

-- --------------------------------------------------------

--
-- Structure for view `vw_kontrak`
--
DROP TABLE IF EXISTS `vw_kontrak`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_kontrak`  AS SELECT `tbl_kontrak`.`id` AS `id`, `tbl_kontrak`.`no_kontrak` AS `no_kontrak`, `tbl_kontrak`.`bulan` AS `bulan`, `tbl_mitra`.`kd_mitra` AS `kd_mitra`, `tbl_mitra`.`nama` AS `nm_mitra`, `tbl_mitra`.`alamat` AS `alamat`, `tbl_kontrak`.`jumlah` AS `jml_honor`, `tbl_kontrak`.`terbilang` AS `terbilang`, `tbl_kontrak`.`hari` AS `hari`, `tbl_kontrak`.`tanggal` AS `tanggal`, `tbl_kontrak`.`tahun` AS `tahun` FROM (`tbl_kontrak` join `tbl_mitra` on(`tbl_kontrak`.`kd_mitra` = `tbl_mitra`.`kd_mitra`)) ORDER BY `tbl_kontrak`.`bulan` ASC, `tbl_kontrak`.`no_kontrak` ASC ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_bank`
--
ALTER TABLE `tbl_bank`
  ADD PRIMARY KEY (`sandi_bank`),
  ADD UNIQUE KEY `nm_bank` (`nm_bank`) USING HASH;

--
-- Indexes for table `tbl_kegstat`
--
ALTER TABLE `tbl_kegstat`
  ADD PRIMARY KEY (`kd_kegstat`);

--
-- Indexes for table `tbl_kkhonor`
--
ALTER TABLE `tbl_kkhonor`
  ADD PRIMARY KEY (`id_kkhonor`);

--
-- Indexes for table `tbl_kontrak`
--
ALTER TABLE `tbl_kontrak`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_mitra`
--
ALTER TABLE `tbl_mitra`
  ADD PRIMARY KEY (`kd_mitra`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_kkhonor`
--
ALTER TABLE `tbl_kkhonor`
  MODIFY `id_kkhonor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_kontrak`
--
ALTER TABLE `tbl_kontrak`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=475;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
