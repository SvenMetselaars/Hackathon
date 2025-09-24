-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Gegenereerd op: 30 nov 2023 om 12:59
-- Serverversie: 10.4.28-MariaDB
-- PHP-versie: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `form_hackathon`
--

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `subsidie_aanvraag`
--

CREATE TABLE `subsidie_aanvraag` (
  `id` int(11) NOT NULL,
  `opleider` varchar(128) NOT NULL,
  `startdatum` date NOT NULL,
  `einddatum` date NOT NULL,
  `stageUren` int(11) NOT NULL,
  `stageOvereenkomst` longblob NOT NULL,
  `firstNameSupervisor` text NOT NULL,
  `lastNameSupervisor` text NOT NULL,
  `genderSupervisor` text NOT NULL,
  `emailSupervisor` varchar(50) NOT NULL,
  `firstNameStudent` text NOT NULL,
  `lastNameStudent` text NOT NULL,
  `dateOfBirthStudent` date NOT NULL,
  `genderStudent` text NOT NULL,
  `emailStudent` varchar(50) NOT NULL,
  `phoneNumberStudent` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `subsidie_aanvraag`
--

INSERT INTO `subsidie_aanvraag` (`id`, `opleider`, `startdatum`, `einddatum`, `stageUren`, `stageOvereenkomst`, `firstNameSupervisor`, `lastNameSupervisor`, `genderSupervisor`, `emailSupervisor`, `firstNameStudent`, `lastNameStudent`, `dateOfBirthStudent`, `genderStudent`, `emailStudent`, `phoneNumberStudent`) VALUES
(5, 'dfsfdf', '2023-11-18', '2023-11-14', 6, '', 'yesnobitch', 'dsfsdf', 'Male', 'j@gmail.com', 'dfsdf', 'sdfsdfds', '2023-11-02', 'Male', 'j@gmail.com', 612412802);

--
-- Indexen voor geëxporteerde tabellen
--

--
-- Indexen voor tabel `subsidie_aanvraag`
--
ALTER TABLE `subsidie_aanvraag`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT voor geëxporteerde tabellen
--

--
-- AUTO_INCREMENT voor een tabel `subsidie_aanvraag`
--
ALTER TABLE `subsidie_aanvraag`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
