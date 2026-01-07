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
    <link rel="stylesheet" href="{{ asset('css/estilos_profesores/edit_semestres.css') }}">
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

        <div class="main-background">
            <main class="container mt-4 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="text-primary">{{ $titulo }}</h1>
                    <a href="{{ route('profesores.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-1"></i> Volver
                    </a>
                </div>

                <!-- Información del profesor -->
                <div class="card shadow-sm mb-4 content-card">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-info-circle me-2"></i>Información del profesor
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Nombre:</strong> {{ $profesor->nombre_completo }}</p>
                                <p><strong>Clave:</strong> {{ $profesor->clave_empleado }}</p>
                                <p><strong>Carrera:</strong> {{ $profesor->carrera_adscrito }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Fecha contratación:</strong> {{ $profesor->fecha_contratacion->format('d/m/Y') }}</p>
                                <p><strong>Fecha de Trabajo Actual:</strong> {{ \Carbon\Carbon::parse($profesor->fecha_actual)->format('d/m/Y') }}</p>
                                <p><strong>Antigüedad del Maestro:</strong> {{ $profesor->antiguedad_formateada }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Panel principal de semestres -->
                <div class="card shadow-sm border-warning content-card">
                    <div class="card-header bg-warning text-dark">
                        <i class="fas fa-calendar-alt me-2"></i>Selección de semestres trabajados ({{ $profesor->fecha_contratacion->format('Y') }} - {{ \Carbon\Carbon::parse($profesor->fecha_actual)->format('Y') }})
                    </div>
                    <div class="card-body">
                        <!-- Instrucciones -->
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Instrucciones:</strong> Marque los semestres completos trabajados por el profesor.
                            Cada año tiene 2 semestres: Enero-Junio y Agosto-Diciembre.
                        </div>

                        <!-- Guía de uso -->
                        <div class="alert alert-light">
                            <h5 class="text-primary"><i class="fas fa-question-circle me-2"></i>¿Cómo usar este sistema?</h5>
                            <ol class="mt-2">
                                <li>Los años se agrupan automáticamente en períodos de 10 años para mejor visualización</li>
                                <li>Use los botones de navegación para moverse entre los diferentes períodos</li>
                                <li>Haga clic en cada semestre que el profesor haya trabajado completo</li>
                                <li>Los semestres seleccionados se marcarán en color verde</li>
                                <li>Presione "Calcular antigüedad" para obtener el resultado final</li>
                                <li>Puede modificar las selecciones y recalcular cuantas veces necesite</li>
                            </ol>
                            
                            <div class="mt-3 p-3 bg-white rounded border">
                                <h6><i class="fas fa-lightbulb me-2"></i>Sobre el paginado por períodos:</h6>
                                <p class="mb-1">El sistema divide automáticamente los años en grupos de 10 para facilitar la selección:</p>
                                <ul class="mb-0">
                                    <li>Período 1: {{ $periods[0]['start'] }}-{{ $periods[0]['end'] }}</li>
                                    @if(count($periods) > 1)
                                        <li>Período 2: {{ $periods[1]['start'] }}-{{ $periods[1]['end'] }}</li>
                                    @endif
                                    @if(count($periods) > 2)
                                        <li>Y así sucesivamente...</li>
                                    @endif
                                </ul>
                            </div>
                        </div>

                        @if(session('resultado'))
                        <div class="alert alert-success resultado-antiguedad">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Resultados:</strong><br>
                            Antigüedad calculada: {{ session('resultado')['antigüedad_formateada'] ?? $profesor->antiguedad_formateada }}<br>
                            Semestres completos: {{ session('resultado')['semestres_completos'] ?? count($profesor->semestres_seleccionados ?? []) }}
                        </div>
                        @endif

                        <form method="POST" action="{{ route('profesores.semestres.update', $profesor->id) }}" id="form-semestres">
                            @csrf
                            
                            <!-- Controles de paginación por períodos -->
                            <div class="period-controls mb-4">
                                @if($currentPage > 0)
                                <button type="button" class="btn btn-outline-primary prev-period" onclick="changePeriod(-1)">
                                    <i class="fas fa-chevron-left"></i> Período anterior
                                </button>
                                @else
                                <button type="button" class="btn btn-outline-secondary" disabled>
                                    <i class="fas fa-chevron-left"></i> Período anterior
                                </button>
                                @endif
                                
                                <span class="current-period mx-3">
                                    Años {{ $periods[$currentPage]['start'] }} - {{ $periods[$currentPage]['end'] }}
                                </span>
                                
                                @if($currentPage < count($periods) - 1)
                                <button type="button" class="btn btn-outline-primary next-period" onclick="changePeriod(1)">
                                    Período siguiente <i class="fas fa-chevron-right"></i>
                                </button>
                                @else
                                <button type="button" class="btn btn-outline-secondary" disabled>
                                    Período siguiente <i class="fas fa-chevron-right"></i>
                                </button>
                                @endif
                            </div>
                            
                            <!-- Grid de semestres -->
                            <div class="semestres-grid">
                                @foreach($anos as $anoData)
                                <div class="ano-card">
                                    <div class="ano-header">
                                        Año {{ $anoData['ano'] }}
                                    </div>
                                    <div class="semestres-container">
                                        <!-- Semestre 1: Enero-Junio -->
                                        <div class="semestre-card {{ $anoData['semestre1']['seleccionado'] ? 'selected' : '' }}"
                                             onclick="toggleSemestre('semestre_{{ $anoData['semestre1']['id'] }}')">
                                            <input type="checkbox" 
                                                   id="semestre_{{ $anoData['semestre1']['id'] }}" 
                                                   name="semestres[]" 
                                                   value="{{ $anoData['semestre1']['id'] }}"
                                                   class="form-check-input"
                                                   {{ $anoData['semestre1']['seleccionado'] ? 'checked' : '' }}>
                                            <div class="semestre-content">
                                                <h5>Primer Semestre</h5>
                                                <p>Ene - Jun</p>
                                                <i class="fas fa-calendar-check"></i>
                                            </div>
                                        </div>
                                        
                                        <!-- Semestre 2: Agosto-Diciembre -->
                                        <div class="semestre-card {{ $anoData['semestre2']['seleccionado'] ? 'selected' : '' }}"
                                             onclick="toggleSemestre('semestre_{{ $anoData['semestre2']['id'] }}')">
                                            <input type="checkbox" 
                                                   id="semestre_{{ $anoData['semestre2']['id'] }}" 
                                                   name="semestres[]" 
                                                   value="{{ $anoData['semestre2']['id'] }}"
                                                   class="form-check-input"
                                                   {{ $anoData['semestre2']['seleccionado'] ? 'checked' : '' }}>
                                            <div class="semestre-content">
                                                <h5>Segundo Semestre</h5>
                                                <p>Ago - Dic</p>
                                                <i class="fas fa-calendar-check"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <!-- Campos ocultos para mantener todos los semestres -->
                            @foreach($todosAnos as $anoData)
                            @if($anoData['semestre1']['seleccionado'])
                            <input type="hidden" name="semestres[]" value="{{ $anoData['semestre1']['id'] }}">
                            @endif
                            @if($anoData['semestre2']['seleccionado'])
                            <input type="hidden" name="semestres[]" value="{{ $anoData['semestre2']['id'] }}">
                            @endif
                            @endforeach

                            <!-- Botones de acción -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                <button type="submit" class="btn btn-success me-md-2">
                                    <i class="fas fa-calculator me-1"></i> Calcular antigüedad
                                </button>
                                <a href="{{ route('profesores.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i> Cancelar
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Función para alternar semestre al hacer clic en la tarjeta
        function toggleSemestre(id) {
            const checkbox = document.getElementById(id);
            checkbox.checked = !checkbox.checked;
            
            // Actualizar estilo visual
            const card = checkbox.closest('.semestre-card');
            if (checkbox.checked) {
                card.classList.add('selected');
            } else {
                card.classList.remove('selected');
            }
        }
        
        // Función para cambiar de período
        function changePeriod(direction) {
            const form = document.createElement('form');
            form.method = 'GET';
            form.action = window.location.href.split('?')[0];
            
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'page';
            input.value = {{ $currentPage }} + direction;
            form.appendChild(input);
            
            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>