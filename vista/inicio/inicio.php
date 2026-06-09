<?php
/**
 * vista/inicio/inicio.php
 *
 * Dashboard principal de ACPM.
 * Esta vista SOLO muestra datos; NO ejecuta queries.
 * Los datos llegan desde InicioControlador.php en $datosDash.
 *
 * Requiere: session_start() ya ejecutado en el controlador.
 */

// Protección directa: esta vista no debe abrirse sin pasar por el controlador
if (!isset($_SESSION['idUsuario'])) {
    header('Location: ../../controlador/inicio/InicioControlador.php');
    exit();
}

$rol       = $_SESSION['rol'];
$nombre    = htmlspecialchars($_SESSION['nombre']);
$mesActual = strftime('%B %Y'); // Ej: "junio 2025"
// strftime puede no estar disponible en PHP 8.1+; alternativa:
$mesActual = (new DateTime())->format('F Y');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio — ACPM</title>

    <!-- Bootstrap 5.3.3 -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- CSS propio del proyecto -->
    <link rel="stylesheet" href="../../css/index.css">

    <style>
        :root {
            --acpm-verde-oscuro : #003d1f;
            --acpm-verde-medio  : #006633;
            --acpm-verde-claro  : #00a651;
            --acpm-bg           : #f4f7f4;
        }

        body {
            background-color: var(--acpm-bg);
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        /* ── Cards de métrica ── */
        .card-metrica {
            border: none;
            border-radius: 12px;
            border-left: 5px solid var(--acpm-verde-claro);
            box-shadow: 0 2px 8px rgba(0,0,0,.07);
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .card-metrica:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(0,0,0,.12);
        }
        .card-metrica .icono-metrica {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }
        .card-metrica .valor-metrica {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1;
            color: var(--acpm-verde-oscuro);
        }
        .card-metrica .etiqueta-metrica {
            font-size: .8rem;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        /* Colores de badge de estado */
        .badge-APROBADA   { background-color: #198754; }
        .badge-PENDIENTE  { background-color: #ffc107; color: #212529 !important; }
        .badge-RECHAZADA  { background-color: #dc3545; }

        /* Barra de progreso horas */
        .barra-horas .progress {
            height: 10px;
            border-radius: 99px;
        }
        .barra-horas .progress-bar {
            background-color: var(--acpm-verde-claro);
        }

        /* Tabla de actividad reciente */
        .tabla-reciente thead th {
            background-color: var(--acpm-verde-oscuro);
            color: #fff;
            font-size: .82rem;
            font-weight: 500;
        }
        .tabla-reciente tbody tr:hover {
            background-color: #e8f5e9;
        }

        /* Título de sección */
        .seccion-titulo {
            font-size: 1rem;
            font-weight: 600;
            color: var(--acpm-verde-oscuro);
            border-left: 4px solid var(--acpm-verde-claro);
            padding-left: .6rem;
        }

        /* Saludo hero */
        .hero-saludo {
            background: linear-gradient(135deg, var(--acpm-verde-oscuro), var(--acpm-verde-medio));
            border-radius: 14px;
            color: #fff;
            padding: 1.5rem 2rem;
        }
    </style>
</head>
<body>

<!-- ══════════════════════════════════════════════
     NAVBAR (parcial reutilizable)
     ══════════════════════════════════════════════ -->
<?php include '../../vista/parciales/navbar.php'; ?>

<!-- ══════════════════════════════════════════════
     CONTENIDO PRINCIPAL
     ══════════════════════════════════════════════ -->
<main class="container-fluid px-4 py-4" style="max-width: 1400px;">

    <!-- Hero / Saludo ------------------------------------------------- -->
    <div class="hero-saludo mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h4 class="mb-1 fw-bold">
                Bienvenido, <?= $nombre ?> <span class="fs-4">👋</span>
            </h4>
            <p class="mb-0 opacity-75 small">
                <?php
                $etiquetasRol = [
                    'Instructor'      => 'Panel del Instructor',
                    'Coordinador'     => 'Panel del Coordinador Académico',
                    'Lider_academico' => 'Panel del Líder Académico',
                ];
                echo $etiquetasRol[$rol] ?? 'Panel de Control';
                ?>
                &nbsp;·&nbsp; <?= ucfirst(mb_strtolower($mesActual)) ?>
            </p>
        </div>
        <div class="text-end">
            <span class="badge rounded-pill bg-white text-success fw-semibold px-3 py-2">
                <i class="bi bi-calendar3 me-1"></i>
                <?= date('d/m/Y') ?>
            </span>
        </div>
    </div>

    <!-- ================================================================
         DASHBOARD INSTRUCTOR
         ================================================================ -->
    <?php if ($rol === 'Instructor'): ?>
        <?php
        $estados      = $datosDash['estados'];
        $horas        = $datosDash['horas'];
        $ultRegistros = $datosDash['ultRegistros'];
        $pctEjecucion = $horas['programadas'] > 0
            ? min(100, round(($horas['ejecutadas'] / $horas['programadas']) * 100))
            : 0;
        ?>

        <!-- Tarjetas de métricas -->
        <div class="row g-3 mb-4">

            <div class="col-sm-6 col-xl-3">
                <div class="card card-metrica p-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="icono-metrica bg-warning bg-opacity-15 text-warning">
                            <i class="bi bi-hourglass-split"></i>
                        </span>
                        <div>
                            <div class="valor-metrica"><?= $estados['PENDIENTE'] ?></div>
                            <div class="etiqueta-metrica">Pendientes</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card card-metrica p-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="icono-metrica bg-success bg-opacity-15 text-success">
                            <i class="bi bi-check-circle"></i>
                        </span>
                        <div>
                            <div class="valor-metrica"><?= $estados['APROBADA'] ?></div>
                            <div class="etiqueta-metrica">Aprobadas</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card card-metrica p-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="icono-metrica bg-danger bg-opacity-15 text-danger">
                            <i class="bi bi-x-circle"></i>
                        </span>
                        <div>
                            <div class="valor-metrica"><?= $estados['RECHAZADA'] ?></div>
                            <div class="etiqueta-metrica">Rechazadas</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card card-metrica p-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="icono-metrica bg-primary bg-opacity-15 text-primary">
                            <i class="bi bi-journal-check"></i>
                        </span>
                        <div>
                            <div class="valor-metrica"><?= $estados['total'] ?></div>
                            <div class="etiqueta-metrica">Total Registros</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Progreso de horas del mes -->
        <div class="card border-0 shadow-sm rounded-3 mb-4 p-3 barra-horas">
            <p class="seccion-titulo mb-3">Horas del mes — <?= ucfirst(mb_strtolower($mesActual)) ?></p>
            <div class="row align-items-center g-3">
                <div class="col-md-8">
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>Ejecutadas: <strong><?= $horas['ejecutadas'] ?>h</strong></span>
                        <span>Programadas: <strong><?= $horas['programadas'] ?>h</strong></span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar"
                             role="progressbar"
                             style="width: <?= $pctEjecucion ?>%"
                             aria-valuenow="<?= $pctEjecucion ?>"
                             aria-valuemin="0"
                             aria-valuemax="100">
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <span class="display-6 fw-bold text-success"><?= $pctEjecucion ?>%</span>
                    <p class="text-muted small mb-0">de cumplimiento</p>
                </div>
            </div>
        </div>

        <!-- Últimos registros -->
        <div class="card border-0 shadow-sm rounded-3 p-3">
            <p class="seccion-titulo mb-3">Actividad reciente</p>
            <?php if (empty($ultRegistros)): ?>
                <p class="text-muted text-center py-3">
                    <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                    Aún no tienes registros de horas.
                    <a href="../../vista/registro/registroHoras.php">Registrar ahora</a>
                </p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table tabla-reciente table-hover table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Ficha</th>
                                <th>Competencia</th>
                                <th class="text-center">Horas</th>
                                <th class="text-center">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($ultRegistros as $reg): ?>
                            <tr>
                                <td><?= htmlspecialchars(date('d/m/Y', strtotime($reg['fecha']))) ?></td>
                                <td><?= htmlspecialchars($reg['numFicha']) ?></td>
                                <td class="text-truncate" style="max-width:200px">
                                    <?= htmlspecialchars($reg['competencia'] ?? '—') ?>
                                </td>
                                <td class="text-center"><?= htmlspecialchars($reg['horasRegistradas']) ?>h</td>
                                <td class="text-center">
                                    <span class="badge badge-<?= $reg['estado'] ?>">
                                        <?= $reg['estado'] ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    <!-- ================================================================
         DASHBOARD COORDINADOR
         ================================================================ -->
    <?php elseif ($rol === 'Coordinador'): ?>
        <?php
        $totalPendientes = $datosDash['totalPendientes'];
        $resumenMes      = $datosDash['resumenMes'];
        $ultPendientes   = $datosDash['ultPendientes'];
        ?>

        <div class="row g-3 mb-4">

            <div class="col-sm-6 col-xl-4">
                <div class="card card-metrica p-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="icono-metrica bg-warning bg-opacity-15 text-warning">
                            <i class="bi bi-hourglass-split"></i>
                        </span>
                        <div>
                            <div class="valor-metrica"><?= $totalPendientes ?></div>
                            <div class="etiqueta-metrica">Pendientes por revisar</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-4">
                <div class="card card-metrica p-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="icono-metrica bg-success bg-opacity-15 text-success">
                            <i class="bi bi-check2-all"></i>
                        </span>
                        <div>
                            <div class="valor-metrica"><?= $resumenMes['APROBADA'] ?></div>
                            <div class="etiqueta-metrica">Aprobadas este mes</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-4">
                <div class="card card-metrica p-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="icono-metrica bg-danger bg-opacity-15 text-danger">
                            <i class="bi bi-slash-circle"></i>
                        </span>
                        <div>
                            <div class="valor-metrica"><?= $resumenMes['RECHAZADA'] ?></div>
                            <div class="etiqueta-metrica">Rechazadas este mes</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pendientes recientes -->
        <div class="card border-0 shadow-sm rounded-3 p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <p class="seccion-titulo mb-0">Registros pendientes recientes</p>
                <a href="../../vista/aprobacion/pendientes.php" class="btn btn-sm btn-outline-success">
                    Ver todos <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <?php if (empty($ultPendientes)): ?>
                <p class="text-muted text-center py-3">
                    <i class="bi bi-check-circle fs-4 d-block mb-2 text-success"></i>
                    No hay registros pendientes. ¡Todo al día!
                </p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table tabla-reciente table-hover table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Instructor</th>
                                <th>Fecha</th>
                                <th>Ficha</th>
                                <th class="text-center">Horas</th>
                                <th class="text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($ultPendientes as $pend): ?>
                            <tr>
                                <td><?= htmlspecialchars($pend['instructor']) ?></td>
                                <td><?= htmlspecialchars(date('d/m/Y', strtotime($pend['fecha']))) ?></td>
                                <td><?= htmlspecialchars($pend['numFicha']) ?></td>
                                <td class="text-center"><?= htmlspecialchars($pend['horasRegistradas']) ?>h</td>
                                <td class="text-center">
                                    <a href="../../vista/aprobacion/revisar.php?id=<?= (int)$pend['idAprobacion'] ?>"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-eye me-1"></i>Revisar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    <!-- ================================================================
         DASHBOARD LÍDER ACADÉMICO
         ================================================================ -->
    <?php elseif ($rol === 'Lider_academico'): ?>
        <?php
        $resumenGlobal = $datosDash['resumenGlobal'];
        $ultReportes   = $datosDash['ultReportes'];
        ?>

        <div class="row g-3 mb-4">

            <div class="col-sm-6 col-xl-3">
                <div class="card card-metrica p-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="icono-metrica bg-success bg-opacity-15 text-success">
                            <i class="bi bi-clock-fill"></i>
                        </span>
                        <div>
                            <div class="valor-metrica"><?= number_format($resumenGlobal['horasAprobadas'], 0) ?>h</div>
                            <div class="etiqueta-metrica">Horas aprobadas este mes</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card card-metrica p-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="icono-metrica bg-primary bg-opacity-15 text-primary">
                            <i class="bi bi-people-fill"></i>
                        </span>
                        <div>
                            <div class="valor-metrica"><?= $resumenGlobal['instructoresActivos'] ?></div>
                            <div class="etiqueta-metrica">Instructores activos</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card card-metrica p-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="icono-metrica bg-info bg-opacity-15 text-info">
                            <i class="bi bi-card-list"></i>
                        </span>
                        <div>
                            <div class="valor-metrica"><?= $resumenGlobal['fichasActivas'] ?></div>
                            <div class="etiqueta-metrica">Fichas con actividad</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card card-metrica p-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="icono-metrica bg-secondary bg-opacity-15 text-secondary">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                        </span>
                        <div>
                            <div class="valor-metrica"><?= $resumenGlobal['totalReportes'] ?></div>
                            <div class="etiqueta-metrica">Reportes generados</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Accesos rápidos -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <a href="../../vista/reporte/generarReporte.php"
                   class="card border-0 shadow-sm rounded-3 p-3 text-decoration-none text-dark d-flex flex-row align-items-center gap-3 card-metrica">
                    <span class="icono-metrica bg-success bg-opacity-15 text-success fs-3">
                        <i class="bi bi-plus-circle"></i>
                    </span>
                    <div>
                        <div class="fw-semibold">Generar Reporte</div>
                        <div class="small text-muted">Exportar datos del período</div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="../../vista/seguimiento/cumplimiento.php"
                   class="card border-0 shadow-sm rounded-3 p-3 text-decoration-none text-dark d-flex flex-row align-items-center gap-3 card-metrica">
                    <span class="icono-metrica bg-primary bg-opacity-15 text-primary fs-3">
                        <i class="bi bi-graph-up-arrow"></i>
                    </span>
                    <div>
                        <div class="fw-semibold">Seguimiento</div>
                        <div class="small text-muted">Ver cumplimiento por instructor</div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="../../vista/reporte/historialReportes.php"
                   class="card border-0 shadow-sm rounded-3 p-3 text-decoration-none text-dark d-flex flex-row align-items-center gap-3 card-metrica">
                    <span class="icono-metrica bg-secondary bg-opacity-15 text-secondary fs-3">
                        <i class="bi bi-archive"></i>
                    </span>
                    <div>
                        <div class="fw-semibold">Historial</div>
                        <div class="small text-muted">Reportes anteriores</div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Últimos reportes -->
        <div class="card border-0 shadow-sm rounded-3 p-3">
            <p class="seccion-titulo mb-3">Últimos reportes generados</p>
            <?php if (empty($ultReportes)): ?>
                <p class="text-muted text-center py-3">
                    <i class="bi bi-file-earmark-x fs-4 d-block mb-2"></i>
                    Aún no se han generado reportes.
                </p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table tabla-reciente table-hover table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Período</th>
                                <th>Generado por</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($ultReportes as $rep): ?>
                            <tr>
                                <td><?= (int)$rep['idReporte'] ?></td>
                                <td><?= htmlspecialchars($rep['periodo']) ?></td>
                                <td><?= htmlspecialchars($rep['lider']) ?></td>
                                <td><?= htmlspecialchars(date('d/m/Y', strtotime($rep['fechaGeneracion']))) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    <?php endif; ?>
    <!-- FIN bloques de rol -->

</main>

<!-- Bootstrap 5.3.3 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- JS propio del proyecto -->
<script src="../../js/index.js"></script>

</body>
</html>