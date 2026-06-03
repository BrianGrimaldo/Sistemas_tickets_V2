<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Einsur Global - Sistema de Tickets</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="icon.png">
</head>
<body>
    <header>
        <div class="nav-container">
            <a href="<?= isset($_SESSION['user']) ? 'index.php?c=ticket&a=index' : 'index.php' ?>" class="logo">
                <?php
                $logoPath = 'logo.png';
                if (file_exists(__DIR__ . '/../../public/' . $logoPath)): 
                ?>
                    <img src="<?= $logoPath ?>" alt="Einsur Global Logo" style="height: 38px; width: auto; vertical-align: middle; display: block; background: #ffffff; padding: 4px 10px; border-radius: 6px;">
                <?php else: ?>
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block; vertical-align:middle; margin-right:4px;">
                        <path d="M2 17V3a1 1 0 0 1 1-1h13.5a1.5 1.5 0 0 1 1.06.44L21.12 6A1.5 1.5 0 0 1 22 7.06V21a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1v-4Z"></path>
                        <path d="m14 2 6 6H14V2Z"></path>
                        <path d="M6 10h6"></path>
                        <path d="M6 14h8"></path>
                        <path d="M6 18h5"></path>
                    </svg>
                    Einsur Global
                <?php endif; ?>
            </a>
            <ul class="nav-links">
                <?php $c = $_GET['c'] ?? ''; $a = $_GET['a'] ?? ''; ?>
                <?php if (isset($_SESSION['user'])): ?>
                    <li><a href="index.php?c=ticket&a=index" class="<?= ($c === 'ticket' && $a === 'index') ? 'active' : '' ?>">Panel</a></li>
                    <li><a href="index.php?c=ticket&a=create" class="<?= ($c === 'ticket' && $a === 'create') ? 'active' : '' ?>">Registrar Ticket</a></li>
                    <li><a href="index.php?c=ticketInterno&a=index" class="<?= ($c === 'ticketInterno') ? 'active' : '' ?>">Tickets Internos</a></li>
                    <li><a href="index.php?c=usuario&a=index" class="<?= ($c === 'usuario' && $a === 'index') ? 'active' : '' ?>">Trabajadores</a></li>
                    <li><a href="index.php?c=usuario&a=create" class="<?= ($c === 'usuario' && $a === 'create') ? 'active' : '' ?>">Añadir Trabajador</a></li>
                <?php else: ?>
                    <li><a href="index.php?c=ticket&a=create" class="<?= ($c === 'ticket' && $a === 'create') ? 'active' : '' ?>">Crear Ticket</a></li>
                    <li><a href="index.php?c=ticket&a=consultar" class="<?= ($c === 'ticket' && $a === 'consultar') ? 'active' : '' ?>">Consultar Ticket</a></li>
                    <li><a href="index.php?c=ticket&a=tutorial" class="<?= ($c === 'ticket' && $a === 'tutorial') ? 'active' : '' ?>">Guía de Uso</a></li>
                    <li><a href="index.php?c=auth&a=login" class="<?= ($c === 'auth') ? 'active' : '' ?>">Iniciar Sesión</a></li>
                <?php endif; ?>
            </ul>
            
            <?php if (isset($_SESSION['user'])): ?>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div class="user-info" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.4rem 0.9rem; border-radius: 9999px;">
                        <div style="display: flex; flex-direction: column; line-height: 1.2;">
                            <span style="font-size: 0.85rem; font-weight: 600; color: #ffffff;"><?= htmlspecialchars($_SESSION['user']['nombre']) ?></span>
                            <small style="color: rgba(255, 255, 255, 0.75); font-size: 0.7rem;"><?= htmlspecialchars($_SESSION['user']['puesto']) ?></small>
                        </div>
                        <div style="border-left: 1px solid rgba(255, 255, 255, 0.25); padding-left: 0.6rem; margin-left: 0.2rem;">
                            <form method="POST" action="index.php?c=usuario&a=updateDisponibilidad" style="margin: 0; display: flex; align-items: center;">
                                <select name="disponibilidad" onchange="this.form.submit()" style="background: rgba(0, 0, 0, 0.25); color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 4px; padding: 2px 4px; font-size: 0.75rem; outline: none; cursor: pointer; font-weight: 500; font-family: var(--font-sans);">
                                    <option value="Disponible" style="color: var(--text-primary); background: #ffffff;" <?= ($_SESSION['user']['disponibilidad'] ?? 'Disponible') === 'Disponible' ? 'selected' : '' ?>>🟢 Activo</option>
                                    <option value="No Disponible" style="color: var(--text-primary); background: #ffffff;" <?= ($_SESSION['user']['disponibilidad'] ?? 'Disponible') === 'No Disponible' ? 'selected' : '' ?>>🔴 Fuera de Turno</option>
                                </select>
                            </form>
                        </div>
                    </div>

                    <!-- Notification Bell -->
                    <div id="notif-wrapper" style="position: relative;">
                        <button id="notif-bell-btn" onclick="toggleNotifDropdown()" style="background: none; border: none; cursor: pointer; position: relative; padding: 6px; display: flex; align-items: center; justify-content: center;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                            </svg>
                            <span id="notif-badge" style="display: none; position: absolute; top: 2px; right: 2px; background: #ef4444; color: #fff; font-size: 0.65rem; font-weight: 700; width: 18px; height: 18px; border-radius: 50%; line-height: 18px; text-align: center; border: 2px solid var(--primary); pointer-events: none;">0</span>
                        </button>

                        <!-- Dropdown Panel -->
                        <div id="notif-dropdown" style="display: none; position: absolute; top: calc(100% + 10px); right: 0; width: 360px; background: #ffffff; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.18); z-index: 9999; overflow: hidden; border: 1px solid rgba(0,0,0,0.08);">
                            <div style="padding: 0.9rem 1rem; border-bottom: 1px solid rgba(0,0,0,0.06); display: flex; justify-content: space-between; align-items: center;">
                                <h4 style="margin: 0; font-size: 0.95rem; font-weight: 700; color: var(--text-primary);">🔔 Notificaciones</h4>
                                <span id="notif-count-text" style="font-size: 0.75rem; color: var(--text-muted); font-weight: 500;">0 mensajes</span>
                            </div>
                            <div id="notif-list" style="max-height: 320px; overflow-y: auto;">
                                <div id="notif-empty" style="text-align: center; padding: 2rem 1rem; color: var(--text-muted); font-size: 0.85rem;">
                                    <p style="font-size: 1.5rem; margin-bottom: 0.3rem;">✨</p>
                                    Sin notificaciones nuevas
                                </div>
                            </div>
                        </div>
                    </div>

                    <a href="index.php?c=auth&a=logout" class="btn btn-secondary btn-logout" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;">Salir</a>
                </div>
            <?php endif; ?>
        </div>
    </header>
    <main>

