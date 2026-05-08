<?php
require_once __DIR__ . '/../src/config/app.php';

if (isLoggedIn()) redirect('index.php');

$pageTitle = 'Crear cuenta – EliteFutbolStore';
require SRC_PATH . '/views/layout/header.php';
?>

<div class="form-card">
    <h1>Crear cuenta</h1>
    <form method="POST" action="<?= BASE_URL ?>/register-action.php">
        <div class="form-group">
            <label for="nombre">Nombre completo</label>
            <input type="text" id="nombre" name="nombre" required placeholder="Tu nombre completo">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required placeholder="tu@email.com">
        </div>
        <div class="form-group">
            <label for="password">Contraseña <small>(mín. 6 caracteres)</small></label>
            <input type="password" id="password" name="password" required placeholder="••••••••">
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirmar contraseña</label>
            <input type="password" id="confirm_password" name="confirm_password" required placeholder="••••••••">
        </div>
        <button class="btn btn--primary" type="submit" style="width:100%;margin-top:.5rem;">Registrarse</button>
    </form>
    <p style="margin-top:1.2rem;text-align:center;font-size:.9rem;">
        ¿Ya tienes cuenta? <a href="<?= BASE_URL ?>/login.php" style="color:#e94560;">Inicia sesión</a>
    </p>
</div>

<?php require SRC_PATH . '/views/layout/footer.php'; ?>