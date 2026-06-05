-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 24, 2025 at 04:50 AM
-- Server version: 11.8.3-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u689488867_testads`
--

-- --------------------------------------------------------

--
-- Table structure for table `ax_nominee`
--

CREATE TABLE `ax_nominee` (
  `id` int(11) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `nominee_name` varchar(255) NOT NULL,
  `nominee_relation` varchar(255) NOT NULL,
  `nominee_dob` date NOT NULL,
  `gender` varchar(50) NOT NULL,
  `create_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ax_nominee`
--

INSERT INTO `ax_nominee` (`id`, `user_id`, `nominee_name`, `nominee_relation`, `nominee_dob`, `gender`, `create_at`) VALUES
(1, 'VMK360806', ' Rihan ansari', ' Brother', '2000-10-31', 'male', '2025-02-17 00:47:04');

-- --------------------------------------------------------

--
-- Table structure for table `ax_tbl_adds_images`
--

CREATE TABLE `ax_tbl_adds_images` (
  `id` int(11) NOT NULL,
  `my_adds_images` varchar(100) NOT NULL,
  `visiblity` tinyint(1) NOT NULL DEFAULT 1,
  `create_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ax_tbl_adds_images`
--

INSERT INTO `ax_tbl_adds_images` (`id`, `my_adds_images`, `visiblity`, `create_at`) VALUES
(1, 'leGENDX_(2)1.png', 1, '0000-00-00 00:00:00'),
(2, 'download-removebg-preview.png', 1, '2024-10-01 11:45:51'),
(3, 'artificial-intelligence.png', 1, '2024-10-08 12:29:55'),
(4, 'ai.png', 1, '2024-10-22 13:42:39'),
(5, 'ai1.png', 0, '2024-10-25 11:12:34');

-- --------------------------------------------------------

--
-- Table structure for table `ax_tbl_admin_log`
--

CREATE TABLE `ax_tbl_admin_log` (
  `id` int(11) NOT NULL,
  `adminid` varchar(255) NOT NULL,
  `admin_name` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `isactive` tinyint(1) NOT NULL,
  `withdrawal_islive` tinyint(1) NOT NULL,
  `is_login` tinyint(1) NOT NULL,
  `isfund_trasnfe` tinyint(1) NOT NULL,
  `generate_income` tinyint(1) NOT NULL,
  `is_registration` tinyint(1) NOT NULL,
  `admin_charge` decimal(10,2) NOT NULL,
  `tds` decimal(10,2) NOT NULL,
  `InrQR` varchar(50) NOT NULL,
  `Usdt_Qr` varchar(50) NOT NULL,
  `Upi_id` varchar(50) NOT NULL,
  `Usdt_Address` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ax_tbl_admin_log`
--

INSERT INTO `ax_tbl_admin_log` (`id`, `adminid`, `admin_name`, `password`, `isactive`, `withdrawal_islive`, `is_login`, `isfund_trasnfe`, `generate_income`, `is_registration`, `admin_charge`, `tds`, `InrQR`, `Usdt_Qr`, `Upi_id`, `Usdt_Address`) VALUES
(1, 'A12B13', 'admin', 'ownzo', 1, 1, 1, 1, 1, 1, 10.00, 2.00, 'WhatsApp_Image_2024-12-13_at_13_23_31_61a14fac.jpg', 'logo__10_-removebg-preview6.png', 'Vanjio@icici', '12453');

-- --------------------------------------------------------

--
-- Table structure for table `ax_tbl_email`
--

