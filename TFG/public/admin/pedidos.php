<?php
require_once __DIR__ . '/../../src/config/app.php';
require_once SRC_PATH . '/config/pedido.php';

requireAdmin();
$pedidos   = Pedido::getAll();
$pageTitle = 'Pedidos – Admin';
require SRC_PATH . '/views/layout/header.php';
?>

<div style="display:grid;grid-template-columns:220px 1fr;gap:2rem;">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div>
        <h1 style="margin-bottom:1.5rem;">Pedidos</h1>
        <table class="admin-table">
            <thead>
                <tr><th>#</th><th>Cliente</th><th>Total</th><th>Estado</th><th>Fecha</th><th>Acción</th></tr>
            </thead>
            <tbody>
                <?php foreach ($pedidos as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= htmlspecialchars($p['usuario_nombre']) ?></td>
                    <td><?= number_format($p['total'], 2) ?> €</td>
                    <td>
                        <form method="POST" action="<?= BASE_URL ?>/admin/pedido-estado.php"
                              style="display:flex;gap:.4rem;align-items:center;">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <select name="estado" style="padding:.3rem .6rem;border:1.5px solid #ddd;border-radius:5px;font-size:.85rem;">
                                <?php foreach (['pendiente','procesando','enviado','entregado','cancelado'] as $e): ?>
                                    <option value="<?= $e ?>" <?= $p['estado']===$e?'selected':'' ?>><?= $e ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn btn--secondary btn--sm" type="submit">↺</button>
                        </form>
                    </td>
                    <td><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
                    <td><a class="btn btn--secondary btn--sm" href="<?= BASE_URL ?>/admin/pedido-detalles.php?id=<?= $p['id'] ?>">Ver</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require SRC_PATH . '/views/layout/footer.php'; ?>