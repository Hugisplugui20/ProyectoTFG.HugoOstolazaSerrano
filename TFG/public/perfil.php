<?php
require_once __DIR__ . '/../src/config/app.php';
require_once SRC_PATH . '/config/usuario.php';

requireLogin();

$usuario   = Usuario::getById((int)$_SESSION['usuario_id']);
$pageTitle = 'Mi perfil – EliteFutbolStore';
require SRC_PATH . '/views/layout/header.php';
?>

<h1 style="margin-bottom:1.5rem;">👤 Mi perfil</h1>

<div class="form-card">
    <form method="POST" action="<?= BASE_URL ?>/perfil-actualizar.php">
        <div class="form-group">
            <label>Nombre completo</label>
            <input type="text" name="nombre" required value="<?= htmlspecialchars($usuario['nombre']) ?>">
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required value="<?= htmlspecialchars($usuario['email']) ?>">
        </div>
        <div class="form-group">
            <label>Nueva contraseña <small>(dejar vacío para no cambiar)</small></label>
            <input type="password" name="password" placeholder="••••••••">
        </div>
        <div class="form-group">
            <label>Confirmar nueva contraseña</label>
            <input type="password" name="confirm_password" placeholder="••••••••">
        </div>
        <button class="btn btn--primary" type="submit" style="width:100%;">Guardar cambios</button>
    </form>
</div>

<?php require SRC_PATH . '/views/layout/footer.php'; ?>