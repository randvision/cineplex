-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2025 at 05:36 PM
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
-- Database: `cinema_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `user_rating` decimal(3,1) DEFAULT NULL,
  `release_year` int(11) DEFAULT NULL,
  `director` varchar(255) DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `poster_image` varchar(255) DEFAULT NULL,
  `backdrop_image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `genres` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`id`, `title`, `user_rating`, `release_year`, `director`, `duration`, `poster_image`, `backdrop_image`, `description`, `video_url`, `genres`) VALUES
(1, 'Interstellar', 8.7, 2014, 'Christopher Nolan', '2h 49m', 'thamnels/inters.jpg', 'thamnels/interst.jpg', 'When Earth becomes uninhabitable in the future, a farmer and ex-NASA pilot, Joseph Cooper, is tasked to pilot a spacecraft, along with a team of researchers, to find a new planet for humans.', NULL, 'Sci-Fi, Adventure, Drama'),
(2, 'The Lord of The Rings', 5.0, 2001, 'Peter Jackson', '2h 58m', 'thamnels/lotr.jpg', 'thamnels/tlorcover.jpg', 'A meek Hobbit from the Shire and eight companions set out on a journey to destroy the powerful One Ring and save Middle-earth from the Dark Lord Sauron.', NULL, 'Dark Fantasy, Adventure Epic, Action Epic'),
(3, 'Forrest Gump', 8.8, 1994, 'Robert Zemeckis', '2h 2m', 'thamnels/forgump.jpg', 'thamnels/forcover.jpg', 'A man with a low IQ has accomplished great things in his life and been present during significant historic events—in each case, far exceeding what anyone imagined he could do.', NULL, 'Comedy, Romance, Drama'),
(4, 'The Godfather', 9.2, 1972, 'Francis Ford Coppola', '2h 55m', 'thamnels/tgf.jpg', 'thamnels/tgfcover.jpg', 'The aging patriarch of an organized crime dynasty transfers control of his clandestine empire to his reluctant son.', NULL, 'Crime, Drama'),
(5, 'The Pursuit of Happyness', 8.0, 2006, 'Gabriele Muccino', '1h 57m', 'thamnels/pursuit.jpg', 'thamnels/purcover.jpg', 'A struggling salesman takes custody of his son as he\'s poised to begin a life-changing professional career.', NULL, 'Drama'),
(6, 'Inception', 8.8, 2010, 'Christopher Nolan', '2h 28m', 'thamnels/inse.jpg', 'thamnels/insecover.jpg', 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.', NULL, 'Sci-Fi, Adventure, Drama, Action'),
(7, 'Into The Wild', 8.1, 2007, 'Sean Penn', '2h', 'thamnels/intothew.jpg', 'thamnels/intocover.jpg', 'After graduating from Emory University, top student and athlete Christopher McCandless abandons his possessions, gives his entire savings to charity and hitchhikes to Alaska.', NULL, 'Survival, Adventure, Road Trip'),
(8, 'The Good, The Bad and The Ugly', 8.8, 1966, 'Sergio Leone', '2h 41m', 'thamnels/gbu.jpg', 'thamnels/gbucover.jpg', 'A bounty-hunting scam joins two men in an uneasy alliance against a third in a race to find a fortune in gold buried in a remote cemetery.', NULL, 'Western, Adventure, Drama'),
(9, 'Pulp Fiction', 8.9, 1994, 'Quentin Tarantino', '2h 34m', 'thamnels/pulpf.jpg', 'thamnels/pulpcover.jpg', 'The lives of two mob hitmen, a boxer, a gangster and his wife, and a pair of diner bandits intertwine in four tales of violence and redemption.', NULL, 'Dark Comedy, Gangster, Crime, Drama'),
(10, 'The Shawshank Redemption', 9.4, 1994, 'Frank Darabont', '2h 22m', 'thamnels/shawshank.jpg', 'thamnels/shawcover.jpg', 'A banker convicted of uxoricide forms a friendship over a quarter century with a hardened convict, while maintaining his innocence.', '', 'Drama'),
(15, 'Ghosted', 5.8, 2023, 'Dexter Fletcher', '1h 50m', 'thamnels/anaposter.jpg', 'thamnels/anap.jpg', 'Cole falls head over heels for enigmatic Sadie, but then makes the shocking discovery that she\'s a secret agent. Before they can decide on a second date, Cole and Sadie are swept away on an international adventure to save the world.', NULL, 'Action, Comedy, Romance'),
(16, 'F1: The Movie', 7.7, 2025, 'Josephkosinski', '2h 22m', 'thamnels/f1.jpg', 'thamnels/f1c.jpg', 'A Formula One driver comes out of retirement to mentor and team up with a younger driver.', '', 'car action motorsport '),
(17, 'Ford vs Ferrari', 8.1, 2019, 'James Mangold', '2h 32min', 'thamnels/fofeposter.jpg', 'thamnels/fofecover.jpg', 'American car designer Carroll Shelby and driver Ken Miles battle corporate interference and the laws of physics to build a revolutionary race car for Ford in order to defeat Ferrari at the 24 Hours of Le Mans in 1966.', '', 'car action motorsport '),
(9879, 'Her', 8.0, 2013, 'Spike Jonze', '2h 6min', 'thamnels/Herposter.jpg', 'thamnels/Hercover.png', 'In the near future, a lonely writer develops an unlikely relationship with an operating system designed to meet his every need.', '', 'Artificial intelligence , drama , romance , sci fi'),
(9880, 'Se7en', 8.6, 1995, 'David Fincher', '2h 7min', 'thamnels/sevenposter.jpg', 'thamnels/sevencover.jpg', 'Two detectives, a rookie and a veteran, hunt a serial killer who uses the seven deadly sins as his motives.', '', 'Psychological Drama');

-- --------------------------------------------------------

--
-- Table structure for table `series`
--

CREATE TABLE `series` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `user_rating` varchar(10) DEFAULT NULL,
  `release_year` int(11) DEFAULT NULL,
  `seasons` int(11) DEFAULT NULL,
  `director` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `poster_image` varchar(255) DEFAULT NULL,
  `backdrop_image` varchar(255) DEFAULT NULL,
  `genres` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `series`
--

INSERT INTO `series` (`id`, `title`, `user_rating`, `release_year`, `seasons`, `director`, `description`, `poster_image`, `backdrop_image`, `genres`, `video_url`) VALUES
(1, 'Breaking Bad', '9.5', 2008, 5, 'Vince Gilligan', 'A high school chemistry teacher, Walter White, is diagnosed with cancer and teams up with a former student to manufacture and sell high-purity methamphetamine to secure his family\'s future.', 'thamnels/bbposter.jpg', 'thamnels/bbcover.png', 'Crime, Drama, Thriller', ''),
(2, 'Dark', '8.7', 2017, 3, 'Baran bo Odar / Jantje Friese', 'A missing child sets four interconnected families on a frantic hunt for answers, unearthing a mind-bending conspiracy involving time travel that spans three generations in the small German town of Winden.', 'thamnels/dark.jpg', 'thamnels/darkcover.png', 'Sci-Fi, Thriller, Drama', ''),
(3, 'Peaky Blinders', '8.8', 2013, 6, 'Steven Knight', 'A notorious crime family based in Birmingham, England, in 1919, led by the ambitious and dangerous Tommy Shelby, rises to power.', 'thamnels/pekyp.jpeg', 'thamnels/pekyc.jpg', 'Crime, Drama, Historical', ''),
(4, 'Game of Thrones', '9.2/10', 2011, 8, 'D.B. Weiss / David Benioff', 'Nine noble families fight for control over the mythical lands of Westeros, while a forgotten threat re-emerges from the frozen north.', 'thamnels/gotp.jpg', 'thamnels/gotc.jpg', 'Fantasy, Drama, Action', ''),
(5, 'The Last of Us', '5', 2023, 1, 'Craig Mazin & Neil Druckmann (Creators)', 'After a global pandemic destroys civilization, a hardened survivor takes charge of a 14-year-old girl who may be humanity\'s last hope.', 'thamnels/lastp.jpg', 'thamnels/lastc.png', 'Drama, Horror, Sci-Fi', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_type` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `user_type`, `created_at`) VALUES
(2, 'rand', '$2y$10$OXmtePk80ZXOGZdWy22RPe6MXu//Cf4dSYzF16hRyFfeaVl.bHiJS', 'user', '2025-11-29 17:05:36'),
(3, 'matin', '$2y$10$Ucr05RzAuLhjTqUJS3Y0HehE7A/kNJp8zzgMHV6iHY3XW.NWIi28S', 'user', '2025-11-29 17:07:28'),
(4, 'zana', '$2y$10$yGwEtshalcc2NlQmt2HcleN2QKyoCWSftfbTdDwD/O3As0j900k6a', 'user', '2025-11-29 17:08:50'),
(5, 'tara', '$2y$10$5tz19jAQeCweepRBef4f9uHXT5hW7EkPMvoTrqPQlWkvsAUBbGjTK', 'user', '2025-11-29 17:10:22'),
(6, 'admin', '$2y$10$.Ffzj2V/vzOmiviv7.Hq6.2JZfdbB4xAcuVZys73hsHKXGpeALbGq', 'admin', '2025-11-29 21:47:22'),
(7, 'raman', '$2y$10$VLUKspfALfXP6Xk7w1vUX.H5UQjXCfLD9Hxt6MOSE7QZeidMJIAEC', 'user', '2025-12-01 15:15:27'),
(8, 'harem', '$2y$10$lIZn17d0hxSea7X2dku6HevERcKNEA4MebMUpVGxGVPjOzgf4.hX2', 'user', '2025-12-01 18:19:53'),
(9, 'rand_zana', '$2y$10$8Bd9v/jFts.NHgOS7QaGNuwhGzCPcdihm830HJmmy6Mulq82cZlXu', 'user', '2025-12-02 18:17:13');

-- --------------------------------------------------------

--
-- Table structure for table `user_activity`
--

CREATE TABLE `user_activity` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content_id` int(11) NOT NULL,
  `content_type` enum('movie','series') NOT NULL,
  `rating` int(11) DEFAULT NULL,
  `watched_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_activity`
--

INSERT INTO `user_activity` (`id`, `user_id`, `content_id`, `content_type`, `rating`, `watched_at`) VALUES
(1, 3, 2, 'movie', 5, '2025-12-06 10:11:43'),
(2, 3, 5, 'series', 5, '2025-12-07 14:25:10');

-- --------------------------------------------------------

--
-- Table structure for table `user_tokens`
--

CREATE TABLE `user_tokens` (
  `id` int(11) NOT NULL,
  `selector` varchar(255) NOT NULL,
  `hashed_validator` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  `expiry` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_tokens`
--

INSERT INTO `user_tokens` (`id`, `selector`, `hashed_validator`, `user_id`, `expiry`) VALUES
(3, '9d16d62c4fc3b66498f7d5dfd2253f7b', '$2y$10$3.3M3v7LKNH5xEMJ1RKTlO0I8JlVZjmTM5LKEbkdz6CWVeQN8E2ba', 6, '2026-01-06 17:01:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `series`
--
ALTER TABLE `series`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`username`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `user_activity`
--
ALTER TABLE `user_activity`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `user_tokens`
--
ALTER TABLE `user_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9881;

--
-- AUTO_INCREMENT for table `series`
--
ALTER TABLE `series`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `user_activity`
--
ALTER TABLE `user_activity`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_tokens`
--
ALTER TABLE `user_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `user_activity`
--
ALTER TABLE `user_activity`
  ADD CONSTRAINT `user_activity_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_tokens`
--
ALTER TABLE `user_tokens`
  ADD CONSTRAINT `fk_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
