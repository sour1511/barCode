-- phpMyAdmin SQL Dump
-- version 4.9.5deb2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 23, 2022 at 06:44 PM
-- Server version: 8.0.28-0ubuntu0.20.04.3
-- PHP Version: 7.4.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `TradeTnex`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_buy_response`
--

CREATE TABLE `tbl_buy_response` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `json_response` json NOT NULL,
  `status` int NOT NULL COMMENT '0 - failure, 1 - success',
  `cdate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_currency`
--

CREATE TABLE `tbl_currency` (
  `id` int NOT NULL,
  `currency_type` varchar(255) NOT NULL,
  `cdate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` int NOT NULL COMMENT '0 - not active, 1 - active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_currency`
--

INSERT INTO `tbl_currency` (`id`, `currency_type`, `cdate`, `status`) VALUES
(1, 'USD to INR', '2022-03-03 06:38:07', 1),
(2, 'EURO to INR', '2022-03-03 06:38:22', 1),
(3, 'PONDS to INR', '2022-03-03 06:39:03', 1),
(4, 'YAN to INR', '2022-03-03 06:39:03', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_currency_settings`
--

CREATE TABLE `tbl_currency_settings` (
  `id` int NOT NULL,
  `currency_type_id` int NOT NULL,
  `trade_type` int NOT NULL COMMENT '1 = buy 2 = sell',
  `cost_per_lot` int NOT NULL,
  `material_order_type` int NOT NULL COMMENT '1 = Limit 2 = Market  3 = Stop Loss',
  `maximum_per_lot` int NOT NULL,
  `dynamic_value` float NOT NULL,
  `cdate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_currency_settings`
--

INSERT INTO `tbl_currency_settings` (`id`, `currency_type_id`, `trade_type`, `cost_per_lot`, `material_order_type`, `maximum_per_lot`, `dynamic_value`, `cdate`) VALUES
(1, 1, 1, 200, 0, 1000, 2.1, '2022-03-03 11:15:47'),
(2, 3, 1, 1000, 0, 2000, 2.5, '2022-03-03 11:28:04'),
(3, 4, 1, 5000, 0, 10000, 2.5, '2022-03-03 11:29:50'),
(4, 2, 1, 5000, 0, 200, 2.5, '2022-03-03 11:56:23'),
(5, 2, 1, 1200, 0, 1000, 0, '2022-03-03 12:02:10'),
(6, 4, 2, 4444, 0, 333, 0, '2022-03-03 12:02:34');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_group`
--

CREATE TABLE `tbl_group` (
  `id` int NOT NULL,
  `gname` text NOT NULL,
  `cdate` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_group`
--

INSERT INTO `tbl_group` (`id`, `gname`, `cdate`) VALUES
(1, 'Test', '2022-03-21 19:05:23'),
(2, 'John group', '2022-03-22 11:24:53'),
(3, 'David group', '2022-03-22 11:25:20');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_login_session`
--

CREATE TABLE `tbl_login_session` (
  `id` int NOT NULL,
  `auth_token` text NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `status` int NOT NULL COMMENT '0 - not active, 1 - active',
  `cdate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_login_session`
--

INSERT INTO `tbl_login_session` (`id`, `auth_token`, `user_id`, `status`, `cdate`) VALUES
(1, 'AFASDFSDAFASFDSAFSAFDASFDFASFAFSADFSADFF', 'GUREWQ', 0, '2022-03-04 11:28:51');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_orgnization`
--

CREATE TABLE `tbl_orgnization` (
  `id` int NOT NULL,
  `org_name` varchar(255) NOT NULL,
  `org_email` varchar(255) NOT NULL,
  `org_password` varchar(255) NOT NULL,
  `logo` varchar(255) NOT NULL,
  `website` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` int NOT NULL DEFAULT '0' COMMENT '1 = activate, 0 = de-activate',
  `cdate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_orgnization`
--

INSERT INTO `tbl_orgnization` (`id`, `org_name`, `org_email`, `org_password`, `logo`, `website`, `description`, `status`, `cdate`) VALUES
(1, 'Tnex', 'tnex@gmail.com', 'Tnex@123', '0b6205947c5c8c3f822befd6f8e89c4a.jpg', '', '', 1, '2022-02-26 06:27:54'),
(42, 'SKS Technologies Pvt Ltd', 'sks@gmail.com', 'sks@123', '0b6205947c5c8c3f822befd6f8e89c4a.jpg', 'test.com', 'IT firm', 0, '2022-03-02 12:29:50'),
(43, 'test', 'test@gmail.com', 'test@123', 'ad15bb65f9226727124f0015443c44d1.png', 'test.com', 'test', 1, '2022-03-23 06:20:21'),
(44, 'David', 'david@gmail.com', 'david@123', 'd0e1ca20f4e27fc0e14bfca0e898cec5.png', 'david.com', 'test', 0, '2022-03-23 11:57:49'),
(45, 'Joh', 'joh@gmail.com', 'joh@123', 'c937a3539cf6604ceed0c62b879086b5.jpg', 'john.com', 'asfdasdfasdfasdf', 0, '2022-03-23 12:03:19'),
(46, 'Ramesh', 'ramesh@gmail.com', 'ramesh@123', 'bd1a398c8eecedfcb6c9d8f9e6bcaef1.png', 'ramesh.com', 'ramesh company', 0, '2022-03-23 12:05:52'),
(47, 'Rohan', 'rohan@gmail.com', 'rohan@123', '3a80d1f3b44e7152bee210b8d1770442.png', 'rohan.com', 'Rohan orgnization', 0, '2022-03-23 12:07:59'),
(48, 'TestDavid', 'testdavid@gmail.com', 'test@123', '42f7331c249c6b31607c1f0c1f4fdd87.png', 'test.com', 'tasdasfdafasfs', 0, '2022-03-23 12:09:26'),
(49, 'dogra', 'dogra@gmail.com', 'dogra@123', 'bb3a0becb45effa18770cecae1356043.png', 'dogra.com', 'asdfasdfasfafsdasdf', 0, '2022-03-23 12:11:33'),
(50, 'asdfasdf', 'asdf@gmail.com', 'asfdasdf', '06fc1fdefde0c06869095fef0d3f0cfe.png', 'asdfasdf', 'asdfasfasdf', 1, '2022-03-23 12:13:16'),
(51, 'asdfasdf', 'asdf@gmail.cosdfm', 'asfddsa', 'f198e4307a3b2498f508f3267adc26f8.png', 'asdfadsf', 'asdfadsfafdasdf', 1, '2022-03-23 12:14:30'),
(52, 'testOrg', 'testorg@gmail.com', 'tets@123', 'b1b73071f58124612f15af3f4c8490e6.png', 'testorg.com', 'pune', 0, '2022-03-23 12:33:55'),
(53, 'TestOrgnization', 'test@gmail.com', 'test@123', 'c1eb8c8bea46428262d85855ce1364a8.png', 'testorg.com', 'test orgnization', 0, '2022-03-23 12:36:06'),
(54, 'Orgnization', 'orgnization@gmail.com', 'org@123', 'a980d3dbe2afe42b36a4094d48268568.png', 'org.com', 'orgnization ', 1, '2022-03-23 12:37:48'),
(55, 'orgnization unit', 'orgni@gmail.com', 'sourabh@123', '49a40f9b0bd72d297fbc10c66b7f7d51.png', 'orgnization.com', 'test organisation', 1, '2022-03-23 12:41:29');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_roles`
--

CREATE TABLE `tbl_roles` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `cdate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_roles`
--

INSERT INTO `tbl_roles` (`id`, `name`, `description`, `cdate`) VALUES
(1, 'Super Admin', 'System admin of the system with all access', '2022-02-26 06:26:55'),
(2, 'Org Admin', 'Orgnization admin with all org access', '2022-02-26 06:27:36');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sale_response`
--

CREATE TABLE `tbl_sale_response` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `json_response` json NOT NULL,
  `status` int NOT NULL COMMENT '0 - failure, 1 - success',
  `cdate` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_system_users`
--

CREATE TABLE `tbl_system_users` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` int NOT NULL COMMENT '0 - not active, 1 - active',
  `role_id` int NOT NULL,
  `cdate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_system_users`
--

INSERT INTO `tbl_system_users` (`id`, `name`, `email`, `password`, `status`, `role_id`, `cdate`) VALUES
(1, 'Admin', 'admin@gmail.com', 'admin@123', 2, 1, '2022-02-26 06:33:05'),
(2, 'SuperAdmin', 'superadmin@gmail.com', 'super@123', 1, 1, '2022-02-26 06:33:05');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

CREATE TABLE `tbl_users` (
  `id` int NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `mobno` varchar(255) NOT NULL,
  `trial_period` int NOT NULL DEFAULT '30',
  `activation_date` datetime DEFAULT NULL,
  `subscription_period` datetime DEFAULT NULL,
  `status` int NOT NULL,
  `cdate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `org_id` int DEFAULT NULL,
  `client_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_users`
--

INSERT INTO `tbl_users` (`id`, `user_id`, `fname`, `lname`, `email`, `password`, `mobno`, `trial_period`, `activation_date`, `subscription_period`, `status`, `cdate`, `org_id`, `client_code`) VALUES
(1, 'GUREWQ', 'Sourabh', 'Sharma', 'sourabh.sharma@dogratech.com', 'sourabh@123', '8421197788', 30, NULL, NULL, 0, '2022-03-04 11:28:51', 42, NULL),
(2, 'ASWER', 'John', 'Dev', 'john.dev@gmail.com', 'john@123', '8421197788', 30, NULL, NULL, 0, '2022-03-04 11:28:51', 42, NULL),
(3, 'BHHSE', 'Rohan', 'Dev', 'Rohan.dev@gmail.com', 'rohan@123', '8421197788', 30, NULL, NULL, 0, '2022-03-04 11:28:51', 42, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users_groups`
--

CREATE TABLE `tbl_users_groups` (
  `id` int NOT NULL,
  `group_id` int NOT NULL,
  `user_id` int NOT NULL,
  `cdate` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_users_groups`
--

INSERT INTO `tbl_users_groups` (`id`, `group_id`, `user_id`, `cdate`) VALUES
(1, 1, 1, '2022-03-21 19:05:23'),
(2, 1, 2, '2022-03-21 19:05:23'),
(3, 1, 3, '2022-03-21 19:05:23'),
(4, 2, 1, '2022-03-22 11:24:53'),
(5, 3, 1, '2022-03-22 11:25:20'),
(6, 3, 2, '2022-03-22 11:25:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_currency`
--
ALTER TABLE `tbl_currency`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_currency_settings`
--
ALTER TABLE `tbl_currency_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_group`
--
ALTER TABLE `tbl_group`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_login_session`
--
ALTER TABLE `tbl_login_session`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_orgnization`
--
ALTER TABLE `tbl_orgnization`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_roles`
--
ALTER TABLE `tbl_roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_system_users`
--
ALTER TABLE `tbl_system_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_users`
--
ALTER TABLE `tbl_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_users_groups`
--
ALTER TABLE `tbl_users_groups`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_currency`
--
ALTER TABLE `tbl_currency`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_currency_settings`
--
ALTER TABLE `tbl_currency_settings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_group`
--
ALTER TABLE `tbl_group`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_login_session`
--
ALTER TABLE `tbl_login_session`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_orgnization`
--
ALTER TABLE `tbl_orgnization`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `tbl_roles`
--
ALTER TABLE `tbl_roles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_system_users`
--
ALTER TABLE `tbl_system_users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_users_groups`
--
ALTER TABLE `tbl_users_groups`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
