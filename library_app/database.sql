-- =============================================
-- Université - Système de Gestion de Bibliothèque
-- Base de données: university_library
-- =============================================

CREATE DATABASE IF NOT EXISTS university_library CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE university_library;

-- =============================================
-- 1. Table: Categorie (Catégories de livres)
-- =============================================
CREATE TABLE Categorie (
    categorie_id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- 2. Table: Editeur (Éditeurs)
-- =============================================
CREATE TABLE Editeur (
    editeur_id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(150) NOT NULL,
    adresse VARCHAR(255),
    email VARCHAR(100),
    telephone VARCHAR(20)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- 3. Table: Auteur (Auteurs)
-- =============================================
CREATE TABLE Auteur (
    auteur_id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    nationalite VARCHAR(50),
    date_naissance DATE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- 4. Table: Livre (Livres)
-- =============================================
CREATE TABLE Livre (
    livre_id INT PRIMARY KEY AUTO_INCREMENT,
    isbn VARCHAR(20) UNIQUE,
    titre VARCHAR(255) NOT NULL,
    annee_publication INT,
    categorie_id INT,
    editeur_id INT,
    FOREIGN KEY (categorie_id) REFERENCES Categorie(categorie_id) ON DELETE SET NULL,
    FOREIGN KEY (editeur_id) REFERENCES Editeur(editeur_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- 5. Table: Livre_Auteur (Relation Many-to-Many)
-- =============================================
CREATE TABLE Livre_Auteur (
    livre_id INT,
    auteur_id INT,
    PRIMARY KEY (livre_id, auteur_id),
    FOREIGN KEY (livre_id) REFERENCES Livre(livre_id) ON DELETE CASCADE,
    FOREIGN KEY (auteur_id) REFERENCES Auteur(auteur_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- 6. Table: Exemplaire (Exemplaires physiques)
-- =============================================
CREATE TABLE Exemplaire (
    exemplaire_id INT PRIMARY KEY AUTO_INCREMENT,
    livre_id INT NOT NULL,
    numero_inventaire VARCHAR(50) UNIQUE NOT NULL,
    date_acquisition DATE,
    etat VARCHAR(50) DEFAULT 'Bon',
    disponible BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (livre_id) REFERENCES Livre(livre_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- 7. Table: Utilisateur (Étudiants et Enseignants)
-- =============================================
CREATE TABLE Utilisateur (
    utilisateur_id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    telephone VARCHAR(20),
    type_utilisateur ENUM('Admin', 'Etudiant', 'Enseignant') NOT NULL,
    date_inscription DATE DEFAULT (CURRENT_DATE),
    numero_etudiant VARCHAR(50) UNIQUE,
    filiere VARCHAR(100),
    departement VARCHAR(100),
    mot_de_passe VARCHAR(255) DEFAULT '123456'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- 8. Table: Emprunt (Emprunts et retours)
-- =============================================
CREATE TABLE Emprunt (
    emprunt_id INT PRIMARY KEY AUTO_INCREMENT,
    exemplaire_id INT NOT NULL,
    utilisateur_id INT NOT NULL,
    date_emprunt DATE NOT NULL DEFAULT (CURRENT_DATE),
    date_retour_prevue DATE NOT NULL,
    date_retour_effective DATE,
    statut ENUM('En cours', 'Retourné', 'En retard') DEFAULT 'En cours',
    FOREIGN KEY (exemplaire_id) REFERENCES Exemplaire(exemplaire_id) ON DELETE CASCADE,
    FOREIGN KEY (utilisateur_id) REFERENCES Utilisateur(utilisateur_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- 9. Table: Historique_Emprunt (Archive des emprunts)
-- =============================================
CREATE TABLE Historique_Emprunt (
    historique_id INT PRIMARY KEY AUTO_INCREMENT,
    emprunt_id INT NOT NULL,
    exemplaire_id INT NOT NULL,
    utilisateur_id INT NOT NULL,
    date_emprunt DATE NOT NULL,
    date_retour_prevue DATE NOT NULL,
    date_retour_effective DATE,
    jours_retard INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- 10. Table: Reservation (Réservations de livres)
-- =============================================
CREATE TABLE Reservation (
    reservation_id INT PRIMARY KEY AUTO_INCREMENT,
    livre_id INT NOT NULL,
    utilisateur_id INT NOT NULL,
    date_reservation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('En attente', 'Notifié', 'Annulé') DEFAULT 'En attente',
    date_notification DATETIME NULL,
    FOREIGN KEY (livre_id) REFERENCES Livre(livre_id) ON DELETE CASCADE,
    FOREIGN KEY (utilisateur_id) REFERENCES Utilisateur(utilisateur_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- 11. Table: Notification (Notifications utilisateur)
-- =============================================
CREATE TABLE Notification (
    notification_id INT PRIMARY KEY AUTO_INCREMENT,
    utilisateur_id INT NOT NULL,
    type_notification ENUM('reservation_disponible', 'emprunt_rappel', 'retard_alert', 'general') NOT NULL,
    message TEXT NOT NULL,
    lu BOOLEAN DEFAULT FALSE,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    reservation_id INT NULL,
    FOREIGN KEY (utilisateur_id) REFERENCES Utilisateur(utilisateur_id) ON DELETE CASCADE,
    FOREIGN KEY (reservation_id) REFERENCES Reservation(reservation_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Insertion des données
-- =============================================

INSERT INTO Categorie (nom, description) VALUES
('Informatique', 'Livres sur la programmation, les réseaux, les systèmes'),
('Mathématiques', 'Algèbre, analyse, probabilités et statistiques'),
('Physique', 'Mécanique, optique, thermodynamique'),
('Littérature', 'Romans, poésie, théâtre'),
('Histoire', 'Histoire moderne et contemporaine'),
('Philosophie', 'Philosophie ancienne et moderne'),
('Économie', 'Macroéconomie, microéconomie, finance'),
('Droit', 'Droit civil, pénal, international');

INSERT INTO Editeur (nom, adresse, email, telephone) VALUES
('Dunod', 'Paris, France', 'contact@dunod.com', '01 45 67 89 00'),
('Eyrolles', 'Paris, France', 'info@eyrolles.com', '01 44 56 78 90'),
('Pearson', 'Lyon, France', 'contact@pearson.fr', '04 78 90 12 34'),
('Gallimard', 'Paris, France', 'contact@gallimard.fr', '01 47 23 45 67'),
('PUF', 'Paris, France', 'info@puf.com', '01 43 54 65 76'),
('Masson', 'Paris, France', 'contact@masson.fr', '01 56 78 90 12');

INSERT INTO Auteur (nom, prenom, nationalite, date_naissance) VALUES
('Tanenbaum', 'Andrew', 'Américaine', '1944-03-10'),
('Cormen', 'Thomas', 'Américaine', '1956-08-15'),
('Russell', 'Stuart', 'Britannique', '1962-04-12'),
('Kamran', 'Daniel', 'Française', '1970-06-20'),
('Zitouni', 'Mohamed', 'Algérienne', '1965-03-25'),
('Benali', 'Fatima', 'Algérienne', '1975-11-08'),
('Hugo', 'Victor', 'Française', '1802-02-26'),
('Camus', 'Albert', 'Française', '1913-11-07'),
('Einstein', 'Albert', 'Allemande', '1879-03-14'),
('Descartes', 'René', 'Française', '1596-03-31');

INSERT INTO Livre (isbn, titre, annee_publication, categorie_id, editeur_id) VALUES
('978-2-10-054892-0', 'Réseaux informatiques', 2011, 1, 1),
('978-2-10-059876-4', 'Algorithmique - Introduction à la programmation', 2010, 1, 1),
('978-2-7440-7890-3', 'Intelligence artificielle', 2021, 1, 2),
('978-2-3540-1234-5', 'Algèbre linéaire', 2015, 2, 3),
('978-2-7117-5678-9', 'Analyse mathématique', 2018, 2, 3),
('978-2-07-036789-1', 'Les Misérables', 1862, 4, 4),
('978-2-07-036790-8', 'L''Étranger', 1942, 4, 4),
('978-2-13-045678-0', 'Mécanique quantique', 2005, 3, 5),
('978-2-13-045679-7', 'Discours de la méthode', 1637, 6, 5),
('978-2-2947-1234-6', 'Algorithmique avancée', 2019, 1, 2),
('978-2-10-083456-1', 'Bases de données relationnelles', 2020, 1, 1),
('978-2-7440-9876-5', 'Programmation Java', 2022, 1, 2);

INSERT INTO Livre_Auteur (livre_id, auteur_id) VALUES
(1, 1), (2, 2), (3, 3), (4, 4), (5, 5),
(6, 7), (7, 8), (8, 9), (9, 10), (10, 2),
(11, 1), (11, 6), (12, 4);

INSERT INTO Exemplaire (livre_id, numero_inventaire, date_acquisition, etat, disponible) VALUES
(1, 'INV-2023-001', '2023-01-15', 'Bon', TRUE),
(1, 'INV-2023-002', '2023-01-15', 'Bon', FALSE),
(1, 'INV-2023-003', '2023-03-20', 'Usé', TRUE),
(2, 'INV-2023-004', '2023-02-10', 'Bon', TRUE),
(2, 'INV-2023-005', '2023-02-10', 'Bon', FALSE),
(3, 'INV-2023-006', '2023-05-05', 'Neuf', TRUE),
(4, 'INV-2023-007', '2023-06-12', 'Bon', TRUE),
(5, 'INV-2023-008', '2023-07-01', 'Bon', FALSE),
(6, 'INV-2023-009', '2023-08-15', 'Usé', TRUE),
(7, 'INV-2023-010', '2023-09-20', 'Bon', TRUE),
(8, 'INV-2023-011', '2023-10-10', 'Neuf', FALSE),
(9, 'INV-2023-012', '2023-11-01', 'Bon', TRUE),
(10, 'INV-2024-001', '2024-01-05', 'Neuf', TRUE),
(11, 'INV-2024-002', '2024-02-15', 'Neuf', TRUE),
(11, 'INV-2024-003', '2024-02-15', 'Neuf', FALSE),
(12, 'INV-2024-004', '2024-03-01', 'Neuf', TRUE);

INSERT INTO Utilisateur (nom, prenom, email, telephone, type_utilisateur, numero_etudiant, filiere, departement, mot_de_passe) VALUES
('Admin', 'Système', 'admin@univ.dz', '0555 00 00 00', 'Admin', NULL, NULL, NULL, 'admin123'),
('Benali', 'Ahmed', 'ahmed@univ.dz', '0555 12 34 56', 'Etudiant', 'ETU-2023-001', 'Informatique', NULL, '123456'),
('Zitouni', 'Sara', 'sara@univ.dz', '0555 23 45 67', 'Etudiant', 'ETU-2023-002', 'Informatique', NULL, '123456'),
('Mansouri', 'Karim', 'karim@univ.dz', '0555 34 56 78', 'Etudiant', 'ETU-2023-003', 'Mathématiques', NULL, '123456'),
('Hamdi', 'Nadia', 'nadia@univ.dz', '0555 45 67 89', 'Etudiant', 'ETU-2023-004', 'Physique', NULL, '123456'),
('Boudiaf', 'Youssef', 'youssef@univ.dz', '0555 56 78 90', 'Etudiant', 'ETU-2023-005', 'Informatique', NULL, '123456'),
('Hadjadj', 'Amina', 'amina@univ.dz', '0555 67 89 01', 'Enseignant', NULL, NULL, 'Informatique', '123456'),
('Messaoudi', 'Rachid', 'rachid@univ.dz', '0555 78 90 12', 'Enseignant', NULL, NULL, 'Mathématiques', '123456'),
('Bouzid', 'Leila', 'leila@univ.dz', '0555 89 01 23', 'Enseignant', NULL, NULL, 'Physique', '123456');

INSERT INTO Emprunt (exemplaire_id, utilisateur_id, date_emprunt, date_retour_prevue, date_retour_effective, statut) VALUES
(1, 2, '2025-01-10', '2025-01-24', '2025-01-22', 'Retourné'),
(4, 3, '2025-02-01', '2025-02-15', '2025-02-14', 'Retourné'),
(9, 4, '2025-03-05', '2025-03-19', '2025-03-25', 'Retourné'),
(2, 2, '2025-04-01', '2025-04-15', NULL, 'En cours'),
(5, 4, '2025-04-05', '2025-04-19', NULL, 'En cours'),
(8, 5, '2025-04-10', '2025-04-24', NULL, 'En cours'),
(11, 6, '2025-04-12', '2025-04-26', NULL, 'En retard'),
(13, 3, '2025-04-08', '2025-04-22', NULL, 'En cours'),
(15, 7, '2025-04-15', '2025-04-29', NULL, 'En cours'),
(16, 8, '2025-04-18', '2025-05-02', NULL, 'En cours'),
(6, 6, '2025-03-01', '2025-03-15', NULL, 'En retard'),
(10, 5, '2025-03-10', '2025-03-24', NULL, 'En retard');
