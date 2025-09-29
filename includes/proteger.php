<?php
// Este archivo se usa para proteger páginas que requieren inicio de sesión

// Si no hay sesión iniciada, redirige al login
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
?>

