<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados de Cálculos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
         <link rel="stylesheet" href="css/resultado.css">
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

            <div class="geproc-content">
                <div class="calculator-container">
                    
                    @if($calculation_type === 'promedios')
                        <h1 class="calculator-title">Resultado del Promedio</h1>
                        <div class="mt-4">
                        <a href="{{ route('history') }}" class="btn btn-secondary"> <i class="fas fa-history me-2"></i>Ver Historial de Cálculos</a>
                    </div>
                        <div class="result-container">
                            <h3 class="result-title">Datos del Estudiante</h3>
                            
                            <div class="result-grid">
                                <div class="result-item">
                                    <span class="result-label">Nombre:</span>
                                    <span class="result-value">{{ $student_name }}</span>
                                </div>
                                
                                <div class="result-item">
                                    <span class="result-label">Matrícula:</span>
                                    <span class="result-value">{{ $student_id }}</span>
                                </div>
                                
                                <div class="result-item">
                                    <span class="result-label">Carrera:</span>
                                    <span class="result-value">{{ $career }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="result-container mt-4">
                            <h3 class="result-title">Calificaciones</h3>
                            
                            <div class="result-grid">
                                @foreach($grades as $index => $grade)
                                    <div class="result-item">
                                        <span class="result-label">Calif. {{ $index + 1 }}:</span>
                                        <span class="result-value">{{ number_format($grade, 2) }}</span>
                                    </div>
                                @endforeach
                            </div>
                            
                            <div class="average-display">
                                <div class="average-circle">
                                    <span class="average-number">{{ number_format($average, 2) }}</span>
                                    <span class="average-text">Promedio Final</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="{{ route('averages.calculate') }}" class="btn btn-primary btn-calculate">
                                <i class="fas fa-calculator"></i> Calcular Otro Promedio
                            </a>
                        </div>

                    @elseif($calculation_type === 'nomina')
                        <h1 class="calculator-title">Resultado de Nómina</h1>
                        
                        <div class="nomina-header">
                            <div class="company-info">
                                <h2>GEPROC GP</h2>
                                <p>Sistema de Gestión de Nómina</p>
                            </div>
                            <div class="nomina-periodo">
                                <p class="nomina-date">Fecha: {{ date('d/m/Y') }}</p>
                                <p class="nomina-id">ID Recibo: #{{ substr(md5(uniqid()), 0, 8) }}</p>
                            </div>
                        </div>
                        
                        <div class="result-container">
                            <h3 class="result-title">Datos del Empleado</h3>
                            
                            <div class="result-grid">
                                <div class="result-item">
                                    <span class="result-label">ID Empleado:</span>
                                    <span class="result-value">{{ $employee_data['employee_id'] }}</span>
                                </div>
                                <div class="result-item">
                                    <span class="result-label">Nombre:</span>
                                    <span class="result-value">{{ $employee_data['employee_name'] }}</span>
                                </div>
                                <div class="result-item">
                                    <span class="result-label">Departamento:</span>
                                    <span class="result-value">{{ ucfirst($employee_data['department']) }}</span>
                                </div>
                                <div class="result-item">
                                    <span class="result-label">Puesto:</span>
                                    <span class="result-value">{{ $employee_data['position'] }}</span>
                                </div>
                                <div class="result-item">
                                    <span class="result-label">Fecha Ingreso:</span>
                                    <span class="result-value">{{ $employee_data['hire_date'] }}</span>
                                </div>
                                <div class="result-item">
                                    <span class="result-label">Periodo Pago:</span>
                                    <span class="result-value">{{ $employee_data['payment_period'] === 'quincenal' ? 'Quincenal' : 'Mensual' }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="result-container mt-4">
                            <h3 class="result-title">Desglose de Pago</h3>
                            
                            <div class="nomina-detalle">
                                <div class="nomina-conceptos">
                                    <div class="nomina-concepto ingreso">
                                        <span class="concepto-label">Salario Base:</span>
                                        <span class="concepto-monto">${{ number_format($base_salary, 2) }}</span>
                                    </div>
                                    <div class="nomina-concepto ingreso">
                                        <span class="concepto-label">Horas Extras:</span>
                                        <span class="concepto-monto">${{ number_format($overtime_pay, 2) }}</span>
                                    </div>
                                    <div class="nomina-concepto ingreso">
                                        <span class="concepto-label">Bonificaciones:</span>
                                        <span class="concepto-monto">${{ number_format($bonuses, 2) }}</span>
                                    </div>
                                </div>
                                
                                <div class="nomina-conceptos">
                                    <div class="nomina-concepto deduccion">
                                        <span class="concepto-label">Deducciones:</span>
                                        <span class="concepto-monto">${{ number_format($deductions, 2) }}</span>
                                    </div>
                                </div>
                                
                                <div class="nomina-total">
                                    <span class="total-label">Salario Neto:</span>
                                    <span class="total-monto">${{ number_format($net_salary, 2) }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="result-container mt-4">
                            <h3 class="result-title">Información de Pago</h3>
                            
                            <div class="result-grid">
                                <div class="result-item">
                                    <span class="result-label">Método de Pago:</span>
                                    <span class="result-value">{{ ucfirst($employee_data['payment_method']) }}</span>
                                </div>
                                <div class="result-item">
                                    <span class="result-label">Fecha de Pago:</span>
                                    <span class="result-value">{{ $employee_data['payment_date'] }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="nomina-footer">
                            <div class="nomina-actions">
                                <a href="{{ route('averages.calculate') }}" class="btn btn-primary">
                                    <i class="fas fa-calculator"></i> Nuevo Cálculo
                                </a>
                                <button class="btn btn-success">
                                    <i class="fas fa-print"></i> Imprimir Recibo
                                </button>
                                <button class="btn btn-secondary" id="btn-download-pdf">
                                    <i class="fas fa-file-pdf"></i> Descargar PDF
                                </button>
                            </div>
                            <div class="nomina-signature">
                                <div class="signature-line"></div>
                                <p class="signature-text">Firma del Responsable</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    <script>
        document.getElementById('btn-download-pdf').addEventListener('click', function() {
            // Aquí iría la lógica para generar PDF
            alert('Función de descarga de PDF será implementada');
        });
    </script>
</body>
</html>