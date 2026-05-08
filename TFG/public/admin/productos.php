<?php
require_once __DIR__ . '/../../src/config/app.php';
require_once SRC_PATH . '/config/producto.php';
require_once SRC_PATH . '/config/categoria.php';

requireAdmin();

$productos  = Producto::getAll();
$categorias = Categoria::getAll();
$pageTitle  = 'Productos – Admin';
require SRC_PATH . '/views/layout/header.php';
?>

<div style="display:grid;grid-template-columns:220px 1fr;gap:2rem;">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div>
        <div class="page-header">
            <h1>Productos</h1>
            <button class="btn btn--primary" onclick="document.getElementById('modal-producto').style.display='flex'">+ Nuevo producto</button>
        </div>

        <table class="admin-table">
            <thead>
                <tr><th>#</th><th>Imagen</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Dest.</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td>
                        <?php if (!empty($p['imagen'])): ?>
                            <img src="<?= BASE_URL ?>/<?= htmlspecialchars($p['imagen']) ?>" style="width:50px;height:50px;object-fit:cover;border-radius:4px;">
                        <?php else: ?>
                            👕
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($p['nombre']) ?></td>
                    <td><?= htmlspecialchars($p['categoria_nombre'] ?? '—') ?></td>
                    <td><?= number_format($p['precio'], 2) ?> €</td>
                    <td><?= $p['stock'] ?></td>
                    <td><?= $p['destacado'] ? '⭐' : '—' ?></td>
                    <td style="display:flex;gap:.4rem;">
                        <button class="btn btn--secondary btn--sm"
                            onclick='editarProducto(<?= json_encode($p) ?>)'>Editar</button>
                        <form method="POST" action="<?= BASE_URL ?>/admin/productos-eliminar.php"
                              onsubmit="return confirm('¿Eliminar producto?')">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <button class="btn btn--danger btn--sm" type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal crear/editar producto -->
<div id="modal-producto" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);
     z-index:200;align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:12px;padding:2rem;width:100%;max-width:520px;max-height:90vh;overflow-y:auto;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
            <h2 id="modal-title">Nuevo producto</h2>
            <button onclick="cerrarModal()" style="background:none;border:none;font-size:1.4rem;cursor:pointer;">✕</button>
        </div>
        <form method="POST" action="<?= BASE_URL ?>/admin/productos-guardar.php">
            <input type="hidden" id="f-id" name="id" value="0">
            <div class="form-group">
                <label>Nombre</label>
                <input type="text" id="f-nombre" name="nombre" required>
            </div>
            <div class="form-group">
                <label>Descripción</label>
                <textarea id="f-descripcion" name="descripcion" rows="3"
                          style="width:100%;padding:.6rem .85rem;border:1.5px solid #ddd;border-radius:6px;"></textarea>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                <div class="form-group">
                    <label>Precio (€)</label>
                    <input type="number" id="f-precio" name="precio" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label>Stock</label>
                    <input type="number" id="f-stock" name="stock" min="0" required>
                </div>
            </div>
            <div class="form-group">
                <label>Categoría</label>
                <select id="f-categoria" name="categoria_id">
                    <option value="0">Sin categoría</option>
                    <?php foreach ($categorias as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Imagen (nombre de archivo)</label>
                <input type="text" id="f-imagen" name="imagen" placeholder="img/productos/camiseta.jpg">
            </div>
            <div class="form-group" style="display:flex;align-items:center;gap:.5rem;">
                <input type="checkbox" id="f-destacado" name="destacado" value="1" style="width:auto;">
                <label for="f-destacado" style="margin:0;">Producto destacado</label>
            </div>
            <button class="btn btn--primary" type="submit" style="width:100%;margin-top:.5rem;">Guardar</button>
        </form>
    </div>
</div>

<script>
function cerrarModal() {
    document.getElementById('modal-producto').style.display = 'none';
}
function editarProducto(p) {
    document.getElementById('modal-title').textContent = 'Editar producto';
    document.getElementById('f-id').value          = p.id;
    document.getElementById('f-nombre').value      = p.nombre;
    document.getElementById('f-descripcion').value = p.descripcion;
    document.getElementById('f-precio').value      = p.precio;
    document.getElementById('f-stock').value       = p.stock;
    document.getElementById('f-categoria').value   = p.categoria_id;
    document.getElementById('f-imagen').value      = p.imagen;
    document.getElementById('f-destacado').checked = p.destacado == 1;
    document.getElementById('modal-producto').style.display = 'flex';
}
</script>

<?php require SRC_PATH . '/views/layout/footer.php'; ?>