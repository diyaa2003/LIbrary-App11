
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php if (isset($_SESSION['user_id'])): ?>
    <nav class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-book-reader"></i>
            <h2><?= APP_NAME ?></h2>
        </div>
        <ul class="nav-links">
            <?php 
            // Get current page filename for active state detection
            $current_page = basename($_SERVER['SCRIPT_NAME']);
            ?>
            <?php if ($_SESSION['user_type'] === 'Admin'): ?>
                <!-- Admin Menu -->
                <!-- Main Section: Principal -->
                <li><span class="nav-section-title">Principal</span></li>
                <li>
                    <a href="<?= APP_URL ?>/pages/dashboard.php" class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
                        <i class="fas fa-home"></i>
                        <span>Tableau de bord</span>
                    </a>
                </li>
                <li>
                    <a href="<?= APP_URL ?>/pages/livres.php" class="<?= $current_page == 'livres.php' ? 'active' : '' ?>">
                        <i class="fas fa-book"></i>
                        <span>Livres</span>
                    </a>
                </li>
                <li>
                    <a href="<?= APP_URL ?>/pages/utilisateurs.php" class="<?= $current_page == 'utilisateurs.php' ? 'active' : '' ?>">
                        <i class="fas fa-users"></i>
                        <span>Utilisateurs</span>
                    </a>
                </li>
                
                <hr class="nav-separator">
                
                <!-- Operations Section: Opérations -->
                <li><span class="nav-section-title">Opérations</span></li>
                <li>
                    <a href="<?= APP_URL ?>/pages/emprunts.php" class="<?= $current_page == 'emprunts.php' ? 'active' : '' ?>">
                        <i class="fas fa-exchange-alt"></i>
                        <span>Emprunts</span>
                    </a>
                </li>
                <li>
                    <a href="<?= APP_URL ?>/pages/retards.php" class="<?= $current_page == 'retards.php' ? 'active' : '' ?>">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>Retards</span>
                    </a>
                </li>
                <li>
                    <a href="<?= APP_URL ?>/pages/rapports.php" class="<?= $current_page == 'rapports.php' ? 'active' : '' ?>">
                        <i class="fas fa-chart-bar"></i>
                        <span>Rapports</span>
                    </a>
                </li>
            <?php else: ?>
                <!-- Student/Teacher Menu -->
                <!-- Main Section: Principal -->
                <li><span class="nav-section-title">Principal</span></li>
                <li>
                    <a href="<?= APP_URL ?>/pages/user_dashboard.php" class="<?= $current_page == 'user_dashboard.php' ? 'active' : '' ?>">
                        <i class="fas fa-home"></i>
                        <span>Accueil</span>
                    </a>
                </li>
                <li>
                    <a href="<?= APP_URL ?>/pages/mes_emprunts.php" class="<?= $current_page == 'mes_emprunts.php' ? 'active' : '' ?>">
                        <i class="fas fa-book-open"></i>
                        <span>Mes Emprunts</span>
                    </a>
                </li>
                <li>
                    <a href="<?= APP_URL ?>/pages/mes_reservations.php" class="<?= $current_page == 'mes_reservations.php' ? 'active' : '' ?>">
                        <i class="fas fa-bookmark"></i>
                        <span>Mes Réservations</span>
                    </a>
                </li>
                
                <hr class="nav-separator">
                
                <!-- Notifications Section -->
                <li><span class="nav-section-title">Notifications</span></li>
                <li>
                    <a href="<?= APP_URL ?>/pages/notifications.php" class="<?= $current_page == 'notifications.php' ? 'active' : '' ?>">
                        <i class="fas fa-bell"></i>
                        <span>Notifications</span>
                        <?php
                        require_once __DIR__ . '/Notification.php';
                        $notifModel = new Notification();
                        $unreadCount = $notifModel->countUnread($_SESSION['user_id']);
                        if ($unreadCount > 0):
                        ?>
                            <span class="notification-badge"><?= $unreadCount ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            <?php endif; ?>
        </ul>
        <div class="sidebar-footer">
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <div class="user-info-text">
                    <span><?= htmlspecialchars($_SESSION['user_prenom'] . ' ' . $_SESSION['user_nom']) ?></span>
                    <small><?= htmlspecialchars($_SESSION['user_type']) ?></small>
                </div>
            </div>
            <a href="<?= APP_URL ?>/logout.php" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Déconnexion</span>
            </a>
        </div>
    </nav>
    <?php endif; ?>