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
    <link rel="stylesheet" href="{{ asset('css/estilos_profesores/create.css') }}">
</head>
<body>
    <div class="geproc-container">
        <!-- Fondo transparente con efecto de vidrio -->
        <div class="background-glass"></div>
        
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

        <div class="geproc-main">
            <main class="geproc-content">
                <div class="content-wrapper">
                    <div class="page-header d-flex justify-content-between align-items-center mb-3">
                        <h1>{{ $titulo }}</h1>
                        <a href="{{ route('profesores.index') }}" class="btn btn-submit">
                            <i class="fas fa-arrow-left me-1"></i> Volver al listado
                        </a>
                    </div>

                    <div class="form-note mb-3">
                        <i class="fas fa-info-circle me-2"></i>
                        Complete este formulario para registrar un nuevo profesor en el sistema.
                    </div>

                    <div class="form-container">
                        <div class="form-card">
                            <div class="card-header">
                                <i class="fas fa-user-plus me-2"></i> Datos del nuevo profesor
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('profesores.store') }}">
                                    @csrf
                                    
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="nombre_completo" class="form-label">Nombre completo</label>
                                            <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" required autofocus>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="clave_empleado" class="form-label">Clave de empleado</label>
                                            <input type="text" class="form-control" id="clave_empleado" name="clave_empleado" required>
                                        </div>
                                        
                                        <div class="col-md-4">
                                            <label for="edad" class="form-label">Edad</label>
                                            <input type="number" class="form-control" id="edad" name="edad" min="18" required>
                                        </div>
                                        
                                        <div class="col-md-4">
                                            <label for="carrera_adscrito" class="form-label">Carrera adscrito</label>
                                            <input type="text" class="form-control" id="carrera_adscrito" name="carrera_adscrito" required>
                                        </div>
                                        
                                        <div class="col-md-4">
                                            <label for="fecha_contratacion" class="form-label">Fecha de contratación</label>
                                            <input type="date" class="form-control" id="fecha_contratacion" name="fecha_contratacion" required>
                                        </div>
                                        
                                        <div class="col-md-4">
                                            <label for="fecha_actual" class="form-label">Fecha actual</label>
                                            <input type="date" class="form-control" id="fecha_actual" name="fecha_actual" required>
                                        </div>
                                    </div>
                                    
                                    <div class="form-actions mt-4">
                                        <button type="reset" class="btn btn-reset">
                                            <i class="fas fa-eraser me-1"></i> Limpiar
                                        </button>
                                        <button type="submit" class="btn btn-submit">
                                            <i class="fas fa-save me-1"></i> Guardar
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>