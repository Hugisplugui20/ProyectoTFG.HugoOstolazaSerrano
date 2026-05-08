<?php
// src/config/producto.php  (modelo Producto)

require_once SRC_PATH . '/config/database.php';

class Producto {

    public static function getAll(): array {
        $db   = getDB();
        $stmt = $db->query(
            "SELECT p.*, c.nombre AS categoria_nombre
               FROM productos p
               LEFT JOIN categorias c ON p.categoria_id = c.id
              ORDER BY p.created_at DESC"
        );
        return $stmt->fetchAll();
    }

    public static function getDestacados(): array {
        $db   = getDB();
        $stmt = $db->query(
            "SELECT p.*, c.nombre AS categoria_nombre
               FROM productos p
               LEFT JOIN categorias c ON p.categoria_id = c.id
              WHERE p.destacado = 1 AND p.stock > 0
              ORDER BY p.created_at DESC
              LIMIT 6"
        );
        return $stmt->fetchAll();
    }

    public static function getByCategoria(int $categoriaId): array {
        $db   = getDB();
        $stmt = $db->prepare(
            "SELECT p.*, c.nombre AS categoria_nombre
               FROM productos p
               LEFT JOIN categorias c ON p.categoria_id = c.id
              WHERE p.categoria_id = ?
              ORDER BY p.nombre ASC"
        );
        $stmt->execute([$categoriaId]);
        return $stmt->fetchAll();
    }

    public static function getById(int $id): ?array {
        $db   = getDB();
        $stmt = $db->prepare(
            "SELECT p.*, c.nombre AS categoria_nombre
               FROM productos p
               LEFT JOIN categorias c ON p.categoria_id = c.id
              WHERE p.id = ?"
        );
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public static function buscar(string $query): array {
        $db   = getDB();
        $like = '%' . $query . '%';
        $stmt = $db->prepare(
            "SELECT p.*, c.nombre AS categoria_nombre
               FROM productos p
               LEFT JOIN categorias c ON p.categoria_id = c.id
              WHERE p.nombre LIKE ? OR p.descripcion LIKE ?
              ORDER BY p.nombre ASC"
        );
        $stmt->execute([$like, $like]);
        return $stmt->fetchAll();
    }

    public static function create(array $data): int {
        $db   = getDB();
        $stmt = $db->prepare(
            "INSERT INTO productos (nombre, descripcion, precio, stock, categoria_id, imagen, destacado)
             VALUES (:nombre, :descripcion, :precio, :stock, :categoria_id, :imagen, :destacado)"
        );
        $stmt->execute($data);
        return (int)$db->lastInsertId();
    }

    public static function update(int $id, array $data): bool {
        $db   = getDB();
        $stmt = $db->prepare(
            "UPDATE productos
                SET nombre = :nombre, descripcion = :descripcion, precio = :precio,
                    stock = :stock, categoria_id = :categoria_id,
                    imagen = :imagen, destacado = :destacado
              WHERE id = :id"
        );
        $data['id'] = $id;
        return $stmt->execute($data);
    }

    public static function delete(int $id): bool {
        $db   = getDB();
        $stmt = $db->prepare("DELETE FROM productos WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function count(): int {
        $db = getDB();
        return (int)$db->query("SELECT COUNT(*) FROM productos")->fetchColumn();
    }

    public static function getTallas(int $productoId): array {
        $db   = getDB();
        $stmt = $db->prepare(
            "SELECT * FROM producto_tallas WHERE producto_id = ? AND stock > 0 ORDER BY FIELD(talla,'S','M','L','XL','XXL')"
        );
        $stmt->execute([$productoId]);
        return $stmt->fetchAll();
    }
}