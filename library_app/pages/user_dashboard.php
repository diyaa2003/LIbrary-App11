<?php
require_once '../includes/auth.php';
require_once '../includes/Livre.php';
require_once '../includes/Emprunt.php';
require_once '../includes/Reservation.php';
require_once '../includes/Notification.php';

// Only for non-admin users
if ($_SESSION['user_type'] === 'Admin') {
    header('Location: dashboard.php');
    exit;
}

$livreModel = new Livre();
$empruntModel = new Emprunt();
$reservationModel = new Reservation();
$notifModel = new Notification();

$message = '';
$error = '';

// Handle reservation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'reserve') {
        $livreId = $_POST['livre_id'];
        $result = $reservationModel->create($livreId, $user_id);
        if ($result['success']) {
            $message = 'Réservation effectuée avec succès!';
        } else {
            $error = $result['error'];
        }
    } elseif ($_POST['action'] === 'borrow') {
        $livreId = $_POST['livre_id'];
        // Get an available exemplaire for this book
        $exemplaires = $livreModel->getExemplaires($livreId);
        $availableExemplaire = null;
        foreach ($exemplaires as $ex) {
            if ($ex['disponible']) {
                $availableExemplaire = $ex;
                break;
            }
        }

        if ($availableExemplaire) {
            $empruntId = $empruntModel->create($user_id, $availableExemplaire['exemplaire_id']);
            if ($empruntId) {
                $message = 'Livre emprunté avec succès!';
            } else {
                $error = "Échec de l'emprunt. Veuillez contacter l'administrateur.";
            }
        } else {
            $error = "Aucun exemplaire disponible pour ce livre.";
        }
    }
}

// Get all books with availability
$search = $_GET['search'] ?? '';
$disponible = isset($_GET['disponible']) ? $_GET['disponible'] : null;

$livres = $livreModel->getAll($search, '', $disponible);

// Get user's active loans
$mesEmprunts = $empruntModel->getAll('', $user_id);
$empruntsEnCours = array_filter($mesEmprunts, function($e) {
    return in_array($e['statut'], ['En cours', 'En retard']);
});

// Get user's reservations
$mesReservations = $reservationModel->getByUser($user_id);

// Get unread notifications
$unreadNotifs = $notifModel->getUnread($user_id);

include '../includes/header.php';
?>

