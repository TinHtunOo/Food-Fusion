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
-- Database: `food_recipes`
--

-- --------------------------------------------------------

--
-- Table structure for table `cuisine`
--

CREATE TABLE `cuisine` (
  `cuisine_id` int(11) NOT NULL,
  `cuisine_type` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cuisine`
--

INSERT INTO `cuisine` (`cuisine_id`, `cuisine_type`) VALUES
(1, 'Italian'),
(2, 'Mexican'),
(3, 'Indian'),
(4, 'Thai'),
(5, 'French'),
(6, 'Greek'),
(7, 'American'),
(8, 'Chinese'),
(9, 'Japanese'),
(10, 'Spanish'),
(11, 'Middle Eastern'),
(12, 'Peruvian'),
(13, 'British'),
(14, 'Hungarian'),
(17, 'Seafood'),
(18, 'German');

-- --------------------------------------------------------

--
-- Table structure for table `dietarypreference`
--

CREATE TABLE `dietarypreference` (
  `diet_id` int(11) NOT NULL,
  `diet_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dietarypreference`
--

INSERT INTO `dietarypreference` (`diet_id`, `diet_name`) VALUES
(1, 'Vegan'),
(2, 'Vegetarian'),
(3, 'Gluten-Free'),
(4, 'Keto'),
(5, 'Paleo'),
(6, 'High-Protein');

-- --------------------------------------------------------

--
-- Table structure for table `difficultylevel`
--

CREATE TABLE `difficultylevel` (
  `difficulty_level_id` int(11) NOT NULL,
  `level` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `difficultylevel`
--

INSERT INTO `difficultylevel` (`difficulty_level_id`, `level`) VALUES
(1, 'Easy'),
(2, 'Medium'),
(3, 'Hard'),
(4, 'Very Hard'),
(5, 'Expert');

-- --------------------------------------------------------

--
-- Table structure for table `recipe`
--

CREATE TABLE `recipe` (
  `recipe_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `cooking_time` int(11) DEFAULT NULL,
  `image` varchar(200) DEFAULT NULL,
  `difficulty_level_id` int(11) DEFAULT NULL,
  `cuisine_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recipe`
--

INSERT INTO `recipe` (`recipe_id`, `title`, `description`, `cooking_time`, `image`, `difficulty_level_id`, `cuisine_id`) VALUES
(1, 'Vegetable Stir-Fry', 'A colorful and nutritious stir-fry with mixed vegetables and a light soy sauce.', 20, 'Resources/Images/RecipeCollection/Chinese/1.jpg', 2, 8),
(2, 'Quinoa Salad', 'A light, fresh salad made with quinoa, vegetables, and a lemon dressing.', 20, 'Resources/Images/RecipeCollection/Chinese/2.jpg', 1, 8),
(3, 'Vegetarian Chili', 'A meatless chili made with a variety of beans, vegetables, and spices.', 50, 'Resources/Images/RecipeCollection/Chinese/3.jpg', 2, 8),
(4, 'Crispy Tofu Stir-Fry', 'Tofu cooked to crispy perfection with vegetables in a savory stir-fry sauce.', 30, 'Resources/Images/RecipeCollection/Chinese/4.jpg', 2, 8),
(5, 'Chicken Parmesan', 'A classic Italian dish with breaded chicken, marinara sauce, and melted cheese.', 30, 'Resources/Images/RecipeCollection/Italian/1.jpg', 3, 1),
(6, 'Spaghetti Aglio e Olio', 'A simple pasta dish made with garlic, olive oil, and chili flakes.', 15, 'Resources/Images/RecipeCollection/Italian/2.jpg', 2, 1),
(7, 'Margherita Pizza', 'A classic pizza topped with fresh tomatoes, mozzarella, and basil.', 20, 'Resources/Images/RecipeCollection/Italian/3.jpg', 2, 1),
(8, 'Stuffed Bell Peppers', 'Bell peppers stuffed with a savory mixture of rice, ground beef, and vegetables.', 40, 'Resources/Images/RecipeCollection/Italian/4.jpg', 3, 1),
(9, 'Mushroom Risotto', 'A creamy Italian rice dish cooked with mushrooms, garlic, and Parmesan.', 45, 'Resources/Images/RecipeCollection/Italian/5.jpg', 3, 1),
(10, 'Eggplant Parmesan', 'A vegetarian twist on the classic Parmesan, featuring breaded eggplant slices.', 35, 'Resources/Images/RecipeCollection/Italian/6.jpg', 2, 1),
(11, 'Pasta Carbonara', 'A creamy pasta dish with pancetta, eggs, and Parmesan cheese.', 30, 'Resources/Images/RecipeCollection/Italian/7.jpg', 2, 1),
(12, 'Baked Ziti', 'A cheesy pasta casserole baked with marinara sauce and mozzarella.', 45, 'Resources/Images/RecipeCollection/Italian/8.jpg', 2, 1),
(13, 'Pasta Primavera', 'A fresh pasta dish with vegetables and a light garlic olive oil sauce.', 30, 'Resources/Images/RecipeCollection/Italian/9.jpg', 2, 1),
(14, 'Beef Tacos', 'Authentic beef tacos filled with seasoned meat, topped with fresh salsa and cheese.', 25, 'Resources/Images/RecipeCollection/Mexican/1.jpg', 3, 2),
(15, 'Chili Con Carne', 'A spicy, flavorful chili made with ground beef, beans, and tomatoes.', 60, 'Resources/Images/RecipeCollection/Mexican/2.jpg', 3, 2),
(16, 'Beef Empanadas', 'Golden, flaky pastries filled with seasoned ground beef and vegetables.', 40, 'Resources/Images/RecipeCollection/Mexican/3.jpg', 2, 2),
(17, 'Chicken Tikka Masala', 'Tender chicken in a rich, spiced tomato-based curry sauce.', 40, 'Resources/Images/RecipeCollection/Indian/1.jpg', 3, 3),
(18, 'Lentil Soup', 'A hearty and filling soup made with lentils, tomatoes, and a blend of spices.', 40, 'Resources/Images/RecipeCollection/Indian/2.jpg', 2, 3),
(19, 'Vegetable Samosas', 'Crisp, golden pockets filled with spiced potatoes and peas, perfect as an appetizer.', 30, 'Resources/Images/RecipeCollection/Indian/3.jpg', 2, 3),
(20, 'Thai Green Curry', 'A fragrant curry with coconut milk, green curry paste, and tender chicken.', 40, 'Resources/Images/RecipeCollection/Thai/1.jpg', 3, 4),
(21, 'Pad Thai', 'A Thai stir-fried noodle dish with shrimp, peanuts, and a tangy tamarind sauce.', 25, 'Resources/Images/RecipeCollection/Thai/2.jpg', 3, 4),
(22, 'Tom Yum Soup', 'A spicy and sour Thai soup with shrimp, mushrooms, and fresh herbs.', 20, 'Resources/Images/RecipeCollection/Thai/3.jpg', 3, 4),
(23, 'Grilled Salmon', 'Perfectly grilled salmon with a fresh lemon dill sauce.', 25, 'Resources/Images/RecipeCollection/Seafood/1.jpg', 3, 17),
(24, 'Lobster Bisque', 'A creamy, rich soup made with lobster, cream, and aromatic herbs.', 60, 'Resources/Images/RecipeCollection/Seafood/2.jpg', 5, 17),
(25, 'Maki Sushi', 'Rolls of rice and seafood wrapped in nori, served with soy sauce and wasabi.', 35, 'Resources/Images/RecipeCollection/Japanese/1.jpg', 3, 9),
(26, 'Sushi Rolls', 'Fresh sushi rolls made with rice, nori, and a variety of fillings like tuna and avocado.', 35, 'Resources/Images/RecipeCollection/Japanese/2.jpg', 3, 9),
(27, 'Sushi Burrito', 'A fusion dish combining sushi and burrito with fresh fillings wrapped in seaweed.', 40, 'Resources/Images/RecipeCollection/Japanese/3.jpg', 3, 9),
(28, 'Beef Wellington', 'A rich and indulgent dish with tender beef wrapped in puff pastry.', 90, 'Resources/Images/RecipeCollection/French/1.jpg', 4, 5),
(29, 'Beef Bourguignon', 'A French stew made with beef, red wine, mushrooms, and onions.', 120, 'Resources/Images/RecipeCollection/French/2.jpg', 5, 5),
(30, 'Braised Short Ribs', 'Tender short ribs slow-cooked in red wine and aromatics.', 180, 'Resources/Images/RecipeCollection/French/3.jpg', 5, 5),
(31, 'Ratatouille', 'A French vegetable stew made with zucchini, eggplant, peppers, and tomatoes.', 50, 'Resources/Images/RecipeCollection/French/4.jpg', 3, 5),
(32, 'Falafel', 'Crispy, golden fried chickpea patties served with a side of hummus and pita.', 45, 'Resources/Images/RecipeCollection/MiddleEastern/1.jpg', 2, 11),
(33, 'Shakshuka', 'A Middle Eastern dish of poached eggs in a spicy tomato sauce.', 30, 'Resources/Images/RecipeCollection/MiddleEastern/2.jpg', 2, 11),
(34, 'Grilled Chicken Skewers', 'Juicy chicken skewers marinated in herbs and grilled to perfection.', 25, 'Resources/Images/RecipeCollection/MiddleEastern/3.jpg', 2, 11),
(35, 'Chicken Shawarma', 'Grilled chicken wrapped in pita with garlic sauce and pickled vegetables.', 40, 'Resources/Images/RecipeCollection/MiddleEastern/4.jpg', 3, 11),
(36, 'Moussaka', 'A Greek casserole layered with eggplant, potatoes, and a rich meat sauce.', 60, 'Resources/Images/RecipeCollection/Greek/1.jpg', 3, 6),
(37, 'Peking Duck', 'Crispy duck served with pancakes and hoisin sauce, a Chinese delicacy.', 90, 'Resources/Images/RecipeCollection/Chinese/5.jpg', 4, 8),
(38, 'Chicken Fried Rice', 'A quick and easy stir-fry with chicken, rice, and vegetables.', 30, 'Resources/Images/RecipeCollection/Chinese/6.jpg', 2, 8),
(39, 'Goulash', 'A hearty Hungarian stew made with beef, paprika, and vegetables.', 60, 'Resources/Images/RecipeCollection/Hungarian/1.jpg', 4, 14),
(40, 'Pork Schnitzel', 'Breaded and fried pork cutlets, served with a lemon wedge and mashed potatoes.', 45, 'Resources/Images/RecipeCollection/German/1.jpg', 3, 18),
(41, 'Bangers and Mash', 'A British classic with sausage and mashed potatoes served with onion gravy.', 45, 'Resources/Images/RecipeCollection/British/1.jpg', 3, 13),
(42, 'Ceviche', 'Fresh seafood marinated in lime juice with onions, cilantro, and tomatoes.', 25, 'Resources/Images/RecipeCollection/Peruvian/1.jpg', 1, 12),
(43, 'Vegetable Paella', 'A Spanish rice dish packed with vegetables, saffron, and aromatic spices.', 45, 'Resources/Images/RecipeCollection/Spanish/1.jpg', 2, 10),
(44, 'Churros', 'Fried dough pastries dusted with cinnamon sugar, served with chocolate dipping sauce.', 30, 'Resources/Images/RecipeCollection/Spanish/2.jpg', 2, 10),
(45, 'Pulled Pork Sandwiches', 'Slow-cooked pulled pork served with coleslaw and barbecue sauce.', 60, 'Resources/Images/RecipeCollection/American/1.jpg', 3, 7),
(46, 'Chicken Caesar Salad', 'A fresh salad with grilled chicken, crispy croutons, and a creamy Caesar dressing.', 20, 'Resources/Images/RecipeCollection/American/2.jpg', 2, 7),
(47, 'Chicken and Dumplings', 'A comforting dish with tender chicken, vegetables, and fluffy dumplings.', 50, 'Resources/Images/RecipeCollection/American/3.jpg', 2, 7);

-- --------------------------------------------------------

--
-- Table structure for table `recipedietarypreference`
--

CREATE TABLE `recipedietarypreference` (
  `recipe_id` int(11) NOT NULL,
  `diet_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recipedietarypreference`
--

INSERT INTO `recipedietarypreference` (`recipe_id`, `diet_id`) VALUES
(1, 1),
(1, 2),
(2, 1),
(2, 2),
(2, 3),
(3, 1),
(3, 2),
(4, 1),
(4, 2),
(5, 6),
(6, 2),
(7, 2),
(8, 2),
(9, 2),
(10, 2),
(11, 2),
(12, 2),
(13, 2),
(13, 3),
(14, 3),
(14, 5),
(14, 6),
(15, 3),
(15, 5),
(15, 6),
(16, 3),
(16, 5),
(16, 6),
(17, 3),
(17, 6),
(18, 2),
(18, 3),
(19, 2),
(19, 3),
(20, 3),
(21, 3),
(22, 3),
(23, 4),
(23, 6),
(24, 6),
(25, 6),
(26, 6),
(27, 6),
(28, 4),
(28, 6),
(29, 4),
(29, 6),
(30, 4),
(30, 6),
(31, 1),
(31, 2),
(32, 1),
(32, 2),
(33, 1),
(33, 2),
(34, 5),
(34, 6),
(35, 5),
(35, 6),
(36, 2),
(37, 3),
(38, 3),
(39, 5),
(40, 4),
(40, 6),
(41, 6),
(42, 5),
(42, 6),
(43, 2),
(44, 1),
(44, 2),
(45, 3),
(45, 6),
(46, 4),
(46, 6),
(47, 4),
(47, 6);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cuisine`
--
ALTER TABLE `cuisine`
  ADD PRIMARY KEY (`cuisine_id`);

--
-- Indexes for table `dietarypreference`
--
ALTER TABLE `dietarypreference`
  ADD PRIMARY KEY (`diet_id`);

--
-- Indexes for table `difficultylevel`
--
ALTER TABLE `difficultylevel`
  ADD PRIMARY KEY (`difficulty_level_id`);

--
-- Indexes for table `recipe`
--
ALTER TABLE `recipe`
  ADD PRIMARY KEY (`recipe_id`),
  ADD KEY `difficulty_level_id` (`difficulty_level_id`),
  ADD KEY `cuisine_id` (`cuisine_id`);

--
-- Indexes for table `recipedietarypreference`
--
ALTER TABLE `recipedietarypreference`
  ADD PRIMARY KEY (`recipe_id`,`diet_id`),
  ADD KEY `diet_id` (`diet_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cuisine`
--
ALTER TABLE `cuisine`
  MODIFY `cuisine_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `dietarypreference`
--
ALTER TABLE `dietarypreference`
  MODIFY `diet_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `difficultylevel`
--
ALTER TABLE `difficultylevel`
  MODIFY `difficulty_level_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `recipe`
--
ALTER TABLE `recipe`
  MODIFY `recipe_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `recipe`
--
ALTER TABLE `recipe`
  ADD CONSTRAINT `recipe_ibfk_1` FOREIGN KEY (`difficulty_level_id`) REFERENCES `difficultylevel` (`difficulty_level_id`),
  ADD CONSTRAINT `recipe_ibfk_2` FOREIGN KEY (`cuisine_id`) REFERENCES `cuisine` (`cuisine_id`);

--
-- Constraints for table `recipedietarypreference`
--
ALTER TABLE `recipedietarypreference`
  ADD CONSTRAINT `recipedietarypreference_ibfk_1` FOREIGN KEY (`recipe_id`) REFERENCES `recipe` (`recipe_id`),
  ADD CONSTRAINT `recipedietarypreference_ibfk_2` FOREIGN KEY (`diet_id`) REFERENCES `dietarypreference` (`diet_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
