<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <div>
        <h1>Tickets Internos</h1>
        <p style="color: var(--text-secondary); margin-top: 0.25rem;">Registra y administra tus actividades y reportes internos de soporte.</p>
    </div>
    <a href="index.php?c=ticketInterno&a=create" class="btn btn-primary">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        Registrar Ticket Interno
    </a>
</div>

<!-- SECTION 0: Actividad del Equipo -->
<div class="card" style="padding: 1.5rem; margin-bottom: 2rem;">
    <h2 style="font-size: 1.25rem; margin-bottom: 1rem; border-bottom: 2px solid #dbeafe; padding-bottom: 0.5rem; color: #2563eb; display: flex; align-items: center; gap: 0.5rem;">
        👥 Actividad del Equipo
        <?php if (!empty($teamByWorker)): ?>
            <span style="background: #dbeafe; color: #2563eb; font-size: 0.75rem; padding: 0.15rem 0.5rem; border-radius: 9999px; font-weight: 600;">
                <?= count($allTeamTickets) ?> activo<?= count($allTeamTickets) !== 1 ? 's' : '' ?>
            </span>
        <?php endif; ?>
    </h2>

    <?php if (empty($teamByWorker)): ?>
        <div style="text-align: center; padding: 2rem 0; color: var(--text-secondary);">
            <p style="font-size: 2rem; margin-bottom: 0.5rem;">🎉</p>
            <p style="font-size: 1rem; margin-bottom: 0.25rem;">Ningún miembro del equipo tiene tickets internos activos</p>
            <p style="font-size: 0.85rem; color: var(--text-muted);">Cuando alguien registre una actividad interna, aparecerá aquí.</p>
        </div>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 1rem;">
            <?php foreach ($teamByWorker as $wid => $worker): ?>
                <div style="border: 1px solid <?= $wid == $_SESSION['user']['id'] ? '#c7d2fe' : 'var(--border-glass)' ?>; border-radius: 10px; overflow: hidden; background: <?= $wid == $_SESSION['user']['id'] ? '#f5f3ff' : '#fff' ?>; transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 16px rgba(0,0,0,0.08)'" onmouseout="this.style.transform=''; this.style.boxShadow=''">
                    <!-- Worker header -->
                    <div style="display: flex; align-items: center; gap: 0.75rem; padding: 0.85rem 1rem; background: <?= $wid == $_SESSION['user']['id'] ? 'linear-gradient(135deg, #ede9fe, #e0e7ff)' : 'var(--bg-primary)' ?>; border-bottom: 1px solid <?= $wid == $_SESSION['user']['id'] ? '#c7d2fe' : 'var(--border-glass)' ?>;">
                        <div style="width: 36px; height: 36px; border-radius: 50%; background: <?= $wid == $_SESSION['user']['id'] ? 'var(--accent)' : '#64748b' ?>; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem; flex-shrink: 0;">
                            <?= strtoupper(mb_substr($worker['nombre'], 0, 2)) ?>
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-weight: 600; font-size: 0.9rem; color: var(--text-primary); display: flex; align-items: center; gap: 0.4rem;">
                                <?= htmlspecialchars($worker['nombre']) ?>
                                <?php if ($wid == $_SESSION['user']['id']): ?>
                                    <span style="background: var(--accent); color: #fff; font-size: 0.6rem; padding: 0.1rem 0.35rem; border-radius: 4px; font-weight: 600;">TÚ</span>
                                <?php endif; ?>
                            </div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);"><?= htmlspecialchars($worker['puesto']) ?></div>
                        </div>
                        <div style="text-align: right;">
                            <span style="background: #f3e8ff; color: #7e22ce; font-size: 0.7rem; padding: 0.2rem 0.5rem; border-radius: 6px; font-weight: 600; border: 1px solid #e9d5ff;">
                                <?= count($worker['tickets']) ?> tarea<?= count($worker['tickets']) !== 1 ? 's' : '' ?>
                            </span>
                        </div>
                    </div>
                    <!-- Worker tickets -->
                    <div style="padding: 0.5rem;">
                        <?php foreach ($worker['tickets'] as $idx => $tt): ?>
                            <div style="padding: 0.65rem 0.75rem; <?= $idx > 0 ? 'border-top: 1px solid rgba(0,0,0,0.05);' : '' ?>">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 0.5rem;">
                                    <div style="flex: 1; min-width: 0;">
                                        <div style="font-weight: 600; font-size: 0.85rem; color: var(--text-primary); margin-bottom: 0.15rem; display: flex; align-items: center; gap: 0.4rem;">
                                            <?= htmlspecialchars($tt['titulo']) ?>
                                            <?php if ($tt['estado'] === 'Pausado'): ?>
                                                <span style="background: #e2e8f0; color: #475569; font-size: 0.6rem; padding: 0.1rem 0.35rem; border-radius: 4px; font-weight: 600;">⏸ PAUSADO</span>
                                            <?php endif; ?>
                                        </div>
                                        <div style="font-size: 0.8rem; color: var(--text-secondary); line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                            <?= htmlspecialchars($tt['descripcion']) ?>
                                        </div>
                                    </div>
                                </div>
                                <div style="display: flex; align-items: center; gap: 0.75rem; margin-top: 0.4rem;">
                                    <span style="font-family: monospace; font-size: 0.7rem; color: #7e22ce; font-weight: 600;"><?= htmlspecialchars($tt['consecutivo']) ?></span>
                                    <span style="font-size: 0.7rem; color: var(--text-muted);">⏱ <?= TicketInterno::formatSegundos(TicketInterno::getTrabajoSegundos($tt)) ?></span>
                                    <span style="font-size: 0.7rem; color: var(--text-muted);"><?= date('d/m H:i', strtotime($tt['created_at'])) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- SECTION 1: Mis Tickets en Proceso -->
