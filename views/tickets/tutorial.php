<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div style="max-width: 1100px; margin: 2rem auto; padding: 0 1rem;">
    
    <!-- Hero Banner -->
    <div style="background: linear-gradient(135deg, var(--accent) 0%, #1e2a4a 100%); color: #ffffff; border-radius: 16px; padding: 3rem 2rem; margin-bottom: 2.5rem; text-align: center; box-shadow: var(--shadow-lg); position: relative; overflow: hidden; border-bottom: 4px solid var(--gold);">
        <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.03); border-radius: 50%; pointer-events: none;"></div>
        <div style="position: absolute; bottom: -30px; left: -30px; width: 150px; height: 150px; background: rgba(255,255,255,0.03); border-radius: 50%; pointer-events: none;"></div>
        
        <h1 style="color: #ffffff; font-size: 2.5rem; font-weight: 700; margin-bottom: 0.75rem; letter-spacing: -0.5px;">Centro de Ayuda y Guía de Uso</h1>
        <p style="color: rgba(255,255,255,0.85); font-size: 1.1rem; max-width: 700px; margin: 0 auto; line-height: 1.5;">
            Aprende a reportar problemas técnicos y darles seguimiento paso a paso. Conoce cómo funciona nuestro flujo de atención y comunicación directa.
        </p>
    </div>

    <!-- Navigation Tabs for Tutorial -->
    <div style="display: flex; gap: 1rem; margin-bottom: 2.5rem; border-bottom: 1px solid var(--border-glass); padding-bottom: 0.75rem; justify-content: center;">
        <button onclick="switchTab('reportar')" id="tab-btn-reportar" class="tab-btn active-tab" style="padding: 0.75rem 1.5rem; border: none; background: none; font-size: 1.05rem; font-weight: 600; cursor: pointer; color: var(--text-secondary); transition: all 0.2s; border-radius: 8px;">
            📝 1. Crear Ticket
        </button>
        <button onclick="switchTab('consultar')" id="tab-btn-consultar" class="tab-btn" style="padding: 0.75rem 1.5rem; border: none; background: none; font-size: 1.05rem; font-weight: 600; cursor: pointer; color: var(--text-secondary); transition: all 0.2s; border-radius: 8px;">
            🔍 2. Consultar & Chat
        </button>
    </div>

    <!-- Section: Reportar Ticket -->
    <div id="section-reportar" class="tutorial-section">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2.5rem; align-items: start;">
            
            <!-- Left: Guide Steps -->
            <div>
                <h2 style="font-size: 1.6rem; border: none; padding: 0; margin-bottom: 1.5rem; color: var(--accent); display: flex; align-items: center; gap: 0.5rem;">
                    <span>¿Cómo registrar un ticket para soporte?</span>
                </h2>
                
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <!-- Step 1 -->
                    <div style="display: flex; gap: 1rem; align-items: flex-start;">
                        <div style="background: var(--accent-light); color: var(--accent); font-weight: 700; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.1rem; border: 1px solid rgba(43, 58, 142, 0.15);">1</div>
                        <div>
                            <h3 style="font-size: 1.05rem; margin-bottom: 0.25rem;">Completa tus Datos</h3>
                            <p style="color: var(--text-secondary); font-size: 0.92rem; margin: 0;">
                                Ingresa tu nombre, empresa, correo, celular, área a la que perteneces y detalla el problema técnico que estás experimentando.
                            </p>
                        </div>
                    </div>
                    
                    <!-- Step 2 -->
                    <div style="display: flex; gap: 1rem; align-items: flex-start;">
                        <div style="background: var(--accent-light); color: var(--accent); font-weight: 700; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.1rem; border: 1px solid rgba(43, 58, 142, 0.15);">2</div>
                        <div>
                            <h3 style="font-size: 1.05rem; margin-bottom: 0.25rem;">Selecciona el Tipo de Solicitud</h3>
                            <p style="color: var(--text-secondary); font-size: 0.92rem; margin: 0;">
                                Escoge entre las opciones del menú. El sistema clasificará automáticamente la prioridad (Alta, Media o Baja) según la categoría para organizar la cola de atención.
                            </p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div style="display: flex; gap: 1rem; align-items: flex-start;">
                        <div style="background: var(--accent-light); color: var(--accent); font-weight: 700; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.1rem; border: 1px solid rgba(43, 58, 142, 0.15);">3</div>
                        <div>
                            <h3 style="font-size: 1.05rem; margin-bottom: 0.25rem;">Envía y Notifica</h3>
                            <p style="color: var(--text-secondary); font-size: 0.92rem; margin: 0;">
                                Al enviar el formulario, el sistema guardará el reporte y generará un <strong>Código Consecutivo único</strong> (ej: <code>EINSUR-2026-IT-005</code>). ¡Guárdalo para futuras consultas!
                            </p>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div style="display: flex; gap: 1rem; align-items: flex-start;">
                        <div style="background: var(--success-bg); color: var(--success); font-weight: 700; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.1rem; border: 1px solid rgba(13, 150, 104, 0.15);">⚡</div>
                        <div>
                            <h3 style="font-size: 1.05rem; margin-bottom: 0.25rem; color: var(--success);">Notificación Instantánea</h3>
                            <p style="color: var(--text-secondary); font-size: 0.92rem; margin: 0;">
                                Tras enviar el ticket, puedes pulsar el botón <strong>"Enviar por WhatsApp"</strong> en la pantalla de éxito. Esto enviará un mensaje directo al soporte de TI.
                            </p>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 2rem; padding: 1rem; background: var(--bg-primary); border-radius: 8px; border-left: 4px solid var(--gold); font-size: 0.88rem; color: var(--text-secondary);">
                    💡 <strong>Consejo:</strong> Asegúrate de que tu número celular tenga el formato de código de país correcto (ej: +52 para México) para que el enlace de WhatsApp se cree sin problemas.
                </div>
            </div>

            <!-- Right: Interactive Flow Preview -->
            <div class="card" style="padding: 1.5rem; margin: 0; box-shadow: var(--shadow-md); border-radius: 12px; background: #ffffff;">
                <h3 style="font-size: 1.1rem; margin-bottom: 1rem; color: var(--text-primary); border-bottom: 1px solid rgba(0,0,0,0.06); padding-bottom: 0.5rem; display: flex; align-items: center; gap: 0.4rem;">
                    <span>Visualización del Proceso de Registro</span>
                </h3>

                <!-- Mock Success Notification Alert -->
                <div class="alert alert-success" style="display: block; margin-bottom: 1.5rem; padding: 0.85rem; border-radius: 8px; border-color: rgba(16, 185, 129, 0.2);">
                    <div style="display: flex; gap: 0.5rem; align-items: flex-start;">
                        <span style="font-size: 1.2rem;">✅</span>
                        <div>
                            <strong style="display: block; font-size: 0.95rem;">¡Ticket Creado con Éxito!</strong>
                            <span style="font-size: 0.85rem;">El ticket EINSUR-2026-IT-105 se ha registrado con éxito.</span>
                        </div>
                    </div>
                    <div style="margin-top: 0.75rem; padding-top: 0.6rem; border-top: 1px solid rgba(16, 185, 129, 0.15); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;">
                        <span style="font-size: 0.78rem; color: var(--success); font-weight: 500;">🔔 Notificar por WhatsApp:</span>
                        <div style="background: #25d366; color: #ffffff; padding: 0.35rem 0.75rem; font-size: 0.8rem; display: inline-flex; align-items: center; gap: 0.3rem; border-radius: 6px; font-weight: 600; cursor: pointer; box-shadow: 0 1px 3px rgba(37, 211, 102, 0.2);">
                            <span>💬 Enviar WhatsApp</span>
                        </div>
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <div style="border: 1px solid rgba(0,0,0,0.06); border-radius: 8px; padding: 0.9rem; background: rgba(0,0,0,0.01);">
                        <span style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; color: var(--text-muted); display: block;">Área asignada automáticamente</span>
                        <p style="font-size: 0.88rem; font-weight: 500; color: var(--text-primary); margin-top: 0.15rem; display: flex; align-items: center; gap: 0.3rem;">
                            <span>🏢 Sistemas y TI</span>
                            <span style="background: var(--info-bg); color: var(--info); font-size: 0.7rem; padding: 0.1rem 0.3rem; border-radius: 4px; font-weight: 600;">COLA DE ESPERA</span>
                        </p>
                    </div>

                    <div style="border: 1px solid rgba(0,0,0,0.06); border-radius: 8px; padding: 0.9rem; background: rgba(0,0,0,0.01);">
                        <span style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; color: var(--text-muted); display: block;">¿Qué sucede al guardar?</span>
                        <ul style="padding-left: 1.2rem; margin: 0.3rem 0 0 0; font-size: 0.82rem; color: var(--text-secondary); line-height: 1.4;">
                            <li style="margin-bottom: 0.25rem;">El sistema envía alertas por email a los técnicos.</li>
                            <li style="margin-bottom: 0.25rem;">El ticket entra en la cola de asignación de soporte.</li>
                            <li>La campana de notificaciones de los trabajadores suena al instante.</li>
                        </ul>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 1.5rem;">
                    <a href="index.php?c=ticket&a=create" class="btn btn-primary" style="width: 100%; font-size: 0.9rem; padding: 0.6rem;">Ir al Formulario de Registro</a>
                </div>
            </div>

        </div>
    </div>

    <!-- Section: Consultar Ticket -->
    <div id="section-consultar" class="tutorial-section" style="display: none;">
        
        <!-- Steps overview -->
        <div style="margin-bottom: 3rem;">
            <h2 style="font-size: 1.6rem; border: none; padding: 0; margin-bottom: 1rem; color: var(--accent);">¿Cómo dar seguimiento a tu ticket?</h2>
            <p style="color: var(--text-secondary); max-width: 800px; margin-bottom: 1.5rem;">
                Puedes verificar el avance de tu reporte en tiempo real ingresando tu código consecutivo en la pestaña "Consultar Ticket". Esto te dará acceso al panel de estado y al chat directo con el técnico de soporte asignado.
            </p>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
                <div class="card" style="padding: 1.25rem; margin: 0; background: #ffffff; border-radius: 10px; border-left: 3px solid var(--accent);">
                    <strong style="display: block; font-size: 0.95rem; margin-bottom: 0.25rem; color: var(--accent);">1. Buscar con Consecutivo</strong>
                    <span style="font-size: 0.85rem; color: var(--text-secondary);">Coloca el código como <code>EINSUR-2026-IT-105</code> para cargar los detalles del ticket de inmediato.</span>
                </div>
                <div class="card" style="padding: 1.25rem; margin: 0; background: #ffffff; border-radius: 10px; border-left: 3px solid var(--warning);">
                    <strong style="display: block; font-size: 0.95rem; margin-bottom: 0.25rem; color: var(--warning);">2. Ver Estado de Cola</strong>
                    <span style="font-size: 0.85rem; color: var(--text-secondary);">El sistema te indicará si tu ticket ya fue asignado, su prioridad y en qué fase se encuentra.</span>
                </div>
                <div class="card" style="padding: 1.25rem; margin: 0; background: #ffffff; border-radius: 10px; border-left: 3px solid var(--success);">
                    <strong style="display: block; font-size: 0.95rem; margin-bottom: 0.25rem; color: var(--success);">3. Chat con el Soporte</strong>
                    <span style="font-size: 0.85rem; color: var(--text-secondary);">Chatea directamente con el técnico a cargo, envía notas adicionales e incluso recibe alertas sonoras.</span>
                </div>
            </div>
        </div>

        <!-- Dynamic Simulators Grid -->
        <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 2.5rem; align-items: start;">
            
            <!-- Dynamic State Simulator (Left) -->
            <div class="card" style="padding: 1.5rem; margin: 0; box-shadow: var(--shadow-md); border-radius: 12px; background: #ffffff; border: 1px solid rgba(0,0,0,0.06);">
                <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem; color: var(--text-primary);">Simulador: Estados del Ticket</h3>
                <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 1.25rem;">Haz clic en cada estado de la barra para ver cómo se actualiza la interfaz y qué notificaciones ocurren en cada paso.</p>
                
                <!-- State Selector Control Bar -->
                <div style="display: flex; background: rgba(0,0,0,0.03); border: 1px solid rgba(0,0,0,0.05); padding: 0.35rem; border-radius: 8px; margin-bottom: 1.5rem; justify-content: space-between; gap: 0.25rem;">
                    <button onclick="setSimState('abierto')" id="btn-sim-abierto" class="sim-state-btn sim-state-active" style="flex: 1; padding: 0.45rem 0.25rem; border: none; border-radius: 6px; font-size: 0.78rem; font-weight: 600; cursor: pointer; transition: all 0.2s;">Abierto</button>
                    <button onclick="setSimState('proceso')" id="btn-sim-proceso" class="sim-state-btn" style="flex: 1; padding: 0.45rem 0.25rem; border: none; border-radius: 6px; font-size: 0.78rem; font-weight: 600; cursor: pointer; transition: all 0.2s;">En Proceso</button>
                    <button onclick="setSimState('fisico')" id="btn-sim-fisico" class="sim-state-btn" style="flex: 1; padding: 0.45rem 0.25rem; border: none; border-radius: 6px; font-size: 0.78rem; font-weight: 600; cursor: pointer; transition: all 0.2s;">Soporte Físico</button>
                    <button onclick="setSimState('resuelto')" id="btn-sim-resuelto" class="sim-state-btn" style="flex: 1; padding: 0.45rem 0.25rem; border: none; border-radius: 6px; font-size: 0.78rem; font-weight: 600; cursor: pointer; transition: all 0.2s;">Resuelto</button>
                </div>

                <!-- Simulation Ticket Display Screen -->
                <div style="border: 1px solid rgba(0,0,0,0.06); border-radius: 10px; padding: 1.25rem; background: #ffffff; position: relative;">
                    
                    <!-- Sim Header -->
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 0.75rem; margin-bottom: 1rem;">
                        <div>
                            <span style="font-family: monospace; font-weight: 700; color: var(--accent); font-size: 0.95rem;">EINSUR-2026-IT-105</span>
                            <small style="color: var(--text-muted); display: block; font-size: 0.72rem; margin-top: 0.1rem;">Creado: Hace 10 min</small>
                        </div>
                        <span id="sim-badge" class="badge badge-abierto" style="font-size: 0.72rem; padding: 0.25rem 0.6rem;">ABIERTO</span>
                    </div>

                    <!-- Sim Info Grid -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 1rem; font-size: 0.8rem;">
                        <div>
                            <span style="color: var(--text-muted); display: block; font-size: 0.7rem; text-transform: uppercase; font-weight: 600;">Asignado A</span>
                            <span id="sim-tech" style="font-weight: 500;">⏳ Sin asignar (En Cola)</span>
                        </div>
                        <div>
                            <span style="color: var(--text-muted); display: block; font-size: 0.7rem; text-transform: uppercase; font-weight: 600;">Prioridad</span>
                            <span id="sim-priority" class="badge badge-media" style="font-size: 0.65rem; padding: 0.1rem 0.4rem; text-transform: uppercase;">Media</span>
                        </div>
                    </div>

                    <!-- Sim Problem Description -->
                    <div style="margin-bottom: 1rem;">
                        <span style="color: var(--text-muted); display: block; font-size: 0.7rem; text-transform: uppercase; font-weight: 600; margin-bottom: 0.25rem;">Problema Reportado</span>
                        <div style="background: rgba(0,0,0,0.015); border: 1px solid rgba(0,0,0,0.03); border-radius: 6px; padding: 0.6rem; font-size: 0.8rem; line-height: 1.4; color: var(--text-secondary);">
                            "La impresora de Contabilidad no responde cuando mando archivos PDF. Aparece un error de conexión."
                        </div>
                    </div>

                    <!-- Sim Solution Box (Only visible in 'resuelto' state) -->
                    <div id="sim-solution-card" style="display: none; background: rgba(16, 185, 129, 0.02); border: 1.5px solid var(--success); padding: 0.9rem; border-radius: 8px; margin-top: 1rem; animation: slideIn 0.3s ease;">
                        <div style="display: flex; align-items: center; gap: 0.3rem; color: var(--success); margin-bottom: 0.4rem;">
                            <span style="font-size: 1rem;">✔</span>
                            <strong style="font-size: 0.82rem;">Solución Aplicada</strong>
                        </div>
                        <p style="margin: 0; font-size: 0.8rem; line-height: 1.4; color: var(--text-primary);">
                            "Se reconfiguró la dirección IP en el servidor de impresión y se realizó limpieza de cola de trabajos atorados. Impresión de prueba satisfactoria."
                        </p>
                    </div>

                    <!-- Sim Explanation Text box -->
                    <div id="sim-explanation" style="margin-top: 1.25rem; padding: 0.75rem; background: var(--accent-light); border-radius: 8px; border-left: 3px solid var(--accent); font-size: 0.78rem; line-height: 1.4; color: var(--text-primary); transition: all 0.2s;">
                        <strong>Estado Inicial:</strong> El ticket está en la cola general de soporte. Aún no se ha asignado a ningún técnico en específico. Se le ha enviado un correo de alerta a todo el equipo de soporte.
                    </div>
                </div>
            </div>

            <!-- Interactive Chat Simulator (Right) -->
            <div class="card" style="padding: 0; margin: 0; box-shadow: var(--shadow-md); border-radius: 12px; background: #ffffff; border: 1px solid rgba(0,0,0,0.08); overflow: hidden; display: flex; flex-direction: column; height: 460px;">
                
                <!-- Chat Sim Header -->
                <div style="background: var(--primary); color: #ffffff; padding: 0.75rem 1rem; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid rgba(0,0,0,0.05);">
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <div style="position: relative; font-size: 1.1rem;">
                            💬
                            <span style="position: absolute; bottom: 0; right: 0; width: 6px; height: 6px; background-color: var(--success); border-radius: 50%; border: 1px solid var(--primary);"></span>
                        </div>
                        <div>
                            <h4 style="margin: 0; font-size: 0.85rem; font-weight: 600; color: #ffffff;">Chat de Soporte (Simulado)</h4>
                            <span style="font-size: 0.68rem; color: rgba(255,255,255,0.75); display: block;">Simula una conversación con el técnico</span>
                        </div>
                    </div>
                    <span style="font-size: 0.8rem;" title="Sonido Activo">🔊</span>
                </div>

                <!-- Chat Sim Container -->
                <div id="sim-chat-container" style="flex: 1; padding: 1rem; overflow-y: auto; background: #f8fafc; display: flex; flex-direction: column; gap: 0.6rem; max-height: 300px;">
                    <!-- Init Bot message -->
                    <div class="sim-msg msg-received">
                        <div class="msg-meta">Ing. Carlos (Soporte Técnico)</div>
                        <div class="msg-text">¡Hola! Ya estoy revisando tu ticket de la impresora. ¿Has verificado si la luz de red en la parte trasera del equipo está encendida en verde?</div>
                        <div class="msg-time">Justo ahora</div>
                    </div>
                </div>

                <!-- Chat Sim Typing Indicator -->
                <div id="sim-chat-typing" style="display: none; padding: 0.4rem 1rem; font-size: 0.75rem; color: var(--text-muted); background: #f8fafc; font-style: italic; align-items: center; gap: 0.3rem;">
                    <span>👨‍💻 El técnico está escribiendo</span>
                    <span class="typing-dot">.</span><span class="typing-dot">.</span><span class="typing-dot">.</span>
                </div>

                <!-- Chat Sim Sugested Replies -->
                <div style="padding: 0.5rem; background: #ffffff; border-top: 1px solid rgba(0,0,0,0.04); display: flex; gap: 0.4rem; overflow-x: auto; flex-shrink: 0;">
                    <button onclick="sendSimReply('Sí, está encendida en verde.')" class="sim-reply-sugg" style="flex-shrink: 0; padding: 0.3rem 0.6rem; border: 1px solid var(--accent); color: var(--accent); background: var(--accent-light); border-radius: 12px; font-size: 0.75rem; font-weight: 500; cursor: pointer; transition: all 0.2s;">
                        🟢 Sí, está en verde.
                    </button>
                    <button onclick="sendSimReply('No, está apagada o parpadeando en rojo.')" class="sim-reply-sugg" style="flex-shrink: 0; padding: 0.3rem 0.6rem; border: 1px solid var(--accent); color: var(--accent); background: var(--accent-light); border-radius: 12px; font-size: 0.75rem; font-weight: 500; cursor: pointer; transition: all 0.2s;">
                        🔴 Está apagada o parpadea.
                    </button>
                    <button onclick="sendSimReply('¿Tardará mucho? Tengo impresiones urgentes.')" class="sim-reply-sugg" style="flex-shrink: 0; padding: 0.3rem 0.6rem; border: 1px solid var(--accent); color: var(--accent); background: var(--accent-light); border-radius: 12px; font-size: 0.75rem; font-weight: 500; cursor: pointer; transition: all 0.2s;">
                        ⏳ ¿Tardará mucho?
                    </button>
                </div>

                <!-- Chat Sim Input Box -->
                <div style="padding: 0.5rem 0.75rem; background: #ffffff; border-top: 1px solid rgba(0,0,0,0.06);">
                    <form onsubmit="submitCustomSimMessage(event)" style="display: flex; gap: 0.4rem; margin: 0;">
                        <input type="text" id="sim-chat-input" placeholder="Escribe un mensaje de prueba..." autocomplete="off" 
                               style="flex: 1; border: 1px solid rgba(0,0,0,0.15); border-radius: 6px; padding: 0.45rem 0.6rem; font-size: 0.85rem; outline: none;">
                        <button type="submit" class="btn btn-primary" style="padding: 0.45rem 0.75rem; border-radius: 6px; font-size: 0.85rem;">
                            <span>Enviar</span>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Estilos Dedicados de la Guía -->
