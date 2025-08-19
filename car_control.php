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
    <title>Control de Vehículo</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="car_control.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body>
    <div class="container car-control-container">
        <div class="welcome-header">
            <i class="fas fa-car"></i>
            <h1>Control de Vehículo</h1>
        </div>
        
        <p class="subtitle">Bienvenido al panel de control, <?php echo htmlspecialchars($_SESSION["nombre"] . " " . $_SESSION["apellido"]); ?>. Utiliza los botones para manejar tu vehículo.</p>
        
        <div class="car-display">
            <i class="fas fa-car-side fa-4x"></i>
            <div class="car-status">
                <p id="status-message">Vehículo en espera</p>
                <p id="battery-status"><i class="fas fa-battery-full"></i> Batería: 100%</p>
            </div>
        </div>
        
        <div class="control-panel">
            <div class="control-row">
                <button class="control-btn diagonal" onclick="controlCar('forward-left')">
                    <i class="fas fa-arrow-up"></i><i class="fas fa-arrow-left"></i>
                </button>
                <button class="control-btn" onclick="controlCar('forward')">
                    <i class="fas fa-arrow-up"></i>
                </button>
                <button class="control-btn diagonal" onclick="controlCar('forward-right')">
                    <i class="fas fa-arrow-up"></i><i class="fas fa-arrow-right"></i>
                </button>
            </div>
            <div class="control-row">
                <button class="control-btn" onclick="controlCar('left')">
                    <i class="fas fa-arrow-left"></i>
                </button>
                <button class="control-btn stop" onclick="controlCar('stop')">
                    <i class="fas fa-stop"></i>
                </button>
                <button class="control-btn" onclick="controlCar('right')">
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>
            <div class="control-row">
                <button class="control-btn diagonal" onclick="controlCar('backward-left')">
                    <i class="fas fa-arrow-down"></i><i class="fas fa-arrow-left"></i>
                </button>
                <button class="control-btn" onclick="controlCar('backward')">
                    <i class="fas fa-arrow-down"></i>
                </button>
                <button class="control-btn diagonal" onclick="controlCar('backward-right')">
                    <i class="fas fa-arrow-down"></i><i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <div class="additional-controls">
            <button class="feature-btn" onclick="toggleLights()">
                <i class="fas fa-lightbulb"></i> Luces
            </button>
            <button class="feature-btn" onclick="toggleHorn()">
                <i class="fas fa-bullhorn"></i> Claxon
            </button>
        </div>
        
        <div class="nav-buttons">
            <a href="dashboard.php" class="btn"><i class="fas fa-tachometer-alt"></i> Panel Principal</a>
            <a href="logout.php" class="btn"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
        </div>
    </div>

    <script src="car_control.js"></script>
</body>
</html>