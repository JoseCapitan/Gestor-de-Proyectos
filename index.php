<?php include('includes/header.php'); ?>

<!-- Título principal de la aplicación -->
<h1 class="text-center mt-4">Gestor de Proyectos para Equipos de Trabajo</h1>

<!-- Descripción breve de la utilidad de la aplicación -->
<p class="text-center">
    Esta aplicación permite crear, gestionar y organizar proyectos colaborativos y sus tareas 
    de forma sencilla y eficiente.
</p>

<!-- Botones de acceso según si hay sesión iniciada o no -->
<div class="text-center mt-5">
    <?php if (!isset($_SESSION['usuario'])): ?>
        <!-- Si no hay sesión, mostrar botones para iniciar sesión o registrarse -->
        <a href="login.php" class="btn btn-primary me-2">Iniciar sesión</a>
        <a href="registro.php" class="btn btn-outline-secondary">Registrarse</a>
    <?php else: ?>
        <!-- Si hay sesión activa, ir directo al panel -->
        <a href="dashboard.php" class="btn btn-success">Ir al panel</a>
    <?php endif; ?>
</div>

<?php include('includes/footer.php'); ?>


