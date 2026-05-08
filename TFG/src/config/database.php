<?php
// src/config/database.php

$host     = 'db';
$dbname   = 'tienda_camisetas';
$user     = 'hugo';   
$password = 'hugo';    

$pdo = null;

/**
 * Devuelve la instancia PDO (singleton).
 */
function getDB(): PDO {
    global $pdo;
    if ($pdo === null) {
        $host     = 'db';
        $dbname   = 'tienda_camisetas';
        $user     = 'usuario';
        $password = 'password';
        try {
            $pdo = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $user,
                $password,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            die('<h2>Error de conexión con la base de datos</h2><p>' . $e->getMessage() . '</p>');
        }
    }
    return $pdo;
}