-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 22 juil. 2026 à 11:56
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `bibliotheque`
--

-- --------------------------------------------------------

--
-- Structure de la table `auteur`
--

CREATE TABLE `auteur` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `nationalite` varchar(100) DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `bio` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `auteur`
--

INSERT INTO `auteur` (`id`, `nom`, `prenom`, `nationalite`, `date_naissance`, `bio`) VALUES
(1, 'Hugo', 'Victor', 'Français', '1802-02-28', 'Victor Hugo est un géant du XIXᵉ siècle, chef de file du romantisme et auteur de chefs-d\'œuvre comme Les Misérables. Écrivain polyvalent et homme politique engagé contre l\'injustice et la peine de mort, il incarne l\'esprit humaniste et républicain de la France.'),
(2, 'Flaubert', 'Gustave', 'Français', '1821-12-12', 'Figure majeure du XIXᵉ siècle, Flaubert est célèbre pour sa rigueur d\'écriture obsessionnelle et sa recherche du \"mot juste\". Père du réalisme moderne avec Madame Bovary, il s\'est attaché à dépeindre la psychologie humaine et la médiocrité bourgeoise avec un regard objectif et sans concession.'),
(3, 'Zola', 'Emile', 'Français', '1840-04-02', 'Chef de file du naturalisme, Zola a voulu appliquer la méthode scientifique à la littérature, notamment à travers sa fresque des Rougon-Macquart qui analyse l\'impact de l\'hérédité et du milieu social. C\'était aussi un intellectuel engagé, célèbre pour son article « J\'accuse… ! » lors de l\'affaire Dreyfus.'),
(4, 'Shakespeare', 'William', 'Anglais', '1564-04-26', 'Considéré comme le plus grand dramaturge et poète de la langue anglaise, Shakespeare a révolutionné le théâtre à l\'époque élisabéthaine. Auteur de tragédies et comédies immortelles comme Hamlet, Roméo et Juliette ou Macbeth, il a exploré avec une finesse psychologique inédite les passions, la folie et la complexité de l\'âme humaine'),
(5, 'Dickens', 'Charles', 'Anglais', '1812-02-07', 'Écrivain incontournable de l\'ère victorienne, Dickens a été marqué par une enfance modeste qui a nourri son œuvre. Auteur de romans populaires très engagés comme Oliver Twist et David Copperfield, il a combiné réalisme, satire et compassion pour dénoncer la misère sociale, le travail des enfants et les injustices de la révolution industrielle.');

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

CREATE TABLE `categorie` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `code` varchar(20) NOT NULL,
  `description` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`id`, `nom`, `code`, `description`) VALUES
