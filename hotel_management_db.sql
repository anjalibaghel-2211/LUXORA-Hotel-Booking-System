-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2026 at 09:59 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hotel_management_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL,
  `check_in_date` date NOT NULL,
  `check_out_date` date NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `booking_status` enum('Pending','Confirmed','Cancelled') DEFAULT 'Confirmed',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `refund_status` varchar(30) DEFAULT 'Not Eligible'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `user_id`, `room_id`, `check_in_date`, `check_out_date`, `total_price`, `booking_status`, `created_at`, `refund_status`) VALUES
(1, 4, 2, '2026-12-11', '2026-12-12', 2500.00, 'Cancelled', '2026-12-02 13:50:12', 'Not Eligible'),
(2, 4, 1, '2026-12-10', '2026-12-15', 9000.00, 'Confirmed', '2026-12-02 14:32:32', 'Not Eligible'),
(3, 4, 2, '2026-12-26', '2026-12-27', 2500.00, 'Confirmed', '2026-12-02 14:36:28', 'Not Eligible'),
(4, 4, 6, '2026-12-19', '2026-12-30', 33000.00, 'Confirmed', '2026-12-03 03:56:12', 'Not Eligible'),
(5, 8, 7, '2026-12-10', '2026-12-11', 2000.00, 'Confirmed', '2026-12-08 16:38:25', 'Not Eligible'),
(6, 8, 7, '2026-12-09', '2026-12-10', 2000.00, 'Cancelled', '2026-12-08 17:09:45', 'Not Eligible'),
(7, 8, 1, '2026-12-09', '2026-12-10', 1800.00, 'Confirmed', '2026-12-08 17:10:49', 'Not Eligible'),
(8, 14, 1, '2026-12-17', '2026-12-18', 1800.00, 'Confirmed', '2026-12-13 15:04:38', 'Not Eligible'),
(9, 8, 2, '2026-12-14', '2026-12-15', 2500.00, 'Confirmed', '2026-12-13 16:00:45', 'Not Eligible'),
(10, 13, 4, '2026-12-17', '2026-12-18', 3500.00, 'Cancelled', '2026-12-13 16:23:49', 'Refund Processed'),
(11, 15, 6, '2026-12-15', '2026-12-17', 6000.00, 'Confirmed', '2026-12-14 14:18:01', 'Not Eligible'),
(12, 15, 3, '2026-12-15', '2026-12-17', 10000.00, 'Confirmed', '2026-12-14 14:30:22', 'Not Eligible'),
(13, 17, 3, '2026-12-17', '2026-12-20', 15000.00, 'Confirmed', '2026-12-16 13:31:50', 'Not Eligible'),
(14, 18, 4, '2026-12-17', '2026-12-18', 3500.00, 'Confirmed', '2026-12-16 13:45:02', 'Not Eligible');

-- --------------------------------------------------------

--
-- Table structure for table `food_items`
--

