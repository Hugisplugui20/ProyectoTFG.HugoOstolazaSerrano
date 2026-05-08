<?php
define('ROOT_PATH', dirname(__DIR__));
define('SRC_PATH',  ROOT_PATH . '/src');
require_once SRC_PATH . '/config/app.php';
require_once SRC_PATH . '/config/producto.php';
require_once SRC_PATH . '/config/pedido.php';
require_once SRC_PATH . '/controllers/carritocontroller.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('carrito.php');
CarritoController::confirmar();