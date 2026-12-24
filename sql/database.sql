-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 24, 2026 at 09:54 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `perla_booking`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `booking_date` date NOT NULL,
  `booking_time` time NOT NULL,
  `duration_minutes` int(11) NOT NULL,
  `status` enum('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `service_id`, `booking_date`, `booking_time`, `duration_minutes`, `status`, `created_at`) VALUES
(1, 8, 1, '2026-11-13', '11:00:00', 45, 'completed', '2026-12-14 20:06:27'),
(2, 8, 2, '2026-12-01', '12:00:00', 90, 'completed', '2026-12-14 20:06:27'),
(3, 8, 3, '2026-12-16', '11:00:00', 30, 'pending', '2026-12-14 20:06:27'),
(4, 8, 4, '2026-12-19', '13:00:00', 45, 'cancelled', '2026-12-14 20:06:27'),
(5, 9, 5, '2026-11-12', '11:00:00', 30, 'completed', '2026-12-14 20:06:27'),
(6, 9, 6, '2026-11-30', '12:00:00', 90, 'completed', '2026-12-14 20:06:27'),
(7, 9, 7, '2026-12-17', '11:00:00', 45, 'confirmed', '2026-12-14 20:06:27'),
(8, 9, 8, '2026-12-20', '13:00:00', 60, 'cancelled', '2026-12-14 20:06:27'),
(9, 10, 9, '2026-11-11', '11:00:00', 30, 'completed', '2026-12-14 20:06:27'),
(10, 10, 10, '2026-11-29', '12:00:00', 45, 'completed', '2026-12-14 20:06:27'),
(11, 10, 11, '2026-12-18', '11:00:00', 45, 'pending', '2026-12-14 20:06:27'),
(12, 10, 12, '2026-12-21', '13:00:00', 15, 'cancelled', '2026-12-14 20:06:27'),
(13, 11, 13, '2026-11-10', '11:00:00', 45, 'completed', '2026-12-14 20:06:27'),
(14, 11, 14, '2026-11-28', '12:00:00', 30, 'completed', '2026-12-14 20:06:27'),
(15, 11, 15, '2026-12-19', '11:00:00', 60, 'confirmed', '2026-12-14 20:06:27'),
(16, 11, 16, '2026-12-22', '13:00:00', 30, 'cancelled', '2026-12-14 20:06:27'),
(17, 12, 17, '2026-11-09', '11:00:00', 30, 'completed', '2026-12-14 20:06:27'),
(18, 12, 18, '2026-11-27', '12:00:00', 45, 'completed', '2026-12-14 20:06:27'),
(19, 12, 19, '2026-12-20', '11:00:00', 30, 'pending', '2026-12-14 20:06:27'),
(20, 12, 20, '2026-12-23', '13:00:00', 30, 'cancelled', '2026-12-14 20:06:27'),
(21, 13, 21, '2026-11-08', '11:00:00', 30, 'completed', '2026-12-14 20:06:27'),
(22, 13, 22, '2026-11-26', '12:00:00', 30, 'completed', '2026-12-14 20:06:27'),
(23, 13, 23, '2026-12-21', '11:00:00', 60, 'confirmed', '2026-12-14 20:06:27'),
(24, 13, 24, '2026-12-24', '13:00:00', 30, 'cancelled', '2026-12-14 20:06:27'),
(25, 14, 25, '2026-11-07', '11:00:00', 45, 'completed', '2026-12-14 20:06:27'),
(26, 14, 26, '2026-11-25', '12:00:00', 45, 'completed', '2026-12-14 20:06:27'),
(27, 14, 27, '2026-12-22', '11:00:00', 90, 'pending', '2026-12-14 20:06:27'),
(28, 14, 28, '2026-12-25', '13:00:00', 60, 'cancelled', '2026-12-14 20:06:27'),
(29, 15, 29, '2026-11-06', '11:00:00', 30, 'completed', '2026-12-14 20:06:27'),
(30, 15, 30, '2026-11-24', '12:00:00', 45, 'completed', '2026-12-14 20:06:27'),
(31, 15, 31, '2026-12-23', '11:00:00', 45, 'confirmed', '2026-12-14 20:06:27'),
(32, 15, 32, '2026-12-26', '13:00:00', 30, 'cancelled', '2026-12-14 20:06:27'),
(33, 16, 1, '2026-11-05', '11:00:00', 45, 'completed', '2026-12-14 20:06:27'),
(34, 16, 2, '2026-11-23', '12:00:00', 90, 'completed', '2026-12-14 20:06:27'),
(35, 16, 3, '2026-12-24', '11:00:00', 30, 'pending', '2026-12-14 20:06:27'),
(36, 16, 4, '2026-12-27', '13:00:00', 45, 'cancelled', '2026-12-14 20:06:27'),
(37, 17, 5, '2026-11-04', '11:00:00', 30, 'completed', '2026-12-14 20:06:27'),
(38, 17, 6, '2026-11-22', '12:00:00', 90, 'completed', '2026-12-14 20:06:27'),
(39, 17, 7, '2026-12-25', '11:00:00', 45, 'confirmed', '2026-12-14 20:06:27'),
(40, 17, 8, '2026-12-28', '13:00:00', 60, 'cancelled', '2026-12-14 20:06:27'),
(41, 8, 1, '2026-12-16', '13:45:00', 45, 'pending', '2026-12-14 21:57:26');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(201) NOT NULL,
  `email` varchar(190) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'Hala Khalil', 'Hala@perla.com', 'Booking question', 'Can I change my appointment time?', '2026-12-14 20:06:27'),