(1, 'Roman', 'ROM', 'Œuvre de fiction en prose racontant les aventures et l\'évolution de personnages imaginaires ou réels.'),
(2, 'Théâtre', 'THE', 'Textes dramatiques (comédies, tragédies, drames) destinés à être joués sur scène par des comédiens.'),
(3, 'Poésie', 'POE', 'Art du langage axé sur le rythme, les sonorités et l\'expression des sentiments et des images.'),
(4, 'Science-Fiction', 'SF', 'Récits explorant des futurs imaginaires, des avancées technologiques, la conquête spatiale ou la dystopie.'),
(5, 'Fantasy', 'FNT', 'Littérature de l\'imaginaire se déroulant dans des univers merveilleux dotés de magie et de créatures légendaires.'),
(6, 'Essai & Philosophie', 'ESS', 'Textes de réflexion personnelle, d\'analyse littéraire, politique ou philosophique sur divers sujets de société.'),
(7, 'Biographie & Mémoires', 'BIO', 'Récits retraçant la vie d\'une personne réelle ou mémoires rédigés à partir d\'un vécu historique.'),
(8, 'Drame', 'DRA', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `emprunt`
--

CREATE TABLE `emprunt` (
  `id` int(11) NOT NULL,
  `nom_emprunteur` varchar(150) NOT NULL,
  `email_emprunteur` varchar(180) NOT NULL,
  `date_emprunt` datetime NOT NULL,
  `date_retour_prevue` datetime NOT NULL,
  `date_retour_effective` datetime DEFAULT NULL,
  `statut` varchar(20) NOT NULL,
  `remarques` longtext DEFAULT NULL,
  `livre_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `emprunt`
--

INSERT INTO `emprunt` (`id`, `nom_emprunteur`, `email_emprunteur`, `date_emprunt`, `date_retour_prevue`, `date_retour_effective`, `statut`, `remarques`, `livre_id`) VALUES
(1, 'Andy Wilson', 'andywilson@gmail.com', '2026-07-22 10:09:00', '2026-08-05 10:09:00', NULL, 'en_cours', NULL, 1),
(2, 'RAZAFIMANDIMBY Mirado', 'miradorazafimandimby@gmail.com', '2026-07-12 10:10:00', '2026-07-22 10:10:00', NULL, 'en_cours', NULL, 4),
(3, 'Jean Baptiste', 'jeanbaptiste@gmail.com', '2026-06-22 10:11:00', '2026-07-25 10:11:00', '2026-07-22 10:11:00', 'retourne', NULL, 3),
(4, 'RASOANAIVO Fandresena', 'rasoanaivofandresena@gmail.com', '2026-07-22 10:43:00', '2026-08-05 10:43:00', '2026-07-22 10:45:00', 'retourne', NULL, 9),
(5, 'Rakoto Nandrasana', 'rakotonandrasana@gmail.com', '2026-07-22 10:43:00', '2026-07-24 10:43:00', NULL, 'en_cours', NULL, 2),
(6, 'Rakoto Miché', 'micherakoto@gmail.com', '2026-07-12 10:44:00', '2026-07-20 10:44:00', NULL, 'en_cours', NULL, 10);

-- --------------------------------------------------------

--
-- Structure de la table `livre`
--

CREATE TABLE `livre` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `isbn` varchar(20) NOT NULL,
  `editeur` varchar(100) DEFAULT NULL,
  `date_publication` date DEFAULT NULL,
  `nb_pages` int(11) DEFAULT NULL,
  `stock_total` int(11) NOT NULL,
  `stock_disponible` int(11) NOT NULL,
  `resume` longtext DEFAULT NULL,
  `auteur_id` int(11) NOT NULL,
  `categorie_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `livre`
--

INSERT INTO `livre` (`id`, `titre`, `isbn`, `editeur`, `date_publication`, `nb_pages`, `stock_total`, `stock_disponible`, `resume`, `auteur_id`, `categorie_id`) VALUES
(1, 'Madame Bovary', '978-2070413119', NULL, NULL, 448, 5, 4, 'Émma Bovary, épouse d\'un médecin de province, s\'ennuie profondément dans sa vie conjugale. En quête de passions romantiques inspirées de ses lectures, elle s\'engage dans des liaisons amoureuses et des dépenses excessives qui la mèneront à sa perte.', 2, 1),
(2, 'Hamlet', '978-2070386192', NULL, NULL, 192, 4, 3, 'Le jeune prince du Danemark, Hamlet, découvre par l\'ombre de son père que celui-ci a été assassiné par son propre frère Claudius, devenu roi. Étreint par le doute et la mélancolie, Hamlet simule la folie pour accomplir sa vengeance.', 4, 2),
(3, 'Les Contemplations', '978-2070363230', NULL, NULL, 512, 2, 2, 'Recueil de poèmes retraçant 25 ans de la vie de l\'auteur. Divisé en deux parties (Autrefois et Aujourd\'hui), l\'ouvrage est marqué par le deuil tragique de sa fille Léopoldine et l\'expression des sentiments lyriques, philosophiques et spirituels.', 1, 3),
(4, 'La Bête humaine', '978-2070360345', NULL, NULL, 464, 1, 0, 'Jacques Lantier, mécanicien de locomotive atteint d\'une pulsion homicide héréditaire, se retrouve mêlé à un meurtre passionnel. Le roman explore la fascination du XIXᵉ siècle pour l\'ère industrielle et la folie humaine.', 3, 4),
(5, 'Le Dernier Jour d\'un condamné', '978-2253006237', NULL, NULL, 128, 6, 6, 'Journal intime d\'un homme anonyme condamné à mort, racontant ses dernières heures de souffrance psychologique et de peur. Victor Hugo livre ici un réquisitoire poignant contre la peine de mort.', 1, 6),
(6, 'David Copperfield', '978-2070411200', NULL, NULL, 1120, 3, 3, 'Largement inspiré de la jeunesse de Charles Dickens, ce roman raconte le parcours de David, de son enfance difficile marquée par la maltraitance et le travail forcé jusqu\'à sa réussite en tant qu\'écrivain accompli.', 5, 7),
(7, 'Oliver Twist', '978-2070415953', NULL, NULL, 560, 4, 4, 'Orphelin élevé dans une maison de correction, le jeune Oliver Twist s\'enfuit à Londres où il se retrouve malgré lui entraîné dans une bande de jeunes voleurs menée par le sinistre Fagin.', 5, 1),
(8, 'Un chant de Noël', '978-2070628834', NULL, NULL, 160, 7, 7, 'Ebenezer Scrooge, un vieillard avare et aigri, reçoit la visite de trois spectres la nuit de Noël (le Passé, le Présent et le Futur) qui vont transformer sa vision du monde et de la générosité.', 5, 5),
(9, 'L\'Education sentimentale', '978-2070413126', NULL, NULL, 624, 12, 12, 'Frédéric Moreau, jeune provincial arrivé à Paris, tombe éperdument amoureux d\'une femme mariée plus âgée, Mme Arnoux. Le roman retrace ses désillusions amoureuses et politiques à travers les bouleversements de la société du XIXᵉ siècle.', 2, 1),
(10, 'Trois contes', '978-2070368303', NULL, NULL, 224, 8, 7, 'Recueil composé de trois récits distincts (Un cœur simple, La Légende de Saint Julien l\'Hospitalier, et Hérodias) qui illustrent la maîtrise stylistique et la diversité thématique de Flaubert.', 2, 5),
(11, 'Notre-Dame de Paris', '978-2070413416', NULL, NULL, 640, 1, 1, 'Au cœur du Paris médiéval, Quasimodo, le sonneur de cloches contrefait de la cathédrale Notre-Dame, se prend d\'une passion tragique pour la sublime bohémienne Esmeralda.', 1, 1),
(12, 'Hernani', '978-2080705433', NULL, NULL, 192, 4, 4, 'Pièce maîtresse du drame romantique, elle met en scène le noble proscrit Hernani et son amour impossible pour Doña Sol, au milieu d\'intrigues d\'honneur, de pouvoir et de passion en Espagne.', 1, 2),
(13, 'Macbeth', '978-2070386222', NULL, NULL, 160, 1, 1, 'Poussé par trois sorcières et par l\'ambition dévorante de son épouse, le général écossais Macbeth assassine son roi pour s\'emparer du trône, basculant ainsi dans la tyrannie, la paranoïa et la culpabilité.', 4, 8);

-- --------------------------------------------------------

--
-- Structure de la table `messenger_messages`
--

CREATE TABLE `messenger_messages` (
  `id` bigint(20) NOT NULL,
  `body` longtext NOT NULL,
  `headers` longtext NOT NULL,
  `queue_name` varchar(190) NOT NULL,
  `created_at` datetime NOT NULL,
  `available_at` datetime NOT NULL,
  `delivered_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `auteur`
--
ALTER TABLE `auteur`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_497DD63477153098` (`code`);

--
-- Index pour la table `emprunt`
--
ALTER TABLE `emprunt`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_364071D737D925CB` (`livre_id`);

--
-- Index pour la table `livre`
--
ALTER TABLE `livre`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_AC634F99CC1CF4E6` (`isbn`),
  ADD KEY `IDX_AC634F9960BB6FE6` (`auteur_id`),
  ADD KEY `IDX_AC634F99BCF5E72D` (`categorie_id`);

--
-- Index pour la table `messenger_messages`
--
ALTER TABLE `messenger_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750` (`queue_name`,`available_at`,`delivered_at`,`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `auteur`
--
ALTER TABLE `auteur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `categorie`
--
ALTER TABLE `categorie`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `emprunt`
--
ALTER TABLE `emprunt`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `livre`
--
ALTER TABLE `livre`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `messenger_messages`
--
ALTER TABLE `messenger_messages`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `emprunt`
--
ALTER TABLE `emprunt`
  ADD CONSTRAINT `FK_364071D737D925CB` FOREIGN KEY (`livre_id`) REFERENCES `livre` (`id`);

--
-- Contraintes pour la table `livre`
--
ALTER TABLE `livre`
  ADD CONSTRAINT `FK_AC634F9960BB6FE6` FOREIGN KEY (`auteur_id`) REFERENCES `auteur` (`id`),
  ADD CONSTRAINT `FK_AC634F99BCF5E72D` FOREIGN KEY (`categorie_id`) REFERENCES `categorie` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
