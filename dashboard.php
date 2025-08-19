<?php
session_start();

// Verificar si el usuario ha iniciado sesión
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Usuario</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body>
    <div class="container dashboard-container">
        <div class="welcome-header">
            <i class="fas fa-user-circle"></i>
            <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION["nombre"]); ?></h1>
        </div>
        
        <div class="user-info">
            <h2><i class="fas fa-info-circle"></i> Información de la cuenta</h2>
            <p>Nombre: <strong><?php echo htmlspecialchars($_SESSION["nombre"]); ?></strong></p>
            <p>Apellido: <strong><?php echo htmlspecialchars($_SESSION["apellido"]); ?></strong></p>
            <p>ID de usuario: <strong>#<?php echo htmlspecialchars($_SESSION["id"]); ?></strong></p>
            <p>Correo electrónico: <strong><?php echo htmlspecialchars($_SESSION["correo"]); ?></strong></p>
        </div>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-value"><i class="fas fa-calendar-check"></i></div>
                <div class="stat-label">Fecha de registro</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><i class="fas fa-lock"></i></div>
                <div class="stat-label">Seguridad</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><i class="fas fa-cog"></i></div>
                <div class="stat-label">Configuración</div>
            </div>
        </div>
        
        <!-- Sección nueva - Destacar funcionalidad de control de vehículo -->
        <div class="feature-highlight">
            <div class="feature-content">
                <h2><i class="fas fa-car"></i> Control de Vehículo</h2>
                <p>Utiliza nuestro nuevo sistema de control para manejar tu vehículo de forma remota.</p>
                <a href="car_control.php" class="btn feature-btn"><i class="fas fa-gamepad"></i> Ir al Control de Vehículo</a>
            </div>
        </div>
        
        <div class="buttons">
            <a href="profile.php" class="btn"><i class="fas fa-user-edit"></i> Editar Perfil</a>
            <a href="logout.php" class="btn"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
        </div>
    </div>
</body>
</html>