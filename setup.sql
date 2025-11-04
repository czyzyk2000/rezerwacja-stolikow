
CREATE TABLE `tables` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_polish_ci NOT NULL COMMENT 'Nazwa stolika, np. "Stolik przy oknie 2"',
  `capacity` int(11) NOT NULL COMMENT 'Maksymalna liczba osób przy stoliku',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;



INSERT INTO `tables` (`id`, `name`, `capacity`) VALUES
(1, 'Stolik 2-osobowy #1', 2),
(2, 'Stolik 2-osobowy #2', 2),
(3, 'Stolik 2-osobowy #3', 2),
(4, 'Stolik 4-osobowy #1', 4),
(5, 'Stolik 4-osobowy #2', 4),
(6, 'Stolik 4-osobowy #3', 4),
(7, 'Stolik 4-osobowy #4', 4),
(8, 'Stolik 6-osobowy #1', 6),
(9, 'Stolik 6-osobowy #2', 6),
(10, 'Loża 8-osobowa', 8),
(11, 'Stół bankietowy', 12);


CREATE TABLE `reservations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `table_id` int(11) NOT NULL COMMENT 'Klucz obcy do tabeli tables',
  `customer_name` varchar(100) COLLATE utf8mb4_polish_ci NOT NULL,
  `customer_email` varchar(100) COLLATE utf8mb4_polish_ci NOT NULL,
  `customer_phone` varchar(20) COLLATE utf8mb4_polish_ci NOT NULL,
  `guests` int(11) NOT NULL COMMENT 'Liczba gości',
  `reservation_time` datetime NOT NULL COMMENT 'Data i godzina rozpoczęcia rezerwacji',
  `reservation_end_time` datetime NOT NULL COMMENT 'Obliczony czas końca rezerwacji (dla łatwiejszych zapytań o kolizje)',
  `notes` text COLLATE utf8mb4_polish_ci DEFAULT NULL COMMENT 'Dodatkowe uwagi od klienta',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'Data utworzenia rekordu',
  PRIMARY KEY (`id`),
  KEY `table_id` (`table_id`),
  KEY `reservation_time` (`reservation_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;


ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`table_id`) REFERENCES `tables` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
