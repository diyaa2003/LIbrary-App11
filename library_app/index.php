
<?php
require_once 'config.php';
require_once 'includes/Utilisateur.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Veuillez remplir tous les champs';
    } else {
        $userModel = new Utilisateur();
        $user = $userModel->login($email, $password);

        if ($user) {
            $_SESSION['user_id'] = $user['utilisateur_id'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_prenom'] = $user['prenom'];
            $_SESSION['user_type'] = $user['type_utilisateur'];
            $_SESSION['user_email'] = $user['email'];

            // Redirect based on user type
            if ($user['type_utilisateur'] === 'Admin') {
                header('Location: pages/dashboard.php');
            } else {
                header('Location: pages/user_dashboard.php');
            }
            exit;
        } else {
            $error = 'Email ou mot de passe incorrect';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <i class="fas fa-book-reader"></i>
                <h1><?= APP_NAME ?></h1>
                <p>Système de gestion de bibliothèque</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="login-form">
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i>
                        Email
                    </label>
                    <input type="email" id="email" name="email" required placeholder="votre.email@univ.dz">
                </div>

                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i>
                        Mot de passe
                    </label>
                    <input type="password" id="password" name="password" required placeholder="••••••">
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-sign-in-alt"></i>
                    Se connecter
                </button>
            </form>

            <div class="login-footer">
                <p><strong>Comptes de démonstration:</strong></p>
                <p>admin@univ.dz / admin123 (Admin)</p>
                <p>ahmed@univ.dz / 123456 (Étudiant)</p>
                <p>amina@univ.dz / 123456 (Enseignant)</p>
            </div>
        </div>
    </div>
</body>
</html>