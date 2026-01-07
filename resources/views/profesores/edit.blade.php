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
    <link rel="stylesheet" href="{{ asset('css/estilos_profesores/edit.css') }}">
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
            <div class="container compact-form">
                <div class="edit-professor-header">
                    <h1 class="edit-title">{{ $titulo }}</h1>
                    <p class="edit-description">Complete el formulario para actualizar la información del profesor</p>
                </div>
                
                @if(session('exito'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i>{{ session('exito') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any()))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="card edit-card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-edit me-2"></i>Editar datos del profesor
                    </div>
                    
                    <div class="card-body">
                        <form action="{{ route('profesores.update', $profesor->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="nombre_completo" class="form-label">Nombre completo</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" class="form-control @error('nombre_completo') is-invalid @enderror" 
                                               id="nombre_completo" name="nombre_completo" 
                                               value="{{ old('nombre_completo', $profesor->nombre_completo) }}" required>
                                        @error('nombre_completo')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="clave_empleado" class="form-label">Clave de empleado</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                        <input type="text" class="form-control @error('clave_empleado') is-invalid @enderror" 
                                               id="clave_empleado" name="clave_empleado" 
                                               value="{{ old('clave_empleado', $profesor->clave_empleado) }}" required>
                                        @error('clave_empleado')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="edad" class="form-label">Edad</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text"><i class="fas fa-birthday-cake"></i></span>
                                        <input type="number" class="form-control @error('edad') is-invalid @enderror" 
                                               id="edad" name="edad" 
                                               value="{{ old('edad', $profesor->edad) }}" min="18" required>
                                        @error('edad')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="carrera_adscrito" class="form-label">Carrera adscrito</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text"><i class="fas fa-graduation-cap"></i></span>
                                        <input type="text" class="form-control @error('carrera_adscrito') is-invalid @enderror" 
                                               id="carrera_adscrito" name="carrera_adscrito" 
                                               value="{{ old('carrera_adscrito', $profesor->carrera_adscrito) }}" required>
                                        @error('carrera_adscrito')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="fecha_contratacion" class="form-label">Fecha de contratación</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                        <input type="date" class="form-control @error('fecha_contratacion') is-invalid @enderror" 
                                               id="fecha_contratacion" name="fecha_contratacion" 
                                               value="{{ old('fecha_contratacion', $profesor->fecha_contratacion->format('Y-m-d')) }}" required>
                                        @error('fecha_contratacion')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="fecha_actual" class="form-label">Fecha actual laborando</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text"><i class="fas fa-calendar-check"></i></span>
                                        <input type="date" class="form-control @error('fecha_actual') is-invalid @enderror" 
                                               id="fecha_actual" name="fecha_actual" 
                                               value="{{ old('fecha_actual', $profesor->fecha_actual->format('Y-m-d')) }}" required>
                                        @error('fecha_actual')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('profesores.index') }}" class="btn btn-back btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i> Regresar
                                </a>
                                <button type="submit" class="btn btn-save btn-sm">
                                    <i class="fas fa-save me-1"></i> Guardar cambios
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Sección de información sobre la edición -->
                <div class="edit-info-section mt-3">
                    <div class="card info-card">
                        <div class="card-header bg-info text-white py-2">
                            <i class="fas fa-info-circle me-2"></i>¿Cómo funciona la edición?
                        </div>
                        <div class="card-body py-2">
                            <ul class="info-list">
                                <li><i class="fas fa-check-circle text-success me-2"></i>Los datos se validan automáticamente</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i>Se verifica que no existan duplicados</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i>Se actualiza el registro en la base de datos</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>