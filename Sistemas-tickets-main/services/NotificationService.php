<?php

class NotificationService {
    
    // Configuración para envío AUTOMÁTICO de WhatsApp en segundo plano (Opcional - Llena esto para probar en vivo)
    // Para usar CallMeBot (100% Gratis): Registra tu número en https://www.callmebot.com/es/enviar-mensajes-de-whatsapp-gratis/
    const CALLMEBOT_API_KEY = ""; // Inserta tu API Key de CallMeBot aquí
    const CALLMEBOT_PHONE = "";   // Inserta tu número celular registrado con CallMeBot aquí (Ej: +5219991234567)
    
    // Correo de administración de Sistemas
    const ADMIN_EMAIL = "sistemas@einsursupply.com";

    // URL base del sistema en producción (para incluir en correos)
    const SITE_URL = "https://tickets.einsursupply.com/";

    // CONFIGURACIÓN SMTP (PHPMailer)
    const SMTP_HOST = "mail.einsursupply.com";            // Servidor SMTP (Ej: smtp.gmail.com, mail.einsurglobal.com)
    const SMTP_PORT = 465;                          // Puerto (587 para TLS, 465 para SSL)
    const SMTP_USER = "sistemas@einsursupply.com";         // Tu correo del servidor SMTP
    const SMTP_PASS = "FFuNUTSS@itk";                           // Tu contraseña (o contraseña de aplicación si usas Gmail/Outlook)
    const SMTP_FROM_EMAIL = "sistemas@einsursupply.com";   // Correo desde el que se envía
    const SMTP_FROM_NAME = "Einsur Global Soporte";  // Nombre del remitente
    const SMTP_SECURE = "ssl";                      // Cifrado: 'tls' (puerto 587), 'ssl' (puerto 465)

