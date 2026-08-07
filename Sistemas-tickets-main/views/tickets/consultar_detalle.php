<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div style="max-width: 1000px; margin: 2rem auto; padding: 0 1rem;">
    <!-- Volver -->
    <div style="margin-bottom: 1.5rem;">
        <a href="index.php?c=ticket&a=consultar" style="color: var(--accent); font-weight: 500; font-size: 0.9rem; text-decoration: none; display: inline-flex; align-items: center; gap: 0.4rem;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Nueva Consulta
        </a>
    </div>

    <!-- Cabecera de Ticket -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem; margin-bottom: 2rem; border-bottom: 1px solid rgba(0,0,0,0.08); padding-bottom: 1.5rem;">
        <div>
            <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                <h1 style="font-size: 2rem; font-weight: 700; color: var(--text-primary); margin: 0; letter-spacing: -0.5px;"><?= htmlspecialchars($ticket['consecutivo']) ?></h1>
                <?php
                $statusClass = 'badge-abierto';
                if ($ticket['estado'] === 'En proceso') $statusClass = 'badge-proceso';
                elseif ($ticket['estado'] === 'Soporte Físico') $statusClass = 'badge-fisico';
                elseif ($ticket['estado'] === 'Resuelto') $statusClass = 'badge-resuelto';
                elseif ($ticket['estado'] === 'Reabierto') $statusClass = 'badge-reabierto';
                ?>
                <span class="badge <?= $statusClass ?>" style="font-size: 0.85rem; padding: 0.35rem 0.8rem;"><?= htmlspecialchars($ticket['estado']) ?></span>
            </div>
            <p style="color: var(--text-secondary); margin-top: 0.5rem; font-size: 0.95rem;">
                Solicitante: <strong><?= htmlspecialchars($ticket['nombre_solicitante']) ?></strong> (<?= htmlspecialchars($ticket['empresa']) ?>) &bull; Fecha: <?= date('d/m/Y', strtotime($ticket['created_at'])) ?>
            </p>
        </div>
        
        <div style="text-align: right; min-width: 200px;">
            <span style="display: block; font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600; letter-spacing: 0.5px;">Atendido por</span>
            <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.4rem; justify-content: flex-end;">
                <div style="background: var(--accent-bg); color: var(--accent); padding: 0.4rem; border-radius: 50%; width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.85rem;">
                    🖥️
                </div>
                <div style="text-align: left;">
                    <span style="display: block; font-size: 0.9rem; font-weight: 600; color: var(--text-primary);">
                        <?= $ticket['trabajador_id'] ? 'Área de Sistemas' : '<em style="color:var(--text-muted); font-weight:normal;">Sin Asignar aún</em>' ?>
                    </span>
                    <?php if ($ticket['trabajador_id']): ?>
                        <small style="display: block; font-size: 0.75rem; color: var(--text-muted);">Soporte Técnico</small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Cuerpo: Info del Ticket y Chat -->
    <div class="ticket-details-grid" style="align-items: start;">
        
        <!-- Columna Izquierda: Información de Detalle -->
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div class="card" style="padding: 1.75rem;">
                <h3 style="margin-top: 0; margin-bottom: 1.25rem; font-size: 1.1rem; color: var(--text-primary); border-bottom: 1px solid rgba(0,0,0,0.06); padding-bottom: 0.5rem;">Detalles del Reporte</h3>
                
                <div class="grid-2-cols" style="margin-bottom: 1.5rem;">
                    <div>
                        <span style="display: block; font-size: 0.75rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Área</span>
                        <span style="font-size: 0.95rem; font-weight: 500; color: var(--text-primary);"><?= htmlspecialchars($ticket['area']) ?></span>
                    </div>
                    <div>
                        <span style="display: block; font-size: 0.75rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Tipo de Solicitud</span>
                        <span style="font-size: 0.95rem; font-weight: 500; color: var(--text-primary);"><?= htmlspecialchars($ticket['tipo_solicitud']) ?></span>
                    </div>
                    <div>
                        <span style="display: block; font-size: 0.75rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Prioridad</span>
                        <span style="font-size: 0.95rem; font-weight: 500; color: var(--text-primary);"><?= htmlspecialchars($ticket['prioridad']) ?></span>
                    </div>
                    <div>
                        <span style="display: block; font-size: 0.75rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Contacto</span>
                        <span style="font-size: 0.95rem; font-weight: 500; color: var(--text-primary);"><?= htmlspecialchars($ticket['telefono_solicitante']) ?: 'No registrado' ?></span>
                    </div>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <span style="display: block; font-size: 0.75rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; margin-bottom: 0.4rem;">Descripción del Problema</span>
                    <div style="background: rgba(0,0,0,0.02); padding: 1rem; border-radius: 8px; border: 1px solid rgba(0,0,0,0.04); font-size: 0.95rem; line-height: 1.5; color: var(--text-primary); white-space: pre-line;">
                        <?= htmlspecialchars($ticket['descripcion_soporte']) ?>
                    </div>
                </div>

                <?php if ($ticket['evidencia']): ?>
                    <div>
                        <span style="display: block; font-size: 0.75rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; margin-bottom: 0.4rem;">Evidencias Adjuntas</span>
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
                                                <img src="<?= htmlspecialchars($filePath) ?>" alt="<?= htmlspecialchars($cleanName) ?>" style="width: 100%; height: 100%; object-fit: cover; display: block; cursor: pointer;">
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
                                    <a href="<?= htmlspecialchars($filePath) ?>" target="_blank" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.25rem; font-size: 0.72rem; font-weight: 600; text-decoration: underline; color: var(--accent); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="Ver <?= htmlspecialchars($cleanName) ?>">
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

            <!-- Card de Solución (Solo si está resuelto) -->
            <?php if ($ticket['estado'] === 'Resuelto'): ?>
                <div class="card" style="border: 2px solid var(--success); background: rgba(16, 185, 129, 0.02); padding: 1.75rem;">
                    <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--success); margin-bottom: 1rem;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <h3 style="margin: 0; font-size: 1.15rem; font-weight: 700;">Solución Aplicada</h3>
                    </div>
                    <div style="background: var(--bg-glass-card); padding: 1rem; border-radius: 8px; border: 1px solid rgba(16, 185, 129, 0.15); font-size: 0.95rem; line-height: 1.5; color: var(--text-primary); white-space: pre-line;">
                        <?= htmlspecialchars($ticket['descripcion_solucion']) ?>
                    </div>
                    <span style="display: block; text-align: right; font-size: 0.75rem; color: var(--text-muted); margin-top: 0.5rem;">
                        Resuelto el: <?= date('d/m/Y', strtotime($ticket['resolved_at'])) ?>
                    </span>
                </div>
            <?php endif; ?>
        </div>

        <!-- Columna Derecha: Caja de Chat -->
        <div class="card" style="padding: 0; display: flex; flex-direction: column; height: 550px; overflow: hidden; border: 1px solid rgba(0,0,0,0.08); box-shadow: var(--shadow-md);">
            <!-- Header del Chat -->
            <div style="background: var(--primary); color: #ffffff; padding: 1rem 1.25rem; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid rgba(0,0,0,0.05);">
                <div style="display: flex; align-items: center; gap: 0.6rem;">
                    <div style="position: relative;">
                        <span style="font-size: 1.2rem;">💬</span>
                        <span class="chat-status-dot" style="position: absolute; bottom: 0; right: 0; width: 8px; height: 8px; background-color: var(--success); border-radius: 50%; border: 1.5px solid var(--primary);"></span>
                    </div>
                    <div>
                        <h4 style="margin: 0; font-size: 0.95rem; font-weight: 600; color: #ffffff;">Chat de Soporte</h4>
                        <span style="font-size: 0.72rem; color: rgba(255,255,255,0.75); display: block;">Canal de comunicación directa</span>
                    </div>
                </div>
                <div id="sound-toggle-btn" onclick="toggleMute()" style="cursor: pointer; opacity: 0.85; transition: opacity 0.2s;" title="Silenciar / Activar Sonido">
                    🔊
                </div>
            </div>

            <!-- Cuerpo del Chat (Mensajes) -->
            <div id="chat-messages-container" style="flex: 1; padding: 1.25rem; overflow-y: auto; background: var(--bg-primary); display: flex; flex-direction: column; gap: 0.8rem;">
                <?php if (empty($chatMensajes)): ?>
                    <div id="empty-chat-placeholder" style="text-align: center; color: var(--text-muted); margin: auto; max-width: 80%; font-size: 0.85rem; line-height: 1.4;">
                        <p style="font-size: 1.5rem; margin-bottom: 0.5rem;">👋</p>
                        <p>No hay mensajes en este chat aún. Escribe un mensaje abajo para comunicarte con el soporte de TI.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($chatMensajes as $msg): 
                        $isMe = ($msg['remitente'] === 'solicitante');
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

            <!-- Indicador de Espera de Asignación -->
            <?php if (!$ticket['trabajador_id']): ?>
                <div style="background: rgba(254, 243, 199, 0.7); border-top: 1px solid rgba(251, 191, 36, 0.2); padding: 0.5rem 1rem; font-size: 0.75rem; color: #b45309; text-align: center; font-weight: 500;">
                    ⏳ Tu ticket está en espera de asignación. Puedes dejar notas aquí para el técnico.
                </div>
            <?php endif; ?>

            <!-- File Preview Area (Dynamic) -->
            <div id="chat-file-preview" style="display: none; padding: 0.5rem 1rem; background: var(--accent-light); border-top: 1px solid rgba(0,0,0,0.06); font-size: 0.85rem; color: var(--accent);">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="font-weight: 500; display: inline-flex; align-items: center; gap: 0.3rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 80%;">
                        📎 <span id="chat-file-name">archivo.png</span>
                    </span>
                    <button type="button" onclick="cancelChatFile()" style="background: none; border: none; color: var(--danger); cursor: pointer; font-weight: bold; font-size: 1.1rem; display: inline-flex; align-items: center; padding: 0 4px;">&times;</button>
                </div>
                <!-- Previsualización de imagen en chat -->
                <div id="chat-img-preview" style="display: none; margin-top: 0.5rem;">
                    <img id="chat-img-preview-src" src="" alt="Previsualización" style="max-width: 180px; max-height: 120px; border-radius: 8px; border: 2px solid var(--accent); box-shadow: 0 2px 8px rgba(0,0,0,0.1); display: block;">
                </div>
            </div>

            <!-- Footer del Chat (Formulario) -->
            <div style="padding: 0.75rem 1rem; background: var(--bg-secondary); border-top: 1px solid var(--border-glass);">
                <form id="chat-form" onsubmit="enviarMensaje(event)" style="display: flex; gap: 0.5rem; margin: 0;">
                    <input type="hidden" name="ticket_id" id="chat-ticket-id" value="<?= $ticket['id'] ?>">
                    
                    <input type="file" id="chat-file-input" style="display: none;" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.txt,.zip">
                    <button type="button" onclick="document.getElementById('chat-file-input').click()" class="btn btn-secondary" style="padding: 0.6rem; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; background: transparent; border: 1px solid rgba(0,0,0,0.15); color: var(--text-secondary);" title="Adjuntar archivo o imagen">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path>
                        </svg>
                    </button>

                    <input type="text" id="chat-input" placeholder="Escribe tu mensaje..." required autocomplete="off" 
                           style="flex: 1; border: 1px solid var(--border-glass); background: var(--bg-primary); color: var(--text-primary); border-radius: 8px; padding: 0.6rem 0.8rem; font-size: 0.9rem; outline: none; transition: border-color 0.2s;"
                           onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border-glass)'">
                    <button type="submit" class="btn btn-primary" style="padding: 0.6rem 1rem; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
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
    /* Estructura de Mensajes */
    .chat-message {
        max-width: 80%;
        padding: 0.6rem 0.9rem;
        border-radius: 12px;
        position: relative;
        font-size: 0.9rem;
        line-height: 1.4;
        word-wrap: break-word;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }
    
    /* Mensajes enviados por mí (Lado Cliente) */
    .message-sent {
        align-self: flex-end;
        background-color: var(--accent);
        color: #ffffff;
        border-bottom-right-radius: 2px;
    }
    .message-sent .message-meta {
        color: rgba(255, 255, 255, 0.7);
        font-weight: 600;
        font-size: 0.72rem;
        margin-bottom: 0.2rem;
    }
    .message-sent .message-time {
        text-align: right;
        font-size: 0.68rem;
        color: rgba(255, 255, 255, 0.8);
        margin-top: 0.3rem;
    }

    /* Mensajes recibidos */
    .message-received {
        align-self: flex-start;
        background-color: var(--bg-glass-card);
        color: var(--text-primary);
        border: 1px solid var(--border-glass);
        border-bottom-left-radius: 2px;
    }
    .message-received .message-meta {
        color: var(--accent);
        font-weight: 600;
        font-size: 0.72rem;
        margin-bottom: 0.2rem;
    }
    .message-received .message-time {
        text-align: right;
        font-size: 0.68rem;
        color: var(--text-muted);
        margin-top: 0.3rem;
    }
</style>

<!-- Lógica del Chat y Notificaciones de Sonido -->
<?php
// Inyectar variables globales para el script externo
echo "<script>
window.BASE_URL = '" . BASE_URL . "';
window.TICKET_ID = " . intval($ticket['id']) . ";
</script>";
?>
<script src="<?= BASE_URL ?>public/js/chat-consultar.js?v=<?php echo time(); ?>"></script>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
