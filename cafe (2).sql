-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 31, 2025 at 08:53 PM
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
-- Database: `cafe`
--

-- --------------------------------------------------------

--
-- Table structure for table `cafe`
--

CREATE TABLE `cafe` (
  `cafeId` int(12) NOT NULL,
  `cafeName` varchar(255) NOT NULL,
  `cafePrice` double(10,2) NOT NULL,
  `cafeDesc` text NOT NULL,
  `cafeCategorieId` int(12) NOT NULL,
  `cafePubDate` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cafe`
--

INSERT INTO `cafe` (`cafeId`, `cafeName`, `cafePrice`, `cafeDesc`, `cafeCategorieId`, `cafePubDate`) VALUES
(1, 'Latte', 2.80, 'Smooth espresso with steamed milk.\r\n\r\n', 1, '2025-09-03 21:03:26'),
(2, 'Cappuccino', 2.80, 'Espresso topped with foamy milk and cocoa.', 1, '2025-09-03 21:20:58'),
(3, 'Flat White', 3.00, 'Velvety espresso with silky microfoam.', 1, '2025-09-03 21:22:07'),
(4, 'Americano', 2.50, 'Rich espresso diluted with hot water.', 1, '2025-09-03 21:23:05'),
(5, 'Mocha', 3.30, 'Espresso blended with chocolate and milk.', 1, '2025-09-03 21:23:48'),
(6, 'Matcha Latte', 3.50, 'Creamy steamed milk with Japanese matcha.', 1, '2025-09-03 21:24:38'),
(7, 'Caramel Macchiato', 3.20, 'Espresso layered with milk and caramel drizzle.', 1, '2025-09-03 21:25:42'),
(8, 'Iced Latte', 3.00, 'Chilled espresso with milk over ice.', 1, '2025-09-03 21:26:31'),
(13, 'English Breakfast Tea', 2.00, 'Classic black tea for a strong, bold start to your day.', 2, '2025-09-03 21:34:37'),
(14, 'Earl Grey', 2.10, 'Black tea infused with a hint of bergamot.', 2, '2025-09-03 21:35:31'),
(15, 'Chamomile Tea', 2.10, 'Soothing herbal tea with a light floral taste.', 2, '2025-09-03 21:36:36'),
(16, 'Iced Green Tea', 2.50, 'Chilled green tea, refreshing and light.', 2, '2025-09-03 21:37:21'),
(17, 'Iced Hibiscus Lemonade', 2.80, 'Tart and fruity, made with hibiscus and lemon.', 2, '2025-09-03 21:38:13'),
(18, 'Chai Latte', 3.20, 'Spiced tea with creamy milk and a touch of cinnamon.', 2, '2025-09-03 21:39:49'),
(19, 'Iced Mango & Passionfruit', 3.00, 'A tropical, fruity iced tea to cool you down.', 2, '2025-09-03 21:40:58'),
(21, 'Butter Croissant', 2.20, 'Flaky, golden pastry with a rich buttery flavour.', 3, '2025-09-03 21:44:44'),
(22, 'Chocolate Croissant', 2.50, 'Buttery croissant filled with rich dark chocolate.', 3, '2025-09-03 21:45:34'),
(23, 'Cinnamon Roll', 2.80, 'Soft roll with cinnamon swirl and sweet glaze.', 3, '2025-09-03 21:46:21'),
(24, 'Almond Croissant', 2.80, 'Flaky croissant with almond cream and toasted almonds.', 3, '2025-09-03 21:47:07'),
(25, 'Blueberry Muffin', 2.50, 'Soft muffin bursting with juicy blueberries.', 3, '2025-09-03 21:47:51'),
(26, 'Banana Bread', 2.40, 'Moist banana loaf with a hint of cinnamon and walnuts.', 3, '2025-09-03 21:48:44'),
(27, 'Lemon Drizzle Cake', 3.50, 'Light sponge cake with tangy lemon glaze.', 3, '2025-09-03 21:49:36'),
(28, 'Cheese & Ham Croissant', 3.00, 'Savory croissant filled with melted cheese and ham.', 3, '2025-09-03 21:50:20'),
(29, 'Classic Cheesecake', 3.50, 'Rich and creamy cheesecake with a buttery biscuit base.', 4, '2025-09-03 22:01:33'),
(30, 'Chocolate Brownie', 2.80, 'Decadent, fudgy chocolate brownie with a rich cocoa flavour.', 4, '2025-09-03 22:02:50'),
(31, 'Tiramisu', 4.50, 'Coffee-soaked sponge layered with mascarpone cream.', 4, '2021-03-17 22:03:44'),
(32, 'Carrot Cake', 3.50, 'Moist cake with grated carrots, walnuts, and cream cheese frosting.', 4, '2021-03-17 22:05:08'),
(33, 'Victoria Sponge', 3.50, 'Classic British cake filled with jam and buttercream.', 4, '2021-03-17 22:06:06'),
(34, 'Chocolate Lava Cake', 4.00, 'Warm chocolate cake with a gooey molten centre.', 4, '2021-03-17 22:06:59'),
(37, 'Caesar Salad', 4.50, 'Crisp romaine lettuce with creamy Caesar dressing, croutons, and parmesan.', 6, '2021-03-17 22:12:53'),
(38, 'Greek Salad', 4.80, 'Fresh cucumbers, tomatoes, olives, and feta cheese with a lemon-oregano dressing.', 6, '2021-03-17 22:13:38'),
(39, 'Sweet Potato & Chickpea Bowl', 5.00, 'Roasted sweet potato, spiced chickpeas, and spinach, topped with tahini dressing.', 6, '2021-03-17 22:14:24'),
(40, 'Chicken & Avocado Wrap', 5.00, 'Grilled chicken, creamy avocado, and fresh veggies wrapped in a soft tortilla.', 6, '2021-03-17 22:16:29'),
(41, 'Smoked Salmon & Cream Cheese Bagel', 5.50, 'Fresh bagel filled with smoked salmon, cream cheese, and capers.', 6, '2021-03-17 22:17:08'),
(47, 'Strawberry Frappe', 3.50, 'Blended strawberry, milk, and ice for a creamy, fruity treat.', 7, '2021-03-18 08:09:17'),
(48, 'Mango Smoothie', 4.00, 'Fresh mango blended with yogurt and a hint of honey.', 7, '2021-03-18 08:09:59'),
(49, 'Peach Iced Tea –', 2.80, 'Sweetened peach iced tea served over ice, perfect for a summer day.', 7, '2021-03-18 08:10:37'),
(50, 'Caprese Sandwich', 4.50, 'Fresh mozzarella, basil, tomato, and balsamic glaze in a ciabatta roll.', 5, '2021-03-18 08:14:52'),
(51, 'Chicken & Avocado Sandwich', 5.50, 'Grilled chicken, creamy avocado, and fresh salad on toasted sourdough.', 5, '2021-03-18 08:15:36'),
(52, 'Falafel & Veggie Wrap', 4.50, 'Crispy falafel, mixed greens, and tahini dressing wrapped in a soft tortilla.', 5, '2021-03-18 08:16:29'),
(69, 'Berry Protein Smoothie', 4.20, 'Mixed berries, protein powder, and almond milk for a post-workout refresh.', 7, '2025-09-13 14:48:59'),
(70, 'Watermelon Cooler', 3.20, 'Chilled watermelon smoothie with a splash of mint.', 7, '2025-09-13 14:51:00'),
(71, 'BLT Sandwich', 4.80, 'Crispy bacon, lettuce, and ripe tomato, served on toasted bread.', 5, '2025-09-13 15:04:34'),
(72, 'Avocado & Hummus Sandwich', 4.50, 'Creamy hummus, fresh avocado, and crunchy veggies in whole grain bread.', 5, '2025-09-13 15:06:32'),
(76, 'hot latte', 24.00, 'hot latte', 1, '2025-10-31 20:14:50');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `categorieId` int(12) NOT NULL,
  `categorieName` varchar(255) NOT NULL,
  `categorieDesc` text NOT NULL,
  `categorieCreateDate` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`categorieId`, `categorieName`, `categorieDesc`, `categorieCreateDate`) VALUES
(1, 'Coffee', 'premium beans, offering a perfect balance of aroma, flavor, and warmth ', '2025-10-13 01:11:18'),
(2, 'Tea & Refreshers', 'Classic teas, herbal blends, matcha lattes, and iced drinks.', '2021-03-17 18:17:14'),
(3, 'Pastries & Baked Goods', 'Daily baked croissants, muffins, bagels, and breads.', '2021-03-17 18:17:43'),
(4, 'Cakes & Desserts', 'Cheesecakes, brownies, tiramisu, and sweet treats.', '2021-03-17 18:19:10'),
(5, 'Sandwiches & Wraps', 'Fresh sandwiches and wraps with hearty fillings.', '2021-03-17 21:58:58'),
(6, 'Salads & Light Bites', 'Crisp salads and small plates for a light meal.', '2021-03-18 07:55:28'),
(7, 'Cold Beverages & Smoothies', 'Refreshing cold drinks and smoothies made with fresh ingredients, perfect for cooling down and energizing.', '2025-10-15 14:44:49');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `contactId` int(21) NOT NULL,
  `userId` int(21) NOT NULL,
  `email` varchar(35) NOT NULL,
  `phoneNo` bigint(21) NOT NULL,
  `orderId` int(21) NOT NULL DEFAULT 0 COMMENT 'If problem is not related to the order then order id = 0',
  `message` text NOT NULL,
  `time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`contactId`, `userId`, `email`, `phoneNo`, `orderId`, `message`, `time`) VALUES
