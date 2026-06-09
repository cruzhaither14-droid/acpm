<?php
/**
 * modelo/inicio/InicioModelo.php
 *
 * Consultas de métricas para el dashboard según el rol del usuario.
 * Todas las queries usan prepared statements para prevenir SQL Injection.
 */
class InicioModelo
{
    private mysqli $conexion;

    public function __construct(mysqli $conexion)
    {
        $this->conexion = $conexion;
    }

    /* ============================================================
       MÉTRICAS PARA INSTRUCTOR
       ============================================================ */

    /**
     * Retorna el conteo de registros agrupados por estado de aprobación
     * para un instructor específico.
     *
     * @param  int   $idInstructor
     * @return array ['PENDIENTE' => int, 'APROBADA' => int, 'RECHAZADA' => int, 'total' => int]
     */
    public function getEstadosRegistrosInstructor(int $idInstructor): array
    {
        $sql = "SELECT a.estado, COUNT(*) AS cantidad
                FROM RegistroHoras rh
                LEFT JOIN AprobacionHoras a ON a.idRegistro = rh.idRegistro
                WHERE rh.idInstructor = ?
                GROUP BY a.estado";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param('i', $idInstructor);
        $stmt->execute();
        $resultado = $stmt->get_result();

        $conteos = ['PENDIENTE' => 0, 'APROBADA' => 0, 'RECHAZADA' => 0, 'total' => 0];

        while ($fila = $resultado->fetch_assoc()) {
            $estado = $fila['estado'] ?? 'PENDIENTE';
            if (array_key_exists($estado, $conteos)) {
                $conteos[$estado] = (int) $fila['cantidad'];
            }
            $conteos['total'] += (int) $fila['cantidad'];
        }

        $stmt->close();
        return $conteos;
    }

    /**
     * Retorna las horas programadas vs ejecutadas del instructor en el mes actual.
     *
     * @param  int   $idInstructor
     * @return array ['programadas' => float, 'ejecutadas' => float]
     */
    public function getHorasMesActualInstructor(int $idInstructor): array
    {
        $anio = date('Y');
        $mes  = date('m');

        // Horas programadas en el mes
        $sqlProg = "SELECT COALESCE(SUM(horas), 0) AS programadas
                    FROM ProgramacionMensual
                    WHERE idUsuario = ?
                      AND YEAR(fechaInicio) = ?
                      AND MONTH(fechaInicio) = ?";

        $stmt = $this->conexion->prepare($sqlProg);
        $stmt->bind_param('iii', $idInstructor, $anio, $mes);
        $stmt->execute();
        $programadas = (float) $stmt->get_result()->fetch_assoc()['programadas'];
        $stmt->close();

        // Horas ejecutadas (aprobadas) en el mes
        $sqlEjec = "SELECT COALESCE(SUM(rh.horasRegistradas), 0) AS ejecutadas
                    FROM RegistroHoras rh
                    INNER JOIN AprobacionHoras a ON a.idRegistro = rh.idRegistro
                    WHERE rh.idInstructor = ?
                      AND a.estado = 'APROBADA'
                      AND YEAR(rh.fecha) = ?
                      AND MONTH(rh.fecha) = ?";

        $stmt = $this->conexion->prepare($sqlEjec);
        $stmt->bind_param('iii', $idInstructor, $anio, $mes);
        $stmt->execute();
        $ejecutadas = (float) $stmt->get_result()->fetch_assoc()['ejecutadas'];
        $stmt->close();

        return ['programadas' => $programadas, 'ejecutadas' => $ejecutadas];
    }

    /**
     * Retorna los últimos 5 registros del instructor para la tabla de actividad reciente.
     *
     * @param  int   $idInstructor
     * @return array
     */
    public function getUltimosRegistrosInstructor(int $idInstructor): array
    {
        $sql = "SELECT rh.idRegistro, rh.fecha, rh.horasRegistradas,
                       rh.numFicha,
                       COALESCE(a.estado, 'PENDIENTE') AS estado,
                       c.nombre AS competencia
                FROM RegistroHoras rh
                LEFT JOIN AprobacionHoras a  ON a.idRegistro  = rh.idRegistro
                LEFT JOIN Competencia c       ON c.idCompetencia = rh.idCompetencia
                WHERE rh.idInstructor = ?
                ORDER BY rh.fecha DESC
                LIMIT 5";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param('i', $idInstructor);
        $stmt->execute();
        $filas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $filas;
    }

    /* ============================================================
       MÉTRICAS PARA COORDINADOR
       ============================================================ */

    /**
     * Retorna el total de registros pendientes de aprobación.
     *
     * @return int
     */
    public function getTotalPendientesCoordinador(): int
    {
        $sql = "SELECT COUNT(*) AS total
                FROM AprobacionHoras
                WHERE estado = 'PENDIENTE'";

        $resultado = $this->conexion->query($sql);
        return (int) $resultado->fetch_assoc()['total'];
    }