<style>
    .tab-btn {
        border-bottom: 2px solid transparent !important;
        border-radius: 8px 8px 0 0 !important;
    }
    .tab-btn:hover {
        background: rgba(0,0,0,0.03) !important;
        color: var(--accent) !important;
    }
    .active-tab {
        border-bottom: 2px solid var(--accent) !important;
        color: var(--accent) !important;
        background: rgba(43, 58, 142, 0.05) !important;
    }

    /* Simulador de Estados - Controles */
    .sim-state-btn {
        background: transparent;
        color: var(--text-secondary);
        border: 1px solid transparent;
    }
    .sim-state-btn:hover {
        background: rgba(0,0,0,0.02);
    }
    .sim-state-active {
        background: #ffffff !important;
        color: var(--accent) !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(0,0,0,0.04) !important;
    }

    /* Estructura del Chat Simulado */
    .sim-msg {
        max-width: 85%;
        padding: 0.45rem 0.75rem;
        border-radius: 10px;
        font-size: 0.82rem;
        line-height: 1.35;
        word-wrap: break-word;
        box-shadow: 0 1px 2px rgba(0,0,0,0.03);
    }
    .msg-sent {
        align-self: flex-end;
        background-color: var(--accent);
        color: #ffffff;
        border-bottom-right-radius: 2px;
    }
    .msg-sent .msg-meta {
        color: rgba(255, 255, 255, 0.75);
        font-weight: 600;
        font-size: 0.68rem;
        margin-bottom: 0.15rem;
    }
    .msg-sent .msg-time {
        text-align: right;
        font-size: 0.62rem;
        color: rgba(255, 255, 255, 0.8);
        margin-top: 0.2rem;
    }

    .msg-received {
        align-self: flex-start;
        background-color: #ffffff;
        color: var(--text-primary);
        border: 1px solid rgba(0,0,0,0.06);
        border-bottom-left-radius: 2px;
    }
    .msg-received .msg-meta {
        color: var(--accent);
        font-weight: 600;
        font-size: 0.68rem;
        margin-bottom: 0.15rem;
    }
    .msg-received .msg-time {
        text-align: right;
        font-size: 0.62rem;
        color: var(--text-muted);
        margin-top: 0.2rem;
    }

    .sim-reply-sugg:hover {
        background: var(--accent) !important;
        color: #ffffff !important;
        transform: scale(1.02);
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateY(5px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Typing Dots Animation */
    .typing-dot {
        animation: blink 1.4s infinite both;
        font-weight: bold;
    }
    .typing-dot:nth-child(2) { animation-delay: .2s; }
    .typing-dot:nth-child(3) { animation-delay: .4s; }
    @keyframes blink {
        0% { opacity: .2; }
        20% { opacity: 1; }
        100% { opacity: .2; }
    }
</style>

<!-- Lógica del Tutorial en JavaScript -->
<script>
    // 1. Cambio de Pestañas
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

    // 2. Simulador de Estados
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

    // 3. Simulador de Chat
    const chatContainer = document.getElementById('sim-chat-container');
    const typingIndicator = document.getElementById('sim-chat-typing');
    const chatInput = document.getElementById('sim-chat-input');
    
    function playSimNotificationSound() {
        try {
            const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            
            // First beep
            const osc1 = audioCtx.createOscillator();
            const gain1 = audioCtx.createGain();
            osc1.type = 'sine';
            osc1.frequency.setValueAtTime(820, audioCtx.currentTime);
            gain1.gain.setValueAtTime(0.08, audioCtx.currentTime);
            gain1.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.12);
            osc1.connect(gain1); gain1.connect(audioCtx.destination);
            osc1.start(); osc1.stop(audioCtx.currentTime + 0.12);
            
            // Second beep
            setTimeout(() => {
                const osc2 = audioCtx.createOscillator();
                const gain2 = audioCtx.createGain();
                osc2.type = 'sine';
                osc2.frequency.setValueAtTime(1020, audioCtx.currentTime);
                gain2.gain.setValueAtTime(0.08, audioCtx.currentTime);
                gain2.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.22);
                osc2.connect(gain2); gain2.connect(audioCtx.destination);
                osc2.start(); osc2.stop(audioCtx.currentTime + 0.22);
            }, 75);
        } catch (e) {
            console.log('Audio Context no soportado o bloqueado.', e);
        }
    }

    function scrollChatBottom() {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    function sendSimReply(text) {
        // Create user message
        const bubble = document.createElement('div');
        bubble.className = 'sim-msg msg-sent';
        bubble.innerHTML = `
            <div class="msg-meta">Tú (Invitado)</div>
            <div class="msg-text">${escaparHtml(text)}</div>
            <div class="msg-time">Ahora mismo</div>
        `;
        chatContainer.appendChild(bubble);
        scrollChatBottom();

        // Disable options
        toggleChatControls(true);

        // Start simulated response from tech
        setTimeout(() => {
            typingIndicator.style.display = 'flex';
            scrollChatBottom();
            
            setTimeout(() => {
                typingIndicator.style.display = 'none';
                
                // Tech Response Logic based on input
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

    function toggleChatControls(disable) {
        document.querySelectorAll('.sim-reply-sugg').forEach(btn => btn.disabled = disable);
        chatInput.disabled = disable;
        document.querySelector('#sim-chat-input + button').disabled = disable;
    }

    function submitCustomSimMessage(e) {
        e.preventDefault();
        const text = chatInput.value.trim();
        if (!text) return;
        
        chatInput.value = '';
        sendSimReply(text);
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
</script>
