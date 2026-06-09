<?php
/**
 * vista/parciales/navbar.php
 * 
 * Navbar reutilizable para toda la aplicación ACPM.
 * Se incluye en cada vista con: include '../../vista/parciales/navbar.php';
 * 
 * Requiere que la sesión esté iniciada y que existan:
 *   $_SESSION['idUsuario']
 *   $_SESSION['nombre']
 *   $_SESSION['rol']
 * 
 * Los ítems del menú se renderizan condicionalmente según el rol.
 */

// Protección: si no hay sesión activa, redirigir al login
if (!isset($_SESSION['idUsuario']) || !isset($_SESSION['rol'])) {
    header('Location: ../../index.php');
    exit();
}

$rol       = $_SESSION['rol'];
$nombre    = htmlspecialchars($_SESSION['nombre'] . ' ' . ($_SESSION['apellido'] ?? ''));
$iniciales = strtoupper(substr($_SESSION['nombre'], 0, 1) . substr($_SESSION['apellido'] ?? '', 0, 1));
?>

<nav class="navbar navbar-expand-lg navbar-dark acpm-navbar shadow-sm">
    <div class="container-fluid px-4">

        <!-- Marca / Logo -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="../../vista/inicio/inicio.php">
            <img src="../../img/logo_ACPM/logo.webp"
                 alt="Logo ACPM"
                 height="36"
                 onerror="this.style.display='none'">
            <span class="fw-bold fs-5 acpm-brand-text">ACPM</span>
        </a>

        <!-- Botón colapso mobile -->
        <button class="navbar-toggler border-0"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarACPM"
                aria-controls="navbarACPM"
                aria-expanded="false"
                aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarACPM">

            <!-- ======================================================
                 MENÚ PRINCIPAL — condicional por rol
                 ====================================================== -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <!-- Inicio: visible para todos los roles -->
                <li class="nav-item">
                    <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) === 'inicio.php') ? 'active' : '' ?>"
                       href="../../vista/inicio/inicio.php">
                        <i class="bi bi-house-door me-1"></i> Inicio
                    </a>
                </li>

                <?php if ($rol === 'Instructor'): ?>
                <!-- ── MENÚ INSTRUCTOR ── -->
                <li class="nav-item">
                    <a class="nav-link" href="../../vista/registro/registroHoras.php">
                        <i class="bi bi-clock-history me-1"></i> Registrar Horas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../../vista/registro/misRegistros.php">
                        <i class="bi bi-journal-text me-1"></i> Mis Registros
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../../vista/programacion/miProgramacion.php">
                        <i class="bi bi-calendar3 me-1"></i> Mi Programación
                    </a>
                </li>

                <?php elseif ($rol === 'Coordinador'): ?>
                <!-- ── MENÚ COORDINADOR ── -->
                <li class="nav-item">
                    <a class="nav-link" href="../../vista/aprobacion/pendientes.php">
                        <i class="bi bi-hourglass-split me-1"></i> Pendientes
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        <i class="bi bi-search me-1"></i> Consultas
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark acpm-dropdown">
                        <li>
                            <a class="dropdown-item" href="../../vista/consulta/porInstructor.php">
                                <i class="bi bi-person-lines-fill me-2"></i>Por Instructor
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="../../vista/consulta/porFicha.php">
                                <i class="bi bi-card-list me-2"></i>Por Ficha
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="../../controlador/ficha/FichaControlador.php?accion=listar">
                                <i class="bi bi-card-list me-2"></i>Fichas
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="../../vista/consulta/porPrograma.php">
                                <i class="bi bi-book me-2"></i>Por Programa
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="../../controlador/programa/ProgramaControlador.php?accion=listar">
                                <i class="bi bi-book me-2"></i>Programa
                            </a>
                        </li>
                    </ul>
                </li>

                <?php elseif ($rol === 'Lider_academico'): ?>
                <!-- ── MENÚ LÍDER ACADÉMICO ── -->
                <li class="nav-item">
                    <a class="nav-link" href="../../vista/reporte/generarReporte.php">
                        <i class="bi bi-file-earmark-bar-graph me-1"></i> Generar Reporte
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../../vista/reporte/historialReportes.php">
                        <i class="bi bi-archive me-1"></i> Historial
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../../vista/seguimiento/cumplimiento.php">
                        <i class="bi bi-graph-up-arrow me-1"></i> Cumplimiento
                    </a>
                </li>

                <?php endif; ?>

            </ul>
            <!-- FIN MENÚ PRINCIPAL -->

            <!-- ======================================================
                 MENÚ DE USUARIO (derecha)
                 ====================================================== -->
            <ul class="navbar-nav ms-auto align-items-center gap-2">

                <!-- Badge de rol -->
                <li class="nav-item d-none d-lg-block">
                    <span class="badge acpm-badge-rol">
                        <?php
                        $etiquetasRol = [
                            'Instructor'       => 'Instructor',
                            'Coordinador'      => 'Coordinador',
                            'Lider_academico'  => 'Líder Académico',
                        ];
                        echo $etiquetasRol[$rol] ?? htmlspecialchars($rol);
                        ?>
                    </span>
                </li>

                <!-- Dropdown usuario -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                       href="#"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        <!-- Avatar con iniciales -->
                        <span class="acpm-avatar"><?= $iniciales ?></span>
                        <span class="d-none d-md-inline text-truncate acpm-nombre-usuario">
                            <?= $nombre ?>
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark acpm-dropdown">
                        <li>
                            <span class="dropdown-item-text small text-secondary">
                                <?= htmlspecialchars($_SESSION['correo'] ?? '') ?>
                            </span>
                        </li>
                        <li><hr class="dropdown-divider border-secondary"></li>
                        <li>
                            <a class="dropdown-item" href="../../vista/usuario/perfil.php">
                                <i class="bi bi-person-circle me-2"></i>Mi Perfil
                            </a>
                        </li>
                        <li>
                            <!-- Cerrar sesión apunta al controlador existente -->
                            <a class="dropdown-item text-danger"
                               href="../../controlador/usuario/CerrarSesionControlador.php">
                                <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
            <!-- FIN MENÚ USUARIO -->

        </div>
    </div>
