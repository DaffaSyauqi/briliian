-- phpMyAdmin SQL Dump
-- version 5.1.1deb5ubuntu1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 03, 2023 at 02:52 PM
-- Server version: 8.0.32-0ubuntu0.22.04.2
-- PHP Version: 8.1.2-1ubuntu2.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lppm_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `agama`
--

CREATE TABLE `agama` (
  `religion_id` int NOT NULL,
  `religion_code` varchar(50) NOT NULL,
  `religion_desc` varchar(50) NOT NULL,
  `religion_tm` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `religion_status` varchar(10) NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `agama`
--

INSERT INTO `agama` (`religion_id`, `religion_code`, `religion_desc`, `religion_tm`, `religion_status`) VALUES
(1, 'ISLAM', 'Islam', '2015-12-10 04:03:43', 'Active'),
(2, 'KATOLIK', 'Katolik', '2015-12-10 04:03:43', 'Active'),
(3, 'KRISTEN', 'Kristen', '2015-12-10 04:04:31', 'Active'),
(4, 'HINDU', 'Hindu', '2015-12-10 04:04:31', 'Active'),
(5, 'BUDHA', 'Budha', '2015-12-10 04:05:15', 'Active'),
(6, 'KONGHUCU', 'Konghuchu', '2015-12-10 04:05:15', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `client`
--

CREATE TABLE `client` (
  `client_id` int NOT NULL,
  `client_code` varchar(50) NOT NULL,
  `client_category` varchar(100) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_desc` text NOT NULL,
  `client_address` varchar(150) NOT NULL,
  `client_phone` varchar(150) NOT NULL,
  `client_status` varchar(25) NOT NULL,
  `client_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `client_city` varchar(100) NOT NULL,
  `client_state` varchar(150) NOT NULL,
  `client_country` varchar(150) NOT NULL,
  `client_fax` varchar(50) NOT NULL,
  `client_zip` varchar(5) NOT NULL,
  `client_email` varchar(150) NOT NULL,
  `client_web` varchar(150) NOT NULL,
  `client_opr` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `client`
--

INSERT INTO `client` (`client_id`, `client_code`, `client_category`, `client_name`, `client_desc`, `client_address`, `client_phone`, `client_status`, `client_timestamp`, `client_city`, `client_state`, `client_country`, `client_fax`, `client_zip`, `client_email`, `client_web`, `client_opr`) VALUES
(1, 'DEPBUB', 'DepBud', 'Departemen Pendidikan', ' Hibah Bersaing Perguruan Tinggi', 'Jakarta', '', 'Active', '2016-08-29 22:41:15', '', '', '', '', '', '', '', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

CREATE TABLE `dosen` (
  `dosen_id` int NOT NULL,
  `dosen_prodi` int NOT NULL,
  `dosen_name` varchar(150) NOT NULL,
  `dosen_title_depan` varchar(100) NOT NULL,
  `dosen_title` varchar(100) NOT NULL,
  `dosen_photo` varchar(150) NOT NULL,
  `dosen_jabatan` int NOT NULL,
  `dosen_NIDN` varchar(100) NOT NULL,
  `dosen_NIK` varchar(100) NOT NULL,
  `dosen_status` varchar(100) NOT NULL DEFAULT 'TETAP',
  `dosen_expertise` text NOT NULL,
  `dosen_celular` varchar(100) NOT NULL,
  `dosen_alamat` varchar(100) NOT NULL,
  `dosen_email` varchar(150) NOT NULL,
  `dosen_tm` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `dosen_opr` varchar(100) NOT NULL,
  `dosen_rec_status` varchar(10) NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `dosen`
--

INSERT INTO `dosen` (`dosen_id`, `dosen_prodi`, `dosen_name`, `dosen_title_depan`, `dosen_title`, `dosen_photo`, `dosen_jabatan`, `dosen_NIDN`, `dosen_NIK`, `dosen_status`, `dosen_expertise`, `dosen_celular`, `dosen_alamat`, `dosen_email`, `dosen_tm`, `dosen_opr`, `dosen_rec_status`) VALUES
(9, 6, 'Rudy Gunawan', 'Ir', 'MT.', 'photo_dosen/RudyGnw20180128011032.jpg', 2, '0428066506', '432.200.181', 'TETAP', 'Smart and Control System (Embedded System)', '0811935354', 'Jl. Ice skating 4 no 13, Arcamanik, Bandung', 'rgunawan28@gmail.com,rudy.gunawan@usbypkp.ac.id', '2022-01-04 13:25:44', 'rudyg', 'Active'),
(10, 6, 'Hartuti Mistialustina', '', 'ST., MT', 'photo_dosen/14 - 120180131042719.jpg', 2, '0406118103', '432.200.103', 'TETAP', 'Microstrip Antenna\r\nFashion Design', '08111921341 / 08112211000 (WAP only)', 'Komplek Bukit Cimindi Raya M11, Pasirkaliki-Cimahi Utara, CIMAHI.', 'hartuti.mistialustina@gmail.com', '2020-01-27 04:04:04', 'admin', 'Active'),
(11, 6, 'Ketut Abimanyu M', '', 'ST., MT', 'photo_dosen/ketutabimayu20180216112948.jpg', 2, '0416028901', '432.200.166', 'TETAP', 'Control and Advance Auto System', '087822009040', 'Jl. Baturaden no.28 Rt 01 Rw 07 Kel. Mekar Jaya, Kecamatan Rancasari Ciwastra 40613', 'ketut.abimanyu@gmail.com', '2020-01-27 04:07:08', 'admin', 'Active'),
(12, 6, 'Ivany Sarief', '', 'ST., MT', 'photo_dosen/IMG-20170410-WA001120180131031651.jpg', 2, '0430087102', '432.200.122', 'TETAP', 'Smart System\r\nRenewable Energy Technology', '081220728582', 'Jl. Talaga Bodas 78', 'ivansarief@gmail.com', '2020-02-24 12:19:49', 'admin', 'Active'),
(13, 6, 'Nina Lestari', '', 'ST., MT', 'photo_dosen/IMG_151167148256320180129035048.jpg', 2, '0428128502', '432.200.123', 'TETAP', 'Elearning Module and System\r\nSmart and Control System ', '08112241408', 'Komplek Griya Sarana No 4B/7 Cijambe Bandung', 'ninalestari28@gmail.com', '2020-01-27 04:06:03', 'admin', 'Active'),
(14, 6, 'Kusmadi', '', 'ST., MT.', 'photo_dosen/E0D4487C-DE3A-49BB-B1CE-DCAF2385AC8720180129030827.jpeg', 2, '0420058402', '432.200.202', 'TETAP', 'Telecommunication (Microwave, RF, Antenna and Radar System)', '081322611831', 'Perum. KKP ITB Cipadung, Kav. 8\r\nRT.05 RW.12, Kelurahan Pasir Biru, Kecamatan Cibiru, Kota Bandung', 'kusmadi.andinata@gmail.com', '2020-01-27 04:05:29', 'admin', 'Active'),
(15, 6, 'Hardy Purnama Nurba', '', 'S.T., M.T.', 'photo_dosen/Hardy P20190206100237.N', 2, '0404109201', '', 'TETAP', 'Control System\r\n', '087722076072', 'Jl. Depok V No 40 Antapani Kota Bandung', 'hardy.nurba@gmail.com', '2020-01-27 03:59:46', 'admin', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `gender`
--

CREATE TABLE `gender` (
  `sex_id` int NOT NULL,
  `sex_code` varchar(5) NOT NULL,
  `sex_desc` varchar(10) NOT NULL,
  `sex_tm` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gender`
--

INSERT INTO `gender` (`sex_id`, `sex_code`, `sex_desc`, `sex_tm`) VALUES
(1, 'L', 'Laki-laki', '2015-12-10 05:39:00'),
(2, 'P', 'Wanita', '2015-12-10 05:39:00');

-- --------------------------------------------------------

--
-- Table structure for table `info_app`
--

CREATE TABLE `info_app` (
  `app_id` int NOT NULL,
  `app_name` varchar(100) NOT NULL,
  `app_description` varchar(100) NOT NULL,
  `app_version` varchar(10) NOT NULL,
  `app_status` varchar(10) NOT NULL DEFAULT 'Active',
  `app_address` varchar(100) NOT NULL,
  `app_date` date NOT NULL,
  `app_logo` varchar(100) NOT NULL,
  `app_moto` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `info_app`
--

INSERT INTO `info_app` (`app_id`, `app_name`, `app_description`, `app_version`, `app_status`, `app_address`, `app_date`, `app_logo`, `app_moto`) VALUES
(1, 'LPPM Proposal Research Management System', 'Integrated Data Application', '1.0', 'Active', 'Bandung', '2023-02-13', 'lppm.png', 'Tracking Research Management More Accurate and Easier');

-- --------------------------------------------------------

--
-- Table structure for table `info_company`
--

CREATE TABLE `info_company` (
  `company_id` int NOT NULL,
  `company_name` varchar(150) NOT NULL,
  `company_logo` varchar(100) NOT NULL,
  `company_address` varchar(100) NOT NULL,
  `company_city` varchar(100) NOT NULL,
  `company_zip` varchar(10) NOT NULL,
  `company_phone` varchar(50) NOT NULL,
  `company_fax` varchar(50) NOT NULL,
  `company_taxnum` varchar(100) NOT NULL,
  `company_email` varchar(100) NOT NULL,
  `company_website` varchar(100) NOT NULL,
  `company_opr` varchar(50) NOT NULL,
  `company_tm` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `company_status` varchar(10) NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `info_company`
--

INSERT INTO `info_company` (`company_id`, `company_name`, `company_logo`, `company_address`, `company_city`, `company_zip`, `company_phone`, `company_fax`, `company_taxnum`, `company_email`, `company_website`, `company_opr`, `company_tm`, `company_status`) VALUES
(1, 'Universitas Sanga Buana', 'ypkp3.png', 'Jl. PHH Mustofa (Suci) No.68  ', 'Bandung', '40114', '022-7201751', '022-7201756 ', '1234', 'info@sanggabuana.ac.id', 'usbypkp.ac.id', '', '2016-02-16 02:17:11', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `jenjang_studi`
--

CREATE TABLE `jenjang_studi` (
  `jenjang_id` int NOT NULL,
  `jenjang_code` varchar(100) NOT NULL,
  `jenjang_desc` varchar(150) NOT NULL,
  `jenjang_opr` varchar(100) NOT NULL,
  `jenjang_status` varchar(25) NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `jenjang_studi`
--

INSERT INTO `jenjang_studi` (`jenjang_id`, `jenjang_code`, `jenjang_desc`, `jenjang_opr`, `jenjang_status`) VALUES
(1, 'S1', 'Program Sarjana', 'admin', 'Active'),
(2, 'S2', 'Program Magister', 'admin', 'Active'),
(3, 'S3', 'Program Doktor', 'admin', 'Active'),
(4, 'D3', 'Vokasi Diploma D3', 'admin', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `module`
--

CREATE TABLE `module` (
  `module_id` int NOT NULL,
  `module_code` varchar(50) NOT NULL,
  `module_name` varchar(100) NOT NULL,
  `module_desc` text NOT NULL,
  `module_program` varchar(150) NOT NULL,
  `module_tm` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `module_status` varchar(50) NOT NULL DEFAULT 'Active',
  `module_opr` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `module`
--

INSERT INTO `module` (`module_id`, `module_code`, `module_name`, `module_desc`, `module_program`, `module_tm`, `module_status`, `module_opr`) VALUES
(1, 'user', 'User Profile', 'Administration User Profile', 'admin_user.php', '0000-00-00 00:00:00', 'Active', 'System'),
(2, 'module_access', 'Access Module', 'Access Module', 'admin_module_access.php', '0000-00-00 00:00:00', 'Active', ''),
(3, 'dosen', 'Dosen Module', 'Dosen Module Admin', 'dosen.php', '0000-00-00 00:00:00', 'Active', '');

-- --------------------------------------------------------

--
-- Table structure for table `module_access`
--

CREATE TABLE `module_access` (
  `access_id` int NOT NULL,
  `access_module` varchar(150) NOT NULL,
  `access_user` varchar(100) NOT NULL,
  `access_type_user` varchar(100) NOT NULL DEFAULT 'Group',
  `access_add` int NOT NULL,
  `access_edit` int NOT NULL,
  `access_delete` int NOT NULL,
  `access_view` int NOT NULL DEFAULT '1',
  `access_report` int NOT NULL DEFAULT '1',
  `access_status` varchar(50) NOT NULL DEFAULT 'Active',
  `access_opr` varchar(50) NOT NULL,
  `access_tm` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `module_access`
--

INSERT INTO `module_access` (`access_id`, `access_module`, `access_user`, `access_type_user`, `access_add`, `access_edit`, `access_delete`, `access_view`, `access_report`, `access_status`, `access_opr`, `access_tm`) VALUES
(1, 'user', 'Superuser', 'Group', 1, 1, 0, 1, 1, 'Active', 'admin', '2016-09-08 01:20:22'),
(2, 'user', 'Viewer', 'Group', 1, 0, 0, 1, 1, 'Active', 'admin', '2016-09-08 01:42:21'),
(3, 'user', 'Report', 'Group', 0, 0, 0, 1, 1, 'Active', 'admin', '2016-09-08 01:53:00'),
(4, 'user', 'Admin', 'Group', 1, 1, 1, 1, 1, 'Active', 'admin', '2016-09-08 01:59:28'),
(5, 'module_access', 'Dosen', 'Group', 1, 1, 0, 1, 1, 'Active', 'admin', '2016-09-09 07:26:09'),
(6, 'dosen', 'Superuser', 'Group', 1, 1, 0, 1, 1, 'Active', 'admin', '2016-09-09 08:33:06');

-- --------------------------------------------------------

--
-- Table structure for table `pangkat`
--

CREATE TABLE `pangkat` (
  `pangkat_id` int NOT NULL,
  `pangkat_name` varchar(100) NOT NULL,
  `pangkat_level` int NOT NULL,
  `pangkat_golongan` varchar(100) NOT NULL,
  `pangkat_opr` varchar(100) NOT NULL,
  `pangkat_tm` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `pangkat_status` varchar(50) NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pangkat`
--

INSERT INTO `pangkat` (`pangkat_id`, `pangkat_name`, `pangkat_level`, `pangkat_golongan`, `pangkat_opr`, `pangkat_tm`, `pangkat_status`) VALUES
(1, 'Lektor', 2, 'III B', 'admin', '2016-02-24 01:47:31', 'Active'),
(2, 'Asisten Ahli', 1, 'IIIA', 'admin', '2016-02-24 01:45:53', 'Active'),
(3, 'Lektor Kepala', 3, 'IIID', 'admin', '2016-02-24 01:47:05', 'Active'),
(4, 'Guru Besar', 4, 'IVA', 'admin', '2016-02-24 02:19:18', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `ppm`
--

CREATE TABLE `ppm` (
  `ppm_seqn` int NOT NULL,
  `ppm_id` varchar(60) NOT NULL,
  `ppm_project` varchar(150) NOT NULL,
  `ppm_jenis` varchar(50) NOT NULL,
  `ppm_ketua` varchar(100) NOT NULL,
  `ppm_ketua_code` int NOT NULL,
  `ppm_ketua_nidn` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `ppm_prodi` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `ppm_fakultas` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `ppm_keahlian` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `ppm_judul` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `ppm_analisituasi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `ppm_tinjauanpustaka` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `ppm_masalah` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `ppm_tujuan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `ppm_manfaat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `ppm_kerangka` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `ppm_strategis` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `ppm_keterkaitan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `ppm_metoda` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `ppm_luaran` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `ppm_evaluasi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `ppm_jadwal` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `ppm_daftarpustaka` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `ppm_uploadfile` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `ppm_status` int NOT NULL DEFAULT '1',
  `ppm_sk` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `ppm_nosk` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `ppm_tgl_penetapan` date DEFAULT NULL,
  `ppm_laporan` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `ppm_sts_laporan` int NOT NULL DEFAULT '1',
  `ppm_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ppm_opr` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ppm`
--

INSERT INTO `ppm` (`ppm_seqn`, `ppm_id`, `ppm_project`, `ppm_jenis`, `ppm_ketua`, `ppm_ketua_code`, `ppm_ketua_nidn`, `ppm_prodi`, `ppm_fakultas`, `ppm_keahlian`, `ppm_judul`, `ppm_analisituasi`, `ppm_tinjauanpustaka`, `ppm_masalah`, `ppm_tujuan`, `ppm_manfaat`, `ppm_kerangka`, `ppm_strategis`, `ppm_keterkaitan`, `ppm_metoda`, `ppm_luaran`, `ppm_evaluasi`, `ppm_jadwal`, `ppm_daftarpustaka`, `ppm_uploadfile`, `ppm_status`, `ppm_sk`, `ppm_nosk`, `ppm_tgl_penetapan`, `ppm_laporan`, `ppm_sts_laporan`, `ppm_timestamp`, `ppm_opr`) VALUES
(1, 'RG01', 'HBR22', 'Penelitian', 'Ir Rudy Gunawan,MT. ', 9, '0428066506', '6', '3', 'Sistem Kendali', 'Usulan Hibah Bersaikng Untuk Penelitian', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 3, '', '', NULL, '', 1, '2023-02-08 21:19:40', 'admin'),
(2, 'RGN02', 'PBPKM01', '0', ' Hardy Purnama Nurba,S.T., M.T. ', 15, '04280665', '6', '3', 'Elektro', 'Usulan Penngabdian masyarakat menegah ke bawah', 'Situasi mencekam', 'secara teori yang telah ditulis oran ini adalah Tinjauan Pustaka', 'Ini adalah pendefinisian Masalah yang akan di jelaskan dan dicari solusi praktisnya', 'Tujuna dari usulan ini, untuk membuat program atau membuat apa yang akan disumbangkan kepada para masyarkat', 'Rinci disini tentang manfaat hasil dari tujuan penelitian atau pengabdian yang diusulkan', 'Kerangka penelitian yang akan dilakukan', 'Strategi implementasi atau pelaksanaan di ceritakan disini', '', 'Metoda nya pa, apakah survey, prototype, pendampingan', 'Sebuatakn hasil dari penelitian ini, berupa barang, metode, pengetahuan dan lain2', 'Evaluasi', 'Jadwal Pelaksanaan', 'list daftar ustaka yag dipakai sebagai rujukan dalam penelitian atau pengabdian ini', 'doc_archives/Elearning_OOP2javaintro.15022023.022029.pdf;doc_archives/High Level Design.15022023.022754.docx', 7, '', '', NULL, '', 1, '2023-02-09 20:26:39', 'admin'),
(3, 'RGN03', 'PM2022', '0PKM', ' Ketut Abimanyu M,ST., MT ', 11, '04280665', '6', '3', 'Komputer', 'Percobaan ke 3', 'P', '', '', '', '', 'Kerangka usulan penelitian', '', '', '', '', '', '', '', '', 3, '', '', NULL, '', 1, '2023-02-09 20:37:19', 'admin'),
(4, 'TUT01', 'SBROLD', 'Penelitian', ' Hartuti Mistialustina,ST., MT ', 10, '0428066506', '6', '3', 'Antena dan Propagasi', 'Antena pangarahan Lansung', 'Antena ph amtema', '', '', '', '', '', '', '', '', '', '', '', '', 'doc_archives/body-icon-light-blue-clip-art.15022023.025214.png', 1, '', '', NULL, '', 1, '2023-02-14 19:52:14', 'admin'),
(5, 'AS29', 'PM2022', 'PKM', ' Nina Lestari,ST., MT ', 13, '0428066506', '6', '3', 'AI', 'Percobaan', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL, NULL, NULL, NULL, 1, '2023-02-20 23:00:11', 'admin'),
(6, 'SHB-22-001', 'HBR22', 'Penelitian', 'Ir Rudy Gunawan,MT. ', 9, '044444444', '6', '3', 'Sistem Informasi', 'Percobaan Aplikasi Neo-SIHIBER 2023', 'Silahkan isi data analisis', 'Begitu juga data tinjauan pustaka', '', '', '', '', '', '', '', '', '', '', '', 'doc_archives/M2 Metode Penelitian.21022023.162841.pdf', 7, NULL, NULL, NULL, NULL, 1, '2023-02-21 09:22:07', 'admin'),
(7, 'LP2023307', 'HBR22', 'Penelitian', 'Ir Rudy Gunawan,MT. ', 9, '0428066506', '6', '3', 'Komputer', 'Percobaan generate kode Usulan otomatis', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL, NULL, NULL, NULL, 1, '2023-02-26 02:00:30', 'rudyg');

-- --------------------------------------------------------

--
-- Table structure for table `ppm_doc`
--

CREATE TABLE `ppm_doc` (
  `doc_id` bigint NOT NULL,
  `doc_pmid` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `doc_deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `doc_tanggal` date DEFAULT NULL,
  `doc_category` varchar(100) DEFAULT NULL,
  `doc_link` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `doc_doc` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `doc_verify` int NOT NULL DEFAULT '0',
  `doc_opr` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `doc_tm` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ppm_doc`
--

INSERT INTO `ppm_doc` (`doc_id`, `doc_pmid`, `doc_deskripsi`, `doc_tanggal`, `doc_category`, `doc_link`, `doc_doc`, `doc_verify`, `doc_opr`, `doc_tm`) VALUES
(1, 'RGN02', ' Penetapan SK pengabdian no: 123/LPPM/II/2023 ', '2023-02-27', 'SK', 'https://www.youtube.com/watch?v=l7iZKTxI4OM', 'doc_archives/DeepLearningMotionDetection.27022023.161039.docx', 0, 'rudyg', '2023-02-26 23:45:07'),
(2, 'SHB-22-001', 'Test', '2023-02-27', 'SK', '', 'doc_archives/02_DBMS_RGN_ENGINE_DATABASE.27022023.203258.pdf', 0, 'rudyg', '2023-02-27 13:32:58'),
(3, 'SHB-22-001', 'Percobaan Laporan', '2023-03-03', 'RPT', '', 'doc_archives/modul-6-sistem-pakar.03032023.054309.pdf', 0, 'rudyg', '2023-03-02 22:43:09');

-- --------------------------------------------------------

--
-- Table structure for table `ppm_jenis`
--

CREATE TABLE `ppm_jenis` (
  `jenis_id` int NOT NULL,
  `jenis_ppm` varchar(50) NOT NULL,
  `jenis_desc` varchar(150) NOT NULL,
  `jenis_status` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ppm_jenis`
--

INSERT INTO `ppm_jenis` (`jenis_id`, `jenis_ppm`, `jenis_desc`, `jenis_status`) VALUES
(1, 'Penelitian', 'Riset', 1),
(2, 'PKM', 'Pengabdian Kepada Masrakat (PKM)', 1);

-- --------------------------------------------------------

--
-- Table structure for table `ppm_luaran`
--

CREATE TABLE `ppm_luaran` (
  `luaran_id` bigint NOT NULL,
  `luaran_pmid` varchar(60) NOT NULL,
  `luaran_deskripsi` text,
  `luaran_tanggal` date DEFAULT NULL,
  `luaran_category` varchar(100) DEFAULT 'Jurnal',
  `luaran_link` text,
  `luaran_doc` varchar(200) DEFAULT NULL,
  `luaran_verify` int NOT NULL DEFAULT '0',
  `luaran_opr` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `luaran_tm` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ppm_luaran`
--

INSERT INTO `ppm_luaran` (`luaran_id`, `luaran_pmid`, `luaran_deskripsi`, `luaran_tanggal`, `luaran_category`, `luaran_link`, `luaran_doc`, `luaran_verify`, `luaran_opr`, `luaran_tm`) VALUES
(1, 'RG01', 'Journal baru dikirim', '2023-02-26', 'Jurnal', 'https://www.youtube.com/watch?v=n6uIvEpxQ9o', 'doc_archives/modul-1-pengenalan-kecerdasan-buatan.26022023.203012.pdf;doc_archives/download_icon-241x300.26022023.210735.png', 1, 'rudyg', '2023-02-26 14:07:35');

-- --------------------------------------------------------

--
-- Table structure for table `ppm_member`
--

CREATE TABLE `ppm_member` (
  `member_seqn` bigint NOT NULL,
  `member_project` varchar(50) NOT NULL,
  `member_ppmid` varchar(50) NOT NULL,
  `member_number` int NOT NULL,
  `member_name` varchar(100) NOT NULL,
  `member_code` int NOT NULL,
  `member_ahli` text NOT NULL,
  `member_nidn` varchar(100) NOT NULL,
  `member_type` varchar(50) NOT NULL DEFAULT 'Dosen',
  `member_status` int NOT NULL DEFAULT '1',
  `member_tm` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `member_opr` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ppm_member`
--

INSERT INTO `ppm_member` (`member_seqn`, `member_project`, `member_ppmid`, `member_number`, `member_name`, `member_code`, `member_ahli`, `member_nidn`, `member_type`, `member_status`, `member_tm`, `member_opr`) VALUES
(1, 'HBR22', 'RG01', 1, ' Ivany Sarief,ST., MT ', 12, 'Telekomunikasi dan Energi terbarukan', '0409099001', 'Dosen', 1, '2023-02-11 18:01:10', 'admin'),
(2, 'HBR22', 'RG01', 2, ' Hartuti Mistialustina,ST., MT ', 10, 'Antena dan Propagasi', '0429818401', 'Dosen', 1, '2023-02-11 18:36:13', 'admin'),
(3, 'PBPKM01', 'RGN02', 1, ' Ketut Abimanyu M,ST., MT ', 11, 'Sistem Kendali\r\nKonversi Energi Terbarukan', '0409099001', 'Dosen', 1, '2023-02-12 03:31:34', 'admin'),
(4, 'PM2022', 'RGN03', 1, ' Kusmadi,ST., MT. ', 14, 'Telekomunication\r\nAntena Measurement', '0429992992', 'Dosen', 1, '2023-02-12 03:48:14', 'admin'),
(5, 'HBR22', 'SHB-22-001', 1, ' Kusmadi,ST., MT. ', 14, 'Teknik Telekoomunikasi', '041111111', 'Dosen', 1, '2023-02-21 09:26:07', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `ppm_mitra`
--

CREATE TABLE `ppm_mitra` (
  `mitra_id` int NOT NULL,
  `mitra_project` varchar(50) NOT NULL,
  `mitra_ppmid` varchar(60) NOT NULL,
  `mitra_name` varchar(200) NOT NULL,
  `mitra_ketua` varchar(100) NOT NULL,
  `mitra_alamat` varchar(200) NOT NULL,
  `mitra_kecamatan` varchar(200) NOT NULL,
  `mitra_kotakab` varchar(200) NOT NULL,
  `mitra_provinsi` varchar(200) NOT NULL,
  `mitra_status` int NOT NULL DEFAULT '1',
  `mitra_opr` varchar(100) NOT NULL,
  `mitra_tm` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ppm_mitra`
--

INSERT INTO `ppm_mitra` (`mitra_id`, `mitra_project`, `mitra_ppmid`, `mitra_name`, `mitra_ketua`, `mitra_alamat`, `mitra_kecamatan`, `mitra_kotakab`, `mitra_provinsi`, `mitra_status`, `mitra_opr`, `mitra_tm`) VALUES
(1, 'HBR22', 'RG01', 'PT. Mitra Rindu Pengabdian', 'Drs. Utay Suitay', 'JL. Kiara Payung ', 'Jatinangor', 'Sumedang', 'Jawa Barat', 1, 'admin', '2023-02-12 03:08:12'),
(2, 'PBPKM01', 'RGN02', 'PT. Anu Biasa Langganan', 'Neng Etty Gadis Jujur', 'Jl. Medelik 3 no 17', 'Antapani', 'Kota Bandung', 'Jawa Barat', 1, 'admin', '2023-02-12 03:20:39'),
(3, 'PBPKM01', 'RGN02', 'PT. Abang Jago Cicuit', 'PT. Nanang Bolenang', 'Jl, Jawara ', 'Batununggal', 'Bandung', 'Jawa Barat', 1, 'admin', '2023-02-12 04:14:33'),
(4, 'HBR22', 'SHB-22-001', 'PT Serba Ada', 'Prof. Canggih', 'Bandung', '', '', '', 1, 'admin', '2023-02-21 09:27:04');

-- --------------------------------------------------------

--
-- Table structure for table `ppm_review`
--

CREATE TABLE `ppm_review` (
  `review_id` int NOT NULL,
  `review_ppmcode` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `review_dosenid` int NOT NULL,
  `review_dosenname` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `review_notes` text NOT NULL,
  `review_result` int NOT NULL DEFAULT '1',
  `review_tm` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `review_nilai` decimal(5,2) NOT NULL DEFAULT '0.00',
  `review_status` int NOT NULL DEFAULT '1',
  `review_opr` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ppm_review`
--

INSERT INTO `ppm_review` (`review_id`, `review_ppmcode`, `review_dosenid`, `review_dosenname`, `review_notes`, `review_result`, `review_tm`, `review_nilai`, `review_status`, `review_opr`) VALUES
(1, 'RG01', 10, ' Hartuti Mistialustina,ST., MT ', 'Percobaan menulis Komentar untuk proposal, Ini proposal amazing sekali deh\r\ntertanda Rudy Gunawan, my favorit author', 1, '2023-02-13 14:59:16', '80.00', 1, 'admin'),
(2, 'RGN02', 10, ' Hartuti Mistialustina,ST., MT ', 'Ini Percobaan Content, tambah lagi komentarnya deh', 2, '2023-02-18 15:11:51', '70.00', 3, 'admin'),
(3, 'RGN02', 12, ' Ivany Sarief,ST., MT ', 'Komentar apakah sudah okay, resume kurang nampol', 1, '2023-02-18 15:15:37', '80.00', 3, 'admin'),
(4, 'RGN03', 9, 'Ir Rudy Gunawan,MT. ', 'Ini adalah proposal penelitian yang ditulis langsung. Beberapa kolom tidak lengkap ', 1, '2023-02-25 22:37:57', '60.00', 2, 'rudyg'),
(5, 'RGN03', 12, ' Ivany Sarief,ST., MT ', '', 1, '2023-02-17 22:12:23', '0.00', 1, 'admin'),
(6, 'RGN03', 10, ' Hartuti Mistialustina,ST., MT ', '', 1, '2023-02-17 22:52:13', '0.00', 1, 'admin'),
(7, 'SHB-22-001', 10, ' Hartuti Mistialustina,ST., MT ', 'Ini reviewan sudah oK saja lah', 2, '2023-02-26 09:01:45', '56.00', 3, 'rudyg'),
(8, 'SHB-22-001', 13, ' Nina Lestari,ST., MT ', 'Test', 3, '2023-02-26 09:02:00', '85.00', 3, 'rudyg'),
(9, 'SHB-22-001', 14, ' Kusmadi,ST., MT. ', '', 1, '2023-02-26 09:02:39', '0.00', 3, 'admin'),
(10, 'RG01', 15, ' Hardy Purnama Nurba,S.T., M.T. ', '', 1, '2023-02-25 22:55:26', '0.00', 1, 'rudyg'),
(11, 'TUT01', 9, 'Ir Rudy Gunawan,MT. ', '', 1, '2023-02-25 22:57:51', '0.00', 1, 'rudyg'),
(12, 'RGN02', 9, 'Ir Rudy Gunawan,MT. ', '', 1, '2023-02-25 22:58:53', '0.00', 1, 'rudyg');

-- --------------------------------------------------------

--
-- Table structure for table `project`
--

CREATE TABLE `project` (
  `project_id` bigint NOT NULL,
  `project_code` varchar(50) NOT NULL,
  `project_title` varchar(100) NOT NULL,
  `project_clientid` int NOT NULL,
  `project_codeclient` varchar(50) NOT NULL,
  `project_description` text NOT NULL,
  `project_jenis` varchar(50) NOT NULL,
  `project_startdate` date NOT NULL,
  `project_enddate` date NOT NULL,
  `project_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `project_status` varchar(50) NOT NULL DEFAULT 'Open',
  `project_priority` int NOT NULL DEFAULT '5',
  `project_estimate_value` decimal(13,0) NOT NULL,
  `project_opr` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `project`
--

INSERT INTO `project` (`project_id`, `project_code`, `project_title`, `project_clientid`, `project_codeclient`, `project_description`, `project_jenis`, `project_startdate`, `project_enddate`, `project_timestamp`, `project_status`, `project_priority`, `project_estimate_value`, `project_opr`) VALUES
(1, 'HBR22', 'SIHIBER 2022', 1, 'DEPBUB', 'Penelitian Hibah Bersaing 2022', 'Penelitian', '2022-07-13', '2022-10-12', '2023-01-25 22:41:33', '1', 3, '100000000', 'rudyg'),
(4, 'PM2022', 'PKM 2022', 1, 'DEPBUB', 'Pengabdian Masyarakat UMKM 2', 'PKM', '2021-03-03', '2022-02-01', '2023-02-07 15:14:07', '1', 5, '75000000', 'admin'),
(5, 'PBPKM01', 'Pengadian Baru', 1, 'DEPBUB', 'Baru', 'PKM', '2021-03-03', '2022-08-05', '2023-02-08 22:36:59', '1', 5, '8000000', 'admin'),
(6, 'SBROLD', 'SIHIBER LAMA', 1, 'DEPBUB', 'Pengertian singkat', 'Penelitian', '2023-02-09', '2023-12-28', '2023-02-09 07:15:47', '1', 5, '7500000', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `role_id` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `role_deskripsi` varchar(100) NOT NULL,
  `role_status` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`role_id`, `role_deskripsi`, `role_status`) VALUES
('admin', 'Rule akses sebagai administrator aplikasi', 1),
('Dosen', 'Rule akses sebagai dosen', 1),
('Operator', 'Role akses sebagai operator', 1),
('Viewer', 'Role masuk sebagai viewer', 1);

-- --------------------------------------------------------

--
-- Table structure for table `strata_studi`
--

CREATE TABLE `strata_studi` (
  `jenjang_id` int NOT NULL,
  `jenjang_code` varchar(100) NOT NULL,
  `jenjang_desc` varchar(150) NOT NULL,
  `jenjang_opr` varchar(100) NOT NULL,
  `jenjang_status` varchar(25) NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `strata_studi`
--

INSERT INTO `strata_studi` (`jenjang_id`, `jenjang_code`, `jenjang_desc`, `jenjang_opr`, `jenjang_status`) VALUES
(1, 'S1', 'Program Sarjana', 'admin', 'Active'),
(2, 'S2', 'Program Magister', 'admin', 'Active'),
(3, 'S3', 'Program Doktor', 'admin', 'Active'),
(4, 'D3', 'Vokasi Diploma D3', 'admin', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `stru_fakultas`
--

CREATE TABLE `stru_fakultas` (
  `fakultas_id` int NOT NULL,
  `fakultas_uni_id` varchar(12) CHARACTER SET hp8 COLLATE hp8_english_ci NOT NULL,
  `fakultas_name` varchar(150) NOT NULL,
  `fakultas_desc` text NOT NULL,
  `fakultas_dekan` int NOT NULL,
  `fakultas_wadekan` int NOT NULL,
  `fakultas_kop_surat` varchar(100) NOT NULL,
  `fakultas_tm` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `fakultas_opr` varchar(100) NOT NULL,
  `fakultas_status` varchar(50) NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `stru_fakultas`
--

INSERT INTO `stru_fakultas` (`fakultas_id`, `fakultas_uni_id`, `fakultas_name`, `fakultas_desc`, `fakultas_dekan`, `fakultas_wadekan`, `fakultas_kop_surat`, `fakultas_tm`, `fakultas_opr`, `fakultas_status`) VALUES
(3, 'USBYPKP', 'Fakultas Teknik', 'fakutas Teknik USB YPKP', 15, 11, 'logo/Bell_sepeda20230131084131.jpeg', '2023-01-20 22:25:32', 'admin', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `stru_prodi`
--

CREATE TABLE `stru_prodi` (
  `prodi_id` int NOT NULL,
  `prodi_fakultas` int NOT NULL,
  `prodi_name` varchar(150) NOT NULL,
  `prodi_desc` text NOT NULL,
  `prodi_jenjang` varchar(100) NOT NULL,
  `prodi_ketua` int NOT NULL,
  `prodi_sekretaris` int NOT NULL,
  `prodi_format_surat` varchar(100) NOT NULL,
  `prodi_kop_surat` varchar(150) NOT NULL,
  `prodi_notes` varchar(100) NOT NULL,
  `prodi_tm` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `prodi_opr` varchar(100) NOT NULL,
  `prodi_status` varchar(50) NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `stru_prodi`
--

INSERT INTO `stru_prodi` (`prodi_id`, `prodi_fakultas`, `prodi_name`, `prodi_desc`, `prodi_jenjang`, `prodi_ketua`, `prodi_sekretaris`, `prodi_format_surat`, `prodi_kop_surat`, `prodi_notes`, `prodi_tm`, `prodi_opr`, `prodi_status`) VALUES
(6, 3, 'Elektro', 'Eletronika & Komputer', 'S1', 12, 9, '$number/S1-EL/$bulan/$tahun', 'logo/test420230131051114.png', '', '2023-01-30 22:11:14', 'admin', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `universitas`
--

CREATE TABLE `universitas` (
  `uni_id` varchar(12) CHARACTER SET hp8 COLLATE hp8_english_ci NOT NULL,
  `uni_name` varchar(100) NOT NULL,
  `uni_status` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `universitas`
--

INSERT INTO `universitas` (`uni_id`, `uni_name`, `uni_status`) VALUES
('SBI', 'Sangga Buana Institut', 1),
('USBYPKP', 'Universitas Sangga Buana', 1);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_num` int NOT NULL,
  `userid` varchar(100) NOT NULL,
  `user_source` varchar(100) NOT NULL,
  `user_source_id` int NOT NULL,
  `user_prodi` int NOT NULL,
  `user_password` varchar(100) NOT NULL,
  `user_group` varchar(50) NOT NULL,
  `user_type` varchar(50) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_opr` varchar(50) NOT NULL,
  `user_tm` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `user_status` varchar(10) NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_num`, `userid`, `user_source`, `user_source_id`, `user_prodi`, `user_password`, `user_group`, `user_type`, `user_name`, `user_opr`, `user_tm`, `user_status`) VALUES
(1, 'admin', 'system', 0, 0, 'CHANGE_ME_PASSWORD', 'Admin', 'admin', 'System Admin', 'vivi', '2018-11-08 03:46:23', 'Active'),
(2, 'user', 'system', 0, 0, 'CHANGE_ME_PASSWORD_HASH', 'User', 'User', 'User default', 'admin', '2016-01-13 10:33:00', 'Active'),
(14, 'rudyg', 'dosen', 9, 6, 'CHANGE_ME_PASSWORD_HASH', 'Dosen', 'Dosen', 'Rudy Gunawan', 'admin', '2018-01-28 06:49:55', 'Active'),
(15, 'hartuti', 'dosen', 10, 6, 'CHANGE_ME_PASSWORD_HASH', 'Dosen', 'Dosen', 'Hartuti Mistialustina', 'admin', '2022-01-04 21:11:26', 'Active'),
(16, 'ketut', 'dosen', 11, 6, 'CHANGE_ME_PASSWORD_HASH', 'Dosen', 'Dosen', 'Ketut Abimanyu M', 'vivi', '2018-12-11 02:51:36', 'Active'),
(17, 'ivany', 'dosen', 12, 6, 'CHANGE_ME_PASSWORD_HASH', 'Dosen', 'Dosen', 'Ivany Sarief', 'admin', '2018-02-06 04:33:07', 'Active'),
(18, 'nina', 'dosen', 13, 6, 'CHANGE_ME_PASSWORD_HASH', 'Dosen', 'Dosen', 'Nina Lestari', 'admin', '2018-01-29 02:28:18', 'Active'),
(19, 'kusmadi', 'dosen', 14, 6, 'CHANGE_ME_PASSWORD_HASH', 'Dosen', 'Dosen', 'Kusmadi', 'kusmadi', '2018-01-29 03:55:54', 'Active'),
(20, 'vivi', 'system', 0, 6, 'CHANGE_ME_PASSWORD_HASH', 'Admin', 'admin', 'Vivi', 'admin', '2021-07-28 02:56:13', 'Active'),
(21, 'hardi', 'dosen', 15, 6, 'CHANGE_ME_PASSWORD_HASH', 'Dosen', 'Dosen', 'Hardi Purnama Nurba', 'hardi', '2019-02-06 10:06:35', 'Active'),
(22, 'terminal1', '', 0, 6, 'CHANGE_ME_PASSWORD_HASH', 'Viewer', 'Viewer', 'Terminal1', 'admin', '2019-02-20 05:52:25', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `user_role`
--

CREATE TABLE `user_role` (
  `user_role_seqn` int NOT NULL,
  `user_role_id` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `user_role_type` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `user_role_status` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_role`
--

INSERT INTO `user_role` (`user_role_seqn`, `user_role_id`, `user_role_type`, `user_role_status`) VALUES
(1, 'admin', 'admin', 1),
(2, 'rudyg', 'Dosen', 1),
(3, 'rudyg', 'admin', 1),
(4, 'kusmadi', 'Dosen', 1),
(5, 'hartuti', 'Dosen', 1),
(6, 'nina', 'Dosen', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `agama`
--
ALTER TABLE `agama`
  ADD PRIMARY KEY (`religion_id`);

--
-- Indexes for table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`client_id`),
  ADD UNIQUE KEY `client_code` (`client_code`);

--
-- Indexes for table `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`dosen_id`),
  ADD KEY `dosen_prodi` (`dosen_prodi`);

--
-- Indexes for table `gender`
--
ALTER TABLE `gender`
  ADD PRIMARY KEY (`sex_id`);

--
-- Indexes for table `info_app`
--
ALTER TABLE `info_app`
  ADD PRIMARY KEY (`app_id`);

--
-- Indexes for table `info_company`
--
ALTER TABLE `info_company`
  ADD PRIMARY KEY (`company_id`);

--
-- Indexes for table `jenjang_studi`
--
ALTER TABLE `jenjang_studi`
  ADD PRIMARY KEY (`jenjang_id`),
  ADD UNIQUE KEY `jenjang_code` (`jenjang_code`);

--
-- Indexes for table `module`
--
ALTER TABLE `module`
  ADD PRIMARY KEY (`module_id`),
  ADD UNIQUE KEY `module_code` (`module_code`);

--
-- Indexes for table `module_access`
--
ALTER TABLE `module_access`
  ADD PRIMARY KEY (`access_id`),
  ADD KEY `access_module` (`access_module`);

--
-- Indexes for table `pangkat`
--
ALTER TABLE `pangkat`
  ADD PRIMARY KEY (`pangkat_id`);

--
-- Indexes for table `ppm`
--
ALTER TABLE `ppm`
  ADD PRIMARY KEY (`ppm_seqn`),
  ADD UNIQUE KEY `ppm_id` (`ppm_id`),
  ADD KEY `ppm_project` (`ppm_project`);

--
-- Indexes for table `ppm_doc`
--
ALTER TABLE `ppm_doc`
  ADD PRIMARY KEY (`doc_id`),
  ADD KEY `luaran_pmid` (`doc_pmid`);

--
-- Indexes for table `ppm_jenis`
--
ALTER TABLE `ppm_jenis`
  ADD PRIMARY KEY (`jenis_id`);

--
-- Indexes for table `ppm_luaran`
--
ALTER TABLE `ppm_luaran`
  ADD PRIMARY KEY (`luaran_id`),
  ADD KEY `luaran_pmid` (`luaran_pmid`);

--
-- Indexes for table `ppm_member`
--
ALTER TABLE `ppm_member`
  ADD PRIMARY KEY (`member_seqn`),
  ADD KEY `member_project` (`member_project`),
  ADD KEY `member_ppmid` (`member_ppmid`);

--
-- Indexes for table `ppm_mitra`
--
ALTER TABLE `ppm_mitra`
  ADD PRIMARY KEY (`mitra_id`),
  ADD KEY `mitra_project` (`mitra_project`),
  ADD KEY `mitra_ppmid` (`mitra_ppmid`);

--
-- Indexes for table `ppm_review`
--
ALTER TABLE `ppm_review`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `review_ppmcode` (`review_ppmcode`),
  ADD KEY `review_dosenid` (`review_dosenid`);

--
-- Indexes for table `project`
--
ALTER TABLE `project`
  ADD PRIMARY KEY (`project_id`),
  ADD UNIQUE KEY `project_code` (`project_code`),
  ADD KEY `project_codeclient` (`project_codeclient`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `strata_studi`
--
ALTER TABLE `strata_studi`
  ADD PRIMARY KEY (`jenjang_id`),
  ADD UNIQUE KEY `jenjang_code` (`jenjang_code`);

--
-- Indexes for table `stru_fakultas`
--
ALTER TABLE `stru_fakultas`
  ADD PRIMARY KEY (`fakultas_id`),
  ADD KEY `fakultas_uni_id` (`fakultas_uni_id`);

--
-- Indexes for table `stru_prodi`
--
ALTER TABLE `stru_prodi`
  ADD PRIMARY KEY (`prodi_id`),
  ADD KEY `prodi_fakultas` (`prodi_fakultas`);

--
-- Indexes for table `universitas`
--
ALTER TABLE `universitas`
  ADD PRIMARY KEY (`uni_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_num`),
  ADD UNIQUE KEY `userid` (`userid`),
  ADD KEY `user_type` (`user_type`),
  ADD KEY `user_group` (`user_group`);

--
-- Indexes for table `user_role`
--
ALTER TABLE `user_role`
  ADD PRIMARY KEY (`user_role_seqn`),
  ADD KEY `user_role_id` (`user_role_id`),
  ADD KEY `user_role_type` (`user_role_type`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `agama`
--
ALTER TABLE `agama`
  MODIFY `religion_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `client`
--
ALTER TABLE `client`
  MODIFY `client_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `dosen`
--
ALTER TABLE `dosen`
  MODIFY `dosen_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `gender`
--
ALTER TABLE `gender`
  MODIFY `sex_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `info_app`
--
ALTER TABLE `info_app`
  MODIFY `app_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `info_company`
--
ALTER TABLE `info_company`
  MODIFY `company_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jenjang_studi`
--
ALTER TABLE `jenjang_studi`
  MODIFY `jenjang_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `module`
--
ALTER TABLE `module`
  MODIFY `module_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `module_access`
--
ALTER TABLE `module_access`
  MODIFY `access_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pangkat`
--
ALTER TABLE `pangkat`
  MODIFY `pangkat_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ppm`
--
ALTER TABLE `ppm`
  MODIFY `ppm_seqn` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `ppm_doc`
--
ALTER TABLE `ppm_doc`
  MODIFY `doc_id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `ppm_jenis`
--
ALTER TABLE `ppm_jenis`
  MODIFY `jenis_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ppm_luaran`
--
ALTER TABLE `ppm_luaran`
  MODIFY `luaran_id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ppm_member`
--
ALTER TABLE `ppm_member`
  MODIFY `member_seqn` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ppm_mitra`
--
ALTER TABLE `ppm_mitra`
  MODIFY `mitra_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ppm_review`
--
ALTER TABLE `ppm_review`
  MODIFY `review_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `project`
--
ALTER TABLE `project`
  MODIFY `project_id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `strata_studi`
--
ALTER TABLE `strata_studi`
  MODIFY `jenjang_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `stru_fakultas`
--
ALTER TABLE `stru_fakultas`
  MODIFY `fakultas_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `stru_prodi`
--
ALTER TABLE `stru_prodi`
  MODIFY `prodi_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_num` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `user_role`
--
ALTER TABLE `user_role`
  MODIFY `user_role_seqn` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dosen`
--
ALTER TABLE `dosen`
  ADD CONSTRAINT `dosen_ibfk_1` FOREIGN KEY (`dosen_prodi`) REFERENCES `stru_prodi` (`prodi_id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `ppm_luaran`
--
ALTER TABLE `ppm_luaran`
  ADD CONSTRAINT `ppm_luaran_ibfk_1` FOREIGN KEY (`luaran_pmid`) REFERENCES `ppm` (`ppm_id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `ppm_review`
--
ALTER TABLE `ppm_review`
  ADD CONSTRAINT `ppm_review_ibfk_1` FOREIGN KEY (`review_ppmcode`) REFERENCES `ppm` (`ppm_id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `ppm_review_ibfk_2` FOREIGN KEY (`review_dosenid`) REFERENCES `dosen` (`dosen_id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `project`
--
ALTER TABLE `project`
  ADD CONSTRAINT `project_ibfk_1` FOREIGN KEY (`project_codeclient`) REFERENCES `client` (`client_code`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `stru_fakultas`
--
ALTER TABLE `stru_fakultas`
  ADD CONSTRAINT `stru_fakultas_ibfk_1` FOREIGN KEY (`fakultas_uni_id`) REFERENCES `universitas` (`uni_id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `stru_prodi`
--
ALTER TABLE `stru_prodi`
  ADD CONSTRAINT `fakultasID` FOREIGN KEY (`prodi_fakultas`) REFERENCES `stru_fakultas` (`fakultas_id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `user_role`
--
ALTER TABLE `user_role`
  ADD CONSTRAINT `user_role_ibfk_1` FOREIGN KEY (`user_role_type`) REFERENCES `role` (`role_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `user_role_ibfk_2` FOREIGN KEY (`user_role_id`) REFERENCES `user` (`userid`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
