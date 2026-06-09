<?php
/**
 * FichaModelo.php
 * Operaciones de base de datos para la entidad Ficha.
 * Usa eliminación lógica mediante campo 'estado'.
 */
class FichaModelo {

    private mysqli $conn;

    public function __construct(mysqli $conn) {
        $this->conn = $conn;
    }

    /**
     * Obtiene todas las fichas con nombre del programa asociado.
     * Incluye activas e inactivas para gestión del coordinador.
     */
    public function obtenerTodas(): array {
        $sql = "SELECT f.numFicha, f.codPrograma, p.nombre AS nombrePrograma,
                       f.fechaInicio, f.fechaFin, f.jornada, f.municipio, f.estado
                FROM Ficha f
                INNER JOIN Programa p ON f.codPrograma = p.codPrograma
                ORDER BY f.estado ASC, f.numFicha DESC";
        $resultado = $this->conn->query($sql);
        $fichas = [];
        if ($resultado) {
            while ($fila = $resultado->fetch_assoc()) {
                $fichas[] = $fila;
            }
        }
        return $fichas;
    }

    /**
     * Obtiene solo fichas activas (para selects en otros módulos).
     */
    public function obtenerActivas(): array {
        $sql = "SELECT f.numFicha, p.nombre AS nombrePrograma
                FROM Ficha f
                INNER JOIN Programa p ON f.codPrograma = p.codPrograma
                WHERE f.estado = 'activa'
                ORDER BY f.numFicha DESC";
        $resultado = $this->conn->query($sql);
        $fichas = [];
        if ($resultado) {
            while ($fila = $resultado->fetch_assoc()) {
                $fichas[] = $fila;
            }
        }
        return $fichas;
    }

    /**
     * Obtiene una ficha por su número.
     */
    public function obtenerPorNumero(int $numFicha): ?array {
        $stmt = $this->conn->prepare(
            "SELECT f.*, p.nombre AS nombrePrograma
             FROM Ficha f
             INNER JOIN Programa p ON f.codPrograma = p.codPrograma
             WHERE f.numFicha = ?"
        );
        $stmt->bind_param("i", $numFicha);
        $stmt->execute();
        $fila = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $fila ?: null;
    }

    /**
     * Crea una nueva ficha.
     */
    public function crear(int $numFicha, string $codPrograma, string $fechaInicio,
                          string $fechaFin, string $jornada, string $municipio): bool {
        $stmt = $this->conn->prepare(
            "INSERT INTO Ficha (numFicha, codPrograma, fechaInicio, fechaFin, jornada, municipio, estado)
             VALUES (?, ?, ?, ?, ?, ?, 'activa')"
        );
        $stmt->bind_param("isssss", $numFicha, $codPrograma, $fechaInicio, $fechaFin, $jornada, $municipio);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /**
     * Actualiza los datos editables de una ficha.
     * numFicha no se modifica (es PK).
     */
    public function actualizar(int $numFicha, string $codPrograma, string $fechaInicio,
                               string $fechaFin, string $jornada, string $municipio,
                               string $estado): bool {
        $stmt = $this->conn->prepare(
            "UPDATE Ficha SET codPrograma = ?, fechaInicio = ?, fechaFin = ?,
             jornada = ?, municipio = ?, estado = ?
             WHERE numFicha = ?"
        );
        $stmt->bind_param("ssssssi", $codPrograma, $fechaInicio, $fechaFin,
                                     $jornada, $municipio, $estado, $numFicha);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /**
     * Eliminación lógica: marca la ficha como inactiva.
     */
    public function desactivar(int $numFicha): bool {
        $stmt = $this->conn->prepare(
            "UPDATE Ficha SET estado = 'inactiva' WHERE numFicha = ?"
        );
        $stmt->bind_param("i", $numFicha);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /**
     * Verifica si la ficha tiene instructores asignados.
     */
    public function tieneInstructores(int $numFicha): bool {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total FROM InstructorFicha WHERE numFicha = ?"
        );
        $stmt->bind_param("i", $numFicha);
        $stmt->execute();
        $resultado = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $resultado['total'] > 0;
    }

    /**
     * Verifica si la ficha tiene registros de horas asociados.
     */
    public function tieneRegistrosHoras(int $numFicha): bool {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total FROM RegistroHoras WHERE numFicha = ?"
        );
        $stmt->bind_param("i", $numFicha);
        $stmt->execute();
        $resultado = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $resultado['total'] > 0;
    }

    /**
     * Verifica si ya existe una ficha con ese número.
     */
    public function existeNumero(int $numFicha): bool {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total FROM Ficha WHERE numFicha = ?"
        );
        $stmt->bind_param("i", $numFicha);
        $stmt->execute();
        $resultado = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $resultado['total'] > 0;
    }
}