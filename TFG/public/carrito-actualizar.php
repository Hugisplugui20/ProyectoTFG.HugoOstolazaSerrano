<?php
require_once __DIR__ . '/../src/config/app.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('carrito.php');

$key      = $_POST['key'] ?? '';
$cantidad = (int)$_POST['cantidad'];

if ($key && isset($_SESSION['carrito'][$key])) {
    if ($cantidad <= 0) {
        unset($_SESSION['carrito'][$key]);
    } else {
        $_SESSION['carrito'][$key]['cantidad'] = $cantidad;
    }
}

redirect('carrito.php');