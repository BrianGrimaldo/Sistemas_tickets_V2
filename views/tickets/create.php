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
        <form action="index.php?c=ticket&a=create" method="POST" enctype="multipart/form-data">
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
                <button type="submit" class="btn btn-primary" style="flex: 1;">Enviar Solicitud</button>
                <a href="index.php" class="btn btn-secondary">Regresar</a>
            </div>
        </form>
    </div>
</div>

<script>
    const fileInput = document.getElementById('evidencia');
    const previewsContainer = document.getElementById('evidence-previews-container');
    const fileChosen = document.getElementById('file-chosen');
    
    // Array para almacenar todos los archivos seleccionados/pegados acumulados
    let selectedFiles = [];

    const allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'docx', 'doc', 'xls', 'xlsx', 'txt', 'zip'];
    const maxFileSize = 5 * 1024 * 1024; // 5MB

    function validateAndAddFiles(filesList) {
        let addedCount = 0;
        let errors = [];

        for (let i = 0; i < filesList.length; i++) {
            const file = filesList[i];
            const ext = file.name.split('.').pop().toLowerCase();
            
            if (!allowedExtensions.includes(ext)) {
                errors.push(`"${file.name}" tiene un formato no permitido.`);
                continue;
            }
            if (file.size > maxFileSize) {
                errors.push(`"${file.name}" supera el límite de 5MB.`);
                continue;
            }

            // Evitar duplicados exactos por nombre y tamaño
            const isDuplicate = selectedFiles.some(f => f.name === file.name && f.size === file.size);
            if (!isDuplicate) {
                selectedFiles.push(file);
                addedCount++;
            }
        }

        if (errors.length > 0) {
            alert(errors.join('\n'));
        }

        if (addedCount > 0) {
            updateFileInputAndPreviews();
        }
    }

    function updateFileInputAndPreviews() {
        // Actualizar el objeto FileList del input
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => dataTransfer.items.add(file));
        fileInput.files = dataTransfer.files;

        // Actualizar el texto descriptivo
        if (selectedFiles.length > 0) {
            fileChosen.textContent = `${selectedFiles.length} archivo(s) seleccionado(s):`;
        } else {
            fileChosen.textContent = '';
        }

        // Renderizar previsualizaciones
        previewsContainer.innerHTML = '';
        selectedFiles.forEach((file, index) => {
            const ext = file.name.split('.').pop().toLowerCase();
            const isImg = ['jpg', 'jpeg', 'png', 'gif'].includes(ext);

            const card = document.createElement('div');
            card.style.position = 'relative';
            card.style.width = '100px';
            card.style.height = '100px';
            card.style.border = '1px solid rgba(0,0,0,0.1)';
            card.style.borderRadius = '8px';
            card.style.overflow = 'hidden';
            card.style.background = '#f9f9f9';
            card.style.display = 'flex';
            card.style.flexDirection = 'column';
            card.style.alignItems = 'center';
            card.style.justifyContent = 'center';
            card.style.boxShadow = 'var(--shadow-sm)';

            if (isImg) {
                const img = document.createElement('img');
                img.style.width = '100%';
                img.style.height = '100%';
                img.style.objectFit = 'cover';
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
                card.appendChild(img);
            } else {
                // Icono para archivos que no son imágenes
                const icon = document.createElement('div');
                icon.style.fontSize = '1.8rem';
                icon.textContent = '📄';
                
                const label = document.createElement('div');
                label.style.fontSize = '0.65rem';
                label.style.padding = '0.2rem';
                label.style.textAlign = 'center';
                label.style.width = '100%';
                label.style.overflow = 'hidden';
                label.style.textOverflow = 'ellipsis';
                label.style.whiteSpace = 'nowrap';
                label.textContent = file.name;
                
                card.appendChild(icon);
                card.appendChild(label);
            }

            // Botón de eliminar archivo
            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.style.position = 'absolute';
            removeBtn.style.top = '2px';
            removeBtn.style.right = '2px';
            removeBtn.style.background = 'var(--danger)';
            removeBtn.style.color = '#fff';
            removeBtn.style.border = '2px solid #fff';
            removeBtn.style.borderRadius = '50%';
            removeBtn.style.width = '20px';
            removeBtn.style.height = '20px';
            removeBtn.style.fontSize = '0.75rem';
            removeBtn.style.fontWeight = 'bold';
            removeBtn.style.cursor = 'pointer';
            removeBtn.style.display = 'flex';
            removeBtn.style.alignItems = 'center';
            removeBtn.style.justifyContent = 'center';
            removeBtn.innerHTML = '&times;';
            removeBtn.onclick = () => removeFile(index);

            card.appendChild(removeBtn);
            previewsContainer.appendChild(card);
        });
    }

    function removeFile(index) {
        selectedFiles.splice(index, 1);
        updateFileInputAndPreviews();
    }

    if (fileInput) {
        fileInput.addEventListener('change', function() {
            validateAndAddFiles(this.files);
        });
        
        // Escuchar pegado de imágenes desde portapapeles
        document.addEventListener('paste', function(e) {
            const items = (e.clipboardData || e.originalEvent.clipboardData).items;
            for (let index in items) {
                const item = items[index];
                if (item.kind === 'file' && item.type.indexOf('image/') !== -1) {
                    const file = item.getAsFile();
                    const fileExtension = file.type.split('/')[1] || 'png';
                    const pastedFile = new File([file], "portapapeles_img_" + Date.now() + "." + fileExtension, { type: file.type });
                    validateAndAddFiles([pastedFile]);
                    break;
                }
            }
        });
    }
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
