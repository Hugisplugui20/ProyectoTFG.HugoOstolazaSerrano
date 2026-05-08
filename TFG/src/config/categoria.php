<?php
// src/config/categoria.php  (modelo Categoria)

require_once SRC_PATH . '/config/database.php';

class Categoria {

    public static function getAll(): array {
        $db   = getDB();
        $stmt = $db->query("SELECT * FROM categorias ORDER BY nombre ASC");
        return $stmt->fetchAll();
    }

    public static function getById(int $id): ?array {
        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM categorias WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public static function create(string $nombre): int {
        $db   = getDB();
        $stmt = $db->prepare("INSERT INTO categorias (nombre) VALUES (?)");
        $stmt->execute([$nombre]);
        return (int)$db->lastInsertId();
    }

    public static function update(int $id, string $nombre): bool {
        $db   = getDB();
        $stmt = $db->prepare("UPDATE categorias SET nombre = ? WHERE id = ?");
        return $stmt->execute([$nombre, $id]);
    }

    public static function delete(int $id): bool {
        $db   = getDB();
        $stmt = $db->prepare("DELETE FROM categorias WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function count(): int {
        $db = getDB();
        return (int)$db->query("SELECT COUNT(*) FROM categorias")->fetchColumn();
    }
}