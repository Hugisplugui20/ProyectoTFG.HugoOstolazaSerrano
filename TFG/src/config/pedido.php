<?php
// src/config/pedido.php  (modelo Pedido)

require_once SRC_PATH . '/config/database.php';

class Pedido {

    public static function create(int $usuarioId, float $total, string $direccion): int {
        $db   = getDB();
        $stmt = $db->prepare("INSERT INTO pedidos (usuario_id, total, direccion) VALUES (?, ?, ?)");
        $stmt->execute([$usuarioId, $total, $direccion]);
        return (int)$db->lastInsertId();
    }

    public static function addItem(int $pedidoId, int $productoId, int $cantidad, float $precio, string $talla = ''): void {
        $db   = getDB();
        $stmt = $db->prepare(
            "INSERT INTO pedido_items (pedido_id, producto_id, cantidad, precio_unitario, talla)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$pedidoId, $productoId, $cantidad, $precio, $talla]);
        $db->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?")->execute([$cantidad, $productoId]);
    }

    public static function getByUsuario(int $usuarioId): array {
        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY created_at DESC");
        $stmt->execute([$usuarioId]);
        return $stmt->fetchAll();
    }

    public static function getAll(): array {
        $db   = getDB();
        $stmt = $db->query(
            "SELECT p.*, u.nombre AS usuario_nombre, u.email AS usuario_email
               FROM pedidos p
               JOIN usuarios u ON p.usuario_id = u.id
              ORDER BY p.created_at DESC"
        );
        return $stmt->fetchAll();
    }

    public static function getById(int $id): ?array {
        $db   = getDB();
        $stmt = $db->prepare(
            "SELECT p.*, u.nombre AS usuario_nombre, u.email AS usuario_email
               FROM pedidos p
               JOIN usuarios u ON p.usuario_id = u.id
              WHERE p.id = ?"
        );
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public static function getItems(int $pedidoId): array {
        $db   = getDB();
        $stmt = $db->prepare(
            "SELECT pi.*, pr.nombre AS producto_nombre, pr.imagen
               FROM pedido_items pi
               JOIN productos pr ON pi.producto_id = pr.id
              WHERE pi.pedido_id = ?"
        );
        $stmt->execute([$pedidoId]);
        return $stmt->fetchAll();
    }

    public static function updateEstado(int $id, string $estado): bool {
        $db   = getDB();
        $stmt = $db->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
        return $stmt->execute([$estado, $id]);
    }

    public static function count(): int {
        $db = getDB();
        return (int)$db->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
    }

    public static function totalVentas(): float {
        $db = getDB();
        return (float)$db->query("SELECT COALESCE(SUM(total),0) FROM pedidos WHERE estado != 'cancelado'")->fetchColumn();
    }
}