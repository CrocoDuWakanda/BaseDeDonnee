-- phpMyAdmin SQL Dump
-- version 5.2.1deb1+deb12u1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : mar. 08 déc. 2026 à 16:48
-- Version du serveur : 10.11.19-MariaDB-0+deb12u1
-- Version de PHP : 8.2.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `info306_tp_info_gr12`
--

-- --------------------------------------------------------

--
-- Structure de la table `Activite`
--

CREATE TABLE `Activite` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `cout` int(11) NOT NULL,
  `syllabus` text NOT NULL,
  `max_teams` int(10) UNSIGNED NOT NULL,
  `id_periode` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Activite`
--

INSERT INTO `Activite` (`id`, `nom`, `cout`, `syllabus`, `max_teams`, `id_periode`) VALUES
(1, 'Initiation à Python', 50, 'Écrire un programme avec des variables, des conditions et des boucles.', 2, 3),
(2, 'Développement web', 75, 'Créer une page en HTML et la mettre en forme avec CSS.', 2, 3),
(3, 'Requêtes SQL', 90, 'Filtrer des données avec WHERE et relier deux tables avec JOIN.', 2, 3),
(4, 'Programmation Java', 120, 'Créer des classes et manipuler des objets en Java.', 2, 3),
(5, 'Réseaux IP', 60, 'Configurer les adresses IP et tester la connexion entre deux machines.', 2, 3),
(6, 'API en PHP', 80, 'Créer une route GET qui renvoie un étudiant au format JSON.', 2, 3),
(7, 'Prise en main de Git', 45, 'Créer une branche, enregistrer des modifications et fusionner le travail.', 2, 3),
(8, 'Modélisation de bases de données', 100, 'Transformer un schéma entités-associations en tables.', 2, 3),
(9, 'Commandes Linux', 70, 'Manipuler des fichiers et modifier leurs permissions dans le terminal.', 2, 3),
(10, 'Création de jeux avec Pygame', 95, 'Déplacer un personnage et gérer les collisions dans un jeu 2D.', 2, 3);

-- --------------------------------------------------------

--
-- Structure de la table `Activite_Competence`
--

CREATE TABLE `Activite_Competence` (
  `id_activite` int(11) NOT NULL,
  `nom_competence` varchar(50) NOT NULL,
  `niveau` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Activite_Competence`
--

INSERT INTO `Activite_Competence` (`id_activite`, `nom_competence`, `niveau`) VALUES
(2, 'Créer une page HTML', 1),
(3, 'Écrire une requête SELECT', 1),
(3, 'Filtrer des résultats avec WHERE', 1),
(3, 'Regrouper des données avec GROUP BY', 2),
(3, 'Relier deux tables avec JOIN', 2),
(6, 'Développer une API en PHP', 3),
(6, 'Traiter un formulaire en PHP', 2),
(8, 'Créer une table SQL', 1),
(8, 'Modéliser une base de données', 2),
(8, 'Normaliser un schéma relationnel', 3);

-- --------------------------------------------------------

--
-- Structure de la table `Commentaire`
--

