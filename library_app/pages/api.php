<?php
require_once '../config.php';
require_once '../includes/Database.php';
require_once '../includes/Livre.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'get_livre') {
    $id = $_GET['id'] ?? 0;
    $livreModel = new Livre();
    echo json_encode($livreModel->getById($id));
    
} elseif ($action === 'view_book') {
    $id = $_GET['id'] ?? 0;
    $db = Database::getInstance()->getConnection();
    $livreModel = new Livre();
    $livre = $livreModel->getById($id);
    $auteurs = $livreModel->getAuteurs($id);
    $exemplaires = $livreModel->getExemplaires($id);
    
    echo '<div class="book-details">';
    echo '<div class="book-info">';
    echo '<p><strong>Titre:</strong> ' . htmlspecialchars($livre['titre']) . '</p>';
    echo '<p><strong>ISBN:</strong> ' . htmlspecialchars($livre['isbn']) . '</p>';
    echo '<p><strong>Auteur(s):</strong> ';
    foreach ($auteurs as $a) {
        echo htmlspecialchars($a['prenom'] . ' ' . $a['nom']) . ', ';
    }
    echo '</p>';
    echo '<p><strong>Catégorie:</strong> ' . htmlspecialchars($livre['categorie_nom']) . '</p>';
    echo '<p><strong>Éditeur:</strong> ' . htmlspecialchars($livre['editeur_nom']) . '</p>';
    echo '<p><strong>Année:</strong> ' . $livre['annee_publication'] . '</p>';
    echo '</div>';
    
    echo '<h3>Exemplaires</h3>';
    echo '<table class="table"><thead><tr><th>N° Inventaire</th><th>État</th><th>Disponible</th></tr></thead><tbody>';
    foreach ($exemplaires as $ex) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($ex['numero_inventaire']) . '</td>';
        echo '<td>' . htmlspecialchars($ex['etat']) . '</td>';
        echo '<td>' . ($ex['disponible'] ? '<span class="badge badge-success">Oui</span>' : '<span class="badge badge-danger">Non</span>') . '</td>';
        echo '</tr>';
    }
    echo '</tbody></table></div>';
}
