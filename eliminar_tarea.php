<?php
// Incluimos la conexión a la base de datos
include('includes/conexion.php');

// Verificamos que nos lleguen tanto el ID de la tarea como el del proyecto
if (isset($_GET['id']) && isset($_GET['proyecto_id'])) {
    $id = intval($_GET['id']);                 // ID de la tarea
    $proyecto_id = intval($_GET['proyecto_id']); // ID del proyecto al que pertenece

    // Eliminamos la tarea con el ID proporcionado
    $sql = "DELETE FROM tareas WHERE id = $id";

    if ($conexion->query($sql) === TRUE) {
        // Si todo va bien, redirigimos de nuevo al detalle del proyecto
        header("Location: detalle_proyecto.php?id=$proyecto_id");
        exit;
    } else {
        // Si algo falla mostramos el error
        echo "Error al eliminar la tarea: " . $conexion->error;
    }

} else {
    // Si falta algún dato en la URL, mostramos mensaje de error
    echo "Datos incompletos para eliminar la tarea.";
}
?>
