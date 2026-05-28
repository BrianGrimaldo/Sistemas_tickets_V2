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
                    <li><a href="index.php?c=usuario&a=index" class="<?= ($c === 'usuario' && $a === 'index') ? 'active' : '' ?>">Trabajadores</a></li>
                    <li><a href="index.php?c=usuario&a=create" class="<?= ($c === 'usuario' && $a === 'create') ? 'active' : '' ?>">Añadir Trabajador</a></li>
                <?php else: ?>
                    <li><a href="index.php?c=ticket&a=create" class="<?= ($c === 'ticket' && $a === 'create') ? 'active' : '' ?>">Reportar Ticket</a></li>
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
                    <a href="index.php?c=auth&a=logout" class="btn btn-secondary btn-logout" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;">Salir</a>
                </div>
            <?php endif; ?>
        </div>
    </header>
    <main>
