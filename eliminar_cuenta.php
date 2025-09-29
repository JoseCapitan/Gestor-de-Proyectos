<?php
session_start();
include('includes/conexion.php');
include('includes/proteger.php');

// Obtenemos el ID del usuario que quiere eliminar su cuenta
$usuario_id = $_SESSION['usuario_id'];

/*
    Antes de eliminar la cuenta, eliminamos primero todas las tareas
    y proyectos que estén asignados a este usuario.
    Nota: en lugar de borrarlos, también podríamos haberlos reasignado.
*/
$conexion->query("DELETE FROM tareas WHERE usuario_id = $usuario_id");
$conexion->query("DELETE FROM proyectos WHERE usuario_id = $usuario_id");

/*
    Por último, eliminamos el registro del usuario de la base de datos
*/
$conexion->query("DELETE FROM usuarios WHERE id = $usuario_id");

// Cerramos la sesión del usuario y lo redirigimos a la página principal
session_destroy();
header('Location: index.php?msg=cuenta_eliminada');
exit;

