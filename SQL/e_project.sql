-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 11, 2024 at 08:22 PM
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
-- Database: `e project`
--

-- --------------------------------------------------------

--
-- Table structure for table `add_to_cart`
--

CREATE TABLE `add_to_cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `book_image` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookdetails`
--

CREATE TABLE `bookdetails` (
  `book_id` int(11) NOT NULL,
  `book_name` varchar(255) NOT NULL,
  `book_image` varchar(255) NOT NULL,
  `bookdesc` text DEFAULT NULL,
  `bookprice` decimal(10,2) NOT NULL,
  `book_category` int(11) DEFAULT NULL,
  `book_format` varchar(50) DEFAULT NULL,
  `bookauthor` varchar(255) NOT NULL,
  `bookpublisher` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookdetails`
--

INSERT INTO `bookdetails` (`book_id`, `book_name`, `book_image`, `bookdesc`, `bookprice`, `book_category`, `book_format`, `bookauthor`, `bookpublisher`, `file_name`, `file_path`) VALUES
(8, 'Trust (Pulitzer Prize Winner)', 'images/ProImages/trust.jpg', '“Buzzy and enthralling . . . A glorious novel about empires and erasures, husbands and wives, staggering fortunes and unspeakable misery . . . Fun as hell to read.” —Oprah Daily', 78.00, 9, NULL, 'Charles dicken', 'J.Publisher', '', ''),
(9, 'Charles Dickens: Four Novels', 'images/ProImages/charles dicken.jpg', 'Four of Charles Dickens’s most enduring and popular works in one volume.', 200.00, 9, NULL, 'Charles Dicken', 'Js publisher', '', ''),
(10, 'Moby-Dick (Classic Novels)', 'images/ProImages/trift.jpg', 'A masterpiece of storytelling, this epic saga pits Ahab, a brooding and fantastical sea captain, against the great white whale that crippled him.', 87.00, 9, NULL, 'Dover Thrift', 'SM Publishers', '', ''),
(11, 'Animal Farm(2023)', 'images/ProImages/farm.jpg', 'A farm is taken over by its overworked, mistreated animals. With flaming idealism and stirring slogans, they set out to create a paradise of progress, justice, and equality', 115.00, 9, NULL, 'Charles Thomas', 'DD Publishers', '', ''),
(12, 'A Tale of Two Cities', 'images/ProImages/novel.jpg', 'Against the backdrop of the French Revolution, Charles Dickens unfolds his masterpiece of drama, adventure, courage, and romance about a man falsely accused of treason.', 120.00, 9, NULL, 'Dover Thrift', 'Petric san Publisher', '', ''),
(14, 'The Bucket List(2020 Edition)', 'images/ProImages/adventure 2.jpg', 'A travel book like no other, this unique guide will inspire both seasoned trekkers and arm-chair globetrotters alike to build experiences you will treasure forever.', 187.00, 10, NULL, ' globe trotters', 'S.M Publisher', '', ''),
(15, 'Haunted(twenty-three horrifying)', 'images/ProImages/haunted.jpg', 'Haunted is a novel made up of twenty-three horrifying, hilarious, and stomach-churning stories. They’re told by people who have answered an ad for a writer’s retreat and unwittingly joined a “Survivor”-like scenario where the host withholds heat, power, and food. As the storytellers grow more desperate, their tales become more extreme, and they ruthlessly plot to make themselves the hero of the reality show that will surely be made from their plight. This is one of the most disturbing and outrageous books you’ll ever read, one that could only come from the mind of Chuck Palahniuk.', 276.00, 6, NULL, 'Samsol mackaw', 'S.M Publisher', '', ''),
(16, 'The Drowning House', 'images/ProImages/horror.jpg', 'A violent storm washes a mysterious house onto a rural Pacific Northwest beach, stopping the heart of the only woman who knows what it means. Her grandson, Simon Culpepper, vanishes in the aftermath, leaving two of his childhood friends to comb the small, isolated island for answers―but decades have passed since Melissa and Leo were close, if they were ever close at all.', 87.00, 6, NULL, 'Samsol Machkaw', 'S.M Publisher', '', ''),
(17, 'Through the Midnight Door', 'images/ProImages/horror2.jpg', 'As emotional as it is haunting, Through the Midnight Door explores the sometimes-fragile bonds of sisterhood and the way deeply rooted trauma can pass from generation to generation.', 67.00, 6, NULL, 'fragile Thomas', 'S.M publishers', '', ''),
(18, 'Heads Will Roll', 'images/ProImages/horror3.jpg', 'Willow’s worst nightmare was being cancelled. But the woods of Camp Castaway might destroy more than her reputation.After sitcom star Willow tweeted herself into infamy and had to be dragged blind-drunk out of a swimming pool, her agent shipped her off to the woodsy and wonderfully anonymous confines of Camp Castaway. Tucked away in the trees of upstate New York, Castaway is a summer camp for adults in desperate need of leaving behind their mistakes, their social media accounts, their lives. No real names, no phones…no way to call for help.Willow is relieved to find that her fellow campers seem okay. To her shock, her own favorite actress is here, sitting by the campfire and roasting a s’more. And did that jaded writer, Dani, just wink at her? But the peaceful vibe is shattered when a terrifying woman pops shrieking from the wardrobe in Willow’s room. Soon after, one of the campers vanishes. Is Willow about to get cancelled all over again, this time for good?Soon, terror grips the group, campers begin to lose their heads—literally!—and Willow and her new friends are on the run. As paranoia grows and disturbing past deeds come to light, this escape from their shallow lifestyles might just lead to a set of shallow graves.', 78.00, 6, NULL, 'Camp Castaway', 'Micheal faraday Publishers', '', ''),
(21, 'The Color of Everything', 'images/ProImages/art.jpg', 'A renowned climber and National Geographic photographer shares his incredible adventures—and the early trauma that drove him to seek such heights.', 14.00, 19, NULL, 'J.thomas', 'David Dekin Publishers', '', ''),
(22, 'American Cold Warrior', 'images/ProImages/bio.jpg', 'In American Cold Warrior, James Graham Wilson traces Paul Nitze career path in national security after World War II, a time when many of his mentors and peers returned to civilian life.', 11.00, 17, NULL, 'Paul Nitze', 'Dickens Publisher', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `book_category`
--

CREATE TABLE `book_category` (
  `book_cat_id` int(11) NOT NULL,
  `book_cat_name` varchar(255) NOT NULL,
  `book_cat_description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book_category`
--

INSERT INTO `book_category` (`book_cat_id`, `book_cat_name`, `book_cat_description`) VALUES
(6, 'Horror', 'in this all horror book will be included'),
(7, 'comedy', 'in this comedy book will be included'),
(9, 'Classic Novel', ''),
(10, 'Adventure', ''),
(11, 'Action', ''),
(12, 'Movies', ''),
(13, 'Comics', ''),
(15, 'Historical', ''),
(16, 'Education', ''),
(17, 'Biographies', ''),
(18, 'Philosphy', ''),
(19, 'Art', '');

-- --------------------------------------------------------

--
-- Table structure for table `contactus`
--

CREATE TABLE `contactus` (
  `contactid` int(11) NOT NULL,
  `contactname` varchar(255) NOT NULL,
  `contactemail` varchar(255) NOT NULL,
  `contactphone` int(11) NOT NULL,
  `contactmessage` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faq`
--

CREATE TABLE `faq` (
  `id` int(11) NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `category` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faq`
--

INSERT INTO `faq` (`id`, `question`, `answer`, `category`) VALUES
(11, 'Why Bookland?', ' Our website is designed with you in mind, making it easy to search, browse, and purchase books effortlessly.', 1),
(12, 'What types of books can I find on Bookland?', 'Bookland offers a wide range of books across various genres, including fiction, non-fiction,thriller, mystery, sci-fi, fantasy, and more.', 1),
(13, 'How do I place an order on Bookland?', 'To place an order on Bookland, simply browse through our catalog, add the books you want to purchase to your cart, and follow the checkout process.', 1),
(14, 'What payment methods does Bookland accept?', 'Bookland accepts various payment methods, including credit cards, debit cards, PayPal, and bank transfers.', 1),
(15, 'How long does it take to process my order?', 'We strive to process all orders within 24-48 hours of receipt. You will receive an email notification once your order has been shipped.', 1),
(16, 'What are the shipping options available on Bookland?', 'We offer standard shipping, express shipping, and free shipping on orders above a certain amount.', 2),
(17, 'How long does it take to deliver my order?', 'Delivery times vary depending on your location. Standard shipping typically takes 3-7 business days, while express shipping takes 1-3 business days.', 2),
(18, 'Is my personal and payment information secure on Bookland?', ' Yes, we take the security of your personal and payment information very seriously. Our website uses SSL encryption and other security measures to protect your data.', 2);

-- --------------------------------------------------------

--
-- Table structure for table `orders_items`
--

CREATE TABLE `orders_items` (
  `order_id` int(11) NOT NULL,
  `payment_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `order_date` date DEFAULT NULL,
  `total_cost` decimal(10,2) DEFAULT NULL,
  `order_status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `payer_name` varchar(255) DEFAULT NULL,
  `payer_cardtype` varchar(255) DEFAULT NULL,
  `payer_cardnumber` int(11) DEFAULT NULL,
  `payer_cardverifynum` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `expiration_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `book_id` int(11) DEFAULT NULL,
  `reviewer_email` varchar(100) NOT NULL,
  `reviewer_name` varchar(50) NOT NULL,
  `review_description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_account`
--

CREATE TABLE `user_account` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(50) DEFAULT NULL,
  `user_email` varchar(100) DEFAULT NULL,
  `user_phone` int(11) DEFAULT NULL,
  `user_password` varchar(255) DEFAULT NULL,
  `user_account_status` varchar(255) DEFAULT NULL,
  `user_image` varchar(255) DEFAULT NULL,
  `useraddress` varchar(255) DEFAULT NULL,
  `user_role` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_account`
--

INSERT INTO `user_account` (`user_id`, `user_name`, `user_email`, `user_phone`, `user_password`, `user_account_status`, `user_image`, `useraddress`, `user_role`) VALUES
(5, 'admin', 'admin@gmail.com', NULL, 'admin123', NULL, NULL, NULL, 'admin'),
(6, 'Uzair', 'uzair@gmail.com', 2147483647, '$2y$10$y1g08IhAIKAwSrSZJHY02eRuXan8GwWWPMkjWbwLAk0YLtB2GNRwW', 'active', 'Screenshot (5).png', 'house no 208 shahiabad colony', 'Customer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `add_to_cart`
--
ALTER TABLE `add_to_cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `bookdetails`
--
ALTER TABLE `bookdetails`
  ADD PRIMARY KEY (`book_id`),
  ADD KEY `book_category` (`book_category`);

--
-- Indexes for table `book_category`
--
ALTER TABLE `book_category`
  ADD PRIMARY KEY (`book_cat_id`);

--
-- Indexes for table `contactus`
--
ALTER TABLE `contactus`
  ADD PRIMARY KEY (`contactid`);

--
-- Indexes for table `faq`
--
ALTER TABLE `faq`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders_items`
--
ALTER TABLE `orders_items`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `payment_id` (`payment_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `user_account`
--
ALTER TABLE `user_account`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `add_to_cart`
--
ALTER TABLE `add_to_cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `bookdetails`
--
ALTER TABLE `bookdetails`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `book_category`
--
ALTER TABLE `book_category`
  MODIFY `book_cat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `contactus`
--
ALTER TABLE `contactus`
  MODIFY `contactid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `faq`
--
ALTER TABLE `faq`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `orders_items`
--
ALTER TABLE `orders_items`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `user_account`
--
ALTER TABLE `user_account`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `add_to_cart`
--
ALTER TABLE `add_to_cart`
  ADD CONSTRAINT `add_to_cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_account` (`user_id`),
  ADD CONSTRAINT `add_to_cart_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `bookdetails` (`book_id`);

--
-- Constraints for table `bookdetails`
--
ALTER TABLE `bookdetails`
  ADD CONSTRAINT `bookdetails_ibfk_1` FOREIGN KEY (`book_category`) REFERENCES `book_category` (`book_cat_id`);

--
-- Constraints for table `orders_items`
--
ALTER TABLE `orders_items`
  ADD CONSTRAINT `orders_items_ibfk_1` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`payment_id`),
  ADD CONSTRAINT `orders_items_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user_account` (`user_id`),
  ADD CONSTRAINT `orders_items_ibfk_3` FOREIGN KEY (`product_id`) REFERENCES `bookdetails` (`book_id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_account` (`user_id`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `bookdetails` (`book_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
