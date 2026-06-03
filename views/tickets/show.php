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
                case 'Reabierto': $badgeClass = 'reabierto'; break;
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

            <?php if (!empty($ticket['evidencia'])): ?>
                <div class="detail-section" style="margin-top: 1rem; border-top: 1px solid rgba(0,0,0,0.05); padding-top: 1rem;">
                    <div class="detail-label">Evidencias Iniciales de Reporte</div>
                    <?php 
                    $evidencias = [];
                    $decoded = json_decode($ticket['evidencia'], true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        $evidencias = $decoded;
                    } else {
                        $evidencias = [$ticket['evidencia']];
                    }
                    ?>
                    <div class="evidence-gallery" style="display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 0.5rem;">
                        <?php foreach ($evidencias as $filePath): 
                            $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                            $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif']);
                            $fileName = basename($filePath);
                            $cleanName = preg_replace('/^\d+_\d*_?/', '', $fileName);
                        ?>
                            <div class="evidence-item" style="width: 140px; display: flex; flex-direction: column; gap: 0.3rem;">
                                <?php if ($isImage): ?>
                                    <div class="evidence-preview" style="width: 140px; height: 100px; border-radius: 8px; overflow: hidden; border: 1px solid rgba(0,0,0,0.1); background: #f9f9f9; display: flex; align-items: center; justify-content: center;">
                                        <a href="<?= htmlspecialchars($filePath) ?>" target="_blank">
                                            <img src="<?= htmlspecialchars($filePath) ?>" alt="<?= htmlspecialchars($cleanName) ?>" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <a href="<?= htmlspecialchars($filePath) ?>" target="_blank" style="width: 140px; height: 100px; border-radius: 8px; overflow: hidden; border: 1px solid rgba(0,0,0,0.1); background: #f5f5f5; display: flex; flex-direction: column; align-items: center; justify-content: center; text-decoration: none; color: inherit;">
                                        <span style="font-size: 2rem;">📄</span>
                                        <span style="font-size: 0.65rem; font-weight: 500; text-align: center; display: block; width: 100%; padding: 0 0.4rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            <?= htmlspecialchars($cleanName) ?>
                                        </span>
                                    </a>
                                <?php endif; ?>
                                <a href="<?= htmlspecialchars($filePath) ?>" target="_blank" class="evidence-link" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.25rem; font-size: 0.72rem; font-weight: 600; text-decoration: underline; color: var(--accent); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="Ver <?= htmlspecialchars($cleanName) ?>">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path>
                                    </svg>
                                    Ver archivo
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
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

                <?php if (!empty($ticket['evidencia_solucion'])): ?>
                    <div class="detail-section">
                        <div class="detail-label">Evidencias Adjuntas de Solución</div>
                        <?php 
                        $evidencias = [];
                        $decoded = json_decode($ticket['evidencia_solucion'], true);
                        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                            $evidencias = $decoded;
                        } else {
                            $evidencias = [$ticket['evidencia_solucion']];
                        }
                        ?>
                        <div class="evidence-gallery" style="display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 0.5rem;">
                            <?php foreach ($evidencias as $filePath): 
                                $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif']);
                                $fileName = basename($filePath);
                                $cleanName = preg_replace('/^\d+_\d*_?/', '', $fileName);
                            ?>
                                <div class="evidence-item" style="width: 140px; display: flex; flex-direction: column; gap: 0.3rem;">
                                    <?php if ($isImage): ?>
                                        <div class="evidence-preview" style="width: 140px; height: 100px; border-radius: 8px; overflow: hidden; border: 1px solid rgba(0,0,0,0.1); background: #f9f9f9; display: flex; align-items: center; justify-content: center;">
                                            <a href="<?= htmlspecialchars($filePath) ?>" target="_blank">
                                                <img src="<?= htmlspecialchars($filePath) ?>" alt="<?= htmlspecialchars($cleanName) ?>" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <a href="<?= htmlspecialchars($filePath) ?>" target="_blank" style="width: 140px; height: 100px; border-radius: 8px; overflow: hidden; border: 1px solid rgba(0,0,0,0.1); background: #f5f5f5; display: flex; flex-direction: column; align-items: center; justify-content: center; text-decoration: none; color: inherit;">
                                            <span style="font-size: 2rem;">📄</span>
                                            <span style="font-size: 0.65rem; font-weight: 500; text-align: center; display: block; width: 100%; padding: 0 0.4rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                <?= htmlspecialchars($cleanName) ?>
                                            </span>
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?= htmlspecialchars($filePath) ?>" target="_blank" class="evidence-link" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.25rem; font-size: 0.72rem; font-weight: 600; text-decoration: underline; color: var(--accent); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="Ver <?= htmlspecialchars($cleanName) ?>">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path>
                                        </svg>
                                        Ver archivo
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <div class="card">
            <h2>Historial de Cambios</h2>
            <?php if (empty($historial)): ?>
                <div style="text-align: center; padding: 1.5rem 0; color: var(--text-secondary);">
                    <p style="font-size: 0.95rem; margin-bottom: 0.25rem;">Sin historial registrado</p>
                    <p style="font-size: 0.8rem; color: var(--text-muted);">Los cambios de asignación y estado aparecerán aquí.</p>
                </div>
            <?php else: ?>
                <div class="timeline" style="position: relative; padding-left: 28px; margin-top: 1rem;">
                    <!-- Linea vertical -->
                    <div style="position: absolute; left: 8px; top: 8px; bottom: 8px; width: 2px; background: #e2e8f0;"></div>
                    
                    <?php foreach ($historial as $h): 
                        $icon = '🔄';
                        $color = '#64748b';
                        $bgColor = '#f1f5f9';
                        if ($h['accion'] === 'cambio_estado') {
                            $icon = '📋';
                            $color = '#2563eb';
                            $bgColor = '#eff6ff';
                            if ($h['valor_nuevo'] === 'Resuelto') {
                                $icon = '✅';
                                $color = '#16a34a';
                                $bgColor = '#f0fdf4';
                            } elseif ($h['valor_nuevo'] === 'Reabierto') {
                                $icon = '🔓';
                                $color = '#ea580c';
                                $bgColor = '#fff7ed';
                            }
                        } elseif ($h['accion'] === 'solucion') {
                            $icon = '💡';
                            $color = '#0d9668';
                            $bgColor = '#ecfdf5';
                        }
                    ?>
                        <div style="position: relative; margin-bottom: 1.5rem; display: flex; flex-direction: column; gap: 0.2rem;">
                            <!-- Circulo/Icono -->
                            <div style="position: absolute; left: -31px; top: 0; width: 22px; height: 22px; border-radius: 50%; background: <?= $bgColor ?>; border: 2px solid <?= $color ?>; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; z-index: 2;">
                                <?= $icon ?>
                            </div>
                            
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 0.5rem;">
                                <strong style="font-size: 0.88rem; color: var(--text-primary);">
                                    <?= htmlspecialchars($h['descripcion']) ?>
                                </strong>
                                <small style="font-size: 0.75rem; color: var(--text-muted); font-family: monospace;">
                                    <?= htmlspecialchars($h['created_at']) ?>
                                </small>
                            </div>
                            <span style="font-size: 0.78rem; color: var(--text-secondary);">
                                Realizado por: <strong><?= htmlspecialchars($h['usuario_nombre'] ?? 'Sistema') ?></strong> 
                                <?php if ($h['usuario_puesto']): ?>
                                    (<?= htmlspecialchars($h['usuario_puesto']) ?>)
                                <?php endif; ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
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
                            <?php if ($ticket['estado'] === 'Resuelto'): ?>
                                <option value="Resuelto" selected>Resuelto</option>
                                <option value="Reabierto">Reabrir ticket</option>
                            <?php else: ?>
                                <option value="Abierto" <?= $ticket['estado'] === 'Abierto' ? 'selected' : '' ?>>Abierto</option>
                                <option value="En proceso" <?= $ticket['estado'] === 'En proceso' ? 'selected' : '' ?>>En proceso</option>
                                <option value="Soporte Físico" <?= $ticket['estado'] === 'Soporte Físico' ? 'selected' : '' ?>>Soporte Físico</option>
                                <?php if ($ticket['estado'] === 'Reabierto'): ?>
                                    <option value="Reabierto" selected>Reabierto</option>
                                <?php endif; ?>
                                <option value="Resuelto">Resuelto</option>
                            <?php endif; ?>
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
                        <label for="evidencia">Evidencias o Archivos Adjuntos (Opcional)</label>
                        <div class="file-upload-wrapper">
                            <input type="file" name="evidencia[]" id="evidencia" multiple>
                            <div class="file-upload-text">
                                <span>Subir archivos</span> o arrastrar aquí<br>
                                <small style="font-size: 0.75rem; color: var(--text-muted);">Puedes seleccionar múltiples archivos JPG, PNG, PDF, DOCX (Máx. 5MB c/u)</small>
                            </div>
                        </div>
                        <div id="file-chosen" style="font-size: 0.8rem; color: var(--accent); margin-top: 0.5rem; word-break: break-all;"></div>
                        <!-- Previsualizaciones de evidencias -->
                        <div id="evidence-previews-container" style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 0.5rem;"></div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Guardar Cambios</button>
            </form>
        </div>

        <!-- Chat con el Cliente -->
        <div class="card" style="padding: 0; display: flex; flex-direction: column; height: 420px; overflow: hidden; border: 1px solid rgba(0,0,0,0.08); box-shadow: var(--shadow-sm); margin-top: 1.5rem;">
            <!-- Header del Chat -->
            <div style="background: var(--primary); color: #ffffff; padding: 0.75rem 1rem; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid rgba(0,0,0,0.05);">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <div style="position: relative;">
                        <span style="font-size: 1.1rem;">💬</span>
                        <span class="chat-status-dot" style="position: absolute; bottom: 0; right: 0; width: 7px; height: 7px; background-color: var(--success); border-radius: 50%; border: 1.5px solid var(--primary);"></span>
                    </div>
                    <div>
                        <h4 style="margin: 0; font-size: 0.9rem; font-weight: 600; color: #ffffff;">Chat con el Solicitante</h4>
                    </div>
                </div>
                <div id="sound-toggle-btn" onclick="toggleMute()" style="cursor: pointer; opacity: 0.85; transition: opacity 0.2s;" title="Silenciar / Activar Sonido">
                    🔊
                </div>
            </div>

            <!-- Cuerpo del Chat (Mensajes) -->
            <div id="chat-messages-container" style="flex: 1; padding: 1rem; overflow-y: auto; background: #f8fafc; display: flex; flex-direction: column; gap: 0.6rem;">
                <?php if (empty($chatMensajes)): ?>
                    <div id="empty-chat-placeholder" style="text-align: center; color: var(--text-muted); margin: auto; max-width: 90%; font-size: 0.8rem; line-height: 1.4;">
                        <p style="font-size: 1.25rem; margin-bottom: 0.25rem;">💬</p>
                        <p>No hay mensajes en este chat aún. Escribe un mensaje abajo para iniciar la conversación con el solicitante.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($chatMensajes as $msg): 
                        $isMe = ($msg['remitente'] === 'soporte');
                    ?>
                        <div class="chat-message <?= $isMe ? 'message-sent' : 'message-received' ?>" data-msg-id="<?= $msg['id'] ?>">
                            <div class="message-meta"><?= htmlspecialchars($msg['nombre_remitente']) ?></div>
                            <div class="message-text">
                                <?= htmlspecialchars($msg['mensaje']) ?>
                                <?php if (!empty($msg['archivo'])): ?>
                                    <div style="margin-top: 0.5rem;">
                                        <?php 
                                        $ext = strtolower(pathinfo($msg['archivo'], PATHINFO_EXTENSION));
                                        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])): 
                                        ?>
                                            <a href="<?= htmlspecialchars($msg['archivo']) ?>" target="_blank">
                                                <img src="<?= htmlspecialchars($msg['archivo']) ?>" style="max-width: 100%; max-height: 150px; border-radius: 6px; display: block; border: 1px solid rgba(0,0,0,0.1);" />
                                            </a>
                                        <?php else: ?>
                                            <a href="<?= htmlspecialchars($msg['archivo']) ?>" target="_blank" style="display: inline-flex; align-items: center; gap: 0.3rem; color: inherit; text-decoration: underline; font-weight: 500;">
                                                📁 <?= htmlspecialchars(basename($msg['archivo'])) ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="message-time"><?= date('H:i', strtotime($msg['created_at'])) ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- File Preview Area (Dynamic) -->
            <div id="chat-file-preview" style="display: none; padding: 0.4rem 0.8rem; background: var(--accent-light); border-top: 1px solid rgba(0,0,0,0.06); font-size: 0.8rem; color: var(--accent);">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="font-weight: 500; display: inline-flex; align-items: center; gap: 0.3rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 80%;">
                        📎 <span id="chat-file-name">archivo.png</span>
                    </span>
                    <button type="button" onclick="cancelChatFile()" style="background: none; border: none; color: var(--danger); cursor: pointer; font-weight: bold; font-size: 1.1rem; display: inline-flex; align-items: center; padding: 0 4px;">&times;</button>
                </div>
                <!-- Previsualización de imagen en chat -->
                <div id="chat-img-preview" style="display: none; margin-top: 0.5rem;">
                    <img id="chat-img-preview-src" src="" alt="Previsualización" style="max-width: 160px; max-height: 100px; border-radius: 8px; border: 2px solid var(--accent); box-shadow: 0 2px 8px rgba(0,0,0,0.1); display: block;">
                </div>
            </div>

            <!-- Footer del Chat (Formulario) -->
            <div style="padding: 0.6rem 0.75rem; background: #ffffff; border-top: 1px solid rgba(0,0,0,0.06);">
                <form id="chat-form" onsubmit="enviarMensaje(event)" style="display: flex; gap: 0.4rem; margin: 0;">
                    <input type="hidden" name="ticket_id" id="chat-ticket-id" value="<?= $ticket['id'] ?>">
                    
                    <input type="file" id="chat-file-input" style="display: none;" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.txt,.zip">
                    <button type="button" onclick="document.getElementById('chat-file-input').click()" class="btn btn-secondary" style="padding: 0.5rem; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; background: transparent; border: 1px solid rgba(0,0,0,0.15); color: var(--text-secondary);" title="Adjuntar archivo o imagen">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path>
                        </svg>
                    </button>

                    <input type="text" id="chat-input" placeholder="Responder al solicitante..." required autocomplete="off" 
                           style="flex: 1; border: 1px solid rgba(0,0,0,0.15); border-radius: 6px; padding: 0.5rem 0.7rem; font-size: 0.85rem; outline: none; transition: border-color 0.2s;"
                           onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='rgba(0,0,0,0.15)'">
                    <button type="submit" class="btn btn-primary" style="padding: 0.5rem 0.8rem; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Estilos Específicos del Chat -->
