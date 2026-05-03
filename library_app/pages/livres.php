<?php
require_once '../includes/admin_guard.php';
require_once '../includes/Livre.php';

$livreModel = new Livre();
$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $data = [
                    'isbn' => $_POST['isbn'],
                    'titre' => $_POST['titre'],
                    'annee_publication' => $_POST['annee_publication'],
                    'categorie_id' => $_POST['categorie_id'],
                    'editeur_id' => $_POST['editeur_id'],
                    'nombre_exemplaires' => $_POST['nombre_exemplaires'] ?? 1
                ];
                if ($livreModel->create($data)) {
                    $message = 'Livre ajouté avec succès';
                } else {
                    $error = 'Erreur lors de l\'ajout du livre';
                }
                break;

            case 'edit':
                $data = [
                    'isbn' => $_POST['isbn'],
                    'titre' => $_POST['titre'],
                    'annee_publication' => $_POST['annee_publication'],
                    'categorie_id' => $_POST['categorie_id'],
                    'editeur_id' => $_POST['editeur_id']
                ];
                if ($livreModel->update($_POST['livre_id'], $data)) {
                    // Update exemplaires if quantity changed
                    if (isset($_POST['nombre_exemplaires'])) {
                        $livreModel->updateExemplaires($_POST['livre_id'], $_POST['nombre_exemplaires']);
                    }
                    $message = 'Livre modifié avec succès';
                } else {
                    $error = 'Erreur lors de la modification';
                }
                break;

            case 'delete':
                if ($livreModel->delete($_POST['livre_id'])) {
                    $message = 'Livre supprimé avec succès';
                } else {
                    $error = 'Erreur lors de la suppression';
                }
                break;
        }
    }
}

// Filters
$search = $_GET['search'] ?? '';
$categorie = $_GET['categorie'] ?? '';
$disponible = isset($_GET['disponible']) ? $_GET['disponible'] : null;

$livres = $livreModel->getAll($search, $categorie, $disponible);

// Get categories and editeurs for forms
$db = Database::getInstance()->getConnection();
$categories = $db->query("SELECT * FROM Categorie ORDER BY nom")->fetchAll();
$editeurs = $db->query("SELECT * FROM Editeur ORDER BY nom")->fetchAll();
$auteurs = $db->query("SELECT * FROM Auteur ORDER BY nom, prenom")->fetchAll();

include '../includes/header.php';
?>

