<?php include('includes/header.php'); ?>
<?php include('includes/conexion.php'); ?>
<?php include('includes/proteger.php'); ?>

<?php
// Comprobamos si el usuario actual es administrador
$es_admin = ($_SESSION['rol'] == 'admin');
$usuarios_disponibles = [];

// Si es admin, cargamos la lista de usuarios para poder reasignar la tarea
if ($es_admin) {
    $sql_usuarios = "SELECT id, nombre FROM usuarios ORDER BY nombre";
    $resultado_usuarios = $conexion->query($sql_usuarios);
    while ($row = $resultado_usuarios->fetch_assoc()) {
        $usuarios_disponibles[] = $row;
    }
}

// Validamos que hayan llegado correctamente los IDs de la tarea y el proyecto por la URL
if (!isset($_GET['id']) || !isset($_GET['proyecto_id'])) {
    echo '<div class="alert alert-danger">ID de tarea o proyecto no especificado.</div>';
    include('includes/footer.php');
    exit;
}

$id = $_GET['id'];
$proyecto_id = $_GET['proyecto_id'];

// Si se ha enviado el formulario, actualizamos los datos de la tarea
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $fecha_limite = $_POST['fecha_limite'];
    $estado = $_POST['estado'];

    // Si es admin, puede asignar la tarea a cualquier usuario
    if ($es_admin) {
        $usuario_id = $_POST['usuario_id'];
    } else {
        $usuario_id = $_SESSION['usuario_id'];
    }

    $sql = "UPDATE tareas SET 
                titulo = '$titulo',
                descripcion = '$descripcion',
                fecha_limite = '$fecha_limite',
                estado = '$estado',
                usuario_id = $usuario_id
            WHERE id = $id";

    if ($conexion->query($sql) === TRUE) {
        // Redirigimos de vuelta al proyecto
        header("Location: detalle_proyecto.php?id=$proyecto_id");
        exit;
    } else {
        echo '<div class="alert alert-danger">Error al actualizar la tarea: ' . $conexion->error . '</div>';
    }
}

// Consultamos los datos actuales de la tarea para mostrarlos en el formulario
$sql_tarea = "SELECT * FROM tareas WHERE id = $id";
$resultado = $conexion->query($sql_tarea);

if ($resultado && $resultado->num_rows == 1) {
    $tarea = $resultado->fetch_assoc();
} else {
    echo '<div class="alert alert-warning">Tarea no encontrada.</div>';
    include('includes/footer.php');
    exit;
}
?>

<h2 class="mb-4">Editar Tarea</h2>

<form method="POST" action="">
    <div class="mb-3">
        <label class="form-label">Título de la Tarea</label>
        <input type="text" name="titulo" class="form-control" value="<?php echo $tarea['titulo']; ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="3" required><?php echo $tarea['descripcion']; ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Fecha Límite</label>
        <input type="date" name="fecha_limite" class="form-control" value="<?php echo $tarea['fecha_limite']; ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-control" required>
            <option value="Pendiente" <?php if($tarea['estado'] == 'Pendiente') echo 'selected'; ?>>Pendiente</option>
            <option value="En curso" <?php if($tarea['estado'] == 'En curso') echo 'selected'; ?>>En curso</option>
            <option value="Completado" <?php if($tarea['estado'] == 'Completado') echo 'selected'; ?>>Completado</option>
        </select>
    </div>

    <!-- Solo los administradores pueden reasignar la tarea -->
    <?php if ($es_admin): ?>
        <div class="mb-3">
            <label class="form-label">Reasignar a usuario</label>
            <select name="usuario_id" class="form-control" required>
                <option value="">-- Seleccionar usuario --</option>
                <?php foreach ($usuarios_disponibles as $usuario): ?>
                    <option value="<?php echo $usuario['id']; ?>" <?php if ($usuario['id'] == $tarea['usuario_id']) echo 'selected'; ?>>
                        <?php echo $usuario['nombre']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php endif; ?>

    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
    <a href="detalle_proyecto.php?id=<?php echo $proyecto_id; ?>" class="btn btn-secondary">Volver</a>
</form>

<?php include('includes/footer.php'); ?>