<style>
    .chat-message {
        max-width: 85%;
        padding: 0.5rem 0.8rem;
        border-radius: 10px;
        position: relative;
        font-size: 0.85rem;
        line-height: 1.4;
        word-wrap: break-word;
        box-shadow: 0 1px 2px rgba(0,0,0,0.04);
    }
    
    .message-sent {
        align-self: flex-end;
        background-color: var(--accent);
        color: #ffffff;
        border-bottom-right-radius: 2px;
    }
    .message-sent .message-meta {
        color: rgba(255, 255, 255, 0.7);
        font-weight: 600;
        font-size: 0.7rem;
        margin-bottom: 0.15rem;
    }
    .message-sent .message-time {
        text-align: right;
        font-size: 0.65rem;
        color: rgba(255, 255, 255, 0.75);
        margin-top: 0.25rem;
    }

    .message-received {
        align-self: flex-start;
        background-color: #ffffff;
        color: var(--text-primary);
        border: 1px solid rgba(0,0,0,0.06);
        border-bottom-left-radius: 2px;
    }
    .message-received .message-meta {
        color: var(--accent);
        font-weight: 600;
        font-size: 0.7rem;
        margin-bottom: 0.15rem;
    }
    .message-received .message-time {
        text-align: right;
        font-size: 0.65rem;
        color: var(--text-muted);
        margin-top: 0.25rem;
    }
