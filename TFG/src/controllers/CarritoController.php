<?php
class CarritoController {

public static function agregar() {
    $productoId = (int)$_POST['producto_id'];
    $cantidad   = (int)($_POST['cantidad'] ?? 1);
    $talla      = sanitize($_POST['talla'] ?? '');

    if (empty($talla)) {
        flash('error', 'Debes seleccionar una talla.');
        redirect('producto.php?id=' . $productoId);
    }

    // Verificar stock por talla
    $db   = getDB();
    $stmt = $db->prepare("SELECT stock FROM producto_tallas WHERE producto_id = ? AND talla = ?");
    $stmt->execute([$productoId, $talla]);
    $tallaData = $stmt->fetch();

    if (!$tallaData || $tallaData['stock'] < $cantidad) {
        flash('error', 'No hay suficiente stock para la talla seleccionada.');
        redirect('producto.php?id=' . $productoId);
    }

    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }

    $key = $productoId . '_' . $talla;

    if (isset($_SESSION['carrito'][$key])) {
        $_SESSION['carrito'][$key]['cantidad'] += $cantidad;
    } else {
        $_SESSION['carrito'][$key] = [
            'producto_id' => $productoId,
            'cantidad'    => $cantidad,
            'talla'       => $talla
        ];
    }

    flash('success', 'Producto añadido al carrito.');
    redirect('carrito.php');
}

    public static function eliminar() {
        $productoId = (int)$_POST['producto_id'];

        if (isset($_SESSION['carrito'][$productoId])) {
            unset($_SESSION['carrito'][$productoId]);
        }

        redirect('carrito.php');
    }

    public static function vaciar() {
        $_SESSION['carrito'] = [];
        redirect('carrito.php');
    }

    public static function actualizar() {
        $productoId = (int)$_POST['producto_id'];
        $cantidad   = (int)$_POST['cantidad'];

        if ($cantidad <= 0) {
            unset($_SESSION['carrito'][$productoId]);
        } else {
            $_SESSION['carrito'][$productoId] = $cantidad;
        }

        redirect('carrito.php');
    }

public static function confirmar() {
    requireLogin();

    if (empty($_SESSION['carrito'])) {
        redirect('carrito.php');
    }

    $usuarioId = (int)$_SESSION['usuario_id'];
    $carrito   = $_SESSION['carrito'];
    $total     = 0;
    $lineas    = [];

    foreach ($carrito as $key => $item) {
        if (!is_array($item)) continue;
        $producto = Producto::getById((int)$item['producto_id']);
        if (!$producto) continue;

        $subtotal = $producto['precio'] * $item['cantidad'];
        $total   += $subtotal;
        $lineas[] = [
            'producto_id' => $item['producto_id'],
            'cantidad'    => $item['cantidad'],
            'precio'      => $producto['precio']
        ];
    }

    $direccion = $_POST['direccion'] ?? 'Sin dirección';
    $pedidoId  = Pedido::create($usuarioId, $total, $direccion);

    if ($pedidoId) {
        foreach ($lineas as $linea) {
            Pedido::addItem($pedidoId, $linea['producto_id'], $linea['cantidad'], $linea['precio']);
        }
        $_SESSION['carrito'] = [];
redirect('pedido-confirmado.php?id=' . $pedidoId);    } else {
        redirect('carrito.php');
    }
}
}