<?php
$links = [
    'index.php'    => '📊 Dashboard',
    'productos.php'=> '👕 Productos',
    'usuarios.php' => '👤 Usuarios',
    'pedidos.php'  => '📦 Pedidos',
];
$current = basename($_SERVER['PHP_SELF']);
?>
<nav style="background:#1a1a2e;border-radius:10px;padding:1.5rem 1rem;align-self:start;">
    <?php foreach ($links as $href => $label): ?>
        <a href="<?= BASE_URL ?>/admin/<?= $href ?>"
           style="display:block;color:<?= $current===$href?'#fff':'#bbb' ?>;
                  background:<?= $current===$href?'#e94560':'transparent' ?>;
                  padding:.6rem .85rem;border-radius:6px;margin-bottom:.3rem;font-size:.95rem;">
            <?= $label ?>
        </a>
    <?php endforeach; ?>
    <hr style="border-color:#333;margin:1rem 0;">
    <a href="<?= BASE_URL ?>/index.php" style="display:block;color:#bbb;padding:.5rem .85rem;font-size:.9rem;">← Ir a la tienda</a>
</nav>