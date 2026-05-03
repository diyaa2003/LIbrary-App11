<?php
// =============================================
// Configuration de la base de données
// =============================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'university_library');

// =============================================
// Configuration de l'application
// =============================================
define('APP_NAME', 'Bibliothèque Universitaire');
define('APP_URL', 'http://localhost/library_app');
define('SESSION_LIFETIME', 3600); // 1 heure

// =============================================
// Paramètres d'emprunt
// =============================================
define('EMPRUNT_DUREE_JOURS', 14); // 14 jours

// =============================================
// Démarrage de session
// =============================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =============================================
// Fuseau horaire
// =============================================
date_default_timezone_set('Africa/Algiers');
