<?php
require_once __DIR__ . '/../src/config/app.php';
require_once SRC_PATH . '/config/producto.php';
require_once SRC_PATH . '/config/pedido.php';

requireLogin();

$carrito = $_SESSION['carrito'] ?? [];
$items   = [];
$total   = 0;

foreach ($carrito as $key => $item) {
    if (!is_array($item)) continue;
    $p = Producto::getById((int)$item['producto_id']);
    if ($p) {
        $sub     = $p['precio'] * $item['cantidad'];
        $total  += $sub;
        $items[] = array_merge($p, [
            'cantidad' => $item['cantidad'],
            'subtotal' => $sub,
            'talla'    => $item['talla'] ?? '',
            'key'      => $key
        ]);
    }
}

$pageTitle = 'Carrito – EliteFutbolStore';
require SRC_PATH . '/views/layout/header.php';
?>

<h1 style="margin-bottom:1.5rem;">🛒 Tu carrito</h1>

<?php if (empty($items)): ?>
    <p>Tu carrito está vacío. <a href="<?= BASE_URL ?>/productos.php" style="color:#e94560;">Ver productos</a></p>
<?php else: ?>

    <table class="cart-table">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Talla</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['nombre']) ?></td>
                <td><?= htmlspecialchars($item['talla']) ?></td>
                <td><?= number_format($item['precio'], 2) ?> €</td>
                <td>
                    <form method="POST" action="<?= BASE_URL ?>/carrito-actualizar.php" style="display:inline;">
                        <input type="hidden" name="key" value="<?= $item['key'] ?>">
                        <input class="qty-input" type="number" name="cantidad"
                               value="<?= $item['cantidad'] ?>" min="0" max="<?= $item['stock'] ?>">
                        <button class="btn btn--secondary btn--sm" type="submit">↺</button>
                    </form>
                </td>
                <td><?= number_format($item['subtotal'], 2) ?> €</td>
                <td>
                    <form method="POST" action="<?= BASE_URL ?>/carrito-eliminar.php">
                        <input type="hidden" name="key" value="<?= $item['key'] ?>">
                        <button class="btn btn--danger btn--sm" type="submit">✕</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p class="cart-total">Total: <span><?= number_format($total, 2) ?> €</span></p>

    <hr style="margin:1.5rem 0;">
    <h2 style="margin-bottom:1rem;">Finalizar pedido</h2>
    <form method="POST" action="<?= BASE_URL ?>/carrito-confirmar.php" style="max-width:480px;">
        <div class="form-group">
            <label for="direccion">Dirección de envío</label>
            <textarea id="direccion" name="direccion" rows="3" required
                      placeholder="Calle, número, ciudad, código postal…"
                      style="width:100%;padding:.6rem .85rem;border:1.5px solid #ddd;border-radius:6px;font-size:.95rem;"></textarea>
        </div>
        <div style="display:flex;gap:1rem;flex-wrap:wrap;">
            <button class="btn btn--primary" type="submit">✔ Confirmar pedido</button>
            <a class="btn btn--danger" href="<?= BASE_URL ?>/carrito-vaciar.php">🗑 Vaciar carrito</a>
        </div>
    </form>

<?php endif; ?>

<?php require SRC_PATH . '/views/layout/footer.php'; ?>