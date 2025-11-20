let currentStep = 1;

function nextStep(step) {
    // Ocultar el paso actual
    document.getElementById(`step-${currentStep}`).style.display = 'none';

    // Avanzar al siguiente paso
    currentStep = step + 1;
    document.getElementById(`step-${currentStep}`).style.display = 'block';

    // Actualizar la barra de progreso
    updateProgressBar();

    // Actualizar botones (si estamos en el último paso, cambiar "Siguiente" por "Reservar")
    if (currentStep === 4) {
        document.getElementById("btn-next").style.display = 'none'; // Esconder el botón de "Siguiente"
    } else {
        document.getElementById("btn-next").style.display = 'inline-block'; // Mostrar el botón de "Siguiente"
    }
    
    if (currentStep === 1) {
        document.getElementById("btn-back").style.display = 'none'; // Esconder el botón de "Atrás" en el primer paso
    } else {
        document.getElementById("btn-back").style.display = 'inline-block'; // Mostrar el botón de "Atrás" en los demás pasos
    }
}

function previousStep() {
    // Ocultar el paso actual
    document.getElementById(`step-${currentStep}`).style.display = 'none';

    // Retroceder al paso anterior
    currentStep--;

    // Mostrar el paso anterior
    document.getElementById(`step-${currentStep}`).style.display = 'block';

    // Actualizar la barra de progreso
    updateProgressBar();

    // Actualizar botones (si estamos en el primer paso, esconder el botón de "Atrás")
    if (currentStep === 1) {
        document.getElementById("btn-back").style.display = 'none';
    }

    document.getElementById("btn-next").style.display = 'inline-block'; // Asegurarse de mostrar el botón "Siguiente"
}

function updateProgressBar() {
    const progressBar = document.getElementById("progress-bar");
    const percentage = (currentStep - 1) * 33;  // Calcula el porcentaje según el paso actual
    progressBar.style.width = `${percentage}%`;
}

function showReservationSummary() {
    // Obtener los valores de los campos
    const numPersonas = document.getElementById("num-personas").value;
    const diaReserva = document.getElementById("dia-reserva").value;
    const horaReserva = document.getElementById("hora-reserva").value;
    const nombre = document.getElementById("nombre").value;
    const apellido = document.getElementById("apellido").value;
    const telefono = document.getElementById("telefono").value;
    const email = document.getElementById("email").value;
    const comentarios = document.getElementById("comentarios").value;

    // Actualizar el resumen
    document.getElementById("resumen-personas").textContent = numPersonas;
    document.getElementById("resumen-dia").textContent = diaReserva;
    document.getElementById("resumen-hora").textContent = horaReserva;
    document.getElementById("resumen-nombre").textContent = nombre;
    document.getElementById("resumen-apellido").textContent = apellido;
    document.getElementById("resumen-telefono").textContent = telefono;
    document.getElementById("resumen-email").textContent = email;
    document.getElementById("resumen-comentarios").textContent = comentarios;
}
function submitReservation() {
    // Aquí puedes manejar lo que sucede cuando el usuario hace clic en "Reservar"
    alert("¡Reserva confirmada!");
}


