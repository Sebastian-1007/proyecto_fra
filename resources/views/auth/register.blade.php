<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario | MarketingPro</title>
    <link href="{{ asset('css/register.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap CSS (solo para los formularios) -->
    <link rel="stylesheet" href="css/register.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Contenido principal -->
    <main class="register-main">
        <div class="register-container">
            <div class="register-header">
                <h2>Crear una nueva cuenta</h2>
                <p>Únete a nuestra comunidad y accede a todos los recursos</p>
            </div>
            
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="register-form">
                @csrf

                <div class="form-group">
                    <label for="name">Nombre completo</label>
                    <div class="input-with-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" id="name" name="name" 
                               value="{{ old('name') }}" required autofocus
                               placeholder="Ingresa tu nombre completo">
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <div class="input-with-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" 
                               value="{{ old('email') }}" required
                               placeholder="tucorreo@ejemplo.com">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" 
                               name="password" required
                               placeholder="Mínimo 8 caracteres">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirmar contraseña</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password_confirmation" 
                               name="password_confirmation" required
                               placeholder="Repite tu contraseña">
                    </div>
                </div>

                <button type="submit" class="register-button">
                    <i class="fas fa-user-plus"></i> Registrar
                </button>

                <div class="register-button1">
                <a href="{{ route('login') }}">¿Ya tienes cuenta? Inicia sesión</a>
                </div>

            </form>
        </div>
    </main>


</body>
</html>