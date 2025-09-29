<?php include('includes/header.php'); ?>
<?php include('includes/conexion.php'); ?>
<?php include('includes/proteger.php'); ?>

<?php
// Verificamos si el usuario es administrador
$es_admin = ($_SESSION['rol'] == 'admin');
$usuarios_disponibles = [];

// Si es admin, cargamos todos los usuarios para poder reasignar el proyecto
if ($es_admin) {
    $sql_usuarios = "SELECT id, nombre FROM usuarios ORDER BY nombre";
    $resultado_usuarios = $conexion->query($sql_usuarios);
    while ($row = $resultado_usuarios->fetch_assoc()) {
        $usuarios_disponibles[] = $row;
    }
}

// Validamos que se haya recibido el ID del proyecto a editar
if (!isset($_GET['id'])) {
    echo '<div class="alert alert-danger">ID de proyecto no especificado.</div>';
    include('includes/footer.php');
    exit;
}

$id = $_GET['id'];

// Si el formulario ha sido enviado, actualizamos los datos
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];
    $estado = $_POST['estado'];

    // Si es admin, puede cambiar el usuario al que está asignado el proyecto
    if ($es_admin) {
        $usuario_id = $_POST['usuario_id'];
    } else {
        $usuario_id = $_SESSION['usuario_id'];
    }

    // Actualizamos el proyecto en la base de datos
    $sql = "UPDATE proyectos SET 
            nombre = '$nombre',
            descripcion = '$descripcion',
            fecha_inicio = '$fecha_inicio',
            fecha_fin = '$fecha_fin',
            estado = '$estado',
            usuario_id = $usuario_id
            WHERE id = $id";

    if ($conexion->query($sql) === TRUE) {
        header("Location: proyectos.php");
        exit;
    } else {
        echo '<div class="alert alert-danger">Error al actualizar el proyecto: ' . $conexion->error . '</div>';
    }
}

// Obtenemos los datos actuales del proyecto para mostrarlos en el formulario
$sql_proyecto = "SELECT * FROM proyectos WHERE id = $id";
$resultado = $conexion->query($sql_proyecto);

if ($resultado && $resultado->num_rows == 1) {
    $proyecto = $resultado->fetch_assoc();
} else {
    echo '<div class="alert alert-warning">Proyecto no encontrado.</div>';
    include('includes/footer.php');
    exit;
}
?>

<h2 class="mb-4">Editar Proyecto</h2>

<form method="POST" action="">
    <div class="mb-3">
        <label class="form-label">Nombre del Proyecto</label>
        <input type="text" name="nombre" class="form-control" value="<?php echo $proyecto['nombre']; ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="3" required><?php echo $proyecto['descripcion']; ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Fecha de Inicio</label>
        <input type="date" name="fecha_inicio" class="form-control" value="<?php echo $proyecto['fecha_inicio']; ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Fecha de Fin</label>
        <input type="date" name="fecha_fin" class="form-control" value="<?php echo $proyecto['fecha_fin']; ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-control" required>
            <option value="Pendiente" <?php if ($proyecto['estado'] == 'Pendiente') echo 'selected'; ?>>Pendiente</option>
            <option value="En curso" <?php if ($proyecto['estado'] == 'En curso') echo 'selected'; ?>>En curso</option>
            <option value="Completado" <?php if ($proyecto['estado'] == 'Completado') echo 'selected'; ?>>Completado</option>
        </select>
    </div>

    <!-- Solo los administradores pueden reasignar un proyecto a otro usuario -->
    <?php if ($es_admin): ?>
        <div class="mb-3">
            <label class="form-label">Reasignar a usuario</label>
            <select name="usuario_id" class="form-control" required>
                <option value="">-- Seleccionar usuario --</option>
                <?php foreach ($usuarios_disponibles as $usuario): ?>
                    <option value="<?php echo $usuario['id']; ?>" <?php if ($usuario['id'] == $proyecto['usuario_id']) echo 'selected'; ?>>
                        <?php echo $usuario['nombre']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php endif; ?>

    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
    <a href="proyectos.php" class="btn btn-secondary">Volver</a>
</form>

<?php include('includes/footer.php'); ?>
