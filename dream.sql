-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 10, 2025 at 10:47 PM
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
-- Database: `dream_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(100) NOT NULL,
  `userId` int(100) NOT NULL,
  `title` varchar(200) NOT NULL,
  `body` text NOT NULL,
  `post_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `userId`, `title`, `body`, `post_date`) VALUES
(1, 1, 'Post title 1', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore', '2025-11-21 17:11:05'),
(2, 1, 'Post title 2', 'This is the body of post number 2. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(3, 1, 'Post title 3', 'This is the body of post number 3. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(4, 1, 'Post title 4', 'This is the body of post number 4. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(5, 1, 'Post title 5', 'This is the body of post number 5. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(6, 1, 'Post title 6', 'This is the body of post number 6. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(7, 1, 'Post title 7', 'This is the body of post number 7. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(8, 1, 'Post title 8', 'This is the body of post number 8. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(9, 1, 'Post title 9', 'This is the body of post number 9. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(10, 1, 'Post title 10', 'This is the body of post number 10. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(11, 1, 'Post title 11', 'This is the body of post number 11. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(12, 1, 'Post title 12', 'This is the body of post number 12. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(13, 1, 'Post title 13', 'This is the body of post number 13. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(14, 1, 'Post title 14', 'This is the body of post number 14. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(15, 1, 'Post title 15', 'This is the body of post number 15. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(16, 1, 'Post title 16', 'This is the body of post number 16. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(17, 1, 'Post title 17', 'This is the body of post number 17. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(18, 1, 'Post title 18', 'This is the body of post number 18. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(19, 1, 'Post title 19', 'This is the body of post number 19. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(20, 1, 'Post title 20', 'This is the body of post number 20. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(21, 1, 'Post title 21', 'This is the body of post number 21. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(22, 1, 'Post title 22', 'This is the body of post number 22. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(23, 1, 'Post title 23', 'This is the body of post number 23. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(24, 1, 'Post title 24', 'This is the body of post number 24. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(25, 1, 'Post title 25', 'This is the body of post number 25. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(26, 1, 'Post title 26', 'This is the body of post number 26. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(27, 1, 'Post title 27', 'This is the body of post number 27. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(28, 1, 'Post title 28', 'This is the body of post number 28. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(29, 1, 'Post title 29', 'This is the body of post number 29. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(30, 1, 'Post title 30', 'This is the body of post number 30. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(31, 1, 'Post title 31', 'This is the body of post number 31. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(32, 1, 'Post title 32', 'This is the body of post number 32. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(33, 1, 'Post title 33', 'This is the body of post number 33. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(34, 1, 'Post title 34', 'This is the body of post number 34. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(35, 1, 'Post title 35', 'This is the body of post number 35. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(36, 1, 'Post title 36', 'This is the body of post number 36. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(37, 1, 'Post title 37', 'This is the body of post number 37. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(38, 1, 'Post title 38', 'This is the body of post number 38. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(39, 1, 'Post title 39', 'This is the body of post number 39. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(40, 1, 'Post title 40', 'This is the body of post number 40. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(41, 1, 'Post title 41', 'This is the body of post number 41. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(42, 1, 'Post title 42', 'This is the body of post number 42. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(43, 1, 'Post title 43', 'This is the body of post number 43. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(44, 1, 'Post title 44', 'This is the body of post number 44. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(45, 1, 'Post title 45', 'This is the body of post number 45. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(46, 1, 'Post title 46', 'This is the body of post number 46. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(47, 1, 'Post title 47', 'This is the body of post number 47. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(48, 1, 'Post title 48', 'This is the body of post number 48. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(49, 1, 'Post title 49', 'This is the body of post number 49. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(50, 1, 'Post title 50', 'This is the body of post number 50. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(51, 1, 'Post title 51', 'This is the body of post number 51. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(52, 1, 'Post title 52', 'This is the body of post number 52. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(53, 1, 'Post title 53', 'This is the body of post number 53. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(54, 1, 'Post title 54', 'This is the body of post number 54. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(55, 1, 'Post title 55', 'This is the body of post number 55. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(56, 1, 'Post title 56', 'This is the body of post number 56. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(57, 1, 'Post title 57', 'This is the body of post number 57. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(58, 1, 'Post title 58', 'This is the body of post number 58. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(59, 1, 'Post title 59', 'This is the body of post number 59. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(60, 1, 'Post title 60', 'This is the body of post number 60. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(61, 1, 'Post title 61', 'This is the body of post number 61. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(62, 1, 'Post title 62', 'This is the body of post number 62. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05'),
(63, 1, 'Post title 63', 'This is the body of post number 63. Lorem ipsum dolor sit amet, consectetur adipiscing elit.', '2025-11-21 17:11:05');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(100) UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phoneNumber` varchar(11) NOT NULL,
  `password` varchar(60) NOT NULL,
  `profile_url` varchar(200) NOT NULL,
  `reg_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `phoneNumber`, `password`, `profile_url`, `reg_date`, `role`) VALUES
(1, 'jessi', 'reza.77.ry@gmail.com', '09447777777', '$2y$10$fLQkBuaB6sPgyjbJ.Dy9P.MnN8bn.l44tbFuc0AjqpB/fZvOkfWEi', 'uploads/profile_6930a916ed3704.09976423.png', '2025-12-03 21:19:26', 'admin'),
(5, 'mumbai', 'reza.88.ry@gmail.com', '09337777777', '$2y$10$4Tr8W9RP8gizYjU0fz2MhO3Kr4qxBABC2YtYG3dnnBlKNr7u0XN.S', 'uploads/profile_691eeb22345501.90289347.png', '2025-11-20 10:19:14', 'admin'),
(11, 'superuser', 'reza.77.ry@gmail.com', '09118883422', '$2y$10$c.pYg2gyFOnNTDV/qHPtnOYbkhWZkpisQ4dzdBF/fiz7wjEEdQH42', 'uploads/card1.png', '2025-11-21 19:07:30', 'admin'),
(13, 'test', 'reza.77.ry@gmail.com', '09338887447', '$2y$10$caNTM3f6OtJxp/UIuqXIheksnkRxDhjUScMVrh6QEaA3MIp77BCaG', 'uploads/card1.png', '2025-11-21 19:34:57', 'admin'),
(21, 'ali', 'reza.77.ry@gmail.com', '09338883322', '$2y$10$F57R/DhJpoXMgAjKU3c3c./fIBH2.JXgRoIFkLHiGrWnlCvYEnNlu', 'uploads/card1.png', '2025-12-02 13:10:04', 'admin'),
(24, 'hhhh', 'reza.77.ry@gmail.com', '09338888888', '$2y$10$/4cG8qwnh72fr.12YdN/.e4d1SgQVvOoRbqDvy1WaainoyIzA8GNK', 'uploads/card1.png', '2025-12-03 21:03:08', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(100) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
