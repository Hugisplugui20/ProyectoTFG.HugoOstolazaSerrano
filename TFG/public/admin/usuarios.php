<?php
require_once __DIR__ . '/../../src/config/app.php';
require_once SRC_PATH . '/config/usuario.php';

requireAdmin();

$usuarios  = Usuario::getAll();
$pageTitle = 'Usuarios – Admin';
require SRC_PATH . '/views/layout/header.php';
?>

<div style="display:grid;grid-template-columns:220px 1fr;gap:2rem;">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div>
        <div class="page-header">
            <h1>Usuarios</h1>
        </div>

        <table class="admin-table">
            <thead>
                <tr><th>#</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Fecha</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td><?= htmlspecialchars($u['nombre']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td>
                        <span style="background:<?= $u['rol']==='admin'?'#e94560':'#1a1a2e' ?>;
                              color:#fff;padding:.2rem .6rem;border-radius:4px;font-size:.8rem;">
                            <?= $u['rol'] ?>
                        </span>
                    </td>
                    <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                    <td>
                        <form method="POST" action="<?= BASE_URL ?>/admin/usuario-eliminar.php"
                              onsubmit="return confirm('¿Eliminar usuario?')">
                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                            <button class="btn btn--danger btn--sm" type="submit"
                                <?= $u['id'] === $_SESSION['usuario_id'] ? 'disabled' : '' ?>>
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require SRC_PATH . '/views/layout/footer.php'; ?>