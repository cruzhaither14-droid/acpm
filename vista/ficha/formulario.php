<?php
session_start();

// ── 1. Validar sesión ─────────────────────────────────────────────────────────
if (!isset($_SESSION['idUsuario']) || !isset($_SESSION['rol'])) {
    header('Location: ../../index.php');
    exit();
}
/**
 * formulario.php — Crear / Editar Ficha
 */
$modoEdicion = isset($ficha) && $ficha !== null;
$titulo      = $modoEdicion ? 'Editar Ficha' : 'Nueva Ficha';
$jornadas    = ['Diurna', 'Nocturna', 'Madrugada', 'Fines de semana'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?> — ACPM</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../../css/index.css">
</head>
<body>

<?php include '../../vista/parciales/navbar.php'; ?>

<div class="container py-4" style="max-width: 680px;">

    <div class="d-flex align-items-center mb-4 gap-2">
        <a href="FichaControlador.php?accion=listar" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h4 class="fw-bold mb-0">
            <i class="bi bi-folder-plus me-2 text-success"></i><?= $titulo ?>
        </h4>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="../../controlador/ficha/FichaControlador.php?accion=guardar" novalidate>

                <?php if ($modoEdicion): ?>
                    <input type="hidden" name="edicion" value="1">
                <?php endif; ?>

                <div class="row g-3">

                    <!-- N° Ficha -->
                    <div class="col-md-6">
                        <label for="numFicha" class="form-label fw-semibold">
                            N° Ficha <span class="text-danger">*</span>
                        </label>
                        <input type="number" id="numFicha" name="numFicha"
                               class="form-control" min="1"
                               value="<?= htmlspecialchars($ficha['numFicha'] ?? '') ?>"
                               <?= $modoEdicion ? 'readonly' : 'required' ?>>
                        <?php if ($modoEdicion): ?>
                            <small class="text-muted">El número de ficha no puede modificarse.</small>
                        <?php endif; ?>
                    </div>

                    <!-- Programa -->
                    <div class="col-md-6">
                        <label for="codPrograma" class="form-label fw-semibold">
                            Programa <span class="text-danger">*</span>
                        </label>
                        <select id="codPrograma" name="codPrograma" class="form-select" required>
                            <option value="">— Seleccione —</option>
                            <?php foreach ($programas as $prog): ?>
                                <option value="<?= htmlspecialchars($prog['codPrograma']) ?>"
                                    <?= ($ficha['codPrograma'] ?? '') === $prog['codPrograma'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($prog['codPrograma'] . ' — ' . $prog['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Fecha Inicio -->
                    <div class="col-md-6">
                        <label for="fechaInicio" class="form-label fw-semibold">
                            Fecha de Inicio <span class="text-danger">*</span>
                        </label>
                        <input type="date" id="fechaInicio" name="fechaInicio"
                               class="form-control"
                               value="<?= htmlspecialchars($ficha['fechaInicio'] ?? '') ?>"
                               required>
                    </div>

                    <!-- Fecha Fin -->
                    <div class="col-md-6">
                        <label for="fechaFin" class="form-label fw-semibold">
                            Fecha de Fin <span class="text-danger">*</span>
                        </label>
                        <input type="date" id="fechaFin" name="fechaFin"
                               class="form-control"
                               value="<?= htmlspecialchars($ficha['fechaFin'] ?? '') ?>"
                               required>
                    </div>

                    <!-- Jornada -->
                    <div class="col-md-6">
                        <label for="jornada" class="form-label fw-semibold">
                            Jornada <span class="text-danger">*</span>
                        </label>
                        <select id="jornada" name="jornada" class="form-select" required>
                            <option value="">— Seleccione —</option>
                            <?php foreach ($jornadas as $j): ?>
                                <option value="<?= $j ?>"
                                    <?= ($ficha['jornada'] ?? '') === $j ? 'selected' : '' ?>>
                                    <?= $j ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Municipio -->
                    <div class="col-md-6">
                        <label for="municipio" class="form-label fw-semibold">
                            Municipio <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="municipio" name="municipio"
                               class="form-control" maxlength="100"
                               placeholder="Ej: Bogotá D.C."
                               value="<?= htmlspecialchars($ficha['municipio'] ?? '') ?>"
                               required>
                    </div>

                    <!-- Estado (solo en edición) -->
                    <?php if ($modoEdicion): ?>
                    <div class="col-md-6">
                        <label for="estado" class="form-label fw-semibold">Estado</label>
                        <select id="estado" name="estado" class="form-select">
                            <option value="activa"   <?= ($ficha['estado'] ?? '') === 'activa'   ? 'selected' : '' ?>>Activa</option>
                            <option value="inactiva" <?= ($ficha['estado'] ?? '') === 'inactiva' ? 'selected' : '' ?>>Inactiva</option>
                        </select>
                    </div>
                    <?php endif; ?>

                </div><!-- /row -->

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-floppy-fill me-1"></i>
                        <?= $modoEdicion ? 'Actualizar' : 'Guardar' ?>
                    </button>
                    <a href="../../controlador/ficha/FichaControlador.php?accion=listar" class="btn btn-outline-secondary">
                        Cancelar
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Validación de fechas en el cliente
document.querySelector('form').addEventListener('submit', function (e) {
    const inicio = document.getElementById('fechaInicio').value;
    const fin    = document.getElementById('fechaFin').value;
    if (inicio && fin && fin <= inicio) {
        e.preventDefault();
        alert('La fecha de fin debe ser posterior a la fecha de inicio.');
    }
});

// Validación Bootstrap
(() => {
    'use strict';
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
})();
</script>
</body>
</html>