-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : dim. 06 déc. 2026 à 10:06
-- Version du serveur : 10.11.16-MariaDB
-- Version de PHP : 8.5.12

CREATE DATABASE IF NOT EXISTS `techsolutions`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `techsolutions`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `techsolutions`
--

-- --------------------------------------------------------

--
-- Structure de la table `actualites`
--

CREATE TABLE `actualites` (
  `id` int(11) NOT NULL,
  `titre` varchar(150) NOT NULL,
  `images` blob NOT NULL,
  `resume` text NOT NULL,
  `lien` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `actualites`
--

INSERT INTO `actualites` (`id`, `titre`, `images`, `resume`, `lien`) VALUES
(1, 'Mistral lève 3 Md€ pour placer l’IA souveraine et ouverte à la pointe de la technologie', 0x696d616765732f62376363366439326531653830323831626639336634646236666636396439302e77656270, 'Mistral AI annonce une levée de fonds de 3 milliards d’euros, menée notamment par Samsung Electronics, portant sa valorisation à plus de 21 milliards d’euros. \r\nL’entreprise veut accélérer le développement de ses modèles d’IA de pointe et renforcer ses infrastructures de calcul.', 'https://mistral.ai/fr/news/mistral-makes-sovereign-open-weight-ai-to-frontier/'),
(2, 'L’opportunité d’IA industrielle en Europe – Un plan centré sur l’humain', 0x696d616765732f63303832353036303237616361353530643833386330336263333064383237332e77656270, 'La Commission européenne présente son plan stratégique pour développer l’IA industrielle en Europe à l’horizon 2030, afin de renforcer la compétitivité européenne et de réduire sa dépendance technologique vis-à-vis des États-Unis et de la Chine. Le plan, présenté le 30 novembre 2026 par Jim Hagemann Snabe à Ursula von der Leyen, identifie 10 initiatives prioritaires (« Game Changers ») dans 6 secteurs : santé, transports, industrie manufacturière, agroalimentaire, défense et spatial, et robotique. Il vise également à renforcer 4 piliers technologiques : les modèles d’IA, la gouvernance, les capacités de calcul et les semi-conducteurs.', 'https://commission.europa.eu/topics/artificial-intelligence/industrial-ai-blueprint_en'),
(3, 'OVHcloud lance de nouveaux produits d’intelligence artificielle et de cloud hébergés en Europe', 0x696d616765732f36353730313733623963623334356133343362306164613531323139313865612e6a7067, 'OVHcloud annonce le lancement de 55 nouveaux produits dédiés au cloud et à l’intelligence artificielle, hébergés sur des infrastructures européennes. Cette offre comprend notamment l’accès aux dernières puces NVIDIA Blackwell, une suite bureautique intégrant des assistants IA et des solutions de calcul et d’hébergement. Ses centres de données disposent de 110 MW de capacité disponible, permettant d’accueillir jusqu’à 60 000 puces Blackwell.', 'https://www.reuters.com/business/ovhcloud-launches-ai-cloud-products-hosted-europe-2026-11-19/');

-- --------------------------------------------------------

--
-- Structure de la table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `mail` varchar(150) NOT NULL,
  `telephone` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `clients`
--

INSERT INTO `clients` (`id`, `mot_de_passe`, `prenom`, `nom`, `mail`, `telephone`) VALUES
(1, '$2y$12$LKTshbzXyPR8abquQDErye9SlbQWW22.PkRLw.zDBvwIUqE7f5Ode', 'Max', 'Max', 'max@gmail.com', '0606060606');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `identifiant` varchar(30) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `service` varchar(50) NOT NULL,
  `role` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `identifiant`, `mot_de_passe`, `prenom`, `nom`, `service`, `role`) VALUES
(1, 'mdurand', '$2y$10$8efjRCz/DQeIi.6TCqPPiO8crX84acHbKe5wGV3T7BUlzpMe9hxWW', 'Martin', 'Durand', 'Informatique', 'admin'),
(2, 'jmoreau', '$2y$10$1IFUf30NlciWsBb8xFLg9.kTYUnMTqP0FaDi.KjUy7Y25CPXf8TuC', 'Julie', 'Moreau', 'Accueil', 'salarie'),
(3, 'kbenali', '$2y$10$UO.SaAKfiqvt2W8mp1D/p.27S8WG8z3JwLhxp4nF5GenoAkGJdAgy', 'Karim', 'Benali', 'Comptabilité', 'salarie'),
(4, 'lpetit', '$2y$10$NJIWyOzQtnhvcv2mGg5QSu8tHELE9eLAu3stQZsDG7snVsZa3H8ta', 'Lucas', 'Petit', 'Technique', 'salarie'),
(5, 'sgarcia', '$2y$10$wzb3foPXxWIwXVfeKFfoFe36ZfvudcSMGGCvWeXyNEF/p6zp7CVt2', 'Sofia', 'Garcia', 'Technique', 'salarie'),
(6, 'tleroy', '$2y$10$DrqrZQW59A.pw1MjyXbUyOKy4Zrlu9ANcn0H8uIB52QHoVlaLxBI6', 'Thomas', 'Leroy', 'Technique', 'salarie'),
(7, 'cfontaine', '$2y$10$70dy1amCh9Jiv9Vn7KkNbeDHqZvojxg.U1OYq2HqUPZUrHfuVcYYW', 'Camille', 'Fontaine', 'Commercial', 'salarie'),
(8, 'nrousseau', '$2y$10$YhRrClnD4ZYuOtgkEwLCreoE/oGIbe6AFr58Q21flkw7Up8Nm2jBa', 'Nadia', 'Rousseau', 'Commercial', 'salarie');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `actualites`
--
ALTER TABLE `actualites`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `identifiant` (`identifiant`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `actualites`
--
ALTER TABLE `actualites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