</style>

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

    // Mostrar nombre y previsualizaciones del archivo de resolución seleccionado
    const resolutionFileInput = document.getElementById('evidencia');
    const resolutionPreviewsContainer = document.getElementById('evidence-previews-container');
    const resolutionFileChosen = document.getElementById('file-chosen');
    
    let resolutionFiles = [];

    const allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'docx', 'doc', 'xls', 'xlsx', 'txt', 'zip'];
    const maxFileSize = 5 * 1024 * 1024; // 5MB

    function validateAndAddResolutionFiles(filesList) {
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

            const isDuplicate = resolutionFiles.some(f => f.name === file.name && f.size === file.size);
            if (!isDuplicate) {
                resolutionFiles.push(file);
                addedCount++;
            }
        }

        if (errors.length > 0) {
            alert(errors.join('\n'));
        }

        if (addedCount > 0) {
            updateResolutionFileInputAndPreviews();
        }
    }

    function updateResolutionFileInputAndPreviews() {
        const dataTransfer = new DataTransfer();
        resolutionFiles.forEach(file => dataTransfer.items.add(file));
        resolutionFileInput.files = dataTransfer.files;

        if (resolutionFiles.length > 0) {
            resolutionFileChosen.textContent = `${resolutionFiles.length} archivo(s) seleccionado(s):`;
        } else {
            resolutionFileChosen.textContent = '';
        }

        resolutionPreviewsContainer.innerHTML = '';
        resolutionFiles.forEach((file, index) => {
            const ext = file.name.split('.').pop().toLowerCase();
            const isImg = ['jpg', 'jpeg', 'png', 'gif'].includes(ext);

            const card = document.createElement('div');
            card.style.position = 'relative';
            card.style.width = '80px';
            card.style.height = '80px';
            card.style.border = '1px solid rgba(0,0,0,0.1)';
            card.style.borderRadius = '6px';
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
                const icon = document.createElement('div');
                icon.style.fontSize = '1.5rem';
                icon.textContent = '📄';
                
                const label = document.createElement('div');
                label.style.fontSize = '0.6rem';
                label.style.padding = '0.1rem';
                label.style.textAlign = 'center';
                label.style.width = '100%';
                label.style.overflow = 'hidden';
                label.style.textOverflow = 'ellipsis';
                label.style.whiteSpace = 'nowrap';
                label.textContent = file.name;
                
                card.appendChild(icon);
                card.appendChild(label);
            }

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.style.position = 'absolute';
            removeBtn.style.top = '2px';
            removeBtn.style.right = '2px';
            removeBtn.style.background = 'var(--danger)';
            removeBtn.style.color = '#fff';
            removeBtn.style.border = '1px solid #fff';
            removeBtn.style.borderRadius = '50%';
            removeBtn.style.width = '16px';
            removeBtn.style.height = '16px';
            removeBtn.style.fontSize = '0.7rem';
            removeBtn.style.fontWeight = 'bold';
            removeBtn.style.cursor = 'pointer';
            removeBtn.style.display = 'flex';
            removeBtn.style.alignItems = 'center';
            removeBtn.style.justifyContent = 'center';
            removeBtn.innerHTML = '&times;';
            removeBtn.onclick = () => removeResolutionFile(index);

            card.appendChild(removeBtn);
            resolutionPreviewsContainer.appendChild(card);
        });
    }

    if (resolutionFileInput) {
        resolutionFileInput.addEventListener('change', function() {
            validateAndAddResolutionFiles(this.files);
        });
    }

    // --- Lógica del Chat ---
    const ticketId = <?= $ticket['id'] ?>;
    let lastMessageId = 0;
    let isMuted = false;

    // Detectar último ID cargado al inicio
    document.querySelectorAll('.chat-message').forEach(el => {
        const id = parseInt(el.getAttribute('data-msg-id'));
        if (id > lastMessageId) lastMessageId = id;
    });

    function toggleMute() {
        isMuted = !isMuted;
        document.getElementById('sound-toggle-btn').innerHTML = isMuted ? '🔇' : '🔊';
    }

    function playNotificationSound() {
        if (isMuted) return;
        try {
            const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            
            // Tono 1
            const osc1 = audioCtx.createOscillator();
            const gain1 = audioCtx.createGain();
            osc1.type = 'sine';
            osc1.frequency.setValueAtTime(800, audioCtx.currentTime);
            gain1.gain.setValueAtTime(0.1, audioCtx.currentTime);
            gain1.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.15);
            osc1.connect(gain1);
            gain1.connect(audioCtx.destination);
            osc1.start();
            osc1.stop(audioCtx.currentTime + 0.15);
            
            // Tono 2 (80ms después)
            setTimeout(() => {
                const osc2 = audioCtx.createOscillator();
                const gain2 = audioCtx.createGain();
                osc2.type = 'sine';
                osc2.frequency.setValueAtTime(1000, audioCtx.currentTime);
                gain2.gain.setValueAtTime(0.1, audioCtx.currentTime);
                gain2.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.25);
                osc2.connect(gain2);
                gain2.connect(audioCtx.destination);
                osc2.start();
                osc2.stop(audioCtx.currentTime + 0.25);
            }, 80);
        } catch (e) {
            console.log('Error al reproducir audio:', e);
        }
    }

    const container = document.getElementById('chat-messages-container');
    function scrollToBottom() {
        container.scrollTop = container.scrollHeight;
    }
    
    scrollToBottom();

    // Cancel selected file
    function cancelChatFile() {
        const fileInput = document.getElementById('chat-file-input');
        const filePreview = document.getElementById('chat-file-preview');
        const fileNameSpan = document.getElementById('chat-file-name');
        const imgPreview = document.getElementById('chat-img-preview');
        const imgPreviewSrc = document.getElementById('chat-img-preview-src');
        
        if (fileInput) fileInput.value = '';
        if (filePreview) filePreview.style.display = 'none';
        if (fileNameSpan) fileNameSpan.textContent = '';
        if (imgPreview) imgPreview.style.display = 'none';
        if (imgPreviewSrc) imgPreviewSrc.src = '';
        
        const chatInput = document.getElementById('chat-input');
        if (chatInput) chatInput.setAttribute('required', 'required');
    }

    // Mostrar previsualización de imagen seleccionada en el chat
    function showChatImagePreview(file) {
        const imgPreview = document.getElementById('chat-img-preview');
        const imgPreviewSrc = document.getElementById('chat-img-preview-src');
        if (!imgPreview || !imgPreviewSrc) return;
        
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imgPreviewSrc.src = e.target.result;
                imgPreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            imgPreview.style.display = 'none';
            imgPreviewSrc.src = '';
        }
    }

    // Handle file input change
    function initChatFileInput() {
        const fileInput = document.getElementById('chat-file-input');
        if (fileInput) {
            fileInput.addEventListener('change', function() {
                const filePreview = document.getElementById('chat-file-preview');
                const fileNameSpan = document.getElementById('chat-file-name');
                
                if (this.files && this.files.length > 0) {
                    if (fileNameSpan) fileNameSpan.textContent = this.files[0].name;
                    if (filePreview) filePreview.style.display = 'block';
                    showChatImagePreview(this.files[0]);
                    
                    const chatInput = document.getElementById('chat-input');
                    if (chatInput) chatInput.removeAttribute('required');
                } else {
                    cancelChatFile();
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initChatFileInput);
    } else {
        initChatFileInput();
    }

    // Escuchar pegado de imágenes desde portapapeles
    document.addEventListener('paste', function(e) {
        const items = (e.clipboardData || e.originalEvent.clipboardData).items;
        
        // Determinar si el usuario está enfocado en la sección de resolución
        const isResolutionFocus = document.activeElement && (
            document.activeElement.id === 'descripcion_solucion' || 
            document.activeElement.closest('#resolution-fields')
        );

        for (let index in items) {
            const item = items[index];
            if (item.kind === 'file' && item.type.indexOf('image/') !== -1) {
                const file = item.getAsFile();
                const fileExtension = file.type.split('/')[1] || 'png';
                
                if (isResolutionFocus) {
                    const pastedFile = new File([file], "portapapeles_res_" + Date.now() + "." + fileExtension, { type: file.type });
                    validateAndAddResolutionFiles([pastedFile]);
                    
                    const feedback = document.createElement('div');
                    feedback.style.position = 'fixed';
                    feedback.style.bottom = '20px';
                    feedback.style.right = '20px';
                    feedback.style.background = 'var(--success)';
                    feedback.style.color = '#fff';
                    feedback.style.padding = '0.75rem 1rem';
                    feedback.style.borderRadius = '8px';
                    feedback.style.boxShadow = 'var(--shadow-md)';
                    feedback.style.zIndex = '9999';
                    feedback.style.fontSize = '0.85rem';
                    feedback.style.fontWeight = '500';
                    feedback.textContent = '📸 Imagen de resolución pegada desde el portapapeles';
                    document.body.appendChild(feedback);
                    setTimeout(() => feedback.remove(), 2500);
                } else {
                    const chatFileInput = document.getElementById('chat-file-input');
                    if (!chatFileInput) return;
                    
                    const pastedFile = new File([file], "portapapeles_chat_" + Date.now() + "." + fileExtension, { type: file.type });
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(pastedFile);
                    chatFileInput.files = dataTransfer.files;
                    chatFileInput.dispatchEvent(new Event('change'));
                    
                    const chatInput = document.getElementById('chat-input');
                    if (chatInput) chatInput.focus();
                    
                    const feedback = document.createElement('div');
                    feedback.style.position = 'fixed';
                    feedback.style.bottom = '20px';
                    feedback.style.right = '20px';
                    feedback.style.background = 'var(--success)';
                    feedback.style.color = '#fff';
                    feedback.style.padding = '0.75rem 1rem';
                    feedback.style.borderRadius = '8px';
                    feedback.style.boxShadow = 'var(--shadow-md)';
                    feedback.style.zIndex = '9999';
                    feedback.style.fontSize = '0.85rem';
                    feedback.style.fontWeight = '500';
                    feedback.textContent = '📸 Imagen de chat pegada desde el portapapeles';
                    document.body.appendChild(feedback);
                    setTimeout(() => feedback.remove(), 2500);
                }
                break;
            }
        }
    });

    function enviarMensaje(e) {
        e.preventDefault();
        const input = document.getElementById('chat-input');
        const fileInput = document.getElementById('chat-file-input');
        const text = input.value.trim();
        
        if (!text && (!fileInput || !fileInput.files || fileInput.files.length === 0)) return;

        input.value = '';
        input.disabled = true;

        const file = (fileInput && fileInput.files) ? fileInput.files[0] : null;

        const formData = new FormData();
        formData.append('ticket_id', ticketId);
        formData.append('mensaje', text);
        if (file) {
            formData.append('archivo', file);
        }

        cancelChatFile();

        fetch('index.php?c=ticket&a=ajaxEnviarMensaje', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            input.disabled = false;
            input.focus();
            if (data.success) {
                refrescarMensajes(true);
            } else {
                alert('No se pudo enviar el mensaje: ' + (data.error || 'Error desconocido'));
            }
        })
        .catch(err => {
            input.disabled = false;
            console.error('Error al enviar:', err);
        });
    }

    function refrescarMensajes(forceScroll = false) {
        fetch(`index.php?c=ticket&a=ajaxGetMensajes&ticket_id=${ticketId}&last_id=${lastMessageId}`)
        .then(res => res.json())
        .then(data => {
            if (data.success && data.mensajes && data.mensajes.length > 0) {
                const placeholder = document.getElementById('empty-chat-placeholder');
                if (placeholder) placeholder.remove();

                let mustPlaySound = false;

                data.mensajes.forEach(msg => {
                    if (msg.remitente === 'solicitante') {
                        mustPlaySound = true;
                    }

                    const isMe = (msg.remitente === 'soporte');
                    const bubble = document.createElement('div');
                    bubble.className = `chat-message ${isMe ? 'message-sent' : 'message-received'}`;
                    bubble.setAttribute('data-msg-id', msg.id);

                    const timeStr = msg.created_at.split(' ')[1].substring(0, 5);

                    let archivoHtml = '';
                    if (msg.archivo) {
                        const ext = msg.archivo.split('.').pop().toLowerCase();
                        if (['jpg', 'jpeg', 'png', 'gif'].includes(ext)) {
                            archivoHtml = `
                                <div style="margin-top: 0.5rem;">
                                    <a href="${msg.archivo}" target="_blank">
                                        <img src="${msg.archivo}" style="max-width: 100%; max-height: 150px; border-radius: 6px; display: block; border: 1px solid rgba(0,0,0,0.1);" />
                                    </a>
                                </div>
                            `;
                        } else {
                            const basename = msg.archivo.substring(msg.archivo.lastIndexOf('/') + 1);
                            archivoHtml = `
                                <div style="margin-top: 0.5rem;">
                                    <a href="${msg.archivo}" target="_blank" style="display: inline-flex; align-items: center; gap: 0.3rem; color: inherit; text-decoration: underline; font-weight: 500;">
                                        📁 ${escaparHtml(basename)}
                                    </a>
                                </div>
                            `;
                        }
                    }

                    bubble.innerHTML = `
                        <div class="message-meta">${escaparHtml(msg.nombre_remitente)}</div>
                        <div class="message-text">${escaparHtml(msg.mensaje)}${archivoHtml}</div>
                        <div class="message-time">${timeStr}</div>
                    `;

                    container.appendChild(bubble);

                    const id = parseInt(msg.id);
                    if (id > lastMessageId) lastMessageId = id;
                });

                if (mustPlaySound) {
                    playNotificationSound();
                }

                scrollToBottom();
            } else if (forceScroll) {
                scrollToBottom();
            }
        })
        .catch(err => console.error('Error al consultar mensajes:', err));
    }

    function escaparHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, function(m) { return map[m]; });
    }

    // Polling cada 5 segundos
    setInterval(() => refrescarMensajes(false), 5000);
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
