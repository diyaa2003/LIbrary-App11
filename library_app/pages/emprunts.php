<?php
require_once '../includes/admin_guard.php';
require_once '../includes/Emprunt.php';
require_once '../includes/Livre.php';
require_once '../includes/Utilisateur.php';

$empruntModel = new Emprunt();
$livreModel = new Livre();
$userModel = new Utilisateur();
$message = '';
$error = '';

// Mettre à jour les retards
$empruntModel->updateRetards();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'emprunter':
            $result = $empruntModel->create($_POST['utilisateur_id'], $_POST['exemplaire_id']);
            if ($result) {
                $message = 'Emprunt enregistré avec succès';
            } else {
                $error = 'Erreur lors de l\'emprunt';
            }
            break;
            
        case 'retourner':
            $result = $empruntModel->returnBook($_POST['emprunt_id']);
            if ($result !== false) {
                $message = 'Retour effectué';
                if ($result['jours_retard'] > 0) {
                    $message .= " - Retard: {$result['jours_retard']} jours";
                }
            } else {
                $error = 'Erreur lors du retour';
            }
            break;
            
        case 'prolonger':
            if ($empruntModel->prolonger($_POST['emprunt_id'], 7)) {
                $message = 'Emprunt prolongé de 7 jours';
            } else {
                $error = 'Erreur lors de la prolongation';
            }
            break;
    }
}

// Filters
$statut = $_GET['statut'] ?? '';
$emprunts = $empruntModel->getAll($statut);

// Get users and available books for forms
$db = Database::getInstance()->getConnection();
$utilisateurs = $db->query("SELECT utilisateur_id, nom, prenom, type_utilisateur FROM Utilisateur ORDER BY nom")->fetchAll();

$exemplaires_dispo = $db->query("
    SELECT e.exemplaire_id, e.numero_inventaire, l.titre 
    FROM Exemplaire e 
    INNER JOIN Livre l ON e.livre_id = l.livre_id 
    WHERE e.disponible = TRUE 
    ORDER BY l.titre
")->fetchAll();

include '../includes/header.php';
?>

<main class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-exchange-alt"></i> Gestion des Emprunts</h1>
        <button class="btn btn-primary" onclick="openModal('addModal')">
            <i class="fas fa-plus"></i> Nouvel emprunt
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
                    <select name="statut">
                        <option value="">Tous les statuts</option>
                        <option value="En cours" <?= $statut == 'En cours' ? 'selected' : '' ?>>En cours</option>
                        <option value="En retard" <?= $statut == 'En retard' ? 'selected' : '' ?>>En retard</option>
                        <option value="Retourné" <?= $statut == 'Retourné' ? 'selected' : '' ?>>Retournés</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-secondary">
                    <i class="fas fa-filter"></i> Filtrer
                </button>
                <a href="emprunts.php" class="btn btn-outline">
                    <i class="fas fa-redo"></i> Réinitialiser
                </a>
            </form>
        </div>
    </div>

    <!-- Emprunts table -->
    <div class="card">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Livre</th>
                        <th>N° Inventaire</th>
                        <th>Date emprunt</th>
                        <th>Date retour prévue</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($emprunts)): ?>
                    <tr><td colspan="7" class="text-center">Aucun emprunt</td></tr>
                    <?php else: ?>
                        <?php foreach ($emprunts as $emp): ?>
                        <tr>
                            <td><?= htmlspecialchars($emp['utilisateur_prenom']) ?> <?= htmlspecialchars($emp['utilisateur_nom']) ?></td>
                            <td><?= htmlspecialchars($emp['livre_titre']) ?></td>
                            <td><?= htmlspecialchars($emp['numero_inventaire']) ?></td>
                            <td><?= date('d/m/Y', strtotime($emp['date_emprunt'])) ?></td>
                            <td><?= date('d/m/Y', strtotime($emp['date_retour_prevue'])) ?></td>
                            <td>
                                <?php if ($emp['statut'] == 'En cours'): ?>
                                    <span class="badge badge-warning">En cours</span>
                                <?php elseif ($emp['statut'] == 'En retard'): ?>
                                    <span class="badge badge-danger">En retard (<?= $emp['jours_retard'] ?>j)</span>
                                <?php else: ?>
                                    <span class="badge badge-success">Retourné</span>
                                <?php endif; ?>
                            </td>
                            <td class="actions">
                                <?php if ($emp['statut'] != 'Retourné'): ?>
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="action" value="retourner">
                                    <input type="hidden" name="emprunt_id" value="<?= $emp['emprunt_id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-success" title="Retourner">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                                
                                <?php if ($emp['statut'] == 'En cours'): ?>
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="action" value="prolonger">
                                    <input type="hidden" name="emprunt_id" value="<?= $emp['emprunt_id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-info" title="Prolonger 7 jours">
                                        <i class="fas fa-calendar-plus"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Add Emprunt Modal -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Nouvel emprunt</h2>
            <button class="modal-close" onclick="closeModal('addModal')">&times;</button>
        </div>
        <form method="POST" class="modal-form">
            <input type="hidden" name="action" value="emprunter">
            
            <div class="form-group">
                <label>Utilisateur *</label>
                <select name="utilisateur_id" required>
                    <option value="">Sélectionner un utilisateur...</option>
                    <?php foreach ($utilisateurs as $u): ?>
                        <option value="<?= $u['utilisateur_id'] ?>">
                            <?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?> (<?= $u['type_utilisateur'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Exemplaire *</label>
                <select name="exemplaire_id" required>
                    <option value="">Sélectionner un exemplaire...</option>
                    <?php foreach ($exemplaires_dispo as $ex): ?>
                        <option value="<?= $ex['exemplaire_id'] ?>">
                            <?= htmlspecialchars($ex['titre']) ?> - <?= $ex['numero_inventaire'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Durée d'emprunt: <?= EMPRUNT_DUREE_JOURS ?> jours
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addModal')">Annuler</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check"></i> Confirmer l'emprunt
                </button>
            </div>
        </form>
    </div>
</div>

<script src="../assets/js/app.js"></script>

<?php include '../includes/footer.php'; ?>
