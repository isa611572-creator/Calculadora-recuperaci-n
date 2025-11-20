const API_BASE = 'api';

// Cargar historial al iniciar
document.addEventListener('DOMContentLoaded', function() {
    cargarHistorial();
});

// Cargar historial desde la API
async function cargarHistorial() {
    try {
        const response = await fetch(`${API_BASE}/historial.php`);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.success) {
            mostrarHistorial(data.data);
        } else {
            console.error('Error al cargar historial:', data.message);
            mostrarError('Error al cargar el historial: ' + data.message);
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarError('Error al cargar el historial: ' + error.message);
    }
}

// Mostrar historial en el DOM
function mostrarHistorial(historial) {
    const container = document.getElementById('historial-container');
    
    if (historial.length === 0) {
        container.innerHTML = `
            <div class="text-center text-muted py-5">
                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                <p class="mt-3">No hay operaciones en el historial</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = historial.map(item => {
        const fecha = new Date(item.fecha_creacion);
        const fechaFormateada = fecha.toLocaleString('es-ES', {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit'
        });
        
        return `
            <div class="historial-item">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <div class="historial-operacion">${item.operacion}</div>
                        <div class="historial-resultado">= ${item.resultado}</div>
                        <div class="historial-fecha">
                            <i class="bi bi-clock"></i> ${fechaFormateada}
                        </div>
                    </div>
                    <button class="btn btn-danger btn-sm btn-delete" onclick="eliminarOperacion(${item.id})">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `;
    }).join('');
}

// Guardar operación en el historial
async function guardarEnHistorial(operacion, resultado) {
    try {
        const response = await fetch(`${API_BASE}/historial.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                operacion: operacion,
                resultado: resultado
            })
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.success) {
            // Recargar el historial
            cargarHistorial();
        } else {
            console.error('Error al guardar:', data.message);
            mostrarMensaje('Error al guardar: ' + data.message, 'danger');
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarMensaje('Error al guardar la operación: ' + error.message, 'danger');
    }
}

// Eliminar una operación del historial
async function eliminarOperacion(id) {
    if (!confirm('¿Estás seguro de eliminar esta operación?')) {
        return;
    }
    
    try {
        const response = await fetch(`${API_BASE}/historial.php`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id: id
            })
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.success) {
            cargarHistorial();
            mostrarMensaje('Operación eliminada correctamente', 'success');
        } else {
            mostrarMensaje('Error al eliminar: ' + data.message, 'danger');
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarMensaje('Error al eliminar la operación: ' + error.message, 'danger');
    }
}

// Limpiar todo el historial
async function limpiarHistorial() {
    if (!confirm('¿Estás seguro de limpiar todo el historial?')) {
        return;
    }
    
    try {
        const response = await fetch(`${API_BASE}/limpiar_historial.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            }
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.success) {
            cargarHistorial();
            mostrarMensaje('Historial limpiado correctamente', 'success');
        } else {
            mostrarMensaje('Error al limpiar: ' + data.message, 'danger');
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarMensaje('Error al limpiar el historial: ' + error.message, 'danger');
    }
}

// Mostrar mensaje temporal
function mostrarMensaje(mensaje, tipo) {
    // Crear elemento de alerta
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${tipo} alert-dismissible fade show position-fixed`;
    alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    alertDiv.innerHTML = `
        ${mensaje}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(alertDiv);
    
    // Eliminar después de 3 segundos
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}

function mostrarError(mensaje) {
    mostrarMensaje(mensaje, 'danger');
}

