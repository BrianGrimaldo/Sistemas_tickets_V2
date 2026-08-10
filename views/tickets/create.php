<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div style="max-width: 700px; margin: 0 auto;">
    <div style="margin-bottom: 1.5rem; text-align: center;">
        <h1>Registrar Nuevo Ticket</h1>
        <p style="color: var(--text-secondary); margin-top: 0.25rem;">Completa el formulario para reportar un problema de soporte técnico.</p>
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

    <?php if (isset($success) && $success): ?>
        <div class="alert alert-success" style="display: block; margin-bottom: 2rem;">
            <div style="display: flex; gap: 0.75rem; align-items: flex-start;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0; margin-top: 2px; color: var(--success);">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                <div>
                    <strong style="display: block; font-size: 1.05rem; margin-bottom: 0.25rem;">¡Ticket Creado con Éxito!</strong>
                    <?= htmlspecialchars($success) ?>
                </div>
            </div>
            
            <?php if (isset($_SESSION['last_created_ticket'])): 
                $lastTicket = $_SESSION['last_created_ticket'];
                unset($_SESSION['last_created_ticket']); // Clean session variable
                // Generate WhatsApp Link
                require_once __DIR__ . '/../../services/NotificationService.php';
                $waLink = NotificationService::getWhatsAppAdminLink($lastTicket);
            ?>
                <div style="margin-top: 1rem; padding-top: 0.75rem; border-top: 1px solid rgba(16, 185, 129, 0.2); display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center; justify-content: space-between;">
                    <span style="font-size: 0.85rem; color: var(--success); font-weight: 500;">🔔 Haz clic para notificar instantáneamente por WhatsApp:</span>
                    <a href="<?= $waLink ?>" target="_blank" class="btn" style="background: #25d366; color: #ffffff; padding: 0.45rem 1rem; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none; border-radius: 6px; font-weight: 600; border: none; box-shadow: 0 2px 5px rgba(37, 211, 102, 0.25);">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" style="vertical-align: middle;">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.003 5.324 5.328 0 11.894 0c3.18.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.57-5.328 11.97-11.894 11.97-2.002-.001-3.973-.51-5.714-1.478L0 24zm6.536-3.784c1.6.95 3.11 1.45 4.8 1.452 5.53 0 10.028-4.486 10.03-10.015.002-2.68-1.043-5.2-2.935-7.091C16.54 2.67 14.03 1.627 11.89 1.628c-5.531 0-10.029 4.487-10.03 10.017-.001 1.8.497 3.3 1.464 4.837L2.33 21.67l5.263-1.378-.001-.076zm11.53-6.906c-.328-.164-1.942-.959-2.242-1.069-.3-.11-.519-.165-.737.164-.219.329-.848 1.069-1.039 1.288-.19.22-.382.246-.71.082-.328-.164-1.386-.51-2.64-1.627-.976-.87-1.633-1.947-1.825-2.275-.192-.33-.02-.508.144-.671.148-.147.329-.383.493-.574.164-.192.219-.329.329-.548.11-.219.055-.411-.027-.575-.082-.164-.737-1.78-.999-2.42-.262-.636-.53-.55-.737-.56-.19-.01-.41-.01-.629-.01-.219 0-.575.083-.876.411-.3.329-1.148 1.122-1.148 2.736 0 1.614 1.175 3.179 1.339 3.398.164.22 2.313 3.532 5.602 4.954.783.338 1.396.54 1.874.693.788.25 1.503.214 2.069.13.63-.094 1.943-.794 2.216-1.56.273-.767.273-1.424.191-1.56-.082-.136-.3-.218-.628-.382z"/>
                        </svg>
                        Enviar por WhatsApp
                    </a>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <form id="create-ticket-form" action="index.php?c=ticket&a=create" method="POST" enctype="multipart/form-data">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label for="nombre_solicitante">Nombre Completo</label>
                    <input type="text" name="nombre_solicitante" id="nombre_solicitante" class="form-control" placeholder="Ej: Juan Pérez García" required value="<?= isset($_POST['nombre_solicitante']) ? htmlspecialchars($_POST['nombre_solicitante']) : '' ?>">
                </div>

                <div class="form-group">
                    <label for="empresa">Empresa</label>
                    <input type="text" name="empresa" id="empresa" class="form-control" placeholder="Ej: Einsur Global" required value="<?= isset($_POST['empresa']) ? htmlspecialchars($_POST['empresa']) : '' ?>">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label for="correo_solicitante">Correo del Solicitante</label>
                    <input type="email" name="correo_solicitante" id="correo_solicitante" class="form-control" placeholder="nombre.solicitante@einsur.com" required value="<?= isset($_POST['correo_solicitante']) ? htmlspecialchars($_POST['correo_solicitante']) : '' ?>">
                </div>

                <div class="form-group">
                    <label for="telefono_solicitante">Celular del Solicitante</label>
                    <input type="tel" name="telefono_solicitante" id="telefono_solicitante" class="form-control" placeholder="Ej: +529991234567" required value="<?= isset($_POST['telefono_solicitante']) ? htmlspecialchars($_POST['telefono_solicitante']) : '' ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="area">Área</label>
                <select name="area" id="area" class="form-control" required>
                    <option value="">Selecciona el área</option>
                    <?php
                    $areas = [
                        'Sistemas', 'RH', 'Gerencia', 'Contabilidad', 'Dirección',
                        'Almacén', 'Atención a Cliente', 'Calidad', 'Compras',
                        'Finanzas', 'Legal', 'Logística', 'Marketing', 'Operaciones', 'Ventas',
                        'Administración'
                    ];
                    foreach ($areas as $a):
                    ?>
                        <option value="<?= $a ?>" <?= (isset($_POST['area']) && $_POST['area'] === $a) ? 'selected' : '' ?>><?= $a ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="tipo_solicitud">Tipo de Solicitud</label>
                <select name="tipo_solicitud" id="tipo_solicitud" class="form-control" required>
                    <option value="">Selecciona el tipo de solicitud</option>
                    <?php
                    $todos_tipos = [
                        // Prioridad Alta
                        'Falla de internet o red',
                        'Sin acceso a WiFi',
                        'Sin acceso a red Ethernet',
                        'Equipo no enciende',
                        'Falla de laptop o PC',
                        'Falla de impresora crítica',
                        'Error en sistemas críticos',
                        'Cuenta de correo bloqueada',
                        'Recuperación de acceso urgente',
                        'Falla de cámaras CCTV',
                        'DVR/NVR fuera de servicio',
                        'Virus o malware',
                        'Pérdida de información',
                        'Acceso denegado a Drive compartido',
                        'Configuración urgente de equipo',
                        'Falla de servidor',
                        'Caída de servicios tecnológicos',

                        // Prioridad Media
                        'Creación de correo electrónico',
                        'Configuración de correo electrónico',
                        'Acceso a Google Drive',
                        'Instalación de software',
                        'Configuración de software',
                        'Falla de aplicaciones web',
                        'Falla de Microsoft Office',
                        'Configuración de antivirus',
                        'Instalación de impresoras',
                        'Configuración de impresoras',
                        'Instalación de cámaras CCTV',
                        'Configuración de cámaras',
                        'Soporte de red',
                        'Configuración de repetidor WiFi',
                        'Configuración de router o switch',
                        'Asignación de equipos',
                        'Mantenimiento preventivo',
                        'Actualización de software',
                        'Soporte remoto',
                        'Soporte técnico presencial',
                        'Desarrollo de sistemas',
                        'Soporte a sistemas internos',
                        'Diseño gráfico',
                        'Diseño UI/UX',
                        'Configuración de usuarios y permisos',
                        'Inventario de equipos',
                        'Configuración de respaldos',

                        // Prioridad Baja
                        'Cambio de contraseña',
                        'Solicitud de acceso',
                        'Capacitación de sistemas',
                        'Instalación de periféricos',
                        'Limpieza de equipo',
                        'Optimización de equipo',
                        'Actualización de datos de usuario',
                        'Solicitud de diseño',
                        'Mejora visual de sistema',
                        'Revisión general de equipo',
                        'Documentación técnica',
                        'Solicitud de asesoría tecnológica',
                        'Revisión de respaldos',
                        'Configuración personalizada',
                        'Solicitud de mejora de sistema',
                        'Registro de huellas',
                        'Registro de personal',
                    ];
                    
                    // Ordenamos alfabéticamente para que sea súper fácil de ubicar para el usuario
                    sort($todos_tipos);

                    foreach ($todos_tipos as $tipo):
                    ?>
                        <option value="<?= htmlspecialchars($tipo) ?>" <?= (isset($_POST['tipo_solicitud']) && $_POST['tipo_solicitud'] === $tipo) ? 'selected' : '' ?>><?= htmlspecialchars($tipo) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="descripcion_soporte">Descripción del Soporte Requerido</label>
                <textarea name="descripcion_soporte" id="descripcion_soporte" class="form-control" rows="5" placeholder="Detalla el problema que estás presentando..." required><?= isset($_POST['descripcion_soporte']) ? htmlspecialchars($_POST['descripcion_soporte']) : '' ?></textarea>
            </div>

            <div class="form-group">
                <label for="evidencia">Evidencias o Archivos Adjuntos (Opcional)</label>
                <div class="file-upload-wrapper">
                    <input type="file" name="evidencia[]" id="evidencia" multiple>
                    <div class="file-upload-text">
                        <span>Subir archivos</span> o arrastrar aquí<br>
                        <small style="font-size: 0.75rem; color: var(--text-muted);">Puedes seleccionar múltiples archivos JPG, PNG, PDF, DOCX (Máx. 5MB c/u)</small>
                    </div>
                </div>
                <div id="file-chosen" style="font-size: 0.85rem; color: var(--accent); margin-top: 0.5rem; word-break: break-all;"></div>
                <!-- Previsualizaciones de evidencias -->
                <div id="evidence-previews-container" style="display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 0.75rem;"></div>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" id="btn-submit-ticket" class="btn btn-primary" style="flex: 1; position: relative;">
                    <span id="btn-text">Enviar Solicitud</span>
                    <span id="btn-loader" style="display: none; position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="spin-anim"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg>
                    </span>
                </button>
                <a href="index.php" id="btn-cancel" class="btn btn-secondary">Regresar</a>
            </div>
        </form>
    </div>
