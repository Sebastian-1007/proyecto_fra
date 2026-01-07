<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio Usuario - GEPROC GP</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="geproc-container">
        <header class="geproc-header">
            <div class="header-content">
                <img src="{{ asset('images/logo.png') }}" alt="Logo de la aplicación" class="img-logo">
                <h1 class="system-title">GEPROC GP</h1>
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

        <main class="geproc-main">
            <!-- Sidebar -->
            <aside class="geproc-sidebar">
                <nav class="sidebar-nav">
                    <ul>
                        <li class="active">
                            <a href="#">
                                <i class="fas fa-home"></i>
                                <span>Inicio</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('profesores.index') }}">
                                <i class="fas fa-user-clock"></i>
                                <span>Tiempo de Trabajo</span>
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
                                <i class="fas fa-chart-pie"></i>
                                <span>Reportes</span>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="fas fa-cog"></i>
                                <span>Configuración</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </aside>

            <!-- Content -->
            <div class="geproc-content">
                <!-- Acciones rápidas -->
                <div class="quick-actions">
                    <h2 class="section-title">Acciones Rápidas</h2>
                    <div class="actions-grid">
                        <a href="{{ route('profesores.index') }}" class="action-item">
                            <div class="action-icon blue">
                                <i class="fas fa-clock"></i>
                            </div>
                            <span>Calcular Tiempo de Trabajo</span>
                        </a>
                    </div>
                </div>

                <!-- Notificaciones del calendario -->
                <div class="notifications-section">
                    <h2 class="section-title">Notificaciones del Calendario</h2>
                    <p>Aquí aparecerán recordatorios o eventos importantes.</p>
                    <!-- Esqueleto para futura integración -->
                    <ul class="notification-list">
                        <li><i class="fas fa-calendar-check"></i> Evento pendiente: Revisión contrato A (ejemplo)</li>
                        <li><i class="fas fa-calendar-day"></i> Junta programada - 10:00 AM</li>
                    </ul>
                </div>

                <!-- Estado del sistema -->
                <div class="system-status">
                    <h2 class="section-title">Estado del Sistema</h2>
                    <div class="status-cards">
                        <div class="status-card">
                            <div class="status-icon">
                                <i class="fas fa-database"></i>
                            </div>
                            <div class="status-info">
                                <h3>Almacenamiento</h3>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 40%;"></div>
                                </div>
                                <p>40% utilizado</p>
                            </div>
                        </div>
                        <div class="status-card">
                            <div class="status-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div class="status-info">
                                <h3>Seguridad</h3>
                                <p>Sistema actualizado</p>
                                <span class="security-badge safe"><i class="fas fa-check-circle"></i> Protegido</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