(1, 2, 'may@gmail.com', 9420118921, 0, 'i haven\\\'t got', '2025-09-23 15:31:44'),
(2, 6, 'may@gmail.com', 9420118921, 0, 'i\\\'m may', '2025-10-15 15:00:14'),
(3, 6, 'may@gmail.com', 9420118921, 0, 'i have to tell you smth', '2025-10-15 15:01:49'),
(4, 8, 'mei@gmail.com', 9420118921, 0, 'hidffefefsdf', '2025-10-17 23:33:15');

-- --------------------------------------------------------

--
-- Table structure for table `contactreply`
--

CREATE TABLE `contactreply` (
  `id` int(21) NOT NULL,
  `contactId` int(21) NOT NULL,
  `userId` int(23) NOT NULL,
  `message` text NOT NULL,
  `datetime` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contactreply`
--

INSERT INTO `contactreply` (`id`, `contactId`, `userId`, `message`, `datetime`) VALUES
(1, 1, 2, 'ok later i will fix \r\n', '2025-09-23 15:32:04'),
(2, 2, 6, 'yes may , how can i help you\r\n', '2025-10-15 15:00:35');

-- --------------------------------------------------------

--
-- Table structure for table `deliverydetails`
--

CREATE TABLE `deliverydetails` (
  `id` int(21) NOT NULL,
  `orderId` int(21) NOT NULL,
  `deliveryBoyName` varchar(35) NOT NULL,
  `deliveryBoyPhoneNo` bigint(25) NOT NULL,
  `deliveryTime` int(200) NOT NULL COMMENT 'Time in minutes',
  `dateTime` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `deliverydetails`
--

INSERT INTO `deliverydetails` (`id`, `orderId`, `deliveryBoyName`, `deliveryBoyPhoneNo`, `deliveryTime`, `dateTime`) VALUES
(1, 1, 'mm', 9102345678, 2, '2025-10-29 01:10:56'),
(2, 2, 'mm', 9102345678, 2, '2025-09-21 16:07:04'),
(3, 3, 'mm', 9102345678, 3, '2025-09-21 16:08:14'),
(4, 15, 'mm', 9102345678, 4, '2025-10-28 22:23:54'),
(5, 16, 'mm', 9102345678, 2, '2025-10-31 20:02:06'),
(6, 10, 'mm', 9102345678, 1, '2025-10-28 21:57:46'),
(7, 19, 'mm', 9102345678, 1, '2025-10-29 01:58:37');

-- --------------------------------------------------------

--
-- Table structure for table `orderitems`
--

CREATE TABLE `orderitems` (
  `id` int(21) NOT NULL,
  `orderId` int(21) NOT NULL,
  `cafeId` int(21) NOT NULL,
  `itemQuantity` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orderitems`
--

INSERT INTO `orderitems` (`id`, `orderId`, `cafeId`, `itemQuantity`) VALUES
(1, 1, 1, 2),
(2, 1, 2, 1),
(3, 2, 1, 2),
(4, 3, 1, 1),
(5, 4, 13, 1),
(6, 5, 1, 1),
(7, 6, 13, 1),
(8, 7, 14, 1),
(9, 8, 19, 1),
(10, 9, 13, 1),
(11, 9, 14, 1),
(12, 9, 15, 1),
(13, 10, 29, 1),
(14, 10, 21, 1),
(15, 11, 23, 1),
(16, 11, 24, 1),
(17, 12, 1, 1),
(18, 12, 2, 1),
(19, 12, 3, 1),
(20, 13, 1, 1),
(21, 13, 13, 1),
(22, 14, 13, 3),
(23, 14, 50, 1),
(24, 15, 1, 1),
(25, 16, 1, 6),
(26, 17, 1, 1),
(27, 17, 50, 1),
(28, 18, 1, 1),
(29, 19, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `orderId` int(21) NOT NULL,
  `userId` int(21) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phoneNo` bigint(21) NOT NULL,
  `amount` int(200) NOT NULL,
  `paymentMode` enum('0','1') NOT NULL DEFAULT '0' COMMENT '0=cash on delivery, \r\n1=online ',
  `orderStatus` enum('0','1','2','3','4','5','6') NOT NULL DEFAULT '0' COMMENT '0=Order Placed.\r\n1=Order Confirmed.\r\n2=Preparing your Order.\r\n3=Your order is on the way!\r\n4=Order Delivered.\r\n5=Order Denied.\r\n6=Order Cancelled.',
  `orderDate` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`orderId`, `userId`, `address`, `phoneNo`, `amount`, `paymentMode`, `orderStatus`, `orderDate`) VALUES
(1, 2, '123 bahan, near Tamwe, Yangon', 942011892, 25, '', '4', '2025-09-17 18:06:07'),
(2, 2, 'S-25, Housing, Street U Chit Maung Rd, Yangon 11211, near Tamwe, Yangon', 942011892, 22, '', '1', '2025-09-17 18:32:19'),
(3, 2, 'S-25, Housing, near Tamwe, Yangon', 942011892, 11, '', '3', '2025-09-17 18:52:18'),
(4, 2, '123 bahan, near Tamwe, Yangon', 942011892, 1, '', '', '2025-09-17 19:40:11'),
(5, 2, '123 bahan, near Tamwe, Yangon', 942011892, 11, '', '', '2025-09-17 19:50:14'),
(6, 2, '123 bahan, near Tamwe, Yangon', 942011892, 1, '', '', '2025-09-17 20:02:20'),
(7, 2, '123 bahan, near Tamwe, Yangon', 942011892, 1, '', '', '2025-09-17 20:44:15'),
(8, 2, '123 bahan, near Tamwe, Yangon', 942011892, 1, '', '', '2025-09-17 21:08:42'),
(9, 2, '123 bahan, near Tamwe, Yangon', 942011892, 3, '', '', '2025-09-17 21:22:46'),
(10, 2, '123 bahan, near Tamwe, Yangon', 942011892, 2, '', '3', '2025-09-17 21:39:22'),
(11, 2, '123 bahan, near Tamwe, Yangon', 942011892, 2, '', '', '2025-09-17 21:49:16'),
(12, 2, '123 bahan, near Tamwe, Yangon', 942011892, 26, '', '', '2025-09-17 23:55:31'),
(13, 2, '123 bahan, near Tamwe, Yangon', 942011892, 12, '', '', '2025-09-18 00:08:06'),
(14, 2, '123 bahan, near Tamwe, Yangon', 942011892, 4, '', '', '2025-09-18 23:20:44'),
(15, 3, '123 bahan, near Tamwe, Yangon', 942011892, 11, '', '4', '2025-10-13 00:53:12'),
(16, 6, '123 bahan, near Tamwe, Yangon', 9420118921, 66, '', '2', '2025-10-26 23:08:43'),
(17, 7, '123 bahan, near Tamwe, Yangon', 9420118921, 12, '', '', '2025-10-27 14:16:13'),
(18, 9, '123 bahan, near Tamwe, Yangon', 9420118921, 11, '', '', '2025-10-28 01:01:34'),
(19, 10, '123 bahan, near Tamwe, Yangon', 9420118921, 11, '', '3', '2025-10-28 01:03:28');

-- --------------------------------------------------------

--
-- Table structure for table `sitedetail`
--

CREATE TABLE `sitedetail` (
  `tempId` int(11) NOT NULL,
  `systemName` varchar(21) NOT NULL,
  `email` varchar(35) NOT NULL,
  `contact1` bigint(21) NOT NULL,
  `address` text NOT NULL,
  `dateTime` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sitedetail`
--

INSERT INTO `sitedetail` (`tempId`, `systemName`, `email`, `contact1`, `address`, `dateTime`) VALUES
(1, 'Mei Cafe', 'maythethtarzaw161@gmail.com', 2515469442, 'Yangon, Yankin township ', '2021-03-23 19:56:25');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(21) NOT NULL,
  `username` varchar(21) NOT NULL,
  `email` varchar(35) NOT NULL,
  `phone` bigint(20) NOT NULL,
  `userType` enum('0','1') NOT NULL DEFAULT '0' COMMENT '0=user\r\n1=admin',
  `password` varchar(255) NOT NULL,
  `joinDate` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `phone`, `userType`, `password`, `joinDate`) VALUES
(1, 'admin', 'admin@gmail.com', 1111111111, '1', '$2y$10$AAfxRFOYbl7FdN17rN3fgeiPu/xQrx6MnvRGzqjVHlGqHAM4d9T1i', '2025-09-03 11:40:58'),
(6, 'may', 'may@gmail.com', 942011892, '0', '$2y$10$ko48fKyoM2sY.l3hlMZ.wOoETFyMfk0I0SjGONgcbeVgu74jqeVKq', '2025-10-13 01:59:55'),
(7, 'kay', 'kay@gmail.com', 942011892, '0', '$2y$10$D91frMhXeDPphjdvdxzhkuBSWU8tjqxXx6Ao0Giwb6rZOy0L9xOTW', '2025-10-13 02:02:50'),
(8, 'Mei', 'mei@gmail.com', 9420118921, '0', '$2y$10$DekhdMGVPDFlesIjlmnuYeR5dDtBsLbA4gRq0NseB/PiHK1FcJ1ge', '2025-10-17 23:32:36'),
(9, 'puma', 'puma@gmail.com', 9420118921, '0', '$2y$10$9HDwO7wR3xPtAluWRNTRteBO5mFXUJxvWQnNiMoBJKNLYfBlKcKuu', '2025-10-28 01:00:35'),
(10, 'samba', 'samba@gmail.com', 9420118921, '0', '$2y$10$2PGzHeqQqZvFlPQrv6v96.GOviYLgv5dtaOCBAwh/Km2.26uP6dGq', '2025-10-28 01:02:45');

-- --------------------------------------------------------

--
-- Table structure for table `viewcart`
--

CREATE TABLE `viewcart` (
  `cartItemId` int(11) NOT NULL,
  `cafeId` int(11) NOT NULL,
  `itemQuantity` int(100) NOT NULL,
  `userId` int(11) NOT NULL,
  `addedDate` datetime NOT NULL DEFAULT current_timestamp(),
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `viewcart`
--

INSERT INTO `viewcart` (`cartItemId`, `cafeId`, `itemQuantity`, `userId`, `addedDate`, `notes`) VALUES
(29, 13, 3, 2, '2025-09-21 16:04:40', ''),
(30, 14, 1, 2, '2025-09-21 16:04:44', NULL),
(31, 1, 1, 2, '2025-09-29 20:25:05', NULL),
(42, 21, 1, 6, '2025-10-26 23:54:55', NULL),
(43, 18, 1, 6, '2025-10-26 23:55:49', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cafe`
--
ALTER TABLE `cafe`
  ADD PRIMARY KEY (`cafeId`);
ALTER TABLE `cafe` ADD FULLTEXT KEY `pizzaName` (`cafeName`,`cafeDesc`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`categorieId`);
ALTER TABLE `categories` ADD FULLTEXT KEY `categorieName` (`categorieName`,`categorieDesc`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`contactId`);

--
-- Indexes for table `contactreply`
--
ALTER TABLE `contactreply`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `deliverydetails`
--
ALTER TABLE `deliverydetails`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orderId` (`orderId`);

--
-- Indexes for table `orderitems`
--
ALTER TABLE `orderitems`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`orderId`);

--
-- Indexes for table `sitedetail`
--
ALTER TABLE `sitedetail`
  ADD PRIMARY KEY (`tempId`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `viewcart`
--
ALTER TABLE `viewcart`
  ADD PRIMARY KEY (`cartItemId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cafe`
--
ALTER TABLE `cafe`
  MODIFY `cafeId` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `categorieId` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `contactId` int(21) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `contactreply`
--
ALTER TABLE `contactreply`
  MODIFY `id` int(21) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `deliverydetails`
--
ALTER TABLE `deliverydetails`
  MODIFY `id` int(21) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `orderitems`
--
ALTER TABLE `orderitems`
  MODIFY `id` int(21) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `orderId` int(21) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `sitedetail`
--
ALTER TABLE `sitedetail`
  MODIFY `tempId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(21) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `viewcart`
--
ALTER TABLE `viewcart`
  MODIFY `cartItemId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
