<?php
// Archivo de conexión a la base de datos

// Datos básicos para conectarse al servidor local de MySQL
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$basedatos = "gestor_proyectos";

// Crear la conexión usando MySQLi
$conexion = new mysqli($servidor, $usuario, $contrasena, $basedatos);

// Verificar si hubo error al conectar
if ($conexion->connect_error) {
    die("Error al conectar con la base de datos: " . $conexion->connect_error);
}
?>