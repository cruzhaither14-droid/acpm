<?php
/**
 * ProgramaControlador.php
 * Controla el flujo del módulo de Programas.
 * Acceso restringido al rol Coordinador.
 */

// session_start();

// Validar sesión activa
// if (!isset($_SESSION['idUsuario'])) {
//     header("Location: ../../index.php");
//     exit();
// }

// // Validar rol — solo Coordinador gestiona programas
// if ($_SESSION['rol'] !== 'Coordinador') {
//     header("Location: ../../controlador/inicio/InicioControlador.php");
//     exit();
// }

require_once '../../configuracion/conexion.php';
require_once '../../modelo/programa/ProgramaModelo.php';

$modelo = new ProgramaModelo($conn);
$accion = $_GET['accion'] ?? 'listar';
$error   = null;
$exito   = null;

switch ($accion) {

    // ── LISTAR ──────────────────────────────────────────
    case 'listar':
        $programas = $modelo->obtenerTodos();
        include '../../vista/programa/lista.php';
        break;

    // ── FORMULARIO CREAR ────────────────────────────────
    case 'crear':
        $programa = null; // Vista detecta modo creación
        include '../../vista/programa/formulario.php';
        break;

    // ── FORMULARIO EDITAR ───────────────────────────────
    case 'editar':
        $codPrograma = trim($_GET['cod'] ?? '');
        if (empty($codPrograma)) {
            header("Location: ProgramaControlador.php?accion=listar");
            exit();
        }
        $programa = $modelo->obtenerPorCodigo($codPrograma);
        if (!$programa) {
            header("Location: ProgramaControlador.php?accion=listar&error=no_encontrado");
            exit();
        }
        include '../../vista/programa/formulario.php';
        break;

    // ── GUARDAR (crear o editar) ─────────────────────────
    case 'guardar':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: ProgramaControlador.php?accion=listar");
            exit();
        }

        $codPrograma = trim($_POST['codPrograma'] ?? '');
        $nombre      = trim($_POST['nombre']      ?? '');
        $version     = trim($_POST['version']     ?? '');
        $modoEdicion = isset($_POST['edicion']) && $_POST['edicion'] === '1';

        // Validaciones básicas
        if (empty($codPrograma) || empty($nombre) || empty($version)) {
            $error = "Todos los campos son obligatorios.";
            $programa = $modoEdicion ? $modelo->obtenerPorCodigo($codPrograma) : null;
            include '../../vista/programa/formulario.php';
            exit();
        }

        if (!$modoEdicion) {
            // Crear: verificar que el código no exista
            if ($modelo->existeCodigo($codPrograma)) {
                $error = "Ya existe un programa con ese código.";
                $programa = null;
                include '../../vista/programa/formulario.php';
                exit();
            }
            $ok = $modelo->crear($codPrograma, $nombre, $version);
        } else {
            $ok = $modelo->actualizar($codPrograma, $nombre, $version);
        }

        $destino = $ok ? 'listar&exito=guardado' : 'listar&error=fallo_guardar';
        header("Location: ProgramaControlador.php?accion=$destino");
        exit();

    // ── ELIMINAR ────────────────────────────────────────
    case 'eliminar':
        $codPrograma = trim($_GET['cod'] ?? '');
        if (empty($codPrograma)) {
            header("Location: ProgramaControlador.php?accion=listar");
            exit();
        }

        // Restricción: no eliminar si tiene fichas asociadas
        if ($modelo->tieneFichasAsociadas($codPrograma)) {
            header("Location: ProgramaControlador.php?accion=listar&error=tiene_fichas");
            exit();
        }

        $ok = $modelo->eliminar($codPrograma);
        $destino = $ok ? 'listar&exito=eliminado' : 'listar&error=fallo_eliminar';
        header("Location: ProgramaControlador.php?accion=$destino");
        exit();

    default:
        header("Location: ProgramaControlador.php?accion=listar");
        exit();
}