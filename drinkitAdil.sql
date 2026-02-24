-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Янв 14 2026 г., 10:31
-- Версия сервера: 10.4.28-MariaDB
-- Версия PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `drinkitAdil`
--

-- --------------------------------------------------------

--
-- Структура таблицы `ainesosa`
--

CREATE TABLE `ainesosa` (
  `id` int(11) NOT NULL,
  `nimi` varchar(100) NOT NULL,
  `lisatiedot` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `ainesosa`
--

INSERT INTO `ainesosa` (`id`, `nimi`, `lisatiedot`) VALUES
(1, 'maito', NULL),
(10, 'vesi', NULL),
(13, 'juusto', NULL),
(14, 'ananas', NULL),
(46, 'Teelehti', NULL),
(49, 'Sokeri', NULL),
(50, 'banaani', NULL),
(51, '1234', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `drinkinAinesosa`
--

CREATE TABLE `drinkinAinesosa` (
  `id` int(11) NOT NULL,
  `drinkki_id` int(11) NOT NULL,
  `ainesosa_id` int(11) NOT NULL,
  `maara` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `drinkinAinesosa`
--

INSERT INTO `drinkinAinesosa` (`id`, `drinkki_id`, `ainesosa_id`, `maara`) VALUES
(21, 4, 1, '2 dl'),
(22, 4, 10, '1 tl'),
(23, 4, 49, '1 tl'),
(24, 5, 1, '12'),
(25, 5, 10, '123'),
(28, 7, 13, '111'),
(29, 7, 13, '111');

-- --------------------------------------------------------

--
-- Структура таблицы `drinkki`
--

CREATE TABLE `drinkki` (
  `id` int(11) NOT NULL,
  `nimi` varchar(100) NOT NULL,
  `juomalaji_id` int(11) NOT NULL,
  `ohje` text DEFAULT NULL,
  `luotu_pvm` date DEFAULT NULL,
  `tila` varchar(20) DEFAULT NULL,
  `hyvaksytty` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `drinkki`
--

INSERT INTO `drinkki` (`id`, `nimi`, `juomalaji_id`, `ohje`, `luotu_pvm`, `tila`, `hyvaksytty`) VALUES
(4, 'Kahvi', 1, 'Kaada kuuma vesi kahvin päälle tai käytä kahvinkeitintä.', NULL, NULL, 1),
(5, '12346790+', 1, 'esaa', NULL, NULL, 1),
(7, '1111', 1, '111', NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Структура таблицы `juomalaji`
--

CREATE TABLE `juomalaji` (
  `id` int(11) NOT NULL,
  `nimi` varchar(50) NOT NULL,
  `kuvaus` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `juomalaji`
--

INSERT INTO `juomalaji` (`id`, `nimi`, `kuvaus`) VALUES
(1, 'Pepsi', 'esim');

-- --------------------------------------------------------

--
-- Структура таблицы `kayttaja`
--

CREATE TABLE `kayttaja` (
  `id` int(11) NOT NULL,
  `kayttajatunnus` varchar(50) NOT NULL,
  `sahkoposti` varchar(100) NOT NULL,
  `salasana` varchar(255) NOT NULL,
  `rooli` varchar(20) NOT NULL,
  `aktiivinen` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `kayttaja`
--

INSERT INTO `kayttaja` (`id`, `kayttajatunnus`, `sahkoposti`, `salasana`, `rooli`, `aktiivinen`) VALUES
(4, 'adil', 'adil', '$2y$10$yMCFhRiX0bKMtm7/IyGeFuUVqe1.lWtbp6alVXNuNaxZOEu4NL.4S', 'user', 1),
(6, '', '', '$2y$10$cdFn7c0VbMOSBnMPHb9TdebButmR5IerbWQdmuBZ8XQQ3ia0k/B9y', 'user', 1),
(7, 'Adil123', '1234@gmail.com', '$2y$10$K3EIDknprt9tW4.26ZPRM.RChBgOQn4vYocckR/e59M50x5TMnpMm', 'admin', 1),
(9, 'a1', 'a1', '$2y$10$GgYVhUcfJUPGczmOJp18W.sELUhBUVMxfJiIhjOB4ySX7D4y.k2qi', 'admin', 1);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `ainesosa`
--
ALTER TABLE `ainesosa`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `drinkinAinesosa`
--
ALTER TABLE `drinkinAinesosa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_da_drinkki` (`drinkki_id`),
  ADD KEY `fk_da_ainesosa` (`ainesosa_id`);

--
-- Индексы таблицы `drinkki`
--
ALTER TABLE `drinkki`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_drinkki_juomalaji` (`juomalaji_id`);

--
-- Индексы таблицы `juomalaji`
--
ALTER TABLE `juomalaji`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `kayttaja`
--
ALTER TABLE `kayttaja`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `ainesosa`
--
ALTER TABLE `ainesosa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT для таблицы `drinkinAinesosa`
--
ALTER TABLE `drinkinAinesosa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT для таблицы `drinkki`
--
ALTER TABLE `drinkki`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `juomalaji`
--
ALTER TABLE `juomalaji`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `kayttaja`
--
ALTER TABLE `kayttaja`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `drinkinAinesosa`
--
ALTER TABLE `drinkinAinesosa`
  ADD CONSTRAINT `fk_da_ainesosa` FOREIGN KEY (`ainesosa_id`) REFERENCES `ainesosa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_da_drinkki` FOREIGN KEY (`drinkki_id`) REFERENCES `drinkki` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `drinkki`
--
ALTER TABLE `drinkki`
  ADD CONSTRAINT `fk_drinkki_juomalaji` FOREIGN KEY (`juomalaji_id`) REFERENCES `juomalaji` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
