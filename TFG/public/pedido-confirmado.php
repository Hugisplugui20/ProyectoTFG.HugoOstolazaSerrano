<?php
require_once __DIR__ . '/../src/config/app.php';
require_once SRC_PATH . '/config/pedido.php';

requireLogin();

$id     = (int)($_GET['id'] ?? 0);
$pedido = Pedido::getById($id);

if (!$pedido || (int)$pedido['usuario_id'] !== (int)$_SESSION['usuario_id']) {
    redirect('index.php');
}

$pageTitle = '¡Pedido confirmado! – EliteFutbolStore';
require SRC_PATH . '/views/layout/header.php';
?>

<div style="text-align:center;padding:4rem 2rem;">
    <div style="font-size:5rem;">✅</div>
    <h1 style="font-size:2.5rem;margin:1rem 0;color:#28a745;">¡Gracias por tu compra!</h1>
    <p style="font-size:1.1rem;color:#666;margin-bottom:.5rem;">Tu pedido <strong>#<?= $pedido['id'] ?></strong> ha sido confirmado.</p>
    <p style="color:#666;margin-bottom:2rem;">Total: <strong style="color:#e94560;"><?= number_format($pedido['total'], 2) ?> €</strong></p>
    <p style="color:#666;margin-bottom:2rem;">Te enviaremos tu pedido a: <strong><?= htmlspecialchars($pedido['direccion']) ?></strong></p>
    <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
        <a href="<?= BASE_URL ?>/pedido-detalle.php?id=<?= $pedido['id'] ?>" class="btn btn--secondary">Ver detalle del pedido</a>
        <a href="<?= BASE_URL ?>/productos.php" class="btn btn--primary">Seguir comprando</a>
    </div>
</div>

<?php require SRC_PATH . '/views/layout/footer.php'; ?>