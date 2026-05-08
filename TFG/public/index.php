<?php
require_once __DIR__ . '/../src/config/app.php';
require_once SRC_PATH . '/config/producto.php';

$destacados = Producto::getDestacados();
$pageTitle  = 'Inicio – EliteFutbolStore';
require SRC_PATH . '/views/layout/header.php';
?>

<!-- HERO -->
<section style="
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #e94560 100%);
    color: #fff;
    padding: 5rem 2rem;
    text-align: center;
    border-radius: 12px;
    margin-bottom: 3rem;
">
    <h1 style="font-size:2.8rem;margin-bottom:1rem;">⚽ Bienvenido a EliteFutbolStore</h1>
    <p style="font-size:1.2rem;margin-bottom:2rem;opacity:.9;">
        Las mejores camisetas de fútbol al mejor precio. Equipaciones oficiales y retro.
    </p>
    <a href="<?= BASE_URL ?>/productos.php" class="btn btn--primary" style="font-size:1.1rem;padding:.85rem 2.5rem;">
        Ver tienda
    </a>
</section>

<!-- CARACTERÍSTICAS -->
<section style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1.5rem;margin-bottom:3rem;">
    <div style="text-align:center;padding:2rem;background:#f9f9f9;border-radius:10px;">
        <div style="font-size:2.5rem;">🚚</div>
        <h3 style="margin:.8rem 0 .4rem;">Envío rápido</h3>
        <p style="color:#666;font-size:.9rem;">Entrega en 24-48h en toda España</p>
    </div>
    <div style="text-align:center;padding:2rem;background:#f9f9f9;border-radius:10px;">
        <div style="font-size:2.5rem;">✅</div>
        <h3 style="margin:.8rem 0 .4rem;">Producto oficial</h3>
        <p style="color:#666;font-size:.9rem;">Equipaciones 100% originales y licenciadas</p>
    </div>
    <div style="text-align:center;padding:2rem;background:#f9f9f9;border-radius:10px;">
        <div style="font-size:2.5rem;">🔄</div>
        <h3 style="margin:.8rem 0 .4rem;">Devoluciones</h3>
        <p style="color:#666;font-size:.9rem;">30 días para cambios y devoluciones</p>
    </div>
    <div style="text-align:center;padding:2rem;background:#f9f9f9;border-radius:10px;">
        <div style="font-size:2.5rem;">🔒</div>
        <h3 style="margin:.8rem 0 .4rem;">Pago seguro</h3>
        <p style="color:#666;font-size:.9rem;">Transacciones protegidas y cifradas</p>
    </div>
</section>

<!-- PRODUCTOS DESTACADOS -->
<section style="margin-bottom:3rem;">
    <h2 style="font-size:1.8rem;margin-bottom:1.5rem;border-left:4px solid #e94560;padding-left:1rem;">
        🔥 Productos destacados
    </h2>

    <?php if (empty($destacados)): ?>
        <p style="color:#666;">No hay productos destacados aún. <a href="<?= BASE_URL ?>/productos.php" style="color:#e94560;">Ver todos los productos</a></p>
    <?php else: ?>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:1.5rem;">
            <?php foreach ($destacados as $p): ?>
            <div style="border:1px solid #eee;border-radius:10px;overflow:hidden;transition:box-shadow .2s;"
                 onmouseover="this.style.boxShadow='0 4px 20px rgba(0,0,0,.12)'"
                 onmouseout="this.style.boxShadow='none'">
                <?php if ($p['imagen']): ?>
                    <img src="<?= BASE_URL ?>/<?= htmlspecialchars($p['imagen']) ?>"
                         alt="<?= htmlspecialchars($p['nombre']) ?>"
                         style="width:100%;height:200px;object-fit:cover;">
                <?php else: ?>
                    <div style="width:100%;height:200px;background:#f0f0f0;display:flex;align-items:center;justify-content:center;font-size:3rem;">⚽</div>
                <?php endif; ?>
                <div style="padding:1rem;">
                    <h3 style="font-size:1rem;margin-bottom:.4rem;"><?= htmlspecialchars($p['nombre']) ?></h3>
                    <p style="color:#e94560;font-weight:bold;font-size:1.1rem;margin-bottom:.8rem;">
                        <?= number_format($p['precio'], 2) ?> €
                    </p>
                    <a href="<?= BASE_URL ?>/producto.php?id=<?= $p['id'] ?>"
                       class="btn btn--secondary btn--sm" style="width:100%;text-align:center;">
                        Ver producto
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div style="text-align:center;margin-top:2rem;">
        <a href="<?= BASE_URL ?>/productos.php" class="btn btn--primary">Ver todos los productos →</a>
    </div>
</section>

<!-- BANNER INFERIOR -->
<section style="
    background: #1a1a2e;
    color: #fff;
    padding: 3rem 2rem;
    text-align: center;
    border-radius: 12px;
    margin-bottom: 2rem;
">
    <h2 style="font-size:1.8rem;margin-bottom:.8rem;">¿Eres nuevo aquí?</h2>
    <p style="opacity:.85;margin-bottom:1.5rem;">Regístrate y empieza a comprar las mejores equipaciones de fútbol.</p>
    <a href="<?= BASE_URL ?>/register.php" class="btn btn--primary" style="margin-right:1rem;">Crear cuenta</a>
    <a href="<?= BASE_URL ?>/productos.php" class="btn btn--secondary">Ver productos</a>
</section>

<?php require SRC_PATH . '/views/layout/footer.php'; ?>