CREATE TABLE `ax_tbl_email` (
  `id` int(11) NOT NULL,
  `registeruser_id` varchar(50) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `mail_to` varchar(50) NOT NULL,
  `reply_on` varchar(100) NOT NULL,
  `create_date` datetime NOT NULL,
  `chat_key` varchar(20) NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `visiblity` tinyint(1) NOT NULL DEFAULT 1,
  `reply_des` text NOT NULL,
  `reply_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ax_tbl_email`
--

INSERT INTO `ax_tbl_email` (`id`, `registeruser_id`, `subject`, `description`, `mail_to`, `reply_on`, `create_date`, `chat_key`, `is_read`, `visiblity`, `reply_des`, `reply_id`) VALUES
(1, 'VMK133506', 'Pan upload failed', 'Pan upload failed again and again please check it', 'Admin', '', '2025-01-13 10:43:45', '171c2a986f', 0, 1, '', 0),
(2, 'VMK448733', 'Funds transfer', '50000+50000+50000=150000  amount abhi tak nahi aya hai mera wallet ko please transfer me wallet', 'Admin', '', '2025-01-24 12:05:24', '9e4da0a49b', 0, 1, '', 0),
(3, 'VMK213006', 'Regarding withdrawal', 'Today\'s withdrawal not received yet.', 'Admin', '', '2025-01-30 21:46:14', '9f20f0c688', 0, 0, '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `ax_tbl_fund_request`
--

CREATE TABLE `ax_tbl_fund_request` (
  `id` int(11) NOT NULL,
  `registeruser_id` varchar(50) NOT NULL,
  `request_amt` decimal(10,2) NOT NULL DEFAULT 0.00,
  `hash_id` varchar(100) NOT NULL,
  `request_date` datetime NOT NULL,
  `isactive` tinyint(1) NOT NULL,
  `request_status` varchar(50) NOT NULL,
  `fund_type` varchar(50) NOT NULL,
  `action_update` datetime NOT NULL,
  `utr` varchar(50) NOT NULL,
  `reciept` varchar(100) NOT NULL,
  `remark` varchar(250) NOT NULL,
  `inr_amt` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ax_tbl_fund_request`
--

INSERT INTO `ax_tbl_fund_request` (`id`, `registeruser_id`, `request_amt`, `hash_id`, `request_date`, `isactive`, `request_status`, `fund_type`, `action_update`, `utr`, `reciept`, `remark`, `inr_amt`) VALUES
(1, 'USER', 500.00, '56456', '2024-12-13 15:04:32', 0, '0', 'INR', '2025-02-11 11:08:37', '56456', 'faviconh.png', 'reject', 500.00);
-- --------------------------------------------------------

--
-- Table structure for table `ax_tbl_level_income`
--

CREATE TABLE `ax_tbl_level_income` (
  `id` int(11) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `watch_atcion_id` varchar(50) NOT NULL,
  `level_id` int(11) NOT NULL,
  `video_id` varchar(50) NOT NULL,
  `level_income` decimal(10,4) NOT NULL,
  `incomedate` datetime NOT NULL,
  `dumy_income` decimal(10,4) NOT NULL,
  `watch_atcion_user_id` varchar(50) NOT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ax_tbl_level_income`
--

INSERT INTO `ax_tbl_level_income` (`id`, `user_id`, `watch_atcion_id`, `level_id`, `video_id`, `level_income`, `incomedate`, `dumy_income`, `watch_atcion_user_id`, `is_visible`) VALUES
(1, 'USER', 'watch912210', 1, 'UdsO4SM4wKI', 0.0000, '2025-01-09 16:58:16', 8.0000, 'VMK283474', 1);

-- --------------------------------------------------------

--
-- Table structure for table `ax_tbl_news`
--

CREATE TABLE `ax_tbl_news` (
  `id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `news` varchar(255) NOT NULL,
  `isactive` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ax_tbl_nonworking`
--

CREATE TABLE `ax_tbl_nonworking` (
  `id` int(11) NOT NULL,
  `registeruser_id` varchar(50) NOT NULL,
  `credit` decimal(10,2) NOT NULL,
  `debit` decimal(10,2) NOT NULL,
  `wdate` datetime NOT NULL,
  `wstatus` varchar(255) NOT NULL,
  `remark` varchar(255) NOT NULL,
  `type_income` varchar(255) NOT NULL,
  `t_id` int(11) NOT NULL,
  `isactive` decimal(10,2) NOT NULL,
  `withdra_method` varchar(255) NOT NULL,
  `video_id` varchar(255) NOT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `user_topup_forleve` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ax_tbl_nonworking`
--

INSERT INTO `ax_tbl_nonworking` (`id`, `registeruser_id`, `credit`, `debit`, `wdate`, `wstatus`, `remark`, `type_income`, `t_id`, `isactive`, `withdra_method`, `video_id`, `is_visible`, `user_topup_forleve`) VALUES
(1, 'USER1', 20.00, 0.00, '2025-01-09 16:56:26', 'ads', 'watch780366', 'video-watch', 1, 0.00, '', 'UdsO4SM4wKI', 1, '');

-- --------------------------------------------------------

--
-- Table structure for table `ax_tbl_pack`
--

CREATE TABLE `ax_tbl_pack` (
  `id` int(11) NOT NULL,
  `packamount1` int(11) NOT NULL,
  `packroi` int(11) NOT NULL,
  `packroidays` int(11) NOT NULL,
  `packnm` varchar(255) NOT NULL,
  `isactive` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ax_tbl_pack`
--

INSERT INTO `ax_tbl_pack` (`id`, `packamount1`, `packroi`, `packroidays`, `packnm`, `isactive`) VALUES
(1, 999, 20, 90, 'upgrade-1', 1),
(2, 2499, 50, 90, 'upgrade-2', 1),
(3, 4999, 100, 90, 'upgrade-3', 1),
(4, 9999, 200, 90, 'upgrade-4', 1),
(5, 24999, 500, 90, 'upgrade-5', 1),
(6, 49999, 1000, 90, 'upgrade-6', 1),
(7, 99999, 2000, 90, 'upgrade-7', 1);

-- --------------------------------------------------------

--
-- Table structure for table `ax_tbl_popup`
--

CREATE TABLE `ax_tbl_popup` (
  `id` int(11) NOT NULL,
  `popimg` varchar(255) NOT NULL,
  `isactive` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ax_tbl_profile`
--

CREATE TABLE `ax_tbl_profile` (
  `id` int(11) NOT NULL,
  `registeruser_id` varchar(50) NOT NULL,
  `p_date` datetime NOT NULL,
  `p_status` varchar(255) NOT NULL,
  `usdt_add` varchar(255) NOT NULL,
  `trx_add` varchar(255) NOT NULL,
  `bank_name` varchar(255) NOT NULL,
  `acc_holder_name` varchar(255) NOT NULL,
  `acc_no` varchar(255) NOT NULL,
  `ifsc` varchar(255) NOT NULL,
  `isactive` tinyint(1) NOT NULL DEFAULT 1,
  `upi` varchar(50) NOT NULL,
  `pan_no` varchar(10) NOT NULL,
  `pan_file` varchar(255) NOT NULL,
  `bank_file` varchar(255) NOT NULL,
  `isshow` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ax_tbl_profile`
--

INSERT INTO `ax_tbl_profile` (`id`, `registeruser_id`, `p_date`, `p_status`, `usdt_add`, `trx_add`, `bank_name`, `acc_holder_name`, `acc_no`, `ifsc`, `isactive`, `upi`, `pan_no`, `pan_file`, `bank_file`, `isshow`) VALUES
(1, 'USER1', '2024-12-14 17:35:40', '', '', '', 'Sbi', 'Jitender', '20030134111', 'SBIN0004734', 1, '9991426307@ptsbi', 'ALUPJ4709J', 'IMG-20220522-WA0003.jpg', 'Document_23_2.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `ax_tbl_request`
--

CREATE TABLE `ax_tbl_request` (
  `id` int(11) NOT NULL,
  `registeruser_id` varchar(50) NOT NULL,
  `request_amt` decimal(10,2) NOT NULL,
  `hash_id` varchar(255) NOT NULL,
  `request_date` datetime NOT NULL,
  `isactive` tinyint(1) NOT NULL,
  `request_status` varchar(255) NOT NULL,
  `eth_add` varchar(255) NOT NULL,
  `action_update` datetime NOT NULL,
  `comment` varchar(50) NOT NULL,
  `wallet_namew` varchar(50) NOT NULL,
  `decuct_amt` decimal(10,2) NOT NULL DEFAULT 0.00,
  `inr_amtt` int(11) NOT NULL,
  `inr_deduct_amout` decimal(10,2) NOT NULL DEFAULT 0.00,
  `Doular_deduct_amont` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ax_tbl_request`
--

INSERT INTO `ax_tbl_request` (`id`, `registeruser_id`, `request_amt`, `hash_id`, `request_date`, `isactive`, `request_status`, `eth_add`, `action_update`, `comment`, `wallet_namew`, `decuct_amt`, `inr_amtt`, `inr_deduct_amout`, `Doular_deduct_amont`) VALUES
(1, 'USER1', 650.00, 'ax_tbl_nonworking', '2025-01-10 11:48:38', 1, '1', 'INR', '2025-01-10 21:21:56', 'ICICN42025011058531633', 'Non-Working', 32.50, 650, 32.50, 0.00);
-- --------------------------------------------------------

--
-- Table structure for table `ax_tbl_royalti_percent`
--

CREATE TABLE `ax_tbl_royalti_percent` (
  `id` int(11) NOT NULL,
  `rank` varchar(255) NOT NULL,
  `perce_nt` decimal(10,2) NOT NULL,
  `create_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ax_tbl_royalti_percent`
--

INSERT INTO `ax_tbl_royalti_percent` (`id`, `rank`, `perce_nt`, `create_at`) VALUES
(1, 'Silver Associate', 1.00, '2024-12-09 07:27:49'),
(2, 'Gold Associate', 1.00, '2024-12-09 07:30:01'),
(3, 'Diamond Associate', 1.00, '2024-12-09 08:26:50'),
(4, 'Crown Associate', 1.00, '2024-12-09 08:27:36'),
(5, 'Paradise Associate', 0.50, '2024-12-09 08:27:36');

-- --------------------------------------------------------

--
-- Table structure for table `ax_tbl_servicess`
--

CREATE TABLE `ax_tbl_servicess` (
  `Id` int(11) NOT NULL,
  `services_name` varchar(250) NOT NULL,
  `status` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ax_tbl_servicess`
--

INSERT INTO `ax_tbl_servicess` (`Id`, `services_name`, `status`) VALUES
(1, 'ROI', 1),
(2, 'Withdraw', 1);

-- --------------------------------------------------------

--
-- Table structure for table `ax_tbl_support`
--

CREATE TABLE `ax_tbl_support` (
  `id` int(11) NOT NULL,
  `mfrom` varchar(255) NOT NULL,
  `mto` varchar(255) NOT NULL,
  `msubject` varchar(255) NOT NULL,
  `mdetail` varchar(255) NOT NULL,
  `mdate` datetime NOT NULL,
  `isactive` tinyint(1) NOT NULL,
  `isview` tinyint(1) NOT NULL,
  `reply` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ax_tbl_topup`
--

CREATE TABLE `ax_tbl_topup` (
  `sta` varchar(255) NOT NULL,
  `refund_amt` decimal(10,2) NOT NULL,
  `id` int(11) NOT NULL,
  `registeruser_id` varchar(11) NOT NULL,
  `topup_amt` decimal(10,2) NOT NULL,
  `topupdate` datetime NOT NULL,
  `pack_type` varchar(255) NOT NULL,
  `roi_income` decimal(10,2) NOT NULL,
  `pack_id` int(11) NOT NULL,
  `isactive` tinyint(1) NOT NULL,
  `days_` int(11) NOT NULL,
  `total_days` int(11) NOT NULL,
  `iswithdrawal` tinyint(1) NOT NULL,
  `topup_by` varchar(50) NOT NULL,
  `booster_income` tinyint(1) NOT NULL DEFAULT 0,
  `task_income` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ax_tbl_topup`
--

INSERT INTO `ax_tbl_topup` (`sta`, `refund_amt`, `id`, `registeruser_id`, `topup_amt`, `topupdate`, `pack_type`, `roi_income`, `pack_id`, `isactive`, `days_`, `total_days`, `iswithdrawal`, `topup_by`, `booster_income`, `task_income`) VALUES
('', 0.00, 1, 'user1', 999.00, '2025-01-09 16:55:43', 'upgrade-1', 20.00, 1, 0, 90, 0, 0, 'VMK283474', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `ax_tbl_wallet`
--

CREATE TABLE `ax_tbl_wallet` (
  `id` int(11) NOT NULL,
  `registeruser_id` varchar(50) NOT NULL,
  `credit` decimal(10,2) NOT NULL,
  `debit` decimal(10,2) NOT NULL,
  `wdate` datetime NOT NULL,
  `wstatus` varchar(255) NOT NULL,
  `remark` varchar(255) NOT NULL,
  `admin_charge` decimal(10,2) NOT NULL,
  `tds` decimal(10,2) NOT NULL,
  `isactive` decimal(10,2) NOT NULL,
  `withdra_method` varchar(255) NOT NULL,
  `hash_id` varchar(255) NOT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `user_topup_forleve` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ax_tbl_wallet_fund`
--

CREATE TABLE `ax_tbl_wallet_fund` (
  `withdrawal_method` varchar(255) NOT NULL,
  `id` int(11) NOT NULL,
  `registeruser_id` varchar(255) NOT NULL,
  `credit` decimal(10,2) NOT NULL DEFAULT 0.00,
  `debit` decimal(10,2) NOT NULL DEFAULT 0.00,
  `to_Id` varchar(255) NOT NULL,
  `wdate` datetime NOT NULL,
  `wstatus` varchar(255) NOT NULL,
  `show_for` varchar(255) NOT NULL,
  `admin_charge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `tds` decimal(10,2) NOT NULL DEFAULT 0.00,
  `isactive` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ax_tbl_wallet_fund`
--

INSERT INTO `ax_tbl_wallet_fund` (`withdrawal_method`, `id`, `registeruser_id`, `credit`, `debit`, `to_Id`, `wdate`, `wstatus`, `show_for`, `admin_charge`, `tds`, `isactive`) VALUES
('', 1, 'A12B13', 0.00, 500000.00, '', '2024-12-13 16:10:30', 'user1', 'A12B13', 0.00, 0.00, 0);

-- --------------------------------------------------------

--
-- Table structure for table `booster_wallet`
--

CREATE TABLE `booster_wallet` (
  `id` int(11) NOT NULL,
  `registeruser_id` varchar(50) NOT NULL,
  `credit` decimal(10,2) NOT NULL,
  `debit` decimal(10,2) NOT NULL,
  `wdate` datetime NOT NULL,
  `wstatus` varchar(255) NOT NULL,
  `remark` varchar(255) NOT NULL,
  `admin_charge` decimal(10,2) NOT NULL,
  `tds` decimal(10,2) NOT NULL,
  `isactive` decimal(10,2) NOT NULL,
  `withdra_method` varchar(255) NOT NULL,
  `hash_id` varchar(255) NOT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `booster_amt` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cron_test`
--

CREATE TABLE `cron_test` (
  `id` int(11) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cron_test`
--

INSERT INTO `cron_test` (`id`, `user_id`, `date`) VALUES
(1, 'Testing727995', '2024-10-07 11:00:39');

-- --------------------------------------------------------

--
-- Table structure for table `daily_royal`
--

CREATE TABLE `daily_royal` (
  `id` int(11) NOT NULL,
  `today_top` decimal(10,2) NOT NULL,
  `divided_amt` decimal(10,2) NOT NULL,
  `create_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `daily_royal`
--

INSERT INTO `daily_royal` (`id`, `today_top`, `divided_amt`, `create_at`) VALUES
(1, 16983.00, 1698.30, '2024-12-13 23:58:02'),
(2, 2997.00, 299.70, '2024-12-14 23:58:02'),
(3, 7992.00, 799.20, '2024-12-15 23:58:01'),
(4, 9990.00, 999.00, '2024-12-16 23:58:02'),
(5, 5994.00, 599.40, '2024-12-17 23:58:01'),
(6, 4995.00, 499.50, '2024-12-18 23:58:01'),
(7, 2997.00, 299.70, '2024-12-19 23:58:02'),
(8, 7992.00, 799.20, '2024-12-21 23:58:01'),
(9, 3996.00, 399.60, '2024-12-22 23:58:02'),
(10, 999.00, 99.90, '2024-12-23 23:58:02'),
(11, 999.00, 99.90, '2024-12-25 23:58:02'),
(12, 999.00, 99.90, '2024-12-26 23:58:02'),
(13, 2997.00, 299.70, '2024-12-27 23:58:02'),
(14, 999.00, 99.90, '2024-12-28 23:58:02'),
(15, 999.00, 99.90, '2024-12-30 23:58:02'),
(16, 999.00, 99.90, '2024-12-31 23:58:03'),
(17, 2997.00, 299.70, '2025-01-01 23:58:02'),
(18, 999.00, 99.90, '2025-01-06 23:58:02'),
(19, 93918.00, 9391.80, '2025-01-09 23:58:03'),
(20, 7996.00, 799.60, '2025-01-10 23:58:02'),
(21, 30987.00, 3098.70, '2025-01-11 23:58:02'),
(22, 14495.00, 1449.50, '2025-01-13 23:58:02'),
(23, 999.00, 99.90, '2025-01-15 23:58:02'),
(24, 8991.00, 899.10, '2025-01-16 23:58:02'),
(25, 26997.00, 2699.70, '2025-01-18 23:58:02'),
(26, 54991.00, 5499.10, '2025-01-19 23:58:02'),
(27, 326980.00, 32698.00, '2025-01-20 23:58:02'),
(28, 117993.00, 11799.30, '2025-01-21 23:58:02'),
(29, 248987.00, 24898.70, '2025-01-22 23:58:02'),
(30, 65486.00, 6548.60, '2025-01-23 23:58:02'),
(31, 32481.00, 3248.10, '2025-01-25 23:58:02'),
(32, 126996.00, 12699.60, '2025-01-26 23:58:02'),
(33, 44987.00, 4498.70, '2025-01-27 23:58:02'),
(34, 245480.00, 24548.00, '2025-01-28 23:58:02'),
(35, 119988.00, 11998.80, '2025-01-29 23:58:02'),
(36, 63979.00, 6397.90, '2025-01-30 23:58:02'),
(37, 53984.00, 5398.40, '2025-01-31 23:58:01'),
(38, 999.00, 99.90, '2025-02-01 23:58:02'),
(39, 9993.00, 999.30, '2025-02-02 23:58:03'),
(40, 22993.00, 2299.30, '2025-02-03 23:58:03'),
(41, 178980.00, 17898.00, '2025-02-04 23:58:02'),
(42, 64971.00, 6497.10, '2025-02-05 23:58:02'),
(43, 43992.00, 4399.20, '2025-02-06 23:58:02'),
(44, 25991.00, 2599.10, '2025-02-07 23:58:02'),
(45, 14998.00, 1499.80, '2025-02-08 23:58:02'),
(46, 40491.00, 4049.10, '2025-02-09 23:58:02'),
(47, 68489.00, 6848.90, '2025-02-10 23:58:02'),
(48, 11494.00, 1149.40, '2025-02-11 23:58:02'),
(49, 75488.00, 7548.80, '2025-02-12 23:58:02'),
(50, 113974.00, 11397.40, '2025-02-13 23:58:01'),
(51, 115481.00, 11548.10, '2025-02-14 23:58:02'),
(52, 114466.00, 11446.60, '2025-02-15 23:58:03'),
(53, 14994.00, 1499.40, '2025-02-16 23:58:02'),
(54, 272962.00, 27296.20, '2025-02-17 23:58:02');

-- --------------------------------------------------------

--
-- Table structure for table `direct_wallet`
--

CREATE TABLE `direct_wallet` (
  `id` int(11) NOT NULL,
  `registeruser_id` varchar(50) NOT NULL,
  `credit` decimal(10,2) NOT NULL,
  `debit` decimal(10,2) NOT NULL,
  `wdate` datetime NOT NULL,
  `wstatus` varchar(255) NOT NULL,
  `remark` varchar(255) NOT NULL,
  `admin_charge` decimal(10,2) NOT NULL,
  `tds` decimal(10,2) NOT NULL,
  `isactive` decimal(10,2) NOT NULL,
  `withdra_method` varchar(255) NOT NULL,
  `hash_id` varchar(255) NOT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `user_topup_forleve` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `direct_wallet`
--

INSERT INTO `direct_wallet` (`id`, `registeruser_id`, `credit`, `debit`, `wdate`, `wstatus`, `remark`, `admin_charge`, `tds`, `isactive`, `withdra_method`, `hash_id`, `is_visible`, `user_topup_forleve`) VALUES
(1, 'user1', 50000.00, 0.00, '2025-01-18 21:54:18', 'Funds Bonus', 'Admin', 0.00, 0.00, 0.00, '', '', 1, '');

-- --------------------------------------------------------

--
-- Table structure for table `reward_wallet`
--

CREATE TABLE `reward_wallet` (
  `id` int(11) NOT NULL,
  `registeruser_id` varchar(50) NOT NULL,
  `credit` decimal(10,2) NOT NULL,
  `debit` decimal(10,2) NOT NULL,
  `wdate` datetime NOT NULL,
  `wstatus` varchar(255) NOT NULL,
  `remark` varchar(255) NOT NULL,
  `first_leg` int(11) NOT NULL,
  `sec_leg` int(11) NOT NULL,
  `reuire_first_leg` int(11) NOT NULL,
  `require_sec_leg` int(11) NOT NULL,
  `require_user` int(11) NOT NULL,
  `all_leg` int(11) NOT NULL,
  `admin_charge` decimal(10,2) NOT NULL,
  `isactive` decimal(10,2) NOT NULL,
  `withdra_method` varchar(255) NOT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reward_wallet`
--

INSERT INTO `reward_wallet` (`id`, `registeruser_id`, `credit`, `debit`, `wdate`, `wstatus`, `remark`, `first_leg`, `sec_leg`, `reuire_first_leg`, `require_sec_leg`, `require_user`, `all_leg`, `admin_charge`, `isactive`, `withdra_method`, `is_visible`) VALUES
(1, 'user1', 1000.00, 0.00, '2025-02-18 11:41:01', 'Reward Income', '₹1000', 2831996, 187959, 25000, 25000, 50000, 11, 0.00, 0.00, '', 1);

-- --------------------------------------------------------
--
-- Table structure for table `reg_table`
--

CREATE TABLE `reg_table` (
  `id` int(11) NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `sponserd_id` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `topupdate` datetime NOT NULL,
  `topup_amt` decimal(10,2) NOT NULL DEFAULT 0.00,
  `password` varchar(255) NOT NULL,
  `isactive` tinyint(1) NOT NULL DEFAULT 1,
  `register_date` datetime NOT NULL,
  `txn_password` varchar(255) NOT NULL,
  `isvalid` tinyint(1) NOT NULL DEFAULT 0,
  `topupby` varchar(255) NOT NULL,
  `pack_id` int(11) NOT NULL,
  `packnm` varchar(255) NOT NULL,
  `bank_a/c` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `flag_nm` varchar(255) NOT NULL,
  `bep_address` varchar(255) NOT NULL,
  `teambusiness` decimal(10,2) NOT NULL DEFAULT 0.00,
  `roidays` int(11) NOT NULL,
  `gett_roidays` int(11) NOT NULL,
  `istopup` tinyint(1) NOT NULL DEFAULT 0,
  `isverify` tinyint(1) NOT NULL,
  `otp` varchar(20) NOT NULL,
  `royalty` int(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reg_table`
--

INSERT INTO `reg_table` (`id`, `user_id`, `sponserd_id`, `email`, `mobile`, `fullname`, `topupdate`, `topup_amt`, `password`, `isactive`, `register_date`, `txn_password`, `isvalid`, `topupby`, `pack_id`, `packnm`, `bank_a/c`, `country`, `flag_nm`, `bep_address`, `teambusiness`, `roidays`, `gett_roidays`, `istopup`, `isverify`, `otp`, `royalty`) VALUES
(1, 'user1', '0', 'support@vanjioads.in', '0000000000', 'Vanjio admin', '2024-12-13 08:38:15', 0.00, 'Dec132024', 1, '2024-12-13 08:38:15', '123456', 0, '', 0, '', '', '', '', '', 3477940.00, 0, 0, 0, 1, '', 0);

--
-- Table structure for table `roi_wallet`
--

CREATE TABLE `roi_wallet` (
  `id` int(11) NOT NULL,
  `registeruser_id` varchar(50) NOT NULL,
  `credit` decimal(10,2) NOT NULL,
  `debit` decimal(10,2) NOT NULL,
  `wdate` datetime NOT NULL,
  `wstatus` varchar(255) NOT NULL,
  `top_id` int(11) NOT NULL,
  `days` int(11) NOT NULL,
  `pack_amt` decimal(10,2) NOT NULL,
  `roi_percent` decimal(10,2) NOT NULL,
  `is_active` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roi_wallet`
--

INSERT INTO `roi_wallet` (`id`, `registeruser_id`, `credit`, `debit`, `wdate`, `wstatus`, `top_id`, `days`, `pack_amt`, `roi_percent`, `is_active`) VALUES
(1, 'User1', 20.00, 0.00, '2025-01-09 16:55:43', 'VMK283474', 1, 90, 999.00, 0.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `salary_pack`
--

CREATE TABLE `salary_pack` (
  `id` int(11) NOT NULL,
  `salary_pack` int(11) NOT NULL,
  `salary` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_ax_email_varification`
--


CREATE TABLE `tbl_ax_email_varification` (
  `id` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `varification_code` varchar(10) NOT NULL,
  `craete_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `test_w`
--

CREATE TABLE `test_w` (
  `id` int(11) NOT NULL,
  `w_id` int(11) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `amt` int(11) NOT NULL,
  `create_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_rank_staus`
--

CREATE TABLE `user_rank_staus` (
  `id` int(11) NOT NULL,
  `registeruser_id` varchar(50) NOT NULL,
  `credit` decimal(10,2) NOT NULL,
  `debit` decimal(10,2) NOT NULL,
  `wdate` datetime NOT NULL,
  `wstatus` varchar(255) NOT NULL,
  `User_id` varchar(50) NOT NULL,
  `days` int(11) NOT NULL,
  `pack_amt` decimal(10,2) NOT NULL,
  `roi_percent` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `id` int(11) NOT NULL,
  `video_id` varchar(250) NOT NULL,
  `link` varchar(255) NOT NULL,
  `create_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`id`, `video_id`, `link`, `create_at`) VALUES
(2, 'd1PCTcftv_g', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2024-12-03 13:13:35'),
(3, '7WQ2LiwX1wQ', 'https://youtube.com/shorts/7WQ2LiwX1wQ?si=eeAgVojU9mGaTqGo', '2024-12-06 21:58:17'),
(4, 'Co_q0bINeaw', 'https://youtu.be/Co_q0bINeaw?si=fFJLpizDzf71J6Jh', '2024-12-07 12:12:51'),
(5, 'YhLA2wLVX7I', 'https://youtube.com/shorts/YhLA2wLVX7I?si=RKntSEFI_PXDh5O1', '2024-12-07 12:38:10'),
(6, 'Y1ENBx6t9GU', 'https://www.youtube.com/watch?v=Y1ENBx6t9GU', '2024-12-10 15:24:32'),
(7, 'UdsO4SM4wKI', 'https://youtu.be/UdsO4SM4wKI?si=keARw-tu-LqW9T-r', '2024-12-18 21:33:02'),
(8, 'UdsO4SM4wKI', 'https://youtu.be/UdsO4SM4wKI?si=VMvlg1TMkuRYuoHc', '2024-12-27 21:24:56'),
(9, 'ZBQ_TID-ry4', 'https://youtu.be/ZBQ_TID-ry4?si=Iu2J3wos1zJ48SCP', '2025-01-23 08:55:20'),
(10, 'UdsO4SM4wKI', 'https://youtu.be/UdsO4SM4wKI?si=QFZmQ0VEHiTp3tFz', '2025-01-29 14:19:49'),
(11, 'ptholsATgzE', 'https://youtu.be/ptholsATgzE?si=lhQUu0Lytvby2Qr8', '2025-02-12 18:26:41');

-- --------------------------------------------------------

--
-- Table structure for table `video_adds_gen_user`
--

CREATE TABLE `video_adds_gen_user` (
  `id` int(11) NOT NULL,
  `registeruser_id` varchar(50) NOT NULL,
  `credit` decimal(10,2) NOT NULL,
  `wdate` datetime NOT NULL,
  `wstatus` varchar(255) NOT NULL,
  `video_id` varchar(50) NOT NULL,
  `watch_id` varchar(50) NOT NULL,
  `isvalid` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `video_watch_times`
--

CREATE TABLE `video_watch_times` (
  `id` int(11) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `video_id` varchar(255) NOT NULL,
  `watch_time` float NOT NULL,
  `watch_id` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `video_watch_times`
--

INSERT INTO `video_watch_times` (`id`, `user_id`, `video_id`, `watch_time`, `watch_id`, `created_at`) VALUES
(1, 'user1', 'UdsO4SM4wKI', 30, 'watch780366', '2025-01-09 16:56:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ax_nominee`
--
ALTER TABLE `ax_nominee`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ax_tbl_adds_images`
--
ALTER TABLE `ax_tbl_adds_images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ax_tbl_admin_log`
--
ALTER TABLE `ax_tbl_admin_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ax_tbl_email`
--
ALTER TABLE `ax_tbl_email`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ax_tbl_fund_request`
--
ALTER TABLE `ax_tbl_fund_request`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ax_tbl_level_income`
--
ALTER TABLE `ax_tbl_level_income`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ax_tbl_news`
--
ALTER TABLE `ax_tbl_news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ax_tbl_nonworking`
--
ALTER TABLE `ax_tbl_nonworking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ax_tbl_pack`
--
ALTER TABLE `ax_tbl_pack`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ax_tbl_popup`
--
ALTER TABLE `ax_tbl_popup`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ax_tbl_profile`
--
ALTER TABLE `ax_tbl_profile`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ax_tbl_request`
--
ALTER TABLE `ax_tbl_request`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ax_tbl_royalti_percent`
--
ALTER TABLE `ax_tbl_royalti_percent`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ax_tbl_servicess`
--
ALTER TABLE `ax_tbl_servicess`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `ax_tbl_support`
--
ALTER TABLE `ax_tbl_support`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ax_tbl_topup`
--
ALTER TABLE `ax_tbl_topup`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ax_tbl_wallet`
--
ALTER TABLE `ax_tbl_wallet`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ax_tbl_wallet_fund`
--
ALTER TABLE `ax_tbl_wallet_fund`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booster_wallet`
--
ALTER TABLE `booster_wallet`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cron_test`
--
ALTER TABLE `cron_test`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `daily_royal`
--
ALTER TABLE `daily_royal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `direct_wallet`
--
ALTER TABLE `direct_wallet`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fastest_incomee_wallet`
--
ALTER TABLE `fastest_incomee_wallet`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `global_auto`
--
ALTER TABLE `global_auto`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `latset_news`
--
ALTER TABLE `latset_news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rank_table`
--
ALTER TABLE `rank_table`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rank_tbllll`
--
ALTER TABLE `rank_tbllll`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reg_table`
--
ALTER TABLE `reg_table`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `user_id_2` (`user_id`);

--
-- Indexes for table `reward_wallet`
--
ALTER TABLE `reward_wallet`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roi_wallet`
--
ALTER TABLE `roi_wallet`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `salary_pack`
--
ALTER TABLE `salary_pack`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_ax_email_varification`
--
ALTER TABLE `tbl_ax_email_varification`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `test_w`
--
ALTER TABLE `test_w`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_rank_staus`
--
ALTER TABLE `user_rank_staus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `video_adds_gen_user`
--
ALTER TABLE `video_adds_gen_user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `video_watch_times`
--
ALTER TABLE `video_watch_times`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ax_nominee`
--
ALTER TABLE `ax_nominee`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `ax_tbl_adds_images`
--
ALTER TABLE `ax_tbl_adds_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ax_tbl_admin_log`
--
ALTER TABLE `ax_tbl_admin_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ax_tbl_email`
--
ALTER TABLE `ax_tbl_email`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `ax_tbl_fund_request`
--
ALTER TABLE `ax_tbl_fund_request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `ax_tbl_level_income`
--
ALTER TABLE `ax_tbl_level_income`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26510;

--
-- AUTO_INCREMENT for table `ax_tbl_news`
--
ALTER TABLE `ax_tbl_news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ax_tbl_nonworking`
--
ALTER TABLE `ax_tbl_nonworking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34523;

--
-- AUTO_INCREMENT for table `ax_tbl_pack`
--
ALTER TABLE `ax_tbl_pack`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `ax_tbl_popup`
--
ALTER TABLE `ax_tbl_popup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ax_tbl_profile`
--
ALTER TABLE `ax_tbl_profile`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=210;

--
-- AUTO_INCREMENT for table `ax_tbl_request`
--
ALTER TABLE `ax_tbl_request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=485;

--
-- AUTO_INCREMENT for table `ax_tbl_royalti_percent`
--
ALTER TABLE `ax_tbl_royalti_percent`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `ax_tbl_servicess`
--
ALTER TABLE `ax_tbl_servicess`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ax_tbl_support`
--
ALTER TABLE `ax_tbl_support`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ax_tbl_topup`
--
ALTER TABLE `ax_tbl_topup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=561;

--
-- AUTO_INCREMENT for table `ax_tbl_wallet`
--
ALTER TABLE `ax_tbl_wallet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ax_tbl_wallet_fund`
--
ALTER TABLE `ax_tbl_wallet_fund`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=998;

--
-- AUTO_INCREMENT for table `booster_wallet`
--
ALTER TABLE `booster_wallet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cron_test`
--
ALTER TABLE `cron_test`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `daily_royal`
--
ALTER TABLE `daily_royal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `direct_wallet`
--
ALTER TABLE `direct_wallet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `fastest_incomee_wallet`
--
ALTER TABLE `fastest_incomee_wallet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `global_auto`
--
ALTER TABLE `global_auto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `latset_news`
--
ALTER TABLE `latset_news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rank_table`
--
ALTER TABLE `rank_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reg_table`
--
ALTER TABLE `reg_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=589;

--
-- AUTO_INCREMENT for table `reward_wallet`
--
ALTER TABLE `reward_wallet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `roi_wallet`
--
ALTER TABLE `roi_wallet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=561;

--
-- AUTO_INCREMENT for table `salary_pack`
--
ALTER TABLE `salary_pack`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_ax_email_varification`
--
ALTER TABLE `tbl_ax_email_varification`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `test_w`
--
ALTER TABLE `test_w`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_rank_staus`
--
ALTER TABLE `user_rank_staus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `video_adds_gen_user`
--
ALTER TABLE `video_adds_gen_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `video_watch_times`
--
ALTER TABLE `video_watch_times`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5476;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
