<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profesor extends Model
{
    use HasFactory;
    protected $table ='maestros';
    protected $primaryKey ='id';
    protected $fillable = [
        'nombre_completo',
        'clave_empleado',
        'edad',
        'carrera_adscrito',
        'fecha_contratacion',
        'fecha_actual',
        'semestres_seleccionados',
        'total_meses',
        'antiguedad_formateada'
    ];

    protected $casts = [
    'semestres_seleccionados' => 'array',
    'fecha_contratacion' => 'date',
    'fecha_actual' => 'date' // Agregar este cast
];


public function calcularAntiguedad()
{
    // Obtener una copia del array de semestres
    $semestres = $this->semestres_seleccionados ?? [];
    
    if (empty($semestres)) {
        $this->total_meses = 0;
        $this->antiguedad_formateada = '0 años, 0 meses';
        return [
            'antiguedad_formateada' => '0 años, 0 meses',
            'semestres_completos' => 0
        ];
    }

    // Ordenar los semestres seleccionados (trabajamos con la copia)
    sort($semestres);
    
    // Calcular meses totales (cada semestre son 6 meses)
    $totalMeses = count($semestres) * 6;
    
    // Convertir a años y meses
    $años = floor($totalMeses / 12);
    $meses = $totalMeses % 12;
    
    $this->total_meses = $totalMeses;
    $this->antiguedad_formateada = "$años años, $meses meses";
    $this->semestres_seleccionados = $semestres; // Asignar de vuelta el array ordenado
    
    return [
        'antiguedad_formateada' => "$años años, $meses meses",
        'semestres_completos' => count($semestres)
    ];
}
    // Obtiene los semestres disponibles desde la fecha de contratación
    public function generarRangoSemestres()
    {
        $fechaInicio = $this->fecha_contratacion;
        $fechaActual = now();
        
        $semestres = [];
        $contadorFecha = clone $fechaInicio;
        $indice = 1;
        
        while ($contadorFecha < $fechaActual) {
            $semestreInicio = $contadorFecha->format('Y-m-d');
            $semestreFin = $contadorFecha->addMonths(6)->format('Y-m-d');
            
            $semestres[] = [
                'id' => $indice,
                'rango' => 'Semestre ' . $indice . ' (' . 
                           \Carbon\Carbon::parse($semestreInicio)->format('d/m/Y') . ' - ' . 
                           \Carbon\Carbon::parse($semestreFin)->format('d/m/Y') . ')',
                'seleccionado' => in_array($indice, $this->semestres_seleccionados ?? [])
            ];
            
            $indice++;
        }
        
        return $semestres;
    }
}