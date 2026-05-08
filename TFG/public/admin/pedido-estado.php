<?php
require_once __DIR__ . '/../../src/config/app.php';
require_once SRC_PATH . '/config/pedido.php';

requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin/pedidos.php');

$id     = (int)($_POST['id'] ?? 0);
$estado = sanitize($_POST['estado'] ?? '');

$estados = ['pendiente', 'procesando', 'enviado', 'entregado', 'cancelado'];

if (!$id || !in_array($estado, $estados)) {
    flash('error', 'Datos incorrectos.');
    redirect('admin/pedidos.php');
}

Pedido::updateEstado($id, $estado);
flash('success', 'Estado del pedido #' . $id . ' actualizado.');
redirect('admin/pedidos.php');