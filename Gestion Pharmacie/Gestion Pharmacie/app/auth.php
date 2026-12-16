<?php
require_once __DIR__ . '/functions.php';
function login_user(string $login, string $password): bool {
    $stmt = db()->prepare('SELECT id_utilisateur, nom, prenom, login, mot_de_passe, role, id_pharmacie FROM utilisateurs WHERE login = :login AND actif = TRUE');
    $stmt->execute(['login' => $login]);
    $u = $stmt->fetch();
    if (!$u || !password_verify($password, $u['mot_de_passe'])) return false;
    session_regenerate_id(true);
    unset($u['mot_de_passe']);
    $_SESSION['user'] = $u;
    return true;
}