<?php if (isset($_SESSION['user'])): ?>
<!-- Global Notification Polling Script -->
<script>
(function() {
    let prevCount = 0;
    let globalMuted = false;

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        const wrapper = document.getElementById('notif-wrapper');
        const dropdown = document.getElementById('notif-dropdown');
        if (wrapper && dropdown && !wrapper.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });

    window.toggleNotifDropdown = function() {
        const dd = document.getElementById('notif-dropdown');
        dd.style.display = dd.style.display === 'none' ? 'block' : 'none';
    };

    function playGlobalNotifSound() {
        if (globalMuted) return;
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc1 = ctx.createOscillator();
            const g1 = ctx.createGain();
            osc1.type = 'sine';
            osc1.frequency.setValueAtTime(880, ctx.currentTime);
            g1.gain.setValueAtTime(0.12, ctx.currentTime);
            g1.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.12);
            osc1.connect(g1); g1.connect(ctx.destination);
            osc1.start(); osc1.stop(ctx.currentTime + 0.12);

            setTimeout(() => {
                const osc2 = ctx.createOscillator();
                const g2 = ctx.createGain();
                osc2.type = 'sine';
                osc2.frequency.setValueAtTime(1100, ctx.currentTime);
                g2.gain.setValueAtTime(0.12, ctx.currentTime);
                g2.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.2);
                osc2.connect(g2); g2.connect(ctx.destination);
                osc2.start(); osc2.stop(ctx.currentTime + 0.2);
            }, 70);
        } catch(e) {}
    }

    function escHtml(t) {
        const m = {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'};
        return t.replace(/[&<>"']/g, c => m[c]);
    }

    function truncate(str, max) {
        if (!str) return '';
        return str.length > max ? str.substring(0, max) + '…' : str;
    }

    function pollNotifications() {
        fetch('index.php?c=ticket&a=ajaxGetNotificaciones')
        .then(r => r.json())
        .then(data => {
            if (!data.success) return;

            const badge = document.getElementById('notif-badge');
            const countText = document.getElementById('notif-count-text');
            const list = document.getElementById('notif-list');
            const emptyEl = document.getElementById('notif-empty');
            const count = data.count || 0;

            // Update badge
            if (count > 0) {
                badge.style.display = 'block';
                badge.textContent = count > 99 ? '99+' : count;
                countText.textContent = count + ' mensaje' + (count !== 1 ? 's' : '') + ' sin leer';
            } else {
                badge.style.display = 'none';
                countText.textContent = '0 mensajes';
            }

            // Sound alert when count increases
            if (count > prevCount && prevCount >= 0) {
                playGlobalNotifSound();
                // Animate bell
                const bellBtn = document.getElementById('notif-bell-btn');
                bellBtn.style.animation = 'bellShake 0.5s ease';
                setTimeout(() => bellBtn.style.animation = '', 500);
            }
            prevCount = count;

            // Render list
            if (data.items && data.items.length > 0) {
                let html = '';
                data.items.forEach(item => {
                    const timeAgo = item.last_message_at ? item.last_message_at.split(' ')[1].substring(0,5) : '';
                    
                    let avatarHtml = '';
                    let badgeHtml = '';
                    
                    if (item.tipo === 'nuevo_ticket') {
                        avatarHtml = `
                        <div style="flex-shrink: 0; width: 36px; height: 36px; border-radius: 50%; background: #e0e7ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; font-size: 1rem; box-shadow: inset 0 0 0 1px rgba(79, 70, 229, 0.15);">
                            🎫
                        </div>`;
                        badgeHtml = `
                        <span style="display: inline-block; margin-top: 0.25rem; background: #3b82f6; color: #fff; font-size: 0.65rem; font-weight: 700; padding: 0.1rem 0.4rem; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">Nuevo Ticket</span>`;
                    } else {
                        avatarHtml = `
                        <div style="flex-shrink: 0; width: 36px; height: 36px; border-radius: 50%; background: var(--accent-bg); color: var(--accent); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem;">
                            ${escHtml(item.nombre_solicitante.substring(0,2).toUpperCase())}
                        </div>`;
                        badgeHtml = `
                        <span style="display: inline-block; margin-top: 0.25rem; background: #ef4444; color: #fff; font-size: 0.65rem; font-weight: 700; padding: 0.1rem 0.4rem; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">${item.unread_count} nuevo${item.unread_count > 1 ? 's' : ''}</span>`;
                    }

                    html += `
                    <a href="index.php?c=ticket&a=show&id=${item.ticket_id}" style="display: flex; gap: 0.75rem; padding: 0.85rem 1rem; text-decoration: none; border-bottom: 1px solid rgba(0,0,0,0.04); transition: background 0.15s; align-items: flex-start;" onmouseover="this.style.background='rgba(43,58,142,0.04)'" onmouseout="this.style.background='transparent'">
                        ${avatarHtml}
                        <div style="flex: 1; min-width: 0;">
                            <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.5rem;">
                                <span style="font-weight: 600; font-size: 0.82rem; color: var(--text-primary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${escHtml(item.consecutivo)}</span>
                                <span style="font-size: 0.7rem; color: var(--text-muted); white-space: nowrap;">${timeAgo}</span>
                            </div>
                            <p style="margin: 0.15rem 0 0; font-size: 0.8rem; color: var(--text-secondary); overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${escHtml(truncate(item.last_message, 50))}</p>
                            ${badgeHtml}
                        </div>
                    </a>`;
                });
                list.innerHTML = html;
            } else {
                list.innerHTML = '<div style="text-align: center; padding: 2rem 1rem; color: var(--text-muted); font-size: 0.85rem;"><p style="font-size: 1.5rem; margin-bottom: 0.3rem;">✨</p>Sin notificaciones nuevas</div>';
            }
        })
        .catch(() => {});
    }

    // Initial poll
    pollNotifications();
    // Poll every 5 seconds
    setInterval(pollNotifications, 5000);
})();
</script>

<style>
@keyframes bellShake {
    0% { transform: rotate(0); }
    15% { transform: rotate(14deg); }
    30% { transform: rotate(-14deg); }
    45% { transform: rotate(10deg); }
    60% { transform: rotate(-10deg); }
    75% { transform: rotate(4deg); }
    100% { transform: rotate(0); }
}
</style>
<?php endif; ?>
