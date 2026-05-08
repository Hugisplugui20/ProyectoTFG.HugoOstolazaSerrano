<?php
require_once __DIR__ . '/../src/config/app.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('carrito.php');

$key = $_POST['key'] ?? '';
if ($key && isset($_SESSION['carrito'][$key])) {
    unset($_SESSION['carrito'][$key]);
}

redirect('carrito.php');