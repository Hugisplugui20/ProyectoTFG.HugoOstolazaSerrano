<?php
// src/config/usuario.php  (modelo Usuario)

require_once SRC_PATH . '/config/database.php';

class Usuario {

    public static function getById(int $id): ?array {
        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public static function getByEmail(string $email): ?array {
        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public static function emailExists(string $email): bool {
        $db   = getDB();
        $stmt = $db->prepare("SELECT COUNT(*) FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public static function create(string $nombre, string $email, string $password): int {
        $db   = getDB();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare(
            "INSERT INTO usuarios (nombre, email, password, rol) VALUES (?, ?, ?, 'cliente')"
        );
        $stmt->execute([$nombre, $email, $hash]);
        return (int)$db->lastInsertId();
    }

    public static function verificarPassword(string $email, string $password): ?array {
        $usuario = self::getByEmail($email);
        if (!$usuario) return null;
        if (!password_verify($password, $usuario['password'])) return null;
        return $usuario;
    }

    public static function getAll(): array {
        $db   = getDB();
        $stmt = $db->query("SELECT id, nombre, email, rol, created_at FROM usuarios ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public static function count(): int {
        $db = getDB();
        return (int)$db->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
    }

    public static function delete(int $id): bool {
        $db   = getDB();
        $stmt = $db->prepare("DELETE FROM usuarios WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function updateRol(int $id, string $rol): bool {
        $db   = getDB();
        $stmt = $db->prepare("UPDATE usuarios SET rol = ? WHERE id = ?");
        return $stmt->execute([$rol, $id]);
    }
}