</div>

<!-- Fullscreen Loader Overlay -->
<div id="fullscreen-loader-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(6px); z-index: 9999; flex-direction: column; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s ease;">
    <div style="background: white; padding: 2.5rem; border-radius: 16px; box-shadow: 0 15px 50px rgba(0,0,0,0.1); text-align: center; display: flex; flex-direction: column; align-items: center; max-width: 90%; border: 1px solid rgba(0,0,0,0.05); transform: translateY(10px); animation: slideUpFade 0.4s ease forwards;">
        <div style="position: relative; width: 72px; height: 72px; margin-bottom: 1.5rem;">
            <!-- Fondo suave -->
            <svg style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; color: var(--primary); opacity: 0.1;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
            </svg>
            <!-- Spinner rotando -->
            <svg class="spin-anim" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; color: var(--primary);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 2a10 10 0 0 1 10 10"></path>
            </svg>
            <!-- Icono central estático -->
            <svg style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: var(--primary); opacity: 0.8;" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"></path>
                <line x1="4" y1="22" x2="4" y2="15"></line>
            </svg>
        </div>
        <h3 style="margin: 0 0 0.5rem 0; font-size: 1.3rem; font-weight: 700; color: var(--text-primary); letter-spacing: -0.3px;">Creando Ticket...</h3>
        <p style="margin: 0; font-size: 0.95rem; color: var(--text-secondary); max-width: 280px; line-height: 1.5;">Estamos notificando al equipo de soporte, por favor espera unos segundos.</p>
    </div>
