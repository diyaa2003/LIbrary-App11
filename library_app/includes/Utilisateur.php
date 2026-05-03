<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/Database.php';

class Utilisateur {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Récupérer tous les utilisateurs
    public function getAll($search = '', $type = '') {
        $sql = "SELECT u.*,
                (SELECT COUNT(*) FROM Emprunt WHERE utilisateur_id = u.utilisateur_id) as total_emprunts,
                (SELECT COUNT(*) FROM Emprunt WHERE utilisateur_id = u.utilisateur_id AND (statut = 'En cours' OR statut = 'En retard')) as emprunts_actifs
                FROM Utilisateur u
                WHERE 1=1";
        $params = [];
        
        if ($search) {
            $sql .= " AND (u.nom LIKE :search OR u.prenom LIKE :search OR u.email LIKE :search)";
            $params[':search'] = "%$search%";
        }
        
        if ($type) {
            $sql .= " AND u.type_utilisateur = :type";
            $params[':type'] = $type;
        }
        
        $sql .= " ORDER BY u.nom ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // Récupérer un utilisateur par ID
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM Utilisateur WHERE utilisateur_id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    // Authentification
    public function login($email, $password) {
        $stmt = $this->db->prepare("SELECT * FROM Utilisateur WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && $user['mot_de_passe'] === $password) {
            return $user;
        }
        return false;
    }

    // Vérifier si l'utilisateur est admin
    public function isAdmin($userId) {
        $user = $this->getById($userId);
        return $user && $user['type_utilisateur'] === 'Admin';
    }
    
    // Ajouter un utilisateur
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO Utilisateur (nom, prenom, email, telephone, type_utilisateur,
            numero_etudiant, filiere, departement, mot_de_passe)
            VALUES (:nom, :prenom, :email, :telephone, :type, :num_etudiant, :filiere, :dept, :mdp)
        ");
        return $stmt->execute([
            ':nom' => $data['nom'],
            ':prenom' => $data['prenom'],
            ':email' => $data['email'],
            ':telephone' => $data['telephone'],
            ':type' => $data['type_utilisateur'],
            ':num_etudiant' => $data['numero_etudiant'] ?? null,
            ':filiere' => $data['filiere'] ?? null,
            ':dept' => $data['departement'] ?? null,
            ':mdp' => $data['mot_de_passe'] ?? '123456'
        ]);
    }
    
    // Mettre à jour un utilisateur
    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE Utilisateur SET nom = :nom, prenom = :prenom, email = :email,
            telephone = :telephone, type_utilisateur = :type, numero_etudiant = :num_etudiant,
            filiere = :filiere, departement = :departement
            WHERE utilisateur_id = :id
        ");
        return $stmt->execute([
            ':id' => $id,
            ':nom' => $data['nom'],
            ':prenom' => $data['prenom'],
            ':email' => $data['email'],
            ':telephone' => $data['telephone'],
            ':type' => $data['type_utilisateur'],
            ':num_etudiant' => $data['numero_etudiant'] ?? null,
            ':filiere' => $data['filiere'] ?? null,
            ':departement' => $data['departement'] ?? null
        ]);
    }
    
    // Supprimer un utilisateur
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM Utilisateur WHERE utilisateur_id = :id");
        return $stmt->execute([':id' => $id]);
    }
    
    // Statistiques
    public function getStats() {
        $stmt = $this->db->query("
            SELECT
                COUNT(*) as total,
                SUM(CASE WHEN type_utilisateur = 'Etudiant' THEN 1 ELSE 0 END) as etudiants,
                SUM(CASE WHEN type_utilisateur = 'Enseignant' THEN 1 ELSE 0 END) as enseignants,
                SUM(CASE WHEN type_utilisateur = 'Admin' THEN 1 ELSE 0 END) as admins
            FROM Utilisateur
        ");
        return $stmt->fetch();
    }

    // Register a new user (public registration for students/teachers)
    public function register($data) {
        // Check if email already exists
        $stmt = $this->db->prepare("SELECT utilisateur_id FROM Utilisateur WHERE email = :email");
        $stmt->execute([':email' => $data['email']]);
        if ($stmt->fetch()) {
            return ['success' => false, 'error' => 'Cet email est déjà utilisé'];
        }

        // Only allow Etudiant or Enseignant for public registration
        if (!in_array($data['type_utilisateur'], ['Etudiant', 'Enseignant'])) {
            return ['success' => false, 'error' => 'Type d\'utilisateur non valide'];
        }

        $success = $this->create($data);
        if ($success) {
            return ['success' => true];
        }
        return ['success' => false, 'error' => 'Erreur lors de l\'inscription'];
    }
}
