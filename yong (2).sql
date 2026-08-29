-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 29, 2026 at 08:32 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `yong`
--

-- --------------------------------------------------------

--
-- Table structure for table `buy`
--

CREATE TABLE `buy` (
  `Buy_ID` int(8) NOT NULL,
  `Pro_name` varchar(50) NOT NULL,
  `Pro_price` int(5) NOT NULL,
  `Date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `Unit` varchar(20) NOT NULL,
  `Create_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `QTY` int(5) NOT NULL,
  `Em_ID` int(8) NOT NULL,
  `Pro_ID` int(11) NOT NULL,
  `Pro_Type_ID` int(8) NOT NULL,
  `image` varchar(50) NOT NULL,
  `Sup_ID` int(8) NOT NULL,
  `Total_price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buy`
--

INSERT INTO `buy` (`Buy_ID`, `Pro_name`, `Pro_price`, `Date`, `Unit`, `Create_at`, `QTY`, `Em_ID`, `Pro_ID`, `Pro_Type_ID`, `image`, `Sup_ID`, `Total_price`) VALUES
(8, 'ເພຣດທິດ ເອັກຊິວ ສີ ດິບຟໍເຣດ SCG', 46000, '2026-08-20 06:41:44', 'ແຜ່ນ', '2026-08-20 06:41:44', 1000, 0, 1, 0, '1787208104_WhatsApp Image 2025-08-27 at 15.51.18_b', 13, 46000000),
(9, 'Excella Grace ສີ ເບີກັນດີ້', 57960, '2026-08-20 06:36:38', 'ແຜ່ນ', '2026-08-20 06:36:38', 10000, 0, 25, 0, '1787207798_WhatsApp Image 2025-08-27 at 15.51.18_b', 13, 579600000),
(10, 'ເພຣດທິກ ເອັກຊິວ ສີ ຊ໋ອກໂກ້ ບລາວ SCG', 24000, '2026-08-28 09:24:06', 'ແຜ່ນ', '2026-08-28 09:24:06', 5760, 0, 7, 0, '1781274121_6a2c1609555f0.webp', 13, 138240000);

-- --------------------------------------------------------

--
-- Table structure for table `buydetail`
--

CREATE TABLE `buydetail` (
  `BuyDetail_ID` int(8) NOT NULL,
  `QTY` int(10) NOT NULL,
  `UnitPrice` int(10) NOT NULL,
  `Total_Price` int(10) NOT NULL,
  `Buy_D_Date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `Buy_ID` int(8) NOT NULL,
  `Cus_ID` int(8) NOT NULL,
  `Em_ID` int(8) NOT NULL,
  `Sales_ID` int(8) NOT NULL,
  `Image` varchar(50) NOT NULL,
  `Pro_ID` int(8) NOT NULL,
  `Sup_ID` int(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `Cus_ID` int(8) NOT NULL,
  `Full_name` varchar(50) NOT NULL,
  `Number` varchar(15) NOT NULL,
  `Address` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`Cus_ID`, `Full_name`, `Number`, `Address`) VALUES
(1, 'ທ້າວ ໄຊສຸລລິສັກ ແດນຈຳປາ', '020 99999998', 'ດອນນົກຂຸ້ມ'),
(2, 'ນາງສົມດີ ພີມມະສອນ', '020 99999992', 'ນາເງິນ'),
(3, 'ນາງ ນະພັດສອນ', '020 99999991', 'ດົງກະລຶມ8'),
(5, 'ທ້າວ ຈີມມີ້ ໄຊຍະວົງ', '020 999999993', 'ສະພານທອງ'),
(6, 'ທ້າວ ພະນຸພັນ ໄຊຍະວົງ', '9000000000000', 'ສະພານທອງ'),
(12, 'ສົມປະສົງ', '020 55664433', 'ໂພນປ່າເປົ້າ'),
(13, 'ນາງ ຄຳປານ', '020 5566990ສ', 'ດອນນົກຂຸ້ມ');

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `Em_ID` int(8) NOT NULL,
  `Full_name` varchar(50) NOT NULL,
  `Number` varchar(15) NOT NULL,
  `Address` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`Em_ID`, `Full_name`, `Number`, `Address`, `password`, `email`) VALUES
(9, 'EM-01 ເຈ', '020 99999999', 'ໂພນປ່າເປົ້າ', '9999', 'jay@gmail.com'),
(10, 'EM-02 ແອນ', '020 99999999', 'ສະພານທອງ', '9999', 'ann@gmail.com'),
(11, 'EM-03 ບຸນ', '020 56567878', 'ນາເງິນ', '9999', 'boun@gmail.com'),
(12, 'EM-04 ຄຳ', '020 99999999', 'ສະພານທອງ', '9999', 'kham@gmail.com'),
(13, 'EM-05 ສີ', '020 56567878', 'ໂພນປ່າເປົ້າ', '9999', 'si@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `Pro_ID` int(11) NOT NULL,
  `Pro_name` varchar(50) DEFAULT NULL,
  `QTY` int(11) DEFAULT NULL,
  `Pro_price` int(50) DEFAULT NULL,
  `Unit` varchar(50) NOT NULL,
  `Create_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `price_sales` int(10) DEFAULT NULL,
  `price_buy` int(10) DEFAULT NULL,
  `image` varchar(50) NOT NULL,
  `Pro_type_ID` int(10) NOT NULL,
  `Total_Price` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`Pro_ID`, `Pro_name`, `QTY`, `Pro_price`, `Unit`, `Create_at`, `price_sales`, `price_buy`, `image`, `Pro_type_ID`, `Total_Price`) VALUES
(1, 'ເພຣດທິດ ເອັກຊິວ ສີ ດິບຟໍເຣດ SCG', 31996, 0, 'ແຜ່ນ', '2026-08-20 06:29:09', 49000, 46000, '1781272418_6a2c0f62b851b.jpg', 16, 505816000),
(2, 'ເພຣດທິດ ເອັກຊິວ ສີ ໄອວໍ່ຮີ ເກຣ SCG', 999, 0, 'ແຜ່ນ', '2026-07-26 04:28:30', 27000, 20000, '1781272615_6a2c102752fcc.jpg', 16, 19980000),
(3, 'ເພຣດທິດ ເອັກຊິວ ສີ ຮາໂມນິເຄ SCG', 880, 0, 'ແຜ່ນ', '2026-08-20 06:28:06', 27000, 20000, '1781272709_6a2c1085b1bdf.jpg', 16, 15600000),
(4, 'ເພຣດທິດ ເອັກຊິວ ສີ ດາກເກຣ SCG', 6757, 0, 'ແຜ່ນ', '2026-08-20 06:13:41', 27000, 20000, '1781272839_6a2c1107d8384.webp', 16, 19940000),
(5, 'ເພຣດທິດ ເອັກຊິວ ສີ ຄລາວດີ້ ເກຣ SCG', 996, 0, 'ແຜ່ນ', '2026-07-26 04:27:50', 27000, 20000, '1781273306_6a2c12da29ed0.webp', 16, 19920000),
(6, 'ເພຣດທິດ ເອັກຊິວ ສີ ມິດໄນ ບຣູ SCG', 998, 0, 'ແຜ່ນ', '2026-07-26 04:27:36', 27000, 20000, '1781273438_6a2c135ed7e26.webp', 16, 19960000),
(7, 'ເພຣດທິກ ເອັກຊິວ ສີ ຊ໋ອກໂກ້ ບລາວ SCG', 12516, 0, 'ແຜ່ນ', '2026-08-28 09:24:06', 27000, 24000, '1781274121_6a2c1609555f0.webp', 16, 162144000),
(8, 'ເພຣດທິດ ສີ ມິດໄນ ເກຣ SCG', 994, 0, 'ແຜ່ນ', '2026-07-26 04:27:24', 22770, 18000, '1781274847_6a2c18df30e77.jpg', 16, 17892000),
(9, 'ເພຣດທິດ ສີ  ໂກເເດັນ ບລາວ SCG', 991, 0, 'ແຜ່ນ', '2026-07-26 04:27:05', 22770, 18000, '1781274940_6a2c193c6ae60.jpg', 16, 17838000),
(10, 'ເພຣດທິດ ສີ ຄລາສິກ ເກຣ SCG', 992, 0, 'ແຜ່ນ', '2026-07-26 04:26:38', 22770, 18000, '1781275146_6a2c1a0a424b7.jpg', 16, 17856000),
(11, 'ຊີແພັກ ໂມເນຍ ກາຊ້າງ ສີ ເທົາປີກນົກນາງນວນ SCG', 1983, 0, 'ແຜ່ນ', '2026-07-10 09:38:32', 13110, 8500, '1781275508_6a2c1b749ded1.webp', 15, 16872500),
(12, 'ຊີແພັກ ໂມເນຍ ກາຊ້າງ ສີ ນ້ຳຕານໂອ໊ກແດງ SCG', 1978, 0, 'ແຜ່ນ', '2026-07-10 09:38:32', 13110, 8500, '1781275586_6a2c1bc2e557a.webp', 15, 17000000),
(13, 'ຊີແພັກ ໂມເນຍ ກາຊ້າງ ສີ ແດງກຸຫລາບ SCG', 1998, 0, 'ແຜ່ນ', '2026-07-10 09:38:32', 13110, 8500, '1781316700_6a2cbc5c481ab.jpg', 15, 17000000),
(14, 'ຊີແພັກ ໂມເນຍ ກາຊ້າງ ສີ ເທົາແທນທະລຳ SCG', 1998, 0, 'ແຜ່ນ', '2026-07-10 09:38:32', 15870, 10000, '1781316780_6a2cbcac26f2c.jpg', 15, 20000000),
(15, 'ຊີແພັກ ໂມເນຍ ກາຊ້າງ ສີ ເເງິນໄທທານຽມ SCG', 1998, 0, 'ແຜ່ນ', '2026-07-10 09:38:32', 15870, 10000, '1781316908_6a2cbd2ce4719.jpg', 15, 20000000),
(16, 'ຊີແພັກ ໂມເນຍ ກາຊ້າງ ສີ ປະກາຍຕະວັນ SCG', 1998, 0, 'ແຜ່ນ', '2026-07-10 09:38:32', 15800, 11000, '1781317031_6a2cbda748d50.jpg', 15, 22000000),
(17, 'ຊີແພັກ ໂມເນຍ ກາຊ້າງ ສີ ປະກາຍທອງ SCG', 1999, 0, 'ແຜ່ນ', '2026-07-01 14:25:13', 15800, 11000, '1781317121_6a2cbe0125a2a.jpg', 15, 22000000),
(18, 'ຊີແພັກ ໂມເນຍ ກາຊ້າງ ສີ ນ້ຳເງິນຮຸ່ງເຮຶອງ SCG', 1998, 0, 'ແຜ່ນ', '2026-07-10 09:38:32', 15180, 12000, '1781317664_6a2cc0203f0fc.jpg', 15, 24000000),
(19, 'ຊີແພັກ ໂມເນຍກາຊ້າງ ລຸ້ນສະມູດຄລູ ສີ ຄລາສສິກບລູ SCG', 14999, 0, '-', '2026-07-01 14:25:13', 17250, 13500, '1781317842_6a2cc0d2a5ec8.png', 15, 202500000),
(20, 'ຊີແພັກ ໂມເນຍກາຊ້າງ ລຸ້ນສະມູດຄລູ ສີ ຊາໂດເກຣ SCG', 1499, 0, 'ແຜ່ນ', '2026-07-01 14:25:13', 17250, 13500, '1781317946_6a2cc13aa84a4.png', 15, 20250000),
(21, 'ຊີແພັກ ໂມເນຍກາຊ້າງ ລຸ້ນສະມູດຄລູ ສີ ຄລູເກຣ SCG', 1499, 0, 'ແຜ່ນ', '2026-07-10 09:38:32', 17250, 13500, '1781318127_6a2cc1efea9a9.jpg', 15, 20263500),
(22, 'ຊີແພັກ ໂມເນຍກາຊ້າງ ລຸ້ນສະມູດຄລູ ສີ ແກນິດ ບລາວ SCG', 18360, 0, 'ແຜ່ນ', '2026-08-17 04:45:14', 340000, 30000, '1781318271_6a2cc27f04018.webp', 15, 77760000),
(23, 'ຊີແພັກ ໂມເນຍກາຊ້າງ ລຸ້ນສະມູດຄລູ ສີ ອາຄວາບລູ SCG', 1499, 0, 'ແຜ່ນ', '2026-07-01 14:25:13', 17251, 13500, '1781318344_6a2cc2c87614b.webp', 15, 20250000),
(24, 'Excella Grace ສີ ເນວີ້ບລູ', 100578, 50000, 'ແຜ່ນ', '2026-08-20 05:53:38', 0, 65000, '1786940692_6a828d143e257.jpg', 30, 2147483647),
(25, 'Excella Grace ສີ ເບີກັນດີ້', 12499, 0, 'ແຜ່ນ', '2026-08-20 06:29:37', 61410, 57960, '1781318740_6a2cc454f2a4a.jpg', 30, 144842040),
(26, 'Excella Grace ສີ ອັອບຊິດຽນເກຣ', 42497, 0, 'ແຜ່ນ', '2026-08-20 06:19:13', 60000, 50000, '1781318942_6a2cc51ec3825.jpg', 30, 2124850000),
(27, 'Excella Modern ສີ ອັອບຊີດຽນເກຣ', 2498, 0, 'ແຜ່ນ', '2026-07-31 08:53:26', 61410, 57960, '1781319030_6a2cc57654c57.jpg', 30, 144784080),
(28, 'Excella Grace ສີ ໄອອອນນິກ', 2498, 0, 'ແຜ່ນ', '2026-07-31 08:53:18', 61410, 57960, '1781320528_6a2ccb5007cd8.jpg', 30, 144784080),
(29, 'Excella Modern ສີ ແພັດຕິນຳ', 2495, 0, 'ແຜ່ນ', '2026-08-20 06:18:33', 61410, 57960, '1781320590_6a2ccb8e9ca35.jpg', 30, 144610200),
(30, 'Excella Modern ສີ ໂຄໂຄ່ບລາວ', 2495, 0, 'ແຜ່ນ', '2026-07-31 08:53:08', 61410, 57960, '1781320670_6a2ccbde71cb2.jpg', 30, 144610200),
(31, 'ກະເບື້ອງ ລອນຄູ່ ສີ ເທົາສີລາ 50x120cm 5.5m SCG', 91164, 0, 'ແຜ່ນ', '2026-08-20 05:49:48', 52000, 47000, '1781320979_6a2ccd132fd17.jpg', 14, 2147483647),
(32, 'ກະເບື້ອງລອນຄູ່ ສີເປືອກມັງຄຸດ 50x120cm 5.5m SCG', 13712, 0, 'ແຜ່ນ', '2026-08-20 05:40:19', 52000, 50000, '1781321143_6a2ccdb7a26b6.jpg', 14, 1085600000),
(33, 'ກະເບື້ອງລອນຄູ່ ສີແດງ 50x120cm 5.5m SCG', 2486, 0, 'ແຜ່ນ', '2026-08-13 06:54:19', 52000, 49000, '1781321240_6a2cce1868c5c.jpg', 14, 146755000),
(34, 'ກະເບື້ອງ ໂປຣລອນ ສີນ້ຳເງິນເຣຶອງຣອງ 49.2 x 120 x SCG', 1000, 0, 'ແຜ່ນ', '2026-08-17 04:11:06', 49000, 46000, '1781323132_6a2cd57c0fb99.jpg', 14, 46000000),
(35, 'ກະເບື້ອງ ໂປຣລອນ ສີ ເທົາສີລາ 49.2 x 120 x 5m  SCG', 5765, 0, 'ແຜ່ນ', '2026-08-17 03:45:21', 49000, 46000, '1781323324_6a2cd63c920ee.webp', 14, 460000),
(36, 'ກະເບື້ອງ ໂປຣລອນ ສີ ແດງ  49.2 x 120 x 5m SCG', 2458, 0, 'ແຜ່ນ', '2026-08-12 11:21:13', 49000, 46000, '1781324078_6a2cd92e63b87.jpg', 14, 137816000),
(37, 'ກະເບື້ອງ ໂປຣລອນ ສີເປຶອກມັງຄຸດ  49.2 x 120 x 5m SCG', 7983, 0, 'ແຜ່ນ', '2026-08-20 06:02:42', 49000, 46000, '1781324214_6a2cd9b644bf1.jpg', 14, 253000000),
(40, 'ກະເບື້ອງລອນຄູ່ ສີນ້ຳເງິນເຣຶອງຣອງ 50x120cm 5.5m SCG', 500, 0, 'ແຜ່ນ', '2026-08-12 16:36:56', 52000, 48000, '1785487282_6a6c5fb2cf074.jpg', 14, 24000000);

-- --------------------------------------------------------

--
-- Table structure for table `product_type`
--

CREATE TABLE `product_type` (
  `Pro_type_ID` int(10) NOT NULL,
  `Pro_type_name` varchar(50) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_type`
--

INSERT INTO `product_type` (`Pro_type_ID`, `Pro_type_name`, `image`) VALUES
(14, 'ກະເບື້ອງ', '1779334286_f9498aa9c9906067100e7a6112cfab73.jpeg'),
(15, 'ຊີແພັກ', '1779380982_Background.png'),
(16, 'ເພຣດທິກ', '1779334261_ZCB20XSHIED4000X03-01.webp'),
(18, 'ໄມ້ປ້ານລົມ', '1779793612_ZCA66160100001-01.webp'),
(19, 'ຊຸດອຸປະກອນ', '1779637662_ดาวน์โหลด (14).jpeg'),
(20, 'ນ໋ອດ', '1779793806_scg-self-drilling-tile-screw-concrete-roof-ti_pd410359.webp'),
(21, 'ເຫຼັກ', '1779793729_SUB_P_623825389120e.png'),
(22, 'ຂໍເກາະ', '1781962943_ดาวน์โหลด (11).jfif'),
(30, 'Excella', '1785509735_WhatsApp Image 2025-08-27 at 15.51.18_b6c0f7b1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `pro tpye`
--

CREATE TABLE `pro tpye` (
  `Pro tpye_ID` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `Sales_ID` int(8) NOT NULL,
  `QTY` int(10) NOT NULL,
  `Pro_Price` int(11) NOT NULL,
  `Total_Price` int(11) NOT NULL,
  `Address` varchar(50) NOT NULL,
  `Sales_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `Cus_ID` int(8) NOT NULL,
  `Pro_ID` int(8) NOT NULL,
  `Em_ID` int(8) NOT NULL,
  `Shipper` varchar(20) NOT NULL,
  `Delivery_location` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`Sales_ID`, `QTY`, `Pro_Price`, `Total_Price`, `Address`, `Sales_date`, `Cus_ID`, `Pro_ID`, `Em_ID`, `Shipper`, `Delivery_location`) VALUES
(1, 5, 49000, 248000, '', '2026-07-26 14:00:38', 1, 0, 0, '0', '0'),
(2, 4, 49000, 196000, '', '2026-07-30 15:08:39', 4, 0, 0, '0', '0'),
(3, 30, 52000, 1560000, '', '2026-07-30 15:45:07', 1, 0, 0, '0', '0'),
(4, 74, 49000, 3629000, '', '2026-07-31 08:34:05', 1, 0, 0, '0', '0'),
(5, 500, 49000, 25700000, '', '2026-07-31 08:55:31', 1, 0, 0, '0', '0'),
(6, 1, 49000, 49000, '', '2026-08-05 11:16:41', 5, 0, 0, '', ''),
(7, 500, 49000, 24500000, '', '2026-08-10 03:43:15', 3, 0, 0, '', ''),
(8, 500, 49000, 24500000, '', '2026-08-10 12:31:38', 7, 0, 0, '', ''),
(9, 600, 52000, 31200000, '', '2026-08-12 06:33:31', 8, 0, 0, '', ''),
(10, 410, 52000, 21320000, '', '2026-08-12 07:15:36', 9, 0, 0, '', ''),
(11, 300, 49000, 15000000, '', '2026-08-12 11:21:13', 10, 0, 0, '', ''),
(12, 301, 52000, 15652000, '', '2026-08-12 11:26:09', 6, 0, 0, '', ''),
(13, 484, 52000, 24016000, '', '2026-08-13 06:48:06', 12, 0, 0, '', ''),
(14, 3, 52000, 153000, '', '2026-08-13 06:54:19', 13, 0, 0, '', ''),
(15, 80998, 27000, 2147483647, '', '2026-08-20 06:18:08', 5, 0, 0, '', '');

-- --------------------------------------------------------

--
-- Table structure for table `salesdetail`
--

CREATE TABLE `salesdetail` (
  `SalesDetail_ID` int(8) NOT NULL,
  `QTY` int(10) NOT NULL,
  `UnitPrice` int(10) NOT NULL,
  `Total_Price` int(10) NOT NULL,
  `Sales_D_Date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `Sales_ID` int(8) NOT NULL,
  `Pro_ID` int(8) NOT NULL,
  `image` varchar(100) NOT NULL,
  `Em_ID` int(8) NOT NULL,
  `Cus_ID` int(8) NOT NULL,
  `Shipper` varchar(20) NOT NULL,
  `Delivery_location` varchar(50) NOT NULL,
  `delivery_status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `salesdetail`
--

INSERT INTO `salesdetail` (`SalesDetail_ID`, `QTY`, `UnitPrice`, `Total_Price`, `Sales_D_Date`, `Sales_ID`, `Pro_ID`, `image`, `Em_ID`, `Cus_ID`, `Shipper`, `Delivery_location`, `delivery_status`) VALUES
(3, 1, 49000, 49000, '2026-07-30 15:35:45', 1, 34, '1781323132_6a2cd57c0fb99.jpg', 12, 1, '3', 'Nagom', 'success'),
(4, 1, 49000, 49000, '2026-07-30 15:35:45', 1, 35, '1781323324_6a2cd63c920ee.webp', 12, 1, '3', 'Nagom', 'success'),
(5, 1, 49000, 49000, '2026-07-30 15:35:52', 1, 36, '1781324078_6a2cd92e63b87.jpg', 12, 1, '3', 'Nagom', 'success'),
(6, 1, 49000, 49000, '2026-07-30 15:35:45', 1, 37, '1781324214_6a2cd9b644bf1.jpg', 12, 1, '3', 'Nagom', 'success'),
(7, 1, 52000, 52000, '2026-07-30 15:35:45', 1, 38, '1781324274_6a2cd9f213135.jpg', 12, 1, '3', 'Nagom', 'success'),
(8, 2, 49000, 98000, '2026-07-30 15:21:24', 2, 35, '1781323324_6a2cd63c920ee.webp', 9, 4, '4', 'nm,', 'success'),
(9, 2, 49000, 98000, '2026-07-30 15:21:24', 2, 36, '1781324078_6a2cd92e63b87.jpg', 9, 4, '4', 'nm,', 'success'),
(10, 30, 52000, 1560000, '2026-07-30 15:45:07', 3, 38, '1781324274_6a2cd9f213135.jpg', 11, 1, '3', 'ດອນນົກຂູ້ມ', 'pending'),
(11, 70, 49000, 3430000, '2026-07-31 08:35:21', 4, 34, '1781323132_6a2cd57c0fb99.jpg', 9, 1, '3', 'ດອນນົກຂຸ້ມ', 'success'),
(12, 1, 49000, 49000, '2026-07-31 08:35:21', 4, 35, '1781323324_6a2cd63c920ee.webp', 9, 1, '3', 'ດອນນົກຂຸ້ມ', 'success'),
(13, 1, 49000, 49000, '2026-07-31 08:35:21', 4, 36, '1781324078_6a2cd92e63b87.jpg', 9, 1, '3', 'ດອນນົກຂຸ້ມ', 'success'),
(14, 1, 49000, 49000, '2026-07-31 08:35:21', 4, 37, '1781324214_6a2cd9b644bf1.jpg', 9, 1, '3', 'ດອນນົກຂຸ້ມ', 'success'),
(15, 1, 52000, 52000, '2026-07-31 08:35:21', 4, 38, '1781324274_6a2cd9f213135.jpg', 9, 1, '3', 'ດອນນົກຂຸ້ມ', 'success'),
(16, 100, 49000, 4900000, '2026-08-03 07:31:16', 5, 37, '1781324214_6a2cd9b644bf1.jpg', 9, 1, '3', 'ດອນນົກຂຸ້ມ', 'success'),
(17, 400, 52000, 20800000, '2026-08-03 07:31:16', 5, 40, '1785487282_6a6c5fb2cf074.jpg', 9, 1, '3', 'ດອນນົກຂຸ້ມ', 'success'),
(18, 1, 49000, 49000, '2026-08-10 03:19:47', 6, 35, '1781323324_6a2cd63c920ee.webp', 9, 5, '1', 'ok', 'success'),
(19, 500, 49000, 24500000, '2026-08-10 03:43:44', 7, 34, '1781323132_6a2cd57c0fb99.jpg', 9, 3, '4', 'mkk', 'success'),
(20, 400, 49000, 19600000, '2026-08-10 12:31:38', 8, 36, '1781324078_6a2cd92e63b87.jpg', 9, 7, '5', 'sdfg', 'pending'),
(21, 100, 49000, 4900000, '2026-08-10 12:31:38', 8, 37, '1781324214_6a2cd9b644bf1.jpg', 9, 7, '5', 'sdfg', 'pending'),
(22, 200, 52000, 10400000, '2026-08-12 07:04:39', 9, 31, '1781320979_6a2ccd132fd17.jpg', 9, 8, '1', 'ໂພນທັນ', 'success'),
(23, 100, 52000, 5200000, '2026-08-12 07:04:39', 9, 32, '1781321143_6a2ccdb7a26b6.jpg', 9, 8, '1', 'ໂພນທັນ', 'success'),
(24, 300, 52000, 15600000, '2026-08-12 07:04:39', 9, 33, '1781321240_6a2cce1868c5c.jpg', 9, 8, '1', 'ໂພນທັນ', 'success'),
(25, 130, 52000, 6760000, '2026-08-12 07:16:32', 10, 31, '1781320979_6a2ccd132fd17.jpg', 9, 9, '1', 'ໂນນສະອາດ', 'success'),
(26, 180, 52000, 9360000, '2026-08-12 07:16:32', 10, 32, '1781321143_6a2ccdb7a26b6.jpg', 9, 9, '1', 'ໂນນສະອາດ', 'success'),
(27, 100, 52000, 5200000, '2026-08-12 07:16:32', 10, 33, '1781321240_6a2cce1868c5c.jpg', 9, 9, '1', 'ໂນນສະອາດ', 'success'),
(28, 100, 49000, 4900000, '2026-08-12 11:22:08', 11, 36, '1781324078_6a2cd92e63b87.jpg', 9, 10, '1', 'ດອນກອຍ', 'success'),
(29, 100, 49000, 4900000, '2026-08-12 11:22:08', 11, 37, '1781324214_6a2cd9b644bf1.jpg', 9, 10, '1', 'ດອນກອຍ', 'success'),
(30, 100, 52000, 5200000, '2026-08-12 11:22:08', 11, 40, '1785487282_6a6c5fb2cf074.jpg', 9, 10, '1', 'ດອນກອຍ', 'success'),
(31, 300, 52000, 15600000, '2026-08-12 11:26:44', 12, 31, '1781320979_6a2ccd132fd17.jpg', 9, 6, '2', 'ບ້ານ ດອນນົກຂູ້ມ', 'success'),
(32, 1, 52000, 52000, '2026-08-12 11:26:44', 12, 33, '1781321240_6a2cce1868c5c.jpg', 9, 6, '2', 'ບ້ານ ດອນນົກຂູ້ມ', 'success'),
(33, 100, 52000, 5200000, '2026-08-13 06:48:40', 13, 33, '1781321240_6a2cce1868c5c.jpg', 9, 12, '2', 'ສົມໂຮງ', 'success'),
(34, 184, 49000, 9016000, '2026-08-13 06:48:40', 13, 34, '1781323132_6a2cd57c0fb99.jpg', 9, 12, '2', 'ສົມໂຮງ', 'success'),
(35, 200, 49000, 9800000, '2026-08-13 06:48:40', 13, 37, '1781324214_6a2cd9b644bf1.jpg', 9, 12, '2', 'ສົມໂຮງ', 'success'),
(36, 1, 52000, 52000, '2026-08-20 03:23:23', 14, 32, '1781321143_6a2ccdb7a26b6.jpg', 9, 13, '1', 'ດອນກອຍ', 'success'),
(37, 1, 52000, 52000, '2026-08-20 03:23:23', 14, 33, '1781321240_6a2cce1868c5c.jpg', 9, 13, '1', 'ດອນກອຍ', 'success'),
(38, 1, 49000, 49000, '2026-08-20 03:23:23', 14, 37, '1781324214_6a2cd9b644bf1.jpg', 9, 13, '1', 'ດອນກອຍ', 'success'),
(39, 80998, 27000, 2147483647, '2026-08-20 06:18:08', 15, 3, '1781272709_6a2c1085b1bdf.jpg', 9, 5, '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `Sup_ID` int(8) NOT NULL,
  `Full_name` varchar(50) NOT NULL,
  `Number` varchar(15) NOT NULL,
  `Address` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`Sup_ID`, `Full_name`, `Number`, `Address`) VALUES
(13, 'Mr KOTA', '020 99999999', 'ປະເທດໄທ');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buy`
--
ALTER TABLE `buy`
  ADD PRIMARY KEY (`Buy_ID`);

--
-- Indexes for table `buydetail`
--
ALTER TABLE `buydetail`
  ADD PRIMARY KEY (`BuyDetail_ID`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`Cus_ID`);

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`Em_ID`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`Pro_ID`);

--
-- Indexes for table `product_type`
--
ALTER TABLE `product_type`
  ADD PRIMARY KEY (`Pro_type_ID`);

--
-- Indexes for table `pro tpye`
--
ALTER TABLE `pro tpye`
  ADD PRIMARY KEY (`Pro tpye_ID`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`Sales_ID`);

--
-- Indexes for table `salesdetail`
--
ALTER TABLE `salesdetail`
  ADD PRIMARY KEY (`SalesDetail_ID`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`Sup_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buy`
--
ALTER TABLE `buy`
  MODIFY `Buy_ID` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `buydetail`
--
ALTER TABLE `buydetail`
  MODIFY `BuyDetail_ID` int(8) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `Cus_ID` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `employee`
--
ALTER TABLE `employee`
  MODIFY `Em_ID` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `Pro_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `product_type`
--
ALTER TABLE `product_type`
  MODIFY `Pro_type_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `pro tpye`
--
ALTER TABLE `pro tpye`
  MODIFY `Pro tpye_ID` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `Sales_ID` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `salesdetail`
--
ALTER TABLE `salesdetail`
  MODIFY `SalesDetail_ID` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `Sup_ID` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
