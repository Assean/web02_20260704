-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- 主機： 127.0.0.1
-- 產生時間： 2026-07-04 11:55:55
-- 伺服器版本： 10.4.32-MariaDB
-- PHP 版本： 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 資料庫： `web02`
--

-- --------------------------------------------------------

--
-- 資料表結構 `articles`
--

CREATE TABLE `articles` (
  `id` int(11) NOT NULL,
  `title` text NOT NULL,
  `date` text NOT NULL DEFAULT '2026/07/04',
  `content` text NOT NULL,
  `WP` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- 傾印資料表的資料 `articles`
--

INSERT INTO `articles` (`id`, `title`, `date`, `content`, `WP`) VALUES
(1, 'SDTEYTR', '2026/07/04', '555', 'admin'),
(2, '123', '2026/07/04', '123\r\n', 'admin'),
(3, 'aaa', '2026/07/04', 'aaa', 'admin'),
(4, '6767', '2026/07/04', '6767', 'a'),
(5, 'aaasss', '2026/07/04', 'aaass', 'admin'),
(6, 'pppp', '2026/07/04', 'pppp', 'admin'),
(7, 'pppp', '2026/07/04', 'pppp', 'admin'),
(8, 'fsgkljdfg', '2026/07/04', 'fgdklgj', 'admin'),
(9, 'aaaaaaaaaaa', '2026/07/04', 'aaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsdaaafsdfsd', 'admin'),
(10, 'dasdsa', '2026/07/04', 'saasd', 'admin'),
(11, 'wddas', '2026/07/04', 'sadsda', 'admin');

-- --------------------------------------------------------

--
-- 資料表結構 `friends`
--

CREATE TABLE `friends` (
  `id` int(11) NOT NULL,
  `staues` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

-- --------------------------------------------------------

--
-- 資料表結構 `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` text NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL,
  `img` text NOT NULL DEFAULT 'default.jpg',
  `bio` text NOT NULL DEFAULT '尚未填寫自我介紹'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- 傾印資料表的資料 `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `img`, `bio`) VALUES
(1, 'a', 'a@a', 'a', 'default.jpg_1.jpg', '尚未填寫自我介紹'),
(2, 'admin', 'admin@admin.com', '1234', 'default.jpg_1.jpg_1.jpg_1.jpg_1.jpg_1.jpg_1.jpg_1.jpg_1.jpg_1.jpg_1.jpg_1.jpg', '尚未填寫自我介紹'),
(3, '1', '1@1', '1', 'default.jpg', '尚未填寫自我介紹'),
(4, '12', '12@12', '12', 'default.jpg', '尚未填寫自我介紹'),
(5, '23', '23@23', '23', 'default.jpg', '尚未填寫自我介紹'),
(6, '16', '16@16', '16', 'default.jpg', '尚未填寫自我介紹'),
(7, '17', '17@17', '17', 'default.jpg', '尚未填寫自我介紹'),
(8, '18', '18@18', '18', 'default.jpg', '尚未填寫自我介紹'),
(9, '19', '19@19', '19', 'default.jpg', '尚未填寫自我介紹');

--
-- 已傾印資料表的索引
--

--
-- 資料表索引 `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`);

--
-- 資料表索引 `friends`
--
ALTER TABLE `friends`
  ADD PRIMARY KEY (`id`);

--
-- 資料表索引 `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- 在傾印的資料表使用自動遞增(AUTO_INCREMENT)
--

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `friends`
--
ALTER TABLE `friends`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
