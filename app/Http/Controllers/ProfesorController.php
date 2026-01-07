<?php

namespace App\Http\Controllers;

use App\Models\Profesor;
use Illuminate\Http\Request;
use Carbon\Carbon; // Agrega esta línea

class ProfesorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $profesores = Profesor::all();
        return view('profesores.index', [
            'profesores' => $profesores,
            'titulo' => 'Listado Completo de Profesores'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('profesores.create', [
            'titulo' => 'Registrar Nuevo Profesor'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validados = $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'clave_empleado' => 'required|string|unique:maestros,clave_empleado',
            'edad' => 'required|integer|min:18',
            'carrera_adscrito' => 'required|string|max:255',
            'fecha_contratacion' => 'required|date',
            'fecha_actual' => 'required|date' // Nuevo campo agregado
        ]);

        $profesor = Profesor::create($validados);
        
        // Inicializar campos calculados
        $profesor->semestres_seleccionados = [];
        $profesor->calcularAntiguedad();

        return redirect()->route('profesores.index')
                         ->with('exito', 'Profesor registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $profesor = Profesor::findOrFail($id);
        
        // Asegurar que los campos calculados estén actualizados
        if (is_null($profesor->antiguedad_formateada)) {
            $profesor->calcularAntiguedad();
            $profesor->refresh();
        }

        return view('profesores.show', [
            'profesor' => $profesor,
            'titulo' => 'Detalles del Profesor: ' . $profesor->nombre_completo
        ]);
    }

    /**
     * Show the form for editing the basic data.
     */
    public function edit($id)
    {
        $profesor = Profesor::findOrFail($id);
        
        return view('profesores.edit', [
            'profesor' => $profesor,
            'titulo' => 'Editar Profesor: ' . $profesor->nombre_completo
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $profesor = Profesor::findOrFail($id);
        
        $validados = $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'clave_empleado' => 'required|string|unique:maestros,clave_empleado,'.$profesor->id,
            'edad' => 'required|integer|min:18',
            'carrera_adscrito' => 'required|string|max:255',
            'fecha_contratacion' => 'required|date',
            'fecha_actual' => 'required|date' // Nuevo campo agregado
        ]);

        // Actualizar la fecha actual
        $validados['fecha_actual'] = date('Y-m-d');

        $profesor->update($validados);
        
        // Recalcular antigüedad si cambió la fecha de contratación
        if ($profesor->wasChanged('fecha_contratacion')) {
            $profesor->semestres_seleccionados = []; // Resetear semestres
            $profesor->calcularAntiguedad();
        }

        return redirect()->route('profesores.show', $profesor->id)
                         ->with('exito', 'Profesor actualizado correctamente.');
    }
        /**
     * Calculate semesters for the teacher
     */
    protected function calcularSemestres(Profesor $profesor)
    {
        $startYear = (int)$profesor->fecha_contratacion->format('Y');
        $endYear = (int)Carbon::parse($profesor->fecha_actual)->format('Y');
        
        $anos = [];
        $semestreId = 1;
        
        for ($year = $startYear; $year <= $endYear; $year++) {
            $semestre1Id = 's1_' . $year;
            $semestre2Id = 's2_' . $year;
            
            $semestre1Seleccionado = in_array($semestre1Id, $profesor->semestres_seleccionados ?? []);
            $semestre2Seleccionado = in_array($semestre2Id, $profesor->semestres_seleccionados ?? []);
            
            $anos[] = [
                'ano' => $year,
                'semestre1' => [
                    'id' => $semestre1Id,
                    'seleccionado' => $semestre1Seleccionado
                ],
                'semestre2' => [
                    'id' => $semestre2Id,
                    'seleccionado' => $semestre2Seleccionado
                ]
            ];
            
            $semestreId += 2;
        }
        
        return $anos;
    }

    public function editSemestres($id)
{
    $profesor = Profesor::findOrFail($id);
    
    // Calcular los años de trabajo
    $startYear = (int)$profesor->fecha_contratacion->format('Y');
    $endYear = (int)Carbon::parse($profesor->fecha_actual)->format('Y');
    
    // Calcular los períodos (grupos de 10 años)
    $periods = [];
    $currentPeriodStart = floor($startYear / 10) * 10;
    
    while ($currentPeriodStart <= $endYear) {
        $periodEnd = min($currentPeriodStart + 9, $endYear);
        $periods[] = [
            'start' => $currentPeriodStart,
            'end' => $periodEnd
        ];
        $currentPeriodStart += 10;
    }
    
    // Determinar la página actual (con valor por defecto 0)
    $currentPage = request()->get('page', 0);
    
    // Asegurarse que currentPage no exceda el número de períodos
    if ($currentPage >= count($periods)) {
        $currentPage = count($periods) - 1;
    }
    
    // Obtener todos los semestres
    $todosAnos = $this->calcularSemestres($profesor);
    
    // Filtrar años para el período actual
    $anos = array_filter($todosAnos, function($anoData) use ($periods, $currentPage) {
        return $anoData['ano'] >= $periods[$currentPage]['start'] && 
               $anoData['ano'] <= $periods[$currentPage]['end'];
    });
    
    // Asegurar que la antigüedad esté calculada
    if (empty($profesor->antiguedad_formateada)) {
        $resultado = $profesor->calcularAntiguedad();
        $profesor->save();
    }
    
    return view('profesores.semestres.edit', [
        'titulo' => 'Editar Semestres Trabajados',
        'profesor' => $profesor,
        'anos' => array_values($anos),
        'periods' => $periods,
        'currentPage' => $currentPage,
        'todosAnos' => $todosAnos
    ]);
}

public function updateSemestres(Request $request, $id)
{
    $profesor = Profesor::findOrFail($id);
    
    $request->validate([
        'semestres' => 'nullable|array',
        'semestres.*' => 'string'
    ]);
    
    $semestresSeleccionados = $request->input('semestres', []);
    
    // Asignar al modelo
    $profesor->semestres_seleccionados = $semestresSeleccionados;
    
    // Calcular y guardar la antigüedad
    $resultado = $profesor->calcularAntiguedad();
    $profesor->save();
    
    // Asegurar que el resultado tenga las claves necesarias
    $resultadoCompleto = [
        'antigüedad_formateada' => $resultado['antiguedad_formateada'] ?? $profesor->antiguedad_formateada,
        'semestres_completos' => $resultado['semestres_completos'] ?? count($semestresSeleccionados)
    ];
    
    return redirect()->route('profesores.semestres.edit', $profesor->id)
                     ->with('resultado', $resultadoCompleto)
                     ->with('exito', 'Antigüedad calculada correctamente.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $profesor = Profesor::findOrFail($id);
        $profesor->delete();

        return redirect()->route('profesores.index')
                         ->with('exito', 'Profesor eliminado correctamente.');
    }
}