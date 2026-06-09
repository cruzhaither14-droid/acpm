<?php
/**
 * ProgramaModelo.php
 * Gestiona todas las operaciones de base de datos para la entidad Programa.
 * Solo el Coordinador puede crear, editar o eliminar programas.
 */
class ProgramaModelo {

    private mysqli $conn;

    public function __construct(mysqli $conn) {
        $this->conn = $conn;
    }

    /**
     * Obtiene todos los programas registrados.
     */
    public function obtenerTodos(): array {
        $sql = "SELECT codPrograma, nombre, version FROM Programa ORDER BY nombre ASC";
        $resultado = $this->conn->query($sql);
        $programas = [];
        if ($resultado) {
            while ($fila = $resultado->fetch_assoc()) {
                $programas[] = $fila;
            }
        }
        return $programas;
    }

    /**
     * Obtiene un programa por su código.
     */
    public function obtenerPorCodigo(string $codPrograma): ?array {
        $stmt = $this->conn->prepare(
            "SELECT codPrograma, nombre, version FROM Programa WHERE codPrograma = ?"
        );
        $stmt->bind_param("s", $codPrograma);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $programa = $resultado->fetch_assoc();
        $stmt->close();
        return $programa ?: null;
    }

    /**
     * Inserta un nuevo programa.
     * Retorna true si fue exitoso, false si el código ya existe.
     */
    public function crear(string $codPrograma, string $nombre, string $version): bool {
        $stmt = $this->conn->prepare(
            "INSERT INTO Programa (codPrograma, nombre, version) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $codPrograma, $nombre, $version);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /**
     * Actualiza nombre y versión de un programa existente.
     */
    public function actualizar(string $codPrograma, string $nombre, string $version): bool {
        $stmt = $this->conn->prepare(
            "UPDATE Programa SET nombre = ?, version = ? WHERE codPrograma = ?"
        );
        $stmt->bind_param("sss", $nombre, $version, $codPrograma);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /**
     * Verifica si el programa tiene fichas asociadas antes de eliminar.
     */
    public function tieneFichasAsociadas(string $codPrograma): bool {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total FROM Ficha WHERE codPrograma = ?"
        );
        $stmt->bind_param("s", $codPrograma);
        $stmt->execute();
        $resultado = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $resultado['total'] > 0;
    }

    /**
     * Elimina un programa. Solo si no tiene fichas asociadas.
     */
    public function eliminar(string $codPrograma): bool {
        $stmt = $this->conn->prepare(
            "DELETE FROM Programa WHERE codPrograma = ?"
        );
        $stmt->bind_param("s", $codPrograma);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /**
     * Verifica si ya existe un programa con ese código.
     */
    public function existeCodigo(string $codPrograma): bool {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total FROM Programa WHERE codPrograma = ?"
        );
        $stmt->bind_param("s", $codPrograma);
        $stmt->execute();
        $resultado = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $resultado['total'] > 0;
    }
}