    /**
     * Retorna conteo de registros aprobados y rechazados del mes actual.
     *
     * @return array ['aprobadas' => int, 'rechazadas' => int]
     */
    public function getResumenAprobacionesMes(): array
    {
        $anio = date('Y');
        $mes  = date('m');

        $sql = "SELECT estado, COUNT(*) AS cantidad
                FROM AprobacionHoras
                WHERE estado IN ('APROBADA', 'RECHAZADA')
                  AND YEAR(fechaRevision) = ?
                  AND MONTH(fechaRevision) = ?
                GROUP BY estado";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param('ii', $anio, $mes);
        $stmt->execute();
        $resultado = $stmt->get_result();

        $resumen = ['APROBADA' => 0, 'RECHAZADA' => 0];
        while ($fila = $resultado->fetch_assoc()) {
            $resumen[$fila['estado']] = (int) $fila['cantidad'];
        }
        $stmt->close();
        return $resumen;
    }

    /**
     * Retorna los últimos 5 registros pendientes para que el coordinador
     * los visualice en el dashboard.
     *
     * @return array
     */
    public function getUltimosPendientesCoordinador(): array
    {
        $sql = "SELECT rh.idRegistro, rh.fecha, rh.numFicha, rh.horasRegistradas,
                       CONCAT(u.nombre, ' ', u.apellido) AS instructor,
                       a.idAprobacion
                FROM AprobacionHoras a
                INNER JOIN RegistroHoras rh ON rh.idRegistro = a.idRegistro
                INNER JOIN Usuario u         ON u.idUsuario   = rh.idInstructor
                WHERE a.estado = 'PENDIENTE'
                ORDER BY rh.fecha DESC
                LIMIT 5";

        $resultado = $this->conexion->query($sql);
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    /* ============================================================
       MÉTRICAS PARA LÍDER ACADÉMICO
       ============================================================ */

    /**
     * Retorna totales globales del sistema para el mes actual.
     *
     * @return array
     */
    public function getResumenGlobalLider(): array
    {
        $anio = date('Y');
        $mes  = date('m');

        // Total horas aprobadas en el mes
        $sqlHoras = "SELECT COALESCE(SUM(rh.horasRegistradas), 0) AS horasAprobadas
                     FROM RegistroHoras rh
                     INNER JOIN AprobacionHoras a ON a.idRegistro = rh.idRegistro
                     WHERE a.estado = 'APROBADA'
                       AND YEAR(rh.fecha) = ?
                       AND MONTH(rh.fecha) = ?";

        $stmt = $this->conexion->prepare($sqlHoras);
        $stmt->bind_param('ii', $anio, $mes);
        $stmt->execute();
        $horasAprobadas = (float) $stmt->get_result()->fetch_assoc()['horasAprobadas'];
        $stmt->close();

        // Total instructores activos (con al menos un registro en el mes)
        $sqlInst = "SELECT COUNT(DISTINCT idInstructor) AS instructoresActivos
                    FROM RegistroHoras
                    WHERE YEAR(fecha) = ?
                      AND MONTH(fecha) = ?";

        $stmt = $this->conexion->prepare($sqlInst);
        $stmt->bind_param('ii', $anio, $mes);
        $stmt->execute();
        $instructoresActivos = (int) $stmt->get_result()->fetch_assoc()['instructoresActivos'];
        $stmt->close();

        // Total fichas con actividad en el mes
        $sqlFichas = "SELECT COUNT(DISTINCT numFicha) AS fichasActivas
                      FROM RegistroHoras
                      WHERE YEAR(fecha) = ?
                        AND MONTH(fecha) = ?";

        $stmt = $this->conexion->prepare($sqlFichas);
        $stmt->bind_param('ii', $anio, $mes);
        $stmt->execute();
        $fichasActivas = (int) $stmt->get_result()->fetch_assoc()['fichasActivas'];
        $stmt->close();

        // Total reportes generados en el mes
        $sqlRep = "SELECT COUNT(*) AS totalReportes
                   FROM ReporteGenerado
                   WHERE YEAR(fechaGeneracion) = ?
                     AND MONTH(fechaGeneracion) = ?";

        $stmt = $this->conexion->prepare($sqlRep);
        $stmt->bind_param('ii', $anio, $mes);
        $stmt->execute();
        $totalReportes = (int) $stmt->get_result()->fetch_assoc()['totalReportes'];
        $stmt->close();

        return [
            'horasAprobadas'      => $horasAprobadas,
            'instructoresActivos' => $instructoresActivos,
            'fichasActivas'       => $fichasActivas,
            'totalReportes'       => $totalReportes,
        ];
    }

    /**
     * Retorna los últimos 5 reportes generados.
     *
     * @return array
     */
    public function getUltimosReportesLider(): array
    {
        $sql = "SELECT rg.idReporte, rg.fechaGeneracion, rg.periodo,
                       CONCAT(u.nombre, ' ', u.apellido) AS lider
                FROM ReporteGenerado rg
                INNER JOIN Usuario u ON u.idUsuario = rg.idLider
                ORDER BY rg.fechaGeneracion DESC
                LIMIT 5";

        $resultado = $this->conexion->query($sql);
        return $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
    }
}