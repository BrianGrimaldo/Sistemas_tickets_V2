<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Einsur Global - Sistema de Tickets</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="icon.png">
    
    <!-- Lógica Modo Oscuro -->
    <script>
        function initTheme() {
            const savedTheme = localStorage.getItem('theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            
            if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
                document.documentElement.setAttribute('data-theme', 'dark');
            } else {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        }
        
        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        }
        
        function updateThemeIcon(theme) {
            const iconLight = document.getElementById('theme-icon-light');
            const iconDark = document.getElementById('theme-icon-dark');
            if(iconLight && iconDark) {
                if (theme === 'dark') {
                    iconLight.style.display = 'block';
                    iconDark.style.display = 'none';
                } else {
                    iconLight.style.display = 'none';
                    iconDark.style.display = 'block';
                }
            }
        }
        
        // Ejecutar antes de cargar el body
        initTheme();
        
        document.addEventListener('DOMContentLoaded', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            updateThemeIcon(currentTheme);
        });
    </script>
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
                                <select name="disponibilidad" onchange="this.form.submit()" class="status-selector">
                                    <option value="Disponible" <?= ($_SESSION['user']['disponibilidad'] ?? 'Disponible') === 'Disponible' ? 'selected' : '' ?>>🟢 Activo</option>
                                    <option value="No Disponible" <?= ($_SESSION['user']['disponibilidad'] ?? 'Disponible') === 'No Disponible' ? 'selected' : '' ?>>🔴 Fuera de Turno</option>
                                </select>
                            </form>
                        </div>
                    </div>

                    <!-- Theme Toggle -->
                    <button id="theme-toggle" onclick="toggleTheme()" style="background: none; border: none; cursor: pointer; padding: 6px; display: flex; align-items: center; justify-content: center; margin-right: 0.5rem;" title="Alternar Modo Oscuro">
                        <svg id="theme-icon-light" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                            <circle cx="12" cy="12" r="5"></circle>
                            <line x1="12" y1="1" x2="12" y2="3"></line>
                            <line x1="12" y1="21" x2="12" y2="23"></line>
                            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                            <line x1="1" y1="12" x2="3" y2="12"></line>
                            <line x1="21" y1="12" x2="23" y2="12"></line>
                            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                        </svg>
                        <svg id="theme-icon-dark" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                        </svg>
                    </button>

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
                                <div style="display: flex; gap: 0.75rem; align-items: center;">
                                    <button onclick="marcarTodasLeidas()" id="btn-marcar-leidas" style="background: var(--accent-light); border: 1px solid rgba(43,58,142,0.1); padding: 0.25rem 0.6rem; border-radius: 6px; font-size: 0.72rem; color: var(--accent); font-weight: 600; cursor: pointer; transition: all 0.2s; display: none; align-items: center; gap: 0.25rem;" onmouseover="this.style.background='var(--accent)'; this.style.color='#fff'" onmouseout="this.style.background='var(--accent-light)'; this.style.color='var(--accent)'">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        Marcar leídas
                                    </button>
                                    <span id="notif-count-text" style="font-size: 0.75rem; color: var(--text-muted); font-weight: 500;">0 mensajes</span>
                                </div>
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
<script>
window.BASE_URL = '<?= BASE_URL ?>';
</script>
<script src="<?= BASE_URL ?>public/js/notifications.js?v=<?php echo time(); ?>"></script>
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
