<?php
require_once __DIR__ . '/../src/config/app.php';
require_once SRC_PATH . '/config/usuario.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('login.php');

$email    = sanitize($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    flash('error', 'Por favor rellena todos los campos.');
    redirect('login.php');
}

$usuario = Usuario::getByEmail($email);

if (!$usuario || !password_verify($password, $usuario['password'])) {
    flash('error', 'Email o contraseña incorrectos.');
    redirect('login.php');
}

$_SESSION['usuario_id'] = $usuario['id'];
$_SESSION['nombre']     = $usuario['nombre'];
$_SESSION['email']      = $usuario['email'];
$_SESSION['rol']        = $usuario['rol'];

flash('success', '¡Bienvenido, ' . $usuario['nombre'] . '!');

if ($usuario['rol'] === 'admin') {
    redirect('admin/index.php');
} else {
    redirect('index.php');
}