<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Cálculos Académicos y Nómina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/calculator.css">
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
            <div class="geproc-content">
                <div class="calculator-container">
                    <h1 class="calculator-title">Calculos y Promedioss</h1>
                    
                    <!-- Sección de Notas del Sistema -->
                    <div class="system-notes">
                        <h3><i class="fas fa-info-circle"></i> ¿Cómo funciona el sistema?</h3>
                        <ul>
                            <li><strong>Promedios Académicos:</strong> Ingresa las calificaciones del estudiante y el sistema calculará automáticamente el promedio. Puedes agregar o eliminar campos de calificación según necesites.</li>
                            <li><strong>Cálculo de Nómina:</strong> Completa los datos del empleado, horas trabajadas y conceptos de pago. El sistema calculará el salario neto considerando bonificaciones y deducciones.</li>
                            <li>Los resultados se mostrarán inmediatamente después de hacer clic en el botón calcular.</li>
                            <li>Todos los campos marcados con * son obligatorios.</li>
                        </ul>
                    </div>
                    
                    <!-- Selector de Tipo de Cálculo -->
                    <div class="calculation-type mb-4">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-primary active" id="btn-promedios" onclick="showForm('promedios')">
                                <i class="fas fa-calculator"></i> Promedios Académicos
                            </button>
                            <button type="button" class="btn btn-outline-success" id="btn-nomina" onclick="showForm('nomina')">
                                <i class="fas fa-file-invoice-dollar"></i> Cálculo de Nómina
                            </button>
                        </div>
                    </div>
                    
                    <!-- Formulario de Promedios (visible inicialmente) -->
                    <form action="{{ route('averages.process') }}" method="POST" id="form-promedios">
                        @csrf
                        <input type="hidden" name="calculation_type" value="promedios">
                        
                        <div class="average-section">
                            <h3 class="section-title"><i class="fas fa-user-graduate"></i> Datos Generales</h3>
                            
                            <div class="form-grid">
                                <div class="mb-3">
                                    <label for="student_name" class="form-label">Nombre:</label>
                                    <input type="text" class="form-control" id="student_name" name="student_name" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="student_id" class="form-label">Clave:</label>
                                    <input type="text" class="form-control" id="student_id" name="student_id" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="career" class="form-label">Materia o Licenciatura</label>
                                    <input type="text" class="form-control" id="career" name="career" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="average-section">
                            <h3 class="section-title"><i class="fas fa-calculator"></i> Calificaciones</h3>
                            <h4 class="section-subtitle"><i></i> Agrega dos calificaciones para realizar el cálculo. En caso de necesitar más calificaciones, agrega más campos. También podrás eliminar campos que no requieras.</h4>
                            
                            <div id="grades-container" class="grades-grid">
                                <!-- Campos de calificación iniciales -->
                                <div class="grade-item">
                                    <input type="number" step="0.01" min="0" max="10" class="form-control" name="grades[]" required placeholder="Calificación">
                                    <button type="button" class="remove-grade-btn" style="display: none;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                
                                <div class="grade-item">
                                    <input type="number" step="0.01" min="0" max="10" class="form-control" name="grades[]" required placeholder="Calificación">
                                    <button type="button" class="remove-grade-btn" style="display: none;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                
                            </div>
                            
                            <button type="button" id="add-grade-btn" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Agregar Calificación
                            </button>
                        </div>
                        
                        <button type="submit" class="btn-calculate">
                            <i class="fas fa-calculator"></i> Calcular Promedio
                        </button>
                    </form>
                    
                    <!-- Formulario de Nómina (oculto inicialmente) -->
                    <form action="{{ route('averages.process') }}" method="POST" id="form-nomina" style="display: none;">
                        @csrf
                        <input type="hidden" name="calculation_type" value="nomina">
                        
                        <div class="average-section">
                            <h3 class="section-title">Datos del Docente/Empleado</h3>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="employee_id" class="form-label">ID Empleado*:</label>
                                    <input type="text" class="form-control" id="employee_id" name="employee_id" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="employee_name" class="form-label">Nombre Completo*:</label>
                                    <input type="text" class="form-control" id="employee_name" name="employee_name" required>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="position" class="form-label">Cargo/Puesto*:</label>
                                    <input type="text" class="form-control" id="position" name="position" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="department" class="form-label">Departamento*:</label>
                                    <select class="form-select" id="department" name="department" required>
                                        <option value="">Seleccionar...</option>
                                        <option value="academico">Académico</option>
                                        <option value="administrativo">Administrativo</option>
                                        <option value="servicios">Servicios</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="hire_date" class="form-label">Fecha de Ingreso*:</label>
                                    <input type="date" class="form-control" id="hire_date" name="hire_date" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="salary" class="form-label">Salario Base*:</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01" class="form-control" id="salary" name="salary" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="payment_period" class="form-label">Periodo de Pago*:</label>
                                    <select class="form-select" id="payment_period" name="payment_period" required>
                                        <option value="quincenal">Quincenal</option>
                                        <option value="mensual">Mensual</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="average-section">
                            <h3 class="section-title">Datos de Pago</h3>
                            
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="hours_worked" class="form-label">Horas Trabajadas*:</label>
                                    <input type="number" class="form-control" id="hours_worked" name="hours_worked" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="overtime" class="form-label">Horas Extras:</label>
                                    <input type="number" class="form-control" id="overtime" name="overtime" value="0">
                                </div>
                                <div class="col-md-4">
                                    <label for="overtime_rate" class="form-label">Tasa Horas Extras:</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01" class="form-control" id="overtime_rate" name="overtime_rate" value="0">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="bonuses" class="form-label">Bonificaciones:</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01" class="form-control" id="bonuses" name="bonuses" value="0">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="deductions" class="form-label">Deducciones:</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01" class="form-control" id="deductions" name="deductions" value="0">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="payment_method" class="form-label">Método de Pago*:</label>
                                    <select class="form-select" id="payment_method" name="payment_method" required>
                                        <option value="transferencia">Transferencia Bancaria</option>
                                        <option value="cheque">Cheque</option>
                                        <option value="efectivo">Efectivo</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="payment_date" class="form-label">Fecha de Pago*:</label>
                                    <input type="date" class="form-control" id="payment_date" name="payment_date" required>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-success btn-calculate">
                            <i class="fas fa-file-invoice-dollar"></i> Calcular Nómina
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Función para mostrar el formulario seleccionado
        function showForm(formType) {
            // Ocultar ambos formularios
            document.getElementById('form-promedios').style.display = 'none';
            document.getElementById('form-nomina').style.display = 'none';
            
            // Mostrar el formulario seleccionado
            document.getElementById('form-' + formType).style.display = 'block';
            
            // Actualizar botones activos
            document.getElementById('btn-promedios').classList.remove('active');
            document.getElementById('btn-nomina').classList.remove('active');
            document.getElementById('btn-' + formType).classList.add('active');
        }
        
        // Manejo de campos dinámicos de calificaciones
        document.addEventListener('DOMContentLoaded', function() {
            const gradesContainer = document.getElementById('grades-container');
            const addGradeBtn = document.getElementById('add-grade-btn');
            
            // Agregar nuevo campo de calificación
            addGradeBtn.addEventListener('click', function() {
                const newGradeItem = document.createElement('div');
                newGradeItem.className = 'grade-item';
                newGradeItem.innerHTML = `
                    <input type="number" step="0.01" min="0" max="10" class="form-control" name="grades[]" required placeholder="Calificación">
                    <button type="button" class="remove-grade-btn">
                        <i class="fas fa-trash"></i>
                    </button>
                `;
                
                gradesContainer.appendChild(newGradeItem);
                updateRemoveButtonsVisibility();
            });
            
            // Eliminar campo de calificación
            gradesContainer.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-grade-btn') || e.target.closest('.remove-grade-btn')) {
                    const itemToRemove = e.target.closest('.grade-item');
                    if (itemToRemove) {
                        itemToRemove.remove();
                        updateRemoveButtonsVisibility();
                    }
                }
            });
            
            // Actualizar visibilidad de botones de eliminar
            function updateRemoveButtonsVisibility() {
                const gradeItems = gradesContainer.querySelectorAll('.grade-item');
                gradeItems.forEach((item, index) => {
                    const removeBtn = item.querySelector('.remove-grade-btn');
                    if (removeBtn) {
                        // Mostrar botón solo si hay más de 2 campos
                        removeBtn.style.display = gradeItems.length > 2 ? 'block' : 'none';
                    }
                });
            }
            
            // Inicializar visibilidad de botones
            updateRemoveButtonsVisibility();
        });
    </script>
</body>
</html>