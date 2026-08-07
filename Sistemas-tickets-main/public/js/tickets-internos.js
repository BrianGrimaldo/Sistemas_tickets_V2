/**
 * Filtrado de Tickets Internos por Fecha
 * Ubicación: Página de índice de tickets internos
 * Funciones: Filtrar, contar, limpiar filtros
 */

const fechaInput = document.getElementById('filtro-fecha-resuelto');

if (fechaInput) {
    // Establecer fecha actual como default
    fechaInput.addEventListener('change', function() {
        filtrarPorFecha(this.value);
    });
    
    // Ejecutar filtro al cargar la página
    document.addEventListener('DOMContentLoaded', function() {
        filtrarPorFecha(fechaInput.value);
    });
}

/**
 * Filtrar tabla por fecha de resolución
 */
function filtrarPorFecha(fecha) {
    const tbody = document.getElementById('resueltos-tbody');
    if (!tbody) return;

    const rows = tbody.querySelectorAll('tr[data-resolved-date]');
    const noResults = document.getElementById('resueltos-no-results');
    const tableWrapper = document.getElementById('resueltos-table-wrapper');
    const countBadge = document.getElementById('resueltos-count-badge');
    const btnLimpiar = document.getElementById('btn-limpiar-fecha');
    let visible = 0;

    rows.forEach(row => {
        const rowDate = row.getAttribute('data-resolved-date');
        const match = !fecha || rowDate === fecha;
        row.style.display = match ? '' : 'none';
        if (match) visible++;
    });

    if (visible === 0) {
        if (tableWrapper) tableWrapper.style.display = 'none';
        if (noResults) noResults.style.display = 'block';
    } else {
        if (tableWrapper) tableWrapper.style.display = '';
        if (noResults) noResults.style.display = 'none';
    }

    if (countBadge) countBadge.textContent = visible;
    if (btnLimpiar) {
        btnLimpiar.style.display = fecha ? 'inline-flex' : 'none';
    }
}

/**
 * Limpiar filtro de fecha
 */
function limpiarFiltroFecha() {
    if (fechaInput) {
        fechaInput.value = '';
        filtrarPorFecha('');
    }
}

/**
 * Toggle estado de tickets internos
 */
document.addEventListener('DOMContentLoaded', function () {
    const btns = document.querySelectorAll('[data-toggle-btn]');
    btns.forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const action = this.getAttribute('data-action');
            const id = this.getAttribute('data-id');
            window.location.href = `index.php?c=ticketInterno&a=${action}&id=${id}`;
        });
    });
});
