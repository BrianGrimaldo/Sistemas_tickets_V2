/**
 * Sistema de Gestión de Tickets - Vista Completa (Soporte)
 * Ubicación: Página de visualización de ticket por soporte
 * Funciones: Resolución, chat, carga de archivos, notificaciones
 */

// ===== SECCIÓN DE RESOLUCIÓN =====

const estadoSelect = document.getElementById('estado');
const resolutionFields = document.getElementById('resolution-fields');
const solucionTextarea = document.getElementById('descripcion_solucion');
const resolutionFileInput = document.getElementById('evidencia');
const resolutionPreviewsContainer = document.getElementById('evidence-previews-container');
const resolutionFileChosen = document.getElementById('file-chosen');

let resolutionFiles = [];
const allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'docx', 'doc', 'xls', 'xlsx', 'txt', 'zip'];
const maxFileSize = 5 * 1024 * 1024; // 5MB

/**
 * Toggle campos de resolución cuando se selecciona "Resuelto"
 */
function toggleResolutionFields() {
    if (estadoSelect && estadoSelect.value === 'Resuelto') {
        if (resolutionFields) resolutionFields.style.display = 'block';
        if (solucionTextarea) solucionTextarea.setAttribute('required', 'required');
    } else {
        if (resolutionFields) resolutionFields.style.display = 'none';
        if (solucionTextarea) solucionTextarea.removeAttribute('required');
    }
}

if (estadoSelect) {
    estadoSelect.addEventListener('change', toggleResolutionFields);
    toggleResolutionFields();
}

/**
 * Validar y agregar archivos de resolución
 */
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

/**
 * Actualizar input y previsualizaciones de resolución
 */
function updateResolutionFileInputAndPreviews() {
    const dataTransfer = new DataTransfer();
    resolutionFiles.forEach(file => dataTransfer.items.add(file));
    if (resolutionFileInput) {
        resolutionFileInput.files = dataTransfer.files;
    }

    if (resolutionFileChosen) {
        resolutionFileChosen.textContent = resolutionFiles.length > 0 
            ? `${resolutionFiles.length} archivo(s) seleccionado(s):` 
            : '';
    }

    if (resolutionPreviewsContainer) {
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
}

/**
 * Eliminar archivo de resolución
 */
function removeResolutionFile(index) {
    resolutionFiles.splice(index, 1);
    updateResolutionFileInputAndPreviews();
}

if (resolutionFileInput) {
    resolutionFileInput.addEventListener('change', function() {
        validateAndAddResolutionFiles(this.files);
    });
}

// ===== SECCIÓN DE CHAT =====

const ticketId = window.TICKET_ID || 0;
let lastMessageId = 0;
let isMuted = false;
let ticketShowAudioContext = null;
let ticketShowAudioContextInitialized = false;
const chatContainer = document.getElementById('chat-messages-container');

// Inicializar AudioContext SOLO con gesto del usuario
document.addEventListener('click', function initShowAudioOnClick() {
    if (!ticketShowAudioContextInitialized) {
        try {
            ticketShowAudioContext = new (window.AudioContext || window.webkitAudioContext)();
            if (ticketShowAudioContext.state === 'suspended') {
                ticketShowAudioContext.resume().catch(e => console.warn('Could not resume AudioContext:', e));
            }
            ticketShowAudioContextInitialized = true;
        } catch (e) {
            console.warn('AudioContext not available:', e);
        }
    }
}, { once: false });

// Detectar último ID cargado al inicio
document.querySelectorAll('.chat-message').forEach(el => {
    const id = parseInt(el.getAttribute('data-msg-id'));
    if (id > lastMessageId) lastMessageId = id;
});

/**
 * Toggle mute/unmute
 */
function toggleMute() {
    isMuted = !isMuted;
    const btn = document.getElementById('sound-toggle-btn');
    if (btn) {
        btn.innerHTML = isMuted ? '🔇' : '🔊';
    }
}

/**
 * Reproducir sonido de notificación
 */
function playNotificationSound() {
    if (isMuted || !ticketShowAudioContext) return;
    try {
        if (ticketShowAudioContext.state === 'suspended') {
            ticketShowAudioContext.resume();
        }

        const osc1 = ticketShowAudioContext.createOscillator();
        const gain1 = ticketShowAudioContext.createGain();
        osc1.type = 'sine';
        osc1.frequency.setValueAtTime(800, ticketShowAudioContext.currentTime);
        gain1.gain.setValueAtTime(0.1, ticketShowAudioContext.currentTime);
        gain1.gain.exponentialRampToValueAtTime(0.001, ticketShowAudioContext.currentTime + 0.15);
        osc1.connect(gain1);
        gain1.connect(ticketShowAudioContext.destination);
        osc1.start();
        osc1.stop(ticketShowAudioContext.currentTime + 0.15);
        
        setTimeout(() => {
            const osc2 = ticketShowAudioContext.createOscillator();
            const gain2 = ticketShowAudioContext.createGain();
            osc2.type = 'sine';
            osc2.frequency.setValueAtTime(1000, ticketShowAudioContext.currentTime);
            gain2.gain.setValueAtTime(0.1, ticketShowAudioContext.currentTime);
            gain2.gain.exponentialRampToValueAtTime(0.001, ticketShowAudioContext.currentTime + 0.25);
            osc2.connect(gain2);
            gain2.connect(ticketShowAudioContext.destination);
            osc2.start();
            osc2.stop(ticketShowAudioContext.currentTime + 0.25);
        }, 80);
    } catch (e) {
        console.log('Error:', e);
    }
}

/**
 * Auto-scroll del chat
 */
function scrollToBottom() {
    if (chatContainer) {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }
}

scrollToBottom();

/**
 * Cancelar archivo de chat
 */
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

/**
 * Mostrar previsualización de imagen en chat
 */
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

/**
 * Inicializar manejo de archivos en chat
 */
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

/**
 * Escuchar pegado de imágenes desde clipboard
 */
document.addEventListener('paste', function(e) {
    const items = (e.clipboardData || e.originalEvent.clipboardData).items;
    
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
                feedback.style.zIndex = '9999';
                feedback.textContent = '📸 Imagen de resolución pegada';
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
                feedback.style.zIndex = '9999';
                feedback.textContent = '📸 Imagen de chat pegada';
                document.body.appendChild(feedback);
                setTimeout(() => feedback.remove(), 2500);
            }
            break;
        }
    }
});

/**
 * Enviar mensaje en chat
 */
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

    const baseUrl = window.BASE_URL || '';
    fetch(baseUrl + 'public/index.php?c=ticket&a=ajaxEnviarMensaje', {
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
            alert('Error: ' + (data.error || 'No se pudo enviar'));
        }
    })
    .catch(err => {
        input.disabled = false;
        console.error('Error:', err);
    });
}

/**
 * Refrescar mensajes del chat
 */
function refrescarMensajes(forceScroll = false) {
    const baseUrl = window.BASE_URL || '';
    fetch(baseUrl + `public/index.php?c=ticket&a=ajaxGetMensajes&ticket_id=${ticketId}&last_id=${lastMessageId}`)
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

                chatContainer.appendChild(bubble);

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
    .catch(err => console.error('Error:', err));
}

/**
 * Escapar HTML para prevenir XSS
 */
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
