<?php
require_once 'config/Db.php';

class UserModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Db::getPdo();
    }   

    public function verifierIdentifiants($login, $password) {

        $sql = "SELECT * FROM utilisateur WHERE login = :login LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array('login' => $login));
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return false;
        }

        // Use the exact database column name `motDePasse` (case-sensitive) per DB schema.
        if (!array_key_exists('motDePasse', $user)) {
            // Column missing -> cannot authenticate
            return false;
        }

        // Simple plain-text comparison: trim stored value and input, then
        // check strict equality. All hash-related logic removed as requested.
        $stored = trim((string) $user['motDePasse']);
        $input = trim((string) $password);

        if ($stored === $input) {
            return $user;
        }
        return false;
    }

    /**
     * Helper: fetch a user row by login (used for diagnostics and other flows).
     * Returns associative array or false if not found.
     */
    public function getUserByLogin($login) {
        $sql = "SELECT * FROM utilisateur WHERE login = :login LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array('login' => $login));
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Réinitialise le mot de passe d'un utilisateur
     * @param string $login Login de l'utilisateur
     * @param string $newPassword Nouveau mot de passe
     * @return bool True si la mise à jour a réussi, false sinon
     */
    public function resetPassword($login, $newPassword) {
        // Vérifier que l'utilisateur existe
        $user = $this->getUserByLogin($login);
        if (!$user) {
            return false;
        }

        // Mettre à jour le mot de passe (en texte brut comme dans le système actuel)
        $sql = "UPDATE utilisateur SET motDePasse = :password WHERE login = :login";
        $stmt = $this->pdo->prepare($sql);
        $result = $stmt->execute(array(
            'password' => trim($newPassword),
            'login' => $login
        ));

        return $stmt->rowCount() > 0;
    }
}
?>
