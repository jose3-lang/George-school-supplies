-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 22, 2023 at 03:04 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shop_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `admin_type` varchar(20) NOT NULL DEFAULT 'admin',
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`, `admin_type`, `image`) VALUES
(1, 'admin4', 'admin4@gmail.com', '202cb962ac59075b964b07152d234b70', 'admin', 'pic-1.png'),
(2, 'admin1', 'admin1@gmail.com', '202cb962ac59075b964b07152d234b70', 'admin', 'pic-3.png'),
(5, 'mike', 'sheesh@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 'admin', 'pic-5.png');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `pid` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(100) NOT NULL,
  `quantity` int(100) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `pid`, `name`, `price`, `quantity`, `image`) VALUES
(53, 32, 25, 'pencil', 10, 3, 'cat-2.png'),
(55, 45, 30, 'Binder', 120, 4, 'binders.jpg'),
(56, 43, 25, 'Pencil', 10, 1, 'pencil.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `feedback_text` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `user_id`, `feedback_text`) VALUES
(3, 47, ''),
(4, 47, ''),
(5, 47, ''),
(6, 47, 'wassup idol');

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `number` varchar(12) NOT NULL,
  `message` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`id`, `user_id`, `name`, `email`, `number`, `message`) VALUES
(8, 47, 'jemuel', 'jemuel@gmail.com', '0915864345', 'cancel orders');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `number` varchar(12) NOT NULL,
  `email` varchar(100) NOT NULL,
  `method` varchar(50) NOT NULL,
  `address` varchar(500) NOT NULL,
  `total_products` varchar(1000) NOT NULL,
  `total_price` int(100) NOT NULL,
  `placed_on` varchar(50) NOT NULL,
  `payment_status` varchar(20) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `name`, `number`, `email`, `method`, `address`, `total_products`, `total_price`, `placed_on`, `payment_status`) VALUES
(14, 47, 'jemuel', '094647464785', 'jemuel@gmail.com', 'cash on delivery', 'flat no. pag asa magugpo west tagum davao del norte philippines - 12345', ', Notebook ( 3 ), File Storage ( 1 )', 200, '22-Dec-2023', 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(20) NOT NULL,
  `details` varchar(500) NOT NULL,
  `price` int(100) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `details`, `price`, `image`) VALUES
(24, 'Notebook', 'notebooks and paper', ' A clean design and versatile pages.', 20, 'note.jpg'),
(25, 'Pencil', 'writing tools', 'A tool for all your writing needs.', 15, 'pencil.jpg'),
(26, '4-Tray Desk File', 'Organization Storage', 'Your ultimate organizational companion.', 300, '4tray.jpg'),
(27, 'Acrylic Paint', 'arts supplies', 'A easy-to-use colors.', 60, 'acrylic.jpg'),
(28, 'Ballpen', 'writing tools', 'An everyday writing needs.', 10, 'ballpapen.jpg'),
(29, 'File Storage', 'Organization Storage', 'Hassle-free file storage.', 140, 'bin istorage.jpg'),
(30, 'Binder', 'binders and folders', ' Keep your documents in order.', 120, 'binders.jpg'),
(31, 'Bin Storage', 'Organization Storage', 'An effortless solution for tidy spaces.', 300, 'box istorage.jpg'),
(32, 'Colored Pencil', 'arts supplies', 'Creativity to your drawings.', 70, 'colored pencil.jpg'),
(33, 'Correction Tape', 'Desk Accessories', 'Easy solution for tidy corrections.', 40, 'correction tape.jpg'),
(34, 'Folder and Paper Organizer', 'Organization Storage', 'For tidying up papers and folders.', 240, 'deskorg.jpg'),
(35, 'Erasers', 'Desk Accessories', 'A simple yet effective tool.', 6, 'erasers.jpg'),
(36, 'File Compilers ', 'Organization Storage', 'To organize and merge your files.', 169, 'file folder.jpg'),
(37, 'Flash Drive 16GB', 'electronics', 'Offering space and easy portability.', 200, 'flash drive.jpg'),
(38, 'Ruler', 'Desk Accessories', 'Straightforward tool for precision.', 30, 'foldable ruler.jpg'),
(39, 'Folders', 'binders and folders', 'Easy-to-use folder.', 15, 'folders.jpg'),
(40, 'Highlighter', 'Desk Accessories', 'A tool for accentuating important points in your notes.', 69, 'highlighter.jpg'),
(41, 'Office Organizer', 'Organization Storage', 'Featuring multiple compartments.', 400, 'office organizer.jpg'),
(42, 'Paint Brush', 'arts supplies', 'Designed for smooth strokes.', 50, 'paintbrush.jpg'),
(43, 'Yellow Pad Paper', 'notebooks and paper', 'A yellow notepad for your everyday notes.', 30, 'paper.jpg'),
(44, 'Powerbank', 'electronics', 'To keep your devices charged on one move w/ a 50000mh.', 850, 'powerbank.jpg'),
(45, 'Scientific Calculator', 'electronics', 'Your essential tool for crunching numbers with ease.', 1200, 'calculators.jpg'),
(46, 'Scissors   ', 'Desk Accessories', 'Your everyday essential for clean cuts. ', 15, 'scissors.jpg'),
(47, 'Staplers', 'Desk Accessories', 'Your go to stapler for seamless document binding. ', 70, 'staplers.jpg'),
(48, 'Tape', 'Desk Accessories', 'A reliable and easy-to-use adhesive companion.', 50, 'tape.jpg'),
(49, 'Jansport Bagpack', 'back packs and bags', 'An iconic blend of durability and simplicity.', 1790, 'bag.jpg'),
(50, 'VansoftheWall Backpack ', 'back packs and bags', 'A simple, sturdy, and stylish companion.', 1232, 'cbb19d18004aa20bcc0e2773dd5238b1.jpg'),
(51, 'Corduroy Tote Bag', 'back packs and bags', 'A chic and durable corduroy bag for your everyday essentials.', 1226, 'corduroy tote bag.jpg'),
(52, 'Waterproof Bag', 'back packs and bags', 'Your go-to waterproof companion for keeping belongings dry and secure.', 3547, 'waterproof.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `review_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_reviews`
--

INSERT INTO `product_reviews` (`id`, `user_id`, `product_id`, `rating`, `review_text`, `created_at`) VALUES
(2, 43, 0, 5, 'good quality', '2023-12-21 15:13:35'),
(4, 43, 0, 5, 'goods', '2023-12-21 15:16:10'),
(5, 47, 0, 5, 'good', '2023-12-22 08:33:23');

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `id` int(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact` bigint(11) NOT NULL,
  `address` varchar(255) NOT NULL,
  `image` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`id`, `name`, `email`, `contact`, `address`, `image`) VALUES
(2, 'josep', 'jayson@yahoo.com', 945366851, 'for notebook', 'pic-1.png');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `user_type` varchar(20) NOT NULL DEFAULT 'user',
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `user_type`, `image`) VALUES
(43, 'jayson', 'jayson@yahoo.com', '202cb962ac59075b964b07152d234b70', 'user', 'pic-5.png'),
(46, 'idol123', 'idol123@gmail.com', 'd41d8cd98f00b204e9800998ecf8427e', 'user', 'pic-4.png'),
(47, 'jemuel1', 'jemuel@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 'user', 'pic-5.png');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `pid` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(100) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `pid`, `name`, `price`, `image`) VALUES
(54, 47, 25, 'Pencil', 10, 'pencil.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `message`
--
ALTER TABLE `message`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD CONSTRAINT `product_reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
