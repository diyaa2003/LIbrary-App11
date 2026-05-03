<?php
require_once __DIR__ . '/../config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

// Vérifier si l'utilisateur est un admin
if ($_SESSION['user_type'] !== 'Admin') {
    // Rediriger vers le dashboard étudiant/enseignant
    header('Location: user_dashboard.php');
    exit;
}

// Récupérer les infos de l'utilisateur
$user_id = $_SESSION['user_id'];
$user_nom = $_SESSION['user_nom'] ?? '';
$user_prenom = $_SESSION['user_prenom'] ?? '';
$user_type = $_SESSION['user_type'] ?? '';
$user_email = $_SESSION['user_email'] ?? '';
