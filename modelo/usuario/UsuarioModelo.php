<?php
require_once __DIR__ . '/../../configuracion/conexion.php';

class UsuarioModelo {

    private $conn;

    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }

    public function iniciarSesion($correo, $contrasena, $rol) {
        $contrasenaHash = hash('sha256', $contrasena);

        $sql = "SELECT idUsuario, nombre, apellido, rol 
                FROM usuario 
                WHERE correo = ? AND contrasena = ? AND rol = ?
                LIMIT 1";

        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $correo, $contrasenaHash, $rol);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($resultado) === 1) {
            return mysqli_fetch_assoc($resultado);
        }
        return null;
    }
}
?>