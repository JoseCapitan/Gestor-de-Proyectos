<?php include('includes/header.php'); ?>
<?php include('includes/conexion.php'); ?>

<?php
// Si se envía el formulario (método POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Encriptamos la contraseña con password_hash para más seguridad
    $password_cifrada = password_hash($password, PASSWORD_DEFAULT);

    $fecha = date("Y-m-d H:i:s"); // Fecha actual del registro

    // Verificamos si el correo ya está registrado en la base de datos
    $comprobar = $conexion->query("SELECT * FROM usuarios WHERE email = '$email'");

    if ($comprobar->num_rows > 0) {
        echo '<div class="alert alert-warning">Este correo ya está registrado.</div>';
    } else {
        // Rol por defecto: 'user'
        $rol = 'user';

        // Insertamos el nuevo usuario
        $sql = "INSERT INTO usuarios (nombre, email, password, fecha_registro, rol)
                VALUES ('$nombre', '$email', '$password_cifrada', '$fecha', '$rol')";

        if ($conexion->query($sql) === TRUE) {
            echo '<div class="alert alert-success">Registro completado con éxito. <a href="login.php">Iniciar sesión</a></div>';
        } else {
            echo '<div class="alert alert-danger">Error al registrar: ' . $conexion->error . '</div>';
        }
    }
}
?>

<h2 class="mb-4">Registro de Usuario</h2>

<!-- Formulario de registro básico -->
<form method="POST" action="">
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Correo electrónico</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Contraseña</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Registrarse</button>
    <a href="login.php" class="btn btn-secondary">Ya tengo cuenta</a>
</form>

<?php include('includes/footer.php'); ?>
