<?php
// Iniciar sesión
session_start();

// Incluir el archivo de configuración de la base de datos
require_once 'config.php';

// Inicializar la variable de mensaje
$message = "";

// Procesar el formulario cuando se envía
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los datos del formulario
    $nombre = trim($_POST['nombre']);
    $contraseña = $_POST['contraseña'];
    
    // Primero verificamos que la conexión esté activa
    if (!$conn) {
        $message = '<div class="message error"><i class="fas fa-exclamation-circle"></i> Error de conexión a la base de datos.</div>';
    } else {
        try {
            // Consulta para verificar el usuario usando el campo nombre
            $sql = "SELECT * FROM usuarios WHERE nombre = ?";
            $stmt = $conn->prepare($sql);
            
            if ($stmt) {
                $stmt->bind_param("s", $nombre);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result && $result->num_rows == 1) {
                    // Usuario encontrado
                    $row = $result->fetch_assoc();
                    
                    // Verificar la contraseña con password_verify (contraseña con hash)
                    if (password_verify($contraseña, $row["contraseña"])) {
                        // Contraseña verificada correctamente
                        $_SESSION["loggedin"] = true;
                        $_SESSION["id"] = $row["id"];
                        $_SESSION["nombre"] = $row["nombre"];
                        $_SESSION["apellido"] = $row["apellido"];
                        $_SESSION["correo"] = $row["correo"];
                        
                        // Redirigir al dashboard
                        header("Location: dashboard.php");
                        exit;
                    } 
                    // Alternativa: verificar si la contraseña está almacenada sin hash
                    else if ($contraseña === $row["contraseña"]) {
                        // Contraseña verificada correctamente (sin hash)
                        $_SESSION["loggedin"] = true;
                        $_SESSION["id"] = $row["id"];
                        $_SESSION["nombre"] = $row["nombre"];
                        $_SESSION["apellido"] = $row["apellido"];
                        $_SESSION["correo"] = $row["correo"];
                        
                        // Redirigir al dashboard
                        header("Location: dashboard.php");
                        exit;
                    }
                    else {
                        // Contraseña incorrecta
                        $message = '<div class="message error"><i class="fas fa-exclamation-circle"></i> La contraseña ingresada no es correcta.</div>';
                    }
                } else {
                    // Usuario no encontrado
                    $message = '<div class="message error"><i class="fas fa-exclamation-circle"></i> No se encontró ninguna cuenta con ese nombre de usuario.</div>';
                }
                
                $stmt->close();
            } else {
                $message = '<div class="message error"><i class="fas fa-exclamation-circle"></i> Error en la preparación de la consulta: ' . $conn->error . '</div>';
            }
        } catch (Exception $e) {
            $message = '<div class="message error"><i class="fas fa-exclamation-circle"></i> Error del sistema: ' . $e->getMessage() . '</div>';
        }
    }
}

// Cerrar la conexión (si está abierta)
if (isset($conn) && $conn) {
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="logo">
            <i class="fas fa-sign-in-alt"></i>
        </div>
        <h1>Iniciar Sesión</h1>
        <?php echo $message; ?>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label for="nombre"><i class="fas fa-user"></i> Nombre de usuario:</label>
                <input type="text" id="nombre" name="nombre" placeholder="Ingrese su nombre de usuario" required>
            </div>
            <div class="form-group">
                <label for="contraseña"><i class="fas fa-lock"></i> Contraseña:</label>
                <input type="password" id="contraseña" name="contraseña" placeholder="Ingrese su contraseña" required>
            </div>
            <button type="submit" class="btn"><i class="fas fa-sign-in-alt"></i> Iniciar Sesión</button>
        </form>
        <p>¿No tienes una cuenta? <a href="register.php">Regístrate ahora</a></p>
        <p><a href="/PROYECTO DE GRADO 11-7/INDEX/indexx.html"><i class="fas fa-home"></i> Volver a la página principal</a></p>
    </div>
</body>
</html>