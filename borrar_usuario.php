<?php
session_start();
include('includes/conexion.php');
include('includes/proteger.php');

// Solo los administradores pueden acceder
if ($_SESSION['rol'] !== 'admin') {
    die('Acceso restringido solo para administradores.');
}

// Comprobamos si llega el ID del usuario por la URL
if (!isset($_GET['id'])) {
    header('Location: panel_admin.php?msg=sin_id');
    exit;
}

$usuario_id = intval($_GET['id']);

// Evitar que un administrador se borre a sí mismo
if ($usuario_id == $_SESSION['usuario_id']) {
    header('Location: panel_admin.php?msg=no_autoborrado');
    exit;
}

// ───── Eliminar datos relacionados con el usuario ─────

// 1. Eliminar tareas asociadas al usuario
$conexion->query("DELETE FROM tareas WHERE usuario_id = $usuario_id");

// 2. Eliminar proyectos asociados al usuario
$conexion->query("DELETE FROM proyectos WHERE usuario_id = $usuario_id");

// 3. Finalmente, eliminar el usuario
$conexion->query("DELETE FROM usuarios WHERE id = $usuario_id");

// Redireccionar con mensaje de éxito
header('Location: panel_admin.php?msg=usuario_borrado');
exit;
?>
