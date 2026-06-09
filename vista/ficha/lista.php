<?php
session_start();

// ── 1. Validar sesión ─────────────────────────────────────────────────────────
if (!isset($_SESSION['idUsuario']) || !isset($_SESSION['rol'])) {
    header('Location: ../../index.php');
    exit();
}
/**
 * lista.php — Vista listado de Fichas
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fichas — ACPM</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../../css/index.css">
</head>
<body>

<?php include '../../vista/parciales/navbar.php'; ?>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">
            <i class="bi bi-folder2-open me-2 text-success"></i>Fichas de Formación
        </h4>
        <a href="../../controlador/ficha/FichaControlador.php?accion=crear" class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i> Nueva Ficha
        </a>
    </div>

    <?php
    $errorParam = $_GET['error'] ?? '';
    $exitoParam = $_GET['exito'] ?? '';
    $mensajesError = [
        'tiene_instructores' => 'No se puede desactivar: la ficha tiene instructores asignados.',
        'tiene_registros'    => 'No se puede desactivar: la ficha tiene registros de horas asociados.',
        'fallo_desactivar'   => 'Ocurrió un error al desactivar la ficha.',
        'fallo_guardar'      => 'Ocurrió un error al guardar la ficha.',
        'no_encontrada'      => 'La ficha solicitada no existe.',
    ];
    $mensajesExito = [
        'guardado'    => 'Ficha guardada correctamente.',
        'desactivada' => 'Ficha desactivada correctamente.',
    ];
    ?>

    <?php if ($errorParam && isset($mensajesError[$errorParam])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?= htmlspecialchars($mensajesError[$errorParam]) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($exitoParam && isset($mensajesExito[$exitoParam])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?= htmlspecialchars($mensajesExito[$exitoParam]) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>N° Ficha</th>
                            <th>Programa</th>
                            <th>Jornada</th>
                            <th>Municipio</th>
                            <th>Inicio</th>
                            <th>Fin</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($fichas)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                                No hay fichas registradas aún.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($fichas as $f): ?>
                        <tr class="<?= $f['estado'] === 'inactiva' ? 'table-secondary text-muted' : '' ?>">
                            <td><strong><?= htmlspecialchars($f['numFicha']) ?></strong></td>
                            <td><?= htmlspecialchars($f['nombrePrograma']) ?></td>
                            <td><?= htmlspecialchars($f['jornada']) ?></td>
                            <td><?= htmlspecialchars($f['municipio']) ?></td>
                            <td><?= htmlspecialchars($f['fechaInicio']) ?></td>
                            <td><?= htmlspecialchars($f['fechaFin']) ?></td>
                            <td class="text-center">
                                <?php if ($f['estado'] === 'activa'): ?>
                                    <span class="badge bg-success">Activa</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactiva</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="FichaControlador.php?accion=editar&num=<?= intval($f['numFicha']) ?>"
                                   class="btn btn-sm btn-outline-primary me-1" title="Editar">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <?php if ($f['estado'] === 'activa'): ?>
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Desactivar"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalDesactivar"
                                        data-num="<?= intval($f['numFicha']) ?>">
                                    <i class="bi bi-slash-circle-fill"></i>
                                </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal confirmación desactivar -->
<div class="modal fade" id="modalDesactivar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="bi bi-slash-circle-fill me-2"></i>Confirmar desactivación
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                ¿Deseas desactivar la ficha <strong id="numFichaModal"></strong>?
                La ficha no aparecerá para nuevos registros, pero se conservarán sus datos históricos.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a id="btnConfirmarDesactivar" href="#" class="btn btn-warning text-dark">
                    <i class="bi bi-slash-circle-fill me-1"></i>Desactivar
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('modalDesactivar').addEventListener('show.bs.modal', function (event) {
    const num = event.relatedTarget.getAttribute('data-num');
    document.getElementById('numFichaModal').textContent = num;
    document.getElementById('btnConfirmarDesactivar').href =
        'FichaControlador.php?accion=desactivar&num=' + num;
});
</script>
</body>
</html>