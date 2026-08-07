<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php 
$correos_autorizados = ['sistemas@einsursupply.com', 'aux3.sistemas@einsursupply.com'];
$isSysAdmin = (isset($_SESSION['user']) && in_array($_SESSION['user']['correo'], $correos_autorizados)); 
?>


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
        <?php foreach ($trabajadores as $idx => $t): ?>
            <?php
                $isOffline = (($t['disponibilidad'] ?? 'Disponible') === 'No Disponible');
                $totalActive = $t['en_proceso_count'] + $t['soporte_fisico_count'] + ($t['ticket_interno_count'] ?? 0);
                $hasWork = $totalActive > 0;
            ?>
            <div style="<?= $idx > 0 ? 'border-top: 1px solid var(--border-glass);' : '' ?> padding: 1.25rem 1rem; transition: background 0.15s;" onmouseover="this.style.background='var(--accent-light)'" onmouseout="this.style.background=''">
                <!-- Worker Header Row -->
                <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
                    <!-- Avatar -->
                    <div style="width: 44px; height: 44px; border-radius: 50%; background: <?= $isOffline ? '#94a3b8' : ($hasWork ? '#f59e0b' : 'var(--success)') ?>; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.9rem; flex-shrink: 0; position: relative;">
                        <?= strtoupper(mb_substr($t['nombre'], 0, 2)) ?>
                        <span style="position: absolute; bottom: -1px; right: -1px; width: 14px; height: 14px; border-radius: 50%; border: 2px solid var(--bg-glass-card); background: <?= $isOffline ? 'var(--danger)' : 'var(--success)' ?>;"></span>
                    </div>

                    <!-- Info -->
                    <div style="flex: 1; min-width: 180px;">
                        <div style="font-weight: 600; font-size: 1rem; color: var(--text-primary);"><?= htmlspecialchars($t['nombre']) ?></div>
                        <div style="display: flex; gap: 0.5rem; align-items: center; margin-top: 0.2rem; flex-wrap: wrap;">
                            <span style="background: rgba(43, 58, 142, 0.08); color: var(--accent); padding: 0.15rem 0.5rem; border-radius: 6px; font-size: 0.78rem; font-weight: 500; border: 1px solid rgba(43, 58, 142, 0.12);">
                                <?= htmlspecialchars($t['puesto']) ?>
                            </span>
                            <span style="font-size: 0.75rem; color: var(--text-muted);"><?= htmlspecialchars($t['correo']) ?></span>
                        </div>
                    </div>

                    <!-- Status badges -->
                    <div style="display: flex; gap: 0.4rem; flex-wrap: wrap; align-items: center;">
                        <?php if ($isOffline): ?>
                            <span class="badge badge-urgente" style="font-size: 0.72rem; text-transform: none; letter-spacing: normal; padding: 0.2rem 0.5rem; animation: none;">
                                🔴 Fuera de Turno
                            </span>
                        <?php elseif ($hasWork): ?>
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
                                <span class="badge badge-interno" style="font-size: 0.72rem; text-transform: none; letter-spacing: normal; padding: 0.2rem 0.5rem;">
                                    🔓 <?= $t['ticket_interno_count'] ?> Interno<?= $t['ticket_interno_count'] > 1 ? 's' : '' ?>
                                </span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="badge badge-resuelto" style="font-size: 0.72rem; text-transform: none; letter-spacing: normal; padding: 0.2rem 0.5rem;">
                                ✅ Disponible
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Actions -->
                    <div style="flex-shrink: 0;">
                        <?php if ($isSysAdmin): ?>
                            <a href="index.php?c=usuario&a=edit&id=<?= $t['id'] ?>" class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;">Editar</a>
                        <?php else: ?>
                            <span class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.85rem; opacity: 0.5; cursor: not-allowed;" title="Acceso restringido al Administrador de Sistemas">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: text-bottom;">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Active Work Details (expandable section) -->
                <?php if ($hasWork && !$isOffline): ?>
                    <div style="margin-top: 0.85rem; margin-left: 3.5rem; display: flex; flex-direction: column; gap: 0.5rem;">
                        
                        <!-- Regular Tickets -->
                        <?php if (!empty($t['active_tickets'])): ?>
                            <?php foreach ($t['active_tickets'] as $ticket): ?>
                                <?php
                                    $prioColor = '#2563eb';
                                    $prioBg = '#eff6ff';
                                    $prioBorder = '#bfdbfe';
                                    if ($ticket['prioridad'] === 'Urgente') { $prioColor = '#dc2626'; $prioBg = '#fef2f2'; $prioBorder = '#fecaca'; }
                                    elseif ($ticket['prioridad'] === 'Alta') { $prioColor = '#dc2626'; $prioBg = '#fef2f2'; $prioBorder = '#fecaca'; }
                                    elseif ($ticket['prioridad'] === 'Media') { $prioColor = '#c88a04'; $prioBg = '#fefce8'; $prioBorder = '#fde68a'; }
                                ?>
                                <div style="display: flex; align-items: center; gap: 0.6rem; padding: 0.5rem 0.75rem; background: <?= $prioBg ?>; border: 1px solid <?= $prioBorder ?>; border-radius: 8px; font-size: 0.82rem;">
                                    <span style="font-family: monospace; font-weight: 700; color: var(--accent); font-size: 0.75rem; white-space: nowrap;"><?= htmlspecialchars($ticket['consecutivo']) ?></span>
                                    <span style="color: var(--text-primary); font-weight: 500; flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        <?= htmlspecialchars($ticket['nombre_solicitante']) ?> — <?= htmlspecialchars($ticket['tipo_solicitud']) ?>
                                    </span>
                                    <span style="font-size: 0.7rem; padding: 0.1rem 0.35rem; border-radius: 4px; font-weight: 600; color: <?= $prioColor ?>; white-space: nowrap;">
                                        <?= htmlspecialchars($ticket['prioridad']) ?>
                                    </span>
                                    <span style="font-size: 0.68rem; padding: 0.1rem 0.35rem; border-radius: 4px; font-weight: 500; color: <?= $ticket['estado'] === 'Soporte Físico' ? '#d4a017' : '#c88a04' ?>; background: <?= $ticket['estado'] === 'Soporte Físico' ? '#fdf8ec' : 'transparent' ?>; white-space: nowrap;">
                                        <?= $ticket['estado'] === 'Soporte Físico' ? '🛠️ Físico' : '⚙️ Proceso' ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <!-- Internal Tickets -->
                        <?php if (!empty($t['active_internos'])): ?>
                            <?php foreach ($t['active_internos'] as $interno): ?>
                                <?php
                                    $isPaused = ($interno['estado'] === 'Pausado');
                                    $badgeBg = $isPaused ? 'var(--bg-secondary)' : 'var(--accent-glow)';
                                    $badgeColor = $isPaused ? 'var(--text-secondary)' : 'var(--accent)';
                                    $badgeText = $isPaused ? '⏸ Pausado' : '🔓 Interno';
                                    $borderStyle = $isPaused ? '1px solid var(--border-glass)' : '1px solid var(--accent)';
                                    $divBg = $isPaused ? 'var(--bg-primary)' : 'var(--accent-glow)';
                                ?>
                                <div style="display: flex; align-items: center; gap: 0.6rem; padding: 0.5rem 0.75rem; background: <?= $divBg ?>; border: <?= $borderStyle ?>; border-radius: 8px; font-size: 0.82rem;">
                                    <span style="font-family: monospace; font-weight: 700; color: <?= $badgeColor ?>; font-size: 0.75rem; white-space: nowrap;"><?= htmlspecialchars($interno['consecutivo']) ?></span>
                                    <span style="color: var(--text-primary); font-weight: 500; flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        <?= htmlspecialchars($interno['titulo']) ?>
                                    </span>
                                    <span style="font-size: 0.7rem; color: <?= $badgeColor ?>; background: <?= $badgeBg ?>; padding: 0.1rem 0.35rem; border-radius: 4px; font-weight: 600; white-space: nowrap;">
                                        <?= $badgeText ?>
                                    </span>
                                    <span style="font-size: 0.68rem; color: var(--text-muted); white-space: nowrap;">
                                        <?= date('d/m H:i', strtotime($interno['created_at'])) ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
