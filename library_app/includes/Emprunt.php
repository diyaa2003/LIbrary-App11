<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/Database.php';

class Emprunt {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Récupérer tous les emprunts
    public function getAll($statut = '', $utilisateur = '') {
        $sql = "SELECT e.*, 
                u.nom as utilisateur_nom, u.prenom as utilisateur_prenom, u.type_utilisateur,
                l.titre as livre_titre,
                ex.numero_inventaire,
                DATEDIFF(CURRENT_DATE, e.date_retour_prevue) as jours_retard
                FROM Emprunt e
                INNER JOIN Utilisateur u ON e.utilisateur_id = u.utilisateur_id
                INNER JOIN Exemplaire ex ON e.exemplaire_id = ex.exemplaire_id
                INNER JOIN Livre l ON ex.livre_id = l.livre_id
                WHERE 1=1";
        $params = [];
        
        if ($statut) {
            $sql .= " AND e.statut = :statut";
            $params[':statut'] = $statut;
        }
        
        if ($utilisateur) {
            $sql .= " AND e.utilisateur_id = :utilisateur";
            $params[':utilisateur'] = $utilisateur;
        }
        
        $sql .= " ORDER BY e.date_emprunt DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // Récupérer un emprunt par ID
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT e.*, 
                u.nom as utilisateur_nom, u.prenom as utilisateur_prenom, u.email as utilisateur_email,
                l.titre as livre_titre, l.isbn as livre_isbn,
                ex.numero_inventaire
            FROM Emprunt e
            INNER JOIN Utilisateur u ON e.utilisateur_id = u.utilisateur_id
            INNER JOIN Exemplaire ex ON e.exemplaire_id = ex.exemplaire_id
            INNER JOIN Livre l ON ex.livre_id = l.livre_id
            WHERE e.emprunt_id = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    // Créer un emprunt
    public function create($utilisateurId, $exemplaireId) {
        $dateRetourPrevue = date('Y-m-d', strtotime('+' . EMPRUNT_DUREE_JOURS . ' days'));
        
        $this->db->beginTransaction();
        
        try {
            // Insérer l'emprunt
            $stmt = $this->db->prepare("
                INSERT INTO Emprunt (exemplaire_id, utilisateur_id, date_emprunt, date_retour_prevue, statut)
                VALUES (:exemplaire, :utilisateur, CURRENT_DATE, :date_retour, 'En cours')
            ");
            $stmt->execute([
                ':exemplaire' => $exemplaireId,
                ':utilisateur' => $utilisateurId,
                ':date_retour' => $dateRetourPrevue
            ]);
            
            $empruntId = $this->db->lastInsertId();
            
            // Marquer l'exemplaire comme indisponible
            $stmt = $this->db->prepare("UPDATE Exemplaire SET disponible = FALSE WHERE exemplaire_id = :id");
            $stmt->execute([':id' => $exemplaireId]);
            
            $this->db->commit();
            return $empruntId;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
    
    // Retourner un livre
    public function returnBook($empruntId) {
        $this->db->beginTransaction();
        
        try {
            // Récupérer les infos de l'emprunt
            $emprunt = $this->getById($empruntId);
            
            // Calculer les jours de retard
            $joursRetard = 0;
            $dateRetour = date('Y-m-d');

            if (strtotime($dateRetour) > strtotime($emprunt['date_retour_prevue'])) {
                $joursRetard = (int)date_diff(
                    new DateTime($emprunt['date_retour_prevue']),
                    new DateTime($dateRetour)
                )->days;
            }
            
            // Mettre à jour l'emprunt
            $stmt = $this->db->prepare("
                UPDATE Emprunt SET date_retour_effective = :date, statut = 'Retourné'
                WHERE emprunt_id = :id
            ");
            $stmt->execute([':date' => $dateRetour, ':id' => $empruntId]);
            
            // Marquer l'exemplaire comme disponible
            $stmt = $this->db->prepare("UPDATE Exemplaire SET disponible = TRUE WHERE exemplaire_id = :id");
            $stmt->execute([':id' => $emprunt['exemplaire_id']]);
            
            // Archiver dans l'historique
            $stmt = $this->db->prepare("
                INSERT INTO Historique_Emprunt (emprunt_id, exemplaire_id, utilisateur_id,
                date_emprunt, date_retour_prevue, date_retour_effective, jours_retard)
                VALUES (:emprunt, :exemplaire, :utilisateur, :date_emprunt, :date_retour_prevue,
                :date_retour, :jours_retard)
            ");
            $stmt->execute([
                ':emprunt' => $empruntId,
                ':exemplaire' => $emprunt['exemplaire_id'],
                ':utilisateur' => $emprunt['utilisateur_id'],
                ':date_emprunt' => $emprunt['date_emprunt'],
                ':date_retour_prevue' => $emprunt['date_retour_prevue'],
                ':date_retour' => $dateRetour,
                ':jours_retard' => $joursRetard
            ]);

            $this->db->commit();
            return ['jours_retard' => $joursRetard];
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
    
    // Prolonger un emprunt
    public function prolonger($empruntId, $jours = 7) {
        $stmt = $this->db->prepare("
            UPDATE Emprunt SET date_retour_prevue = DATE_ADD(date_retour_prevue, INTERVAL :jours DAY)
            WHERE emprunt_id = :id AND statut = 'En cours'
        ");
        return $stmt->execute([':jours' => $jours, ':id' => $empruntId]);
    }
    
    // Mettre à jour les statuts des retards
    public function updateRetards() {
        $stmt = $this->db->query("
            UPDATE Emprunt SET statut = 'En retard'
            WHERE statut = 'En cours' AND date_retour_prevue < CURRENT_DATE
            AND date_retour_effective IS NULL
        ");
        return $stmt->rowCount();
    }
    
    // Statistiques
    public function getStats() {
        $stmt = $this->db->query("
            SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN statut = 'En cours' THEN 1 ELSE 0 END) as en_cours,
                SUM(CASE WHEN statut = 'En retard' THEN 1 ELSE 0 END) as en_retard,
                SUM(CASE WHEN statut = 'Retourné' THEN 1 ELSE 0 END) as retournes
            FROM Emprunt
        ");
        return $stmt->fetch();
    }
    
    // Emprunts en retard
    public function getRetards() {
        $stmt = $this->db->query("
            SELECT e.*,
                u.nom as utilisateur_nom, u.prenom as utilisateur_prenom, u.email, u.telephone, u.type_utilisateur,
                l.titre as livre_titre,
                DATEDIFF(CURRENT_DATE, e.date_retour_prevue) as jours_retard
            FROM Emprunt e
            INNER JOIN Utilisateur u ON e.utilisateur_id = u.utilisateur_id
            INNER JOIN Exemplaire ex ON e.exemplaire_id = ex.exemplaire_id
            INNER JOIN Livre l ON ex.livre_id = l.livre_id
            WHERE e.statut = 'En retard' OR (e.date_retour_effective IS NULL AND e.date_retour_prevue < CURRENT_DATE)
            ORDER BY jours_retard DESC
        ");
        return $stmt->fetchAll();
    }
}
