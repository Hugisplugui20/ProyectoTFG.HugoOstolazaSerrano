<?php
require_once __DIR__ . '/../../src/config/app.php';
require_once SRC_PATH . '/config/producto.php';
require_once SRC_PATH . '/config/pedido.php';
require_once SRC_PATH . '/config/usuario.php';

requireAdmin();

$pageTitle      = 'Dashboard – EliteFutbolStore Admin';
$totalProductos = Producto::count();
$totalPedidos   = Pedido::count();
$totalUsuarios  = Usuario::count();
$totalVentas    = Pedido::totalVentas();
$ultPedidos     = Pedido::getAll();
$ultPedidos     = array_slice($ultPedidos, 0, 5);

require SRC_PATH . '/views/layout/header.php';
?>

<div style="display:grid;grid-template-columns:220px 1fr;gap:2rem;align-items:start;">

    <?php require __DIR__ . '/sidebar.php'; ?>

    <main>
        <h1 style="margin-bottom:1.5rem;">📊 Dashboard</h1>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1.2rem;margin-bottom:2rem;">
            <div style="background:#1a1a2e;color:#fff;border-radius:10px;padding:1.5rem;text-align:center;">
                <div style="font-size:2rem;">👕</div>
                <div style="font-size:2rem;font-weight:bold;margin:.4rem 0;"><?= $totalProductos ?></div>
                <div style="opacity:.7;font-size:.9rem;">Productos</div>
            </div>
            <div style="background:#e94560;color:#fff;border-radius:10px;padding:1.5rem;text-align:center;">
                <div style="font-size:2rem;">📦</div>
                <div style="font-size:2rem;font-weight:bold;margin:.4rem 0;"><?= $totalPedidos ?></div>
                <div style="opacity:.7;font-size:.9rem;">Pedidos</div>
            </div>
            <div style="background:#16213e;color:#fff;border-radius:10px;padding:1.5rem;text-align:center;">
                <div style="font-size:2rem;">👤</div>
                <div style="font-size:2rem;font-weight:bold;margin:.4rem 0;"><?= $totalUsuarios ?></div>
                <div style="opacity:.7;font-size:.9rem;">Usuarios</div>
            </div>
            <div style="background:#28a745;color:#fff;border-radius:10px;padding:1.5rem;text-align:center;">
                <div style="font-size:2rem;">💶</div>
                <div style="font-size:2rem;font-weight:bold;margin:.4rem 0;"><?= number_format($totalVentas, 2) ?> €</div>
                <div style="opacity:.7;font-size:.9rem;">Total ventas</div>
            </div>
        </div>

        <h2 style="margin-bottom:1rem;border-left:4px solid #e94560;padding-left:1rem;">🕐 Últimos pedidos</h2>
        <?php if (empty($ultPedidos)): ?>
            <p>No hay pedidos aún.</p>
        <?php else: ?>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Usuario</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ultPedidos as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><?= htmlspecialchars($p['usuario_nombre']) ?></td>
                        <td><?= number_format($p['total'], 2) ?> €</td>
                        <td><span class="estado estado--<?= $p['estado'] ?>"><?= $p['estado'] ?></span></td>
                        <td><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></td>
                        <td><a class="btn btn--secondary btn--sm" href="<?= BASE_URL ?>/admin/pedido-detalles.php?id=<?= $p['id'] ?>">Ver</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div style="margin-top:1rem;">
                <a href="<?= BASE_URL ?>/admin/pedidos.php" class="btn btn--primary">Ver todos los pedidos →</a>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php require SRC_PATH . '/views/layout/footer.php'; ?>