-- phpMyAdmin SQL Dump
-- version 4.2.7.1
-- http://www.phpmyadmin.net
--
-- Client :  localhost
-- Généré le :  Sam 15 Novembre 2025 à 22:17
-- Version du serveur :  5.6.20-log
-- Version de PHP :  5.4.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de données :  `restocampus`
--

-- --------------------------------------------------------

--
-- Structure de la table `article`
--

CREATE TABLE IF NOT EXISTS `article` (
`idArticle` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `description` text
) ENGINE=MyISAM  DEFAULT CHARSET=utf8mb4 AUTO_INCREMENT=5 ;

--
-- Contenu de la table `article`
--

INSERT INTO `article` (`idArticle`, `nom`, `description`) VALUES
(1, 'Sandwich Thon', 'Pain, thon, salade, tomate'),
(2, 'Salade Poulet', 'Poulet, salade, tomate, maïs'),
(3, 'Carbonara', 'Des pâtes car c''est bon'),
(4, 'chat', 'viande');

-- --------------------------------------------------------

--
-- Structure de la table `articledisponible`
--

CREATE TABLE IF NOT EXISTS `articledisponible` (
`idDispo` int(11) NOT NULL,
  `idArticle` int(11) NOT NULL,
  `dateHeureDebut` datetime NOT NULL,
  `dateHeureFin` datetime NOT NULL,
  `quantiteMax` int(11) NOT NULL
) ENGINE=MyISAM  DEFAULT CHARSET=utf8mb4 AUTO_INCREMENT=3 ;

--
-- Contenu de la table `articledisponible`
--

INSERT INTO `articledisponible` (`idDispo`, `idArticle`, `dateHeureDebut`, `dateHeureFin`, `quantiteMax`) VALUES
(1, 1, '2025-10-18 07:00:00', '2025-10-18 10:00:00', 15),
(2, 2, '2025-10-18 07:00:00', '2025-10-18 10:00:00', 20);

-- --------------------------------------------------------

--
-- Structure de la table `commande`
--

CREATE TABLE IF NOT EXISTS `commande` (
`idCommande` int(11) NOT NULL,
  `idUtilisateur` int(11) NOT NULL,
  `idDispo` int(11) NOT NULL,
  `quantite` int(11) NOT NULL DEFAULT '1',
  `statut` enum('réservée','récupérée','annulée') NOT NULL DEFAULT 'réservée',
  `dateCommande` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM  DEFAULT CHARSET=utf8mb4 AUTO_INCREMENT=2 ;

--
-- Contenu de la table `commande`
--

INSERT INTO `commande` (`idCommande`, `idUtilisateur`, `idDispo`, `quantite`, `statut`, `dateCommande`) VALUES
(1, 2, 1, 1, 'réservée', '2025-10-17 12:01:05');

-- --------------------------------------------------------

--
-- Structure de la table `ingredient`
--

CREATE TABLE IF NOT EXISTS `ingredient` (
`idIngredient` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `description` text,
  `idArticle` int(11) NOT NULL
) ENGINE=MyISAM  DEFAULT CHARSET=utf8mb4 AUTO_INCREMENT=5 ;

--
-- Contenu de la table `ingredient`
--

INSERT INTO `ingredient` (`idIngredient`, `nom`, `description`, `idArticle`) VALUES
(1, 'Thon', 'Thon naturel', 1),
(2, 'Tomate', 'Tomate fraîche', 1),
(3, 'Poulet', 'Poulet grillé', 2),
(4, 'Salade', 'Feuilles croquantes', 2);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE IF NOT EXISTS `utilisateur` (
`idUtilisateur` int(11) NOT NULL,
  `login` varchar(50) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `motDePasse` varchar(255) NOT NULL,
  `role` enum('admin','etudiant') NOT NULL
) ENGINE=MyISAM  DEFAULT CHARSET=utf8mb4 AUTO_INCREMENT=3 ;

--
-- Contenu de la table `utilisateur`
--

INSERT INTO `utilisateur` (`idUtilisateur`, `login`, `nom`, `prenom`, `motDePasse`, `role`) VALUES
(1, 'admin', 'Durand', 'Paul', 'admin123', 'admin'),
(2, 'etudiant1', 'Martin', 'Julie', 'azerty', 'etudiant');

--
-- Index pour les tables exportées
--

--
-- Index pour la table `article`
--
ALTER TABLE `article`
 ADD PRIMARY KEY (`idArticle`);

--
-- Index pour la table `articledisponible`
--
ALTER TABLE `articledisponible`
 ADD PRIMARY KEY (`idDispo`), ADD KEY `idArticle` (`idArticle`);

--
-- Index pour la table `commande`
--
ALTER TABLE `commande`
 ADD PRIMARY KEY (`idCommande`), ADD KEY `idUtilisateur` (`idUtilisateur`), ADD KEY `idDispo` (`idDispo`);

--
-- Index pour la table `ingredient`
--
ALTER TABLE `ingredient`
 ADD PRIMARY KEY (`idIngredient`), ADD KEY `idArticle` (`idArticle`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
 ADD PRIMARY KEY (`idUtilisateur`), ADD UNIQUE KEY `login` (`login`);

--
-- AUTO_INCREMENT pour les tables exportées
--

--
-- AUTO_INCREMENT pour la table `article`
--
ALTER TABLE `article`
MODIFY `idArticle` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT pour la table `articledisponible`
--
ALTER TABLE `articledisponible`
MODIFY `idDispo` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT pour la table `commande`
--
ALTER TABLE `commande`
MODIFY `idCommande` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT pour la table `ingredient`
--
ALTER TABLE `ingredient`
MODIFY `idIngredient` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
MODIFY `idUtilisateur` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=3;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
