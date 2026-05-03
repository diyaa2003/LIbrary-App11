<?php
require_once '../includes/admin_guard.php';
require_once '../includes/Utilisateur.php';

$userModel = new Utilisateur();
$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $data = [
                    'nom' => $_POST['nom'],
                    'prenom' => $_POST['prenom'],
                    'email' => $_POST['email'],
                    'telephone' => $_POST['telephone'],
                    'type_utilisateur' => $_POST['type_utilisateur'],
                    'numero_etudiant' => $_POST['numero_etudiant'] ?? null,
                    'filiere' => $_POST['filiere'] ?? null,
                    'departement' => $_POST['departement'] ?? null,
                    'mot_de_passe' => $_POST['mot_de_passe'] ?? '123456'
                ];
                if ($userModel->create($data)) {
                    $message = 'Utilisateur ajouté avec succès';
                } else {
                    $error = 'Erreur lors de l\'ajout (email peut-être déjà utilisé)';
                }
                break;
                
            case 'edit':
                $data = [
                    'nom' => $_POST['nom'],
                    'prenom' => $_POST['prenom'],
                    'email' => $_POST['email'],
                    'telephone' => $_POST['telephone'],
                    'type_utilisateur' => $_POST['type_utilisateur'],
                    'numero_etudiant' => $_POST['numero_etudiant'] ?? null,
                    'filiere' => $_POST['filiere'] ?? null,
                    'departement' => $_POST['departement'] ?? null
                ];
                if ($userModel->update($_POST['utilisateur_id'], $data)) {
                    $message = 'Utilisateur modifié avec succès';
                } else {
                    $error = 'Erreur lors de la modification';
                }
                break;
                
            case 'delete':
                if ($userModel->delete($_POST['utilisateur_id'])) {
                    $message = 'Utilisateur supprimé avec succès';
                } else {
                    $error = 'Erreur lors de la suppression';
                }
                break;
        }
    }
}

// Filters
$search = $_GET['search'] ?? '';
$type = $_GET['type'] ?? '';

$utilisateurs = $userModel->getAll($search, $type);

include '../includes/header.php';
?>

