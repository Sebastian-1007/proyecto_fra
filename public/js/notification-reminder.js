document.addEventListener('DOMContentLoaded', function() {
    // Verificar si hay eventos en localStorage
    const events = JSON.parse(localStorage.getItem('teacherEvents')) || [];
    
    // Crear el contenedor de notificaciones si no existe
    if (!document.getElementById('notification-container')) {
        const container = document.createElement('div');
        container.id = 'notification-container';
        container.className = 'notification-container';
        document.body.appendChild(container);
    }
    
    // Función para mostrar notificaciones
    function showNotification(title, message, type = 'primary') {
        const container = document.getElementById('notification-container');
        const notificationId = 'notification-' + Date.now();
        
        const toast = document.createElement('div');
        toast.id = notificationId;
        toast.className = `notification-toast notification-${type}`;
        toast.innerHTML = `
            <div class="notification-header">
                <h4 class="notification-title">${title}</h4>
                <button class="notification-close" onclick="document.getElementById('${notificationId}').remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="notification-body">
                ${message}
                <div class="notification-time" style="font-size:12px; margin-top:5px; color:#666;">
                    ${new Date().toLocaleTimeString('es-ES', {hour: '2-digit', minute: '2-digit'})}
                </div>
            </div>
        `;
        
        container.prepend(toast);
        
        // Mostrar con animación
        setTimeout(() => {
            toast.classList.add('show');
        }, 10);
        
        // Ocultar automáticamente después de 10 segundos
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => {
                if (document.getElementById(notificationId)) {
                    document.getElementById(notificationId).remove();
                }
            }, 300);
        }, 10000);
    }
    
    // Función para verificar notificaciones pendientes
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
    
    // Verificar notificaciones al cargar la página
    checkForNotifications();
    
    // Verificar notificaciones cada 10 minutos (600,000 ms)
    setInterval(checkForNotifications, 600000);
    
    // También verificar cuando la pestaña gana foco (por si el usuario estuvo inactivo)
    window.addEventListener('focus', checkForNotifications);
});

// Función global para poder cerrar notificaciones desde el onclick
window.showNotification = showNotification;