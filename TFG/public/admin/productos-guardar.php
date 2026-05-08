<?php
require_once __DIR__ . '/../../src/config/app.php';
require_once SRC_PATH . '/config/producto.php';

requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin/productos.php');

$id   = (int)($_POST['id'] ?? 0);
$data = [
    'nombre'       => sanitize($_POST['nombre'] ?? ''),
    'descripcion'  => sanitize($_POST['descripcion'] ?? ''),
    'precio'       => (float)($_POST['precio'] ?? 0),
    'stock'        => (int)($_POST['stock'] ?? 0),
    'categoria_id' => (int)($_POST['categoria_id'] ?? 0) ?: null,
    'imagen'       => sanitize($_POST['imagen'] ?? 'default.jpg'),
    'destacado'    => isset($_POST['destacado']) ? 1 : 0,
];

if ($id > 0) {
    Producto::update($id, $data);
    flash('success', 'Producto actualizado.');
} else {
    Producto::create($data);
    flash('success', 'Producto creado.');
}
redirect('admin/productos.php');