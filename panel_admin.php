<?php include('includes/header.php'); ?>
<?php include('includes/conexion.php'); ?>
<?php include('includes/proteger.php'); ?>

<?php
// Solo los administradores pueden acceder a este panel
if ($_SESSION['rol'] !== 'admin') {
    echo '<div class="alert alert-danger">Acceso restringido. Solo para administradores.</div>';
    include('includes/footer.php');
    exit;
}

// Mostramos mensajes según lo que haya ocurrido (borrado, errores, etc.)
if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case 'usuario_borrado':
            echo '<div class="alert alert-success">Usuario eliminado correctamente.</div>';
            break;
        case 'sin_id':
            echo '<div class="alert alert-warning">ID de usuario no especificado.</div>';
            break;
        case 'no_autoborrado':
            echo '<div class="alert alert-info">No puedes eliminar tu propia cuenta mientras estás conectado.</div>';
            break;
    }
}

// Consulta para obtener los usuarios con cantidad de proyectos y tareas activas (excluye completados)
$sql = "
    SELECT 
        u.id,
        u.nombre,
        u.email,
        COUNT(DISTINCT CASE WHEN p.estado != 'Completado' THEN p.id END) AS total_proyectos,
        COUNT(DISTINCT CASE WHEN t.estado != 'Completado' THEN t.id END) AS total_tareas
    FROM usuarios u
    LEFT JOIN proyectos p ON p.usuario_id = u.id
    LEFT JOIN tareas t ON t.usuario_id = u.id
    GROUP BY u.id, u.nombre, u.email
    ORDER BY u.nombre
";

$resultado = $conexion->query($sql);
?>

<h2 class="mb-4">Panel de Control del Administrador</h2>

<!-- Tabla de usuarios con sus proyectos y tareas activas -->
<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>Nombre</th>
            <th>Email</th>
            <th>Proyectos activos</th>
            <th>Tareas activas</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($usuario = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?php echo $usuario['nombre']; ?></td>
                <td><?php echo $usuario['email']; ?></td>
                <td><?php echo $usuario['total_proyectos']; ?></td>
                <td><?php echo $usuario['total_tareas']; ?></td>
                <td>
                    <?php if ($usuario['id'] != $_SESSION['usuario_id']): ?>
                        <a href="borrar_usuario.php?id=<?php echo $usuario['id']; ?>"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('¿Seguro que deseas eliminar a <?php echo $usuario['nombre']; ?>?');">
                            🗑️
                        </a>
                    <?php else: ?>
                        <span class="text-muted">—</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<a href="dashboard.php" class="btn btn-secondary mt-4">Volver a Inicio</a>

<?php include('includes/footer.php'); ?>
