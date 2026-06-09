<?php
session_start();

// ── 1. Validar sesión ─────────────────────────────────────────────────────────
if (!isset($_SESSION['idUsuario']) || !isset($_SESSION['rol'])) {
    header('Location: ../../index.php');
    exit();
}
/**
 * lista.php — Vista listado de Programas
 * Solo renderiza datos enviados desde el controlador.
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programas — ACPM</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../../css/index.css">
</head>
<body>

<?php include '../../vista/parciales/navbar.php'; ?>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">
            <i class="bi bi-journal-bookmark-fill me-2 text-success"></i>Programas de Formación
        </h4>
        <!-- <a href="ProgramaControlador.php?accion=crear" class="btn btn-success"> -->
            <a href="../../controlador/programa/ProgramaControlador.php?accion=crear"
                class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i> Nuevo Programa
        </a>
    </div>

    <?php
    // Mensajes de retroalimentación
    $errorParam = $_GET['error'] ?? '';
    $exitoParam = $_GET['exito'] ?? '';
    $mensajesError = [
        'tiene_fichas'   => 'No se puede eliminar: el programa tiene fichas asociadas.',
        'fallo_eliminar' => 'Ocurrió un error al intentar eliminar el programa.',
        'fallo_guardar'  => 'Ocurrió un error al guardar el programa.',
        'no_encontrado'  => 'El programa solicitado no existe.',
    ];
    $mensajesExito = [
        'guardado'  => 'Programa guardado correctamente.',
        'eliminado' => 'Programa eliminado correctamente.',
    ];
    if ($errorParam && isset($mensajesError[$errorParam])): ?>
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
                            <th>Código</th>
                            <th>Nombre del Programa</th>
                            <th>Versión</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($programas)): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                                No hay programas registrados aún.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($programas as $p): ?>
                        <tr>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($p['codPrograma']) ?></span></td>
                            <td><?= htmlspecialchars($p['nombre']) ?></td>
                            <td><?= htmlspecialchars($p['version']) ?></td>
                            <td class="text-center">
                                <!-- <a href="ProgramaControlador.php?accion=editar&cod=<?= urlencode($p['codPrograma']) ?>" -->
                                <a href="../../controlador/programa/ProgramaControlador.php?accion=editar&cod=<?= urlencode($p['codPrograma']) ?>"
                                   class="btn btn-sm btn-outline-primary me-1"
                                   title="Editar">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Eliminar"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEliminar"
                                        data-cod="<?= htmlspecialchars($p['codPrograma']) ?>"
                                        data-nombre="<?= htmlspecialchars($p['nombre']) ?>">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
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

<!-- Modal confirmación eliminar -->
<div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="modalEliminarLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalEliminarLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Confirmar eliminación
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                ¿Estás seguro de que deseas eliminar el programa
                <strong id="nombrePrograma"></strong>?
                Esta acción no se puede deshacer.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a id="btnConfirmarEliminar" href="#" class="btn btn-danger">
                    <i class="bi bi-trash-fill me-1"></i>Eliminar
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Inyecta el código del programa en el modal de confirmación
document.getElementById('modalEliminar').addEventListener('show.bs.modal', function (event) {
    const btn     = event.relatedTarget;
    const cod     = btn.getAttribute('data-cod');
    const nombre  = btn.getAttribute('data-nombre');
    document.getElementById('nombrePrograma').textContent = nombre;
    document.getElementById('btnConfirmarEliminar').href =
        'ProgramaControlador.php?accion=eliminar&cod=' + encodeURIComponent(cod);
});
</script>
</body>
</html>