<?php
require_once __DIR__ . '/../src/config/app.php';
require_once SRC_PATH . '/config/usuario.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('perfil.php');

$nombre   = sanitize($_POST['nombre'] ?? '');
$email    = sanitize($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';

if (empty($nombre) || empty($email)) {
    flash('error', 'Nombre y email son obligatorios.');
    redirect('perfil.php');
}

if (!empty($password) && $password !== $confirm) {
    flash('error', 'Las contraseñas no coinciden.');
    redirect('perfil.php');
}

$db   = getDB();
if (!empty($password)) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $db->prepare("UPDATE usuarios SET nombre=?, email=?, password=? WHERE id=?");
    $stmt->execute([$nombre, $email, $hash, $_SESSION['usuario_id']]);
} else {
    $stmt = $db->prepare("UPDATE usuarios SET nombre=?, email=? WHERE id=?");
    $stmt->execute([$nombre, $email, $_SESSION['usuario_id']]);
}

$_SESSION['nombre'] = $nombre;
$_SESSION['email']  = $email;

flash('success', 'Perfil actualizado correctamente.');
redirect('perfil.php');