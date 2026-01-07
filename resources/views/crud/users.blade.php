<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GEPROC - User Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/users.css">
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
            <!-- Content Area -->
            <div class="content-area">
                <div class="content-header">
                    <h2 class="content-title">
                        <i class="fas fa-users"></i> Gestión de Usuarios
                    </h2>
                    <button onclick="window.location.href='{{ route('register') }}'" class="add-user-btn">
                        <i class="fas fa-plus"></i> Nuevo Usuario
                    </button>
                </div>
                
                <!-- Stats Cards -->
                <div class="stats-container">
                    <div class="stat-card">
                        <div class="stat-icon users-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-value">{{ count($users) }}</div>
                        <div class="stat-label">Usuarios Totales</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon active-icon">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div class="stat-value">{{ count($users) }}</div>
                        <div class="stat-label">Usuarios Activos</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon inactive-icon">
                            <i class="fas fa-user-clock"></i>
                        </div>
                        <div class="stat-value">0</div>
                        <div class="stat-label">Usuarios Inactivos</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon admins-icon">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div class="stat-value">1</div>
                        <div class="stat-label">Administradores</div>
                    </div>
                </div>
                
                <!-- User Notes -->
                <div class="user-notes">
                    <div class="notes-header">
                        <i class="fas fa-info-circle"></i>
                        <h3>Notas Importantes</h3>
                    </div>
                    <div class="notes-content">
                        <ul class="notes-list">
                            <li>El sistema muestra todos los usuarios registrados en la plataforma.</li>
                            <li>Para eliminar un usuario, utiliza el botón "Borrar" (esta acción no se puede deshacer).</li>
                            <li>Los usuarios inactivos no pueden acceder al sistema pero su información se mantiene.</li>
                            <li>Para crear un nuevo usuario, haz clic en el botón "Nuevo Usuario" en la parte superior.</li>
                        </ul>
                    </div>
                </div>
                
                <!-- User Table -->
                <div class="user-table-container">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Correo Electrónico</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>                   
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('users_borrar', ['id' => $user->id]) }}" class="action-btn delete-btn" onclick="return confirm('¿Seguro que deseas borrar este usuario?')">
                                            <i class="fas fa-trash"></i> Borrar
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody> 
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>