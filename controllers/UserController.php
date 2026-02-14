<?php
require_once 'models/UserModel.php';

// Only start session if not already started (index.php already calls session_start())
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$action = isset($_GET['action']) ? $_GET['action'] : 'login';
$userModel = new UserModel();

switch ($action) {

    case 'home':
        // Page d'accueil principale
        include 'views/user/home.php';
        break;

    case 'login':
        // Afficher simplement le formulaire, le layout est géré par index.php
        include 'views/user/login.php';
        break;

    case 'verifier':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $login = isset($_POST['login']) ? trim($_POST['login']) : '';
            $password = isset($_POST['password']) ? trim($_POST['password']) : '';

            $user = $userModel->verifierIdentifiants($login, $password);

            if ($user) {
                // Store a canonical 'user' entry so `index.php` can detect
                // an authenticated session. Keep 'login' and 'role' for
                // backwards compatibility with views.
                $_SESSION['user']  = $user; // full user array
                $_SESSION['login'] = isset($user['login']) ? $user['login'] : null;
                $_SESSION['role']  = isset($user['role']) ? $user['role'] : null;

                // Rediriger vers la page d'accueil après connexion
                header('Location: index.php?controleur=user&action=home');
                exit;
            } else {
                // More helpful message for debugging: check whether the
                // account exists and show a short hint (stored password length)
                // without printing the actual password.
                $found = $userModel->getUserByLogin($login);
                if ($found) {
                    $storedLen = isset($found['password']) ? strlen($found['password']) : 0;
                    $error = "Utilisateur trouvé mais mot de passe incorrect (stored length: " . $storedLen . " chars).";
                } else {
                    $error = "Identifiants incorrects (utilisateur non trouvé).";
                }
                // Afficher le formulaire avec l'erreur, le layout est géré par index.php
                include 'views/user/login.php';
            }

        } else {
            // Si ce n'est pas une requête POST, afficher le formulaire de login
            include 'views/user/login.php';
        }
        break;

    case 'logout':
        session_destroy();
        header('Location: index.php?controleur=user&action=login');
        exit;

    case 'forgot_password':
        // Afficher la page de récupération de mot de passe
        include 'views/user/forgot_password.php';
        break;

    case 'reset_password':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $login = isset($_POST['login']) ? trim($_POST['login']) : '';
            $newPassword = isset($_POST['new_password']) ? trim($_POST['new_password']) : '';
            $confirmPassword = isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : '';

            $message = '';
            $message_type = 'danger';

            // Validations
            if (empty($login)) {
                $message = 'Le nom d\'utilisateur est requis.';
            } elseif (empty($newPassword)) {
                $message = 'Le nouveau mot de passe est requis.';
            } elseif (strlen($newPassword) < 4) {
                $message = 'Le mot de passe doit contenir au moins 4 caractères.';
            } elseif ($newPassword !== $confirmPassword) {
                $message = 'Les mots de passe ne correspondent pas.';
            } else {
                // Vérifier que l'utilisateur existe
                $user = $userModel->getUserByLogin($login);
                if (!$user) {
                    $message = 'Utilisateur introuvable.';
                } else {
                    // Réinitialiser le mot de passe
                    $success = $userModel->resetPassword($login, $newPassword);
                    if ($success) {
                        $message = 'Mot de passe réinitialisé avec succès ! Vous pouvez maintenant vous connecter.';
                        $message_type = 'success';
                        
                        // Rediriger vers la page de connexion après 3 secondes
                        echo '<script>
                            setTimeout(function() {
                                window.location.href = "index.php?controleur=user&action=login";
                            }, 3000);
                        </script>';
                    } else {
                        $message = 'Erreur lors de la réinitialisation du mot de passe.';
                    }
                }
            }

            include 'views/user/forgot_password.php';
        } else {
            // Rediriger vers la page de récupération si accès direct
            header('Location: index.php?controleur=user&action=forgot_password');
            exit;
        }
        break;

    default:
        echo "<div class='alert alert-danger'>Action inconnue pour UserController : " . htmlspecialchars($action) . "</div>";
        break;
}
?>