    /**
     * Envía notificaciones cuando se crea un nuevo ticket.
     */
    public static function notifyTicketCreated($ticket) {
        // Obtener todos los correos de los trabajadores registrados
        require_once __DIR__ . '/../models/Usuario.php';
        $usuarioModel = new Usuario();
        $usuarios = $usuarioModel->getAll();
        
        $recipients = [self::ADMIN_EMAIL];
        foreach ($usuarios as $u) {
            if (!empty($u['correo'])) {
                $recipients[] = $u['correo'];
            }
        }
        $recipients = array_unique($recipients);

        $subject = "Nuevo Ticket Registrado: " . $ticket['consecutivo'];
        
        $message = "
        <html>
        <head>
            <title>Nuevo Ticket Creado</title>
            <style>
                body { font-family: sans-serif; color: #1e2a4a; line-height: 1.6; }
                .container { padding: 20px; border: 1px solid #e2e6ed; border-radius: 8px; max-width: 600px; margin: 20px auto; background-color: #ffffff; }
                .header { background-color: #2b3a8e; color: #ffffff; padding: 15px; border-radius: 6px 6px 0 0; text-align: center; }
                .content { padding: 20px; }
                .footer { font-size: 0.8rem; color: #8c95a8; text-align: center; margin-top: 20px; border-top: 1px solid #e2e6ed; padding-top: 10px; }
                .table { width: 100%; border-collapse: collapse; margin-top: 15px; }
                .table th, .table td { padding: 10px; text-align: left; border-bottom: 1px solid #e2e6ed; }
                .table th { color: #5a6580; font-weight: 600; width: 35%; }
                .badge { padding: 3px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: bold; text-transform: uppercase; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Nuevo Reporte de Soporte</h2>
                </div>
                <div class='content'>
                    <p>Se ha registrado un nuevo ticket de soporte en la plataforma de <strong>Einsur Global</strong>.</p>
                    <table class='table'>
                        <tr>
                            <th>Consecutivo:</th>
                            <td style='font-family: monospace; font-weight: bold; color: #2b3a8e;'>{$ticket['consecutivo']}</td>
                        </tr>
                        <tr>
                            <th>Solicitante:</th>
                            <td>" . htmlspecialchars($ticket['nombre_solicitante'] ?? '') . " ({$ticket['correo_solicitante']})</td>
                        </tr>
                        " . (!empty($ticket['empresa']) ? "
                        <tr>
                            <th>Empresa:</th>
                            <td>" . htmlspecialchars($ticket['empresa']) . "</td>
                        </tr>" : "") . "
                        <tr>
                            <th>Celular:</th>
                            <td>" . htmlspecialchars($ticket['telefono_solicitante'] ?? 'No provisto') . "</td>
                        </tr>
                        <tr>
                            <th>Área:</th>
                            <td>{$ticket['area']}</td>
                        </tr>
                        <tr>
                            <th>Tipo Solicitud:</th>
                            <td>{$ticket['tipo_solicitud']}</td>
                        </tr>
                        <tr>
                            <th>Prioridad:</th>
                            <td><span class='badge'>{$ticket['prioridad']}</span></td>
                        </tr>
                        <tr>
                            <th>Descripción:</th>
                            <td>" . nl2br(htmlspecialchars($ticket['descripcion_soporte'])) . "</td>
                        </tr>
                    </table>
                    <p style='margin-top: 20px;'>Puedes gestionar este ticket ingresando al panel administrativo.</p>
                </div>
                <div class='footer'>
                    &copy; " . date('Y') . " Einsur Global. Todos los derechos reservados.
                </div>
            </div>
        </body>
        </html>
        ";
        
        // Enviar correo a todos los destinatarios (administradores y trabajadores registrados)
        foreach ($recipients as $to) {
            self::sendEmail($to, $subject, $message);
        }
        
        // 2. Notificación AUTOMÁTICA de WhatsApp para el equipo administrativo/Sistemas
        $waAdminMsg = "⚠️ *Einsur Global - Nuevo Ticket* ⚠️\n\n";
        $waAdminMsg .= "• *Ticket:* {$ticket['consecutivo']}\n";
        if (!empty($ticket['empresa'])) {
            $waAdminMsg .= "• *Empresa:* {$ticket['empresa']}\n";
        }
        $waAdminMsg .= "• *Área:* {$ticket['area']}\n";
        $waAdminMsg .= "• *Prioridad:* {$ticket['prioridad']}\n";
        $waAdminMsg .= "• *Solicitante:* " . ($ticket['nombre_solicitante'] ?? '') . " ({$ticket['correo_solicitante']})\n";
        $waAdminMsg .= "• *Celular:* " . ($ticket['telefono_solicitante'] ?? 'No provisto') . "\n";
        $waAdminMsg .= "• *Detalles:* " . substr($ticket['descripcion_soporte'], 0, 150) . (strlen($ticket['descripcion_soporte']) > 150 ? '...' : '');
        
        self::sendAutomaticWhatsApp(self::CALLMEBOT_PHONE, $waAdminMsg, "Administración de Sistemas");
    }
    
    /**
     * Envía notificaciones al solicitante/cliente cuando se le asigna un trabajador a su ticket.
     */
    public static function notifyTicketAssigned($ticket, $trabajador) {
        $to = $ticket['correo_solicitante'];
        $subject = "Tu Ticket " . $ticket['consecutivo'] . " está siendo atendido";

        // Obtener la cola de tickets del trabajador
        require_once __DIR__ . '/../models/Ticket.php';
        $ticketModel = new Ticket();
        $activeTickets = $ticketModel->getActiveTicketsByWorker($trabajador['id']);
        
        $turn = 1;
        $ticketsBefore = 0;
        foreach ($activeTickets as $index => $t) {
            if ($t['id'] == $ticket['id']) {
                $turn = $index + 1;
                break;
            }
        }
        $ticketsBefore = $turn - 1;

        $colaHtml = "";
        $colaWa = "";

        if ($ticketsBefore > 0) {
            $colaHtml = "
            <div style='background-color: #fffbeb; border: 1px solid #fef3c7; border-radius: 6px; padding: 15px; margin: 15px 0;'>
                <p style='margin: 0; color: #b45309; font-weight: 500;'>
                    ⚠️ Actualmente hay <strong>{$ticketsBefore} ticket(s) pendiente(s)</strong> en la cola de soporte antes de atender tu solicitud. 
                    Te encuentras en el <strong>Turno #{$turn}</strong> de espera.
                </p>
            </div>";
            $colaWa = "\n\n⚠️ *Nota de Espera:* Hay {$ticketsBefore} ticket(s) pendiente(s) en la cola antes del tuyo (Estás en el *Turno #{$turn}* de espera).";
        } else {
            $colaHtml = "
            <div style='background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 6px; padding: 15px; margin: 15px 0;'>
                <p style='margin: 0; color: #15803d; font-weight: 500;'>
                    ✅ El equipo de soporte técnico se encuentra listo y comenzará a atender tu reporte de inmediato.
                </p>
            </div>";
            $colaWa = "\n\n✅ El equipo de soporte se encuentra listo y comenzará a atender tu reporte de inmediato.";
        }
        
        $message = "
        <html>
        <head>
            <title>Ticket en Proceso</title>
            <style>
                body { font-family: sans-serif; color: #1e2a4a; line-height: 1.6; }
                .container { padding: 20px; border: 1px solid #e2e6ed; border-radius: 8px; max-width: 600px; margin: 20px auto; background-color: #ffffff; }
                .header { background-color: #d4a017; color: #ffffff; padding: 15px; border-radius: 6px 6px 0 0; text-align: center; }
                .content { padding: 20px; }
                .footer { font-size: 0.8rem; color: #8c95a8; text-align: center; margin-top: 20px; border-top: 1px solid #e2e6ed; padding-top: 10px; }
                .card-trabajador { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 15px; margin: 15px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>¡Tu solicitud ya está siendo atendida!</h2>
                </div>
                <div class='content'>
                    <p>Hola,</p>
                    <p>Te informamos que tu ticket de soporte <strong>{$ticket['consecutivo']}</strong> ha sido asignado para su atención.</p>
                    
                    <div class='card-trabajador'>
                        <h4 style='margin-top: 0; color: #2b3a8e; margin-bottom: 5px;'>Soporte Técnico Asignado:</h4>
                        <p style='margin: 5px 0;'><strong>Área:</strong> Área de Sistemas (TI)</p>
                    </div>

                    {$colaHtml}
                    
                    <p>El estado del ticket ha cambiado a: <strong>" . htmlspecialchars($ticket['estado']) . "</strong>.</p>
                    <p>Se pondrán en contacto contigo pronto al correo <strong>{$ticket['correo_solicitante']}</strong> o al número celular provisto: <strong>" . htmlspecialchars($ticket['telefono_solicitante'] ?? 'No provisto') . "</strong>.</p>
                    <div style='text-align: center; margin-top: 20px;'>
                        <a href='" . self::getChatUrl($ticket) . "' style='display: inline-block; background: #2b3a8e; color: #ffffff; padding: 12px 28px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.95rem;'>💬 Ver mi ticket y chat</a>
                    </div>
                </div>
                <div class='footer'>
                    &copy; " . date('Y') . " Einsur Global. Todos los derechos reservados.
                </div>
            </div>
        </body>
        </html>
        ";
        
        // 1. Enviar correo al cliente
        self::sendEmail($to, $subject, $message);
        
        // 2. Notificación AUTOMÁTICA de WhatsApp al solicitante
        if (!empty($ticket['telefono_solicitante'])) {
            $waClientMsg = "🛠️ *Einsur Global - Soporte Técnico* 🛠️\n\n";
            $waClientMsg .= "Hola! Te informamos que tu ticket *{$ticket['consecutivo']}* ya está siendo atendido por el *Área de Sistemas*.\n\n";
            $waClientMsg .= "• *Estado:* " . htmlspecialchars($ticket['estado']) . "";
            $waClientMsg .= $colaWa . "\n\n";
            $waClientMsg .= "El equipo de soporte se pondrá en contacto pronto. ¡Gracias!";
            
            self::sendAutomaticWhatsApp($ticket['telefono_solicitante'], $waClientMsg, $ticket['correo_solicitante']);
        }
    }
    
    /**
     * Envía notificaciones al solicitante/cliente cuando llega su turno en la cola.
     */
    public static function notifyTicketTurnArrived($ticket) {
        $to = $ticket['correo_solicitante'];
        $subject = "¡Tu turno ha llegado! Estamos trabajando en tu Ticket " . $ticket['consecutivo'];

        $message = "
        <html>
        <head>
            <title>Turno de Atención Confirmado</title>
            <style>
                body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #1e2a4a; line-height: 1.6; background-color: #f4f6fc; margin: 0; padding: 0; }
                .container { padding: 30px; border: 1px solid #e2e6ed; border-radius: 12px; max-width: 600px; margin: 40px auto; background-color: #ffffff; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
                .header { background-color: #1e3a8a; color: #ffffff; padding: 25px; border-radius: 10px 10px 0 0; text-align: center; }
                .header h2 { margin: 0; font-size: 1.5rem; font-weight: 600; letter-spacing: 0.5px; }
                .content { padding: 25px; }
                .status-badge { display: inline-block; background-color: #dbeafe; color: #1e40af; padding: 6px 12px; border-radius: 20px; font-weight: 600; font-size: 0.85rem; margin-top: 10px; }
                .details-box { background-color: #f8fafc; border-left: 4px solid #1e3a8a; border-radius: 0 8px 8px 0; padding: 15px; margin: 20px 0; }
                .details-box p { margin: 5px 0; font-size: 0.95rem; }
                .footer { font-size: 0.8rem; color: #8c95a8; text-align: center; margin-top: 30px; border-top: 1px solid #e2e6ed; padding-top: 15px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>¡Tu turno ha llegado!</h2>
                </div>
                <div class='content'>
                    <p>Hola <strong>" . htmlspecialchars($ticket['nombre_solicitante'] ?? 'Usuario') . "</strong>,</p>
                    <p>Te informamos que los tickets pendientes delante de tu solicitud han sido completados. Tu ticket está ahora en el <strong>primer turno de atención</strong>.</p>
                    
                    <p>Nuestro equipo de soporte técnico de <strong>Einsur Global</strong> ya se encuentra trabajando activamente en tu caso:</p>
                    
                    <div class='details-box'>
                        <p><strong>Consecutivo:</strong> <span style='font-family: monospace; font-weight: bold; color: #1e3a8a;'>{$ticket['consecutivo']}</span></p>
                        <p><strong>Tipo de Solicitud:</strong> " . htmlspecialchars($ticket['tipo_solicitud']) . "</p>
                        <p><strong>Área:</strong> " . htmlspecialchars($ticket['area']) . "</p>
                        <p><strong>Estado Actual:</strong> <span class='status-badge'>{$ticket['estado']}</span></p>
                    </div>

                    <p>Nos pondremos en contacto contigo a la brevedad si requerimos información adicional. Agradecemos enormemente tu paciencia.</p>
                    <div style='text-align: center; margin-top: 20px;'>
                        <a href='" . self::getChatUrl($ticket) . "' style='display: inline-block; background: #1e3a8a; color: #ffffff; padding: 12px 28px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.95rem;'>💬 Ir al chat de mi ticket</a>
                    </div>
                </div>
                <div class='footer'>
                    &copy; " . date('Y') . " Einsur Global. Todos los derechos reservados.
                </div>
            </div>
        </body>
        </html>
        ";

        // 1. Enviar correo al cliente
        self::sendEmail($to, $subject, $message);

        // 2. Notificación AUTOMÁTICA de WhatsApp al solicitante
        if (!empty($ticket['telefono_solicitante'])) {
            $waClientMsg = "🛠️ *Einsur Global - Turno de Atención* 🛠️\n\n";
            $waClientMsg .= "¡Hola, *" . ($ticket['nombre_solicitante'] ?? 'Usuario') . "*! Te informamos que tu turno ha llegado y nuestro equipo ya se encuentra trabajando activamente en tu ticket *{$ticket['consecutivo']}*.\n\n";
            $waClientMsg .= "• *Solicitud:* " . htmlspecialchars($ticket['tipo_solicitud']) . "\n";
            $waClientMsg .= "• *Estado:* " . htmlspecialchars($ticket['estado']) . "\n\n";
            $waClientMsg .= "Nos pondremos en contacto contigo pronto. ¡Gracias por tu paciencia!";

            self::sendAutomaticWhatsApp($ticket['telefono_solicitante'], $waClientMsg, $ticket['correo_solicitante']);
        }
    }

    /**
     * Envía notificaciones al solicitante/cliente cuando se resuelve su ticket.
     */
    public static function notifyTicketResolved($ticket) {
        $to = $ticket['correo_solicitante'];
        $subject = "Tu Ticket " . $ticket['consecutivo'] . " ha sido Resuelto";
        
        $message = "
        <html>
        <head>
            <title>Ticket Resuelto</title>
            <style>
                body { font-family: sans-serif; color: #1e2a4a; line-height: 1.6; }
                .container { padding: 20px; border: 1px solid #e2e6ed; border-radius: 8px; max-width: 600px; margin: 20px auto; background-color: #ffffff; }
                .header { background-color: #10b981; color: #ffffff; padding: 15px; border-radius: 6px 6px 0 0; text-align: center; }
                .content { padding: 20px; }
                .footer { font-size: 0.8rem; color: #8c95a8; text-align: center; margin-top: 20px; border-top: 1px solid #e2e6ed; padding-top: 10px; }
                .card-solucion { background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 6px; padding: 15px; margin: 15px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>¡Tu reporte ha sido resuelto con éxito!</h2>
                </div>
                <div class='content'>
                    <p>Hola,</p>
                    <p>Te informamos que tu ticket de soporte <strong>{$ticket['consecutivo']}</strong> ha sido completado y cerrado por nuestro equipo de TI.</p>
                    
                    <div class='card-solucion'>
                        <h4 style='margin-top: 0; color: #15803d;'>Solución Aplicada:</h4>
                        <p style='margin: 5px 0;'>" . nl2br(htmlspecialchars($ticket['descripcion_solucion'] ?? 'Atendido con éxito')) . "</p>
                        <p style='margin: 10px 0 0 0; font-size: 0.85rem; color: #5a6580;'><strong>Atendido por:</strong> Área de Sistemas</p>
                    </div>
                    
                    <p>Cualquier duda o comentario, puedes responder a este correo o ingresar directamente al chat de tu ticket.</p>
                    <div style='text-align: center; margin-top: 20px;'>
                        <a href='" . self::getChatUrl($ticket) . "' style='display: inline-block; background: #10b981; color: #ffffff; padding: 12px 28px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.95rem;'>✅ Ver resolución y chat</a>
                    </div>
                </div>
                <div class='footer'>
                    &copy; " . date('Y') . " Einsur Global. Todos los derechos reservados.
                </div>
            </div>
        </body>
        </html>
        ";
        
        // 1. Enviar correo al cliente
        self::sendEmail($to, $subject, $message);
        
        // 2. Notificación AUTOMÁTICA de WhatsApp al solicitante
        if (!empty($ticket['telefono_solicitante'])) {
            $waClientMsg = "✅ *Einsur Global - Ticket Resuelto* ✅\n\n";
            $waClientMsg .= "Hola! Te informamos que tu ticket *{$ticket['consecutivo']}* ha sido resuelto con éxito.\n\n";
            $waClientMsg .= "• *Detalles de Solución:* " . ($ticket['descripcion_solucion'] ?? 'Atendido con éxito') . "\n";
            $waClientMsg .= "• *Atendido por:* Área de Sistemas\n";
            $waClientMsg .= "\nCualquier duda o comentario, puedes responder por esta vía. ¡Gracias!";
            
            self::sendAutomaticWhatsApp($ticket['telefono_solicitante'], $waClientMsg, $ticket['correo_solicitante']);
        }
    }

    /**
     * Envía notificaciones al solicitante/cliente cuando se reabre su ticket.
     */
    public static function notifyTicketReopened($ticket) {
        $to = $ticket['correo_solicitante'];
        $subject = "Tu Ticket " . $ticket['consecutivo'] . " ha sido Reabierto";
        
        $message = "
        <html>
        <head>
            <title>Ticket Reabierto</title>
            <style>
                body { font-family: sans-serif; color: #1e2a4a; line-height: 1.6; }
                .container { padding: 20px; border: 1px solid #e2e6ed; border-radius: 8px; max-width: 600px; margin: 20px auto; background-color: #ffffff; }
                .header { background-color: #f59e0b; color: #ffffff; padding: 15px; border-radius: 6px 6px 0 0; text-align: center; }
                .content { padding: 20px; }
                .footer { font-size: 0.8rem; color: #8c95a8; text-align: center; margin-top: 20px; border-top: 1px solid #e2e6ed; padding-top: 10px; }
                .card-reapertura { background-color: #fffbeb; border: 1px solid #fef3c7; border-radius: 6px; padding: 15px; margin: 15px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>¡Tu ticket ha sido reabierto!</h2>
                </div>
                <div class='content'>
                    <p>Hola,</p>
                    <p>Te informamos que tu ticket de soporte <strong>{$ticket['consecutivo']}</strong> ha sido reabierto por nuestro equipo de TI para continuar con su atención y dar seguimiento al problema reportado.</p>
                    
                    <div class='card-reapertura'>
                        <h4 style='margin-top: 0; color: #b45309; margin-bottom: 5px;'>Estado de Atención:</h4>
                        <p style='margin: 5px 0;'><strong>Estado actual:</strong> Reabierto</p>
                        <p style='margin: 5px 0;'><strong>Atendido por:</strong> Área de Sistemas</p>
                    </div>
                    
                    <p>El equipo de soporte técnico se pondrá en contacto contigo pronto. Puedes responder directamente a este correo o acceder al chat de tu ticket.</p>
                    <div style='text-align: center; margin-top: 20px;'>
                        <a href='" . self::getChatUrl($ticket) . "' style='display: inline-block; background: #f59e0b; color: #ffffff; padding: 12px 28px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.95rem;'>💬 Ir al chat de mi ticket</a>
                    </div>
                </div>
                <div class='footer'>
                    &copy; " . date('Y') . " Einsur Global. Todos los derechos reservados.
                </div>
            </div>
        </body>
        </html>
        ";
        
        // 1. Enviar correo al cliente
        self::sendEmail($to, $subject, $message);
        
        // 2. Notificación AUTOMÁTICA de WhatsApp al solicitante
        if (!empty($ticket['telefono_solicitante'])) {
            $waClientMsg = "⚠️ *Einsur Global - Ticket Reabierto* ⚠️\n\n";
            $waClientMsg .= "Hola! Te informamos que tu ticket *{$ticket['consecutivo']}* ha sido reabierto por el *Área de Sistemas*.\n\n";
            $waClientMsg .= "• *Estado:* Reabierto\n";
            $waClientMsg .= "• *Atendido por:* Área de Sistemas\n\n";
            $waClientMsg .= "El equipo de soporte técnico le dará seguimiento prioritario. ¡Gracias!";
            
            self::sendAutomaticWhatsApp($ticket['telefono_solicitante'], $waClientMsg, $ticket['correo_solicitante']);
        }
    }
    
    /**
     * Intenta enviar un mensaje de WhatsApp en segundo plano de forma silenciosa y lo registra en bitácora.
     */
    private static function sendAutomaticWhatsApp($phone, $message, $recipientLabel) {
        $status = "Dispatched via CallMeBot API";
        
        // Si hay API Key de CallMeBot, intentamos el envío real en background
        if (!empty(self::CALLMEBOT_API_KEY) && !empty($phone)) {
            // Limpiar teléfono de caracteres especiales
            $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
            
            // CallMeBot espera que el teléfono tenga el prefijo internacional sin "+" ni espacios
            $url = "https://api.callmebot.com/whatsapp.php?phone=" . urlencode($cleanPhone) . "&text=" . urlencode($message) . "&apikey=" . urlencode(self::CALLMEBOT_API_KEY);
            
            // Llamada HTTP en segundo plano no bloqueante usando cURL
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 3); // Timeout rápido para no alentar el sistema
            curl_exec($ch);
            
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            $status = "Dispatched via CallMeBot API (HTTP Code: $httpCode)";
        }
        
    }
    
    /**
     * Registra un correo en el archivo de log para validación en local
     */
    private static function logEmail($to, $subject, $headers, $message) {
        // Logging removed as per user request
    }
    
    /**
     * Envía un correo electrónico utilizando PHPMailer (SMTP) con respaldo a la función mail() de PHP.
     */
    public static function sendEmail($to, $subject, $messageHtml) {
        $autoloadPath = __DIR__ . '/../vendor/autoload.php';
        if (file_exists($autoloadPath)) {
            require_once $autoloadPath;
        }

        if (class_exists(\PHPMailer\PHPMailer\PHPMailer::class) && !empty(self::SMTP_PASS)) {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            try {
                // Configuración del servidor SMTP
                $mail->isSMTP();
                $mail->Host       = self::SMTP_HOST;
                $mail->SMTPAuth   = true;
                $mail->Username   = self::SMTP_USER;
                $mail->Password   = self::SMTP_PASS;
                $mail->SMTPSecure = self::SMTP_SECURE === 'ssl' ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS : \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = self::SMTP_PORT;
                $mail->CharSet    = 'UTF-8';

                // Ignorar errores de certificado local
                $mail->SMTPOptions = array(
                    'ssl' => array(
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true
                    )
                );

                // Remitente y Destinatario
                $mail->setFrom(self::SMTP_FROM_EMAIL, self::SMTP_FROM_NAME);
                $mail->addAddress($to);

                // Contenido
                $mail->isHTML(true);
                $mail->Subject = $subject;
                $mail->Body    = $messageHtml;

                $mail->send();
                self::logEmail($to, $subject, "PHPMailer SMTP", $messageHtml);
                return true;
            } catch (Exception $e) {
                // Si falla SMTP, registrar error y hacer fallback a mail() tradicional
                self::logEmail($to, $subject, "PHPMailer Error: " . $mail->ErrorInfo . " (FALLBACK)", $messageHtml);
            }
        }

        // Fallback a mail() de PHP
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=utf-8\r\n";
        $headers .= "From: " . self::SMTP_FROM_EMAIL . "\r\n";
        
        $result = @mail($to, $subject, $messageHtml, $headers);
        self::logEmail($to, $subject, $headers, $messageHtml);
        return $result;
    }

    /**
     * Genera un enlace Click-to-Chat de WhatsApp para abrir de forma manual si se requiere.
     */
    public static function getWhatsAppLink($phone, $ticket) {
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        
        if (($ticket['estado'] ?? '') === 'Resuelto') {
            $message = "✅ *Einsur Global - Ticket Resuelto* ✅\n\n";
            $message .= "Hola, tu ticket *{$ticket['consecutivo']}* ha sido resuelto con éxito:\n\n";
            $message .= "• *Estado:* Resuelto\n";
            $message .= "• *Área:* {$ticket['area']}\n";
            $message .= "• *Solicitud:* {$ticket['tipo_solicitud']}\n";
            $message .= "• *Atendido por:* Área de Sistemas\n";
            $message .= "• *Solución:* " . ($ticket['descripcion_solucion'] ?? 'Atendido con éxito') . "\n\n";
            $message .= "¡Gracias por tu paciencia!";
        } else {
            $message = "⚠️ *Einsur Global - Soporte Técnico* ⚠️\n\n";
            if (($ticket['estado'] ?? '') === 'Reabierto') {
                $message .= "Hola, tu ticket *{$ticket['consecutivo']}* ha sido reabierto por el Área de Sistemas:\n\n";
            } else {
                $message .= "Hola, tu ticket *{$ticket['consecutivo']}* ya se encuentra registrado:\n\n";
            }
            $message .= "• *Estado:* {$ticket['estado']}\n";
            $message .= "• *Área:* {$ticket['area']}\n";
            $message .= "• *Solicitud:* {$ticket['tipo_solicitud']}\n";
            
            if (!empty($ticket['trabajador_id'])) {
                $message .= "• *Atendido por:* Área de Sistemas\n";
                
                // Cola de espera en base al trabajador asignado
                require_once __DIR__ . '/../models/Ticket.php';
                $ticketModel = new Ticket();
                $activeTickets = $ticketModel->getActiveTicketsByWorker($ticket['trabajador_id']);
                
                $turn = 1;
                foreach ($activeTickets as $index => $t) {
                    if ($t['id'] == $ticket['id']) {
                        $turn = $index + 1;
                        break;
                    }
                }
                $ticketsBefore = $turn - 1;
                
                if ($ticketsBefore > 0) {
                    $message .= "• *Cola:* Turno #{$turn} ({$ticketsBefore} pendientes antes)\n";
                } else {
                    $message .= "• *Cola:* Turno #{$turn} (Atendiendo de inmediato)\n";
                }
            }
            
            $message .= "\nEstaremos atendiendo tu reporte. ¡Gracias!";
        }
        
        return "https://api.whatsapp.com/send?phone=" . urlencode($cleanPhone) . "&text=" . urlencode($message);
    }

    /**
     * Genera un enlace Click-to-Chat de WhatsApp para notificar al administrador de sistemas (9212241765) sobre un nuevo ticket.
     */
    public static function getWhatsAppAdminLink($ticket) {
        $phone = "529212241765"; // Mexico formatting for admin
        
        $message = "⚠️ *Einsur Global - Nuevo Ticket Registrado* ⚠️\n\n";
        $message .= "• *Ticket:* {$ticket['consecutivo']}\n";
        if (!empty($ticket['empresa'])) {
            $message .= "• *Empresa:* {$ticket['empresa']}\n";
        }
        $message .= "• *Área:* {$ticket['area']}\n";
        $message .= "• *Prioridad:* {$ticket['prioridad']}\n";
        $message .= "• *Solicitante:* " . ($ticket['nombre_solicitante'] ?? '') . " (" . $ticket['correo_solicitante'] . ")\n";
        $message .= "• *Celular:* " . ($ticket['telefono_solicitante'] ?? 'No provisto') . "\n";
        $message .= "• *Detalles:* " . substr($ticket['descripcion_soporte'], 0, 150) . (strlen($ticket['descripcion_soporte']) > 150 ? '...' : '') . "\n\n";
        $message .= "Ingresa al panel administrativo para gestionarlo.";
        
        return "https://api.whatsapp.com/send?phone=" . urlencode($phone) . "&text=" . urlencode($message);
    }

    /**
     * Envía notificación por correo cuando hay un nuevo mensaje en el chat.
     */
    public static function notifyNewChatMessage($ticket, $remitente, $mensaje) {
        $subject = "Nuevo mensaje en tu Ticket " . $ticket['consecutivo'];
        
        // Determinar destinatario
        if ($remitente === 'soporte') {
            // Si el soporte responde, notificar al solicitante
            $to = $ticket['correo_solicitante'];
            $destinatarioNombre = htmlspecialchars($ticket['nombre_solicitante'] ?? 'Usuario');
            $remitenteNombre = "El equipo de soporte";
        } else {
            // Si el solicitante responde, notificar a soporte.
            if (!empty($ticket['trabajador_id'])) {
                require_once __DIR__ . '/../models/Usuario.php';
                $usuarioModel = new Usuario();
                $trabajador = $usuarioModel->getById($ticket['trabajador_id']);
                if ($trabajador && !empty($trabajador['correo'])) {
                    $to = $trabajador['correo'];
                } else {
                    $to = self::ADMIN_EMAIL;
                }
                $destinatarioNombre = "Soporte (" . htmlspecialchars($trabajador['nombre'] ?? 'Agente') . ")";
            } else {
                $to = self::ADMIN_EMAIL;
                $destinatarioNombre = "Equipo de Soporte";
            }
            $remitenteNombre = htmlspecialchars($ticket['nombre_solicitante'] ?? 'El solicitante');
        }

        // Determinar URL del botón según destinatario
        if ($remitente === 'soporte') {
            // El cliente recibe el correo → enlace a vista pública del chat
            $chatUrl = self::getChatUrl($ticket);
            $btnLabel = '💬 Ver respuesta en mi ticket';
            $btnColor = '#2b3a8e';
        } else {
            // Soporte recibe el correo → enlace al panel interno del ticket
            $chatUrl = rtrim(self::SITE_URL, '/') . '/index.php?c=ticket&a=show&id=' . intval($ticket['id']);
            $btnLabel = '💬 Responder en el panel';
            $btnColor = '#059669';
        }

        $messageHtml = "
        <html>
        <head>
            <style>
                body { font-family: sans-serif; color: #1e2a4a; line-height: 1.6; }
                .container { padding: 20px; border: 1px solid #e2e6ed; border-radius: 8px; max-width: 600px; margin: 20px auto; background-color: #ffffff; }
                .header { background-color: #2b3a8e; color: #ffffff; padding: 15px; border-radius: 6px 6px 0 0; text-align: center; }
                .content { padding: 20px; }
                .mensaje-box { background-color: #f8fafc; border-left: 4px solid #2b3a8e; padding: 15px; margin: 15px 0; font-style: italic; color: #374151; border-radius: 0 6px 6px 0; }
                .footer { font-size: 0.8rem; color: #8c95a8; text-align: center; margin-top: 20px; border-top: 1px solid #e2e6ed; padding-top: 10px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Nuevo mensaje en el ticket {$ticket['consecutivo']}</h2>
                </div>
                <div class='content'>
                    <p>Hola <strong>{$destinatarioNombre}</strong>,</p>
                    <p><strong>{$remitenteNombre}</strong> ha enviado un nuevo mensaje en el chat del ticket.</p>
                    
                    <div class='mensaje-box'>
                        \"" . nl2br(htmlspecialchars($mensaje)) . "\"
                    </div>
                    
                    <p>Haz clic en el botón de abajo para ver el mensaje completo y responder directamente desde el sistema:</p>
                    <div style='text-align: center; margin-top: 20px;'>
                        <a href='{$chatUrl}' style='display: inline-block; background: {$btnColor}; color: #ffffff; padding: 12px 28px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.95rem;'>{$btnLabel}</a>
                    </div>
                </div>
                <div class='footer'>
                    &copy; " . date('Y') . " Einsur Global. Todos los derechos reservados.
                </div>
            </div>
        </body>
        </html>
        ";
        
        self::sendEmail($to, $subject, $messageHtml);
    }

    /**
     * Genera la URL directa al chat del ticket para el solicitante.
     */
    public static function getChatUrl($ticket) {
        return rtrim(self::SITE_URL, '/') . '/index.php?c=ticket&a=consultarDetalle&id=' . intval($ticket['id']);
    }
}
