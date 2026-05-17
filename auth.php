<?php
/**
 * middleware/auth.php
 * Middleware centralisé — vérification session et rôles.
 *
 * IMPORTANT : définir BASE_PATH selon votre structure serveur.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── Adapter cette constante à votre hébergement ──────────────────
// AlwaysData : projet dans /Kinnesis/ → BASE_PATH = '/Kinnesis'
// Si projet à la racine du domaine  → BASE_PATH = ''
define('BASE_PATH', '/Kinnesis');
// ─────────────────────────────────────────────────────────────────

function require_auth(): void {
    if (empty($_SESSION['user_id']) || empty($_SESSION['role'])) {
        session_unset();
        session_destroy();
        header('Location: ' . BASE_PATH . '/api/auth/login.php');
        exit;
    }
}

function require_admin(): void {
    require_auth();
    if ($_SESSION['role'] !== 'admin') {
        header('Location: ' . BASE_PATH . '/app/user_dashboard.php');
        exit;
    }
}

function api_require_auth(): void {
    if (empty($_SESSION['user_id']) || empty($_SESSION['role'])) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Non authentifié']);
        exit;
    }
}

function api_require_admin(): void {
    api_require_auth();
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Accès refusé — rôle admin requis']);
        exit;
    }
}

function current_user(): array {
    return [
        'id'   => $_SESSION['user_id'] ?? null,
        'nom'  => $_SESSION['nom']     ?? '',
        'role' => $_SESSION['role']    ?? '',
    ];
}
