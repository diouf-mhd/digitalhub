<?php
// Démarrer la session seulement si pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Charger config si pas déjà fait
if (!defined('DB_HOST')) {
    require_once dirname(__DIR__) . '/config.php';
}

function isLoggedIn(): bool {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/admin/login.php');
        exit;
    }
}

function generateToken(int $length = 64): string {
    return bin2hex(random_bytes($length / 2));
}

function generateOrderRef(): string {
    return 'DH-' . strtoupper(substr(md5(uniqid()), 0, 8)) . '-' . time();
}

function sanitize(string $input): string {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function formatPrice(int $price): string {
    return number_format($price, 0, ',', ' ') . ' ' . CURRENCY;
}