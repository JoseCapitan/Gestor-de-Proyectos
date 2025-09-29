<?php
include('includes/header.php');
include('includes/conexion.php');

// Si el usuario ya ha iniciado sesión, lo mandamos al dashboard
if (isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

// Comprobamos si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Buscamos al usuario por su email
    $sql = "SELECT * FROM usuarios WHERE email = '$email'";
    $resultado = $conexion->query($sql);

    if ($resultado && $resultado->num_rows == 1) {
        $usuario = $resultado->fetch_assoc();

        // Verificamos la contraseña con password_verify
        if (password_verify($password, $usuario['password'])) {
            // Guardamos los datos en la sesión para usar durante toda la sesión del usuario
            $_SESSION['usuario'] = $usuario['nombre'];
            $_SESSION['email'] = $usuario['email'];
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['rol'] = $usuario['rol']; // puede ser 'admin' o 'usuario'

            header("Location: index.php"); // Redirigimos al panel principal
            exit;
        } else {
            echo '<div class="alert alert-danger">Contraseña incorrecta.</div>';
        }
    } else {
        echo '<div class="alert alert-warning">No se encontró una cuenta con ese correo.</div>';
    }
}
?>

<h2 class="mb-4">Iniciar Sesión</h2>

<form method="POST" action="">
    <div class="mb-3">
        <label class="form-label">Correo electrónico</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Contraseña</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Entrar</button>
    <a href="registro.php" class="btn btn-secondary">Registrarse</a>
</form>

<?php include('includes/footer.php'); ?>
