# Arquitectura de Archivos Frontend (CSS & JS)

Este documento describe cómo están estructurados los archivos CSS modulares y los scripts JS en el proyecto para facilitar el mantenimiento y escalabilidad del sistema.

## 🎨 Estructura CSS (Modular)

La hoja de estilos principal se encuentra en `public/css/style.css`. Su única función es importar los módulos más pequeños, manteniendo la cascada y el orden de especificidad correctos.

### Archivos Globales (Cargados en todas partes)
* `_base.css`: Contiene las variables globales (`:root`), fuentes, reset básico y estilos a nivel del `body` y `html`.
* `_layout.css`: Define el esqueleto del sitio, contenedores principales (`container`, `main-content`), navegación superior (`navbar`), sidebar y footer.
* `_typography.css`: Estilos de texto como encabezados (`h1`, `h2`), subtítulos, enlaces, párrafos y pesos de fuente.
* `_components.css`: Es uno de los archivos más importantes. Contiene componentes visuales reutilizables: botones, tarjetas (`cards`), formularios, selectores y las **clases de insignias (`badges` pastel)** para prioridades y estados.
* `_tables.css`: Estilos comunes para las tablas del sistema (bordes, paginación, fila, encabezados).
* `_utilities.css`: Clases auxiliares genéricas y animaciones (ej. `pulse-danger`).

### Archivos por Vista (Específicos a una página)
* `_dashboard.css`: Estilos del dashboard principal (tarjetas de métricas, barra de filtros).
* `_tickets-internos.css`: Estilos específicos para la vista de "Tickets Internos" (crono, botones de estado de los trabajadores).
* `_show-ticket.css`: Estructura para la vista de "Gestión del Ticket" para el Administrador/Técnico.
* `_consultar-detalle.css`: Estilos para la interfaz de detalle de un ticket visto por el solicitante/cliente.
* `_workers.css`: Tarjetas de estado de conexión y carga de trabajo para la vista de "Trabajadores".
* `_tutorial.css`: Estructura e interfaz interactiva para el tutorial del sistema.
* `_login.css` y `_login-consultar.css`: Interfaz y cajas responsivas para las pantallas de login y registro inicial del ticket.
* `_forms.css`: Disposiciones específicas de formularios de alta (ej. Crear Nuevo Trabajador, Registrar Nuevo Ticket).

---

## ⚙️ Estructura JavaScript

Los archivos JS se han modularizado según el alcance de sus funciones para evitar colisión de variables y agilizar la carga.

### Globales
* `notifications.js`: Maneja las llamadas AJAX (`pollNotifications`) constantes hacia el servidor para actualizar el contador de tickets en la campana (`badge`) y reproducir el sonido global ante una nueva alerta (tras la primera interacción del usuario).

### Vista: Detalle de Ticket / Gestión
* `chat-consultar.js`: Controla el envío y recepción asíncrona (AJAX) del chat en la vista de consulta para los solicitantes.
* `chat.js`: Hace la misma labor pero con funciones administrativas para el técnico en la vista `show` (incluye asignaciones de equipos y validación de resoluciones).

### Vista: Tickets Internos
* `tickets-internos.js`: Gestiona la interfaz del buscador, limpieza de filtros y control de pestañas principales (ej. ver todos o por áreas).
* `tickets-internos-complete.js`: Controla toda la lógica asíncrona de marcar como "Terminado", resolución, timers de pausa y reanudación de actividades diarias del personal de soporte.

### Otras Vistas
* `workers.js`: Lógica del filtrado responsivo y actualización de estatus visual en la vista de Trabajadores.
* `tutorial.js`: Funcionalidad interactiva de los simuladores en la guía de uso (clicks, mensajes predefinidos, estados dinámicos sin recarga).
