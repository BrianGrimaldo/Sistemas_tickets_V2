<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php 
$correos_autorizados = ['sistemas@einsursupply.com', 'aux3.sistemas@einsursupply.com'];
$isSysAdmin = (isset($_SESSION['user']) && in_array($_SESSION['user']['correo'] ?? '', $correos_autorizados)); 
?>
<?php
    $empresaActiva = $_SESSION['user']['empresa_acceso'] ?? 'Todas';
    if ($empresaActiva === 'Todas' && !empty($_GET['empresa'])) {
        $empresaActiva = $_GET['empresa'];
    }
?>
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
    <div>
        <h1 style="font-size: 1.3rem; margin: 0;">Tablero de Tickets<?php if ($empresaActiva !== 'Todas'): ?> <span style="font-size: 0.6em; font-weight: 500; background: var(--accent-bg); color: var(--accent); padding: 0.2rem 0.6rem; border-radius: 20px; vertical-align: middle; border: 1px solid rgba(43, 58, 142, 0.15);">🏢 <?= htmlspecialchars($empresaActiva) ?></span><?php endif; ?></h1>
        <p style="color: var(--text-secondary); margin-top: 0.1rem; font-size: 0.82rem;">Visualiza, filtra y da seguimiento a los reportes de soporte.</p>
    </div>
    <a href="index.php?c=ticket&a=create" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.85rem;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        Registrar Ticket
    </a>
</div>

<!-- Dashboard Summary Metrics -->
<div class="summary-cards" id="summary-container">
    <div class="summary-card">
        <div class="summary-info">
            <h3>Total Tickets</h3>
            <p><?= $counts['total'] ?></p>
        </div>
        <div class="summary-icon icon-all">📁</div>
    </div>
    <div class="summary-card">
        <div class="summary-info">
            <h3>Abiertos</h3>
            <p><?= $counts['abiertos'] ?></p>
        </div>
        <div class="summary-icon icon-open">💬</div>
    </div>
    <div class="summary-card">
        <div class="summary-info">
            <h3>En Proceso</h3>
            <p><?= $counts['en_proceso'] ?></p>
        </div>
        <div class="summary-icon icon-process">⚙️</div>
    </div>
    <div class="summary-card" style="border-bottom: 3px solid var(--gold);">
        <div class="summary-info">
            <h3>Soporte Físico</h3>
            <p><?= $counts['soporte_fisico'] ?></p>
        </div>
        <div class="summary-icon" style="background: var(--gold-light); color: var(--gold);">🛠️</div>
    </div>
    <div class="summary-card" style="border-bottom: 3px solid #ea580c;">
        <div class="summary-info">
            <h3>Reabiertos</h3>
            <p><?= $counts['reabiertos'] ?? 0 ?></p>
        </div>
        <div class="summary-icon icon-reopened">🔓</div>
    </div>
    <div class="summary-card">
        <div class="summary-info">
            <h3>Resueltos</h3>
            <p><?= $counts['resueltos'] ?></p>
        </div>
        <div class="summary-icon icon-resolved">✅</div>
    </div>
</div>

