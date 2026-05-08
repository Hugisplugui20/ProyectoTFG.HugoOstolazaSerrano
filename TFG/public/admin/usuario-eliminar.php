<?php
require_once __DIR__ . '/../../src/config/app.php';
require_once SRC_PATH . '/config/usuario.php';

requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin/usuarios.php');

$id = (int)($_POST['id'] ?? 0);
if ($id === (int)$_SESSION['usuario_id']) {
    flash('error', 'No puedes eliminarte a ti mismo.');
    redirect('admin/usuarios.php');
}
Usuario::delete($id);
flash('success', 'Usuario eliminado.');
redirect('admin/usuarios.php');