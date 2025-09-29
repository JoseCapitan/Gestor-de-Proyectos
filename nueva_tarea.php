<?php include('includes/header.php'); ?>
<?php include('includes/conexion.php'); ?>
<?php include('includes/proteger.php'); ?>

<?php
// Verificamos si el usuario es administrador
$es_admin = ($_SESSION['rol'] == 'admin');
$usuarios_disponibles = [];

// Si es admin, cargamos los usuarios para poder asignarles tareas
if ($es_admin) {
    $sql_usuarios = "SELECT id, nombre FROM usuarios ORDER BY nombre";
    $resultado_usuarios = $conexion->query($sql_usuarios);

    while ($row = $resultado_usuarios->fetch_assoc()) {
        $usuarios_disponibles[] = $row;
    }
}
?>

<?php
// Comprobamos si recibimos el ID del proyecto desde la URL
if (!isset($_GET['proyecto_id'])) {
    echo '<div class="alert alert-danger">Proyecto no especificado.</div>';
    include('includes/footer.php');
    exit;
}

$proyecto_id = $_GET['proyecto_id'];

// Si el formulario se envía (método POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recogemos los datos del formulario
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $estado = $_POST['estado'];
    $fecha_limite = $_POST['fecha_limite'];

    // Volvemos a comprobar si es admin por seguridad
    $es_admin = ($_SESSION['rol'] == 'admin');

    // Si es admin, puede elegir a qué usuario asignar la tarea
    if ($es_admin) {
        $usuario_id = $_POST['usuario_id'];
    } else {
        // Si no, se asigna al propio usuario logueado
        $usuario_id = $_SESSION['usuario_id'];
    }

    // Insertamos la nueva tarea en la base de datos
    $sql = "INSERT INTO tareas (proyecto_id, titulo, descripcion, estado, fecha_limite, usuario_id)
            VALUES ('$proyecto_id', '$titulo', '$descripcion', '$estado', '$fecha_limite', '$usuario_id')";

    if ($conexion->query($sql) === TRUE) {
        echo '<div class="alert alert-success">Tarea añadida correctamente.</div>';
    } else {
        echo '<div class="alert alert-danger">Error al guardar la tarea: ' . $conexion->error . '</div>';
    }
}
?>

<h2 class="mb-4">Nueva Tarea para el Proyecto #<?php echo $proyecto_id; ?></h2>

<form method="POST" action="">
    <div class="mb-3">
        <label class="form-label">Título de la Tarea</label>
        <input type="text" name="titulo" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="3" required></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Fecha Límite</label>
        <input type="date" name="fecha_limite" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-control" required>
            <option value="Pendiente">Pendiente</option>
            <option value="En curso">En curso</option>
            <option value="Completado">Completado</option>
        </select>
    </div>

    <?php if ($es_admin): ?>
        <div class="mb-3">
            <label class="form-label">Asignar a usuario</label>
            <select name="usuario_id" class="form-control" required>
                <option value="">-- Seleccionar usuario --</option>
                <?php foreach ($usuarios_disponibles as $usuario): ?>
                    <option value="<?php echo $usuario['id']; ?>"><?php echo $usuario['nombre']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php endif; ?>

    <button type="submit" class="btn btn-success">Guardar Tarea</button>
    <a href="tareas.php?id=<?php echo $proyecto_id; ?>" class="btn btn-secondary">Volver</a>
</form>

<?php include('includes/footer.php'); ?>
