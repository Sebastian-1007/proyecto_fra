<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendario Docente - GEPROC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/calendar.css">
</head>
<body>
    <div class="geproc-container">
        <header class="geproc-header">
            <div class="header-content">
                <img src="{{ asset('images/logo.png') }}" alt="Logo de la aplicación" class="img-logo">
                <h1 class="system-title">GEPROC</h1>
                <div class="user-info">
                    <span class="user-name">{{ Auth::user()->name }}</span>
                    <div class="user-avatar">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="logout-form">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                        </button>
                    </form>
                </div>
            </div>
        </header>
        
           <!-- Main Content -->
        <main class="geproc-main">
            <!-- Sidebar -->
            <aside class="geproc-sidebar">
                <nav class="sidebar-nav">
                    <ul>
                        @if(Auth::user()->role === 'admin')
                            <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                <a href="{{ route('dashboard.admin') }}">
                                    <i class="fas fa-tachometer-alt"></i> <span>Inicio</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('averages.calculate') }}">
                                    <i class="fas fa-file-invoice-dollar"></i> <span>Promedios</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('profesores.index') }}">
                                    <i class="fas fa-user-clock"></i> <span>Tiempo de Trabajo</span>
                                </a>
                            </li>
                             <li>
                            <a href="{{ route('contracts.analyze.form') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-magic me-1"></i> Analizar con IA</a>
                        </li>
                            <li>
                            <a href="{{ route('users') }}">
                                <i class="fas fa-users"></i>
                                <span>Administradores</span>
                            </a>
                        </li>
                            <li>
                            <a href="{{ route('calendar') }}">
                                <i class="fas fa-calendar-alt"></i>
                                <span>Calendario</span>
                            </a>
                        </li>
                            <li>
                                <a href="#">
                                    <i class="fas fa-chart-pie"></i> <span>Reportes</span>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fas fa-cog"></i> <span>Configuración</span>
                                </a>
                            </li>
                        @else
                            <li class="{{ request()->routeIs('dashboard.user') ? 'active' : '' }}">
                                <a href="{{ route('dashboard.user') }}">
                                    <i class="fas fa-tachometer-alt"></i> <span>Inicio</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('profesores.index') }}">
                                    <i class="fas fa-user-clock"></i> <span>Tiempo de Trabajo</span>
                                </a>
                            </li>
                            <li>
                            <a href="{{ route('calendar') }}">
                                <i class="fas fa-calendar-alt"></i>
                                <span>Calendario</span>
                            </a>
                        </li>
                            <li>
                                <a href="#">
                                    <i class="fas fa-chart-pie"></i> <span>Reportes</span>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fas fa-cog"></i> <span>Configuración</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </nav>
            </aside>

            <!-- Contenido Principal -->
            <div class="geproc-content">
                <div class="calendar-wrapper">
                    <div class="calendar-intro">
                        <h2><i class="fas fa-calendar-alt me-2"></i>Calendario Docente</h2>
                        <div class="calendar-description">
                            <p>Organiza tus clases, reuniones y eventos importantes. El calendario te notificará cuando tengas actividades programadas.</p>
                            <div class="calendar-features">
                                <div class="feature">
                                    <i class="fas fa-bell text-primary"></i>
                                    <span>Notificaciones inteligentes</span>
                                </div>
                                <div class="feature">
                                    <i class="fas fa-sync-alt text-success"></i>
                                    <span>Eventos recurrentes</span>
                                </div>
                                <div class="feature">
                                    <i class="fas fa-tags text-warning"></i>
                                    <span>Categorías por color</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="calendar-container">
                        <div class="calendar-header">
                            <h3 class="calendar-title" id="current-month-year"></h3>
                            <div class="calendar-controls">
                                <button id="prev-month" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <button id="current-month" class="btn btn-sm btn-primary mx-2">Hoy</button>
                                <button id="next-month" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                                <button id="add-event" class="btn btn-sm btn-success ms-3" data-bs-toggle="modal" data-bs-target="#eventModal">
                                    <i class="fas fa-plus"></i> Nuevo Evento
                                </button>
                            </div>
                        </div>
                        
                        <div class="calendar-weekdays">
                            <div>Lun</div>
                            <div>Mar</div>
                            <div>Mié</div>
                            <div>Jue</div>
                            <div>Vie</div>
                            <div>Sáb</div>
                            <div>Dom</div>
                        </div>
                        
                        <div id="calendar-grid" class="calendar-grid"></div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <!-- Modal para agregar/editar eventos -->
    <div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="eventModalLabel">Nuevo Evento</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="eventForm">
                        <div class="mb-3">
                            <label for="eventTitle" class="form-label">Título del evento</label>
                            <input type="text" class="form-control form-control-sm" id="eventTitle" required>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="eventType" class="form-label">Tipo de evento</label>
                                <select class="form-select form-select-sm" id="eventType">
                                    <option value="lecture">Clase</option>
                                    <option value="meeting">Reunión</option>
                                    <option value="exam">Evaluación</option>
                                    <option value="reminder">Recordatorio</option>
                                    <option value="holiday">Feriado</option>
                                    <option value="other">Otro</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Color</label>
                                <div class="color-picker">
                                    <span class="color-option selected" data-color="#4facfe" style="background-color: #4facfe;"></span>
                                    <span class="color-option" data-color="#43e97b" style="background-color: #43e97b;"></span>
                                    <span class="color-option" data-color="#fd7e14" style="background-color: #fd7e14;"></span>
                                    <span class="color-option" data-color="#6f42c1" style="background-color: #6f42c1;"></span>
                                    <span class="color-option" data-color="#dc3545" style="background-color: #dc3545;"></span>
                                    <input type="hidden" id="eventColor" value="#4facfe">
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="eventDescription" class="form-label">Descripción</label>
                            <textarea class="form-control form-control-sm" id="eventDescription" rows="2"></textarea>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="eventStartDate" class="form-label">Fecha de inicio</label>
                                <input type="datetime-local" class="form-control form-control-sm" id="eventStartDate" required>
                            </div>
                            <div class="col-md-6">
                                <label for="eventEndDate" class="form-label">Fecha de fin</label>
                                <input type="datetime-local" class="form-control form-control-sm" id="eventEndDate">
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="eventRecurring">
                                    <label class="form-check-label" for="eventRecurring">Evento recurrente</label>
                                </div>
                                
                                <div id="recurringOptions" class="mt-2" style="display: none;">
                                    <div class="mb-2">
                                        <select class="form-select form-select-sm" id="recurringFrequency">
                                            <option value="daily">Diario</option>
                                            <option value="weekly">Semanal</option>
                                            <option value="monthly">Mensual</option>
                                            <option value="yearly">Anual</option>
                                        </select>
                                    </div>
                                    <div>
                                        <input type="date" class="form-control form-control-sm" id="recurringUntil" placeholder="Repetir hasta">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-2">
                                    <select class="form-select form-select-sm" id="notificationType">
                                        <option value="none">Sin notificación</option>
                                        <option value="email">Notificación por email</option>
                                        <option value="browser">Notificación del navegador</option>
                                        <option value="both">Ambas notificaciones</option>
                                    </select>
                                </div>
                                <div>
                                    <select class="form-select form-select-sm" id="reminderDays">
                                        <option value="1">1 día antes</option>
                                        <option value="2">2 días antes</option>
                                        <option value="3">3 días antes</option>
                                        <option value="7">1 semana antes</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-sm btn-primary" id="saveEvent">Guardar Evento</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal para ver detalles del evento -->
    <div class="modal fade" id="eventDetailModal" tabindex="-1" aria-labelledby="eventDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" id="detailModalHeader">
                    <h5 class="modal-title text-white" id="eventDetailModalLabel">Detalles del Evento</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h5 id="detailEventTitle" class="mb-3"></h5>
                    <p id="detailEventDescription" class="text-muted mb-3"></p>
                    
                    <div class="event-details">
                        <div class="detail-item">
                            <i class="fas fa-calendar-day"></i>
                            <div>
                                <small>Fecha de inicio</small>
                                <p id="detailEventStart" class="mb-0"></p>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <small>Fecha de fin</small>
                                <p id="detailEventEnd" class="mb-0"></p>
                            </div>
                        </div>
                        <div class="detail-item" id="detailRecurringInfo" style="display: none;">
                            <i class="fas fa-sync-alt"></i>
                            <div>
                                <small>Recurrencia</small>
                                <p id="detailRecurringText" class="mb-0"></p>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-bell"></i>
                            <div>
                                <small>Notificación</small>
                                <p id="detailNotificationText" class="mb-0"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-danger me-auto" id="deleteEvent">
                        <i class="fas fa-trash-alt"></i> Eliminar
                    </button>
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-sm btn-primary" id="editEvent">
                        <i class="fas fa-edit"></i> Editar
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Notificaciones toast -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
        <div id="notificationToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-primary text-white">
                <strong class="me-auto" id="toastTitle">Recordatorio</strong>
                <small id="toastTime">Ahora</small>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body" id="toastBody">
                Tienes un evento programado.
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Variables globales
            let currentDate = new Date();
            let events = JSON.parse(localStorage.getItem('teacherEvents')) || [];
            let currentEventId = null;
            
            // Elementos del DOM
            const calendarGrid = document.getElementById('calendar-grid');
            const prevMonthBtn = document.getElementById('prev-month');
            const nextMonthBtn = document.getElementById('next-month');
            const currentMonthBtn = document.getElementById('current-month');
            const currentMonthYear = document.getElementById('current-month-year');
            
            // Elementos del modal de evento
            const eventModal = new bootstrap.Modal(document.getElementById('eventModal'));
            const eventForm = document.getElementById('eventForm');
            const eventTitle = document.getElementById('eventTitle');
            const eventType = document.getElementById('eventType');
            const eventDescription = document.getElementById('eventDescription');
            const eventStartDate = document.getElementById('eventStartDate');
            const eventEndDate = document.getElementById('eventEndDate');
            const eventColor = document.getElementById('eventColor');
            const eventRecurring = document.getElementById('eventRecurring');
            const recurringOptions = document.getElementById('recurringOptions');
            const saveEventBtn = document.getElementById('saveEvent');
            
            // Elementos del modal de detalles
            const eventDetailModal = new bootstrap.Modal(document.getElementById('eventDetailModal'));
            const detailEventTitle = document.getElementById('detailEventTitle');
            const detailEventDescription = document.getElementById('detailEventDescription');
            const detailEventStart = document.getElementById('detailEventStart');
            const detailEventEnd = document.getElementById('detailEventEnd');
            const detailRecurringInfo = document.getElementById('detailRecurringInfo');
            const detailRecurringText = document.getElementById('detailRecurringText');
            const detailNotificationText = document.getElementById('detailNotificationText');
            const deleteEventBtn = document.getElementById('deleteEvent');
            const editEventBtn = document.getElementById('editEvent');
            const detailModalHeader = document.getElementById('detailModalHeader');
            
            // Toast de notificación
            const notificationToast = new bootstrap.Toast(document.getElementById('notificationToast'));
            
            // Inicializar el calendario
            renderCalendar(currentDate);
            checkForNotifications();
            
            // Event listeners
            prevMonthBtn.addEventListener('click', () => {
                currentDate.setMonth(currentDate.getMonth() - 1);
                renderCalendar(currentDate);
            });
            
            nextMonthBtn.addEventListener('click', () => {
                currentDate.setMonth(currentDate.getMonth() + 1);
                renderCalendar(currentDate);
            });
            
            currentMonthBtn.addEventListener('click', () => {
                currentDate = new Date();
                renderCalendar(currentDate);
            });
            
            eventRecurring.addEventListener('change', () => {
                recurringOptions.style.display = eventRecurring.checked ? 'block' : 'none';
            });
            
            // Selección de color
            document.querySelectorAll('.color-option').forEach(option => {
                option.addEventListener('click', function() {
                    document.querySelectorAll('.color-option').forEach(opt => {
                        opt.classList.remove('selected');
                    });
                    this.classList.add('selected');
                    eventColor.value = this.getAttribute('data-color');
                });
            });
            
            saveEventBtn.addEventListener('click', saveEvent);
            deleteEventBtn.addEventListener('click', deleteEvent);
            editEventBtn.addEventListener('click', editEvent);
            
            // Funciones
            function renderCalendar(date) {
                const year = date.getFullYear();
                const month = date.getMonth();
                
                // Actualizar el título del calendario
                const monthNames = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                                    "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
                currentMonthYear.textContent = `${monthNames[month]} ${year}`;
                
                // Obtener el primer día del mes y el número de días en el mes
                const firstDay = new Date(year, month, 1);
                const daysInMonth = new Date(year, month + 1, 0).getDate();
                
                // Obtener el día de la semana del primer día (0 = Domingo, 1 = Lunes, etc.)
                let firstDayOfWeek = firstDay.getDay();
                // Ajustar para que la semana comience en Lunes
                firstDayOfWeek = firstDayOfWeek === 0 ? 6 : firstDayOfWeek - 1;
                
                // Limpiar el grid del calendario
                calendarGrid.innerHTML = '';
                
                // Añadir celdas vacías para los días del mes anterior
                for (let i = 0; i < firstDayOfWeek; i++) {
                    const emptyDay = document.createElement('div');
                    emptyDay.className = 'calendar-day empty';
                    calendarGrid.appendChild(emptyDay);
                }
                
                // Añadir los días del mes actual
                const today = new Date();
                const currentMonthEvents = getEventsForMonth(year, month + 1);
                
                for (let day = 1; day <= daysInMonth; day++) {
                    const dayElement = document.createElement('div');
                    const dayDate = new Date(year, month, day);
                    
                    // Verificar si es el día actual
                    const isToday = day === today.getDate() && 
                                     month === today.getMonth() && 
                                     year === today.getFullYear();
                    
                    dayElement.className = `calendar-day ${isToday ? 'today' : ''}`;
                    
                    // Añadir el número del día
                    const dayNumber = document.createElement('div');
                    dayNumber.className = 'day-number';
                    dayNumber.textContent = day;
                    dayElement.appendChild(dayNumber);
                    
                    // Añadir eventos para este día
                    const dayEvents = currentMonthEvents.filter(event => {
                        const eventDate = new Date(event.startDate);
                        return eventDate.getDate() === day && 
                               eventDate.getMonth() === month && 
                               eventDate.getFullYear() === year;
                    });
                    
                    // También verificar eventos recurrentes
                    const recurringEvents = currentMonthEvents.filter(event => {
                        if (!event.recurring) return false;
                        
                        const eventDate = new Date(event.startDate);
                        const untilDate = event.recurringUntil ? new Date(event.recurringUntil) : null;
                        
                        // Verificar si el evento recurrente ocurre en este día
                        switch (event.recurringFrequency) {
                            case 'daily':
                                return dayDate >= eventDate && (!untilDate || dayDate <= untilDate);
                            case 'weekly':
                                return dayDate >= eventDate && 
                                       (!untilDate || dayDate <= untilDate) &&
                                       dayDate.getDay() === eventDate.getDay();
                            case 'monthly':
                                return dayDate >= eventDate && 
                                       (!untilDate || dayDate <= untilDate) &&
                                       dayDate.getDate() === eventDate.getDate();
                            case 'yearly':
                                return dayDate >= eventDate && 
                                       (!untilDate || dayDate <= untilDate) &&
                                       dayDate.getDate() === eventDate.getDate() &&
                                       dayDate.getMonth() === eventDate.getMonth();
                            default:
                                return false;
                        }
                    });
                    
                    const allDayEvents = [...dayEvents, ...recurringEvents];
                    
                    // Mostrar eventos en el día
                    allDayEvents.forEach(event => {
                        const eventElement = document.createElement('div');
                        eventElement.className = 'event';
                        eventElement.style.backgroundColor = event.color;
                        
                        const eventContent = document.createElement('span');
                        eventContent.textContent = event.title;
                        eventElement.appendChild(eventContent);
                        
                        // Mostrar notificación si el evento tiene
                        if (event.notificationType !== 'none') {
                            const notificationBadge = document.createElement('div');
                            notificationBadge.className = 'notification-badge';
                            notificationBadge.innerHTML = '<i class="fas fa-bell"></i>';
                            eventElement.appendChild(notificationBadge);
                        }
                        
                        // Agregar evento de clic para mostrar detalles
                        eventElement.addEventListener('click', () => showEventDetails(event));
                        
                        dayElement.appendChild(eventElement);
                    });
                    
                    // Agregar evento de doble clic para agregar nuevo evento
                    dayElement.addEventListener('dblclick', () => {
                        const formattedDate = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                        openNewEventModal(formattedDate);
                    });
                    
                    calendarGrid.appendChild(dayElement);
                }
            }
            
            function getEventsForMonth(year, month) {
                return events.filter(event => {
                    const eventDate = new Date(event.startDate);
                    return (eventDate.getFullYear() === year && eventDate.getMonth() + 1 === month) ||
                           (event.recurring && isRecurringEventInMonth(event, year, month));
                });
            }
            
            function isRecurringEventInMonth(event, year, month) {
                if (!event.recurring) return false;
                
                const eventDate = new Date(event.startDate);
                const untilDate = event.recurringUntil ? new Date(event.recurringUntil) : null;
                const lastDayOfMonth = new Date(year, month, 0).getDate();
                
                // Verificar si el evento recurrente ocurre en este mes
                switch (event.recurringFrequency) {
                    case 'daily':
                        return (!untilDate || new Date(year, month - 1, 1) <= untilDate) &&
                               eventDate <= new Date(year, month - 1, lastDayOfMonth);
                    case 'weekly':
                        // Verificar si hay algún día en el mes que coincida con el día de la semana del evento
                        return (!untilDate || new Date(year, month - 1, 1) <= untilDate) &&
                               eventDate <= new Date(year, month - 1, lastDayOfMonth);
                    case 'monthly':
                        return eventDate.getDate() <= lastDayOfMonth &&
                               (!untilDate || new Date(year, month - 1, 1) <= untilDate) &&
                               eventDate <= new Date(year, month - 1, lastDayOfMonth);
                    case 'yearly':
                        return eventDate.getMonth() + 1 === month &&
                               (!untilDate || new Date(year, month - 1, 1) <= untilDate) &&
                               eventDate <= new Date(year, month - 1, lastDayOfMonth);
                    default:
                        return false;
                }
            }
            
            function openNewEventModal(date = null) {
                currentEventId = null;
                eventForm.reset();
                eventRecurring.checked = false;
                recurringOptions.style.display = 'none';
                
                // Establecer la fecha actual como predeterminada
                const now = new Date();
                const startDate = date ? `${date}T${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}` : 
                                       now.toISOString().slice(0, 16);
                
                // Establecer 1 hora después como fecha de fin predeterminada
                const endDate = new Date(now);
                endDate.setHours(endDate.getHours() + 1);
                
                eventStartDate.value = startDate;
                eventEndDate.value = endDate.toISOString().slice(0, 16);
                
                // Seleccionar el primer color por defecto
                document.querySelectorAll('.color-option')[0].click();
                
                eventModal.show();
            }
            
            function saveEvent() {
                if (!eventTitle.value.trim()) {
                    alert('Por favor ingresa un título para el evento');
                    return;
                }
                
                const eventData = {
                    id: currentEventId || Date.now().toString(),
                    title: eventTitle.value.trim(),
                    type: eventType.value,
                    description: eventDescription.value.trim(),
                    startDate: eventStartDate.value,
                    endDate: eventEndDate.value || eventStartDate.value,
                    color: eventColor.value,
                    recurring: eventRecurring.checked,
                    recurringFrequency: eventRecurring.checked ? document.getElementById('recurringFrequency').value : null,
                    recurringUntil: eventRecurring.checked ? document.getElementById('recurringUntil').value : null,
                    notificationType: document.getElementById('notificationType').value,
                    reminderDays: parseInt(document.getElementById('reminderDays').value),
                    notificationShown: false
                };
                
                if (currentEventId) {
                    // Actualizar evento existente
                    const index = events.findIndex(e => e.id === currentEventId);
                    if (index !== -1) {
                        events[index] = eventData;
                    }
                } else {
                    // Agregar nuevo evento
                    events.push(eventData);
                }
                
                // Guardar en localStorage
                localStorage.setItem('teacherEvents', JSON.stringify(events));
                
                // Cerrar modal y actualizar calendario
                eventModal.hide();
                renderCalendar(currentDate);
                
                // Mostrar notificación si es necesario
                if (eventData.notificationType !== 'none') {
                    showNotification('Evento guardado', `Has programado "${eventData.title}"`, 'success');
                }
            }
            
            function showEventDetails(event) {
                currentEventId = event.id;
                
                // Configurar el color del modal header
                detailModalHeader.style.backgroundColor = event.color;
                
                // Mostrar detalles del evento
                detailEventTitle.textContent = event.title;
                detailEventDescription.textContent = event.description || 'Sin descripción';
                
                // Formatear fechas
                const startDate = new Date(event.startDate);
                const endDate = new Date(event.endDate);
                
                detailEventStart.textContent = startDate.toLocaleString('es-ES', {
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
                
                detailEventEnd.textContent = endDate.toLocaleString('es-ES', {
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
                
                // Mostrar información de recurrencia si aplica
                if (event.recurring) {
                    detailRecurringInfo.style.display = 'flex';
                    const frequencyText = {
                        'daily': 'Diariamente',
                        'weekly': 'Semanalmente',
                        'monthly': 'Mensualmente',
                        'yearly': 'Anualmente'
                    }[event.recurringFrequency];
                    
                    let untilText = 'sin fecha de finalización';
                    if (event.recurringUntil) {
                        const untilDate = new Date(event.recurringUntil);
                        untilText = `hasta el ${untilDate.toLocaleDateString('es-ES', {day: 'numeric', month: 'short', year: 'numeric'})}`;
                    }
                    
                    detailRecurringText.textContent = `${frequencyText} ${untilText}`;
                } else {
                    detailRecurringInfo.style.display = 'none';
                }
                
                // Mostrar información de notificación
                const notificationText = {
                    'none': 'Sin notificación',
                    'email': 'Notificación por email',
                    'browser': 'Notificación del navegador',
                    'both': 'Notificación por email y navegador'
                }[event.notificationType];
                
                detailNotificationText.textContent = `${notificationText} (${event.reminderDays} ${event.reminderDays === 1 ? 'día' : 'días'} antes)`;
                
                eventDetailModal.show();
            }
            
            function deleteEvent() {
                if (confirm('¿Estás seguro de que deseas eliminar este evento?')) {
                    events = events.filter(e => e.id !== currentEventId);
                    localStorage.setItem('teacherEvents', JSON.stringify(events));
                    eventDetailModal.hide();
                    renderCalendar(currentDate);
                    showNotification('Evento eliminado', 'El evento ha sido eliminado del calendario', 'danger');
                }
            }
            
            function editEvent() {
                eventDetailModal.hide();
                
                const event = events.find(e => e.id === currentEventId);
                if (!event) return;
                
                // Llenar el formulario con los datos del evento
                eventTitle.value = event.title;
                eventType.value = event.type;
                eventDescription.value = event.description || '';
                eventStartDate.value = event.startDate;
                eventEndDate.value = event.endDate;
                
                // Seleccionar el color correcto
                document.querySelectorAll('.color-option').forEach(option => {
                    if (option.getAttribute('data-color') === event.color) {
                        option.click();
                    }
                });
                
                // Configurar recurrencia
                eventRecurring.checked = event.recurring;
                recurringOptions.style.display = event.recurring ? 'block' : 'none';
                
                if (event.recurring) {
                    document.getElementById('recurringFrequency').value = event.recurringFrequency;
                    document.getElementById('recurringUntil').value = event.recurringUntil || '';
                }
                
                // Configurar notificaciones
                document.getElementById('notificationType').value = event.notificationType;
                document.getElementById('reminderDays').value = event.reminderDays;
                
                eventModal.show();
            }
            
            function showNotification(title, message, type = 'info') {
                const toast = document.getElementById('notificationToast');
                toast.className = `toast show bg-${type} text-white`;
                
                document.getElementById('toastTitle').textContent = title;
                document.getElementById('toastBody').textContent = message;
                
                const now = new Date();
                document.getElementById('toastTime').textContent = now.toLocaleTimeString('es-ES', {
                    hour: '2-digit',
                    minute: '2-digit'
                });
                
                notificationToast.show();
                
                // Ocultar automáticamente después de 5 segundos
                setTimeout(() => {
                    notificationToast.hide();
                }, 5000);
            }
            
            function checkForNotifications() {
                const now = new Date();
                
                events.forEach(event => {
                    if (event.notificationType !== 'none' && !event.notificationShown) {
                        const eventDate = new Date(event.startDate);
                        const reminderDate = new Date(eventDate);
                        reminderDate.setDate(reminderDate.getDate() - event.reminderDays);
                        
                        // Verificar si es hora de mostrar la notificación
                        if (now >= reminderDate && now < eventDate) {
                            showNotification(
                                'Recordatorio', 
                                `Tienes "${event.title}" programado para el ${eventDate.toLocaleDateString('es-ES', {day: 'numeric', month: 'short', year: 'numeric'})}`,
                                'primary'
                            );
                            
                            // Marcar como mostrado (para evitar notificaciones repetidas)
                            event.notificationShown = true;
                            localStorage.setItem('teacherEvents', JSON.stringify(events));
                        }
                    }
                });
                
                // Verificar eventos que ocurren hoy
                const todayEvents = events.filter(event => {
                    const eventDate = new Date(event.startDate);
                    return eventDate.toDateString() === now.toDateString();
                });
                
                if (todayEvents.length > 0) {
                    const eventList = todayEvents.map(e => `• ${e.title}`).join('\n');
                    showNotification(
                        'Eventos de hoy',
                        `Tienes ${todayEvents.length} evento(s) programado(s) para hoy:\n${eventList}`,
                        'warning'
                    );
                }
            }
            
            // Verificar notificaciones cada minuto
            setInterval(checkForNotifications, 60000);
            
            // Simular algunos eventos de ejemplo si no hay ninguno
            if (events.length === 0) {
                const today = new Date();
                const nextWeek = new Date();
                nextWeek.setDate(today.getDate() + 7);
                
                events = [
                    {
                        id: '1',
                        title: 'Clase de Matemáticas',
                        type: 'lecture',
                        description: 'Introducción al álgebra lineal',
                        startDate: new Date(today.getFullYear(), today.getMonth(), today.getDate(), 9, 0).toISOString().slice(0, 16),
                        endDate: new Date(today.getFullYear(), today.getMonth(), today.getDate(), 11, 0).toISOString().slice(0, 16),
                        color: '#4facfe',
                        recurring: true,
                        recurringFrequency: 'weekly',
                        recurringUntil: new Date(today.getFullYear(), today.getMonth() + 2, today.getDate()).toISOString().slice(0, 10),
                        notificationType: 'both',
                        reminderDays: 1,
                        notificationShown: false
                    },
                    {
                        id: '2',
                        title: 'Reunión de departamento',
                        type: 'meeting',
                        description: 'Planificación del trimestre',
                        startDate: new Date(today.getFullYear(), today.getMonth(), today.getDate() + 2, 14, 0).toISOString().slice(0, 16),
                        endDate: new Date(today.getFullYear(), today.getMonth(), today.getDate() + 2, 16, 0).toISOString().slice(0, 16),
                        color: '#43e97b',
                        recurring: false,
                        notificationType: 'email',
                        reminderDays: 2,
                        notificationShown: false
                    },
                    {
                        id: '3',
                        title: 'Examen parcial',
                        type: 'exam',
                        description: 'Evaluación del primer módulo',
                        startDate: nextWeek.toISOString().slice(0, 16),
                        endDate: new Date(nextWeek.getFullYear(), nextWeek.getMonth(), nextWeek.getDate(), 12, 0).toISOString().slice(0, 16),
                        color: '#fd7e14',
                        recurring: false,
                        notificationType: 'both',
                        reminderDays: 7,
                        notificationShown: false
                    }
                ];
                
                localStorage.setItem('teacherEvents', JSON.stringify(events));
                renderCalendar(currentDate);
            }
        });
    </script>
</body>
</html>