CREATE TABLE `food_items` (
  `food_id` int(11) NOT NULL,
  `food_name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `food_type` varchar(20) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `food_items`
--

INSERT INTO `food_items` (`food_id`, `food_name`, `description`, `category`, `food_type`, `price`, `image`, `status`) VALUES
(1, 'Paneer Butter Masala', 'Soft paneer cubes cooked in a rich, creamy tomato and butter gravy.', 'Lunch', 'Veg', 320.00, '', 'Available'),
(2, 'Masala Dosa', 'Crispy South Indian dosa filled with spiced potato masala, served with chutney and sambhar.', 'Breakfast', 'Veg', 120.00, '', 'Available'),
(3, 'Aloo Paratha', 'Traditional Indian flatbread stuffed with spiced mashed potatoes.', 'Breakfast', 'Veg', 80.00, '', 'Available'),
(4, 'Paneer Paratha', 'Soft whole wheat paratha stuffed with seasoned paneer, served with curd.', 'Breakfast', 'Veg', 100.00, '', 'Available'),
(5, 'Idli Sambhar', 'Soft steamed rice cakes served with hot sambhar and coconut chutney.', 'Breakfast', 'Veg', 90.00, '', 'Available'),
(6, 'Veg Sandwich', 'Fresh bread filled with vegetables, cheese and flavorful sauces.', 'Breakfast', 'Veg', 110.00, '', 'Available'),
(7, 'Poha', 'Light and fluffy flattened rice cooked with onions, peanuts and mild spices.', 'Breakfast', 'Veg', 70.00, '', 'Available'),
(8, 'Dal Makhani', 'Slow-cooked black lentils prepared with butter, cream and aromatic spices.', 'Lunch', 'Veg', 300.00, '', 'Available'),
(9, 'Shahi Paneer', 'Paneer cubes cooked in a royal creamy gravy with mild spices.', 'Lunch', 'Veg', 300.00, '', 'Available'),
(10, 'Veg Biryani', 'Fragrant basmati rice cooked with fresh vegetables and aromatic spices.', 'Lunch', 'Veg', 200.00, '', 'Available'),
(11, 'Butter Naan', 'Soft Indian bread baked in a tandoor and topped with butter.', 'Lunch', 'Veg', 60.00, '', 'Available'),
(12, 'Chicken Biryani', 'Aromatic basmati rice layered with spiced chicken and traditional biryani flavor', 'Lunch', 'Non-Veg', 350.00, '', 'Available'),
(13, 'Kadai Paneer', 'Paneer cooked with capsicum, onions and freshly ground kadai spices.', 'Dinner', 'Veg', 280.00, '', 'Available'),
(14, 'Mix Veg', 'Seasonal vegetables cooked together in a flavorful Indian gravy.', 'Dinner', 'Veg', 219.89, '', 'Available'),
(15, 'Dal Tadka', 'Yellow lentils tempered with garlic, cumin, tomatoes and Indian spices.', 'Dinner', 'Veg', 180.00, '', 'Available'),
(16, 'Chicken Curry', 'Tender chicken pieces cooked in a traditional onion-tomato gravy.', 'Dinner', 'Non-Veg', 400.00, '', 'Available'),
(17, 'Tandoori Roti', 'Traditional whole wheat bread freshly baked in a clay oven.', 'Dinner', 'Veg', 35.00, '', 'Available'),
(18, 'Jeera Rice', 'Steamed basmati rice flavored with roasted cumin seeds.', 'Dinner', 'Veg', 150.00, '', 'Available'),
(19, 'Veg Steamed Momos', 'Soft dumplings filled with finely chopped vegetables, served with spicy red chutney.', 'Snacks', 'Veg', 100.00, '', 'Available'),
(20, 'Paneer Momos', 'Steamed dumplings filled with seasoned paneer and vegetables.', 'Snacks', 'Veg', 140.00, '', 'Available'),
(21, 'Chicken Momos', 'Steamed dumplings filled with seasoned minced chicken, served with spicy chutney.', 'Snacks', 'Non-Veg', 150.00, '', 'Available'),
(22, 'French Fries', '', 'Snacks', 'Veg', 120.00, '', 'Available'),
(23, 'Veg Spring Roll', '', 'Snacks', 'Veg', 150.00, '', 'Available'),
(24, 'Cheese Sandwich', '', 'Snacks', 'Veg', 140.00, '', 'Available'),
(25, 'Hakka Noodles', '', 'Snacks', 'Veg', 180.00, '', 'Available'),
(26, 'Tea', '', 'Beverages', 'Veg', 30.00, '', 'Available'),
(27, 'Coffee', '', 'Beverages', 'Veg', 60.00, '', 'Available'),
(28, 'Cold Coffee', '', 'Beverages', 'Veg', 120.00, '', 'Available'),
(29, 'Fresh Lime Soda', '', 'Beverages', 'Veg', 80.00, '', 'Available'),
(30, 'Mango Shake', '', 'Beverages', 'Veg', 110.00, '', 'Available'),
(31, 'Pav Bhaji', 'butter pav with teekha bhaji', 'Dinner', 'Veg', 100.00, '', 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `food_orders`
--

CREATE TABLE `food_orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_type` varchar(30) NOT NULL,
  `room_id` int(11) DEFAULT NULL,
  `table_number` varchar(20) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `order_status` varchar(30) DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `food_orders`
--

INSERT INTO `food_orders` (`order_id`, `user_id`, `order_type`, `room_id`, `table_number`, `total_amount`, `order_status`, `created_at`) VALUES
(1, 15, 'Restaurant Dine-in', NULL, '2', 400.00, 'Preparing', '2026-12-14 17:18:25'),
(2, 15, 'Restaurant Dine-in', NULL, '7', 340.00, 'Pending', '2026-12-14 17:29:29'),
(3, 17, 'Room Service', 3, NULL, 1390.00, 'Preparing', '2026-12-16 13:36:13'),
(4, 18, 'Room Service', 4, NULL, 210.00, 'Pending', '2026-12-16 13:46:31'),
(5, 17, 'Room Service', 3, NULL, 250.00, 'Pending', '2026-12-16 15:24:15');

-- --------------------------------------------------------

--
-- Table structure for table `food_order_items`
--

CREATE TABLE `food_order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `food_id` int(11) NOT NULL,
  `food_name` varchar(150) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `food_order_items`
--

INSERT INTO `food_order_items` (`order_item_id`, `order_id`, `food_id`, `food_name`, `quantity`, `price`) VALUES
(1, 1, 6, 'Veg Sandwich', 2, 110.00),
(2, 1, 25, 'Hakka Noodles', 1, 180.00),
(3, 2, 2, 'Masala Dosa', 1, 120.00),
(4, 2, 6, 'Veg Sandwich', 2, 110.00),
(5, 3, 1, 'Paneer Butter Masala', 1, 320.00),
(6, 3, 3, 'Aloo Paratha', 1, 80.00),
(7, 3, 5, 'Idli Sambhar', 1, 90.00),
(8, 3, 6, 'Veg Sandwich', 1, 110.00),
(9, 3, 11, 'Butter Naan', 1, 60.00),
(10, 3, 15, 'Dal Tadka', 1, 180.00),
(11, 3, 18, 'Jeera Rice', 1, 150.00),
(12, 3, 20, 'Paneer Momos', 1, 140.00),
(13, 3, 23, 'Veg Spring Roll', 1, 150.00),
(14, 3, 30, 'Mango Shake', 1, 110.00),
(15, 4, 25, 'Hakka Noodles', 1, 180.00),
(16, 4, 26, 'Tea', 1, 30.00),
(17, 5, 3, 'Aloo Paratha', 2, 80.00),
(18, 5, 5, 'Idli Sambhar', 1, 90.00);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `review` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `user_id`, `booking_id`, `rating`, `review`, `created_at`) VALUES
(1, 8, 7, 5, 'The room was comfortable and the overall experience was very good.', '2026-12-13 15:41:43'),
(2, 8, 5, 5, 'The stay was wonderful and comfortable. The room was clean, well-maintained and beautifully arranged. The overall experience was pleasant, and the hotel provided a relaxing atmosphere. I really enjoyed my stay and would definitely recommend this hotel to others.', '2026-12-13 15:42:03');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `room_id` int(11) NOT NULL,
  `room_number` varchar(10) NOT NULL,
  `room_type` enum('Single','Double','Suite','Deluxe') DEFAULT NULL,
  `price_per_night` decimal(10,2) NOT NULL,
  `status` enum('Available','Maintenance') DEFAULT 'Available',
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`room_id`, `room_number`, `room_type`, `price_per_night`, `status`, `description`) VALUES
(1, '101', 'Single', 1800.00, 'Available', 'Comfortable single room'),
(2, '102', 'Double', 2500.00, 'Available', 'Spacious double room'),
(3, '103', 'Suite', 5000.00, 'Available', 'Luxury suite with premium facilities'),
(4, '104', 'Deluxe', 3500.00, 'Available', 'Deluxe room with modern amenities'),
(6, '105', 'Double', 3000.00, 'Available', '	Comfortable room with AC'),
(7, '106', 'Single', 2000.00, 'Available', 'Comfortable single room');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('guest','admin') DEFAULT 'guest',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `account_status` enum('Active','Inactive') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password_hash`, `role`, `created_at`, `account_status`) VALUES
(1, 'Laxmi\r\n', 'anjalibaghel2211@gmail.com', '$2y$10$CiIoozs81.Q5oZjXGzjFoe7wj1ejBObALtKI5TZbhxXmCog0KbuXi', 'guest', '2026-12-02 06:39:14', 'Active'),
(3, 'sonam', 'anjali@gmail.com', '$2y$10$JB6JFwgLjn1xk/DaPJTtxud99VQjzz9JI4rwOC8Tl.AKJQtb52vau', 'guest', '2026-12-02 06:40:42', 'Active'),
(4, 'Anjali Baghel', 'anjalibaghel22@gmail.com', '$2y$10$tbsV8Ipe29bowGqBrWsRyOtFjbmWQFHqBl/GDHoMkv/U2WAJ3I5PC', 'admin', '2026-12-02 06:42:26', 'Active'),
(6, 'Tanu\r\n', 'a@gmail.com', '$2y$10$Bo6UZGp6YOoSAfinreYo5OAUx4TZyh0yCqxMme9xc8x5NLcZwGA5y', 'guest', '2026-12-02 13:56:40', 'Active'),
(7, 'saniya sharma', 'saniya@gmail.com', '$2y$10$BHLJrSek6ZmRB7o0.sEWdOTE5UuoLLn8iiLxryqmeG8ArHjvgA8cS', 'guest', '2026-12-03 06:51:54', 'Active'),
(8, 'sneha\r\n', 'anjalibaghel@gmail.com', '$2y$10$drWchCfRYnHkQS69H5zkJeHmtddrP82eBLetrFv5iIIthlsYrpKVK', 'guest', '2026-12-08 16:21:02', 'Active'),
(10, 'anjali', 'anjalii@gmail.com', '$2y$10$Kl69tp6.xkbMtdQNz9KNxeHxuuLDEryXFeRCal4mqrfzKlQvtuqLG', 'guest', '2026-12-10 06:11:21', 'Active'),
(11, 'shreyaa', 'shreya@gmail.com', '$2y$10$OK8c2bWBMChsedvOb3XEfOdyxdOJpHDg42YsLJ6Z5llUtXh0JA7B2', 'guest', '2026-12-12 15:01:47', 'Inactive'),
(13, 'anju', 'anju@gmail.com', '$2y$10$FQ/T9bs6RAOuuOwD/MNiJOdWvIsVezHYqHKt6eJrAumRzqWJcCVqK', 'guest', '2026-12-12 16:32:35', 'Active'),
(14, 'kabir', 'kabir@gmail.com', '$2y$10$o7YmiLu/93sOuHf4.S/JjeQC94so6MuZxw5vTxRD4Cs6oGEBdvNs.', 'guest', '2026-12-13 14:20:08', 'Active'),
(15, 'geeeta', 'geeta@gmail.com', '$2y$10$X7ExRJkG5WFP9LVZSn0Q.eKw8eLTkQFStYD4LeKFsudR5lJAAZBBe', 'guest', '2026-12-14 14:16:50', 'Active'),
(17, 'kabir', 'kabir1@gmail.com', '$2y$10$t8.5bBRm.Bvg5t.HzP7tgeottxIc5I9f/LlF4HC66ghjqbdg1geUe', 'guest', '2026-12-16 13:29:50', 'Active'),
(18, 'ritu', 'ritu@gmail.com', '$2y$10$MgbT0uEJz8.Km9IORNW.tO7BYE0t0KaPZIH1WdFJkuTdhwhMNVJzm', 'guest', '2026-12-16 13:43:26', 'Active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `food_items`
--
ALTER TABLE `food_items`
  ADD PRIMARY KEY (`food_id`);

--
-- Indexes for table `food_orders`
--
ALTER TABLE `food_orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `food_order_items`
--
ALTER TABLE `food_order_items`
  ADD PRIMARY KEY (`order_item_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`room_id`),
  ADD UNIQUE KEY `room_number` (`room_number`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `food_items`
--
ALTER TABLE `food_items`
  MODIFY `food_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `food_orders`
--
ALTER TABLE `food_orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `food_order_items`
--
ALTER TABLE `food_order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `room_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`room_id`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
