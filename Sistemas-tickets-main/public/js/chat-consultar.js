/**
 * Sistema de Chat - Consultar Detalles de Ticket
 * Ubicación: Página de consulta de ticket por solicitante
 * Funciones: Envío de mensajes, polling, notificaciones, carga de archivos
 */

// Variables globales del chat
const ticketId = window.TICKET_ID || 0; // Se inyecta desde PHP
let lastMessageId = 0;
let isMuted = false;
let chatAudioContext = null;
let chatAudioContextInitialized = false;
const chatContainer = document.getElementById('chat-messages-container');

// Inicializar AudioContext SOLO con gesto del usuario
document.addEventListener('click', function initChatAudioOnClick() {
    if (!chatAudioContextInitialized) {
        try {
            chatAudioContext = new (window.AudioContext || window.webkitAudioContext)();
            if (chatAudioContext.state === 'suspended') {
                chatAudioContext.resume().catch(e => console.warn('Could not resume AudioContext:', e));
            }
            chatAudioContextInitialized = true;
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
 * Toggle mute/unmute de notificaciones
 */
function toggleMute() {
    isMuted = !isMuted;
    const btn = document.getElementById('sound-toggle-btn');
    if (btn) {
        btn.innerHTML = isMuted ? '🔇' : '🔊';
        btn.title = isMuted ? 'Notificaciones silenciadas' : 'Notificaciones activas';
    }
}

/**
 * Reproducir tono de notificación con Web Audio API
 */
function playNotificationSound() {
    if (isMuted || !chatAudioContext) return;
    try {
        if (chatAudioContext.state === 'suspended') {
            chatAudioContext.resume();
        }

        // Primer tono
        const osc1 = chatAudioContext.createOscillator();
        const gain1 = chatAudioContext.createGain();
        osc1.type = 'sine';
        osc1.frequency.setValueAtTime(800, chatAudioContext.currentTime);
        gain1.gain.setValueAtTime(0.1, chatAudioContext.currentTime);
        gain1.gain.exponentialRampToValueAtTime(0.001, chatAudioContext.currentTime + 0.15);
        osc1.connect(gain1);
        gain1.connect(chatAudioContext.destination);
        osc1.start();
        osc1.stop(chatAudioContext.currentTime + 0.15);
        
        // Segundo tono
        setTimeout(() => {
            const osc2 = chatAudioContext.createOscillator();
            const gain2 = chatAudioContext.createGain();
            osc2.type = 'sine';
            osc2.frequency.setValueAtTime(1000, chatAudioContext.currentTime);
            gain2.gain.setValueAtTime(0.1, chatAudioContext.currentTime);
            gain2.gain.exponentialRampToValueAtTime(0.001, chatAudioContext.currentTime + 0.25);
            osc2.connect(gain2);
            gain2.connect(chatAudioContext.destination);
            osc2.start();
            osc2.stop(chatAudioContext.currentTime + 0.25);
        }, 80);
    } catch (e) {
        console.log('Error al reproducir audio:', e);
    }
}

/**
 * Auto-scroll del chat al final
 */
function scrollToBottom() {
    if (chatContainer) {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }
}

/**
 * Cancelar archivo seleccionado en chat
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
    const fileInput = document.getElementById('chat-file-input');
    if (!fileInput) return;
    
    for (let index in items) {
        const item = items[index];
        if (item.kind === 'file' && item.type.indexOf('image/') !== -1) {
            const file = item.getAsFile();
            const fileExtension = file.type.split('/')[1] || 'png';
            const pastedFile = new File([file], "portapapeles_chat_" + Date.now() + "." + fileExtension, { type: file.type });
            
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(pastedFile);
            fileInput.files = dataTransfer.files;
            fileInput.dispatchEvent(new Event('change'));
            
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
            feedback.style.fontSize = '0.85rem';
            feedback.style.fontWeight = '500';
            feedback.textContent = '📸 Imagen pegada al chat';
            document.body.appendChild(feedback);
            setTimeout(() => feedback.remove(), 2500);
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
                if (msg.remitente === 'soporte') {
                    mustPlaySound = true;
                }

                const isMe = (msg.remitente === 'solicitante');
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

// Auto-scroll inicial
scrollToBottom();

// Polling cada 5 segundos
setInterval(() => refrescarMensajes(false), 5000);
