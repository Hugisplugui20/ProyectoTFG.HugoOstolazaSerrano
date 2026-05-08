<?php
require_once __DIR__ . '/../src/config/app.php';
require_once SRC_PATH . '/config/producto.php';

$id       = (int)($_GET['id'] ?? 0);
$producto = Producto::getById($id);

if (!$producto) {
    flash('error', 'Producto no encontrado.');
    redirect('productos.php');
}

$tallas    = Producto::getTallas($id);
$pageTitle = htmlspecialchars($producto['nombre']) . ' – EliteFutbolStore';
require SRC_PATH . '/views/layout/header.php';
?>

<a class="btn btn--secondary btn--sm" href="<?= BASE_URL ?>/productos.php" style="margin-bottom:1.5rem;display:inline-block;">← Volver</a>

<div class="product-detail">
    <?php if (!empty($producto['imagen'])): ?>
        <img class="product-detail__img" src="<?= BASE_URL ?>/<?= htmlspecialchars($producto['imagen']) ?>" alt="<?= htmlspecialchars($producto['nombre']) ?>">
    <?php else: ?>
        <div class="product-card__img-placeholder" style="height:360px;border-radius:10px;font-size:8rem;">👕</div>
    <?php endif; ?>

    <div>
        <p style="color:#888;font-size:.9rem;"><?= htmlspecialchars($producto['categoria_nombre'] ?? '') ?></p>
        <h1 class="product-detail__title"><?= htmlspecialchars($producto['nombre']) ?></h1>
        <p class="product-detail__price"><?= number_format($producto['precio'], 2) ?> €</p>
        <p class="product-detail__desc"><?= nl2br(htmlspecialchars($producto['descripcion'])) ?></p>

        <?php if ($producto['stock'] > 0): ?>
            <p style="color:#28a745;font-weight:600;margin-bottom:1rem;">✔ En stock (<?= $producto['stock'] ?> unidades)</p>

            <?php if (isLoggedIn()): ?>
                <form method="POST" action="<?= BASE_URL ?>/carrito-agregar.php" style="display:flex;gap:.75rem;align-items:center;flex-wrap:wrap;">
                    <input type="hidden" name="producto_id" value="<?= $producto['id'] ?>">
                    <label style="font-weight:600;">Talla:</label>
                    <select name="talla" required style="padding:.5rem .85rem;border:1.5px solid #ddd;border-radius:6px;font-size:.95rem;">
                        <option value="">Selecciona talla</option>
                        <?php foreach ($tallas as $t): ?>
                            <option value="<?= $t['talla'] ?>"><?= $t['talla'] ?> (<?= $t['stock'] ?> uds)</option>
                        <?php endforeach; ?>
                    </select>
                    <label style="font-weight:600;">Cantidad:</label>
                    <input class="qty-input" type="number" name="cantidad" value="1" min="1" max="<?= $producto['stock'] ?>">
                    <button class="btn btn--primary" type="submit">🛒 Añadir al carrito</button>
                </form>
            <?php else: ?>
                <p><a class="btn btn--primary" href="<?= BASE_URL ?>/login.php">Inicia sesión para comprar</a></p>
            <?php endif; ?>
        <?php else: ?>
            <p style="color:#dc3545;font-weight:600;">✖ Sin stock</p>
        <?php endif; ?>
    </div>
</div>

<?php require SRC_PATH . '/views/layout/footer.php'; ?>