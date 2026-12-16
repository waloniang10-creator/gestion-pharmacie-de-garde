<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function redirect(string $path): never {
    header('Location: ' . $path);
    exit;
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(419);
        exit('Formulaire expiré. Revenez en arrière et réessayez.');
    }
}
function flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}
function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash']; unset($_SESSION['flash']);
        echo '<div class="alert alert-' . e($f['type']) . '">' . e($f['message']) . '</div>';
    }
}
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): array {
    $u = current_user();
    if (!$u) { flash('Veuillez vous connecter.', 'warning'); redirect('connexion.php'); }
    return $u;
}
function require_role(string ...$roles): array {
    $u = require_login();
    if (!in_array($u['role'], $roles, true)) { http_response_code(403); exit('Accès interdit.'); }
    return $u;
}
function layout_start(string $title): void {
    $u = current_user();
    echo '<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($title) . ' | Gestion Pharmacie</title>';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">';
    echo '<link href="assets/css/style.css" rel="stylesheet"></head><body>';
    echo '<nav class="navbar navbar-expand-lg navbar-dark nav-pharma"><div class="container"><a class="navbar-brand fw-bold" href="index.php">✚ Gestion Pharmacie</a><button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button><div class="collapse navbar-collapse" id="nav"><div class="navbar-nav ms-auto">';
    echo '<a class="nav-link" href="index.php">Accueil</a><a class="nav-link" href="pharmacies.php">Pharmacies</a>';
    if ($u) echo '<a class="nav-link" href="tableau_bord.php">Mon espace</a><a class="nav-link" href="deconnexion.php">Déconnexion (' . e($u['prenom']) . ')</a>';
    else echo '<a class="nav-link" href="connexion.php">Connexion</a>';
    echo '</div></div></div></nav><main class="container py-4">';
    show_flash();
}
function layout_end(): void {
    echo '</main><footer class="footer py-4 mt-5"><div class="container text-center">Plateforme des pharmacies de garde de Diamniadio · Projet pédagogique 2026–2027</div></footer>';
    echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>';
}
