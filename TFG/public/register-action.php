<?php
require_once __DIR__ . '/../src/config/app.php';
require_once SRC_PATH . '/config/usuario.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('register.php');

$nombre   = sanitize($_POST['nombre'] ?? '');
$email    = sanitize($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';

if (empty($nombre) || empty($email) || empty($password)) {
    flash('error', 'Por favor rellena todos los campos.');
    redirect('register.php');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash('error', 'El email no es válido.');
    redirect('register.php');
}

if (strlen($password) < 6) {
    flash('error', 'La contraseña debe tener al menos 6 caracteres.');
    redirect('register.php');
}

if ($password !== $confirm) {
    flash('error', 'Las contraseñas no coinciden.');
    redirect('register.php');
}

if (Usuario::emailExists($email)) {
    flash('error', 'Ya existe una cuenta con ese email.');
    redirect('register.php');
}

$id = Usuario::create($nombre, $email, $password);

$_SESSION['usuario_id'] = $id;
$_SESSION['nombre']     = $nombre;
$_SESSION['email']      = $email;
$_SESSION['rol']        = 'cliente';

flash('success', '¡Cuenta creada! Bienvenido, ' . $nombre . '.');
redirect('index.php');