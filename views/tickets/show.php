<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div style="margin-bottom: 2rem;">
    <a href="index.php?c=ticket&a=index" class="btn btn-secondary" style="margin-bottom: 1rem; padding: 0.5rem 1rem; font-size: 0.9rem;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 4px;">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        Regresar al Tablero
    </a>
    
    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
        <div>
            <span style="color: var(--text-muted); font-size: 0.9rem; font-family: monospace;"><?= htmlspecialchars($ticket['created_at']) ?></span>
            <h1 style="margin-top: 0.25rem;">Ticket: <?= htmlspecialchars($ticket['consecutivo']) ?></h1>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <span class="badge badge-<?= strtolower($ticket['prioridad']) ?>" style="font-size: 0.85rem; padding: 0.4rem 1rem;">
                <?= htmlspecialchars($ticket['prioridad']) ?>
            </span>
            <?php
            $badgeClass = '';
            switch($ticket['estado']) {
                case 'Abierto': $badgeClass = 'abierto'; break;
                case 'En proceso': $badgeClass = 'proceso'; break;
                case 'Soporte Físico': $badgeClass = 'fisico'; break;
                case 'Resuelto': $badgeClass = 'resuelto'; break;
                default: $badgeClass = 'secondary';
            }
            ?>
            <span class="badge badge-<?= $badgeClass ?>" style="font-size: 0.85rem; padding: 0.4rem 1rem;">
                <?= htmlspecialchars($ticket['estado']) ?>
            </span>
        </div>
    </div>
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
    <div class="alert alert-success">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
            <polyline points="22 4 12 14.01 9 11.01"></polyline>
        </svg>
        <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<div class="ticket-details-grid">
    <!-- Left Column: Details & Solution -->
    <div>
        <div class="card">
            <h2>Detalles del Problema</h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                <div class="detail-section">
                    <div class="detail-label">Nombre Solicitante</div>
                    <div class="detail-value"><?= htmlspecialchars($ticket['nombre_solicitante'] ?? '') ?></div>
                </div>

                <div class="detail-section">
                    <div class="detail-label">Empresa</div>
                    <div class="detail-value"><?= htmlspecialchars($ticket['empresa'] ?? '') ?></div>
                </div>

                <div class="detail-section">
                    <div class="detail-label">Correo Solicitante</div>
                    <div class="detail-value"><?= htmlspecialchars($ticket['correo_solicitante']) ?></div>
                </div>
                
                <div class="detail-section">
                    <div class="detail-label">Área Solicitante</div>
                    <div class="detail-value"><?= htmlspecialchars($ticket['area']) ?></div>
                </div>

                <div class="detail-section">
                    <div class="detail-label">Tipo de Solicitud</div>
                    <div class="detail-value"><?= htmlspecialchars($ticket['tipo_solicitud']) ?></div>
                </div>
            </div>

            <div class="detail-section">
                <div class="detail-label">Descripción Soporte</div>
                <div class="detail-value detail-value-desc"><?= htmlspecialchars($ticket['descripcion_soporte']) ?></div>
            </div>
        </div>

        <div class="card">
            <h2>Solución y Resolución</h2>
            
            <?php if (empty($ticket['descripcion_solucion'])): ?>
                <div style="text-align: center; padding: 2rem 0; color: var(--text-secondary);">
                    <p style="font-size: 1.05rem; margin-bottom: 0.25rem;">Sin solución registrada</p>
                    <p style="font-size: 0.85rem; color: var(--text-muted);">Completa el formulario en el panel lateral derecho para agregar una solución a este ticket.</p>
                </div>
            <?php else: ?>
                <div class="detail-section" style="margin-bottom: 2rem;">
                    <div class="detail-label">Descripción Solución</div>
                    <div class="detail-value detail-value-desc"><?= htmlspecialchars($ticket['descripcion_solucion']) ?></div>
                </div>

                <?php if ($ticket['evidencia']): ?>
                    <div class="detail-section">
                        <div class="detail-label">Evidencia Adjunta</div>
                        
                        <?php 
                        $filePath = $ticket['evidencia'];
                        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif']);
                        ?>

                        <?php if ($isImage): ?>
                            <div class="evidence-preview">
                                <img src="<?= htmlspecialchars($filePath) ?>" alt="Evidencia de Solución">
                            </div>
                        <?php endif; ?>

                        <a href="<?= htmlspecialchars($filePath) ?>" target="_blank" class="evidence-link">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="7 10 12 15 17 10"></polyline>
                                <line x1="12" y1="15" x2="12" y2="3"></line>
                            </svg>
                            Descargar / Ver Evidencia completa
                        </a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Right Column: Control Sidebar -->
    <div>
        <!-- Unified Management Card -->
        <div class="card">
            <h2>Gestión del Ticket</h2>
            
            <!-- Current assignee info -->
            <div style="margin-bottom: 1.25rem;">
                <?php if ($ticket['trabajador_id']): ?>
                    <div style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: var(--bg-secondary); border-radius: 8px; border: 1px solid var(--border);">
                        <div style="width: 36px; height: 36px; border-radius: 50%; background: var(--accent); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.9rem; flex-shrink: 0;">
                            <?= strtoupper(substr($ticket['trabajador_nombre'], 0, 1)) ?>
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <p style="font-weight: 600; font-size: 0.95rem; color: var(--text-primary); margin: 0;"><?= htmlspecialchars($ticket['trabajador_nombre']) ?></p>
                            <p style="font-size: 0.78rem; color: var(--text-muted); margin: 0;"><?= htmlspecialchars($ticket['trabajador_puesto']) ?></p>
                        </div>
                    </div>
                    <?php 
                    require_once __DIR__ . '/../../services/NotificationService.php';
                    $waLink = NotificationService::getWhatsAppLink($ticket['telefono_solicitante'] ?? '', $ticket);
                    ?>
                    <a href="<?= $waLink ?>" target="_blank" class="btn" style="background: #25d366; color: #ffffff; padding: 0.4rem 0.75rem; font-size: 0.78rem; display: inline-flex; align-items: center; gap: 0.4rem; text-decoration: none; border-radius: 6px; font-weight: 600; width: 100%; justify-content: center; margin-top: 0.5rem; border: none; box-shadow: 0 2px 4px rgba(37, 211, 102, 0.2);">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.003 5.324 5.328 0 11.894 0c3.18.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.57-5.328 11.97-11.894 11.97-2.002-.001-3.973-.51-5.714-1.478L0 24zm6.536-3.784c1.6.95 3.11 1.45 4.8 1.452 5.53 0 10.028-4.486 10.03-10.015.002-2.68-1.043-5.2-2.935-7.091C16.54 2.67 14.03 1.627 11.89 1.628c-5.531 0-10.029 4.487-10.03 10.017-.001 1.8.497 3.3 1.464 4.837L2.33 21.67l5.263-1.378-.001-.076zm11.53-6.906c-.328-.164-1.942-.959-2.242-1.069-.3-.11-.519-.165-.737.164-.219.329-.848 1.069-1.039 1.288-.19.22-.382.246-.71.082-.328-.164-1.386-.51-2.64-1.627-.976-.87-1.633-1.947-1.825-2.275-.192-.33-.02-.508.144-.671.148-.147.329-.383.493-.574.164-.192.219-.329.329-.548.11-.219.055-.411-.027-.575-.082-.164-.737-1.78-.999-2.42-.262-.636-.53-.55-.737-.56-.19-.01-.41-.01-.629-.01-.219 0-.575.083-.876.411-.3.329-1.148 1.122-1.148 2.736 0 1.614 1.175 3.179 1.339 3.398.164.22 2.313 3.532 5.602 4.954.783.338 1.396.54 1.874.693.788.25 1.503.214 2.069.13.63-.094 1.943-.794 2.216-1.56.273-.767.273-1.424.191-1.56-.082-.136-.3-.218-.628-.382z"/></svg>
                        Notificar por WhatsApp
                    </a>
                <?php else: ?>
                    <p style="color: var(--text-muted); font-style: italic; font-size: 0.9rem; padding: 0.5rem 0;">Sin asignar aún.</p>
                <?php endif; ?>
            </div>

            <!-- Unified Form -->
            <form action="index.php?c=ticket&a=show&id=<?= $ticket['id'] ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="update">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 0.25rem;">
                    <div class="form-group">
                        <label for="trabajador_id">Asignar a</label>
                        <select name="trabajador_id" id="trabajador_id" class="form-control">
                            <option value="">-- Sin asignar --</option>
                            <?php foreach ($trabajadores as $trabajador): ?>
                                <option value="<?= $trabajador['id'] ?>" <?= ($ticket['trabajador_id'] == $trabajador['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($trabajador['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="estado">Estado</label>
                        <select name="estado" id="estado" class="form-control" required>
                            <option value="Abierto" <?= $ticket['estado'] === 'Abierto' ? 'selected' : '' ?>>Abierto</option>
                            <option value="En proceso" <?= $ticket['estado'] === 'En proceso' ? 'selected' : '' ?>>En proceso</option>
                            <option value="Soporte Físico" <?= $ticket['estado'] === 'Soporte Físico' ? 'selected' : '' ?>>Soporte Físico</option>
                            <option value="Resuelto" <?= $ticket['estado'] === 'Resuelto' ? 'selected' : '' ?>>Resuelto</option>
                        </select>
                    </div>
                </div>

                <!-- Sección de resolución: solo aparece cuando se marca como Resuelto -->
                <div id="resolution-fields" style="display: none; margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--border);">
                    <div class="form-group">
                        <label for="descripcion_solucion">Descripción de la Solución <span style="color: var(--danger);">*</span></label>
                        <textarea name="descripcion_solucion" id="descripcion_solucion" class="form-control" rows="3" placeholder="Detalle las acciones tomadas para resolver el ticket..."><?= htmlspecialchars($ticket['descripcion_solucion'] ?? '') ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="evidencia">Evidencia (Opcional)</label>
                        <div class="file-upload-wrapper">
                            <input type="file" name="evidencia" id="evidencia">
                            <div class="file-upload-text">
                                <span>Subir archivo</span> o arrastrar aquí<br>
                                <small style="font-size: 0.75rem; color: var(--text-muted);">JPG, PNG, PDF, DOCX (Máx. 5MB)</small>
                            </div>
                        </div>
                        <div id="file-chosen" style="font-size: 0.8rem; color: var(--accent); margin-top: 0.5rem; word-break: break-all;"></div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Guardar Cambios</button>
            </form>
        </div>
    </div>
</div>

<script>
    // Toggle de campos de resolución
    const estadoSelect = document.getElementById('estado');
    const resolutionFields = document.getElementById('resolution-fields');
    const solucionTextarea = document.getElementById('descripcion_solucion');

    function toggleResolutionFields() {
        if (estadoSelect.value === 'Resuelto') {
            resolutionFields.style.display = 'block';
            solucionTextarea.setAttribute('required', 'required');
        } else {
            resolutionFields.style.display = 'none';
            solucionTextarea.removeAttribute('required');
        }
    }

    estadoSelect.addEventListener('change', toggleResolutionFields);
    toggleResolutionFields();

    // Mostrar nombre del archivo seleccionado
    const fileInput = document.getElementById('evidencia');
    const fileChosen = document.getElementById('file-chosen');
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            fileChosen.textContent = this.files && this.files.length > 0
                ? 'Archivo: ' + this.files[0].name
                : '';
        });
    }
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