<main class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-book"></i> Gestion des Livres</h1>
        <button class="btn btn-primary" onclick="openModal('addModal')">
            <i class="fas fa-plus"></i> Ajouter un livre
        </button>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- Filters -->
    <div class="card">
        <div class="card-body">
            <form method="GET" class="filters-form">
                <div class="form-group">
                    <input type="text" name="search" placeholder="Rechercher..." value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="form-group">
                    <select name="categorie">
                        <option value="">Toutes les catégories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['categorie_id'] ?>" <?= $categorie == $cat['categorie_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <select name="disponible">
                        <option value="">Tous</option>
                        <option value="1" <?= $disponible === 1 ? 'selected' : '' ?>>Disponibles</option>
                        <option value="0" <?= $disponible === 0 ? 'selected' : '' ?>>Indisponibles</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-secondary">
                    <i class="fas fa-search"></i> Filtrer
                </button>
                <a href="livres.php" class="btn btn-outline">
                    <i class="fas fa-redo"></i> Réinitialiser
                </a>
            </form>
        </div>
    </div>

    <!-- Books table -->
    <div class="card">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>ISBN</th>
                        <th>Catégorie</th>
                        <th>Éditeur</th>
                        <th>Année</th>
                        <th>Exemplaires</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($livres)): ?>
                    <tr>
                        <td colspan="7" class="text-center">Aucun livre trouvé</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($livres as $livre): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($livre['titre']) ?></strong></td>
                            <td><?= htmlspecialchars($livre['isbn']) ?></td>
                            <td><?= htmlspecialchars($livre['categorie_nom']) ?></td>
                            <td><?= htmlspecialchars($livre['editeur_nom']) ?></td>
                            <td><?= $livre['annee_publication'] ?></td>
                            <td>
                                <span class="badge badge-success"><?= $livre['exemplaires_disponibles'] ?></span> /
                                <?= $livre['total_exemplaires'] ?>
                            </td>
                            <td class="actions">
                                <button class="btn btn-sm btn-info" onclick="viewBook(<?= $livre['livre_id'] ?>)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-warning" onclick="editBook(<?= $livre['livre_id'] ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form method="POST" style="display:inline" onsubmit="return confirm('Supprimer ce livre?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="livre_id" value="<?= $livre['livre_id'] ?>">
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

<!-- Add Book Modal -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Ajouter un livre</h2>
            <button class="modal-close" onclick="closeModal('addModal')">&times;</button>
        </div>
        <form method="POST" class="modal-form">
            <input type="hidden" name="action" value="add">

            <div class="form-group">
                <label>Titre *</label>
                <input type="text" name="titre" required>
            </div>

            <div class="form-group">
                <label>ISBN</label>
                <input type="text" name="isbn" placeholder="978-2-10-054892-0">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Année de publication</label>
                    <input type="number" name="annee_publication" value="<?= date('Y') ?>">
                </div>
                <div class="form-group">
                    <label>Catégorie *</label>
                    <select name="categorie_id" required>
                        <option value="">Sélectionner...</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['categorie_id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Éditeur *</label>
                <select name="editeur_id" required>
                    <option value="">Sélectionner...</option>
                    <?php foreach ($editeurs as $ed): ?>
                        <option value="<?= $ed['editeur_id'] ?>"><?= htmlspecialchars($ed['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Nombre d'exemplaires *</label>
                <input type="number" name="nombre_exemplaires" value="1" min="1" required>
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

<!-- Edit Book Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Modifier un livre</h2>
            <button class="modal-close" onclick="closeModal('editModal')">&times;</button>
        </div>
        <form method="POST" class="modal-form" id="editForm">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="livre_id" id="edit_livre_id">

            <div class="form-group">
                <label>Titre *</label>
                <input type="text" name="titre" id="edit_titre" required>
            </div>

            <div class="form-group">
                <label>ISBN</label>
                <input type="text" name="isbn" id="edit_isbn">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Année de publication</label>
                    <input type="number" name="annee_publication" id="edit_annee">
                </div>
                <div class="form-group">
                    <label>Catégorie *</label>
                    <select name="categorie_id" id="edit_categorie" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['categorie_id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Éditeur *</label>
                <select name="editeur_id" id="edit_editeur" required>
                    <?php foreach ($editeurs as $ed): ?>
                        <option value="<?= $ed['editeur_id'] ?>"><?= htmlspecialchars($ed['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Nombre d'exemplaires *</label>
                <input type="number" name="nombre_exemplaires" id="edit_nombre_exemplaires" min="1" required>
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

<!-- View Book Modal -->
<div id="viewModal" class="modal">
    <div class="modal-content modal-large">
        <div class="modal-header">
            <h2 id="view_title">Détails du livre</h2>
            <button class="modal-close" onclick="closeModal('viewModal')">&times;</button>
        </div>
        <div id="view_content"></div>
    </div>
</div>

<script src="../assets/js/app.js"></script>
<script>
function editBook(id) {
    fetch(`api.php?action=get_livre&id=${id}`)
        .then(r => r.json())
        .then(data => {
            document.getElementById('edit_livre_id').value = data.livre_id;
            document.getElementById('edit_titre').value = data.titre;
            document.getElementById('edit_isbn').value = data.isbn;
            document.getElementById('edit_annee').value = data.annee_publication;
            document.getElementById('edit_categorie').value = data.categorie_id;
            document.getElementById('edit_editeur').value = data.editeur_id;
            document.getElementById('edit_nombre_exemplaires').value = data.total_exemplaires;
            openModal('editModal');
        });
}

function viewBook(id) {
    fetch(`api.php?action=view_book&id=${id}`)
        .then(r => r.text())
        .then(html => {
            document.getElementById('view_content').innerHTML = html;
            openModal('viewModal');
        });
}
</script>

<?php include '../includes/footer.php'; ?>