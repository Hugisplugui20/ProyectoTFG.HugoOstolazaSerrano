<?php
define('ROOT_PATH', dirname(__DIR__, 2));
define('SRC_PATH',  ROOT_PATH . '/src');
require_once SRC_PATH . '/config/app.php';
require_once SRC_PATH . '/config/usuario.php';

requireAdmin();
$usuarios  = Usuario::getAll();
$pageTitle = 'Usuarios – Admin';
require SRC_PATH . '/views/layout/header.php';
?>

<div style="display:grid;grid-template-columns:220px 1fr;gap:2rem;">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div>
        <h1 style="margin-bottom:1.5rem;">Usuarios</h1>
        <table class="admin-table">
            <thead>
                <tr><th>#</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Fecha</th><th>Acción</th></tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td><?= htmlspecialchars($u['nombre']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= $u['rol'] ?></td>
                    <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                    <td>
                        <?php if ((int)$u['id'] !== (int)$_SESSION['usuario_id']): ?>
                        <form method="POST" action="<?= BASE_URL ?>/admin/usuario-eliminar.php"
                              onsubmit="return confirm('¿Eliminar usuario?')">
                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                            <button class="btn btn--danger btn--sm" type="submit">Eliminar</button>
                        </form>
                        <?php else: ?>
                            <span style="color:#888;font-size:.85rem;">Tú</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require SRC_PATH . '/views/layout/footer.php'; ?>