<main class="main-content">
    <div class="page-header">
        <div>
            <h1><i class="fas fa-home"></i> Bienvenue, <?= htmlspecialchars($user_prenom) ?> <?= htmlspecialchars($user_nom) ?></h1>
            <p>Consultez les livres disponibles, réservez et gérez vos emprunts</p>
        </div>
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

    <!-- Quick Stats -->
    <div class="stats-grid">
        <div class="stat-card stat-blue">
            <div class="stat-icon">
                <i class="fas fa-book"></i>
            </div>
            <div class="stat-info">
                <h3><?= count($livres) ?></h3>
                <p>Livres disponibles</p>
            </div>
        </div>

        <div class="stat-card stat-orange">
            <div class="stat-icon">
                <i class="fas fa-book-open"></i>
            </div>
            <div class="stat-info">
                <h3><?= count($empruntsEnCours) ?></h3>
                <p>Emprunts en cours</p>
            </div>
        </div>

        <div class="stat-card stat-purple">
            <div class="stat-icon">
                <i class="fas fa-bookmark"></i>
            </div>
            <div class="stat-info">
                <h3><?= count(array_filter($mesReservations, function($r) { return in_array($r['statut'], ['En attente', 'Notifié']); })) ?></h3>
                <p>Réservations actives</p>
            </div>
        </div>

        <div class="stat-card <?= count($unreadNotifs) > 0 ? 'stat-red' : 'stat-green' ?>">
            <div class="stat-icon">
                <i class="fas fa-bell"></i>
            </div>
            <div class="stat-info">
                <h3><?= count($unreadNotifs) ?></h3>
                <p>Notifications non lues</p>
            </div>
        </div>
    </div>

    <!-- Notifications -->
    <?php if (!empty($unreadNotifs)): ?>
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-bell"></i> Notifications récentes</h2>
            <a href="notifications.php" class="btn btn-secondary btn-sm">Voir tout</a>
        </div>
        <div class="card-body">
            <?php foreach (array_slice($unreadNotifs, 0, 3) as $notif): ?>
            <div class="alert alert-info" style="margin-bottom: 0.5rem;">
                <i class="fas fa-info-circle"></i>
                <div>
                    <p style="margin: 0;"><?= htmlspecialchars($notif['message']) ?></p>
                    <small style="color: var(--gray-600);"><?= date('d/m/Y H:i', strtotime($notif['date_creation'])) ?></small>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Filters -->
    <div class="card">
        <div class="card-body">
            <form method="GET" class="filters-form">
                <div class="form-group">
                    <input type="text" name="search" placeholder="Rechercher un livre..." value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="form-group">
                    <select name="disponible">
                        <option value="">Tous les livres</option>
                        <option value="1" <?= $disponible === 1 ? 'selected' : '' ?>>Disponibles</option>
                        <option value="0" <?= $disponible === 0 ? 'selected' : '' ?>>Indisponibles</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-secondary">
                    <i class="fas fa-search"></i> Filtrer
                </button>
                <a href="user_dashboard.php" class="btn btn-outline">
                    <i class="fas fa-redo"></i> Réinitialiser
                </a>
            </form>
        </div>
    </div>

    <!-- Books table -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-book"></i> Catalogue des livres</h2>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Auteur(s)</th>
                        <th>Catégorie</th>
                        <th>ISBN</th>
                        <th>Disponibilité</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($livres)): ?>
                    <tr>
                        <td colspan="6" class="text-center">Aucun livre trouvé</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($livres as $livre):
                            $auteurs = $livreModel->getAuteurs($livre['livre_id']);
                            $auteurNoms = array_map(function($a) { return $a['prenom'] . ' ' . $a['nom']; }, $auteurs);
                        ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($livre['titre']) ?></strong></td>
                            <td><?= htmlspecialchars(implode(', ', $auteurNoms)) ?></td>
                            <td><?= htmlspecialchars($livre['categorie_nom']) ?></td>
                            <td><?= htmlspecialchars($livre['isbn']) ?></td>
                            <td>
                                <?php if ($livre['exemplaires_disponibles'] > 0): ?>
                                    <span class="badge badge-success">
                                        <i class="fas fa-check"></i> Disponible (<?= $livre['exemplaires_disponibles'] ?>/<?= $livre['total_exemplaires'] ?>)
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-danger">
                                        <i class="fas fa-times"></i> Indisponible
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="actions">
                                <button class="btn btn-sm btn-info" onclick="viewBook(<?= $livre['livre_id'] ?>)">
                                    <i class="fas fa-eye"></i> Détails
                                </button>
                                <?php if ($livre['exemplaires_disponibles'] > 0): ?>
                                    <form method="POST" style="display:inline">
                                        <input type="hidden" name="action" value="borrow">
                                        <input type="hidden" name="livre_id" value="<?= $livre['livre_id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Emprunter ce livre?')">
                                            <i class="fas fa-book-reader"></i> Emprunter
                                        </button>
                                    </form>
                                <?php elseif ($livre['exemplaires_disponibles'] == 0): ?>
                                    <form method="POST" style="display:inline">
                                        <input type="hidden" name="action" value="reserve">
                                        <input type="hidden" name="livre_id" value="<?= $livre['livre_id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-warning" onclick="return confirm('Réserver ce livre?')">
                                            <i class="fas fa-bookmark"></i> Réserver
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

    <!-- Current loans -->
    <?php if (!empty($empruntsEnCours)): ?>
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-book-open"></i> Mes emprunts en cours</h2>
            <a href="mes_emprunts.php" class="btn btn-secondary btn-sm">Voir tout</a>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Livre</th>
                        <th>Date d'emprunt</th>
                        <th>Date de retour prévue</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($empruntsEnCours, 0, 5) as $emp): ?>
                    <tr class="<?= $emp['statut'] == 'En retard' ? 'row-retard' : '' ?>">
                        <td><?= htmlspecialchars($emp['livre_titre']) ?></td>
                        <td><?= date('d/m/Y', strtotime($emp['date_emprunt'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($emp['date_retour_prevue'])) ?></td>
                        <td>
                            <?php if ($emp['statut'] == 'En cours'): ?>
                                <span class="badge badge-warning">En cours</span>
                            <?php elseif ($emp['statut'] == 'En retard'): ?>
                                <span class="badge badge-danger">En retard (<?= $emp['jours_retard'] ?> jours)</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</main>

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