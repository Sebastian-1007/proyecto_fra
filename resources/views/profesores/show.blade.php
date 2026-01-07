<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $titulo }}</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/estilos_profesores/show.css') }}">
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

        <main class="geproc-main">
            <div class="container mt-2"> <!-- Reducido de mt-4 a mt-2 -->
                <div class="d-flex justify-content-between align-items-center mb-2"> <!-- Reducido de mb-4 a mb-2 -->
                    <h2 class="compact-title">{{ $titulo }}</h2> <!-- Cambiado de h1 a h2 -->
                    <a href="{{ route('profesores.index') }}" class="btn btn-sm btn-outline-primary compact-btn"> <!-- Añadido btn-sm -->
                        <i class="fas fa-arrow-left me-1 small-icon"></i> Volver al listado
                    </a>
                </div>
                
                @if(session('exito'))
                    <div class="alert alert-success alert-dismissible fade show small-alert"> <!-- Añadido small-alert -->
                        <i class="fas fa-check-circle me-2"></i>{{ session('exito') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="row g-3"> <!-- Reducido de g-4 a g-3 -->
                    <div class="col-md-6">
                        <div class="card compact-card shadow-sm"> <!-- Añadido compact-card -->
                            <div class="card-header bg-primary text-white py-2"> <!-- Reducido padding -->
                                <i class="fas fa-user-tie me-2"></i>Datos personales
                            </div>
                            <div class="card-body p-2"> <!-- Reducido padding -->
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item compact-list-item"> <!-- Añadido compact-list-item -->
                                        <strong>Nombre completo:</strong> {{ $profesor->nombre_completo }}
                                    </li>
                                    <li class="list-group-item compact-list-item">
                                        <strong>Clave de empleado:</strong> {{ $profesor->clave_empleado }}
                                    </li>
                                    <li class="list-group-item compact-list-item">
                                        <strong>Edad:</strong> {{ $profesor->edad }} años
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card compact-card shadow-sm">
                            <div class="card-header bg-primary text-white py-2">
                                <i class="fas fa-briefcase me-2"></i>Datos laborales
                            </div>
                            <div class="card-body p-2">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item compact-list-item">
                                        <strong>Carrera:</strong> {{ $profesor->carrera_adscrito }}
                                    </li>
                                    <li class="list-group-item compact-list-item">
                                        <strong>Fecha de contratación:</strong> 
                                        {{ $profesor->fecha_contratacion->format('d/m/Y') }}
                                    </li>
                                    <li class="list-group-item compact-list-item">
                                        <strong>Antigüedad:</strong> 
                                        @if($profesor->antiguedad_formateada)
                                            <span class="badge bg-primary small-badge">{{ $profesor->antiguedad_formateada }}</span>
                                        @else
                                            <span class="text-muted">No calculada</span>
                                        @endif
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                @if($profesor->semestres_seleccionados)
                <div class="card compact-card shadow-sm mt-3"> <!-- Reducido de mt-4 a mt-3 -->
                    <div class="card-header bg-info text-white py-2">
                        <i class="fas fa-calendar-check me-2"></i>Detalle de antigüedad
                    </div>
                    <div class="card-body p-2">
                        <div class="alert alert-info mb-3 small-alert"> <!-- Reducido mb-4 a mb-3 -->
                            <i class="fas fa-info-circle me-2"></i> El botón "Ver/Modificar semestres" permite visualizar y editar los semestres trabajados por el profesor, los cuales se utilizan para calcular su antigüedad exacta en la institución.
                        </div>
                        <div class="table-responsive compact-table"> <!-- Añadido compact-table -->
                            <table class="table table-hover table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center small-th">Semestres trabajados</th> <!-- Añadido small-th -->
                                        <th class="text-center small-th">Total de meses</th>
                                        <th class="text-center small-th">Equivalencia</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center">{{ count($profesor->semestres_seleccionados) }}</td>
                                        <td class="text-center">{{ $profesor->total_meses }}</td>
                                        <td class="text-center">{{ $profesor->antiguedad_formateada }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif

                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-3"> <!-- Reducido de mt-4 a mt-3 -->
                    <a href="{{ route('profesores.semestres.edit', $profesor->id) }}" 
                       class="btn btn-sm btn-warning me-md-2"> <!-- Añadido btn-sm -->
                        <i class="fas fa-calendar-alt me-1 small-icon"></i>
                        {{ $profesor->semestres_seleccionados ? 'Modificar semestres' : 'Seleccionar semestres' }}
                    </a>
                    <a href="{{ route('profesores.edit', $profesor->id) }}" class="btn btn-sm btn-secondary me-md-2"> <!-- Añadido btn-sm -->
                        <i class="fas fa-edit me-1 small-icon"></i> Editar datos
                    </a>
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