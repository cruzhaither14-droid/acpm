<?php
session_start();
require_once __DIR__ . '/../../modelo/usuario/UsuarioModelo.php';

class UsuarioControlador {

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ../../vista/usuario/login.php');
            exit;
        }

        $correo     = trim($_POST['correo']     ?? '');
        $contrasena = trim($_POST['contrasena'] ?? '');
        $rol        = trim($_POST['rol']        ?? '');

        // Validación de campos vacíos
        if (empty($correo) || empty($contrasena) || empty($rol)) {
            $_SESSION['error'] = "Todos los campos son obligatorios.";
            header('Location: ../../vista/usuario/login.php');
            exit;
        }

        $modelo  = new UsuarioModelo();
        $usuario = $modelo->iniciarSesion($correo, $contrasena, $rol);

        if ($usuario) {
            $_SESSION['idUsuario'] = $usuario['idUsuario'];
            $_SESSION['nombre']    = $usuario['nombre'];
            $_SESSION['apellido']  = $usuario['apellido'];
            $_SESSION['rol']       = $usuario['rol'];

            header('Location: ../../vista/inicio/inicio.php');
            exit;

        } else {
            $_SESSION['error'] = "Correo, contraseña o rol incorrectos.";
            header('Location: ../../vista/usuario/login.php');
            exit;
        }
    }
}

$controlador = new UsuarioControlador();
$controlador->login();
?>