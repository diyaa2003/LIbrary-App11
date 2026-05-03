<?php
require_once '../includes/auth.php';
require_once '../includes/Notification.php';

// Only for non-admin users
if ($_SESSION['user_type'] === 'Admin') {
    header('Location: dashboard.php');
    exit;
}

$notifModel = new Notification();
$message = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'mark_read' && isset($_POST['notification_id'])) {
            $notifModel->markAsRead($_POST['notification_id']);
            $message = 'Notification marquée comme lue';
        } elseif ($_POST['action'] === 'mark_all_read') {
            $notifModel->markAllAsRead($user_id);
            $message = 'Toutes les notifications marquées comme lues';
        } elseif ($_POST['action'] === 'delete' && isset($_POST['notification_id'])) {
            $notifModel->delete($_POST['notification_id']);
            $message = 'Notification supprimée';
        }
    }
}

// Get all notifications
$allNotifs = $notifModel->getAll($user_id);
$unreadNotifs = $notifModel->getUnread($user_id);
$unreadCount = count($unreadNotifs);

include '../includes/header.php';
?>

<main class="main-content">
    <div class="page-header">
        <div>
            <h1><i class="fas fa-bell"></i> Mes Notifications</h1>
            <p>Consultez vos notifications</p>
        </div>
        <?php if ($unreadCount > 0): ?>
        <form method="POST" style="display:inline">
            <input type="hidden" name="action" value="mark_all_read">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-check-double"></i> Tout marquer comme lu
            </button>
        </form>
        <?php endif; ?>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card <?= $unreadCount > 0 ? 'stat-red' : 'stat-green' ?>">
            <div class="stat-icon">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="stat-info">
                <h3><?= $unreadCount ?></h3>
                <p>Non lues</p>
            </div>
        </div>

        <div class="stat-card stat-blue">
            <div class="stat-icon">
                <i class="fas fa-envelope-open"></i>
            </div>
            <div class="stat-info">
                <h3><?= count($allNotifs) - $unreadCount ?></h3>
                <p>Lues</p>
            </div>
        </div>

        <div class="stat-card stat-purple">
            <div class="stat-icon">
                <i class="fas fa-bell"></i>
            </div>
            <div class="stat-info">
                <h3><?= count($allNotifs) ?></h3>
                <p>Total</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-list"></i> Toutes les notifications (<?= count($allNotifs) ?>)</h2>
        </div>
        <div class="card-body">
            <?php if (empty($allNotifs)): ?>
                <div class="empty-state">
                    <i class="fas fa-bell-slash"></i>
                    <h3>Aucune notification</h3>
                    <p>Vous n'avez pas encore de notifications. Vous recevrez une notification quand un livre réservé sera disponible.</p>
                </div>
            <?php else: ?>
                <?php foreach ($allNotifs as $notif): ?>
                <div class="notification-item <?= !$notif['lu'] ? 'unread' : '' ?>">
                    <div class="notification-icon">
                        <?php if ($notif['type_notification'] == 'reservation_disponible'): ?>
                            <i class="fas fa-bookmark"></i>
                        <?php elseif ($notif['type_notification'] == 'emprunt_rappel'): ?>
                            <i class="fas fa-clock"></i>
                        <?php elseif ($notif['type_notification'] == 'retard_alert'): ?>
                            <i class="fas fa-exclamation-triangle"></i>
                        <?php else: ?>
                            <i class="fas fa-info-circle"></i>
                        <?php endif; ?>
                    </div>
                    <div class="notification-content">
                        <div class="notification-header">
                            <h4>
                                <?php if ($notif['type_notification'] == 'reservation_disponible'): ?>
                                    Réservation disponible
                                <?php elseif ($notif['type_notification'] == 'emprunt_rappel'): ?>
                                    Rappel d'emprunt
                                <?php elseif ($notif['type_notification'] == 'retard_alert'): ?>
                                    Alerte de retard
                                <?php else: ?>
                                    Notification
                                <?php endif; ?>
                            </h4>
                            <span class="notification-time"><?= date('d/m/Y H:i', strtotime($notif['date_creation'])) ?></span>
                        </div>
                        <p class="notification-message"><?= htmlspecialchars($notif['message']) ?></p>
                        <div class="notification-actions">
                            <?php if (!$notif['lu']): ?>
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="action" value="mark_read">
                                    <input type="hidden" name="notification_id" value="<?= $notif['notification_id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline">
                                        <i class="fas fa-check"></i> Marquer comme lu
                                    </button>
                                </form>
                            <?php endif; ?>
                            <form method="POST" style="display:inline" onsubmit="return confirm('Supprimer cette notification?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="notification_id" value="<?= $notif['notification_id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
