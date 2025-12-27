-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 18, 2025 at 04:30 PM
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
-- Database: `contact_info`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `subject` varchar(150) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `submitted_at`) VALUES
(1, 'tinhtunoo', 'tto@gmail.com', 'How to cook eggs', 'I don\'t know how to cook the egg. Should I need to put boil it fast or just crack i.', '2025-05-13 16:49:54'),
(6, 'Sarah Khan', 'sarah.khan.4444@gmail.com', 'Recipe Request for Healthy Lunch Ideas', 'Hi FoodFusion Team,\r\nI love your recipes! Could you please share some healthy lunch options that are quick to make for busy weekdays? Especially interested in high-protein vegetarian meals. Thanks in advance!', '2025-05-16 09:38:48'),
(7, ' Ahmed Raza', 'ahmed.raza@marketinghub.co', 'Collaboration Opportunity with FoodFusion', 'Dear FoodFusion,\r\nI represent a digital marketing agency interested in collaborating with you for a sponsored video campaign. We\'d love to discuss how we can partner to promote local food brands through your platform. Please let us know a convenient time for a call.', '2025-05-16 09:39:28'),
(8, 'Maria Sheikh', 'maria.sheikh90@gmail.com', 'Thank You for the Delicious Chicken Biryani Recipe!', 'Hello FoodFusion Team,\r\nJust wanted to thank you for your Chicken Biryani recipe. I tried it last weekend, and it turned out amazing! The video instructions were super easy to follow. Keep up the great work!', '2025-05-16 09:40:04'),
(9, 'Mike Ross', 'Mike123@gmail.com', 'Exploring Culinary Creativity with FoodFusion', 'Hi FoodFusion Team,\r\nI’ve been diving into the world of home cooking lately, and your platform has quickly become my go-to for inspiration. The variety of global recipes, combined with the community-driven approach, is exactly what someone like me — juggling a busy schedule but passionate about food — needs.', '2025-05-18 13:48:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
