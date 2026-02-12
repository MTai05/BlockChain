-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th2 10, 2026 lúc 10:38 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `mystic_coffee`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `wallet_address` varchar(100) DEFAULT NULL,
  `tx_hash` varchar(100) DEFAULT NULL,
  `amount_eth` decimal(20,8) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `product_name`, `wallet_address`, `tx_hash`, `amount_eth`, `status`, `created_at`) VALUES
(1, 'Huyền Thoại Đen', '0xf58ea22c570ded3253cb34f80ae8cfb6a7056282', '0x77a867b58e7837357d68d8229006745ee64ff68d7cc8fe7e459abbb6eb5b528f', 0.00010000, 'Completed', '2026-02-09 14:14:49'),
(2, 'Thái Nguyên  (x1)', '0xf58ea22c570ded3253cb34f80ae8cfb6a7056282', '0x42804a422f34e0d926b3031aef03e4e7547ee650adcd58884401e0a68c71783c', 0.00010000, 'Completed', '2026-02-09 15:11:19'),
(3, 'Ánh Trăng Cầu Đất (x1)', '0xf58ea22c570ded3253cb34f80ae8cfb6a7056282', '0x359dd123e44e9b484736e27c30e4f3fe337493568e0f1a6a45fab17cad251b8b', 0.00010000, 'Completed', '2026-02-09 15:22:59'),
(4, 'Ánh Trăng Cầu Đất (x5)', '0xf58ea22c570ded3253cb34f80ae8cfb6a7056282', '0x2e9ea6ddb852d9589f4abdcabfd59149a27e7c93b2a7a5c7887f27e13a4ab801', 0.00050000, 'Completed', '2026-02-09 15:25:23'),
(5, 'Ánh Trăng Cầu Đất (x1)', '0xf58ea22c570ded3253cb34f80ae8cfb6a7056282', '0x21e40e2371b905b3fd86e8e1615d695f8ae9d6b5bb028bae843592824e896504', 0.00010000, 'Completed', '2026-02-09 15:45:24'),
(6, 'Thái Nguyên  (x1)', '0xf58ea22c570ded3253cb34f80ae8cfb6a7056282', '0x21e40e2371b905b3fd86e8e1615d695f8ae9d6b5bb028bae843592824e896504', 0.00010000, 'Completed', '2026-02-09 15:45:24'),
(7, 'Ánh Trăng Cầu Đất (x4)', '0xf58ea22c570ded3253cb34f80ae8cfb6a7056282', '0xff071fbd6027638ff6ff4a8e6db3144069daed229fdfcb6ecdc592c43cd1bd0d', 0.00040000, 'Completed', '2026-02-10 08:00:28'),
(8, 'Máy pha cà phê Italy (x1)', '0xf58ea22c570ded3253cb34f80ae8cfb6a7056282', '0x2e5e3af8cba674618f8165b142c69eea0409da1737666e684481f518dd492c25', 0.00100000, 'Completed', '2026-02-10 09:05:45'),
(9, 'Ánh Trăng Cầu Đất (x1)', '0xf58ea22c570ded3253cb34f80ae8cfb6a7056282', '0x2e5e3af8cba674618f8165b142c69eea0409da1737666e684481f518dd492c25', 0.00010000, 'Completed', '2026-02-10 09:05:45'),
(10, 'Máy đánh cà phê  (x1)', '0xf58ea22c570ded3253cb34f80ae8cfb6a7056282', '0xb33915472008a766619979d7d4d9849788c72abb0da85d3079e1f363ecd28d29', 0.00050000, 'Completed', '2026-02-10 09:07:14'),
(11, 'Ánh Trăng Cầu Đất (x1)', '0xf58ea22c570ded3253cb34f80ae8cfb6a7056282', '0xb33915472008a766619979d7d4d9849788c72abb0da85d3079e1f363ecd28d29', 0.00010000, 'Completed', '2026-02-10 09:07:14'),
(12, 'Máy pha cà phê Italy (x1)', '0xf58ea22c570ded3253cb34f80ae8cfb6a7056282', '0xb33915472008a766619979d7d4d9849788c72abb0da85d3079e1f363ecd28d29', 0.00100000, 'Completed', '2026-02-10 09:07:14');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price_eth` decimal(10,4) DEFAULT NULL,
  `origin_id` varchar(100) DEFAULT NULL,
  `image_url` text DEFAULT NULL,
  `category` varchar(50) DEFAULT 'coffee',
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `name`, `price_eth`, `origin_id`, `image_url`, `category`, `description`) VALUES
(1, 'Huyền Thoại Đen', 0.0001, 'TX-MYSTIC-001', 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e', 'coffee', 'Huyền thoại của làng cà phê'),
(2, 'Ánh Trăng Cầu Đất', 0.0001, 'TX-MYSTIC-002', 'https://images.unsplash.com/photo-1580933073521-dc49ac0d4e6a', 'coffee', 'Hương vị của quý tộc'),
(7, 'Thái Nguyên ', 0.0001, 'TX-MYSTIC-003', 'https://caphethainguyen.com/wp-content/uploads/2021/04/bot-1-scaled.jpg', 'coffee', 'Đặc sản Thái Nguyên'),
(8, 'Máy đánh cà phê ', 0.0005, 'TO-MYSTIC-005', 'https://vinmart365.com/wp-content/uploads/2024/04/cca9fedb5d5c6902c36905377a352f86.jpg', 'tools', 'Chính hàng ,tiêu chuẩn'),
(9, 'Máy pha cà phê Italy', 0.0010, 'TO-MYSTIC-001', 'https://vinmart365.com/wp-content/uploads/2024/04/cca9fedb5d5c6902c36905377a352f86.jpg', 'tools', 'Nhập khẩu chính hàng từ Italy');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', '20082005');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
