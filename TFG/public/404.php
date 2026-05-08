<?php
require_once __DIR__ . '/../src/config/app.php';
$pageTitle = '404 – Página no encontrada';
http_response_code(404);
require SRC_PATH . '/views/layout/header.php';
?>

<div style="text-align:center;padding:5rem 2rem;">
    <div style="font-size:6rem;">⚽</div>
    <h1 style="font-size:3rem;margin:1rem 0;">404</h1>
    <p style="font-size:1.2rem;color:#666;margin-bottom:2rem;">Página no encontrada</p>
    <a href="<?= BASE_URL ?>/index.php" class="btn btn--primary">Volver al inicio</a>
</div>

<?php require SRC_PATH . '/views/layout/footer.php'; ?>