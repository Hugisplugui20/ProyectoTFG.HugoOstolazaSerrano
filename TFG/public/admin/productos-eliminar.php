<?php
define('ROOT_PATH', dirname(__DIR__, 2));
define('SRC_PATH',  ROOT_PATH . '/src');
require_once SRC_PATH . '/config/app.php';
require_once SRC_PATH . '/config/producto.php';

requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin/productos.php');

$id = (int)($_POST['id'] ?? 0);
Producto::delete($id);
flash('success', 'Producto eliminado.');
redirect('admin/productos.php');