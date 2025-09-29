<?php
// Incluimos la conexión a la base de datos
include('includes/conexion.php');

// Comprobamos que nos llega el ID del proyecto por la URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Aseguramos que sea un número entero

    // Primero eliminamos todas las tareas asociadas a este proyecto.
    // Es importante eliminarlas antes para evitar errores de integridad.
    $conexion->query("DELETE FROM tareas WHERE proyecto_id = $id");

    // Ahora eliminamos el propio proyecto
    $sql = "DELETE FROM proyectos WHERE id = $id";

    // Si la eliminación fue exitosa, redirigimos a la lista de proyectos
    if ($conexion->query($sql) === TRUE) {
        header("Location: proyectos.php");
        exit;
    } else {
        // Si hubo algún error lo mostramos por pantalla
        echo "Error al eliminar el proyecto: " . $conexion->error;
    }

} else {
    // Si no se recibe ningún ID mostramos un mensaje de error
    echo "ID de proyecto no especificado.";
}
?>

