-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 04, 2026 at 02:29 PM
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
-- Database: `audit_db`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `GetMasterItemDetails` ()   BEGIN
    SELECT m.item_id,
           m.item_number,
           m.item_desc,
           m.itemclass_id,
           c.itemclass_name,
           m.base_uom_id,
           bu.uom_name AS base_uom_name,
           m.purch_uom_id,
           pu.uom_name AS purch_uom_name,
           m.qty_purch_uom,
           m.standart_cost,
           m.current_cost,
           m.price_list,
           m.item_category_id,
           cat.item_category_name,
           m.outlet_id,
           o.outlet_name
    FROM master_item m
    LEFT JOIN item_class c
        ON m.itemclass_id = c.itemclass_id
    LEFT JOIN uom bu
        ON m.base_uom_id = bu.uom_id
    LEFT JOIN uom pu
        ON m.purch_uom_id = pu.uom_id
    LEFT JOIN item_category cat
        ON m.item_category_id = cat.item_category_id
    LEFT JOIN outlet o
        ON m.outlet_id = o.outlet_id
    ORDER BY m.created_at DESC;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `audit_visit`
--

CREATE TABLE `audit_visit` (
  `audit_id` int(11) NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `item_number` varchar(50) NOT NULL,
  `periode_bulan` date NOT NULL COMMENT 'Gunakan tanggal 1 setiap bulannya, misal 2026-01-01 untuk Januari 2026',
  `periode_start` date NOT NULL COMMENT 'Awal periode pemakaian, misal 2026-01-01',
  `periode_end` date NOT NULL COMMENT 'Akhir periode pemakaian, misal 2026-01-31',
  `end_balance` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `receiving` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `sales` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `qty_pemakaian` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `qty_waste` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `soh_system` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `audit_qty` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `data_usage`
--

CREATE TABLE `data_usage` (
  `du_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `qty` decimal(18,2) NOT NULL DEFAULT 0.00,
  `usage_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `item_category`
--

CREATE TABLE `item_category` (
  `item_category_id` int(11) NOT NULL,
  `item_category_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item_category`
--

INSERT INTO `item_category` (`item_category_id`, `item_category_name`, `created_at`, `updated_at`) VALUES
(1, 'MBG', '2026-07-19 18:39:27', '2026-07-31 16:56:51'),
(2, 'Beverage', '2026-07-19 18:39:27', '2026-07-19 18:39:27'),
(3, 'Packaging', '2026-07-19 18:39:27', '2026-07-19 18:39:27'),
(4, 'Cleaning Supplies', '2026-07-26 18:10:38', '2026-07-26 18:10:38'),
(5, 'Merchandise hero', '2026-07-26 18:10:38', '2026-07-31 16:56:26');

-- --------------------------------------------------------

--
-- Table structure for table `item_class`
--

CREATE TABLE `item_class` (
  `itemclass_id` int(11) NOT NULL,
  `itemclass_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item_class`
--

INSERT INTO `item_class` (`itemclass_id`, `itemclass_name`, `created_at`, `updated_at`) VALUES
(1, 'Raw Materialjdjjdl', '2026-07-19 18:39:27', '2026-07-30 16:55:41'),
(2, 'Finished Goods', '2026-07-19 18:39:27', '2026-07-19 18:39:27'),
(3, 'Suppliesjj', '2026-07-19 18:39:27', '2026-07-30 17:01:48'),
(4, 'Consumables', '2026-07-26 18:10:38', '2026-07-26 18:10:38'),
(5, 'Assets', '2026-07-26 18:10:38', '2026-07-26 18:10:38'),
(6, 'test', '2026-07-27 14:10:17', '2026-07-27 14:10:17'),
(10, 'mmmddxx', '2026-07-27 17:22:27', '2026-07-27 18:18:48'),
(12, 'yeyeyeyeye', '2026-07-27 17:34:15', '2026-07-27 17:34:15');

-- --------------------------------------------------------

--
-- Table structure for table `master_item`
--

CREATE TABLE `master_item` (
  `item_id` int(11) NOT NULL,
  `item_number` varchar(50) NOT NULL,
  `item_desc` varchar(255) NOT NULL,
  `itemclass_id` int(11) NOT NULL,
  `base_uom_id` int(11) NOT NULL,
  `purch_uom_id` int(11) NOT NULL,
  `standart_cost` decimal(18,2) DEFAULT 0.00,
  `current_cost` decimal(18,2) DEFAULT 0.00,
  `qty_purch_uom` int(11) DEFAULT 1,
  `price_list` decimal(18,2) DEFAULT 0.00,
  `item_category_id` int(11) NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_item`
--

INSERT INTO `master_item` (`item_id`, `item_number`, `item_desc`, `itemclass_id`, `base_uom_id`, `purch_uom_id`, `standart_cost`, `current_cost`, `qty_purch_uom`, `price_list`, `item_category_id`, `outlet_id`, `created_at`, `updated_at`) VALUES
(1, 'ITM-001', 'Beras Premium', 1, 2, 2, 15000.00, 15500.00, 1, 18000.00, 1, 1, '2026-07-19 18:39:27', '2026-07-19 18:39:27'),
(2, 'ITM-002', 'Sirup Vanilla', 1, 3, 4, 80000.00, 85000.00, 12, 100000.00, 2, 1, '2026-07-19 18:39:27', '2026-07-19 18:39:27'),
(3, 'ITM-003', 'Gelas Plastik 16oz', 3, 1, 4, 500.00, 550.00, 1000, 750.00, 3, 2, '2026-07-19 18:39:27', '2026-07-19 18:39:27'),
(4, 'ITM-004', 'Biji Kopi Arabica 1Kg', 1, 6, 2, 120000.00, 125000.00, 1, 150000.00, 2, 2, '2026-07-26 18:10:39', '2026-08-02 17:40:31'),
(5, 'ITM-005', 'Sabun Cuci Piring 5L', 4, 3, 3, 45000.00, 46000.00, 1, 50000.00, 4, 3, '2026-07-26 18:10:39', '2026-07-26 18:10:39'),
(6, 'ITM-006', 'Kaos Seragam Karyawan', 5, 1, 1, 75000.00, 75000.00, 1, 0.00, 5, 4, '2026-07-26 18:10:39', '2026-07-26 18:10:39'),
(7, 'ITM-007', 'Gula Pasir 1 Kg', 1, 2, 5, 14000.00, 14500.00, 20, 16000.00, 1, 3, '2026-07-26 18:10:39', '2026-07-26 18:10:39'),
(8, 'MBG-001', 'MBG Makan Bergiji GoodGame', 4, 6, 4, 0.00, 0.00, 990, 0.00, 1, 2, '2026-08-02 17:42:45', '2026-08-02 17:42:45');

-- --------------------------------------------------------

--
-- Table structure for table `movement`
--

CREATE TABLE `movement` (
  `movement_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `qty` decimal(18,2) NOT NULL DEFAULT 0.00,
  `note` text DEFAULT NULL,
  `remark` enum('Waste','Pemakaian') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `outlet`
--

CREATE TABLE `outlet` (
  `outlet_id` int(11) NOT NULL,
  `outlet_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `outlet`
--

INSERT INTO `outlet` (`outlet_id`, `outlet_name`, `created_at`, `updated_at`) VALUES
(1, 'Outlet Jakarta Pusat', '2026-07-19 18:39:27', '2026-07-19 18:39:27'),
(2, 'Outlet Bekasi Barat hiu', '2026-07-19 18:39:27', '2026-07-31 16:37:30'),
(3, 'Outlet Bandung', '2026-07-26 18:10:38', '2026-07-26 18:10:38'),
(4, 'Outlet Surabaya', '2026-07-26 18:10:38', '2026-07-26 18:10:38');

-- --------------------------------------------------------

--
-- Table structure for table `receiving`
--

CREATE TABLE `receiving` (
  `receiving_id` int(11) NOT NULL,
  `pop_receipt_number` varchar(30) NOT NULL,
  `pop_type` varchar(30) NOT NULL,
  `receipt_date` date NOT NULL,
  `po_number` varchar(30) NOT NULL,
  `item_number` varchar(50) NOT NULL,
  `item_description` varchar(255) NOT NULL,
  `qty_shipped` decimal(12,4) DEFAULT 0.0000,
  `qty_invoiced` decimal(12,4) DEFAULT 0.0000,
  `u_of_m` varchar(15) NOT NULL,
  `unit_cost` decimal(15,2) DEFAULT 0.00,
  `extended_cost` decimal(15,2) DEFAULT 0.00,
  `vendor_id` varchar(20) NOT NULL,
  `vendor_name` varchar(150) NOT NULL,
  `posting_status` varchar(20) NOT NULL,
  `posted_user_id` varchar(50) NOT NULL,
  `item_class_code` varchar(30) DEFAULT NULL,
  `clas_flag` varchar(30) DEFAULT NULL,
  `item_category` varchar(50) DEFAULT NULL,
  `qty_uom` decimal(12,4) DEFAULT 1.0000,
  `outlet` varchar(20) NOT NULL,
  `qty_return` decimal(12,4) DEFAULT 0.0000
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `resep`
--

CREATE TABLE `resep` (
  `resep_id` int(11) NOT NULL,
  `item_resep_code` varchar(50) NOT NULL,
  `resep_desc` varchar(255) DEFAULT NULL,
  `itemCode` varchar(50) NOT NULL,
  `final_weight` decimal(12,4) NOT NULL DEFAULT 0.0000,
  `initial_weight` decimal(12,4) NOT NULL DEFAULT 0.0000,
  `waste` decimal(5,2) NOT NULL DEFAULT 0.00,
  `uom_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`) VALUES
(1, 'Superadmin'),
(2, 'Auditor'),
(3, 'Staff Outlet');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `sales_id` int(11) NOT NULL,
  `no_invoice` varchar(30) NOT NULL,
  `item_number` varchar(30) NOT NULL,
  `item_description` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `unit_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `extended_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `soh`
--

CREATE TABLE `soh` (
  `soh_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `outlet_id` int(11) NOT NULL,
  `qty` decimal(18,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `soh`
--

INSERT INTO `soh` (`soh_id`, `item_id`, `outlet_id`, `qty`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 50.00, '2026-08-03 18:06:42', '2026-08-03 18:06:42'),
(2, 2, 1, 15.00, '2026-08-03 18:06:42', '2026-08-03 18:06:42'),
(3, 3, 1, 200.00, '2026-08-03 18:06:42', '2026-08-03 18:06:42'),
(4, 1, 2, 30.00, '2026-08-03 18:06:42', '2026-08-03 18:06:42'),
(5, 2, 2, 10.00, '2026-08-03 18:06:42', '2026-08-03 18:06:42'),
(6, 3, 2, 500.00, '2026-08-03 18:06:42', '2026-08-03 18:06:42');

-- --------------------------------------------------------

--
-- Table structure for table `uom`
--

CREATE TABLE `uom` (
  `uom_id` int(11) NOT NULL,
  `uom_name` varchar(30) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `uom`
--

INSERT INTO `uom` (`uom_id`, `uom_name`, `created_at`, `updated_at`) VALUES
(1, 'PCS', '2026-07-19 18:39:27', '2026-07-19 18:39:27'),
(2, 'KG', '2026-07-19 18:39:27', '2026-07-19 18:39:27'),
(3, 'LITER', '2026-07-19 18:39:27', '2026-07-19 18:39:27'),
(4, 'BOX', '2026-07-19 18:39:27', '2026-07-19 18:39:27'),
(5, 'PACK', '2026-07-26 18:10:38', '2026-07-26 18:10:38'),
(6, 'GRAM', '2026-07-26 18:10:38', '2026-07-26 18:10:38'),
(8, 'ompreng MBG', '2026-07-31 17:00:26', '2026-07-31 17:00:37');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role_id` int(11) NOT NULL,
  `outlet_id` int(11) DEFAULT NULL,
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `full_name`, `role_id`, `outlet_id`, `status`) VALUES
(13, 'super_budi', 'budi123', 'Budi Santoso', 1, NULL, 'Active'),
(14, 'audit_siti', 'siti123', 'Siti Aminah', 2, NULL, 'Active'),
(15, 'staff_shlmp', 'staff123', 'Andi Pratama', 3, 1, 'Active'),
(16, 'staff_resign', 'rahasia123', 'Doni Kurniawan', 3, 1, 'Inactive');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_visit`
--
ALTER TABLE `audit_visit`
  ADD PRIMARY KEY (`audit_id`),
  ADD KEY `fk_auditvisit_outlet` (`outlet_id`),
  ADD KEY `fk_auditvisit_item` (`item_number`);

--
-- Indexes for table `data_usage`
--
ALTER TABLE `data_usage`
  ADD PRIMARY KEY (`du_id`),
  ADD KEY `fk_usage_item` (`item_id`),
  ADD KEY `fk_usage_outlet` (`outlet_id`);

--
-- Indexes for table `item_category`
--
ALTER TABLE `item_category`
  ADD PRIMARY KEY (`item_category_id`),
  ADD UNIQUE KEY `item_category_name` (`item_category_name`);

--
-- Indexes for table `item_class`
--
ALTER TABLE `item_class`
  ADD PRIMARY KEY (`itemclass_id`),
  ADD UNIQUE KEY `itemclass_name` (`itemclass_name`);

--
-- Indexes for table `master_item`
--
ALTER TABLE `master_item`
  ADD PRIMARY KEY (`item_id`),
  ADD UNIQUE KEY `item_number` (`item_number`),
  ADD KEY `fk_masteritem_itemclass` (`itemclass_id`),
  ADD KEY `fk_masteritem_baseuom` (`base_uom_id`),
  ADD KEY `fk_masteritem_purchuom` (`purch_uom_id`),
  ADD KEY `fk_masteritem_category` (`item_category_id`),
  ADD KEY `fk_masteritem_outlet` (`outlet_id`);

--
-- Indexes for table `movement`
--
ALTER TABLE `movement`
  ADD PRIMARY KEY (`movement_id`),
  ADD KEY `fk_movement_item` (`item_id`);

--
-- Indexes for table `outlet`
--
ALTER TABLE `outlet`
  ADD PRIMARY KEY (`outlet_id`),
  ADD UNIQUE KEY `outlet_name` (`outlet_name`);

--
-- Indexes for table `receiving`
--
ALTER TABLE `receiving`
  ADD PRIMARY KEY (`receiving_id`);

--
-- Indexes for table `resep`
--
ALTER TABLE `resep`
  ADD PRIMARY KEY (`resep_id`),
  ADD KEY `fk_resep_itemcode` (`itemCode`),
  ADD KEY `fk_resep_uom` (`uom_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`sales_id`);

--
-- Indexes for table `soh`
--
ALTER TABLE `soh`
  ADD PRIMARY KEY (`soh_id`),
  ADD UNIQUE KEY `uq_soh` (`item_id`,`outlet_id`),
  ADD KEY `fk_soh_outlet` (`outlet_id`);

--
-- Indexes for table `uom`
--
ALTER TABLE `uom`
  ADD PRIMARY KEY (`uom_id`),
  ADD UNIQUE KEY `uom_name` (`uom_name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `idx_username` (`username`),
  ADD KEY `fk_users_role` (`role_id`),
  ADD KEY `fk_users_outlet` (`outlet_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_visit`
--
ALTER TABLE `audit_visit`
  MODIFY `audit_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `data_usage`
--
ALTER TABLE `data_usage`
  MODIFY `du_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `item_category`
--
ALTER TABLE `item_category`
  MODIFY `item_category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `item_class`
--
ALTER TABLE `item_class`
  MODIFY `itemclass_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `master_item`
--
ALTER TABLE `master_item`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `movement`
--
ALTER TABLE `movement`
  MODIFY `movement_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `outlet`
--
ALTER TABLE `outlet`
  MODIFY `outlet_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `receiving`
--
ALTER TABLE `receiving`
  MODIFY `receiving_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `resep`
--
ALTER TABLE `resep`
  MODIFY `resep_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `sales_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `soh`
--
ALTER TABLE `soh`
  MODIFY `soh_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `uom`
--
ALTER TABLE `uom`
  MODIFY `uom_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_visit`
--
ALTER TABLE `audit_visit`
  ADD CONSTRAINT `fk_auditvisit_item` FOREIGN KEY (`item_number`) REFERENCES `master_item` (`item_number`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_auditvisit_outlet` FOREIGN KEY (`outlet_id`) REFERENCES `outlet` (`outlet_id`) ON UPDATE CASCADE;

--
-- Constraints for table `data_usage`
--
ALTER TABLE `data_usage`
  ADD CONSTRAINT `fk_usage_item` FOREIGN KEY (`item_id`) REFERENCES `master_item` (`item_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_usage_outlet` FOREIGN KEY (`outlet_id`) REFERENCES `outlet` (`outlet_id`) ON UPDATE CASCADE;

--
-- Constraints for table `master_item`
--
ALTER TABLE `master_item`
  ADD CONSTRAINT `fk_masteritem_baseuom` FOREIGN KEY (`base_uom_id`) REFERENCES `uom` (`uom_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_masteritem_category` FOREIGN KEY (`item_category_id`) REFERENCES `item_category` (`item_category_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_masteritem_itemclass` FOREIGN KEY (`itemclass_id`) REFERENCES `item_class` (`itemclass_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_masteritem_outlet` FOREIGN KEY (`outlet_id`) REFERENCES `outlet` (`outlet_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_masteritem_purchuom` FOREIGN KEY (`purch_uom_id`) REFERENCES `uom` (`uom_id`) ON UPDATE CASCADE;

--
-- Constraints for table `movement`
--
ALTER TABLE `movement`
  ADD CONSTRAINT `fk_movement_item` FOREIGN KEY (`item_id`) REFERENCES `master_item` (`item_id`) ON UPDATE CASCADE;

--
-- Constraints for table `resep`
--
ALTER TABLE `resep`
  ADD CONSTRAINT `fk_resep_itemcode` FOREIGN KEY (`itemCode`) REFERENCES `master_item` (`item_number`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_resep_uom` FOREIGN KEY (`uom_id`) REFERENCES `uom` (`uom_id`) ON UPDATE CASCADE;

--
-- Constraints for table `soh`
--
ALTER TABLE `soh`
  ADD CONSTRAINT `fk_soh_item` FOREIGN KEY (`item_id`) REFERENCES `master_item` (`item_id`),
  ADD CONSTRAINT `fk_soh_outlet` FOREIGN KEY (`outlet_id`) REFERENCES `outlet` (`outlet_id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_outlet` FOREIGN KEY (`outlet_id`) REFERENCES `outlet` (`outlet_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
