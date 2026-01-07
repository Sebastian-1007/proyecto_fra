<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema GEPROC - Gestión de Contratos</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="css/geproc.css">
</head>
<body>
    <div class="login-container">
        <div class="info-section">
            <h1>Sistema <span>GEPROC</span></h1>
            <p>La solución integral para la gestión eficiente de contratos en su organización. Optimice procesos, reduzca tiempos y mantenga el control total de sus documentos contractuales.</p>
            
            <div class="features">
                <div class="feature">
                    <i class="fas fa-file-contract"></i>
                    <span>Gestión centralizada de contratos</span>
                </div>
                <div class="feature">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Seguimiento de vencimientos y renovaciones</span>
                </div>
                <div class="feature">
                    <i class="fas fa-bell"></i>
                    <span>Alertas automáticas y notificaciones</span>
                </div>
                <div class="feature">
                    <i class="fas fa-chart-bar"></i>
                    <span>Informes y análisis personalizados</span>
                </div>
            </div>
        </div>
        
        <div class="login-section">
            <div class="logo-container">
                
                <h2>Acceso al Sistema</h2>
                <p>Ingrese con sus credenciales</p>
            </div>
            
            <div class="desktop-menu">
                <a href="{{ route('login') }}">Iniciar Sesión</a>
            </div>
            
            <div class="additional-info">
                <p><i class="fas fa-info-circle"></i> ¿Problemas para acceder? Contacte al administrador</p>
            </div>
        </div>
    </div>
</body>
</html>