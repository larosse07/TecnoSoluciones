// frontend/js/main.js

document.addEventListener("DOMContentLoaded", function() {
    console.log("Sistema TecnoSoluciones cargado correctamente.");

    // Función para confirmar acciones destructivas (ej. eliminar registros)
    const botonesEliminar = document.querySelectorAll('.btn-eliminar');
    
    botonesEliminar.forEach(boton => {
        boton.addEventListener('click', function(e) {
            const confirmacion = confirm("¿Estás seguro de que deseas eliminar este registro? Esta acción no se puede deshacer.");
            if (!confirmacion) {
                e.preventDefault(); // Detiene la navegación o el envío del formulario
            }
        });
    });

    // Función para ocultar mensajes de alerta automáticamente después de 5 segundos
    const alertas = document.querySelectorAll('.alert-mensaje');
    
    if (alertas.length > 0) {
        setTimeout(() => {
            alertas.forEach(alerta => {
                alerta.style.transition = "opacity 0.5s ease";
                alerta.style.opacity = "0";
                setTimeout(() => alerta.remove(), 500);
            });
        }, 5000);
    }
});