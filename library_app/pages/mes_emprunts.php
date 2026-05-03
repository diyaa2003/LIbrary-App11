<?php
require_once '../includes/auth.php';
require_once '../includes/Emprunt.php';

// Only for non-admin users
if ($_SESSION['user_type'] === 'Admin') {
    header('Location: dashboard.php');
    exit;
}

$empruntModel = new Emprunt();
$message = '';
$error = '';

// Handle return
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'return') {
    $empruntId = $_POST['emprunt_id'];
    $result = $empruntModel->returnBook($empruntId);
    if ($result) {
        if ($result['jours_retard'] > 0) {
            $message = 'Livre retourné. Retard: ' . $result['jours_retard'] . ' jours';
        } else {
            $message = 'Livre retourné avec succès!';
        }
    } else {
        $error = 'Erreur lors du retour';
    }
}

// Get user's loans
$mesEmprunts = $empruntModel->getAll('', $user_id);
$empruntsEnCours = array_filter($mesEmprunts, function($e) {
    return in_array($e['statut'], ['En cours', 'En retard']);
});
$empruntsRetournes = array_filter($mesEmprunts, function($e) {
    return $e['statut'] === 'Retourné';
});

include '../includes/header.php';
?>

<main class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-book-open"></i> Mes Emprunts</h1>
        <p>Consultez et gérez vos emprunts</p>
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

    <!-- Current loans -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-clock"></i> Emprunts en cours (<?= count($empruntsEnCours) ?>)</h2>
        </div>
        <div class="card-body">
            <?php if (empty($empruntsEnCours)): ?>
                <div class="empty-state">
                    <i class="fas fa-check-circle"></i>
                    <h3>Aucun emprunt en cours</h3>
                    <p>Vous n'avez pas d'emprunts actifs pour le moment.</p>
                </div>
            <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Livre</th>
                        <th>N° Inventaire</th>
                        <th>Date d'emprunt</th>
                        <th>Date de retour prévue</th>
                        <th>Statut</th>
                        <th>Jours restants</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($empruntsEnCours as $emp): 
                        $joursRestants = (int)date_diff(new DateTime(), new DateTime($emp['date_retour_prevue']))->days;
                        $isLate = $emp['statut'] == 'En retard' || ($emp['date_retour_effective'] === null && strtotime($emp['date_retour_prevue']) < time());
                    ?>
                    <tr class="<?= $isLate ? 'row-retard' : '' ?>">
                        <td><strong><?= htmlspecialchars($emp['livre_titre']) ?></strong></td>
                        <td><?= htmlspecialchars($emp['numero_inventaire']) ?></td>
                        <td><?= date('d/m/Y', strtotime($emp['date_emprunt'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($emp['date_retour_prevue'])) ?></td>
                        <td>
                            <?php if ($isLate): ?>
                                <span class="badge badge-danger">En retard</span>
                            <?php else: ?>
                                <span class="badge badge-warning">En cours</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($isLate): ?>
                                <span class="badge badge-danger"><?= abs($emp['jours_retard']) ?> jours de retard</span>
                            <?php else: ?>
                                <span class="badge badge-success"><?= $joursRestants ?> jours restants</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="POST" style="display:inline" onsubmit="return confirm('Retourner ce livre?')">
                                <input type="hidden" name="action" value="return">
                                <input type="hidden" name="emprunt_id" value="<?= $emp['emprunt_id'] ?>">
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="fas fa-undo"></i> Retourner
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

    <!-- Returned loans -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-check-circle"></i> Emprunts retournés (<?= count($empruntsRetournes) ?>)</h2>
        </div>
        <div class="card-body">
            <?php if (empty($empruntsRetournes)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h3>Aucun historique</h3>
                    <p>Vous n'avez pas encore retourné de livres.</p>
                </div>
            <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Livre</th>
                        <th>N° Inventaire</th>
                        <th>Date d'emprunt</th>
                        <th>Date de retour</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($empruntsRetournes, 0, 10) as $emp): ?>
                    <tr>
                        <td><?= htmlspecialchars($emp['livre_titre']) ?></td>
                        <td><?= htmlspecialchars($emp['numero_inventaire']) ?></td>
                        <td><?= date('d/m/Y', strtotime($emp['date_emprunt'])) ?></td>
                        <td><?= $emp['date_retour_effective'] ? date('d/m/Y', strtotime($emp['date_retour_effective'])) : '-' ?></td>
                        <td><span class="badge badge-success">Retourné</span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
