<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="tutorial-main-container">
    
    <!-- Hero Banner -->
    <div class="tutorial-hero">
        <h1>Centro de Ayuda y Guía de Uso</h1>
        <p>
            Aprende a reportar problemas técnicos y darles seguimiento paso a paso. Conoce cómo funciona nuestro flujo de atención y comunicación directa.
        </p>
    </div>

    <!-- Navigation Tabs for Tutorial -->
    <div class="tutorial-nav-tabs">
        <button onclick="switchTab('reportar')" id="tab-btn-reportar" class="tab-btn active-tab">
            📝 1. Crear Ticket
        </button>
        <button onclick="switchTab('consultar')" id="tab-btn-consultar" class="tab-btn">
            🔍 2. Consultar & Chat
        </button>
    </div>

    <!-- Section: Reportar Ticket -->
    <div id="section-reportar" class="tutorial-section">
        <div class="tutorial-section-grid">
            
            <!-- Left: Guide Steps -->
            <div>
                <h2>¿Cómo registrar un ticket para soporte?</h2>
                
                <div class="tutorial-steps">
                    <!-- Step 1 -->
                    <div class="tutorial-step">
                        <div class="tutorial-step-number">1</div>
                        <div>
                            <h3>Completa tus Datos</h3>
                            <p>
                                Ingresa tu nombre, empresa, correo, celular, área a la que perteneces y detalla el problema técnico que estás experimentando.
                            </p>
                        </div>
                    </div>
                    
                    <!-- Step 2 -->
                    <div class="tutorial-step">
                        <div class="tutorial-step-number">2</div>
                        <div>
                            <h3>Selecciona el Tipo de Solicitud</h3>
                            <p>
                                Escoge entre las opciones del menú. El sistema clasificará automáticamente la prioridad (Alta, Media o Baja) según la categoría para organizar la cola de atención.
                            </p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="tutorial-step">
                        <div class="tutorial-step-number">3</div>
                        <div>
                            <h3>Envía y Notifica</h3>
                            <p>
                                Al enviar el formulario, el sistema guardará el reporte y generará un <strong>Código Consecutivo único</strong> (ej: <code>EINSUR-2026-IT-005</code>). ¡Guárdalo para futuras consultas!
                            </p>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="tutorial-step">
                        <div class="tutorial-step-number success">⚡</div>
                        <div>
                            <h3 class="success">Notificación Instantánea</h3>
                            <p>
                                Tras enviar el ticket, puedes pulsar el botón <strong>"Enviar por WhatsApp"</strong> en la pantalla de éxito. Esto enviará un mensaje directo al soporte de TI.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="tutorial-tip-box">
                    💡 <strong>Consejo:</strong> Asegúrate de que tu número celular tenga el formato de código de país correcto (ej: +52 para México) para que el enlace de WhatsApp se cree sin problemas.
                </div>
            </div>

            <!-- Right: Interactive Flow Preview -->
            <div class="card tutorial-card">
                <h3>Visualización del Proceso de Registro</h3>

                <!-- Mock Success Notification Alert -->
                <div class="alert alert-success">
                    <div class="alert-success-header">
                        <span class="alert-success-icon">✅</span>
                        <div>
                            <strong class="alert-success-title">¡Ticket Creado con Éxito!</strong>
                            <span class="alert-success-text">El ticket EINSUR-2026-IT-105 se ha registrado con éxito.</span>
                        </div>
                    </div>
                    <div class="alert-success-footer">
                        <span class="alert-success-label">🔔 Notificar por WhatsApp:</span>
                        <div class="tutorial-whatsapp-button">
                            <span>💬 Enviar WhatsApp</span>
                        </div>
                    </div>
                </div>

                <div class="tutorial-content-grid">
                    <div class="tutorial-status-info">
                        <span class="tutorial-status-info-label">Área asignada automáticamente</span>
                        <p class="tutorial-status-info-value">
                            <span>🏢 Sistemas y TI</span>
                            <span class="tutorial-status-badge">COLA DE ESPERA</span>
                        </p>
                    </div>

                    <div class="tutorial-status-info">
                        <span class="tutorial-status-info-label">¿Qué sucede al guardar?</span>
                        <ul class="tutorial-status-list">
                            <li>El sistema envía alertas por email a los técnicos.</li>
                            <li>El ticket entra en la cola de asignación de soporte.</li>
                            <li>La campana de notificaciones de los trabajadores suena al instante.</li>
                        </ul>
                    </div>
                </div>

                <div class="tutorial-section-center">
                    <a href="index.php?c=ticket&a=create" class="btn btn-primary tutorial-button-link">Ir al Formulario de Registro</a>
                </div>
            </div>

        </div>
    </div>

    <!-- Section: Consultar Ticket -->
    <div id="section-consultar" class="tutorial-section tutorial-hidden">
        
        <!-- Steps overview -->
        <div class="tutorial-overview-container">
            <div class="tutorial-overview-text">
                <h2>¿Cómo dar seguimiento a tu ticket?</h2>
                <p>
                    Puedes verificar el avance de tu reporte en tiempo real ingresando tu código consecutivo en la pestaña "Consultar Ticket". Esto te dará acceso al panel de estado y al chat directo con el técnico de soporte asignado.
                </p>
                
                <div class="tutorial-overview-grid">
                    <div class="card tutorial-overview-card tutorial-overview-card-accent">
                        <strong class="accent">1. Buscar con Consecutivo</strong>
                        <span>Coloca el código como <code>EINSUR-2026-IT-105</code> para cargar los detalles del ticket de inmediato.</span>
                    </div>
                    <div class="card tutorial-overview-card tutorial-overview-card-warning">
                        <strong class="warning">2. Ver Estado de Cola</strong>
                        <span>El sistema te indicará si tu ticket ya fue asignado, su prioridad y en qué fase se encuentra.</span>
                    </div>
                    <div class="card tutorial-overview-card tutorial-overview-card-success">
                        <strong class="success">3. Chat con el Soporte</strong>
                        <span>Chatea directamente con el técnico a cargo, envía notas adicionales e incluso recibe alertas sonoras.</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dynamic Simulators Grid -->
        <div class="tutorial-simulator-grid">
            
            <!-- Dynamic State Simulator (Left) -->
            <div class="card tutorial-simulator-left">
                <h3>Simulador: Estados del Ticket</h3>
                <p>Haz clic en cada estado de la barra para ver cómo se actualiza la interfaz y qué notificaciones ocurren en cada paso.</p>
                
                <!-- State Selector Control Bar -->
                <div class="sim-state-bar">
                    <button onclick="setSimState('abierto')" id="btn-sim-abierto" class="sim-state-btn sim-state-active">Abierto</button>
                    <button onclick="setSimState('proceso')" id="btn-sim-proceso" class="sim-state-btn">En Proceso</button>
                    <button onclick="setSimState('fisico')" id="btn-sim-fisico" class="sim-state-btn">Soporte Físico</button>
                    <button onclick="setSimState('resuelto')" id="btn-sim-resuelto" class="sim-state-btn">Resuelto</button>
                </div>

                <!-- Simulation Ticket Display Screen -->
                <div class="sim-ticket-display">
                    
                    <!-- Sim Header -->
                    <div class="sim-ticket-header">
                        <div>
                            <span class="sim-ticket-id">EINSUR-2026-IT-105</span>
                            <small class="sim-ticket-created">Creado: Hace 10 min</small>
                        </div>
                        <span id="sim-badge" class="badge badge-abierto">ABIERTO</span>
                    </div>

                    <!-- Sim Info Grid -->
                    <div class="sim-info-grid">
                        <div>
                            <span class="sim-info-label">Asignado A</span>
                            <span id="sim-tech">⏳ Sin asignar (En Cola)</span>
                        </div>
                        <div>
                            <span class="sim-info-label">Prioridad</span>
                            <span id="sim-priority" class="badge badge-media">Media</span>
                        </div>
                    </div>

                    <!-- Sim Problem Description -->
                    <div class="sim-problem-section">
                        <span class="sim-info-label">Problema Reportado</span>
                        <div class="sim-problem-desc">
                            "La impresora de Contabilidad no responde cuando mando archivos PDF. Aparece un error de conexión."
                        </div>
                    </div>

                    <!-- Sim Solution Box (Only visible in 'resuelto' state) -->
                    <div id="sim-solution-card" class="sim-solution-card">
                        <div class="sim-solution-header">
                            <span>✔</span>
                            <strong>Solución Aplicada</strong>
                        </div>
                        <p class="sim-solution-text">
                            "Se reconfiguró la dirección IP en el servidor de impresión y se realizó limpieza de cola de trabajos atorados. Impresión de prueba satisfactoria."
                        </p>
                    </div>

                    <!-- Sim Explanation Text box -->
                    <div id="sim-explanation" class="sim-explanation">
                        <strong>Estado Inicial:</strong> El ticket está en la cola general de soporte. Aún no se ha asignado a ningún técnico en específico. Se le ha enviado un correo de alerta a todo el equipo de soporte.
                    </div>
                </div>
            </div>

            <!-- Interactive Chat Simulator (Right) -->
            <div class="card tutorial-chat-panel">
                
                <!-- Chat Sim Header -->
                <div class="tutorial-chat-header">
                    <div class="tutorial-chat-info">
                        <div class="tutorial-chat-avatar">
                            💬
                            <span class="tutorial-chat-avatar-status"></span>
                        </div>
                        <div>
                            <h4>Chat de Soporte (Simulado)</h4>
                            <span class="tutorial-chat-info-subtitle">Simula una conversación con el técnico</span>
                        </div>
                    </div>
                    <span title="Sonido Activo">🔊</span>
                </div>

                <!-- Chat Sim Container -->
                <div id="sim-chat-container" class="tutorial-chat-messages">
                    <!-- Init Bot message -->
                    <div class="sim-msg msg-received">
                        <div class="msg-meta">Ing. Carlos (Soporte Técnico)</div>
                        <div>¡Hola! Ya estoy revisando tu ticket de la impresora. ¿Has verificado si la luz de red en la parte trasera del equipo está encendida en verde?</div>
                        <div class="msg-time">Justo ahora</div>
                    </div>
                </div>

                <!-- Chat Sim Typing Indicator -->
                <div id="sim-chat-typing" class="tutorial-chat-typing">
                    <span>👨‍💻 El técnico está escribiendo</span>
                    <span class="typing-dot">.</span><span class="typing-dot">.</span><span class="typing-dot">.</span>
                </div>

                <!-- Chat Sim Sugested Replies -->
                <div class="tutorial-chat-suggestions">
                    <button onclick="sendSimReply('Sí, está encendida en verde.')" class="sim-reply-sugg">
                        🟢 Sí, está en verde.
                    </button>
                    <button onclick="sendSimReply('No, está apagada o parpadeando en rojo.')" class="sim-reply-sugg">
                        🔴 Está apagada o parpadea.
                    </button>
                    <button onclick="sendSimReply('¿Tardará mucho? Tengo impresiones urgentes.')" class="sim-reply-sugg">
                        ⏳ ¿Tardará mucho?
                    </button>
                </div>

                <!-- Chat Sim Input Box -->
                <div class="tutorial-chat-input-box">
                    <form onsubmit="submitCustomSimMessage(event)" class="tutorial-chat-input-form">
                        <input type="text" id="sim-chat-input" placeholder="Escribe un mensaje de prueba..." autocomplete="off">
                        <button type="submit" class="btn btn-primary">
                            <span>Enviar</span>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
window.BASE_URL = '<?= BASE_URL ?>';
</script>
<script src="<?= BASE_URL ?>public/js/tutorial.js?v=<?php echo time(); ?>"></script>
