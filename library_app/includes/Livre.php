
<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/Database.php';

class Livre {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Récupérer tous les livres
    public function getAll($search = '', $categorie = '', $disponible = null) {
        $sql = "SELECT l.*, c.nom as categorie_nom, e.nom as editeur_nom,
                (SELECT COUNT(*) FROM Exemplaire WHERE livre_id = l.livre_id) as total_exemplaires,
                (SELECT COUNT(*) FROM Exemplaire WHERE livre_id = l.livre_id AND disponible = TRUE) as exemplaires_disponibles
                FROM Livre l
                LEFT JOIN Categorie c ON l.categorie_id = c.categorie_id
                LEFT JOIN Editeur e ON l.editeur_id = e.editeur_id
                WHERE 1=1";
        $params = [];

        if ($search) {
            $sql .= " AND (l.titre LIKE :search OR l.isbn LIKE :search)";
            $params[':search'] = "%$search%";
        }

        if ($categorie) {
            $sql .= " AND l.categorie_id = :categorie";
            $params[':categorie'] = $categorie;
        }

        if ($disponible !== null) {
            $sql .= " AND l.livre_id IN (SELECT livre_id FROM Exemplaire WHERE disponible = :disponible)";
            $params[':disponible'] = $disponible;
        }

        $sql .= " ORDER BY l.titre ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Récupérer un livre par ID
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT l.*, c.nom as categorie_nom, e.nom as editeur_nom
            FROM Livre l
            LEFT JOIN Categorie c ON l.categorie_id = c.categorie_id
            LEFT JOIN Editeur e ON l.editeur_id = e.editeur_id
            WHERE l.livre_id = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Récupérer les auteurs d'un livre
    public function getAuteurs($livreId) {
        $stmt = $this->db->prepare("
            SELECT a.* FROM Auteur a
            INNER JOIN Livre_Auteur la ON a.auteur_id = la.auteur_id
            WHERE la.livre_id = :id
        ");
        $stmt->execute([':id' => $livreId]);
        return $stmt->fetchAll();
    }

    // Récupérer les exemplaires d'un livre
    public function getExemplaires($livreId) {
        $stmt = $this->db->prepare("
            SELECT * FROM Exemplaire WHERE livre_id = :id ORDER BY numero_inventaire
        ");
        $stmt->execute([':id' => $livreId]);
        return $stmt->fetchAll();
    }

    // Ajouter un livre avec exemplaires
    public function create($data) {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare("
                INSERT INTO Livre (isbn, titre, annee_publication, categorie_id, editeur_id)
                VALUES (:isbn, :titre, :annee, :categorie, :editeur)
            ");
            $stmt->execute([
                ':isbn' => $data['isbn'],
                ':titre' => $data['titre'],
                ':annee' => $data['annee_publication'],
                ':categorie' => $data['categorie_id'],
                ':editeur' => $data['editeur_id']
            ]);

            $livreId = $this->db->lastInsertId();

            // Create exemplaires if number specified
            if (isset($data['nombre_exemplaires']) && $data['nombre_exemplaires'] > 0) {
                $this->createExemplaires($livreId, $data['nombre_exemplaires']);
            }

            $this->db->commit();
            return $livreId;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    // Créer des exemplaires pour un livre
    public function createExemplaires($livreId, $nombre) {
        $count = 0;

        // Get current max inventory number
        $stmt = $this->db->prepare("
            SELECT MAX(CAST(SUBSTRING(numero_inventaire, 5) AS UNSIGNED)) as max_num
            FROM Exemplaire
        ");
        $stmt->execute();
        $result = $stmt->fetch();
        $nextNum = ($result['max_num'] ?? 0) + 1;

        for ($i = 0; $i < $nombre; $i++) {
            $numeroInv = sprintf('INV-%04d', $nextNum + $i);
            $stmt = $this->db->prepare("
                INSERT INTO Exemplaire (livre_id, numero_inventaire, date_acquisition, etat, disponible)
                VALUES (:livre, :numero, CURRENT_DATE, 'Bon', TRUE)
            ");
            $stmt->execute([
                ':livre' => $livreId,
                ':numero' => $numeroInv
            ]);
            $count++;
        }

        return $count;
    }

    // Mettre à jour le nombre d'exemplaires
    public function updateExemplaires($livreId, $nouveauNombre) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as current_count FROM Exemplaire WHERE livre_id = :livre
        ");
        $stmt->execute([':livre' => $livreId]);
        $currentCount = $stmt->fetch()['current_count'];

        if ($nouveauNombre > $currentCount) {
            // Add more exemplaires
            $toAdd = $nouveauNombre - $currentCount;
            return $this->createExemplaires($livreId, $toAdd);
        } elseif ($nouveauNombre < $currentCount) {
            // Remove excess exemplaires (only available ones)
            $toRemove = $currentCount - $nouveauNombre;
            $stmt = $this->db->prepare("
                DELETE FROM Exemplaire
                WHERE livre_id = :livre AND disponible = TRUE
                ORDER BY exemplaire_id DESC
                LIMIT :limit
            ");
            $stmt->bindValue(':livre', $livreId, PDO::PARAM_INT);
            $stmt->bindValue(':limit', $toRemove, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->rowCount();
        }

        return 0;
    }

    // Mettre à jour un livre
    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE Livre SET isbn = :isbn, titre = :titre, annee_publication = :annee,
            categorie_id = :categorie, editeur_id = :editeur
            WHERE livre_id = :id
        ");
        return $stmt->execute([
            ':id' => $id,
            ':isbn' => $data['isbn'],
            ':titre' => $data['titre'],
            ':annee' => $data['annee_publication'],
            ':categorie' => $data['categorie_id'],
            ':editeur' => $data['editeur_id']
        ]);
    }

    // Supprimer un livre
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM Livre WHERE livre_id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Associer un auteur à un livre
    public function addAuteur($livreId, $auteurId) {
        $stmt = $this->db->prepare("
            INSERT IGNORE INTO Livre_Auteur (livre_id, auteur_id) VALUES (:livre, :auteur)
        ");
        return $stmt->execute([':livre' => $livreId, ':auteur' => $auteurId]);
    }

    // Statistiques
    public function getStats() {
        $stmt = $this->db->query("
            SELECT
                COUNT(*) as total_livres,
                COUNT(DISTINCT isbn) as total_titres
            FROM Livre
        ");
        return $stmt->fetch();
    }
}