<?php
session_start();
$error = $_SESSION['error'] ?? null;
unset($_SESSION['error']);

// Si ya está logueado, redirigir directo al inicio
if (isset($_SESSION['idUsuario'])) {
    header('Location: ../../vista/inicio/inicio.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACPM — Login</title>
    <link rel="icon" href="../../img/logo_ACPM/logo.webp">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="../../css/index.css">
</head>
<body class="min-vh-100 d-flex flex-column">

    <div class="container d-flex align-items-center justify-content-center flex-grow-1 cont-formulario">
        <div class="card shadow-sm login-card p-4 p-md-5">

            <!-- Cabecera -->
            <div class="text-center mb-4">
                <div class="icono-logo mx-auto mb-3">
                    <img src="../../img/logo_ACPM/logo.webp" alt="ACPM" width="35"
                        style="filter: brightness(0) invert(1);">
                </div>
                <h2 class="fw-medium fs-4">ACPM</h2>
                <p class="text-muted small mb-0">Sena</p>
            </div>

            <!-- Alerta de error -->
            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show py-2 small" role="alert">
                    <?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Formulario -->
            <form action="../../controlador/usuario/UsuarioControlador.php" method="POST">

                <div class="mb-3">
                    <label for="rolSelect" class="form-label small">Seleccione su Rol</label>
                    <select class="form-select" id="rolSelect" name="rol" required>
                        <option value="" disabled selected>-- Seleccione --</option>
                        <option value="Instructor">Instructor</option>
                        <option value="Coordinador">Coordinador</option>
                        <option value="Lider_academico">Líder académico</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="inputUsuario" class="form-label small">Correo electrónico</label>
                    <input type="email" class="form-control" id="inputUsuario" name="correo"
                        placeholder="correo@sena.edu.co" required>
                    <div class="form-text">Tu cuenta se encuentra protegida.</div>
                </div>

                <div class="mb-4">
                    <label for="inputPassword" class="form-label small">Contraseña</label>
                    <input type="password" class="form-control" id="inputPassword" name="contrasena"
                        placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Ingresar</button>
            </form>

            <p class="text-center text-muted mt-3 mb-0" style="font-size: 12px;">ACPM — SENA</p>
        </div>
    </div>

    <script src="../../js/index.js"></script>
</body>
</html>