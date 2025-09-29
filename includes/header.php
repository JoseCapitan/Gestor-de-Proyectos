<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestor de Proyectos</title>

    <!-- Estilos de Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Mi archivo CSS personalizado -->
    <link rel="stylesheet" href="/gestor_proyectos/css/estilos.css">
</head>
<body>

<?php
// Iniciar sesión si aún no está activa (evita errores por múltiples session_start)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Solo mostramos la barra de navegación si el usuario ha iniciado sesión
if (isset($_SESSION['usuario'])):
    $es_admin = isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';
?>

<!-- Barra de navegación -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Gestor de Proyectos</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContenido">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarContenido">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="proyectos.php">Ver Proyectos</a></li>
                <li class="nav-item"><a class="nav-link" href="tareas.php">Ver Tareas</a></li>

                <?php if ($es_admin): ?>
                    <li class="nav-item"><a class="nav-link" href="panel_admin.php">Panel Admin</a></li>
                <?php endif; ?>
            </ul>

            <!-- Nombre del usuario conectado -->
            <span class="navbar-text me-3 text-white">
                Bienvenido, <?php echo $_SESSION['usuario']; ?>
            </span>

            <!-- Botones de cerrar sesión y eliminar cuenta -->
            <div class="d-flex align-items-center">
                <a href="logout.php" class="btn btn-outline-light me-2">Cerrar sesión</a>
                <a href="eliminar_cuenta.php"
                   class="btn btn-outline-danger"
                   onclick="return confirm('¿Seguro que deseas eliminar tu cuenta? Esta acción no se puede deshacer.');">Eliminar cuenta
                </a>
            </div>
        </div>
    </div>
</nav>

<?php endif; ?>

<!-- Contenedor principal donde irá el contenido de cada página -->
<div class="container mt-4">



