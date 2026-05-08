<?php
require_once __DIR__ . '/../src/config/app.php';
require_once SRC_PATH . '/config/producto.php';
require_once SRC_PATH . '/controllers/CarritoController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('productos.php');
CarritoController::agregar();