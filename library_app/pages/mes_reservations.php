<?php
require_once '../includes/auth.php';
require_once '../includes/Reservation.php';

// Only for non-admin users
if ($_SESSION['user_type'] === 'Admin') {
    header('Location: dashboard.php');
    exit;
}

$reservationModel = new Reservation();
$message = '';
$error = '';

// Handle cancel
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'cancel') {
    $reservationId = $_POST['reservation_id'];
    if ($reservationModel->cancel($reservationId)) {
        $message = 'Réservation annulée';
    } else {
        $error = 'Erreur lors de l\'annulation';
    }
}

// Get user's reservations
$mesReservations = $reservationModel->getByUser($user_id);

include '../includes/header.php';
?>

<main class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-bookmark"></i> Mes Réservations</h1>
        <p>Consultez et gérez vos réservations de livres</p>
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

    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-list"></i> Toutes mes réservations</h2>
        </div>
        <div class="card-body">
            <?php if (empty($mesReservations)): ?>
                <div class="empty-state">
                    <i class="fas fa-bookmark"></i>
                    <h3>Aucune réservation</h3>
                    <p>Vous n'avez pas encore réservé de livres. Vous pouvez réserver un livre quand il est indisponible depuis le catalogue.</p>
                    <a href="user_dashboard.php" class="btn btn-primary" style="margin-top: 1rem;">
                        <i class="fas fa-book"></i> Voir le catalogue
                    </a>
                </div>
            <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Livre</th>
                        <th>Catégorie</th>
                        <th>ISBN</th>
                        <th>Date de réservation</th>
                        <th>Statut</th>
                        <th>Notification</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mesReservations as $res): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($res['livre_titre']) ?></strong></td>
                        <td><?= htmlspecialchars($res['categorie_nom'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($res['isbn'] ?? '-') ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($res['date_reservation'])) ?></td>
                        <td>
                            <?php if ($res['statut'] == 'En attente'): ?>
                                <span class="badge badge-warning">En attente</span>
                            <?php elseif ($res['statut'] == 'Notifié'): ?>
                                <span class="badge badge-info">Notifié - Disponible!</span>
                            <?php else: ?>
                                <span class="badge badge-secondary">Annulé</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($res['date_notification']): ?>
                                <span class="badge badge-success">
                                    <i class="fas fa-bell"></i> <?= date('d/m/Y H:i', strtotime($res['date_notification'])) ?>
                                </span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (in_array($res['statut'], ['En attente', 'Notifié'])): ?>
                                <form method="POST" style="display:inline" onsubmit="return confirm('Annuler cette réservation?')">
                                    <input type="hidden" name="action" value="cancel">
                                    <input type="hidden" name="reservation_id" value="<?= $res['reservation_id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-times"></i> Annuler
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
