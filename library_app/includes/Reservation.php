<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/Database.php';

class Reservation {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Réserver un livre
    public function create($livreId, $utilisateurId) {
        // Vérifier si l'utilisateur a déjà une réservation active pour ce livre
        $stmt = $this->db->prepare("
            SELECT reservation_id FROM Reservation 
            WHERE livre_id = :livre AND utilisateur_id = :utilisateur 
            AND statut IN ('En attente', 'Notifié')
        ");
        $stmt->execute([':livre' => $livreId, ':utilisateur' => $utilisateurId]);
        if ($stmt->fetch()) {
            return ['success' => false, 'error' => 'Vous avez déjà réservé ce livre'];
        }

        $stmt = $this->db->prepare("
            INSERT INTO Reservation (livre_id, utilisateur_id, date_reservation, statut)
            VALUES (:livre, :utilisateur, NOW(), 'En attente')
        ");
        
        $success = $stmt->execute([':livre' => $livreId, ':utilisateur' => $utilisateurId]);
        
        if ($success) {
            return ['success' => true, 'reservation_id' => $this->db->lastInsertId()];
        }
        return ['success' => false, 'error' => 'Erreur lors de la réservation'];
    }

    // Annuler une réservation
    public function cancel($reservationId) {
        $stmt = $this->db->prepare("
            UPDATE Reservation SET statut = 'Annulé' WHERE reservation_id = :id
        ");
        return $stmt->execute([':id' => $reservationId]);
    }

    // Obtenir les réservations d'un utilisateur
    public function getByUser($utilisateurId) {
        $stmt = $this->db->prepare("
            SELECT r.*, l.titre as livre_titre, l.isbn,
                   c.nom as categorie_nom
            FROM Reservation r
            INNER JOIN Livre l ON r.livre_id = l.livre_id
            LEFT JOIN Categorie c ON l.categorie_id = c.categorie_id
            WHERE r.utilisateur_id = :id
            ORDER BY r.date_reservation DESC
        ");
        $stmt->execute([':id' => $utilisateurId]);
        return $stmt->fetchAll();
    }

    // Obtenir les réservations d'un livre
    public function getByLivre($livreId) {
        $stmt = $this->db->prepare("
            SELECT r.*, u.nom, u.prenom, u.email
            FROM Reservation r
            INNER JOIN Utilisateur u ON r.utilisateur_id = u.utilisateur_id
            WHERE r.livre_id = :livre AND r.statut IN ('En attente', 'Notifié')
            ORDER BY r.date_reservation ASC
        ");
        $stmt->execute([':livre' => $livreId]);
        return $stmt->fetchAll();
    }

    // Notifier un utilisateur que son livre est disponible
    public function notifyUser($reservationId) {
        $this->db->beginTransaction();
        try {
            // Update reservation status
            $stmt = $this->db->prepare("
                UPDATE Reservation SET statut = 'Notifié', date_notification = NOW()
                WHERE reservation_id = :id
            ");
            $stmt->execute([':id' => $reservationId]);

            // Get reservation details
            $stmt = $this->db->prepare("
                SELECT r.utilisateur_id, l.titre as livre_titre
                FROM Reservation r
                INNER JOIN Livre l ON r.livre_id = l.livre_id
                WHERE r.reservation_id = :id
            ");
            $stmt->execute([':id' => $reservationId]);
            $reservation = $stmt->fetch();

            // Create notification
            $message = "Le livre \"" . $reservation['livre_titre'] . "\" que vous avez réservé est maintenant disponible!";
            $stmt = $this->db->prepare("
                INSERT INTO Notification (utilisateur_id, type_notification, message, reservation_id)
                VALUES (:utilisateur, 'reservation_disponible', :message, :reservation)
            ");
            $stmt->execute([
                ':utilisateur' => $reservation['utilisateur_id'],
                ':message' => $message,
                ':reservation' => $reservationId
            ]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    // Vérifier et notifier les réservations quand un exemplaire devient disponible
    public function checkAndNotify($livreId) {
        // Check if there are available copies
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as disponible FROM Exemplaire 
            WHERE livre_id = :livre AND disponible = TRUE
        ");
        $stmt->execute([':livre' => $livreId]);
        $result = $stmt->fetch();

        if ($result['disponible'] > 0) {
            // Get pending reservations for this book
            $reservations = $this->getByLivre($livreId);
            foreach ($reservations as $reservation) {
                $this->notifyUser($reservation['reservation_id']);
            }
            return true;
        }
        return false;
    }

    // Statistiques des réservations
    public function getStats() {
        $stmt = $this->db->query("
            SELECT
                COUNT(*) as total,
                SUM(CASE WHEN statut = 'En attente' THEN 1 ELSE 0 END) as en_attente,
                SUM(CASE WHEN statut = 'Notifié' THEN 1 ELSE 0 END) as notifiees,
                SUM(CASE WHEN statut = 'Annulé' THEN 1 ELSE 0 END) as annulees
            FROM Reservation
        ");
        return $stmt->fetch();
    }
}
