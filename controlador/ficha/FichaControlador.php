<?php
/**
 * FichaControlador.php
 * Gestiona el flujo del módulo Fichas.
 * Solo accesible para el rol Coordinador.
 */

// session_start();

// if (!isset($_SESSION['idUsuario'])) {
//     header("Location: ../../index.php");
//     exit();
// }

// if ($_SESSION['rol'] !== 'Coordinador') {
//     header("Location: ../../controlador/inicio/InicioControlador.php");
//     exit();
// }

require_once '../../configuracion/conexion.php';
require_once '../../modelo/ficha/FichaModelo.php';
require_once '../../modelo/programa/ProgramaModelo.php';

$modeloFicha    = new FichaModelo($conn);
$modeloPrograma = new ProgramaModelo($conn);
$accion = $_GET['accion'] ?? 'listar';
$error  = null;

switch ($accion) {

    // ── LISTAR ──────────────────────────────────────────
    case 'listar':
        $fichas = $modeloFicha->obtenerTodas();
        include '../../vista/ficha/lista.php';
        break;

    // ── FORMULARIO CREAR ────────────────────────────────
    case 'crear':
        $ficha     = null;
        $programas = $modeloPrograma->obtenerTodos();
        include '../../vista/ficha/formulario.php';
        break;

    // ── FORMULARIO EDITAR ───────────────────────────────
    case 'editar':
        $numFicha = intval($_GET['num'] ?? 0);
        if ($numFicha <= 0) {
            header("Location: FichaControlador.php?accion=listar");
            exit();
        }
        $ficha = $modeloFicha->obtenerPorNumero($numFicha);
        if (!$ficha) {
            header("Location: FichaControlador.php?accion=listar&error=no_encontrada");
            exit();
        }
        $programas = $modeloPrograma->obtenerTodos();
        include '../../vista/ficha/formulario.php';
        break;

    // ── GUARDAR (crear o editar) ─────────────────────────
    case 'guardar':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: FichaControlador.php?accion=listar");
            exit();
        }

        $numFicha    = intval($_POST['numFicha']    ?? 0);
        $codPrograma = trim($_POST['codPrograma']   ?? '');
        $fechaInicio = trim($_POST['fechaInicio']   ?? '');
        $fechaFin    = trim($_POST['fechaFin']      ?? '');
        $jornada     = trim($_POST['jornada']       ?? '');
        $municipio   = trim($_POST['municipio']     ?? '');
        $estado      = trim($_POST['estado']        ?? 'activa');
        $modoEdicion = isset($_POST['edicion']) && $_POST['edicion'] === '1';

        // Validaciones
        $jornadasValidas = ['Diurna', 'Nocturna', 'Madrugada', 'Fines de semana'];
        $estadosValidos  = ['activa', 'inactiva'];

        if ($numFicha <= 0 || empty($codPrograma) || empty($fechaInicio) ||
            empty($fechaFin) || empty($jornada) || empty($municipio)) {
            $error = "Todos los campos son obligatorios.";
        } elseif (!in_array($jornada, $jornadasValidas)) {
            $error = "Jornada no válida.";
        } elseif ($modoEdicion && !in_array($estado, $estadosValidos)) {
            $error = "Estado no válido.";
        } elseif ($fechaFin <= $fechaInicio) {
            $error = "La fecha de fin debe ser posterior a la fecha de inicio.";
        }

        if ($error) {
            $ficha     = $modoEdicion ? $modeloFicha->obtenerPorNumero($numFicha) : null;
            $programas = $modeloPrograma->obtenerTodos();
            include '../../vista/ficha/formulario.php';
            exit();
        }

        if (!$modoEdicion) {
            if ($modeloFicha->existeNumero($numFicha)) {
                $error     = "Ya existe una ficha con ese número.";
                $ficha     = null;
                $programas = $modeloPrograma->obtenerTodos();
                include '../../vista/ficha/formulario.php';
                exit();
            }
            $ok = $modeloFicha->crear($numFicha, $codPrograma, $fechaInicio, $fechaFin, $jornada, $municipio);
        } else {
            $ok = $modeloFicha->actualizar($numFicha, $codPrograma, $fechaInicio, $fechaFin, $jornada, $municipio, $estado);
        }

        $destino = $ok ? 'listar&exito=guardado' : 'listar&error=fallo_guardar';
        header("Location: FichaControlador.php?accion=$destino");
        exit();

    // ── DESACTIVAR (eliminación lógica) ─────────────────
    case 'desactivar':
        $numFicha = intval($_GET['num'] ?? 0);
        if ($numFicha <= 0) {
            header("Location: FichaControlador.php?accion=listar");
            exit();
        }

        // Restricción 1: tiene instructores asignados
        if ($modeloFicha->tieneInstructores($numFicha)) {
            header("Location: FichaControlador.php?accion=listar&error=tiene_instructores");
            exit();
        }

        // Restricción 2: tiene registros de horas
        if ($modeloFicha->tieneRegistrosHoras($numFicha)) {
            header("Location: FichaControlador.php?accion=listar&error=tiene_registros");
            exit();
        }

        $ok = $modeloFicha->desactivar($numFicha);
        $destino = $ok ? 'listar&exito=desactivada' : 'listar&error=fallo_desactivar';
        header("Location: FichaControlador.php?accion=$destino");
        exit();

    default:
        header("Location: FichaControlador.php?accion=listar");
        exit();
}