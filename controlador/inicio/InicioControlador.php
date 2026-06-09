<?php
/**
 * controlador/inicio/InicioControlador.php
 *
 * Valida la sesión activa, determina el rol, consulta las métricas
 * correspondientes y renderiza la vista del dashboard.
 * 
 * Es el único punto de entrada al dashboard; la vista no ejecuta queries.
 */

session_start();

// ── 1. Validar sesión ─────────────────────────────────────────────────────────
if (!isset($_SESSION['idUsuario']) || !isset($_SESSION['rol'])) {
    header('Location: ../../index.php');
    exit();
}

// ── 2. Dependencias ───────────────────────────────────────────────────────────
require_once '../../configuracion/conexion.php';
require_once '../../modelo/inicio/InicioModelo.php';

// conexion.php expone $conn (mysqli_connect procedural).
// mysqli_connect() retorna un objeto mysqli, compatible con el type hint del modelo.
$modelo = new InicioModelo($conn);

$rol         = $_SESSION['rol'];
$idUsuario   = (int) $_SESSION['idUsuario'];
$datosDash   = [];   // Arreglo que se pasará a la vista

// ── 3. Obtener métricas según rol ─────────────────────────────────────────────
switch ($rol) {

    case 'Instructor':
        $datosDash['estados']     = $modelo->getEstadosRegistrosInstructor($idUsuario);
        $datosDash['horas']       = $modelo->getHorasMesActualInstructor($idUsuario);
        $datosDash['ultRegistros'] = $modelo->getUltimosRegistrosInstructor($idUsuario);
        break;

    case 'Coordinador':
        $datosDash['totalPendientes'] = $modelo->getTotalPendientesCoordinador();
        $datosDash['resumenMes']      = $modelo->getResumenAprobacionesMes();
        $datosDash['ultPendientes']   = $modelo->getUltimosPendientesCoordinador();
        break;

    case 'Lider_academico':
        $datosDash['resumenGlobal']  = $modelo->getResumenGlobalLider();
        $datosDash['ultReportes']    = $modelo->getUltimosReportesLider();
        break;

    default:
        // Rol no reconocido: cerrar sesión por seguridad
        session_destroy();
        header('Location: ../../index.php?error=rol_invalido');
        exit();
}

// ── 4. Renderizar vista ───────────────────────────────────────────────────────
require_once '../../vista/inicio/inicio.php';