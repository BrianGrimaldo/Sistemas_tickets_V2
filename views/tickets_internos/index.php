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

<!-- SECTION 1: Tickets en Proceso -->
<div class="card" style="padding: 1.5rem; margin-bottom: 2rem;">
    <h2 style="font-size: 1.25rem; margin-bottom: 1rem; border-bottom: 2px solid #e9d5ff; padding-bottom: 0.5rem; color: #7e22ce; display: flex; align-items: center; gap: 0.5rem;">
        ⚙️ Actividades en Proceso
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
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ticketsEnProceso as $t): ?>
                        <tr>
                            <td class="td-consecutivo" style="color: #7e22ce;"><?= htmlspecialchars($t['consecutivo']) ?></td>
                            <td style="font-weight: 600; font-size: 0.95rem;"><?= htmlspecialchars($t['titulo']) ?></td>
                            <td style="font-size: 0.9rem; max-width: 350px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?= htmlspecialchars($t['descripcion']) ?>">
                                <?= htmlspecialchars($t['descripcion']) ?>
                            </td>
                            <td style="font-size: 0.85rem; color: var(--text-secondary); white-space: nowrap;">
                                <?= date('d/m/Y H:i', strtotime($t['created_at'])) ?>
                            </td>
                            <td>
                                <span class="badge badge-interno" style="font-size: 0.75rem; padding: 0.25rem 0.5rem;">
                                    En proceso
                                </span>
                            </td>
                            <td class="td-actions">
                                <a href="index.php?c=ticketInterno&a=resolve&id=<?= $t['id'] ?>" class="btn btn-primary" style="background: #10b981; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.2); padding: 0.4rem 0.8rem; font-size: 0.85rem;" onclick="return confirm('¿Estás seguro de marcar esta actividad como resuelta?')">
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
    <h2 style="font-size: 1.25rem; margin-bottom: 1rem; border-bottom: 2px solid #e2e8f0; padding-bottom: 0.5rem; color: var(--text-secondary); display: flex; align-items: center; gap: 0.5rem;">
        ✅ Historial de Actividades Resueltas
    </h2>
    
    <?php if (empty($ticketsResueltos)): ?>
        <div style="text-align: center; padding: 2rem 0; color: var(--text-secondary);">
            <p style="font-size: 1rem; margin-bottom: 0.25rem;">Sin registros completados aún</p>
            <p style="font-size: 0.85rem; color: var(--text-muted);">Las actividades resueltas se archivarán en esta sección.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Consecutivo</th>
                        <th>Título de la Actividad</th>
                        <th>Descripción</th>
                        <th>Creado</th>
                        <th>Completado</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ticketsResueltos as $t): ?>
                        <tr>
                            <td class="td-consecutivo" style="color: var(--text-muted); text-decoration: line-through;"><?= htmlspecialchars($t['consecutivo']) ?></td>
                            <td style="font-weight: 500; font-size: 0.95rem; color: var(--text-secondary);"><?= htmlspecialchars($t['titulo']) ?></td>
                            <td style="font-size: 0.9rem; color: var(--text-secondary); max-width: 350px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?= htmlspecialchars($t['descripcion']) ?>">
                                <?= htmlspecialchars($t['descripcion']) ?>
                            </td>
                            <td style="font-size: 0.85rem; color: var(--text-muted); white-space: nowrap;">
                                <?= date('d/m/Y H:i', strtotime($t['created_at'])) ?>
                            </td>
                            <td style="font-size: 0.85rem; color: #10b981; font-weight: 600; white-space: nowrap;">
                                <?= date('d/m/Y H:i', strtotime($t['resolved_at'])) ?>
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

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
