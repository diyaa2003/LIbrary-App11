<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/Database.php';

class Notification {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Créer une notification
    public function create($utilisateurId, $type, $message, $reservationId = null) {
        $stmt = $this->db->prepare("
            INSERT INTO Notification (utilisateur_id, type_notification, message, reservation_id)
            VALUES (:utilisateur, :type, :message, :reservation)
        ");
        return $stmt->execute([
            ':utilisateur' => $utilisateurId,
            ':type' => $type,
            ':message' => $message,
            ':reservation' => $reservationId
        ]);
    }

    // Obtenir les notifications non lues d'un utilisateur
    public function getUnread($utilisateurId) {
        $stmt = $this->db->prepare("
            SELECT * FROM Notification 
            WHERE utilisateur_id = :id AND lu = FALSE
            ORDER BY date_creation DESC
        ");
        $stmt->execute([':id' => $utilisateurId]);
        return $stmt->fetchAll();
    }

    // Obtenir toutes les notifications d'un utilisateur
    public function getAll($utilisateurId) {
        $stmt = $this->db->prepare("
            SELECT * FROM Notification 
            WHERE utilisateur_id = :id
            ORDER BY date_creation DESC
        ");
        $stmt->execute([':id' => $utilisateurId]);
        return $stmt->fetchAll();
    }

    // Marquer une notification comme lue
    public function markAsRead($notificationId) {
        $stmt = $this->db->prepare("
            UPDATE Notification SET lu = TRUE WHERE notification_id = :id
        ");
        return $stmt->execute([':id' => $notificationId]);
    }

    // Marquer toutes les notifications comme lues
    public function markAllAsRead($utilisateurId) {
        $stmt = $this->db->prepare("
            UPDATE Notification SET lu = TRUE WHERE utilisateur_id = :id AND lu = FALSE
        ");
        return $stmt->execute([':id' => $utilisateurId]);
    }

    // Compter les notifications non lues
    public function countUnread($utilisateurId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count FROM Notification 
            WHERE utilisateur_id = :id AND lu = FALSE
        ");
        $stmt->execute([':id' => $utilisateurId]);
        $result = $stmt->fetch();
        return $result['count'];
    }

    // Supprimer une notification
    public function delete($notificationId) {
        $stmt = $this->db->prepare("
            DELETE FROM Notification WHERE notification_id = :id
        ");
        return $stmt->execute([':id' => $notificationId]);
    }
}
