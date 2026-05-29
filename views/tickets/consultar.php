<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div style="max-width: 500px; margin: 4rem auto; padding: 0 1rem;">
    <div style="text-align: center; margin-bottom: 2.5rem;">
        <div style="background: rgba(43, 58, 142, 0.08); display: inline-flex; padding: 1rem; border-radius: 50%; color: var(--accent); margin-bottom: 1rem; border: 1px solid rgba(43, 58, 142, 0.12);">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
        </div>
        <h1 style="font-size: 2rem; font-weight: 700; color: var(--text-primary); letter-spacing: -0.5px;">Consultar Ticket</h1>
        <p style="color: var(--text-secondary); margin-top: 0.5rem; font-size: 0.95rem;">Ingresa el código consecutivo de tu ticket para ver su estado actual y chatear con soporte.</p>
    </div>

    <?php if (isset($error) && $error): ?>
        <div class="alert alert-danger" style="margin-bottom: 1.5rem;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <span style="font-size: 0.9rem; font-weight: 500;"><?= htmlspecialchars($error) ?></span>
        </div>
    <?php endif; ?>

    <div class="card" style="box-shadow: var(--shadow-lg); border: 1px solid rgba(0, 0, 0, 0.06); border-radius: 16px; padding: 2rem;">
        <form action="index.php?c=ticket&a=consultar" method="POST">
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="consecutivo" style="font-weight: 600; font-size: 0.85rem; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.5px;">Código del Ticket</label>
                <div style="position: relative; margin-top: 0.5rem;">
                    <input type="text" name="consecutivo" id="consecutivo" class="form-control" placeholder="Ej. EINSUR-2026-IT-001" required 
                           style="padding-left: 2.75rem; text-transform: uppercase; font-weight: 600; font-size: 1.1rem; height: 3.2rem; border-radius: 10px;"
                           value="<?= isset($_POST['consecutivo']) ? htmlspecialchars($_POST['consecutivo']) : '' ?>">
                    <span style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); display: flex; align-items: center;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                    </span>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; height: 3.2rem; border-radius: 10px; font-size: 1rem; font-weight: 600; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;">
                <span>Buscar Ticket</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </button>
        </form>
    </div>
    
    <div style="text-align: center; margin-top: 2rem;">
        <a href="index.php" style="color: var(--accent); font-weight: 500; font-size: 0.9rem; text-decoration: none; display: inline-flex; align-items: center; gap: 0.4rem;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Volver al inicio
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
