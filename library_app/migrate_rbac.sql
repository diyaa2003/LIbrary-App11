-- =============================================
-- Migration Script: Add Role-Based Access Control
-- Run this if you already have the database installed
-- =============================================

USE university_library;

-- 1. Add Admin to the user type enum
ALTER TABLE Utilisateur 
MODIFY COLUMN type_utilisateur ENUM('Admin', 'Etudiant', 'Enseignant') NOT NULL;

-- 2. Create Reservation table
CREATE TABLE IF NOT EXISTS Reservation (
    reservation_id INT PRIMARY KEY AUTO_INCREMENT,
    livre_id INT NOT NULL,
    utilisateur_id INT NOT NULL,
    date_reservation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('En attente', 'Notifié', 'Annulé') DEFAULT 'En attente',
    date_notification DATETIME NULL,
    FOREIGN KEY (livre_id) REFERENCES Livre(livre_id) ON DELETE CASCADE,
    FOREIGN KEY (utilisateur_id) REFERENCES Utilisateur(utilisateur_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Create Notification table
CREATE TABLE IF NOT EXISTS Notification (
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

-- 4. Add admin account (if it doesn't exist)
INSERT IGNORE INTO Utilisateur (nom, prenom, email, telephone, type_utilisateur, mot_de_passe) 
VALUES ('Admin', 'Système', 'admin@univ.dz', '0555 00 00 00', 'Admin', 'admin123');

-- 5. Show completion message
SELECT 'Migration completed successfully! Admin account: admin@univ.dz / admin123' as status;
