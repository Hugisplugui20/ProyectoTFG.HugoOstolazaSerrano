<?php
define('ROOT_PATH', dirname(__DIR__));
define('SRC_PATH',  ROOT_PATH . '/src');
require_once SRC_PATH . '/config/app.php';

if (isLoggedIn()) redirect('index.php');

$pageTitle = 'Iniciar sesión – KitZone';
require SRC_PATH . '/views/layout/header.php';
?>

<div class="form-card">
    <h1>Iniciar sesión</h1>
    <form method="POST" action="<?= BASE_URL ?>/login-action.php">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required placeholder="tu@email.com">
        </div>
        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required placeholder="••••••••">
        </div>
        <button class="btn btn--primary" type="submit" style="width:100%;margin-top:.5rem;">Entrar</button>
    </form>
    <p style="margin-top:1.2rem;text-align:center;font-size:.9rem;">
        ¿No tienes cuenta? <a href="<?= BASE_URL ?>/register.php" style="color:#e94560;">Regístrate</a>
    </p>
</div>

<?php require SRC_PATH . '/views/layout/footer.php'; ?>