(2, 'Reem Sami', 'Reem@perla.com', 'Service information', 'Could you share more details about the available services?', '2026-12-14 20:06:27'),
(3, 'Aya Mansour', 'Aya@perla.com', 'Opening hours', 'Are there any evening appointments available?', '2026-12-14 20:06:27'),
(4, 'Farah Ali', 'Farah@perla.com', 'Website feedback', 'The booking process is easy to use.', '2026-12-14 20:06:27'),
(5, 'Leen Hasan', 'Leen@perla.com', 'Account help', 'How can I update my profile details?', '2026-12-14 20:06:27'),
(6, 'Dana Nabil', 'Dana@perla.com', 'Appointment request', 'Can I view available appointments for next week?', '2026-12-14 20:06:27'),
(7, 'Jana Adel', 'Jana@perla.com', 'Salon listing', 'How can a provider list a new salon?', '2026-12-14 20:06:27'),
(8, 'Mariam Fadi', 'Mariam@perla.com', 'Recommendation feedback', 'I would like to see more services in my city.', '2026-12-14 20:06:27');

-- --------------------------------------------------------

--
-- Table structure for table `salons`
--

CREATE TABLE `salons` (
  `id` int(11) NOT NULL,
  `provider_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `category` enum('women','clinic') NOT NULL,
  `location` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `image` varchar(255) DEFAULT NULL,
  `opening_time` time NOT NULL DEFAULT '09:00:00',
  `closing_time` time NOT NULL DEFAULT '18:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `salons`
--

INSERT INTO `salons` (`id`, `provider_id`, `name`, `category`, `location`, `price`, `image`, `opening_time`, `closing_time`) VALUES
(1, 2, 'Rose Studio', 'women', 'Amman - Sweifieh', 10.00, NULL, '09:00:00', '19:00:00'),
(2, 3, 'Luna Beauty', 'women', 'Amman - Khalda', 12.00, NULL, '10:00:00', '20:00:00'),
(3, 4, 'Jasmine Salon', 'women', 'Irbid - University District', 5.00, NULL, '09:00:00', '18:00:00'),
(4, 5, 'Pearl Beauty', 'women', 'Zarqa - City Center', 8.00, NULL, '09:00:00', '18:00:00'),
(5, 6, 'Glow Clinic', 'clinic', 'Amman - Shmeisani', 15.00, NULL, '09:00:00', '17:00:00'),
(6, 7, 'Azure Clinic', 'clinic', 'Aqaba - City Center', 15.00, NULL, '10:00:00', '18:00:00'),
(7, 2, 'Orchid Salon', 'women', 'Amman - Abdoun', 15.00, NULL, '10:00:00', '19:00:00'),
(8, 6, 'Bloom Clinic', 'clinic', 'Amman - Jubeiha', 15.00, NULL, '09:00:00', '17:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `salon_id` int(11) NOT NULL,
  `provider_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` enum('female_salon','beauty_clinic') NOT NULL,
  `duration_minutes` int(11) NOT NULL DEFAULT 30,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `salon_id`, `provider_id`, `name`, `description`, `price`, `category`, `duration_minutes`, `created_at`) VALUES
(1, 1, 2, 'Haircut & Styling', 'Hair styling and trim', 15.00, 'female_salon', 45, '2026-12-14 20:06:27'),
(2, 1, 2, 'Hair Coloring', 'Hair color consultation and coloring', 45.00, 'female_salon', 90, '2026-12-14 20:06:27'),
(3, 1, 2, 'Manicure', 'Nail shaping and polish', 10.00, 'female_salon', 30, '2026-12-14 20:06:27'),
(4, 1, 2, 'Hair Treatment', 'Conditioning hair treatment', 20.00, 'female_salon', 45, '2026-12-14 20:06:27'),
(5, 2, 3, 'Blow Dry', 'Wash and blow dry', 12.00, 'female_salon', 30, '2026-12-14 20:06:27'),
(6, 2, 3, 'Bridal Hair Styling', 'Event hair styling', 50.00, 'female_salon', 90, '2026-12-14 20:06:27'),
(7, 2, 3, 'Pedicure', 'Foot and nail care', 15.00, 'female_salon', 45, '2026-12-14 20:06:27'),
(8, 2, 3, 'Makeup', 'Occasion makeup', 35.00, 'female_salon', 60, '2026-12-14 20:06:27'),
(9, 3, 4, 'Haircut', 'Haircut and finishing', 10.00, 'female_salon', 30, '2026-12-14 20:06:27'),
(10, 3, 4, 'Hair Styling', 'Styling for everyday occasions', 15.00, 'female_salon', 45, '2026-12-14 20:06:27'),
(11, 3, 4, 'Gel Manicure', 'Gel polish service', 18.00, 'female_salon', 45, '2026-12-14 20:06:27'),
(12, 3, 4, 'Eyebrow Shaping', 'Brow grooming', 5.00, 'female_salon', 15, '2026-12-14 20:06:27'),
(13, 4, 5, 'Hair Wash & Style', 'Wash and style', 12.00, 'female_salon', 45, '2026-12-14 20:06:27'),
(14, 4, 5, 'Classic Manicure', 'Classic nail care', 8.00, 'female_salon', 30, '2026-12-14 20:06:27'),
(15, 4, 5, 'Evening Makeup', 'Makeup for events', 30.00, 'female_salon', 60, '2026-12-14 20:06:27'),
(16, 4, 5, 'Hair Mask', 'Conditioning hair mask', 15.00, 'female_salon', 30, '2026-12-14 20:06:27'),
(17, 5, 6, 'Skin Consultation', 'Appointment with a qualified practitioner', 20.00, 'beauty_clinic', 30, '2026-12-14 20:06:27'),
(18, 5, 6, 'Facial Cleansing', 'Professional cleansing appointment', 30.00, 'beauty_clinic', 45, '2026-12-14 20:06:27'),
(19, 5, 6, 'Laser Consultation', 'Consultation about available laser services', 25.00, 'beauty_clinic', 30, '2026-12-14 20:06:27'),
(20, 5, 6, 'Skin Follow-up', 'Follow-up appointment', 15.00, 'beauty_clinic', 30, '2026-12-14 20:06:27'),
(21, 6, 7, 'Aesthetic Consultation', 'Appointment to discuss aesthetic services', 25.00, 'beauty_clinic', 30, '2026-12-14 20:06:27'),
(22, 6, 7, 'Skin Assessment', 'Professional skin assessment appointment', 20.00, 'beauty_clinic', 30, '2026-12-14 20:06:27'),
(23, 6, 7, 'Facial Care', 'Non-invasive facial care appointment', 35.00, 'beauty_clinic', 60, '2026-12-14 20:06:27'),
(24, 6, 7, 'Follow-up Consultation', 'Follow-up with a practitioner', 15.00, 'beauty_clinic', 30, '2026-12-14 20:06:27'),
(25, 7, 2, 'Hair Styling', 'Hair styling appointment', 18.00, 'female_salon', 45, '2026-12-14 20:06:27'),
(26, 7, 2, 'Nail Art', 'Decorative nail polish', 15.00, 'female_salon', 45, '2026-12-14 20:06:27'),
(27, 7, 2, 'Hair Coloring', 'Hair coloring appointment', 40.00, 'female_salon', 90, '2026-12-14 20:06:27'),
(28, 7, 2, 'Makeup', 'Special occasion makeup', 30.00, 'female_salon', 60, '2026-12-14 20:06:27'),
(29, 8, 6, 'Skin Consultation', 'Consultation with a practitioner', 20.00, 'beauty_clinic', 30, '2026-12-14 20:06:27'),
(30, 8, 6, 'Facial Cleansing', 'Cleansing appointment', 25.00, 'beauty_clinic', 45, '2026-12-14 20:06:27'),
(31, 8, 6, 'Aesthetic Assessment', 'Consultation and assessment', 30.00, 'beauty_clinic', 45, '2026-12-14 20:06:27'),
(32, 8, 6, 'Follow-up', 'Follow-up appointment', 15.00, 'beauty_clinic', 30, '2026-12-14 20:06:27');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(201) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `role` enum('customer','provider','admin') NOT NULL DEFAULT 'customer',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `first_name`, `last_name`, `email`, `password`, `phone`, `birth_date`, `city`, `role`, `created_at`) VALUES
(1, 'Perla Admin', 'Perla', 'Admin', 'admin@perla.com', '$2y$10$6als15.jin3QvddJLQpfIOj4L99Tnyfnn5ptuja3nJHLdyE35V9y6', NULL, NULL, 'Amman', 'admin', '2026-12-14 20:06:27'),
(2, 'Lina Nasser', 'Lina', 'Nasser', 'Lina@perla.com', '$2y$10$D.2wCDphAYKJyySmtydDduJnr6AcV6eOAeOiFYOAKWlskCDdVM3ZG', NULL, NULL, 'Amman', 'provider', '2026-12-14 20:06:27'),
(3, 'Maya Haddad', 'Maya', 'Haddad', 'Maya@perla.com', '$2y$12$6VI3vVUpjOVH0F4ITzqWW.gu.cm5gcrg4A.5yVKNvQxqNXptkEdd6', NULL, NULL, 'Amman', 'provider', '2026-12-14 20:06:27'),
(4, 'Nour Saleh', 'Nour', 'Saleh', 'Nour@perla.com', '$2y$12$tCRRZN8HezOfVXqN/PDX7.BMLM16Bg6LGs0ytQz1IdUMcFkyIOP1e', NULL, NULL, 'Irbid', 'provider', '2026-12-14 20:06:27'),
(5, 'Dalia Omar', 'Dalia', 'Omar', 'Dalia@perla.com', '$2y$12$RUZPhKdYD9lCSLLvzremZuqm8k8imKmI6GR5DyB8uIARPoSJxEV82', NULL, NULL, 'Zarqa', 'provider', '2026-12-14 20:06:27'),
(6, 'Sara Kamal', 'Sara', 'Kamal', 'Sara@perla.com', '$2y$12$9XbepE/rqrruFxCqXt1aTuljFrohS.LAPIE/6AUNef3MIVsF0lPSK', NULL, NULL, 'Amman', 'provider', '2026-12-14 20:06:27'),
(7, 'Rana Yousef', 'Rana', 'Yousef', 'Rana@perla.com', '$2y$12$6RipNqI72QZOqGAp.r1c6Oc7F3zRsljlj.ieDFoWV3BO1StM9nGUa', NULL, NULL, 'Aqaba', 'provider', '2026-12-14 20:06:27'),
(8, 'Hala Khalil', 'Hala', 'Khalil', 'Hala@perla.com', '$2y$10$XgJeb.LMMkhJemHJy3VGIeHkR6h4aX1uP36zU2tDI2i6Z7UqvQGBu', NULL, '1998-05-14', 'Amman', 'customer', '2026-12-14 20:06:27'),
(9, 'Reem Sami', 'Reem', 'Sami', 'Reem@perla.com', '$2y$12$cmwpB7HdDNc5lbUv.R42IudLrtdPb/Ono1MiXfMqn4kALWFD2U3Pm', NULL, '1998-05-14', 'Amman', 'customer', '2026-12-14 20:06:27'),
(10, 'Aya Mansour', 'Aya', 'Mansour', 'Aya@perla.com', '$2y$12$o51M4LL6kICj1sGSHP8/IeHN5eXc7XPaInt5U9BNyl3XOLKQHn0MC', NULL, '1998-05-14', 'Irbid', 'customer', '2026-12-14 20:06:27'),
(11, 'Farah Ali', 'Farah', 'Ali', 'Farah@perla.com', '$2y$12$TtgNlLqMzqieANj4ZAarbeKOwz5HANbHFUkoKwkcc..R8FuaNA0.m', NULL, '1998-05-14', 'Zarqa', 'customer', '2026-12-14 20:06:27'),
(12, 'Leen Hasan', 'Leen', 'Hasan', 'Leen@perla.com', '$2y$12$bbpPeB0sKT8wX5ZpUGK0tu5XH35bmzTj6ZidGiHKtTzfwCGnq3GTm', NULL, '1998-05-14', 'Amman', 'customer', '2026-12-14 20:06:27'),
(13, 'Dana Nabil', 'Dana', 'Nabil', 'Dana@perla.com', '$2y$12$r74wV5AcOcg5oj4UyV4/Zu2i./OzYTP7tFon91BIlN7vZJz7pZPf6', NULL, '1998-05-14', 'Aqaba', 'customer', '2026-12-14 20:06:27'),
(14, 'Jana Adel', 'Jana', 'Adel', 'Jana@perla.com', '$2y$12$bTWjQdo4nIXN8cZ9ibcH0e6RFwHo4foGUjK6CUg2ePyB6w83wixWa', NULL, '1998-05-14', 'Irbid', 'customer', '2026-12-14 20:06:27'),
(15, 'Mariam Fadi', 'Mariam', 'Fadi', 'Mariam@perla.com', '$2y$12$d3kkK1nS9TCXAhfAaAqO2e5F7rsNsICAW3PafY1xSdvkzuPxGD2jm', NULL, '1998-05-14', 'Madaba', 'customer', '2026-12-14 20:06:27'),
(16, 'Salma Tariq', 'Salma', 'Tariq', 'Salma@perla.com', '$2y$12$yZaxqQ/TOD6aYRNIMrtEyO.vCoOo9kvOm5s5Qekoj1yXL856z1qTa', NULL, '1998-05-14', 'Amman', 'customer', '2026-12-14 20:06:27'),
(17, 'Yasmin Zaid', 'Yasmin', 'Zaid', 'Yasmin@perla.com', '$2y$12$DP3t8EeoJ28ahqvKcZU3TuxC/5W/k1.5O8D9OwrD9sN2Qh1DsNfYi', NULL, '1998-05-14', 'Salt', 'customer', '2026-12-14 20:06:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `user_id` (`user_id`,`booking_date`,`booking_time`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `salons`
--
ALTER TABLE `salons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `provider_id` (`provider_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `salon_id` (`salon_id`),
  ADD KEY `provider_id` (`provider_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `salons`
--
ALTER TABLE `salons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`);

--
-- Constraints for table `salons`
--
ALTER TABLE `salons`
  ADD CONSTRAINT `salons_ibfk_1` FOREIGN KEY (`provider_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_ibfk_1` FOREIGN KEY (`salon_id`) REFERENCES `salons` (`id`),
  ADD CONSTRAINT `services_ibfk_2` FOREIGN KEY (`provider_id`) REFERENCES `users` (`id`);
COMMIT;

