-- Supprime les tables si elles existent déjà pour repartir de zéro (optionn
DROP TABLE IF EXISTS `participations`, `evenements`, `utilisateurs`;

--
-- Table: `utilisateurs`
--
CREATE TABLE `utilisateurs` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` enum('admin','organisateur','participant') NOT NULL DEFAULT 'participant',
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Table: `evenements`
--
CREATE TABLE `evenements` (
  `id_event` int(11) NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `date_event` datetime NOT NULL,
  `lieu` varchar(255) NOT NULL,
  `capacite_max` int(11) NOT NULL,
  `places_disponibles` int(11) NOT NULL,
  `id_organisateur` int(11) NOT NULL,
  PRIMARY KEY (`id_event`),
  KEY `fk_organisateur` (`id_organisateur`),
  CONSTRAINT `fk_organisateur` FOREIGN KEY (`id_organisateur`) REFERENCES `utilisateurs` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Table: `participations`
--
CREATE TABLE `participations` (
  `id_participation` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `id_event` int(11) NOT NULL,
  `nombre_places` int(11) NOT NULL DEFAULT 1,
  `date_reservation` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_participation`),
  UNIQUE KEY `user_event_unique` (`id_user`,`id_event`),
  KEY `fk_event` (`id_event`),
  CONSTRAINT `fk_participation_event` FOREIGN KEY (`id_event`) REFERENCES `evenements` (`id_event`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_participation_user` FOREIGN KEY (`id_user`) REFERENCES `utilisateurs` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;