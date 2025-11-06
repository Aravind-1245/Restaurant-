-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 29, 2025 at 01:57 PM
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
-- Database: `hotal`
--

-- --------------------------------------------------------

--
-- Table structure for table `ambiencedetails`
--

CREATE TABLE `ambiencedetails` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ambiencedetails`
--

INSERT INTO `ambiencedetails` (`id`, `name`, `description`, `image_path`) VALUES
(1, 'Authentic Dhaba Vibe', 'Experience the charm of a roadside dhaba with rustic decor, charpai seating, and a vibrant atmosphere. Perfect for a hearty meal with friends.', 'uploads/1758792134-Dhaba_pic.jpg'),
(2, 'Private Kudil Huts', 'For a more intimate dining experience, book one of our private Kudil huts. These traditional, cozy spaces are ideal for family gatherings and special occasions.', 'uploads/1758792486-kudil_pic.jpeg'),
(3, 'Theatrical Live Kitchen', 'Watch our master chefs in action as they prepare your meal with flair and passion. Our open kitchen brings the energy and aroma of cooking right to your table.', 'uploads/1758792593-livekitchen_pic.jpg'),
(4, 'Romantic Couple\'s Corner', 'We\'ve created special, cozy corners perfect for a romantic dinner. Enjoy an intimate meal with your significant other in a beautiful setting.', 'uploads/1758792684-couple_pic.jpg'),
(5, 'Romantic Music Corner', 'Let the rhythm elevate your dining experience! Our Music Corner is the heart of Raka\'s vibrant atmosphere, featuring talented local artists and bands. Enjoy soulful melodies and upbeat tunes that provide the perfect soundtrack for a memorable night out with friends and family.', 'uploads/1758792801-livemusiv_pic.jpg'),
(6, 'Pet-Friendly Hotel', 'Enjoy your stay without leaving your furry friends behind! Our hotel welcomes pets with open arms, offering comfortable rooms, outdoor spaces, and special facilities to ensure both you and your pets feel at home.', 'uploads/1758796134-pet_pic.jpg'),
(7, 'Comfortable AC Hall', 'Dine in comfort in our spacious and fully air-conditioned hall. It\'s the perfect escape from the heat while you enjoy our delicious food.', 'uploads/1758879231-Ac_pic.jpg'),
(8, 'Breezy Open-Air Seating', 'Enjoy the pleasant Madurai evenings in our non-AC, open-air dining area. It\'s a casual and refreshing space to unwind.', 'uploads/1758879312-Nonac_pic.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `contactdetails`
--

CREATE TABLE `contactdetails` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phonenumber` varchar(100) NOT NULL,
  `message` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contactdetails`
--

INSERT INTO `contactdetails` (`id`, `name`, `email`, `phonenumber`, `message`) VALUES
(1, 'Surya KR', 'surya19062004@gmail.com', '9715604030', 'Wonderfull '),
(2, 'Surya KR', 'surya19062004@gmail.com', '9715604030', 'Wonderfull place'),
(3, 'suraj', 'surya123@gmail.com', '9115604040', 'nice place'),
(4, 'Aravind', 'aravinth123@gmail.com', '9715604203', 'super place'),
(5, 'abcd', 'abcd123@gmail.com', '9715604020', 'hi hello'),
(6, 'gyryrrfrf', 'rfrere12@gmail.com', '9714604050', 'gnfhncx\r\n'),
(7, 'madhan', 'madhan123@gmail.com', '9815604070', 'wonderfull place'),
(8, 'siva', 'siva123@gmail.com', '9715608090', 'good ambiences'),
(9, 'saran', 'saran123@gmail.com', '9715604080', 'asdfghj'),
(10, 'sam', 'sam123@gmail.com', '9715608090', 'hello hello'),
(11, 'karan', 'karan123@gmail.com', '9716508020', 'wow super'),
(13, 'sakthi', 'sakthi123@gmail.com', '9715604884', 'hello hello hello'),
(14, 'saran', 'saram123@gmail.com', '8715604040', 'good good style'),
(15, 'sankar', 'sankar123@gmail.om', '9715809070', 'i like the place');

-- --------------------------------------------------------

--
-- Table structure for table `menudetails`
--

CREATE TABLE `menudetails` (
  `id` int(11) NOT NULL,
  `itemname` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menudetails`
--

INSERT INTO `menudetails` (`id`, `itemname`, `description`, `category`, `amount`) VALUES
(1, 'Medu Vada', 'Crispy, golden-brown lentil doughnuts served with coconut chutney and spicy sambar.', 'Starters', 10.00),
(2, 'Masala Idli', 'Steamed idlis tossed with a flavorful South Indian spice mix, curry leaves, and a hint of mustard seeds.', 'Starters', 20.00),
(3, 'Dosa', 'Thin, crispy rice crepes filled with spiced potatoes or served plain with coconut chutney and sambar.', 'Main Dishes', 30.00),
(4, 'Coconut Rice', 'Fragrant rice cooked with fresh grated coconut, curry leaves, and mild spices.', 'Main Dishes', 100.00),
(5, 'Masala Uttapam', 'Thick rice pancakes topped with tomatoes, onions, and bell peppers, served with chutneys and sambar.', 'Main Dishes', 120.00),
(6, 'Kesari', 'Soft, sweet semolina pudding flavored with saffron, ghee, and cardamom.', 'Desserts', 60.00),
(7, 'Chocolate Cake', 'Rich and moist dark chocolate cake.', 'Desserts', 100.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ambiencedetails`
--
ALTER TABLE `ambiencedetails`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contactdetails`
--
ALTER TABLE `contactdetails`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menudetails`
--
ALTER TABLE `menudetails`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ambiencedetails`
--
ALTER TABLE `ambiencedetails`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `contactdetails`
--
ALTER TABLE `contactdetails`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `menudetails`
--
ALTER TABLE `menudetails`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