<div class="card" style="padding: 1.5rem; margin-bottom: 2rem;">
    <h2 style="font-size: 1.25rem; margin-bottom: 1rem; border-bottom: 2px solid #e9d5ff; padding-bottom: 0.5rem; color: #7e22ce; display: flex; align-items: center; gap: 0.5rem;">
        ⚙️ Mis Actividades en Proceso
        <?php if (!empty($ticketsEnProceso)): ?>
            <span style="background: #f3e8ff; color: #7e22ce; font-size: 0.75rem; padding: 0.15rem 0.5rem; border-radius: 9999px; font-weight: 600;">
                <?= count($ticketsEnProceso) ?>
            </span>
        <?php endif; ?>
    </h2>
    
    <?php if (empty($ticketsEnProceso)): ?>
        <div style="text-align: center; padding: 2rem 0; color: var(--text-secondary);">
            <p style="font-size: 1.1rem; margin-bottom: 0.25rem;">No tienes tickets internos en proceso</p>
            <p style="font-size: 0.85rem; color: var(--text-muted);">Usa el botón superior para registrar una actividad interna en la que estés trabajando.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Consecutivo</th>
                        <th>Título de la Actividad</th>
                        <th>Descripción / Notas</th>
                        <th>Creado</th>
                        <th>Tiempo</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ticketsEnProceso as $t): ?>
                        <tr>
                            <td class="td-consecutivo" style="color: #7e22ce;"><?= htmlspecialchars($t['consecutivo']) ?></td>
                            <td style="font-weight: 600; font-size: 0.95rem;"><?= htmlspecialchars($t['titulo']) ?></td>
                            <td style="font-size: 0.9rem; max-width: 350px;" title="<?= htmlspecialchars($t['descripcion']) ?>">
                                <div style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.4;">
                                    <?= htmlspecialchars($t['descripcion']) ?>
                                </div>
                            </td>
                            <td style="font-size: 0.85rem; color: var(--text-secondary); white-space: nowrap;">
                                <?= date('d/m/Y H:i', strtotime($t['created_at'])) ?>
                            </td>
                            <td style="font-size: 0.8rem; white-space: nowrap;">
                                <?php if ($t['estado'] === 'En proceso'): ?>
                                    <span style="background: #dbeafe; color: #1e40af; padding: 0.15rem 0.4rem; border-radius: 4px; font-weight: 600; font-size: 0.75rem;">
                                        ⏱ <?= TicketInterno::formatSegundos(TicketInterno::getTrabajoSegundos($t)) ?>
                                    </span>
                                <?php else: ?>
                                    <span style="background: #f1f5f9; color: #475569; padding: 0.15rem 0.4rem; border-radius: 4px; font-weight: 600; font-size: 0.75rem;">
                                        ⏸ <?= TicketInterno::formatSegundos(TicketInterno::getTrabajoSegundos($t)) ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($t['estado'] === 'En proceso'): ?>
                                    <span class="badge badge-interno" style="font-size: 0.75rem; padding: 0.25rem 0.5rem; background: #dbeafe; color: #1e40af;">
                                        En proceso
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-interno" style="font-size: 0.75rem; padding: 0.25rem 0.5rem; background: #e2e8f0; color: #475569;">
                                        Pausado
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="td-actions" style="display: flex; gap: 0.5rem; justify-content: flex-end; align-items: center;">
                                <?php if ($t['estado'] === 'En proceso'): ?>
                                    <a href="index.php?c=ticketInterno&a=pause&id=<?= $t['id'] ?>" class="btn" style="background: #f59e0b; color: white; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.2); padding: 0.4rem 0.8rem; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 0.25rem; border-radius: 6px; text-decoration: none; font-weight: 500;">
                                        ⏸ Pausar
                                    </a>
                                <?php else: ?>
                                    <a href="index.php?c=ticketInterno&a=resume&id=<?= $t['id'] ?>" class="btn" style="background: #3b82f6; color: white; box-shadow: 0 2px 8px rgba(59, 130, 246, 0.2); padding: 0.4rem 0.8rem; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 0.25rem; border-radius: 6px; text-decoration: none; font-weight: 500;">
                                        ▶ Reanudar
                                    </a>
                                <?php endif; ?>
                                <a href="index.php?c=ticketInterno&a=resolve&id=<?= $t['id'] ?>"
                                    class="btn btn-primary btn-completar"
                                    style="background: #10b981; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.2); padding: 0.4rem 0.8rem; font-size: 0.85rem;">
                                    ✓ Completar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- SECTION 2: Tickets Resueltos -->
