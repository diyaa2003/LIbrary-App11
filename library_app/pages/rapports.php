<?php
require_once '../includes/admin_guard.php';
require_once '../includes/Database.php';

$db = Database::getInstance()->getConnection();

// Query 1: Livres disponibles avec auteurs
$q1 = $db->query("
    SELECT DISTINCT l.titre, a.nom as auteur_nom, a.prenom as auteur_prenom
    FROM Livre l
    INNER JOIN Livre_Auteur la ON l.livre_id = la.livre_id
    INNER JOIN Auteur a ON la.auteur_id = a.auteur_id
    INNER JOIN Exemplaire e ON l.livre_id = e.livre_id
    WHERE e.disponible = TRUE
    ORDER BY l.titre ASC
");

// Query 2: Utilisateurs ayant emprunté
$q2 = $db->query("
    SELECT DISTINCT u.nom, u.prenom, u.type_utilisateur,
    COUNT(emp.emprunt_id) as nombre_emprunts
    FROM Utilisateur u
    INNER JOIN Emprunt emp ON u.utilisateur_id = emp.utilisateur_id
    GROUP BY u.utilisateur_id, u.nom, u.prenom, u.type_utilisateur
    ORDER BY u.nom ASC
");

// Query 3: Livres Informatique disponibles
$q3 = $db->query("
    SELECT DISTINCT l.titre, l.isbn, l.annee_publication, ed.nom as editeur
    FROM Livre l
    INNER JOIN Categorie c ON l.categorie_id = c.categorie_id
    INNER JOIN Exemplaire e ON l.livre_id = e.livre_id
    INNER JOIN Editeur ed ON l.editeur_id = ed.editeur_id
    WHERE c.nom = 'Informatique' AND e.disponible = TRUE
    ORDER BY l.titre ASC
");

// Query 4: Livres empruntés par Ahmed en 2025
$q4 = $db->query("
    SELECT l.titre, a.nom as auteur_nom, a.prenom as auteur_prenom,
    emp.date_emprunt, emp.date_retour_prevue, emp.date_retour_effective, emp.statut
    FROM Utilisateur u
    INNER JOIN Emprunt emp ON u.utilisateur_id = emp.utilisateur_id
    INNER JOIN Exemplaire ex ON emp.exemplaire_id = ex.exemplaire_id
    INNER JOIN Livre l ON ex.livre_id = l.livre_id
    LEFT JOIN Livre_Auteur la ON l.livre_id = la.livre_id
    LEFT JOIN Auteur a ON la.auteur_id = a.auteur_id
    WHERE u.prenom = 'Ahmed' AND YEAR(emp.date_emprunt) = 2025
    ORDER BY emp.date_emprunt DESC
");

// Query 5: Livres jamais empruntés
$q5 = $db->query("
    SELECT DISTINCT l.titre, l.isbn, c.nom as categorie, ed.nom as editeur
    FROM Livre l
    LEFT JOIN Exemplaire e ON l.livre_id = e.livre_id
    LEFT JOIN Emprunt emp ON e.exemplaire_id = emp.exemplaire_id
    INNER JOIN Categorie c ON l.categorie_id = c.categorie_id
    INNER JOIN Editeur ed ON l.editeur_id = ed.editeur_id
    WHERE emp.emprunt_id IS NULL
    ORDER BY l.titre ASC
");

// Query 6: Utilisateurs avec retards
$q6 = $db->query("
    SELECT DISTINCT u.nom, u.prenom, u.email, u.telephone, u.type_utilisateur,
    l.titre as livre_titre, emp.date_emprunt, emp.date_retour_prevue,
    DATEDIFF(CURRENT_DATE, emp.date_retour_prevue) as jours_retard
    FROM Utilisateur u
    INNER JOIN Emprunt emp ON u.utilisateur_id = emp.utilisateur_id
    INNER JOIN Exemplaire e ON emp.exemplaire_id = e.exemplaire_id
    INNER JOIN Livre l ON e.livre_id = l.livre_id
    WHERE emp.statut = 'En retard'
       OR (emp.date_retour_effective IS NULL AND emp.date_retour_prevue < CURRENT_DATE)
    ORDER BY jours_retard DESC
");

include '../includes/header.php';
?>

<main class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-chart-bar"></i> Rapports et Requêtes</h1>
    </div>

    <!-- Query 1 -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-book"></i> Requête 1: Livres disponibles avec leurs auteurs</h2>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr><th>Titre</th><th>Auteur</th></tr>
                </thead>
                <tbody>
                    <?php while($row = $q1->fetch()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['titre']) ?></td>
                        <td><?= htmlspecialchars($row['auteur_prenom']) ?> <?= htmlspecialchars($row['auteur_nom']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Query 2 -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-users"></i> Requête 2: Utilisateurs ayant emprunté des livres</h2>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr><th>Nom</th><th>Prénom</th><th>Type</th><th>Nbr Emprunts</th></tr>
                </thead>
                <tbody>
                    <?php while($row = $q2->fetch()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nom']) ?></td>
                        <td><?= htmlspecialchars($row['prenom']) ?></td>
                        <td><?= htmlspecialchars($row['type_utilisateur']) ?></td>
                        <td><span class="badge badge-info"><?= $row['nombre_emprunts'] ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Query 3 -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-laptop-code"></i> Requête 3: Livres Informatique disponibles</h2>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr><th>Titre</th><th>ISBN</th><th>Année</th><th>Éditeur</th></tr>
                </thead>
                <tbody>
                    <?php while($row = $q3->fetch()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['titre']) ?></td>
                        <td><?= htmlspecialchars($row['isbn']) ?></td>
                        <td><?= $row['annee_publication'] ?></td>
                        <td><?= htmlspecialchars($row['editeur']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Query 4 -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-user"></i> Requête 4: Livres empruntés par Ahmed en 2025</h2>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr><th>Titre</th><th>Auteur</th><th>Date emprunt</th><th>Retour prévu</th><th>Statut</th></tr>
                </thead>
                <tbody>
                    <?php while($row = $q4->fetch()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['titre']) ?></td>
                        <td><?= htmlspecialchars($row['auteur_prenom']) ?> <?= htmlspecialchars($row['auteur_nom']) ?></td>
                        <td><?= date('d/m/Y', strtotime($row['date_emprunt'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($row['date_retour_prevue'])) ?></td>
                        <td>
                            <?php if ($row['statut'] == 'En cours'): ?>
                                <span class="badge badge-warning">En cours</span>
                            <?php elseif ($row['statut'] == 'En retard'): ?>
                                <span class="badge badge-danger">En retard</span>
                            <?php else: ?>
                                <span class="badge badge-success">Retourné</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Query 5 -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-book-dead"></i> Requête 5: Livres jamais empruntés</h2>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr><th>Titre</th><th>ISBN</th><th>Catégorie</th><th>Éditeur</th></tr>
                </thead>
                <tbody>
                    <?php while($row = $q5->fetch()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['titre']) ?></td>
                        <td><?= htmlspecialchars($row['isbn']) ?></td>
                        <td><?= htmlspecialchars($row['categorie']) ?></td>
                        <td><?= htmlspecialchars($row['editeur']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Query 6 -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-exclamation-triangle"></i> Requête 6: Utilisateurs avec des retards</h2>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr><th>Nom</th><th>Prénom</th><th>Email</th><th>Livre</th><th>Retard</th></tr>
                </thead>
                <tbody>
                    <?php while($row = $q6->fetch()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nom']) ?></td>
                        <td><?= htmlspecialchars($row['prenom']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['livre_titre']) ?></td>
                        <td><span class="badge badge-danger"><?= $row['jours_retard'] ?> jours</span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="../assets/js/app.js"></script>

<?php include '../includes/footer.php'; ?>
