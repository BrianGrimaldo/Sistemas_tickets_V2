/**
 * Sistema de Notificaciones en Tiempo Real
 * Ubicación: Encabezado de la aplicación
 * Funciones: Polling de notificaciones, sonido, UI
 */

let prevCount = 0;
let globalMuted = false;
let pendingSound = false;

// Toggle mute notifications
function toggleMute() {
    globalMuted = !globalMuted;
    const btn = document.getElementById('notif-bell-btn');
    if (btn) {
        btn.style.opacity = globalMuted ? '0.4' : '1';
    }
}

// Toggle notification dropdown
function toggleNotifDropdown() {
    const dropdown = document.getElementById('notif-dropdown');
    if (dropdown) {
        dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
    }
}

// Escuchar clicks fuera del dropdown
document.addEventListener('click', function(e) {
    const wrapper = document.getElementById('notif-wrapper');
    const dropdown = document.getElementById('notif-dropdown');
    if (wrapper && !wrapper.contains(e.target)) {
        if (dropdown) {
            dropdown.style.display = 'none';
        }
    }
});

/**
 * Reproducir sonido de notificación usando Web Audio API de forma dinámica
 */
function playGlobalNotifSound() {
    if (globalMuted) return;

    // Si el usuario no ha interactuado con la página, posponer el sonido hasta el primer gesto (evita advertencia de Chrome)
    if (window.navigator && window.navigator.userActivation && !window.navigator.userActivation.hasBeenActive) {
        if (!pendingSound) {
            pendingSound = true;
            const playOnGesture = () => {
                pendingSound = false;
                playGlobalNotifSound();
            };
            document.addEventListener('click', playOnGesture, { once: true });
            document.addEventListener('keydown', playOnGesture, { once: true });
        }
        return;
    }

    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        
        const osc1 = ctx.createOscillator();
        const g1 = ctx.createGain();
        osc1.type = 'sine';
        osc1.frequency.setValueAtTime(880, ctx.currentTime);
        g1.gain.setValueAtTime(0.12, ctx.currentTime);
        g1.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.12);
        
        osc1.connect(g1);
        g1.connect(ctx.destination);
        
        osc1.start();
        osc1.stop(ctx.currentTime + 0.12);
        
        setTimeout(() => {
            try {
                if (ctx.state === 'closed') return;
                const osc2 = ctx.createOscillator();
                const g2 = ctx.createGain();
                osc2.type = 'sine';
                osc2.frequency.setValueAtTime(1100, ctx.currentTime);
                g2.gain.setValueAtTime(0.12, ctx.currentTime);
                g2.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.2);
                
                osc2.connect(g2);
                g2.connect(ctx.destination);
                
                osc2.start();
                osc2.stop(ctx.currentTime + 0.2);
            } catch (innerErr) {
                // Silencioso
            }
        }, 70);
    } catch (e) {
        console.warn('No se pudo reproducir el sonido:', e);
    }
}

/**
 * Escapar HTML para prevenir XSS
 */
function escHtml(t) {
    if (!t) return '';
    const m = {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'};
    return t.replace(/[&<>"']/g, m => m[m]);
}

/**
 * Truncar string a longitud máxima
 */
function truncate(str, max) {
    if (!str) return '';
    return str.length > max ? str.slice(0, max) + '...' : str;
}

/**
 * Poll de notificaciones cada 5 segundos
 */
function pollNotifications() {
    fetch('index.php?c=ticket&a=ajaxGetNotificaciones')
        .then(r => r.json())
        .then(data => {
            if (!data.success) return;

            const badge = document.getElementById('notif-badge');
            const countText = document.getElementById('notif-count-text');
            const list = document.getElementById('notif-list');
            const emptyEl = document.getElementById('notif-empty');
            const btnMarcarLeidas = document.getElementById('btn-marcar-leidas');
            const count = data.count || 0;

            // Update badge
            if (badge) {
                if (count > 0) {
                    badge.style.display = 'block';
                    badge.textContent = count > 99 ? '99+' : count;
                    if (btnMarcarLeidas) btnMarcarLeidas.style.display = 'flex';
                } else {
                    badge.style.display = 'none';
                    badge.textContent = '0';
                    if (btnMarcarLeidas) btnMarcarLeidas.style.display = 'none';
                }
            }
            if (countText) {
                countText.textContent = count > 0 ? (count + ' mensaje' + (count !== 1 ? 's' : '') + ' sin leer') : '0 mensajes';
            }

            // Sound alert and shake bell when count increases
            if (count > prevCount && prevCount >= 0) {
                playGlobalNotifSound();
                const bellBtn = document.getElementById('notif-bell-btn');
                if (bellBtn) {
                    bellBtn.style.animation = 'bellShake 0.5s ease';
                    setTimeout(() => bellBtn.style.animation = '', 500);
                }
            }
            prevCount = count;

            if (data.items && list) {
                if (data.items.length > 0) {
                    if (emptyEl) emptyEl.style.display = 'none';
                } else {
                    if (emptyEl) emptyEl.style.display = 'block';
                }

                let html = '';
                data.items.forEach((item) => {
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
                        <div style="flex-shrink: 0; width: 36px; height: 36px; border-radius: 50%; background: var(--accent-bg, #f1f5f9); color: var(--accent, #4f46e5); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem;">
                            ${escHtml((item.nombre_solicitante || 'DE').substring(0,2).toUpperCase())}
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
                            <p style="margin: 0.15rem 0 0; font-size: 0.8rem; color: var(--text-secondary); overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${escHtml(truncate(item.last_message || '', 50))}</p>
                            ${badgeHtml}
                        </div>
                    </a>`;
                });

                if (html) {
                    list.innerHTML = html;
                } else {
                    list.innerHTML = `<div id="notif-empty" style="text-align: center; padding: 2rem 1rem; color: var(--text-muted); font-size: 0.85rem;">
                        <p style="font-size: 1.5rem; margin-bottom: 0.3rem;">✨</p>
                        Sin notificaciones nuevas
                    </div>`;
                }
            }
        })
        .catch(e => console.error('Error polling notif:', e));
}

// Iniciar polling cada 5 segundos
setInterval(pollNotifications, 5000);
pollNotifications();

/**
 * Función para marcar todas las notificaciones como leídas
 */
function marcarTodasLeidas() {
    const btn = document.getElementById('btn-marcar-leidas');
    if (btn) btn.disabled = true;
    
    fetch('index.php?c=ticket&a=ajaxMarcarTodasLeidas', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            // Forzar actualización de notificaciones para borrar todo
            pollNotifications();
        } else {
            console.error('Error al marcar notificaciones:', data.error);
            if (btn) btn.disabled = false;
        }
    })
    .catch(e => {
        console.error('Error de red:', e);
        if (btn) btn.disabled = false;
    });
}