CREATE TABLE `Commentaire` (
  `id` int(11) NOT NULL,
  `num_etu` int(11) NOT NULL,
  `id_activite` int(11) NOT NULL,
  `message` text NOT NULL,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Commentaire`
--

INSERT INTO `Commentaire` (`id`, `num_etu`, `id_activite`, `message`, `date_creation`) VALUES
(1, 10, 2, 'Test Baptiste : j\'ai compris les jointures.', '2026-12-08 15:53:24');

-- --------------------------------------------------------

--
-- Structure de la table `Competence`
--

CREATE TABLE `Competence` (
  `nom` varchar(50) NOT NULL,
  `couleur` varchar(50) NOT NULL,
  `icone` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Competence`
--

INSERT INTO `Competence` (`nom`, `couleur`, `icone`) VALUES
('Créer une page HTML', 'brown', 'brightness_1'),
('Créer une table SQL', 'brown', 'brightness_1'),
('Développer une API en PHP', 'brown', 'brightness_1'),
('Écrire une requête SELECT', 'brown', 'brightness_1'),
('Filtrer des résultats avec WHERE', 'brown', 'brightness_1'),
('Modéliser une base de données', 'brown', 'brightness_1'),
('Normaliser un schéma relationnel', 'brown', 'brightness_1'),
('Regrouper des données avec GROUP BY', 'brown', 'brightness_1'),
('Relier deux tables avec JOIN', 'brown', 'brightness_1'),
('Traiter un formulaire en PHP', 'brown', 'brightness_1');

-- --------------------------------------------------------

--
-- Structure de la table `Enseignant`
--

CREATE TABLE `Enseignant` (
  `num_ens` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `mail` varchar(254) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Enseignant`
--

INSERT INTO `Enseignant` (`num_ens`, `nom`, `prenom`, `mail`) VALUES
(1, 'Wayntal', 'David', 'david.wayntal@univ-smb.fr');

-- --------------------------------------------------------

--
-- Structure de la table `Enseignant_Role`
--

CREATE TABLE `Enseignant_Role` (
  `num_ens` int(11) NOT NULL,
  `id_role` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Etat`
--

CREATE TABLE `Etat` (
  `id` int(11) NOT NULL,
  `titre` varchar(100) NOT NULL,
  `couleur` varchar(50) NOT NULL,
  `icone` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Etat`
--

INSERT INTO `Etat` (`id`, `titre`, `couleur`, `icone`) VALUES
(1, 'En ligne', 'green', 'check'),
(2, 'Hors ligne', 'grey', 'close');

-- --------------------------------------------------------

--
-- Structure de la table `Etudiant`
--

CREATE TABLE `Etudiant` (
  `num_etu` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `num_grp` int(11) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `id_etat` int(11) NOT NULL,
  `email` varchar(254) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Etudiant`
--

INSERT INTO `Etudiant` (`num_etu`, `nom`, `prenom`, `num_grp`, `mot_de_passe`, `id_etat`, `email`) VALUES
(1, 'Martin', 'Emma', 1, '$2y$12$nfG45Ah2kX2Lj1V/NIhvr.F5fXSP2gY6rGeteeR3FTiKfUu.WJIq6', 2, 'etudiant1@example.test'),
(2, 'Bernard', 'Lucas', 1, '', 2, 'etudiant2@example.test'),
(3, 'Robert', 'Chloé', 2, '', 2, 'etudiant3@example.test'),
(4, 'Petit', 'Hugo', 2, '', 2, 'etudiant4@example.test'),
(5, 'Durand', 'Inès', 3, '', 2, 'etudiant5@example.test'),
(6, 'Moreau', 'Nathan', 4, '', 2, 'etudiant6@example.test'),
(7, 'Laurent', 'Léa', 5, '$2y$12$Fzz1CX448XYiNaUQEARz7uA8bwlEzY3SpD9zbOdJe.k/S6HDfG8EW', 1, 'etudiant7@example.test'),
(8, 'Roux', 'Adam', 6, '', 2, 'etudiant8@example.test'),
(9, 'Faure', 'Jade', 7, '', 2, 'etudiant9@example.test'),
(10, 'Girard', 'Louis', 8, '', 2, 'etudiant10@example.test');

-- --------------------------------------------------------

--
-- Structure de la table `Groupe`
--

CREATE TABLE `Groupe` (
  `num` int(11) NOT NULL,
  `credit` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Groupe`
--

INSERT INTO `Groupe` (`num`, `credit`, `nom`) VALUES
(1, 100, 'Groupe 1'),
(2, 150, 'Groupe 2'),
(3, 120, 'Groupe 3'),
(4, 200, 'Groupe 4'),
(5, 90, 'Groupe 5'),
(6, 180, 'Groupe 6'),
(7, 130, 'Groupe 7'),
(8, 110, 'Groupe 8'),
(9, 160, 'Groupe 9'),
(10, 140, 'Groupe 10');

-- --------------------------------------------------------

--
-- Structure de la table `Inscription`
--

CREATE TABLE `Inscription` (
  `num_grp` int(11) NOT NULL,
  `id_session` int(11) NOT NULL,
  `montant_paye` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Inscription`
--

INSERT INTO `Inscription` (`num_grp`, `id_session`, `montant_paye`) VALUES
(2, 12, 0);

-- --------------------------------------------------------

--
-- Structure de la table `Note`
--

CREATE TABLE `Note` (
  `num_etu` int(11) NOT NULL,
  `id_activite` int(11) NOT NULL,
  `note` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Note`
--

INSERT INTO `Note` (`num_etu`, `id_activite`, `note`) VALUES
(9, 2, 4);

-- --------------------------------------------------------

--
-- Structure de la table `Periode`
--

CREATE TABLE `Periode` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `couleur` varchar(12) NOT NULL,
  `date_debut` datetime NOT NULL,
  `date_fin` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Periode`
--

INSERT INTO `Periode` (`id`, `nom`, `couleur`, `date_debut`, `date_fin`) VALUES
(1, '1', '#3498DB', '2026-09-01 00:00:00', '2026-09-30 00:00:00'),
(2, '2', '#2ECC71', '2026-10-01 00:00:00', '2026-10-31 00:00:00'),
(3, 'Novembre 2026', '#E74C3C', '2026-11-01 00:00:00', '2026-11-30 00:00:00'),
(4, '4', '#F1C40F', '2026-12-01 00:00:00', '2026-12-31 00:00:00'),
(5, '5', '#9B59B6', '2027-01-01 00:00:00', '2027-01-31 00:00:00'),
(6, '6', '#E67E22', '2027-02-01 00:00:00', '2027-02-28 00:00:00'),
(7, '7', '#1ABC9C', '2027-03-01 00:00:00', '2027-03-31 00:00:00'),
(8, '8', '#34495E', '2027-04-01 00:00:00', '2027-04-30 00:00:00'),
(9, '9', '#E84393', '2027-05-01 00:00:00', '2027-05-31 00:00:00'),
(10, '10', '#7F8C8D', '2027-06-01 00:00:00', '2027-06-30 00:00:00');

-- --------------------------------------------------------

--
-- Structure de la table `Role`
--

CREATE TABLE `Role` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Salle`
--

CREATE TABLE `Salle` (
  `num` varchar(10) NOT NULL,
  `nb_pc` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Salle`
--

INSERT INTO `Salle` (`num`, `nb_pc`) VALUES
('8C-101', 20),
('8C-102', 24),
('8C-103', 16),
('8C-104', 30),
('8C-105', 12),
('8C-201', 18),
('8C-202', 25),
('8C-203', 32),
('8C-204', 10),
('8C-205', 22);

-- --------------------------------------------------------

--
-- Structure de la table `Session`
--

CREATE TABLE `Session` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL,
  `id_activite` int(11) NOT NULL,
  `id_salle` varchar(10) NOT NULL,
  `num_ens` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Session`
--

INSERT INTO `Session` (`id`, `date`, `heure_debut`, `heure_fin`, `id_activite`, `id_salle`, `num_ens`) VALUES
(11, '2026-11-23', '08:00:00', '10:00:00', 1, '8C-101', 1),
(12, '2026-11-23', '10:00:00', '12:00:00', 2, '8C-102', 1),
(13, '2026-11-24', '09:00:00', '11:00:00', 3, '8C-103', 1),
(14, '2026-11-24', '14:00:00', '16:00:00', 4, '8C-104', 1),
(15, '2026-11-25', '08:30:00', '10:30:00', 5, '8C-105', 1),
(16, '2026-11-25', '13:30:00', '15:30:00', 6, '8C-201', 1),
(17, '2026-11-26', '10:00:00', '12:00:00', 7, '8C-202', 1),
(18, '2026-11-26', '14:00:00', '17:00:00', 8, '8C-203', 1),
(19, '2026-11-27', '09:00:00', '11:00:00', 9, '8C-204', 1),
(20, '2026-11-27', '13:00:00', '15:00:00', 10, '8C-205', 1);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `Activite`
--
ALTER TABLE `Activite`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_Activite_nom` (`nom`),
  ADD UNIQUE KEY `uq_nom` (`nom`),
  ADD KEY `fk_activite_periode` (`id_periode`);

--
-- Index pour la table `Activite_Competence`
--
ALTER TABLE `Activite_Competence`
  ADD PRIMARY KEY (`id_activite`,`nom_competence`),
  ADD KEY `nom_competence` (`nom_competence`);

--
-- Index pour la table `Commentaire`
--
ALTER TABLE `Commentaire`
  ADD PRIMARY KEY (`id`),
  ADD KEY `num_etu` (`num_etu`),
  ADD KEY `id_activite` (`id_activite`);

--
-- Index pour la table `Competence`
--
ALTER TABLE `Competence`
  ADD PRIMARY KEY (`nom`);

--
-- Index pour la table `Enseignant`
--
ALTER TABLE `Enseignant`
  ADD PRIMARY KEY (`num_ens`);

--
-- Index pour la table `Enseignant_Role`
--
ALTER TABLE `Enseignant_Role`
  ADD PRIMARY KEY (`num_ens`,`id_role`),
  ADD KEY `id_role` (`id_role`);

--
-- Index pour la table `Etat`
--
ALTER TABLE `Etat`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_Etat_titre` (`titre`),
  ADD UNIQUE KEY `uq_titre` (`titre`);

--
-- Index pour la table `Etudiant`
--
ALTER TABLE `Etudiant`
  ADD PRIMARY KEY (`num_etu`),
  ADD UNIQUE KEY `uq_etudiant_email` (`email`),
  ADD KEY `fk_etudiant_etat` (`id_etat`),
  ADD KEY `fk_etudiant_groupe` (`num_grp`);

--
-- Index pour la table `Groupe`
--
ALTER TABLE `Groupe`
  ADD PRIMARY KEY (`num`);

--
-- Index pour la table `Inscription`
--
ALTER TABLE `Inscription`
  ADD PRIMARY KEY (`num_grp`,`id_session`),
  ADD KEY `id_session` (`id_session`);

--
-- Index pour la table `Note`
--
ALTER TABLE `Note`
  ADD PRIMARY KEY (`num_etu`,`id_activite`),
  ADD KEY `id_activite` (`id_activite`);

--
-- Index pour la table `Periode`
--
ALTER TABLE `Periode`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_Periode_nom` (`nom`),
  ADD UNIQUE KEY `uq_nom` (`nom`);

--
-- Index pour la table `Role`
--
ALTER TABLE `Role`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom` (`nom`);

--
-- Index pour la table `Salle`
--
ALTER TABLE `Salle`
  ADD PRIMARY KEY (`num`);

--
-- Index pour la table `Session`
--
ALTER TABLE `Session`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_session_enseignant` (`num_ens`),
  ADD KEY `fk_session_activite` (`id_activite`),
  ADD KEY `fk_session_salle` (`id_salle`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `Activite`
--
ALTER TABLE `Activite`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `Commentaire`
--
ALTER TABLE `Commentaire`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `Enseignant`
--
ALTER TABLE `Enseignant`
  MODIFY `num_ens` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `Etat`
--
ALTER TABLE `Etat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `Etudiant`
--
ALTER TABLE `Etudiant`
  MODIFY `num_etu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `Groupe`
--
ALTER TABLE `Groupe`
  MODIFY `num` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `Periode`
--
ALTER TABLE `Periode`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `Role`
--
ALTER TABLE `Role`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Session`
--
ALTER TABLE `Session`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `Activite`
--
ALTER TABLE `Activite`
  ADD CONSTRAINT `fk_activite_periode` FOREIGN KEY (`id_periode`) REFERENCES `Periode` (`id`);

--
-- Contraintes pour la table `Activite_Competence`
--
ALTER TABLE `Activite_Competence`
  ADD CONSTRAINT `Activite_Competence_ibfk_1` FOREIGN KEY (`id_activite`) REFERENCES `Activite` (`id`),
  ADD CONSTRAINT `Activite_Competence_ibfk_2` FOREIGN KEY (`nom_competence`) REFERENCES `Competence` (`nom`);

--
-- Contraintes pour la table `Commentaire`
--
ALTER TABLE `Commentaire`
  ADD CONSTRAINT `Commentaire_ibfk_1` FOREIGN KEY (`num_etu`) REFERENCES `Etudiant` (`num_etu`),
  ADD CONSTRAINT `Commentaire_ibfk_2` FOREIGN KEY (`id_activite`) REFERENCES `Activite` (`id`);

--
-- Contraintes pour la table `Enseignant_Role`
--
ALTER TABLE `Enseignant_Role`
  ADD CONSTRAINT `Enseignant_Role_ibfk_1` FOREIGN KEY (`num_ens`) REFERENCES `Enseignant` (`num_ens`),
  ADD CONSTRAINT `Enseignant_Role_ibfk_2` FOREIGN KEY (`id_role`) REFERENCES `Role` (`id`);

--
-- Contraintes pour la table `Etudiant`
--
ALTER TABLE `Etudiant`
  ADD CONSTRAINT `fk_etudiant_etat` FOREIGN KEY (`id_etat`) REFERENCES `Etat` (`id`),
  ADD CONSTRAINT `fk_etudiant_groupe` FOREIGN KEY (`num_grp`) REFERENCES `Groupe` (`num`);

--
-- Contraintes pour la table `Inscription`
--
ALTER TABLE `Inscription`
  ADD CONSTRAINT `Inscription_ibfk_1` FOREIGN KEY (`num_grp`) REFERENCES `Groupe` (`num`),
  ADD CONSTRAINT `Inscription_ibfk_2` FOREIGN KEY (`id_session`) REFERENCES `Session` (`id`);

--
-- Contraintes pour la table `Note`
--
ALTER TABLE `Note`
  ADD CONSTRAINT `Note_ibfk_1` FOREIGN KEY (`num_etu`) REFERENCES `Etudiant` (`num_etu`),
  ADD CONSTRAINT `Note_ibfk_2` FOREIGN KEY (`id_activite`) REFERENCES `Activite` (`id`);

--
-- Contraintes pour la table `Session`
--
ALTER TABLE `Session`
  ADD CONSTRAINT `fk_session_activite` FOREIGN KEY (`id_activite`) REFERENCES `Activite` (`id`),
  ADD CONSTRAINT `fk_session_enseignant` FOREIGN KEY (`num_ens`) REFERENCES `Enseignant` (`num_ens`),
  ADD CONSTRAINT `fk_session_salle` FOREIGN KEY (`id_salle`) REFERENCES `Salle` (`num`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
