<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div style="max-width: 700px; margin: 0 auto;">
    <div style="margin-bottom: 1.5rem; text-align: center;">
        <h1 style="color: #7e22ce;">Registrar Ticket Interno</h1>
        <p style="color: var(--text-secondary); margin-top: 0.25rem;">Completa los datos de la actividad o tarea interna en la que estás trabajando.</p>
    </div>

    <?php if (isset($error) && $error): ?>
        <div class="alert alert-danger" style="margin-bottom: 1.5rem;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="card" style="padding: 2rem; position: relative;">
        <!-- Decoración superior púrpura -->
        <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, #7e22ce 0%, #a855f7 100%); border-top-left-radius: 12px; border-top-right-radius: 12px;"></div>
        
        <form method="POST" action="index.php?c=ticketInterno&a=create">
            <div class="form-group">
                <label for="consecutivo" style="font-weight: 600; color: var(--text-secondary);">Consecutivo Autogenerado</label>
                <input type="text" id="consecutivo" class="form-control" value="<?= htmlspecialchars($siguienteConsecutivo) ?>" readonly style="background: var(--bg-primary); cursor: not-allowed; font-family: monospace; font-weight: 700; color: #7e22ce; border-color: #e9d5ff;">
                <small style="color: var(--text-muted); display: block; margin-top: 0.25rem;">Este identificador único de actividad interna es asignado automáticamente por el sistema.</small>
            </div>

            <div class="form-group">
                <label for="titulo" style="font-weight: 600; color: var(--text-secondary);">Título de la Actividad <span style="color: var(--danger);">*</span></label>
                <input type="text" name="titulo" id="titulo" class="form-control" placeholder="Ej. Actualización del servidor de respaldos, Mantenimiento físico de rack..." required value="<?= htmlspecialchars($_POST['titulo'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="descripcion" style="font-weight: 600; color: var(--text-secondary);">Descripción de lo que estás haciendo <span style="color: var(--danger);">*</span></label>
                <textarea name="descripcion" id="descripcion" class="form-control" placeholder="Describe detalladamente los pasos, avances o notas de la actividad..." required style="min-height: 150px;"><?= htmlspecialchars($_POST['descripcion'] ?? '') ?></textarea>
            </div>

            <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 2rem; border-top: 1px solid var(--border); padding-top: 1.5rem;">
                <a href="index.php?c=ticketInterno&a=index" class="btn btn-secondary">
                    Cancelar
                </a>
                <button type="submit" class="btn btn-primary" style="background: #7e22ce; box-shadow: 0 2px 8px rgba(126, 34, 206, 0.2);">
                    Guardar Actividad
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