</nav>

<!-- ================================================================
     ESTILOS PROPIOS DEL NAVBAR
     Se pueden mover a css/index.css si se prefiere centralizar.
     ================================================================ -->
<style>
    /* Paleta institucional SENA: verde oscuro + verde medio */
    :root {
        --acpm-verde-oscuro : #003d1f;
        --acpm-verde-medio  : #006633;
        --acpm-verde-claro  : #00a651;
        --acpm-texto-claro  : #e8f5e9;
        --acpm-avatar-bg    : #00a651;
    }

    .acpm-navbar {
        background-color: var(--acpm-verde-oscuro);
        border-bottom: 3px solid var(--acpm-verde-claro);
    }

    .acpm-brand-text {
        color: var(--acpm-texto-claro);
        letter-spacing: .04em;
    }

    /* Links activos y hover */
    .acpm-navbar .nav-link {
        color: rgba(232, 245, 233, .80);
        font-size: .9rem;
        transition: color .15s ease;
    }
    .acpm-navbar .nav-link:hover,
    .acpm-navbar .nav-link.active {
        color: var(--acpm-verde-claro);
    }
    .acpm-navbar .nav-link.active {
        font-weight: 600;
        border-bottom: 2px solid var(--acpm-verde-claro);
    }

    /* Dropdown */
    .acpm-dropdown {
        background-color: var(--acpm-verde-oscuro);
        border: 1px solid var(--acpm-verde-medio);
    }
    .acpm-dropdown .dropdown-item {
        color: var(--acpm-texto-claro);
        font-size: .875rem;
    }
    .acpm-dropdown .dropdown-item:hover {
        background-color: var(--acpm-verde-medio);
    }
    .acpm-dropdown .dropdown-item.text-danger:hover {
        background-color: #5c0a0a;
    }

    /* Badge de rol */
    .acpm-badge-rol {
        background-color: var(--acpm-verde-medio);
        color: #fff;
        font-size: .75rem;
        padding: .35em .65em;
        border-radius: 20px;
    }

    /* Avatar circular con iniciales */
    .acpm-avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background-color: var(--acpm-avatar-bg);
        color: #fff;
        font-size: .78rem;
        font-weight: 700;
        flex-shrink: 0;
    }

    .acpm-nombre-usuario {
        max-width: 140px;
        font-size: .875rem;
        color: var(--acpm-texto-claro);
    }
</style>