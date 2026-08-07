<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Einsur Global - Sistema de Tickets</title>
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="icon.png">
    <script>
        // Check for saved theme preference or OS preference
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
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
            
            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" style="display: none; background: rgba(255, 255, 255, 0.15); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 8px; cursor: pointer; padding: 0.4rem; color: #fff; align-items: center; justify-content: center; transition: all 0.2s; margin-left: auto;" onmouseover="this.style.background='rgba(255, 255, 255, 0.25)'" onmouseout="this.style.background='rgba(255, 255, 255, 0.15)'">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>

            <!-- Sidebar Overlay -->
            <div id="sidebar-overlay" class="sidebar-overlay"></div>

            <div class="sidebar-menu" id="sidebar-menu">
                <!-- Sidebar Header (logo + close) -->
                <div class="sidebar-header">
                    <a href="<?= isset($_SESSION['user']) ? 'index.php?c=ticket&a=index' : 'index.php' ?>" class="logo" style="margin: 0;">
                        <?php if (file_exists(__DIR__ . '/../../public/' . $logoPath)): ?>
                            <img src="<?= $logoPath ?>" alt="Einsur Global Logo" style="height: 32px; width: auto; display: block; background: #ffffff; padding: 3px 8px; border-radius: 6px;">
                        <?php else: ?>
                            Einsur Global
                        <?php endif; ?>
                    </a>
                    <button class="sidebar-close-btn" id="sidebar-close-btn" title="Cerrar menú">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
                <div class="sidebar-divider"></div>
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
            
            <div class="header-actions" style="display: flex; align-items: center; gap: 1rem; margin-left: auto;">
                <?php if (isset($_SESSION['user'])): ?>
                    <!-- Notification Bell -->
                    <div id="notif-wrapper" style="position: relative;">
                        <button id="notif-bell-btn" onclick="toggleNotifDropdown()" style="background: none; border: none; cursor: pointer; position: relative; padding: 0.4rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                            </svg>
                            <span class="notif-text" style="color: #fff; font-size: 0.85rem; font-weight: 500;">Notificaciones</span>
                            <span id="notif-badge" style="display: none; position: absolute; top: 2px; right: 2px; background: #ef4444; color: #fff; font-size: 0.65rem; font-weight: 700; width: 18px; height: 18px; border-radius: 50%; line-height: 18px; text-align: center; border: 2px solid var(--primary); pointer-events: none;">0</span>
                        </button>

                        <!-- Dropdown Panel -->
                        <div id="notif-dropdown" style="display: none; position: absolute; top: calc(100% + 10px); right: 0; width: 360px; background: var(--bg-secondary); border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.18); z-index: 9999; overflow: hidden; border: 1px solid var(--border-glass);">
                            <div style="padding: 0.9rem 1rem; border-bottom: 1px solid var(--border-glass); display: flex; justify-content: space-between; align-items: center;">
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

                    <!-- Profile Dropdown Wrapper -->
                    <div class="profile-dropdown-wrapper" style="position: relative;">
                        <!-- Trigger Button -->
                        <?php 
                            $nombrePartes = explode(' ', $_SESSION['user']['nombre']);
                            $iniciales = strtoupper(substr($nombrePartes[0], 0, 1) . (isset($nombrePartes[1]) ? substr($nombrePartes[1], 0, 1) : ''));
                        ?>
                        <button id="profile-trigger-btn" onclick="toggleProfileDropdown()" style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 50px; padding: 0.3rem 0.5rem 0.3rem 0.3rem; display: flex; align-items: center; gap: 0.5rem; cursor: pointer; transition: all 0.2s;">
                            <div style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, var(--accent), var(--header-bg-end)); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; font-weight: 700; border: 2px solid rgba(255,255,255,0.2);">
                                <?= $iniciales ?>
                            </div>
                            <svg class="profile-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="transition: transform 0.2s;">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                            <span class="mobile-profile-text" style="display: none; color: white; font-weight: 600; font-size: 0.9rem;">Mi Perfil</span>
                        </button>

                        <!-- The Dropdown Menu -->
                        <div id="profile-dropdown-menu" class="dropdown-menu-content">
                            
                            <div class="dropdown-header">
                                <span class="user-name" style="font-size: 0.95rem; font-weight: 700; color: var(--text-primary); display: block;"><?= htmlspecialchars($_SESSION['user']['nombre']) ?></span>
                                <small class="user-role" style="color: var(--text-secondary); font-size: 0.75rem; font-weight: 500; display: block; margin-top: 0.2rem;"><?= htmlspecialchars($_SESSION['user']['puesto'] ?? 'Sin puesto asignado') ?></small>
                            </div>

                            <div class="dropdown-item-group group-status">
                                <form method="POST" action="index.php?c=usuario&a=updateDisponibilidad" style="margin: 0; width: 100%;">
                                    <select name="disponibilidad" onchange="this.form.submit()" class="status-selector" style="width: 100%; border-radius: 8px; background: var(--bg-primary); border: 1px solid var(--border-glass); padding: 0.6rem; color: var(--text-primary); cursor: pointer; font-size: 0.85rem; outline: none;">
                                        <option value="Disponible" <?= ($_SESSION['user']['disponibilidad'] ?? 'Disponible') === 'Disponible' ? 'selected' : '' ?>>🟢 Activo</option>
                                        <option value="No Disponible" <?= ($_SESSION['user']['disponibilidad'] ?? 'Disponible') === 'No Disponible' ? 'selected' : '' ?>>🔴 Fuera de Turno</option>
                                    </select>
                                </form>
                            </div>

                            <div class="dropdown-item-group group-theme">
                                <button id="theme-toggle" title="Cambiar tema" style="width: 100%; background: var(--bg-primary); border: 1px solid var(--border-glass); border-radius: 8px; cursor: pointer; padding: 0.6rem; display: flex; align-items: center; gap: 0.5rem; color: var(--text-primary); font-size: 0.85rem; font-weight: 500; transition: all 0.2s;">
                                    <span id="theme-icon-container" style="display: flex; align-items: center; color: var(--text-muted);">
                                        <svg id="theme-icon-sun" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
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
                                        <svg id="theme-icon-moon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: block;">
                                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                                        </svg>
                                    </span>
                                    <span id="theme-text">Modo oscuro</span>
                                </button>
                            </div>

                            <div class="dropdown-divider" style="height: 1px; background: var(--border-glass); margin: 0.5rem 0;"></div>

                            <div class="dropdown-item-group group-logout">
                                <a href="index.php?c=auth&a=logout" class="btn-logout" style="width: 100%; display: flex; align-items: center; justify-content: flex-start; gap: 0.5rem; border-radius: 8px; padding: 0.6rem; text-decoration: none; font-size: 0.85rem; font-weight: 500; background: rgba(220, 38, 38, 0.05); border: 1px solid rgba(220, 38, 38, 0.1); color: #ef4444; transition: all 0.2s;" title="Cerrar Sesión">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                        <polyline points="16 17 21 12 16 7"></polyline>
                                        <line x1="21" y1="12" x2="9" y2="12"></line>
                                    </svg>
                                    <span class="logout-text">Cerrar Sesión</span>
                                </a>
                            </div>

                        </div>
                    </div>
                <?php endif; ?>
            </div>
            </div> <!-- End of sidebar-menu -->
        </div>
    </header>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggleBtn = document.getElementById('theme-toggle');
            if (!toggleBtn) return;
            
            const iconSun = document.getElementById('theme-icon-sun');
            const iconMoon = document.getElementById('theme-icon-moon');
            
            // Function to update icon based on current theme
            const updateIcon = () => {
                const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                const themeText = document.getElementById('theme-text');
                if (isDark) {
                    iconSun.style.display = 'block';
                    iconMoon.style.display = 'none';
                    if (themeText) themeText.textContent = 'Claro';
                } else {
                    iconSun.style.display = 'none';
                    iconMoon.style.display = 'block';
                    if (themeText) themeText.textContent = 'Oscuro';
                }
            };
            
            // Set initial icon
            updateIcon();
            
            toggleBtn.addEventListener('click', () => {
                const currentTheme = document.documentElement.getAttribute('data-theme');
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                
                if (newTheme === 'dark') {
                    document.documentElement.setAttribute('data-theme', 'dark');
                    localStorage.setItem('theme', 'dark');
                } else {
                    document.documentElement.removeAttribute('data-theme');
                    localStorage.setItem('theme', 'light');
                }
                
                updateIcon();
            });
        });
        
        // Mobile Sidebar Toggle
        document.addEventListener('DOMContentLoaded', () => {
            const menuBtn = document.getElementById('mobile-menu-btn');
            const sidebarMenu = document.getElementById('sidebar-menu');
            const sidebarOverlay = document.getElementById('sidebar-overlay');
            
            const toggleSidebar = () => {
                if (sidebarMenu && sidebarOverlay) {
                    sidebarMenu.classList.toggle('open');
                    sidebarOverlay.classList.toggle('open');
                }
            };
            
            if (menuBtn) {
                menuBtn.addEventListener('click', toggleSidebar);
            }
            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', toggleSidebar);
            }
            const closeBtn = document.getElementById('sidebar-close-btn');
            if (closeBtn) {
                closeBtn.addEventListener('click', toggleSidebar);
            }
        });
        // Profile Dropdown Toggle
        function toggleProfileDropdown() {
            const dropdown = document.getElementById('profile-dropdown-menu');
            if (dropdown) {
                dropdown.classList.toggle('show');
            }
        }

        // Close dropdowns when clicking outside
        window.addEventListener('click', function(e) {
            const profileWrapper = document.querySelector('.profile-dropdown-wrapper');
            const profileMenu = document.getElementById('profile-dropdown-menu');
            
            if (profileWrapper && profileMenu && !profileWrapper.contains(e.target)) {
                profileMenu.classList.remove('show');
            }

            // Also close notif dropdown if clicking outside (if implemented in notifications.js, this is a fallback)
            const notifWrapper = document.getElementById('notif-wrapper');
            const notifDropdown = document.getElementById('notif-dropdown');
            if (notifWrapper && notifDropdown && !notifWrapper.contains(e.target)) {
                if (notifDropdown.style.display === 'block') {
                    notifDropdown.style.display = 'none';
                }
            }
        });
    </script>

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