<!-- Filter Bar -->
<div class="card" style="padding: 0.6rem 1rem; margin-bottom: 0.75rem;">
    <form method="GET" action="index.php" id="filter-form">
        <input type="hidden" name="c" value="ticket" style="display:none;">
        <input type="hidden" name="a" value="index" style="display:none;">
        
        <div class="filters-container">

            <div class="filter-group search-group">
                <label for="search">🔍 Buscador</label>
                <input type="text" name="search" id="search" class="form-control" placeholder="Consecutivo, correo, nombre..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            </div>

            <div class="filter-group">
                <label for="estado">Estado</label>
                <select name="estado" id="estado" class="form-control">
                    <option value="">Todos</option>
                    <option value="Abierto" <?= ($_GET['estado'] ?? '') === 'Abierto' ? 'selected' : '' ?>>Abierto</option>
                    <option value="En proceso" <?= ($_GET['estado'] ?? '') === 'En proceso' ? 'selected' : '' ?>>En proceso</option>
                    <option value="Soporte Físico" <?= ($_GET['estado'] ?? '') === 'Soporte Físico' ? 'selected' : '' ?>>Soporte Físico</option>
                    <option value="Reabierto" <?= ($_GET['estado'] ?? '') === 'Reabierto' ? 'selected' : '' ?>>Reabierto</option>
                    <option value="Resuelto" <?= ($_GET['estado'] ?? '') === 'Resuelto' ? 'selected' : '' ?>>Resuelto</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="prioridad">Prioridad</label>
                <select name="prioridad" id="prioridad" class="form-control">
                    <option value="">Todas</option>
                    <option value="Alta" <?= ($_GET['prioridad'] ?? '') === 'Alta' ? 'selected' : '' ?>>Alta</option>
                    <option value="Media" <?= ($_GET['prioridad'] ?? '') === 'Media' ? 'selected' : '' ?>>Media</option>
                    <option value="Baja" <?= ($_GET['prioridad'] ?? '') === 'Baja' ? 'selected' : '' ?>>Baja</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="trabajador_id">Asignado</label>
                <select name="trabajador_id" id="trabajador_id" class="form-control">
                    <option value="">Cualquiera</option>
                    <option value="none" <?= ($_GET['trabajador_id'] ?? '') === 'none' ? 'selected' : '' ?>>Sin Asignar</option>
                    <?php foreach ($trabajadores as $trabajador): ?>
                        <option value="<?= $trabajador['id'] ?>" <?= (isset($_GET['trabajador_id']) && $_GET['trabajador_id'] == $trabajador['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($trabajador['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <?php if (($_SESSION['user']['empresa_acceso'] ?? 'Todas') === 'Todas'): ?>
            <div class="filter-group">
                <label for="empresa">Empresa</label>
                <select name="empresa" id="empresa" class="form-control">
                    <option value="">Todas</option>
                    <?php 
                    $empresasList = ['Einsur supply', 'SCG', 'Prosime', 'PSV industrial', 'Cafe valentina', 'La casita do brasil', 'INNOVA', 'CVO', 'JVA', 'Otros'];
                    foreach ($empresasList as $emp): ?>
                        <option value="<?= $emp ?>" <?= ($_GET['empresa'] ?? '') === $emp ? 'selected' : '' ?>><?= $emp ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>

            <div class="filter-group">
                <label for="fecha_desde">Desde</label>
                <input type="date" name="fecha_desde" id="fecha_desde" class="form-control" value="<?= htmlspecialchars($_GET['fecha_desde'] ?? '') ?>">
            </div>

            <div class="filter-group">
                <label for="fecha_hasta">Hasta</label>
                <input type="date" name="fecha_hasta" id="fecha_hasta" class="form-control" value="<?= htmlspecialchars($_GET['fecha_hasta'] ?? '') ?>">
            </div>

            <div class="filter-actions">
                <button type="submit" style="display:none;">Filtrar</button>
                <a href="index.php?c=ticket&a=index" class="btn btn-secondary" style="padding: 0.38rem 0.7rem; font-size: 0.8rem;" title="Limpiar Filtros">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path><polyline points="3 3 3 8 8 8"></polyline></svg>
                </a>
            </div>

        </div>
    </form>
</div>

<!-- Tickets Table -->
<div class="card" style="padding: 1rem;" id="table-container">
    <?php if (empty($tickets)): ?>
        <div style="text-align: center; padding: 3rem 0; color: var(--text-secondary);">
            <p style="font-size: 1.2rem; margin-bottom: 0.5rem;">No se encontraron tickets</p>
            <p style="font-size: 0.9rem; color: var(--text-muted);">Prueba cambiando los filtros o registra un nuevo ticket.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Consecutivo</th>
                        <th>Solicitante</th>
                        <th>Área</th>
                        <th>Tipo Solicitud</th>
                        <th>Prioridad</th>
                        <th>Estado</th>
                        <th>Asignado</th>
                        <th>Creado</th>
                        <th>Resuelto</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tickets as $t): ?>
                        <tr>
                            <td class="td-consecutivo"><?= htmlspecialchars($t['consecutivo']) ?></td>
                            <td style="font-size: 0.9rem; font-weight: 500;">
                                <?= htmlspecialchars($t['nombre_solicitante'] ?? $t['correo_solicitante']) ?>
                                <?php if (!empty($t['empresa'])): ?>
                                    <span style="font-size: 0.75rem; font-weight: 600; color: var(--accent); background: var(--accent-light); padding: 1px 6px; border-radius: 4px; margin-left: 4px;"><?= htmlspecialchars($t['empresa']) ?></span>
                                <?php endif; ?>
                                <div style="font-size: 0.78rem; color: var(--text-muted); font-weight: 400;"><?= htmlspecialchars($t['correo_solicitante']) ?></div>
                            </td>
                            <td><?= htmlspecialchars($t['area']) ?></td>
                            <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?= htmlspecialchars($t['tipo_solicitud']) ?>"><?= htmlspecialchars($t['tipo_solicitud']) ?></td>
                            <td>
                                <span class="badge badge-<?= strtolower($t['prioridad']) ?>">
                                    <?= htmlspecialchars($t['prioridad']) ?>
                                </span>
                            </td>
                            <td>
                                <?php
                                $badgeClass = '';
                                switch($t['estado']) {
                                    case 'Abierto': $badgeClass = 'abierto'; break;
                                    case 'En proceso': $badgeClass = 'proceso'; break;
                                    case 'Soporte Físico': $badgeClass = 'fisico'; break;
                                    case 'Resuelto': $badgeClass = 'resuelto'; break;
                                    case 'Reabierto': $badgeClass = 'reabierto'; break;
                                    default: $badgeClass = 'secondary';
                                }
                                ?>
                                <span class="badge badge-<?= $badgeClass ?>">
                                    <?= htmlspecialchars($t['estado']) ?>
                                </span>
                            </td>
                            <td style="font-size: 0.9rem; color: <?= $t['trabajador_nombre'] ? 'var(--text-primary)' : 'var(--text-muted)' ?>;">
                                <?= $t['trabajador_nombre'] ? htmlspecialchars($t['trabajador_nombre']) : '<em>Sin asignar</em>' ?>
                            </td>
                            <td style="font-size: 0.82rem; color: var(--text-secondary); white-space: nowrap;">
                                <?php
                                    $creado = new DateTime($t['created_at']);
                                    echo $creado->format('d/m/Y');
                                ?>
                            </td>
                            <td style="font-size: 0.82rem; white-space: nowrap;">
                                <?php if (!empty($t['resolved_at'])): ?>
                                    <?php $resuelto = new DateTime($t['resolved_at']); ?>
                                    <span style="color: var(--success);"><?= $resuelto->format('d/m/Y') ?></span>
                                <?php else: ?>
                                    <span style="color: var(--text-muted);">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="td-actions" style="display: flex; gap: 0.5rem; justify-content: flex-end; align-items: center;">
                                <a href="index.php?c=ticket&a=show&id=<?= $t['id'] ?>" class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;">Ver Detalles</a>
                                <?php if ($isSysAdmin): ?>
                                    <button class="btn-eliminar-ticket" data-id="<?= $t['id'] ?>" data-consecutivo="<?= htmlspecialchars($t['consecutivo']) ?>" title="Eliminar ticket" style="background: none; border: none; cursor: pointer; padding: 0.35rem; border-radius: 6px; color: #94a3b8; transition: all 0.2s; display: flex; align-items: center;" onmouseover="this.style.color='#ef4444'; this.style.background='#fef2f2';" onmouseout="this.style.color='#94a3b8'; this.style.background='none';">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ----------------------------------------------------
    // Búsqueda y filtrado dinámico (AJAX)
    // ----------------------------------------------------
    const form = document.getElementById('filter-form');
    const filtersContainer = document.querySelector('.filters-container');
    const tableContainer = document.getElementById('table-container');
    const summaryContainer = document.getElementById('summary-container');

    if (!form || !filtersContainer) return;

    let debounceTimer;

    function fetchResults() {
        const url = new URL(form.action || window.location.href, window.location.origin);
        const formData = new FormData(form);
        const searchParams = new URLSearchParams();
        
        for (const [key, value] of formData.entries()) {
            searchParams.append(key, value);
        }
        
        url.search = searchParams.toString();

        // Actualizar la URL sin recargar
        window.history.replaceState({}, '', url);

        // Fetch de los nuevos resultados
        fetch(url)
            .then(res => res.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                
                // Actualizar la tabla
                const newTableContainer = doc.getElementById('table-container');
                if(newTableContainer && tableContainer) {
                    tableContainer.innerHTML = newTableContainer.innerHTML;
                    bindDeleteEvents();
                }

                // Actualizar contadores
                const newSummaryContainer = doc.getElementById('summary-container');
                if(newSummaryContainer && summaryContainer) {
                    summaryContainer.innerHTML = newSummaryContainer.innerHTML;
                }
            })
            .catch(err => console.error('Error al actualizar resultados:', err));
    }

    // Escuchar cambios en todos los inputs y selects dentro del contenedor de filtros
    filtersContainer.querySelectorAll('input, select').forEach(element => {
        element.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(fetchResults, 400);
        });
        element.addEventListener('change', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(fetchResults, 100); // selects reaccionan más rápido
        });
    });

    // ----------------------------------------------------
    // Eliminación de tickets
    // ----------------------------------------------------
    function bindDeleteEvents() {
        const deleteBtns = document.querySelectorAll('.btn-eliminar-ticket');
        deleteBtns.forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const ticketId = this.getAttribute('data-id');
                const consecutivo = this.getAttribute('data-consecutivo');

                Swal.fire({
                    title: '¿Eliminar Ticket?',
                    text: `Estás a punto de eliminar el ticket ${consecutivo}. Esta acción no se puede deshacer.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = `index.php?c=ticket&a=delete&id=${ticketId}`;
                    }
                });
            });
        });
    }

    // Bind inicial
    bindDeleteEvents();
    
    // Evitar el submit tradicional del formulario
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        clearTimeout(debounceTimer);
        fetchResults();
    });
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
