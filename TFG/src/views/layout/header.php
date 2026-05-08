<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'EliteFutbolStore' ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/estilo.css">
</head>
<body>

<header class="header">
    <div class="container header__inner">
        <a class="header__logo" href="<?= BASE_URL ?>/index.php">⚽ EliteFutbolStore</a>
        
        <form method="GET" action="<?= BASE_URL ?>/productos.php" style="display:flex;gap:.4rem;">
            <input type="text" name="q" placeholder="Buscar camiseta…"
                   value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"
                   style="padding:.4rem .8rem;border:1.5px solid #444;border-radius:6px;font-size:.9rem;background:#16213e;color:#fff;width:200px;">
            <button class="btn btn--primary btn--sm" type="submit">🔍</button>
        </form>

        <nav class="header__nav">
            <a href="<?= BASE_URL ?>/index.php">Inicio</a>
            <a href="<?= BASE_URL ?>/productos.php">Tienda</a>
            <?php if (isLoggedIn()): ?>
                <a href="<?= BASE_URL ?>/carrito.php">
                    🛒 Carrito
                    <?php
                    $carrito = $_SESSION['carrito'] ?? [];
                    $n = 0;
                    foreach ($carrito as $item) {
                        if (is_array($item)) $n += $item['cantidad'];
                    }
                    if ($n > 0) echo "<span class='badge'>$n</span>";
                    ?>
                </a>
                <a href="<?= BASE_URL ?>/mis-pedidos.php">Mis pedidos</a>
                <a href="<?= BASE_URL ?>/perfil.php">Mi perfil</a>
                <?php if (userRol() === 'admin'): ?>
                    <a href="<?= BASE_URL ?>/admin/index.php">Admin</a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/logout.php">Salir (<?= htmlspecialchars($_SESSION['nombre']) ?>)</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/login.php">Iniciar sesión</a>
                <a href="<?= BASE_URL ?>/register.php">Registrarse</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container main-content">

<?php
$flash = getFlash();
if ($flash): ?>
    <div class="alert alert--<?= $flash['type'] ?>">
        <?= htmlspecialchars($flash['message']) ?>
    </div>
<?php endif; ?>