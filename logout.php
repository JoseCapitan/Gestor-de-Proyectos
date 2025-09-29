<?php
// Cerramos la sesión de forma segura

session_start();         // Iniciamos sesión para poder manipularla
session_unset();         // Eliminamos todas las variables de sesión activas
session_destroy();       // Destruimos completamente la sesión

// Redirigimos al usuario al login tras cerrar sesión
header("Location: login.php");
exit;
?>

