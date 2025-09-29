<?php include('includes/header.php'); ?>
<?php include('includes/conexion.php'); ?>
<?php include('includes/proteger.php'); ?>

<?php
// Obtenemos el ID del usuario y su rol desde la sesión
$usuario_id = $_SESSION['usuario_id'];
$es_admin = ($_SESSION['rol'] === 'admin');

// Si el usuario es administrador, puede ver todas las tareas junto con el nombre del usuario asignado
if ($es_admin) {
    $sql = "
        SELECT tareas.*, usuarios.nombre AS usuario_nombre
        FROM tareas
        JOIN usuarios ON tareas.usuario_id = usuarios.id
        ORDER BY tareas.fecha_limite ASC
    ";
} else {
    // Usuario normal solo ve sus propias tareas
    $sql = "
        SELECT * FROM tareas
        WHERE usuario_id = $usuario_id
        ORDER BY fecha_limite ASC
    ";
}

$resultado = $conexion->query($sql);
?>

<h2 class="mb-4">Listado de Tareas</h2>

<?php if ($resultado && $resultado->num_rows > 0): ?>

    <!-- Campo de búsqueda interactiva con JavaScript -->
    <div class="mb-3">
        <input type="text" id="buscador-tareas" class="form-control" placeholder="🔍 Buscar tareas por nombre...">
    </div>

    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>Título</th>
                <th>Descripción</th>
                <th>Fecha Límite</th>
                <th>Estado</th>
                <?php if ($es_admin): ?>
                    <th>Asignado a</th>
                <?php endif; ?>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($tarea = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $tarea['titulo']; ?></td>
                    <td><?php echo $tarea['descripcion']; ?></td>
                    <td><?php echo $tarea['fecha_limite']; ?></td>
                    <td>
                        <?php
                        // Le damos un color distinto a cada estado para distinguir visualmente
                        $estado = $tarea['estado'];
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
                        <td><?php echo $tarea['usuario_nombre']; ?></td>
                    <?php endif; ?>
                    <td>
                        <!-- Botón para editar cada tarea (redirige a editar_tarea.php) -->
                        <a href="editar_tarea.php?id=<?php echo $tarea['id']; ?>&proyecto_id=<?php echo $tarea['proyecto_id']; ?>"
                           class="btn btn-sm btn-outline-warning">
                            ✏️ Editar
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

<?php else: ?>
    <div class="alert alert-info">No hay tareas registradas.</div>
<?php endif; ?>

<a href="dashboard.php" class="btn btn-secondary mt-3">Volver al Panel</a>

<?php include('includes/footer.php'); ?>
