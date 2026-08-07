/**
 * Sistema de Tutorial Interactivo
 * Ubicación: Página de guía de uso y capacitación
 * Funciones: Cambio de pestañas, simulador de estados, chat de demostración
 */

/**
 * Cambiar entre pestañas del tutorial
 */
function switchTab(tabId) {
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active-tab'));
    document.querySelectorAll('.tutorial-section').forEach(sec => sec.style.display = 'none');
    
    if (tabId === 'reportar') {
        document.getElementById('tab-btn-reportar').classList.add('active-tab');
        document.getElementById('section-reportar').style.display = 'block';
    } else {
        document.getElementById('tab-btn-consultar').classList.add('active-tab');
        document.getElementById('section-consultar').style.display = 'block';
    }
}

/**
 * Simulador de Estados de Ticket
 */
function setSimState(state) {
    document.querySelectorAll('.sim-state-btn').forEach(btn => btn.classList.remove('sim-state-active'));
    
    const badge = document.getElementById('sim-badge');
    const tech = document.getElementById('sim-tech');
    const priority = document.getElementById('sim-priority');
    const solCard = document.getElementById('sim-solution-card');
    const explanation = document.getElementById('sim-explanation');
    
    // Reset classes
    badge.className = 'badge';
    solCard.style.display = 'none';
    
    if (state === 'abierto') {
        document.getElementById('btn-sim-abierto').classList.add('sim-state-active');
        badge.textContent = 'ABIERTO';
        badge.classList.add('badge-abierto');
        tech.innerHTML = '⏳ Sin asignar (En Cola)';
        priority.innerHTML = 'Media';
        priority.className = 'badge badge-media';
        explanation.innerHTML = '<strong>Estado Abierto:</strong> El ticket está en la cola general de soporte. Aún no se ha asignado a ningún técnico en específico. Se le ha enviado un correo de alerta a todo el equipo de soporte.';
    } 
    else if (state === 'proceso') {
        document.getElementById('btn-sim-proceso').classList.add('sim-state-active');
        badge.textContent = 'EN PROCESO';
        badge.classList.add('badge-proceso');
        tech.innerHTML = '👨‍💻 Ing. Carlos G.';
        priority.innerHTML = 'Media';
        priority.className = 'badge badge-media';
        explanation.innerHTML = '<strong>Estado En Proceso:</strong> El técnico Ing. Carlos G. ha tomado el reporte de la cola general y está trabajando activamente en su diagnóstico. <em>Nota: Si tu ticket estuvo en espera debido a otros reportes adelante de ti en la cola, habrás recibido un mensaje automático por WhatsApp en el instante preciso en que tu ticket pasó a primer lugar e inició su proceso.</em>';
    } 
    else if (state === 'fisico') {
        document.getElementById('btn-sim-fisico').classList.add('sim-state-active');
        badge.textContent = 'SOPORTE FÍSICO';
        badge.classList.add('badge-fisico');
        tech.innerHTML = '👨‍💻 Ing. Carlos G.';
        priority.innerHTML = 'Media';
        priority.className = 'badge badge-media';
        explanation.innerHTML = '<strong>Estado Soporte Físico:</strong> El técnico requiere acudir directamente a tu estación de trabajo o equipo físico para realizar pruebas físicas, reconexión de cables o reparaciones de hardware.';
    } 
    else if (state === 'resuelto') {
        document.getElementById('btn-sim-resuelto').classList.add('sim-state-active');
        badge.textContent = 'RESUELTO';
        badge.classList.add('badge-resuelto');
        tech.innerHTML = '👨‍💻 Ing. Carlos G.';
        priority.innerHTML = 'Media';
        priority.className = 'badge badge-media';
        solCard.style.display = 'block';
        explanation.innerHTML = '<strong>Estado Resuelto:</strong> El reporte ha sido completado con éxito. Se te enviará de manera automática una notificación final por WhatsApp y por correo con el resumen de la solución. Desde tu consulta, podrás visualizar el recuadro verde con la explicación técnica de la solución.';
    }
}

/**
 * Variables globales del simulador de chat
 */
const chatContainer = document.getElementById('sim-chat-container');
const typingIndicator = document.getElementById('sim-chat-typing');
const chatInput = document.getElementById('sim-chat-input');
let tutorialAudioContext = null;
let tutorialAudioContextInitialized = false;

// Inicializar AudioContext SOLO con gesto del usuario
document.addEventListener('click', function initTutorialAudioOnClick() {
    if (!tutorialAudioContextInitialized) {
        try {
            tutorialAudioContext = new (window.AudioContext || window.webkitAudioContext)();
            if (tutorialAudioContext.state === 'suspended') {
                tutorialAudioContext.resume().catch(e => console.warn('Could not resume AudioContext:', e));
            }
            tutorialAudioContextInitialized = true;
        } catch (e) {
            console.warn('AudioContext not available:', e);
        }
    }
}, { once: false });