<main class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-users"></i> Gestion des Utilisateurs</h1>
        <button class="btn btn-primary" onclick="openModal('addModal')">
            <i class="fas fa-plus"></i> Ajouter un utilisateur
        </button>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Filters -->
    <div class="card">
        <div class="card-body">
            <form method="GET" class="filters-form">
                <div class="form-group">
                    <input type="text" name="search" placeholder="Rechercher..." value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="form-group">
                    <select name="type">
                        <option value="">Tous les types</option>
                        <option value="Etudiant" <?= $type == 'Etudiant' ? 'selected' : '' ?>>Étudiants</option>
                        <option value="Enseignant" <?= $type == 'Enseignant' ? 'selected' : '' ?>>Enseignants</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-secondary">
                    <i class="fas fa-search"></i> Filtrer
                </button>
                <a href="utilisateurs.php" class="btn btn-outline">
                    <i class="fas fa-redo"></i> Réinitialiser
                </a>
            </form>
        </div>
    </div>

    <!-- Users table -->
    <div class="card">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Type</th>
                        <th>Emprunts actifs</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($utilisateurs)): ?>
                    <tr><td colspan="6" class="text-center">Aucun utilisateur trouvé</td></tr>
                    <?php else: ?>
                        <?php foreach ($utilisateurs as $user): ?>
                        <tr>
                            <td><?= htmlspecialchars($user['nom']) ?></td>
                            <td><?= htmlspecialchars($user['prenom']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td>
                                <?php if ($user['type_utilisateur'] == 'Etudiant'): ?>
                                    <span class="badge badge-info"><i class="fas fa-user-graduate"></i> Étudiant</span>
                                <?php else: ?>
                                    <span class="badge badge-purple"><i class="fas fa-chalkboard-teacher"></i> Enseignant</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $user['emprunts_actifs'] ?></td>
                            <td class="actions">
                                <button class="btn btn-sm btn-warning" onclick="editUser(<?= $user['utilisateur_id'] ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form method="POST" style="display:inline" onsubmit="return confirm('Supprimer cet utilisateur?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="utilisateur_id" value="<?= $user['utilisateur_id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Add User Modal -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Ajouter un utilisateur</h2>
            <button class="modal-close" onclick="closeModal('addModal')">&times;</button>
        </div>
        <form method="POST" class="modal-form">
            <input type="hidden" name="action" value="add">
            
            <div class="form-row">
                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" name="nom" required>
                </div>
                <div class="form-group">
                    <label>Prénom *</label>
                    <input type="text" name="prenom" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label>Téléphone</label>
                <input type="tel" name="telephone">
            </div>
            
            <div class="form-group">
                <label>Type *</label>
                <select name="type_utilisateur" required id="userType" onchange="toggleUserFields()">
                    <option value="">Sélectionner...</option>
                    <option value="Etudiant">Étudiant</option>
                    <option value="Enseignant">Enseignant</option>
                </select>
            </div>
            
            <div id="etudiantFields" style="display:none">
                <div class="form-row">
                    <div class="form-group">
                        <label>N° Étudiant</label>
                        <input type="text" name="numero_etudiant">
                    </div>
                    <div class="form-group">
                        <label>Filière</label>
                        <input type="text" name="filiere">
                    </div>
                </div>
            </div>
            
            <div id="enseignantFields" style="display:none">
                <div class="form-group">
                    <label>Département</label>
                    <input type="text" name="departement">
                </div>
            </div>
            
            <div class="form-group">
                <label>Mot de passe (défaut: 123456)</label>
                <input type="text" name="mot_de_passe" value="123456">
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addModal')">Annuler</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Ajouter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit User Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Modifier un utilisateur</h2>
            <button class="modal-close" onclick="closeModal('editModal')">&times;</button>
        </div>
        <form method="POST" class="modal-form" id="editForm">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="utilisateur_id" id="edit_id">
            
            <div class="form-row">
                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" name="nom" id="edit_nom" required>
                </div>
                <div class="form-group">
                    <label>Prénom *</label>
                    <input type="text" name="prenom" id="edit_prenom" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" id="edit_email" required>
            </div>
            
            <div class="form-group">
                <label>Téléphone</label>
                <input type="tel" name="telephone" id="edit_telephone">
            </div>
            
            <div class="form-group">
                <label>Type *</label>
                <select name="type_utilisateur" id="edit_type" required onchange="toggleEditUserFields()">
                    <option value="Etudiant">Étudiant</option>
                    <option value="Enseignant">Enseignant</option>
                </select>
            </div>
            
            <div id="editEtudiantFields">
                <div class="form-row">
                    <div class="form-group">
                        <label>N° Étudiant</label>
                        <input type="text" name="numero_etudiant" id="edit_num_etudiant">
                    </div>
                    <div class="form-group">
                        <label>Filière</label>
                        <input type="text" name="filiere" id="edit_filiere">
                    </div>
                </div>
            </div>
            
            <div id="editEnseignantFields" style="display:none">
                <div class="form-group">
                    <label>Département</label>
                    <input type="text" name="departement" id="edit_departement">
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('editModal')">Annuler</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

<script src="../assets/js/app.js"></script>
<script>
function toggleUserFields() {
    const type = document.getElementById('userType').value;
    document.getElementById('etudiantFields').style.display = type === 'Etudiant' ? 'block' : 'none';
    document.getElementById('enseignantFields').style.display = type === 'Enseignant' ? 'block' : 'none';
}

function toggleEditUserFields() {
    const type = document.getElementById('edit_type').value;
    document.getElementById('editEtudiantFields').style.display = type === 'Etudiant' ? 'block' : 'none';
    document.getElementById('editEnseignantFields').style.display = type === 'Enseignant' ? 'block' : 'none';
}

function editUser(id) {
    fetch(`api_user.php?id=${id}`)
        .then(r => r.json())
        .then(data => {
            document.getElementById('edit_id').value = data.utilisateur_id;
            document.getElementById('edit_nom').value = data.nom;
            document.getElementById('edit_prenom').value = data.prenom;
            document.getElementById('edit_email').value = data.email;
            document.getElementById('edit_telephone').value = data.telephone;
            document.getElementById('edit_type').value = data.type_utilisateur;
            document.getElementById('edit_num_etudiant').value = data.numero_etudiant || '';
            document.getElementById('edit_filiere').value = data.filiere || '';
            document.getElementById('edit_departement').value = data.departement || '';
            toggleEditUserFields();
            openModal('editModal');
        });
}
</script>

<?php include '../includes/footer.php'; ?>
