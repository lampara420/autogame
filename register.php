<?php
require_once 'config.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $correo = trim($_POST['correo']);
    $contraseña = trim($_POST['contraseña']);
   
    // Validaciones básicas
    if (empty($nombre) || empty($apellido) || empty($contraseña) || empty($correo)) {
        $message = '<div class="message error"><i class="fas fa-exclamation-circle"></i> Por favor, complete todos los campos.</div>';
    } else if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $message = '<div class="message error"><i class="fas fa-exclamation-circle"></i> Por favor, ingrese un correo electrónico válido.</div>';
    } else {
        // Verificar si el usuario ya existe
        $sql = "SELECT id FROM usuarios WHERE nombre = ? OR correo = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $nombre, $correo);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $message = '<div class="message error"><i class="fas fa-exclamation-circle"></i> El nombre de usuario o correo electrónico ya está en uso.</div>';
        } else {
            // Hash de la contraseña
            $hashed_password = password_hash($contraseña, PASSWORD_DEFAULT);
            
            // Insertar nuevo usuario
            $sql = "INSERT INTO usuarios (nombre, apellido, correo, contraseña) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssss", $nombre, $apellido, $correo, $hashed_password);
            
            if ($stmt->execute()) {
                $message = '<div class="message success"><i class="fas fa-check-circle"></i> ¡Registro exitoso! Ahora puede <a href="login.php">iniciar sesión</a>.</div>';
            } else {
                $message = '<div class="message error"><i class="fas fa-exclamation-circle"></i> Ocurrió un error al registrarse. Por favor, inténtelo de nuevo.</div>';
            }
        }
        
        $stmt->close();
    }
    
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="logo">
            <i class="fas fa-user-plus"></i>
        </div>
        <h1>Crear Cuenta</h1>
        <?php echo $message; ?>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label for="nombre"><i class="fas fa-user"></i> Nombre:</label>
                <input type="text" id="nombre" name="nombre" placeholder="Ingrese su nombre" required>
            </div>
            <div class="form-group">
                <label for="apellido"><i class="fas fa-user"></i> Apellido:</label>
                <input type="text" id="apellido" name="apellido" placeholder="Ingrese su apellido" required>
            </div>
            <div class="form-group">
                <label for="correo"><i class="fas fa-envelope"></i> Correo Electrónico:</label>
                <input type="email" id="correo" name="correo" placeholder="Ingrese su correo electrónico" required>
            </div>
            <div class="form-group">
                <label for="contraseña"><i class="fas fa-lock"></i> Contraseña:</label>
                <input type="password" id="contraseña" name="contraseña" placeholder="Ingrese su contraseña" required>
            </div>
            <button type="submit" class="btn"><i class="fas fa-user-plus"></i> Registrarse</button>
        </form>
        <p>¿Ya tienes una cuenta? <a href="login.php">Iniciar Sesión</a></p>
        <p><a href="/PROYECTO DE GRADO 11-7/INDEX/indexx.html"><i class="fas fa-home"></i> Volver a la página principal</a></p>
    </div>
</body>
</html>