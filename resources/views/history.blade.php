<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Promedios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="{{ asset('css/historial.css') }}">
    <style>
        /* Estilos personalizados para la paginación */
        .pagination {
            justify-content: flex-end;
            margin: 0;
        }
        .pagination .page-item .page-link {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            margin: 0 2px;
            border-radius: 4px;
        }
        .pagination-info {
            font-size: 0.875rem;
            color: #6c757d;
        }
        /* Estilo para el botón de eliminar */
        .btn-delete {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
    </style>
</head>
<body>
    <div class="geproc-container">
        <header class="geproc-header">
            <div class="header-content">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="img-logo">
                <h1 class="system-title">GEPROC</h1>
                <div class="user-info">
                    <span class="user-name">{{ Auth::user()->name }}</span>
                    <div class="user-avatar"><i class="fas fa-user-circle"></i></div>
                    <form method="POST" action="{{ route('logout') }}" class="logout-form">
                        @csrf
                        <button type="submit" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</button>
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

            <div class="history-content-container">
                <header class="history-header">
                    <h1 class="history-title"><i class="fas fa-history me-2"></i>Historial de Cálculos</h1>
                    <p class="history-subtitle">Consulta todos los cálculos realizados anteriormente</p>
                </header>
                
                <section class="history-content">
                    <div class="table-responsive">
                        <table class="table history-table">
                            <thead>
                                <tr>
                                    <th scope="col"><i class="fas fa-calendar-alt me-1"></i> Fecha</th>
                                    <th scope="col"><i class="fas fa-user-graduate me-1"></i> Docente</th>
                                    <th scope="col"><i class="fas fa-id-card me-1"></i> Matrícula</th>
                                    <th scope="col"><i class="fas fa-university me-1"></i> Carrera</th>
                                    <th scope="col"><i class="fas fa-graduation-cap me-1"></i> Calificaciones</th>
                                    <th scope="col"><i class="fas fa-calculator me-1"></i> Promedio</th>
                                    <th scope="col"><i class="fas fa-trash-alt me-1"></i> Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($grades as $grade)
                                <tr class="history-row">
                                    <td data-label="Fecha">
                                        <span class="badge bg-primary rounded-pill">{{ $grade->created_at->format('d/m/Y') }}</span>
                                        <small class="text-muted d-block">{{ $grade->created_at->format('H:i') }}</small>
                                    </td>
                                    <td data-label="Estudiante">{{ $grade->student_name }}</td>
                                    <td data-label="Matrícula"><code>{{ $grade->student_id }}</code></td>
                                    <td data-label="Carrera">{{ $grade->career }}</td>
                                    <td data-label="Calificaciones">
                                        <div class="grades-container">
                                            <ul class="grade-list">
                                                @foreach($grade->grades as $g)
                                                <li class="grade-item">
                                                    <span class="grade-value">{{ $g }}</span>
                                                    <span class="grade-bar" style="width: {{ ($g/10)*100 }}%"></span>
                                                </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </td>
                                    <td data-label="Promedio" class="average-cell">
                                        <div class="average-badge">
                                            {{ number_format($grade->average, 2) }}
                                            @if($grade->average >= 6)
                                            <i class="fas fa-check-circle text-success ms-1"></i>
                                            @else
                                            <i class="fas fa-exclamation-circle text-warning ms-1"></i>
                                            @endif
                                        </div>
                                    </td>
                                    <td data-label="Acción">
                                        <form action="{{ route('promedio_borrar', $grade->id) }}" method="POST" class="d-inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm btn-delete">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="empty-message text-center py-5">
                                        <i class="fas fa-inbox fa-3x mb-3 text-muted"></i>
                                        <h4 class="text-muted">No hay registros de cálculos aún</h4>
                                        <a href="{{ route('calculadora') }}" class="btn btn-primary mt-3">
                                            <i class="fas fa-calculator me-1"></i> Realizar un cálculo
                                        </a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($grades->count())
                    <footer class="history-footer">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <p class="pagination-info mb-0">
                                    Mostrando {{ $grades->firstItem() }} a {{ $grades->lastItem() }} de {{ $grades->total() }} registros
                                </p>
                            </div>
                            <div class="col-md-6">
                                <nav aria-label="Page navigation">
                                    <ul class="pagination pagination-sm justify-content-end mb-0">
                                        {{ $grades->onEachSide(1)->links('pagination::bootstrap-4') }}
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </footer>
                    @endif
                </section>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Función para confirmar eliminación con SweetAlert
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                Swal.fire({
                    title: '¿Estás seguro?',
                    text: "¡No podrás revertir esta acción!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Sí, borrar',
                    cancelButtonText: 'Cancelar',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // Opcional: Mostrar mensaje de éxito si existe en la sesión
        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false
        });
        @endif
    </script>
</body>
</html>