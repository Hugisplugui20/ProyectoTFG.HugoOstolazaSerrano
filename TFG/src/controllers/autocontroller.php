<?php
// src/controllers/AuthController.php

require_once SRC_PATH . '/models/Usuario.php';

class AuthController {

    public static function showLogin(): void {
        require VIEWS_PATH . '/auth/login.php';
    }

    public static function showRegister(): void {
        require VIEWS_PATH . '/auth/register.php';
    }

    public static function login(): void {
        $email    = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            flash('error', 'Por favor rellena todos los campos.');
            redirect('login.php');
        }

        $usuario = Usuario::getByEmail($email);

        if (!$usuario || !password_verify($password, $usuario['password'])) {
            flash('error', 'Email o contraseña incorrectos.');
            redirect('login.php');
        }

        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['nombre']     = $usuario['nombre'];
        $_SESSION['email']      = $usuario['email'];
        $_SESSION['rol']        = $usuario['rol'];

        flash('success', '¡Bienvenido, ' . $usuario['nombre'] . '!');

        if ($usuario['rol'] === 'admin') {
            redirect('admin/index.php');
        } else {
            redirect('index.php');
        }
    }

    public static function register(): void {
        $nombre   = sanitize($_POST['nombre'] ?? '');
        $email    = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        if (empty($nombre) || empty($email) || empty($password)) {
            flash('error', 'Por favor rellena todos los campos.');
            redirect('register.php');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'El email no es válido.');
            redirect('register.php');
        }

        if (strlen($password) < 6) {
            flash('error', 'La contraseña debe tener al menos 6 caracteres.');
            redirect('register.php');
        }

        if ($password !== $confirm) {
            flash('error', 'Las contraseñas no coinciden.');
            redirect('register.php');
        }

        if (Usuario::emailExists($email)) {
            flash('error', 'Ya existe una cuenta con ese email.');
            redirect('register.php');
        }

        $id = Usuario::create($nombre, $email, $password);

        $_SESSION['usuario_id'] = $id;
        $_SESSION['nombre']     = $nombre;
        $_SESSION['email']      = $email;
        $_SESSION['rol']        = 'cliente';

        flash('success', '¡Cuenta creada correctamente! Bienvenido, ' . $nombre . '.');
        redirect('index.php');
    }

    public static function logout(): void {
        session_destroy();
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}