<div class="card" style="padding: 1.5rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; border-bottom: 2px solid #e2e8f0; padding-bottom: 0.75rem; flex-wrap: wrap; gap: 0.75rem;">
        <h2 style="font-size: 1.25rem; margin: 0; border: none; padding: 0; color: var(--text-secondary); display: flex; align-items: center; gap: 0.5rem;">
            ✅ Historial de Actividades Resueltas
            <?php if (!empty($ticketsResueltos)): ?>
                <span id="resueltos-count-badge" style="background: var(--success-bg); color: var(--success); font-size: 0.75rem; padding: 0.15rem 0.5rem; border-radius: 9999px; font-weight: 600;">
                    <?= count($ticketsResueltos) ?>
                </span>
            <?php endif; ?>
        </h2>

        <?php if (!empty($ticketsResueltos)): ?>
        <!-- Date Filter -->
        <div style="display: flex; align-items: center; gap: 0.5rem;">
            <label for="filtro-fecha-resuelto" style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.03em; white-space: nowrap;">📅 Filtrar por fecha:</label>
            <input type="date" id="filtro-fecha-resuelto" value="<?= date('Y-m-d') ?>" style="padding: 0.35rem 0.6rem; border: 1px solid var(--border-glass); border-radius: 8px; font-family: var(--font-sans); font-size: 0.85rem; color: var(--text-primary); background: #fff; cursor: pointer; outline: none; transition: border-color 0.2s, box-shadow 0.2s;" onfocus="this.style.borderColor='var(--accent)'; this.style.boxShadow='0 0 0 3px var(--accent-glow)';" onblur="this.style.borderColor='var(--border-glass)'; this.style.boxShadow='none';">
            <button id="btn-limpiar-fecha" onclick="limpiarFiltroFecha()" style="display: none; padding: 0.35rem 0.6rem; border: 1px solid var(--border-glass); border-radius: 8px; background: #fff; color: var(--text-secondary); font-family: var(--font-sans); font-size: 0.8rem; cursor: pointer; transition: all 0.2s; white-space: nowrap;" onmouseover="this.style.background='var(--danger-bg)'; this.style.color='var(--danger)'; this.style.borderColor='#fecaca'" onmouseout="this.style.background='#fff'; this.style.color='var(--text-secondary)'; this.style.borderColor='var(--border-glass)'">
                ✕ Limpiar
            </button>
        </div>
        <?php endif; ?>
    </div>

    <!-- No results message (hidden by default) -->
    <div id="resueltos-no-results" style="display: none; text-align: center; padding: 2rem 0; color: var(--text-secondary);">
        <p style="font-size: 1.5rem; margin-bottom: 0.5rem;">🔍</p>
        <p style="font-size: 1rem; margin-bottom: 0.25rem;">No se encontraron actividades resueltas en esta fecha</p>
        <p style="font-size: 0.85rem; color: var(--text-muted);">Selecciona otra fecha o limpia el filtro para ver todas.</p>
    </div>
    
    <?php if (empty($ticketsResueltos)): ?>
        <div style="text-align: center; padding: 2rem 0; color: var(--text-secondary);">
            <p style="font-size: 1rem; margin-bottom: 0.25rem;">Sin registros completados aún</p>
            <p style="font-size: 0.85rem; color: var(--text-muted);">Las actividades resueltas se archivarán en esta sección.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive" id="resueltos-table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Consecutivo</th>
                        <th>Título de la Actividad</th>
                        <th>Descripción</th>
                        <th>Creado</th>
                        <th>Completado</th>
                        <th>Duración</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody id="resueltos-tbody">
                    <?php foreach ($ticketsResueltos as $t): ?>
                        <tr data-resolved-date="<?= date('Y-m-d', strtotime($t['resolved_at'])) ?>">
                            <td class="td-consecutivo" style="color: var(--text-muted);"><?= htmlspecialchars($t['consecutivo']) ?></td>
                            <td style="font-weight: 500; font-size: 0.95rem; color: var(--text-secondary);"><?= htmlspecialchars($t['titulo']) ?></td>
                            <td style="font-size: 0.9rem; color: var(--text-secondary); max-width: 300px;" title="<?= htmlspecialchars($t['descripcion']) ?>">
                                <div style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.4;">
                                    <?= htmlspecialchars($t['descripcion']) ?>
                                </div>
                            </td>
                            <td style="font-size: 0.85rem; color: var(--text-muted); white-space: nowrap;">
                                <?= date('d/m/Y H:i', strtotime($t['created_at'])) ?>
                            </td>
                            <td style="font-size: 0.85rem; color: #10b981; font-weight: 600; white-space: nowrap;">
                                <?= date('d/m/Y H:i', strtotime($t['resolved_at'])) ?>
                            </td>
                            <td style="font-size: 0.8rem; white-space: nowrap;">
                                <span style="background: var(--success-bg); color: var(--success); padding: 0.15rem 0.4rem; border-radius: 4px; font-weight: 600; font-size: 0.75rem;">
                                    <?= TicketInterno::formatSegundos(TicketInterno::getTrabajoSegundos($t)) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-resuelto" style="font-size: 0.75rem; padding: 0.25rem 0.5rem;">
                                    Resuelto
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Date filter script -->
<script>
(function() {
    const fechaInput = document.getElementById('filtro-fecha-resuelto');
    if (!fechaInput) return;

    fechaInput.addEventListener('change', function() {
        filtrarPorFecha(this.value);
    });

    window.limpiarFiltroFecha = function() {
        fechaInput.value = '';
        filtrarPorFecha('');
    };

    // Aplicar filtro por defecto en carga
    if (fechaInput.value) {
        filtrarPorFecha(fechaInput.value);
    }

    function filtrarPorFecha(fecha) {
        const tbody = document.getElementById('resueltos-tbody');
        if (!tbody) return;
        const rows = tbody.querySelectorAll('tr[data-resolved-date]');
        const noResults = document.getElementById('resueltos-no-results');
        const tableWrapper = document.getElementById('resueltos-table-wrapper');
        const countBadge = document.getElementById('resueltos-count-badge');
        const btnLimpiar = document.getElementById('btn-limpiar-fecha');
        let visible = 0;

        rows.forEach(function(row) {
            if (!fecha || row.getAttribute('data-resolved-date') === fecha) {
                row.style.display = '';
                visible++;
            } else {
                row.style.display = 'none';
            }
        });

        // Show/hide no results message
        if (fecha && visible === 0) {
            if (noResults) noResults.style.display = 'block';
            if (tableWrapper) tableWrapper.style.display = 'none';
        } else {
            if (noResults) noResults.style.display = 'none';
            if (tableWrapper) tableWrapper.style.display = '';
        }

        // Update count badge
        if (countBadge) {
            countBadge.textContent = visible;
        }

        // Show/hide clear button
        if (btnLimpiar) {
            btnLimpiar.style.display = fecha ? 'inline-block' : 'none';
        }
    }
})();
</script>

<script>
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
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
