-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 02 Haz 2025, 18:52:00
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `pomodoro`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `duty`
--

CREATE TABLE `duty` (
  `Duty_Id` int(11) NOT NULL,
  `Task_Id` int(11) DEFAULT NULL,
  `Content` varchar(255) DEFAULT NULL,
  `Status` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `duty`
--

INSERT INTO `duty` (`Duty_Id`, `Task_Id`, `Content`, `Status`) VALUES
(2, 3, 'yeni deneme', 1),
(3, 2, '3.deneme', 0),
(5, 2, 'x', 0),
(6, 3, 'ekmek', 0),
(8, 1, 'makarna', 1),
(9, 1, 'deneme maddesi', 0),
(10, 12, 'direksiyon dersi', 1),
(11, 12, 'ütü  yapmak', 0),
(12, 12, 'yemek yapılacak', 0),
(13, 12, 'projeyi bitir', 1),
(19, 14, '1', 1),
(20, 14, '2', 1),
(21, 14, '3', 1),
(24, 1, '2', 0),
(25, 1, 'deneme maddesi', 0),
(26, 14, 'deneme maddesi', 0);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `events`
--

CREATE TABLE `events` (
  `Event_Id` int(11) NOT NULL,
  `User_Id` int(11) DEFAULT NULL,
  `Title` varchar(100) NOT NULL,
  `Event_Date` date NOT NULL,
  `Description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `pomodoros`
--

CREATE TABLE `pomodoros` (
  `Pomo_Id` int(11) NOT NULL,
  `User_Id` int(11) NOT NULL,
  `Start_time` time NOT NULL,
  `End_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `tasks`
--

CREATE TABLE `tasks` (
  `Task_Id` int(11) NOT NULL,
  `User_Id` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `tasks`
--

INSERT INTO `tasks` (`Task_Id`, `User_Id`, `Title`) VALUES
(1, 1, 'deneme'),
(2, 1, 'deneme3'),
(3, 1, 'Alışveriş Listem'),
(12, 1, 'Toplu deneme'),
(14, 1, 'mustafa deneme');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `users`
--

CREATE TABLE `users` (
  `User_Id` int(11) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Is_Admin` tinyint(1) DEFAULT 0,
  `Remember_Token` varchar(255) DEFAULT NULL,
  `Is_Online` tinyint(1) DEFAULT 0,
  `Force_Logout` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `users`
--

INSERT INTO `users` (`User_Id`, `Username`, `Email`, `Password`, `Is_Admin`, `Remember_Token`, `Is_Online`, `Force_Logout`) VALUES
(1, 'Mahmut', 'aydinalpm288@gmail.com', '$2y$10$tstMfMav/m7IgGgHqk/gz.tou/hhBP9tC7apBmV1QMGJT4F78gOMC', 0, NULL, 1, 0);

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `duty`
--
ALTER TABLE `duty`
  ADD PRIMARY KEY (`Duty_Id`),
  ADD KEY `Task_Id` (`Task_Id`);

--
-- Tablo için indeksler `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`Event_Id`),
  ADD KEY `User_Id` (`User_Id`);

--
-- Tablo için indeksler `pomodoros`
--
ALTER TABLE `pomodoros`
  ADD PRIMARY KEY (`Pomo_Id`),
  ADD KEY `User_Id` (`User_Id`);

--
-- Tablo için indeksler `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`Task_Id`),
  ADD KEY `User_Id` (`User_Id`);

--
-- Tablo için indeksler `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`User_Id`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `duty`
--
ALTER TABLE `duty`
  MODIFY `Duty_Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Tablo için AUTO_INCREMENT değeri `events`
--
ALTER TABLE `events`
  MODIFY `Event_Id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `pomodoros`
--
ALTER TABLE `pomodoros`
  MODIFY `Pomo_Id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `tasks`
--
ALTER TABLE `tasks`
  MODIFY `Task_Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Tablo için AUTO_INCREMENT değeri `users`
--
ALTER TABLE `users`
  MODIFY `User_Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `duty`
--
ALTER TABLE `duty`
  ADD CONSTRAINT `duty_ibfk_1` FOREIGN KEY (`Task_Id`) REFERENCES `tasks` (`Task_Id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`User_Id`) REFERENCES `users` (`User_Id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `pomodoros`
--
ALTER TABLE `pomodoros`
  ADD CONSTRAINT `pomodoros_ibfk_1` FOREIGN KEY (`User_Id`) REFERENCES `users` (`User_Id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`User_Id`) REFERENCES `users` (`User_Id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
