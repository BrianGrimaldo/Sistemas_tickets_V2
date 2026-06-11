/**
 * Gestión de Tickets Internos - Completar Actividades
 * Ubicación: Página de índice de tickets internos
 * Funciones: Modal de confirmación para completar actividades
 */

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-completar').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();

            Swal.fire({
                title: '¿Completar actividad?',
                html: `
                    <div style="font-size:14px; color:#64748b;">
                        La actividad será marcada como <b>resuelta</b> y el tiempo registrado quedará finalizado.
                    </div>
                `,
                icon: 'success',
                iconColor: '#10b981',
                showCancelButton: true,
                confirmButtonText: '✓ Sí, completar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                focusCancel: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#64748b',
                background: '#ffffff',
                borderRadius: '16px',
                width: '480px',
                showClass: {
                    popup: 'animate__animated animate__fadeInDown'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutUp'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Completando...',
                        text: 'Guardando cambios',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    window.location.href = this.href;
                }
            });
        });
    });
});
