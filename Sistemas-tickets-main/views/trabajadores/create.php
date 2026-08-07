<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div style="max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 2rem; text-align: center;">
        <h1>Registrar Nuevo Trabajador</h1>
        <p style="color: var(--text-secondary); margin-top: 0.25rem;">Añade un nuevo integrante al equipo para que pueda gestionar y resolver tickets.</p>
    </div>

    <?php if (isset($error) && $error): ?>
        <div class="alert alert-danger">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <form action="index.php?c=usuario&a=create" method="POST">
            <div class="form-group">
                <label for="nombre">Nombre Completo</label>
                <input type="text" name="nombre" id="nombre" class="form-control" placeholder="Ej. Juan Pérez" required value="<?= isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : '' ?>">
            </div>

            <div class="form-group">
                <label for="correo">Correo Electrónico</label>
                <input type="email" name="correo" id="correo" class="form-control" placeholder="juan.perez@einsur.com" required value="<?= isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : '' ?>">
            </div>

            <div class="form-group">
                <label for="contrasena">Contraseña</label>
                <input type="password" name="contrasena" id="contrasena" class="form-control" placeholder="Mínimo 6 caracteres" required minlength="6">
            </div>

            <div class="form-group">
                <label for="puesto">Puesto / Cargo</label>
                <input type="text" name="puesto" id="puesto" class="form-control" placeholder="Ej. Ingeniero de Soporte, Administrador de Redes" required value="<?= isset($_POST['puesto']) ? htmlspecialchars($_POST['puesto']) : '' ?>">
            </div>

            <div class="form-group">
                <label for="empresa_acceso">Acceso por Empresa</label>
                <?php $empresas = ['Todas', 'Einsur supply', 'SCG', 'Prosime', 'PSV industrial', 'Cafe valentina', 'La casita do brasil', 'INNOVA', 'CVO', 'JVA', 'Otros']; ?>
                <select name="empresa_acceso" id="empresa_acceso" class="form-control">
                    <?php foreach ($empresas as $emp): ?>
                        <option value="<?= $emp ?>" <?= (isset($_POST['empresa_acceso']) && $_POST['empresa_acceso'] === $emp) ? 'selected' : '' ?>><?= $emp === 'Todas' ? '🏢 Todas las empresas' : $emp ?></option>
                    <?php endforeach; ?>
                </select>
                <small style="color: var(--text-muted); display: block; margin-top: 0.25rem; font-size: 0.8rem;">Selecciona la empresa cuyos tickets podrá ver este trabajador.</small>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Registrar Trabajador</button>
                <a href="index.php?c=usuario&a=index" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
