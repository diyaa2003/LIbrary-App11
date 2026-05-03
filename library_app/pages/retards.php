<?php
require_once '../includes/admin_guard.php';
require_once '../includes/Emprunt.php';

$empruntModel = new Emprunt();
$message = '';

// Mettre à jour les retards
$empruntModel->updateRetards();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'retourner') {
    $result = $empruntModel->returnBook($_POST['emprunt_id']);
    if ($result !== false) {
        $message = 'Retour effectué';
        if ($result['jours_retard'] > 0) {
            $message .= " - Retard: {$result['jours_retard']} jours";
        }
        $empruntModel->updateRetards();
    }
}

$retards = $empruntModel->getRetards();

include '../includes/header.php';
?>

<main class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-exclamation-triangle"></i> Gestion des Retards</h1>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <!-- Summary -->
    <div class="stats-grid">
        <div class="stat-card stat-red">
            <div class="stat-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="stat-info">
                <h3><?= count($retards) ?></h3>
                <p>Total retards</p>
            </div>
        </div>
    </div>

    <!-- Retards table -->
    <div class="card">
        <div class="card-body">
            <?php if (empty($retards)): ?>
                <div class="empty-state">
                    <i class="fas fa-check-circle"></i>
                    <h3>Aucun retard</h3>
                    <p>Tous les livres ont été retournés à temps!</p>
                </div>
            <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Livre</th>
                        <th>Date retour prévue</th>
                        <th>Jours de retard</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($retards as $retard): ?>
                    <tr class="row-retard">
                        <td>
                            <strong><?= htmlspecialchars($retard['utilisateur_prenom']) ?> <?= htmlspecialchars($retard['utilisateur_nom']) ?></strong>
                            <br><small><?= htmlspecialchars($retard['type_utilisateur']) ?></small>
                        </td>
                        <td><?= htmlspecialchars($retard['email']) ?></td>
                        <td><?= htmlspecialchars($retard['telephone']) ?></td>
                        <td><?= htmlspecialchars($retard['livre_titre']) ?></td>
                        <td><?= date('d/m/Y', strtotime($retard['date_retour_prevue'])) ?></td>
                        <td><span class="badge badge-danger"><?= $retard['jours_retard'] ?> jours</span></td>
                        <td>
                            <form method="POST" style="display:inline">
                                <input type="hidden" name="action" value="retourner">
                                <input type="hidden" name="emprunt_id" value="<?= $retard['emprunt_id'] ?>">
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="fas fa-undo"></i> Retour
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>
</main>

<script src="../assets/js/app.js"></script>

<?php include '../includes/footer.php'; ?>
