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
-- Database: `my_database`
--

-- --------------------------------------------------------

--
-- Table structure for table `comment`
--

CREATE TABLE `comment` (
  `comment_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comment`
--

INSERT INTO `comment` (`comment_id`, `post_id`, `user_id`, `content`, `created_at`) VALUES
(7, 9, 2, 'NICE !!!!!!', '2025-05-15 15:16:38'),
(8, 9, 2, 'NICE !!!!!!', '2025-05-15 15:18:22'),
(9, 9, 2, 'NICE !!!!!!', '2025-05-15 15:18:58'),
(10, 11, 1, 'Yammy Yammy', '2025-05-15 15:49:53'),
(11, 10, 1, '🤤🤤🤤', '2025-05-15 15:50:44'),
(12, 11, 3, 'Hungry :(', '2025-05-15 15:51:35'),
(13, 9, 3, 'Seee ya see ya', '2025-05-15 15:52:09');

-- --------------------------------------------------------

--
-- Table structure for table `like`
--

CREATE TABLE `like` (
  `like_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `like`
--

INSERT INTO `like` (`like_id`, `user_id`, `post_id`, `created_at`) VALUES
(8, 1, 9, '2025-05-15 14:46:35'),
(9, 2, 9, '2025-05-15 15:16:24'),
(10, 2, 10, '2025-05-15 15:47:15'),
(11, 2, 11, '2025-05-15 15:49:01'),
(12, 1, 11, '2025-05-15 15:49:42'),
(13, 1, 10, '2025-05-15 15:50:03'),
(14, 3, 11, '2025-05-15 15:51:38'),
(16, 3, 13, '2025-05-15 15:58:55'),
(17, 1, 14, '2025-05-16 00:32:34'),
(18, 3, 14, '2025-05-16 01:54:13'),
(19, 3, 10, '2025-05-16 01:54:24');

-- --------------------------------------------------------

--
-- Table structure for table `post`
--

CREATE TABLE `post` (
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `caption` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `post`
--

INSERT INTO `post` (`post_id`, `user_id`, `image`, `caption`, `created_at`) VALUES
(9, 1, 'carousel_3.jpg', 'wine event 2025', '2025-05-15 14:46:28'),
(10, 2, '4.jpg', 'Tohuuu delocious !!!!', '2025-05-15 15:47:11'),
(11, 2, '2.jpg', 'Wanna try somthing new??', '2025-05-15 15:48:55'),
(13, 3, '1.jpg', '😍😍😍', '2025-05-15 15:58:42'),
(14, 1, '', 'What is on your mind????', '2025-05-16 00:32:31');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password`) VALUES
(1, 'Tin Htun', 'Oo', 'tinhtun1999@gmail.com', '$2y$10$A9xst3CCJQ7RIdeP/TMFyuch3uNgy/FDq3ptaJ4D5iFAQjXzT01si'),
(2, 'Ye', 'Myint', 'YMK222@gmail.com', '$2y$10$eUedQnhixerICMdSOzCTwuQUBPdKEwURq/sxjLqYzNKfiPxdTQ7KS'),
(3, 'Sanine', 'Mon', 'Sanine123@gmail.com', '$2y$10$t.vLkIJG6SYgK5Ex/21Nwe6lWeZlKnb9WxSyHUCdLOLgKKR.siuWG'),
(9, 'Kaung Soe', 'Hein', 'ksh123@gmail.com', '$2y$10$9ABn2CgSPlDl2g56vfwn1ey1gt7/.ziVW7eusadRZrrce0kaW85Sa'),
(14, 'Wine', 'Wine', 'www123@gmail.com', '$2y$10$cpFQYhN//slONp72IBVrm.f4D6Mw5C0AELAIwrvTNoL.84piwcis6'),
(15, 'Mike', 'Ross', 'Mike123@gmail.com', '$2y$10$n5DS0Xjtea3ux2l4rXN3vuHRTjNE4Dfk2D4cHFAaVSvG8vYUo1s1K');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comment`
--
ALTER TABLE `comment`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `like`
--
ALTER TABLE `like`
  ADD PRIMARY KEY (`like_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `post_id` (`post_id`);

--
-- Indexes for table `post`
--
ALTER TABLE `post`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comment`
--
ALTER TABLE `comment`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `like`
--
ALTER TABLE `like`
  MODIFY `like_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `post`
--
ALTER TABLE `post`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comment`
--
ALTER TABLE `comment`
  ADD CONSTRAINT `comment_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `post` (`post_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comment_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `like`
--
ALTER TABLE `like`
  ADD CONSTRAINT `like_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `like_ibfk_2` FOREIGN KEY (`post_id`) REFERENCES `post` (`post_id`) ON DELETE CASCADE;

--
-- Constraints for table `post`
--
ALTER TABLE `post`
  ADD CONSTRAINT `post_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
