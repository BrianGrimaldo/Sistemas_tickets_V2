<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <div>
        <h1>Equipo de Soporte</h1>
        <p style="color: var(--text-secondary); margin-top: 0.25rem;">Trabajadores registrados en el sistema para la resolución de tickets.</p>
    </div>
    <a href="index.php?c=usuario&a=create" class="btn btn-primary">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <line x1="19" y1="8" x2="19" y2="14"></line>
            <line x1="22" y1="11" x2="16" y2="11"></line>
        </svg>
        Añadir Trabajador
    </a>
</div>

<div class="card" style="padding: 1rem;">
    <?php if (empty($trabajadores)): ?>
        <p style="text-align: center; padding: 2rem; color: var(--text-secondary);">No hay trabajadores registrados en el sistema.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nombre Completo</th>
                        <th>Correo Electrónico</th>
                        <th>Puesto / Área de Trabajo</th>
                        <th>Carga de Trabajo / Estado</th>
                        <th>Fecha Registro</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($trabajadores as $t): ?>
                        <tr>
                            <td style="font-weight: 500;"><?= htmlspecialchars($t['nombre']) ?></td>
                            <td style="font-family: monospace; font-size: 0.9rem;"><?= htmlspecialchars($t['correo']) ?></td>
                            <td>
                                <span style="background: rgba(43, 58, 142, 0.08); color: var(--accent); padding: 0.25rem 0.6rem; border-radius: 6px; font-size: 0.85rem; font-weight: 500; border: 1px solid rgba(43, 58, 142, 0.12);">
                                    <?= htmlspecialchars($t['puesto']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if (($t['disponibilidad'] ?? 'Disponible') === 'No Disponible'): ?>
                                    <span class="badge badge-urgente" style="font-size: 0.72rem; text-transform: none; letter-spacing: normal; padding: 0.2rem 0.5rem; animation: none;">
                                        🔴 Fuera de Turno
                                    </span>
                                <?php elseif ($t['en_proceso_count'] > 0 || $t['soporte_fisico_count'] > 0 || ($t['ticket_interno_count'] ?? 0) > 0): ?>
                                    <div style="display: flex; gap: 0.4rem; flex-wrap: wrap;">
                                        <?php if ($t['en_proceso_count'] > 0): ?>
                                            <span class="badge badge-proceso" style="font-size: 0.72rem; text-transform: none; letter-spacing: normal; padding: 0.2rem 0.5rem;">
                                                ⚙️ <?= $t['en_proceso_count'] ?> En proceso
                                            </span>
                                        <?php endif; ?>
                                        <?php if ($t['soporte_fisico_count'] > 0): ?>
                                            <span class="badge badge-fisico" style="font-size: 0.72rem; text-transform: none; letter-spacing: normal; padding: 0.2rem 0.5rem;">
                                                🛠️ <?= $t['soporte_fisico_count'] ?> Físico
                                            </span>
                                        <?php endif; ?>
                                        <?php if (($t['ticket_interno_count'] ?? 0) > 0): ?>
                                            <span class="badge badge-interno" style="font-size: 0.72rem; text-transform: none; letter-spacing: normal; padding: 0.2rem 0.5rem;" title="Ticket Interno: <?= htmlspecialchars($t['ticket_interno_titulo']) ?>">
                                                🔓 Interno: <?= htmlspecialchars(strlen($t['ticket_interno_titulo']) > 15 ? substr($t['ticket_interno_titulo'], 0, 15) . '...' : $t['ticket_interno_titulo']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="badge badge-resuelto" style="font-size: 0.72rem; text-transform: none; letter-spacing: normal; padding: 0.2rem 0.5rem;">
                                        ✅ Disponible
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td style="color: var(--text-muted); font-size: 0.9rem;"><?= htmlspecialchars($t['created_at']) ?></td>
                            <td class="td-actions">
                                <a href="index.php?c=usuario&a=edit&id=<?= $t['id'] ?>" class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;">Editar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
