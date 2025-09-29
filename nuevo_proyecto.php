<?php include('includes/header.php'); ?>
<?php include('includes/conexion.php'); ?>
<?php include('includes/proteger.php'); ?>

<?php
// Comprobamos si el usuario es administrador
$es_admin = ($_SESSION['rol'] == 'admin');
$usuarios_disponibles = [];

// Si es admin, cargamos todos los usuarios disponibles para el selector
if ($es_admin) {
    $sql_usuarios = "SELECT id, nombre FROM usuarios ORDER BY nombre";
    $resultado_usuarios = $conexion->query($sql_usuarios);

    while ($row = $resultado_usuarios->fetch_assoc()) {
        $usuarios_disponibles[] = $row;
    }
}
?>

<h2 class="mb-4">Crear Nuevo Proyecto</h2>

<?php
// Si el formulario se ha enviado (método POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recogemos los datos del formulario
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];
    $estado = $_POST['estado'];

    // Si es admin puede elegir el usuario al que se le asigna el proyecto
    if ($es_admin) {
        $usuario_id = $_POST['usuario_id'];
    } else {
        // Si no, se asigna automáticamente al usuario que ha iniciado sesión
        $usuario_id = $_SESSION['usuario_id'];
    }

    // Guardamos el proyecto en la base de datos
    $sql = "INSERT INTO proyectos (nombre, descripcion, fecha_inicio, fecha_fin, estado, usuario_id)
            VALUES ('$nombre', '$descripcion', '$fecha_inicio', '$fecha_fin', '$estado', '$usuario_id')";

    if ($conexion->query($sql) === TRUE) {
        echo '<div class="alert alert-success">Proyecto creado correctamente.</div>';
    } else {
        echo '<div class="alert alert-danger">Error al crear el proyecto: ' . $conexion->error . '</div>';
    }
}
?>

<!-- Formulario para crear el nuevo proyecto -->
<form method="POST" action="">
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre del Proyecto</label>
        <input type="text" class="form-control" name="nombre" required>
    </div>
    <div class="mb-3">
        <label for="descripcion" class="form-label">Descripción</label>
        <textarea class="form-control" name="descripcion" rows="3" required></textarea>
    </div>
    <div class="mb-3">
        <label for="fecha_inicio" class="form-label">Fecha de Inicio</label>
        <input type="date" class="form-control" name="fecha_inicio" required>
    </div>
    <div class="mb-3">
        <label for="fecha_fin" class="form-label">Fecha de Fin</label>
        <input type="date" class="form-control" name="fecha_fin" required>
    </div>
    <div class="mb-3">
        <label for="estado" class="form-label">Estado</label>
        <select class="form-control" name="estado" required>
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

    <button type="submit" class="btn btn-success">Guardar Proyecto</button>
    <a href="proyectos.php" class="btn btn-secondary">Volver</a>
</form>

<?php include('includes/footer.php'); ?>
