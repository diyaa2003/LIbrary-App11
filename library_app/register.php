<?php
require_once 'config.php';
require_once 'includes/Utilisateur.php';

$error = '';
$success = '';

// If already logged in, redirect
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_type'] === 'Admin') {
        header('Location: pages/dashboard.php');
    } else {
        header('Location: pages/user_dashboard.php');
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $type = $_POST['type_utilisateur'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Student/Teacher specific fields
    $numero_etudiant = $_POST['numero_etudiant'] ?? null;
    $filiere = $_POST['filiere'] ?? null;
    $departement = $_POST['departement'] ?? null;

    // Validation
    if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
        $error = 'Veuillez remplir tous les champs obligatoires';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email non valide';
    } elseif (strlen($password) < 6) {
        $error = 'Le mot de passe doit contenir au moins 6 caractères';
    } elseif ($password !== $confirm_password) {
        $error = 'Les mots de passe ne correspondent pas';
    } elseif (!in_array($type, ['Etudiant', 'Enseignant'])) {
        $error = 'Type d\'utilisateur non valide';
    } else {
        $userModel = new Utilisateur();
        $result = $userModel->register([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'telephone' => $telephone,
            'type_utilisateur' => $type,
            'numero_etudiant' => $type === 'Etudiant' ? $numero_etudiant : null,
            'filiere' => $type === 'Etudiant' ? $filiere : null,
            'departement' => $type === 'Enseignant' ? $departement : null,
            'mot_de_passe' => $password
        ]);

        if ($result['success']) {
            $success = 'Inscription réussie! Vous pouvez maintenant vous connecter.';
        } else {
            $error = $result['error'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <i class="fas fa-user-plus"></i>
                <h1><?= APP_NAME ?></h1>
                <p>Créer un compte étudiant ou enseignant</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="login-form" id="registerForm">
                <div class="form-group">
                    <label for="type_utilisateur">
                        <i class="fas fa-user-tag"></i>
                        Type de compte *
                    </label>
                    <select id="type_utilisateur" name="type_utilisateur" required onchange="toggleFields()">
                        <option value="">Sélectionner...</option>
                        <option value="Etudiant">Étudiant</option>
                        <option value="Enseignant">Enseignant</option>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="nom">
                            <i class="fas fa-user"></i>
                            Nom *
                        </label>
                        <input type="text" id="nom" name="nom" required placeholder="Votre nom">
                    </div>

                    <div class="form-group">
                        <label for="prenom">
                            <i class="fas fa-user"></i>
                            Prénom *
                        </label>
                        <input type="text" id="prenom" name="prenom" required placeholder="Votre prénom">
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i>
                        Email *
                    </label>
                    <input type="email" id="email" name="email" required placeholder="votre.email@univ.dz">
                </div>

                <div class="form-group">
                    <label for="telephone">
                        <i class="fas fa-phone"></i>
                        Téléphone
                    </label>
                    <input type="tel" id="telephone" name="telephone" placeholder="0555 12 34 56">
                </div>

                <!-- Student fields -->
                <div id="studentFields" style="display:none;">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="numero_etudiant">
                                <i class="fas fa-id-card"></i>
                                Numéro étudiant
                            </label>
                            <input type="text" id="numero_etudiant" name="numero_etudiant" placeholder="ETU-2024-001">
                        </div>

                        <div class="form-group">
                            <label for="filiere">
                                <i class="fas fa-graduation-cap"></i>
                                Filière
                            </label>
                            <input type="text" id="filiere" name="filiere" placeholder="Informatique">
                        </div>
                    </div>
                </div>

                <!-- Teacher fields -->
                <div id="teacherFields" style="display:none;">
                    <div class="form-group">
                        <label for="departement">
                            <i class="fas fa-building"></i>
                            Département
                        </label>
                        <input type="text" id="departement" name="departement" placeholder="Informatique">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">
                            <i class="fas fa-lock"></i>
                            Mot de passe *
                        </label>
                        <input type="password" id="password" name="password" required placeholder="Min. 6 caractères">
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">
                            <i class="fas fa-lock"></i>
                            Confirmer *
                        </label>
                        <input type="password" id="confirm_password" name="confirm_password" required placeholder="Retapez le mot de passe">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-user-plus"></i>
                    S'inscrire
                </button>
            </form>

            <div class="login-footer">
                <p>Déjà un compte? <a href="index.php">Se connecter</a></p>
            </div>
        </div>
    </div>

    <script>
        function toggleFields() {
            const type = document.getElementById('type_utilisateur').value;
            const studentFields = document.getElementById('studentFields');
            const teacherFields = document.getElementById('teacherFields');
            
            studentFields.style.display = type === 'Etudiant' ? 'block' : 'none';
            teacherFields.style.display = type === 'Enseignant' ? 'block' : 'none';
        }
    </script>
</body>
</html>
