<?php include('includes/header.php'); ?>
<?php include('includes/proteger.php'); ?>
<?php include('includes/conexion.php'); ?>

<div class="dashboard-fondo">
<h2 class="mb-4">Bienvenido, <?php echo $_SESSION['usuario']; ?> 👋</h2>
<hr>

<?php
// Obtenemos el ID del usuario actual y si es admin
$usuario_id = $_SESSION['usuario_id'];
$es_admin = ($_SESSION['rol'] == 'admin');

// Si NO es admin, solo verá sus propios datos
$condicion_usuario = $es_admin ? '' : "AND usuario_id = $usuario_id";

// Consultas para mostrar totales de tareas y proyectos
$total_tareas_pendientes = $conexion->query("SELECT COUNT(*) as total FROM tareas WHERE estado = 'Pendiente' $condicion_usuario")->fetch_assoc()['total'];
$total_tareas_en_curso = $conexion->query("SELECT COUNT(*) as total FROM tareas WHERE estado = 'En curso' $condicion_usuario")->fetch_assoc()['total'];
$total_tareas_completadas = $conexion->query("SELECT COUNT(*) as total FROM tareas WHERE estado = 'Completado' $condicion_usuario")->fetch_assoc()['total'];

$total_proyectos_pendientes = $conexion->query("SELECT COUNT(*) as total FROM proyectos WHERE estado = 'Pendiente' $condicion_usuario")->fetch_assoc()['total'];
$total_proyectos_en_curso = $conexion->query("SELECT COUNT(*) as total FROM proyectos WHERE estado = 'En curso' $condicion_usuario")->fetch_assoc()['total'];
$total_proyectos_completados = $conexion->query("SELECT COUNT(*) as total FROM proyectos WHERE estado = 'Completado' $condicion_usuario")->fetch_assoc()['total'];
?>

<!-- Tarjetas de resumen -->
<div class="row text-center mb-5">
    <div class="col-md-6 mb-4">
        <div class="card bg-warning text-dark shadow rounded">
            <div class="card-body">
                <h5 class="card-title">Proyectos Pendientes</h5>
                <h2><?php echo $total_proyectos_pendientes; ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card bg-danger text-white shadow rounded">
            <div class="card-body">
                <h5 class="card-title">Tareas Pendientes</h5>
                <h2><?php echo $total_tareas_pendientes; ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card bg-primary text-white shadow rounded">
            <div class="card-body">
                <h5 class="card-title">Proyectos en Curso</h5>
                <h2><?php echo $total_proyectos_en_curso; ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card bg-info text-white shadow rounded">
            <div class="card-body">
                <h5 class="card-title">Tareas en Curso</h5>
                <h2><?php echo $total_tareas_en_curso; ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Completados -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card border-success">
            <div class="card-body">
                <h5 class="card-title text-success">Proyectos Completados</h5>
                <p class="card-text fs-3"><?php echo $total_proyectos_completados; ?></p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-success">
            <div class="card-body">
                <h5 class="card-title text-success">Tareas Completadas</h5>
                <p class="card-text fs-3"><?php echo $total_tareas_completadas; ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Últimas tareas -->
<h3 class="mt-5 mb-3">Últimas Tareas Creadas</h3>

<?php
// Consulta adaptada a rol
if ($es_admin) {
    $sql_ultimas_tareas = "
        SELECT tareas.*, usuarios.nombre AS usuario_nombre
        FROM tareas
        JOIN usuarios ON tareas.usuario_id = usuarios.id
        ORDER BY tareas.id DESC
        LIMIT 5
    ";
} else {
    $sql_ultimas_tareas = "
        SELECT * FROM tareas
        WHERE usuario_id = $usuario_id
        ORDER BY id DESC
        LIMIT 5
    ";
}
$resultado_ultimas = $conexion->query($sql_ultimas_tareas);
?>

<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>Título</th>
            <th>Fecha Límite</th>
            <th>Estado</th>
            <?php if ($es_admin): ?>
                <th>Asignado a</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php while ($tarea = $resultado_ultimas->fetch_assoc()): ?>
            <tr>
                <td><?php echo $tarea['titulo']; ?></td>
                <td><?php echo $tarea['fecha_limite']; ?></td>
                <td>
                    <?php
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
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<!-- Últimos proyectos -->
<h3 class="mt-5 mb-3">Últimos Proyectos Creados</h3>

<?php
if ($es_admin) {
    $sql_ultimos_proyectos = "
        SELECT proyectos.*, usuarios.nombre AS usuario_nombre
        FROM proyectos
        JOIN usuarios ON proyectos.usuario_id = usuarios.id
        ORDER BY proyectos.id DESC
        LIMIT 5
    ";
} else {
    $sql_ultimos_proyectos = "
        SELECT * FROM proyectos
        WHERE usuario_id = $usuario_id
        ORDER BY id DESC
        LIMIT 5
    ";
}
$resultado_proyectos = $conexion->query($sql_ultimos_proyectos);
?>

<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>Nombre</th>
            <th>Fecha de Inicio</th>
            <th>Estado</th>
            <?php if ($es_admin): ?>
                <th>Asignado a</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php while ($proyecto = $resultado_proyectos->fetch_assoc()): ?>
            <tr>
                <td><?php echo $proyecto['nombre']; ?></td>
                <td><?php echo $proyecto['fecha_inicio']; ?></td>
                <td>
                    <?php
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
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<!-- Leyenda de estados -->
<h3 class="mt-5 mb-3">Significado de los Estados</h3>
<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Estado</th>
            <th>Descripción</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Pendiente</strong></td>
            <td>El proyecto o tarea está planificado pero aún no se ha comenzado.</td>
        </tr>
        <tr>
            <td><strong>En curso</strong></td>
            <td>El proyecto o tarea se encuentra en desarrollo o ejecución.</td>
        </tr>
        <tr>
            <td><strong>Completado</strong></td>
            <td>El proyecto o tarea ya ha sido finalizado.</td>
        </tr>
    </tbody>
</table>
</div>

<?php include('includes/footer.php'); ?>
