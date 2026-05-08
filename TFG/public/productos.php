<?php
require_once __DIR__ . '/../src/config/app.php';
require_once SRC_PATH . '/config/producto.php';
require_once SRC_PATH . '/config/categoria.php';

$categoriaId = (int)($_GET['categoria'] ?? 0);
$busqueda    = sanitize($_GET['q'] ?? '');
$precioMin   = (float)($_GET['precio_min'] ?? 0);
$precioMax   = (float)($_GET['precio_max'] ?? 9999);
$orden       = $_GET['orden'] ?? '';

if ($busqueda !== '') {
    $productos = Producto::buscar($busqueda);
} elseif ($categoriaId > 0) {
    $productos = Producto::getByCategoria($categoriaId);
} else {
    $productos = Producto::getAll();
}

// Filtrar por precio
$productos = array_values(array_filter($productos, function($p) use ($precioMin, $precioMax) {
    return $p['precio'] >= $precioMin && $p['precio'] <= $precioMax;
}));

// Ordenar
if (!empty($orden)) {
    usort($productos, function($a, $b) use ($orden) {
        if ($orden === 'precio_asc')  return (float)$a['precio'] <=> (float)$b['precio'];
        if ($orden === 'precio_desc') return (float)$b['precio'] <=> (float)$a['precio'];
        if ($orden === 'nombre')      return strcmp(mb_strtolower($a['nombre'], 'UTF-8'), mb_strtolower($b['nombre'], 'UTF-8'));
        return 0;
    });
}

$categorias = Categoria::getAll();
$pageTitle  = 'Tienda – EliteFutbolStore';
require SRC_PATH . '/views/layout/header.php';

// Construir parámetros actuales para conservarlos en los botones de categoría
$params = http_build_query(array_filter([
    'q'          => $busqueda,
    'precio_min' => $precioMin > 0 ? $precioMin : '',
    'precio_max' => $precioMax < 9999 ? $precioMax : '',
    'orden'      => $orden,
]));
?>

<div class="page-header">
    <h1>Tienda</h1>
    <form method="GET" style="display:flex;gap:.5rem;flex-wrap:wrap;align-items:center;">
        <input type="hidden" name="categoria" value="<?= $categoriaId ?>">
        <input type="text" name="q" placeholder="Buscar camiseta…"
               value="<?= htmlspecialchars($busqueda) ?>"
               style="padding:.5rem .85rem;border:1.5px solid #ddd;border-radius:6px;font-size:.95rem;">
        <input type="number" name="precio_min" placeholder="Precio min €"
               value="<?= $precioMin > 0 ? $precioMin : '' ?>"
               style="padding:.5rem .85rem;border:1.5px solid #ddd;border-radius:6px;font-size:.95rem;width:130px;">
        <input type="number" name="precio_max" placeholder="Precio max €"
               value="<?= $precioMax < 9999 ? $precioMax : '' ?>"
               style="padding:.5rem .85rem;border:1.5px solid #ddd;border-radius:6px;font-size:.95rem;width:130px;">
        <select name="orden" style="padding:.5rem .85rem;border:1.5px solid #ddd;border-radius:6px;font-size:.95rem;">
            <option value="">Ordenar por…</option>
            <option value="precio_asc"  <?= $orden==='precio_asc' ?'selected':'' ?>>Precio: menor a mayor</option>
            <option value="precio_desc" <?= $orden==='precio_desc'?'selected':'' ?>>Precio: mayor a menor</option>
            <option value="nombre"      <?= $orden==='nombre'     ?'selected':'' ?>>Nombre A-Z</option>
        </select>
        <button class="btn btn--primary btn--sm" type="submit">Filtrar</button>
        <a class="btn btn--secondary btn--sm" href="<?= BASE_URL ?>/productos.php">Limpiar</a>
    </form>
</div>

<!-- Filtros por categoría -->
<div style="display:flex;gap:.75rem;flex-wrap:wrap;margin-bottom:1.5rem;">
    <a class="btn btn--sm <?= $categoriaId === 0 ? 'btn--primary' : 'btn--secondary' ?>"
       href="<?= BASE_URL ?>/productos.php?<?= $params ?>">Todas</a>
    <?php foreach ($categorias as $c): ?>
        <a class="btn btn--sm <?= $categoriaId === (int)$c['id'] ? 'btn--primary' : 'btn--secondary' ?>"
           href="<?= BASE_URL ?>/productos.php?categoria=<?= $c['id'] ?>&<?= $params ?>">
            <?= htmlspecialchars($c['nombre']) ?>
        </a>
    <?php endforeach; ?>
</div>

<?php if (empty($productos)): ?>
    <p>No se encontraron productos.</p>
<?php else: ?>
    <div class="products-grid">
        <?php foreach ($productos as $p): ?>
            <div class="product-card">
                <?php if (!empty($p['imagen'])): ?>
                    <img class="product-card__img" src="<?= BASE_URL ?>/<?= htmlspecialchars($p['imagen']) ?>" alt="<?= htmlspecialchars($p['nombre']) ?>">
                <?php else: ?>
                    <div class="product-card__img-placeholder">👕</div>
                <?php endif; ?>
                <div class="product-card__body">
                    <p class="product-card__cat"><?= htmlspecialchars($p['categoria_nombre'] ?? '') ?></p>
                    <p class="product-card__name"><?= htmlspecialchars($p['nombre']) ?></p>
                    <p class="product-card__price"><?= number_format($p['precio'], 2) ?> €</p>
                    <p class="product-card__stock">
                        <?= $p['stock'] > 0
                            ? 'En stock (' . $p['stock'] . ')'
                            : '<span style="color:#dc3545">Sin stock</span>' ?>
                    </p>
                    <a class="btn btn--primary" href="<?= BASE_URL ?>/producto.php?id=<?= $p['id'] ?>">Ver producto</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require SRC_PATH . '/views/layout/footer.php'; ?>