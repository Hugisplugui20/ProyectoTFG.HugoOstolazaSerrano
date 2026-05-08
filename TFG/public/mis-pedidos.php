<?php
require_once __DIR__ . '/../src/config/app.php';
require_once SRC_PATH . '/config/pedido.php';

requireLogin();

$pedidos   = Pedido::getByUsuario((int)$_SESSION['usuario_id']);
$pageTitle = 'Mis pedidos – EliteFutbolStore';
require SRC_PATH . '/views/layout/header.php';
?>

<h1 style="margin-bottom:1.5rem;">📦 Mis pedidos</h1>

<?php if (empty($pedidos)): ?>
    <p>Aún no has hecho ningún pedido. <a href="<?= BASE_URL ?>/productos.php" style="color:#e94560;">Ver tienda</a></p>
<?php else: ?>
    <table class="cart-table">
        <thead>
            <tr>
                <th>#</th><th>Fecha</th><th>Total</th><th>Estado</th><th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pedidos as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></td>
                <td><?= number_format($p['total'], 2) ?> €</td>
                <td><span class="estado estado--<?= $p['estado'] ?>"><?= $p['estado'] ?></span></td>
                <td><a class="btn btn--secondary btn--sm" href="<?= BASE_URL ?>/pedido-detalle.php?id=<?= $p['id'] ?>">Ver detalle</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require SRC_PATH . '/views/layout/footer.php'; ?>