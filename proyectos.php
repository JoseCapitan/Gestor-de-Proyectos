<?php include('includes/header.php'); ?>
<?php include('includes/conexion.php'); ?>
<?php include('includes/proteger.php'); ?>

<h2 class="mb-4">Listado de Proyectos</h2>

<!-- Botón para crear nuevo proyecto -->
<div class="mb-3 text-end">
    <a href="nuevo_proyecto.php" class="btn btn-success">+ Nuevo Proyecto</a>
</div>

<?php
// Obtenemos el ID del usuario conectado y comprobamos si es admin
$usuario_id = $_SESSION['usuario_id'];
$es_admin = ($_SESSION['rol'] === 'admin');

// Consulta para mostrar todos los proyectos si es admin, o solo los propios si no lo es
if ($es_admin) {
    $sql = "
        SELECT proyectos.*, usuarios.nombre AS usuario_nombre
        FROM proyectos
        JOIN usuarios ON proyectos.usuario_id = usuarios.id
    ";
} else {
    $sql = "SELECT * FROM proyectos WHERE usuario_id = $usuario_id";
}

$resultado = $conexion->query($sql);
?>

<!-- Buscador en vivo (funciona con JS) -->
<div class="mb-3">
    <input type="text" id="buscador-proyectos" class="form-control" placeholder="🔍 Buscar proyectos...">
</div>

<!-- Tabla con la lista de proyectos -->
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre del Proyecto</th>
            <th>Fecha de Inicio</th>
            <th>Fecha de Fin</th>
            <th>Estado</th>
            <?php if ($es_admin): ?>
                <th>Asignado a</th>
            <?php endif; ?>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while($proyecto = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?php echo $proyecto['id']; ?></td>
                <td><?php echo $proyecto['nombre']; ?></td>
                <td><?php echo $proyecto['fecha_inicio']; ?></td>
                <td><?php echo $proyecto['fecha_fin']; ?></td>
                <td>
                    <?php
                    // Asignamos un color a cada estado
                    $estado = $proyecto['estado'];
                    $badge = match ($estado) {
                        'Pendiente' => 'warning',
                        'En curso' => 'info',
                        'Completado' => 'success',
                        default => 'secondary'
                    };
                    ?>
                    <span class="badge bg-<?php echo $badge; ?>"><?php echo $estado; ?></span>
                </td>

                <?php if ($es_admin): ?>
                    <td><?php echo $proyecto['usuario_nombre']; ?></td>
                <?php endif; ?>

                <!-- Acciones disponibles para todos los usuarios -->
                <td>
                    <a href="detalle_proyecto.php?id=<?php echo $proyecto['id']; ?>" class="btn btn-sm btn-info">Ver</a>
                    <a href="editar_proyecto.php?id=<?php echo $proyecto['id']; ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="eliminar_proyecto.php?id=<?php echo $proyecto['id']; ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('¿Estás seguro de que quieres eliminar este proyecto?');">Eliminar</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include('includes/footer.php'); ?>