</div>

<style>
@keyframes spin { 100% { transform: rotate(360deg); } }
.spin-anim { animation: spin 1s linear infinite; }
@keyframes slideUpFade {
    0% { transform: translateY(15px); opacity: 0; }
    100% { transform: translateY(0); opacity: 1; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('create-ticket-form');
    const submitBtn = document.getElementById('btn-submit-ticket');
    const overlay = document.getElementById('fullscreen-loader-overlay');

    if (form) {
        form.addEventListener('submit', function(e) {
            // Prevenir doble envío si ya se hizo clic
            if (form.dataset.submitted === 'true') {
                e.preventDefault();
                return;
            }
            
            form.dataset.submitted = 'true';
            
            // Usar setTimeout para asegurar que el evento submit no se bloquee en algunos navegadores
            setTimeout(() => {
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.style.opacity = '0.8';
                    submitBtn.style.cursor = 'wait';
                }
                
                // Mostrar overlay fullscreen
                if (overlay) {
                    overlay.style.display = 'flex';
                    // Pequeño delay para permitir que el display flex aplique antes de la transición de opacidad
                    setTimeout(() => {
                        overlay.style.opacity = '1';
                    }, 10);
                }
            }, 10);
        });
    }
});
</script>

<script>
window.BASE_URL = '<?= BASE_URL ?>';
</script>
<script src="<?= BASE_URL ?>public/js/file-upload.js?v=<?php echo time(); ?>"></script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
