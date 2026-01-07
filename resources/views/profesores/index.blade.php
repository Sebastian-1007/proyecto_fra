<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $titulo }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/estilos_profesores/index.css') }}">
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
                <div class="container-fluid">
                    <h1 class="main-title"><i class="fas fa-user-tie me-2"></i>{{ $titulo }}</h1>
                    
                    @if(session('exito'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle me-2"></i>{{ session('exito') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-users me-2"></i>Registro de profesores</span>
                                <a href="{{ route('profesores.create') }}" class="btn btn-light btn-sm">
                                    <i class="fas fa-plus me-1"></i> Nuevo
                                </a>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-sm">
                                    <thead class="table-dark">
                                        <tr>
                                            <th><i class="fas fa-user me-1"></i> Nombre</th>
                                            <th><i class="fas fa-id-card me-1"></i> Clave</th>
                                            <th><i class="fas fa-graduation-cap me-1"></i> Carrera</th>
                                            <th><i class="fas fa-calendar-day me-1"></i> Fecha Contratación</th>
                                            <th><i class="fas fa-calendar-check me-1"></i> Fecha Actual</th>
                                            <th><i class="fas fa-history me-1"></i> Antigüedad</th>
                                            <th><i class="fas fa-cogs me-1"></i> Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($profesores as $profesor)
                                        <tr>
                                            <td>{{ $profesor->nombre_completo }}</td>
                                            <td>{{ $profesor->clave_empleado }}</td>
                                            <td>{{ $profesor->carrera_adscrito }}</td>
                                            <td>{{ $profesor->fecha_contratacion->format('d/m/Y') }}</td>
                                            <td>{{ $profesor->fecha_actual->format('d/m/Y') }}</td>
                                            <td>
                                                @if($profesor->antiguedad_formateada)
                                                    <span class="badge bg-info">{{ $profesor->antiguedad_formateada }}</span>
                                                @else
                                                    <span class="text-muted">No calculada</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group" aria-label="Acciones del profesor">
                                                    <a href="{{ route('profesores.semestres.edit', $profesor->id) }}" 
                                                       class="btn btn-semestre {{ $profesor->antiguedad_formateada ? 'btn-outline-secondary' : 'btn-warning' }}" 
                                                       title="{{ $profesor->antiguedad_formateada ? 'Semestres ya editados' : 'Editar semestres (requerido para calcular antigüedad)' }}">
                                                        <i class="fas fa-calendar-alt"></i>
                                                        @if(!$profesor->antiguedad_formateada)
                                                            <span class="required-badge">!</span>
                                                        @endif
                                                    </a>
                                                    <a href="{{ route('profesores.edit', $profesor->id) }}" 
                                                       class="btn btn-outline-success" title="Editar datos básicos">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="{{ route('profesores.show', $profesor->id) }}" 
                                                       class="btn btn-outline-primary" title="Ver detalles">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <form action="{{ route('profesor_destroy', $profesor->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger" title="Eliminar" 
                                                                onclick="return confirm('¿Estás seguro de eliminar este profesor?')">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Información sobre los campos -->
                            <div class="mt-4 p-3 bg-light rounded">
                                <h5 class="mb-3"><i class="fas fa-info-circle text-primary me-2"></i>Información sobre los campos</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li class="mb-2"><strong><i class="fas fa-user text-secondary me-2"></i>Nombre:</strong> Nombre completo del profesor.</li>
                                            <li class="mb-2"><strong><i class="fas fa-id-card text-secondary me-2"></i>Clave:</strong> Identificador único del empleado.</li>
                                            <li class="mb-2"><strong><i class="fas fa-graduation-cap text-secondary me-2"></i>Carrera:</strong> Departamento o área a la que pertenece el profesor.</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li class="mb-2"><strong><i class="fas fa-calendar-day text-secondary me-2"></i>Fecha de Contratación:</strong> Fecha inicial de contratación del profesor.</li>
                                            <li class="mb-2"><strong><i class="fas fa-calendar-check text-secondary me-2"></i>Fecha Actual Laborando:</strong> Fecha hasta la cual se calcula la antigüedad.</li>
                                            <li class="mb-2"><strong><i class="fas fa-history text-secondary me-2"></i>Antigüedad:</strong> Tiempo total de servicio calculado en años, meses y días.</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="alert alert-warning mt-3">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>Nota importante:</strong> Para calcular correctamente la antigüedad, es necesario editar los semestres trabajados por cada profesor usando el botón <span class="badge bg-warning text-dark"><i class="fas fa-calendar-alt me-1"></i>Editar semestres</span>.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Activar tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
</body>
</html>