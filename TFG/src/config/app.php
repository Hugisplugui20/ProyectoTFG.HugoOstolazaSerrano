<?php
session_start();
date_default_timezone_set('Europe/Madrid');

// --- Rutas ---
define('BASE_URL',   'http://localhost:8080');
if (!defined('ROOT_PATH')) define('ROOT_PATH', dirname(__DIR__, 2));
if (!defined('SRC_PATH'))  define('SRC_PATH',  ROOT_PATH . '/src');
define('VIEWS_PATH', SRC_PATH  . '/views');
define('PUBLIC_PATH',ROOT_PATH . '/public');

// --- Carga de dependencias base ---
require_once SRC_PATH . '/config/database.php';
try { getDB()->exec("SET time_zone = '+02:00'"); } catch (Exception $e) {}

function sanitize(string $value): string {
    return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void {
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}

function flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array {
    if (!isset($_SESSION['flash'])) return null;
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function isLoggedIn(): bool {
    return isset($_SESSION['usuario_id']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        flash('error', 'Debes iniciar sesión para acceder.');
        redirect('login.php');
    }
}

function requireAdmin(): void {
    requireLogin();
    if (($_SESSION['rol'] ?? '') !== 'admin') {
        flash('error', 'No tienes permisos para acceder a esa sección.');
        redirect('index.php');
    }
}

function userRol(): ?string {
    return $_SESSION['rol'] ?? null;
}