document.addEventListener('DOMContentLoaded', function () {
    
    // 1. Alerta genérica para DESACTIVAR
    const formsDesactivar = document.querySelectorAll('.form-desactivar');
    formsDesactivar.forEach(form => {
        form.addEventListener('submit', function(event) {
            event.preventDefault(); // Detiene el envío
            
            // Lee qué estamos borrando (usuario, institución, etc.) o usa un texto por defecto
            const tipo = form.getAttribute('data-tipo') || 'registro';

            Swal.fire({
                title: `¿DESACTIVAR ${tipo.toUpperCase()}?`,
                text: "Pasará a la lista de inactivos.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d32f2f', // Rojo alerta
                cancelButtonColor: '#10181F',  // Negro IEE
                confirmButtonText: '<i class="bi bi-power"></i> Sí, desactivar',
                cancelButtonText: 'Cancelar',
                background: '#fbfbfb',
                customClass: {
                    popup: 'border border-dark border-4 rounded-4 shadow-lg font-calibri',
                    confirmButton: 'border border-dark border-2 fw-bold text-uppercase',
                    cancelButton: 'border border-dark border-2 fw-bold text-uppercase'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit(); // Si confirma, envía
                }
            });
        });
    });

    // 2. Alerta genérica para REACTIVAR
    const formsReactivar = document.querySelectorAll('.form-reactivar');
    formsReactivar.forEach(form => {
        form.addEventListener('submit', function(event) {
            event.preventDefault();
            
            const tipo = form.getAttribute('data-tipo') || 'registro';

            Swal.fire({
                title: `¿REACTIVAR ${tipo.toUpperCase()}?`,
                text: "Volverá a estar disponible en el sistema.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2e7d32', // Verde éxito
                cancelButtonColor: '#10181F',  // Negro IEE
                confirmButtonText: '<i class="bi bi-power"></i> Sí, reactivar',
                cancelButtonText: 'Cancelar',
                background: '#fbfbfb',
                customClass: {
                    popup: 'border border-dark border-4 rounded-4 shadow-lg font-calibri',
                    confirmButton: 'border border-dark border-2 fw-bold text-uppercase',
                    cancelButton: 'border border-dark border-2 fw-bold text-uppercase'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });

    // Alerta genérica para INICIAR URNA / VOTACIÓN
    const formsIniciar = document.querySelectorAll('.form-iniciar');
    formsIniciar.forEach(form => {
        form.addEventListener('submit', function(event) {
            event.preventDefault();
            
            Swal.fire({
                title: '¿INICIAR VOTACIÓN?',
                text: "⚠️ ATENCIÓN: Una vez iniciada, la pantalla se bloqueará en modo urna hasta finalizar la jornada electoral. ¿Está seguro de continuar?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#C126B8', // Morado IEE
                cancelButtonColor: '#10181F',  // Negro IEE
                confirmButtonText: '<i class="bi bi-play-circle-fill"></i> Sí, iniciar urna',
                cancelButtonText: 'Cancelar',
                background: '#fbfbfb',
                customClass: {
                    popup: 'border border-dark border-4 rounded-4 shadow-lg font-calibri',
                    confirmButton: 'border border-dark border-2 fw-bold text-uppercase',
                    cancelButton: 'border border-dark border-2 fw-bold text-uppercase'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });
});