/**
 * Reproducir sonido de notificación en simulador
 */
function playSimNotificationSound() {
    if (!tutorialAudioContext) return;
    
    try {
        if (tutorialAudioContext.state === 'suspended') {
            tutorialAudioContext.resume();
        }

        // Primer beep
        const osc1 = tutorialAudioContext.createOscillator();
        const gain1 = tutorialAudioContext.createGain();
        osc1.type = 'sine';
        osc1.frequency.setValueAtTime(820, tutorialAudioContext.currentTime);
        gain1.gain.setValueAtTime(0.08, tutorialAudioContext.currentTime);
        gain1.gain.exponentialRampToValueAtTime(0.001, tutorialAudioContext.currentTime + 0.12);
        osc1.connect(gain1);
        gain1.connect(tutorialAudioContext.destination);
        osc1.start();
        osc1.stop(tutorialAudioContext.currentTime + 0.12);
        
        // Segundo beep
        setTimeout(() => {
            const osc2 = tutorialAudioContext.createOscillator();
            const gain2 = tutorialAudioContext.createGain();
            osc2.type = 'sine';
            osc2.frequency.setValueAtTime(1020, tutorialAudioContext.currentTime);
            gain2.gain.setValueAtTime(0.08, tutorialAudioContext.currentTime);
            gain2.gain.exponentialRampToValueAtTime(0.001, tutorialAudioContext.currentTime + 0.22);
            osc2.connect(gain2);
            gain2.connect(tutorialAudioContext.destination);
            osc2.start();
            osc2.stop(tutorialAudioContext.currentTime + 0.22);
        }, 75);
    } catch (e) {
        console.log('Audio Context no soportado:', e);
    }
}

/**
 * Auto-scroll del chat al final
 */
function scrollChatBottom() {
    if (chatContainer) {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }
}

/**
 * Enviar respuesta simulada en el chat de demostración
 */
function sendSimReply(text) {
    // Crear mensaje del usuario
    const bubble = document.createElement('div');
    bubble.className = 'sim-msg msg-sent';
    bubble.innerHTML = `
        <div class="msg-meta">Tú (Invitado)</div>
        <div class="msg-text">${escaparHtml(text)}</div>
        <div class="msg-time">Ahora mismo</div>
    `;
    chatContainer.appendChild(bubble);
    scrollChatBottom();

    // Deshabilitar controles
    toggleChatControls(true);

    // Simular respuesta del técnico
    setTimeout(() => {
        typingIndicator.style.display = 'flex';
        scrollChatBottom();
        
        setTimeout(() => {
            typingIndicator.style.display = 'none';
            
            // Lógica de respuesta basada en entrada
            let replyText = "Entendido, gracias por el dato. Continuo revisándolo y te aviso por este medio.";
            if (text.includes('verde')) {
                replyText = "Excelente, eso significa que hay energía y enlace físico de red. Intentaré mandar un ping de red y restaurar el spooler de impresión de forma remota.";
            } else if (text.includes('apagada')) {
                replyText = "Si está apagada o parpadea en rojo, hay un problema físico de cable o puerto. Acudiré en un momento a tu módulo a revisar el cable ethernet.";
            } else if (text.includes('Tardará mucho')) {
                replyText = "No debe tomar más de 10 minutos. Estoy reiniciando el servicio de spool de impresión ahora. Si gustas, te aviso en cuanto quede listo.";
            }

            const techBubble = document.createElement('div');
            techBubble.className = 'sim-msg msg-received';
            techBubble.innerHTML = `
                <div class="msg-meta">Ing. Carlos (Soporte Técnico)</div>
                <div class="msg-text">${escaparHtml(replyText)}</div>
                <div class="msg-time">Justo ahora</div>
            `;
            chatContainer.appendChild(techBubble);
            playSimNotificationSound();
            scrollChatBottom();
            
            toggleChatControls(false);
        }, 1500);

    }, 500);
}

/**
 * Habilitar/Deshabilitar controles del chat simulado
 */
function toggleChatControls(disable) {
    document.querySelectorAll('.sim-reply-sugg').forEach(btn => btn.disabled = disable);
    if (chatInput) chatInput.disabled = disable;
    const submitBtn = document.querySelector('#sim-chat-input + button');
    if (submitBtn) submitBtn.disabled = disable;
}

/**
 * Enviar mensaje personalizado en el chat simulado
 */
function submitCustomSimMessage(e) {
    e.preventDefault();
    const text = chatInput.value.trim();
    if (!text) return;
    
    chatInput.value = '';
    sendSimReply(text);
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
