<?php
session_start();

// ── 1. Validar sesión ─────────────────────────────────────────────────────────
if (!isset($_SESSION['idUsuario']) || !isset($_SESSION['rol'])) {
    header('Location: ../../index.php');
    exit();
}
/**
 * formulario.php — Crear / Editar Programa
 * La variable $programa es null en modo creación.
 */
$modoEdicion = isset($programa) && $programa !== null;
$titulo      = $modoEdicion ? 'Editar Programa' : 'Nuevo Programa';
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

<div class="container py-4" style="max-width: 600px;">

    <div class="d-flex align-items-center mb-4 gap-2">
        <a href="ProgramaControlador.php?accion=listar" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h4 class="fw-bold mb-0">
            <i class="bi bi-journal-plus me-2 text-success"></i><?= $titulo ?>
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
            <!-- <form method="POST" action="ProgramaControlador.php?accion=guardar" novalidate> -->
            <!-- <form method="POST" action="../../controlador/programa/ProgramaControlador.php?accion=guardar"> -->
            <form method="POST"
                action="../../controlador/programa/ProgramaControlador.php?accion=guardar"
                novalidate>

                 <?php if ($modoEdicion): ?>
                    <input type="hidden" name="edicion" value="1">
                <?php endif; ?>

                <!-- Código del Programa -->
                <div class="mb-3">
                    <label for="codPrograma" class="form-label fw-semibold">
                        Código del Programa <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           id="codPrograma"
                           name="codPrograma"
                           class="form-control"
                           maxlength="20"
                           placeholder="Ej: 228106"
                           value="<?= htmlspecialchars($programa['codPrograma'] ?? '') ?>"
                           <?= $modoEdicion ? 'readonly' : 'required' ?>>
                    <?php if ($modoEdicion): ?>
                        <small class="text-muted">El código no puede modificarse una vez creado.</small>
                    <?php endif; ?>
                </div>

                <!-- Nombre -->
                <div class="mb-3">
                    <label for="nombre" class="form-label fw-semibold">
                        Nombre del Programa <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           id="nombre"
                           name="nombre"
                           class="form-control"
                           maxlength="200"
                           placeholder="Ej: Análisis y Desarrollo de Software"
                           value="<?= htmlspecialchars($programa['nombre'] ?? '') ?>"
                           required>
                </div>

                <!-- Versión -->
                <div class="mb-4">
                    <label for="version" class="form-label fw-semibold">
                        Versión <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           id="version"
                           name="version"
                           class="form-control"
                           maxlength="10"
                           placeholder="Ej: 1"
                           value="<?= htmlspecialchars($programa['version'] ?? '') ?>"
                           required>
                </div>

                <div class="d-flex gap-2">
                   <button type="submit" class="btn btn-success">
                        <i class="bi bi-floppy-fill me-1"></i>
                        <?= $modoEdicion ? 'Actualizar' : 'Guardar' ?>
                    </button>
                    <!-- <a href="ProgramaControlador.php?accion=listar" class="btn btn-outline-secondary"> -->
                    <a href="../../controlador/programa/ProgramaControlador.php?accion=listar">
                        Cancelar
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Validación HTML5 con Bootstrap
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