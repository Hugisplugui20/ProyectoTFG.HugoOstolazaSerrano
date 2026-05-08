<?php
// src/controllers/AdminController.php

require_once SRC_PATH . '/models/Producto.php';
require_once SRC_PATH . '/models/Usuario.php';
require_once SRC_PATH . '/models/Pedido.php';
require_once SRC_PATH . '/models/Categoria.php';

class AdminController {

    public static function dashboard(): void {
        requireAdmin();
        $stats = [
            'productos' => Producto::count(),
            'usuarios'  => Usuario::count(),
            'pedidos'   => Pedido::count(),
            'ventas'    => Pedido::totalVentas(),
        ];
        $pedidos_recientes = array_slice(Pedido::getAll(), 0, 5);
        require VIEWS_PATH . '/admin/dashboard.php';
    }

    // ---- PRODUCTOS ----
    public static function productos(): void {
        requireAdmin();
        $productos   = Producto::getAll();
        $categorias  = Categoria::getAll();
        require VIEWS_PATH . '/admin/productos.php';
    }

    public static function guardarProducto(): void {
        requireAdmin();
        $id   = (int)($_POST['id'] ?? 0);
        $data = [
            'nombre'       => sanitize($_POST['nombre'] ?? ''),
            'descripcion'  => sanitize($_POST['descripcion'] ?? ''),
            'precio'       => (float)($_POST['precio'] ?? 0),
            'stock'        => (int)($_POST['stock'] ?? 0),
            'categoria_id' => (int)($_POST['categoria_id'] ?? 0),
            'imagen'       => sanitize($_POST['imagen'] ?? 'default.jpg'),
            'destacado'    => isset($_POST['destacado']) ? 1 : 0,
        ];

        if ($id > 0) {
            Producto::update($id, $data);
            flash('success', 'Producto actualizado correctamente.');
        } else {
            Producto::create($data);
            flash('success', 'Producto creado correctamente.');
        }
        redirect('admin/productos.php');
    }

    public static function eliminarProducto(): void {
        requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        Producto::delete($id);
        flash('success', 'Producto eliminado.');
        redirect('admin/productos.php');
    }

    // ---- USUARIOS ----
    public static function usuarios(): void {
        requireAdmin();
        $usuarios = Usuario::getAll();
        require VIEWS_PATH . '/admin/usuarios.php';
    }

    public static function eliminarUsuario(): void {
        requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        Usuario::delete($id);
        flash('success', 'Usuario eliminado.');
        redirect('admin/usuarios.php');
    }

    // ---- PEDIDOS ----
    public static function pedidos(): void {
        requireAdmin();
        $pedidos = Pedido::getAll();
        require VIEWS_PATH . '/admin/pedidos.php';
    }

    public static function verPedido(): void {
        requireAdmin();
        $id     = (int)($_GET['id'] ?? 0);
        $pedido = Pedido::getById($id);
        $items  = Pedido::getItems($id);
        require VIEWS_PATH . '/admin/pedido_detalle.php';
    }

    public static function actualizarEstadoPedido(): void {
        requireAdmin();
        $id     = (int)($_POST['id'] ?? 0);
        $estado = sanitize($_POST['estado'] ?? '');
        Pedido::updateEstado($id, $estado);
        flash('success', 'Estado del pedido actualizado.');
        redirect('admin/pedidos.php');
    }
}