// Variables de estado
let lightsOn = false;
let carStatus = 'idle'; // idle, moving, stopped
let batteryLevel = 100;
let batteryInterval;

// Función para controlar el carro
function controlCar(direction) {
    // Eliminar clase active de todos los botones
    document.querySelectorAll('.control-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Agregar clase active al botón correspondiente (excepto para stop)
    if (direction !== 'stop') {
        const directionMap = {
            'forward': 1,
            'forward-right': 2,
            'right': 5,
            'backward-right': 8,
            'backward': 7,
            'backward-left': 6,
            'left': 3,
            'forward-left': 0
        };
        
        const buttonIndex = directionMap[direction];
        document.querySelectorAll('.control-btn')[buttonIndex].classList.add('active');
    }
    
    // Actualizar estado
    updateStatus(direction);
    
    // Simular consumo de batería
    startBatteryConsumption();
    
    // Si es una petición real, aquí iría el código para enviar comandos al vehículo
    console.log('Dirección:', direction);
}

// Función para actualizar el estado mostrado
function updateStatus(direction) {
    const statusElement = document.getElementById('status-message');
    
    switch(direction) {
        case 'forward':
            statusElement.textContent = 'Avanzando';
            carStatus = 'moving';
            break;
        case 'backward':
            statusElement.textContent = 'Retrocediendo';
            carStatus = 'moving';
            break;
        case 'left':
            statusElement.textContent = 'Girando a la izquierda';
            carStatus = 'moving';
            break;
        case 'right':
            statusElement.textContent = 'Girando a la derecha';
            carStatus = 'moving';
            break;
        case 'forward-left':
            statusElement.textContent = 'Avanzando hacia la izquierda';
            carStatus = 'moving';
            break;
        case 'forward-right':
            statusElement.textContent = 'Avanzando hacia la derecha';
            carStatus = 'moving';
            break;
        case 'backward-left':
            statusElement.textContent = 'Retrocediendo hacia la izquierda';
            carStatus = 'moving';
            break;
        case 'backward-right':
            statusElement.textContent = 'Retrocediendo hacia la derecha';
            carStatus = 'moving';
            break;
        case 'stop':
            statusElement.textContent = 'Vehículo detenido';
            carStatus = 'stopped';
            clearInterval(batteryInterval);
            break;
        default:
            statusElement.textContent = 'Vehículo en espera';
            carStatus = 'idle';
            clearInterval(batteryInterval);
    }
}

// Función para simular el consumo de batería
function startBatteryConsumption() {
    // Limpiar intervalo anterior si existe
    if (batteryInterval) {
        clearInterval(batteryInterval);
    }
    
    // Crear nuevo intervalo para reducir batería
    if (carStatus === 'moving') {
        batteryInterval = setInterval(() => {
            if (batteryLevel > 0) {
                batteryLevel -= 1;
                updateBatteryDisplay();
            } else {
                clearInterval(batteryInterval);
                controlCar('stop');
                alert('¡Batería agotada! Por favor, recargue su vehículo.');
            }
        }, 2000); // Cada 2 segundos
    }
}

// Actualizar visualización de la batería
function updateBatteryDisplay() {
    const batteryElement = document.getElementById('battery-status');
    let batteryIcon = 'battery-full';
    
    if (batteryLevel <= 20) {
        batteryIcon = 'battery-empty';
        batteryElement.style.color = 'var(--error)';
    } else if (batteryLevel <= 50) {
        batteryIcon = 'battery-half';
        batteryElement.style.color = 'orange';
    } else if (batteryLevel <= 80) {
        batteryIcon = 'battery-three-quarters';
        batteryElement.style.color = 'var(--success)';
    }
    
    batteryElement.innerHTML = `<i class="fas fa-${batteryIcon}"></i> Batería: ${batteryLevel}%`;
}

// Función para encender/apagar luces
function toggleLights() {
    lightsOn = !lightsOn;
    const lightBtn = document.querySelector('.feature-btn:nth-child(1)');
    
    if (lightsOn) {
        lightBtn.innerHTML = '<i class="fas fa-lightbulb"></i> Luces: ON';
        lightBtn.style.backgroundColor = '#4caf50';
    } else {
        lightBtn.innerHTML = '<i class="fas fa-lightbulb"></i> Luces';
        lightBtn.style.backgroundColor = 'var(--secondary-color)';
    }
    
    // Si es una petición real, aquí iría el código para encender/apagar luces
    console.log('Luces:', lightsOn ? 'encendidas' : 'apagadas');
}

// Función para activar el claxon
function toggleHorn() {
    const hornBtn = document.querySelector('.feature-btn:nth-child(2)');
    
    // Efecto visual para el botón
    hornBtn.style.backgroundColor = '#f44336';
    hornBtn.innerHTML = '<i class="fas fa-volume-up"></i> Sonando';
    
    // Volver al estado normal después de 1 segundo
    setTimeout(() => {
        hornBtn.style.backgroundColor = 'var(--secondary-color)';
        hornBtn.innerHTML = '<i class="fas fa-bullhorn"></i> Claxon';
    }, 1000);
    
    // Si es una petición real, aquí iría el código para activar el claxon
    console.log('Claxon activado');
}

// Eventos de teclado para control adicional
document.addEventListener('keydown', function(event) {
    const key = event.key.toLowerCase();
    
    switch(key) {
        case 'arrowup':
        case 'w':
            controlCar('forward');
            break;
        case 'arrowdown':
        case 's':
            controlCar('backward');
            break;
        case 'arrowleft':
        case 'a':
            controlCar('left');
            break;
        case 'arrowright':
        case 'd':
            controlCar('right');
            break;
        case ' ':
            controlCar('stop');
            break;
        case 'l':
            toggleLights();
            break;
        case 'h':
            toggleHorn();
            break;
    }
});