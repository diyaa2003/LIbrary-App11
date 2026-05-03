<?php
require_once '../includes/admin_guard.php';
require_once '../includes/Livre.php';
require_once '../includes/Utilisateur.php';
require_once '../includes/Emprunt.php';

$livreModel = new Livre();
$userModel = new Utilisateur();
$empruntModel = new Emprunt();

// Mettre à jour les retards
$empruntModel->updateRetards();

// Statistiques
$livreStats = $livreModel->getStats();
$userStats = $userModel->getStats();
$empruntStats = $empruntModel->getStats();
$retards = $empruntModel->getRetards();

// Livres les plus empruntés
$topLivres = $empruntModel->getAll();

include '../includes/header.php';
?>

<main class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-home"></i> Tableau de bord</h1>
        <p>Bienvenue, <?= htmlspecialchars($user_prenom) ?> <?= htmlspecialchars($user_nom) ?></p>
    </div>

    <!-- Statistiques -->
    <div class="stats-grid">
        <div class="stat-card stat-blue">
            <div class="stat-icon">
                <i class="fas fa-book"></i>
            </div>
            <div class="stat-info">
                <h3><?= $livreStats['total_livres'] ?></h3>
                <p>Total Livres</p>
            </div>
        </div>

        <div class="stat-card stat-green">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <h3><?= $userStats['total'] ?></h3>
                <p>Utilisateurs</p>
            </div>
        </div>

        <div class="stat-card stat-orange">
            <div class="stat-icon">
                <i class="fas fa-exchange-alt"></i>
            </div>
            <div class="stat-info">
                <h3><?= $empruntStats['en_cours'] ?></h3>
                <p>Emprunts en cours</p>
            </div>
        </div>

        <div class="stat-card stat-red">
            <div class="stat-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="stat-info">
                <h3><?= $empruntStats['en_retard'] ?></h3>
                <p>Retards</p>
            </div>
        </div>
    </div>

    <!-- Deuxième ligne de stats -->
    <div class="stats-grid">
        <div class="stat-card stat-purple">
            <div class="stat-icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div class="stat-info">
                <h3><?= $userStats['etudiants'] ?></h3>
                <p>Étudiants</p>
            </div>
        </div>

        <div class="stat-card stat-teal">
            <div class="stat-icon">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <div class="stat-info">
                <h3><?= $userStats['enseignants'] ?></h3>
                <p>Enseignants</p>
            </div>
        </div>

        <div class="stat-card stat-indigo">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <h3><?= $empruntStats['retournes'] ?></h3>
                <p>Retournés</p>
            </div>
        </div>

        <div class="stat-card stat-pink">
            <div class="stat-icon">
                <i class="fas fa-book-open"></i>
            </div>
            <div class="stat-info">
                <h3><?= $livreStats['total_titres'] ?></h3>
                <p>Titres différents</p>
            </div>
        </div>
    </div>

    <!-- Retards récents -->
    <?php if (!empty($retards)): ?>
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-exclamation-triangle"></i> Retards actuels</h2>
            <a href="retards.php" class="btn btn-secondary btn-sm">Voir tout</a>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Livre</th>
                        <th>Date retour prévue</th>
                        <th>Jours de retard</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($retards, 0, 5) as $retard): ?>
                    <tr>
                        <td><?= htmlspecialchars($retard['utilisateur_prenom']) ?> <?= htmlspecialchars($retard['utilisateur_nom']) ?></td>
                        <td><?= htmlspecialchars($retard['livre_titre']) ?></td>
                        <td><?= date('d/m/Y', strtotime($retard['date_retour_prevue'])) ?></td>
                        <td><span class="badge badge-danger"><?= $retard['jours_retard'] ?> jours</span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <!-- Emprunts récents -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-clock"></i> Emprunts récents</h2>
            <a href="emprunts.php" class="btn btn-secondary btn-sm">Voir tout</a>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Livre</th>
                        <th>Date emprunt</th>
                        <th>Date retour prévue</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $recentEmprunts = array_slice($empruntModel->getAll(), 0, 10);
                    foreach ($recentEmprunts as $emp): 
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($emp['utilisateur_prenom']) ?> <?= htmlspecialchars($emp['utilisateur_nom']) ?></td>
                        <td><?= htmlspecialchars($emp['livre_titre']) ?></td>
                        <td><?= date('d/m/Y', strtotime($emp['date_emprunt'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($emp['date_retour_prevue'])) ?></td>
                        <td>
                            <?php if ($emp['statut'] == 'En cours'): ?>
                                <span class="badge badge-warning">En cours</span>
                            <?php elseif ($emp['statut'] == 'En retard'): ?>
                                <span class="badge badge-danger">En retard</span>
                            <?php else: ?>
                                <span class="badge badge-success">Retourné</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
