<?php
require_once __DIR__ . '/../src/config/app.php';
require_once SRC_PATH . '/config/pedido.php';

requireLogin();

$id     = (int)($_GET['id'] ?? 0);
$pedido = Pedido::getById($id);

if (!$pedido || (int)$pedido['usuario_id'] !== (int)$_SESSION['usuario_id'] && userRol() !== 'admin') {
    flash('error', 'Pedido no encontrado.');
    redirect('mis-pedidos.php');
}

$items     = Pedido::getItems($id);
$pageTitle = 'Pedido #' . $id . ' – EliteFutbolStore';
require SRC_PATH . '/views/layout/header.php';
?>

<a class="btn btn--secondary btn--sm" href="<?= BASE_URL ?>/mis-pedidos.php" style="margin-bottom:1.5rem;display:inline-block;">← Volver</a>

<h1 style="margin-bottom:.5rem;">Pedido #<?= $pedido['id'] ?></h1>
<p style="color:#888;margin-bottom:1.5rem;">
    <?= date('d/m/Y H:i', strtotime($pedido['created_at'])) ?> ·
    <span class="estado estado--<?= $pedido['estado'] ?>"><?= $pedido['estado'] ?></span>
</p>
<p style="margin-bottom:1.5rem;"><strong>Dirección:</strong> <?= htmlspecialchars($pedido['direccion']) ?></p>

<table class="cart-table">
    <thead>
        <tr><th>Producto</th><th>Talla</th><th>Precio unit.</th><th>Cantidad</th><th>Subtotal</th></tr>
    </thead>
    <tbody>
        <?php foreach ($items as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['producto_nombre']) ?></td>
            <td><?= htmlspecialchars($item['talla'] ?? '—') ?></td>
            <td><?= number_format($item['precio_unitario'], 2) ?> €</td>
            <td><?= $item['cantidad'] ?></td>
            <td><?= number_format($item['precio_unitario'] * $item['cantidad'], 2) ?> €</td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p class="cart-total">Total: <span><?= number_format($pedido['total'], 2) ?> €</span></p>

<?php require SRC_PATH . '/views/layout/footer.php'; ?>