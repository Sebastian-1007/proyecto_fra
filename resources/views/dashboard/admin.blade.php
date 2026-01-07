<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GEPROC GP - Panel de Control</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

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
        <!-- Main Content -->
        <main class="geproc-main">
            <!-- Sidebar -->
            <aside class="geproc-sidebar">
                <nav class="sidebar-nav">
                    <ul>
                        <li class="active">
                            <a href="#">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>Inicio</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('averages.calculate') }}">
                                <i class="fas fa-file-invoice-dollar"></i>
                                <span>Promedios</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('profesores.index') }}">
                                <i class="fas fa-user-clock"></i>
                                <span>Tiempo de Trabajo</span>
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

            <!-- Content Area -->
            <div class="geproc-content">
                <!-- Welcome Banner -->
                <div class="welcome-banner">
                    <div class="banner-content">
                        <h2>Bienvenido al Panel de Control</h2>
                        <p>Gestión de Promedios y Contratos - GEPROC GP</p>
                    </div>
                    <div class="banner-icon">
                        <i class="fas fa-file-contract"></i>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="summary-cards">
                    <div class="card">
                        <div class="card-icon blue">
                            <i class="fas fa-file-signature"></i>
                        </div>
                        <div class="card-info">
                            <h3>Contratos Activos</h3>
                            <p id="active-contracts">24</p>
                            <a href="#" class="card-link">Ver todos</a>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-icon green">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="card-info">
                            <h3>Contratos Completados</h3>
                            <p id="completed-contracts">156</p>
                            <a href="#" class="card-link">Ver historial</a>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-icon orange">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <div class="card-info">
                            <h3>Contratos Pendientes</h3>
                            <p id="pending-contracts">8</p>
                            <a href="#" class="card-link">Revisar</a>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-icon purple">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="card-info">
                            <h3>Clientes Activos</h3>
                            <p id="active-clients">32</p>
                            <a href="#" class="card-link">Gestionar</a>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="quick-actions">
                    <h2 class="section-title">Acciones Rápidas</h2>
                    <div class="actions-grid">
                        <a href="#" class="action-item">
                            <div class="action-icon blue">
                                <i class="fas fa-plus"></i>
                            </div>
                            <span>Nuevo Contrato</span>
                        </a>
                        <a href="{{ route('register') }}" class="action-item">
                            <div class="action-icon green">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <span>Agregar Nuevo Administrador</span>
                        </a>
                        <a href="#" class="action-item">
                            <div class="action-icon orange">
                                <i class="fas fa-search"></i>
                            </div>
                            <span>Buscar Contrato</span>
                        </a>
                        <a href="#" class="action-item">
                            <div class="action-icon purple">
                                <i class="fas fa-file-export"></i>
                            </div>
                            <span>Generar Reporte</span>
                        </a>
                    </div>
                </div>

                <!-- System Status -->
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
                                    <div class="progress-fill" style="width: 65%;"></div>
                                </div>
                                <p>65% utilizado (1.3GB de 2GB)</p>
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
                        <div class="status-card">
                            <div class="status-icon">
                                <i class="fas fa-bell"></i>
                            </div>
                            <div class="status-info">
                                <h3>Notificaciones</h3>
                                <p>3 nuevas notificaciones</p>
                                <a href="#" class="view-notifications">Ver ahora</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Aquí puedes agregar tu lógica JavaScript para cargar datos dinámicos
            console.log('Panel de Control GEPROC GP cargado');
        });
    </script>
</body>
</html>