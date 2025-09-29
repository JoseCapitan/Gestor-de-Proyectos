<?php include('includes/header.php'); ?>
<?php include('includes/conexion.php'); ?>
<?php include('includes/proteger.php'); ?>

<?php
// Comprobamos si se ha recibido el ID del proyecto por la URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Consulta para obtener los datos del proyecto por su ID
    $sql_proyecto = "SELECT * FROM proyectos WHERE id = $id";
    $resultado_proyecto = $conexion->query($sql_proyecto);

    if ($resultado_proyecto && $resultado_proyecto->num_rows == 1) {
        $proyecto = $resultado_proyecto->fetch_assoc();
        ?>

        <h2 class="mb-4">Detalles del Proyecto</h2>

        <!-- Mostramos la información principal del proyecto -->
        <ul class="list-group mb-4">
            <li class="list-group-item"><strong>Nombre:</strong> <?php echo $proyecto['nombre']; ?></li>
            <li class="list-group-item"><strong>Descripción:</strong> <?php echo $proyecto['descripcion']; ?></li>
            <li class="list-group-item"><strong>Fecha de Inicio:</strong> <?php echo $proyecto['fecha_inicio']; ?></li>
            <li class="list-group-item"><strong>Fecha de Fin:</strong> <?php echo $proyecto['fecha_fin']; ?></li>
            <li class="list-group-item"><strong>Estado:</strong> <?php echo $proyecto['estado']; ?></li>
        </ul>

        <!-- Botón para añadir una nueva tarea -->
        <a href="nueva_tarea.php?proyecto_id=<?php echo $proyecto['id']; ?>" class="btn btn-primary mb-4">Añadir Tarea</a>

        <h4 class="mb-3">Tareas de este proyecto:</h4>

        <?php
        // Consultamos las tareas relacionadas con el proyecto actual
        $sql_tareas = "SELECT * FROM tareas WHERE proyecto_id = $id";
        $resultado_tareas = $conexion->query($sql_tareas);

        if ($resultado_tareas && $resultado_tareas->num_rows > 0): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Descripción</th>
                        <th>Fecha Límite</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($tarea = $resultado_tareas->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $tarea['titulo']; ?></td>
                            <td><?php echo $tarea['descripcion']; ?></td>
                            <td><?php echo $tarea['fecha_limite']; ?></td>
                            <td><?php echo $tarea['estado']; ?></td>
                            <td>
                                <!-- Acciones para editar o eliminar una tarea -->
                                <a href="editar_tarea.php?id=<?php echo $tarea['id']; ?>&proyecto_id=<?php echo $id; ?>" class="btn btn-sm btn-warning">Editar</a>
                                <a href="eliminar_tarea.php?id=<?php echo $tarea['id']; ?>&proyecto_id=<?php echo $id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de que quieres eliminar esta tarea?');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <!-- Si no hay tareas, se muestra este aviso -->
            <div class="alert alert-info">Este proyecto aún no tiene tareas asignadas.</div>
        <?php endif; ?>

        <!-- Botón para volver a la lista de proyectos -->
        <a href="proyectos.php" class="btn btn-secondary mt-4">Volver a Proyectos</a>

        <?php
    } else {
        // Si el proyecto no existe en la base de datos
        echo '<div class="alert alert-warning">Proyecto no encontrado.</div>';
    }
} else {
    // Si no se ha proporcionado ningún ID
    echo '<div class="alert alert-danger">ID de proyecto no especificado.</div>';
}
?>

<?php include('includes/footer.php'); ?>
