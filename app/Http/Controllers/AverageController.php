<?php

namespace App\Http\Controllers;

use App\Models\Grade; // Corregido de Grande a Grade
use Illuminate\Http\Request;

class AverageController extends Controller
{
    public function showCalculator()
    {
        return view('calculator_form');
    }

    public function calculate(Request $request)
    {
        $calculationType = $request->input('calculation_type');
        
        if ($calculationType === 'nomina') {
            return $this->calculateNomina($request);
        } else {
            return $this->calculateAverages($request);
        }
    }

    protected function calculateAverages(Request $request)
    {
        $validated = $request->validate([
            'student_name' => 'required|string|max:255',
            'student_id' => 'required|string|max:50',
            'career' => 'required|string|max:255',
            'grades' => 'required|array',
            'grades.*' => 'nullable|numeric|min:0|max:10'
        ]);

        // Filtrar calificaciones válidas (no nulas)
        $grades = array_filter($validated['grades'], function($grade) {
            return $grade !== null;
        });

        if (empty($grades)) {
            return back()->with('error', 'Debe ingresar al menos una calificación válida');
        }

        // Calcular promedio simple
        $average = array_sum($grades) / count($grades);
        $roundedAverage = round($average, 2);

        // Guardar en la base de datos
        Grade::create([
            'student_name' => $validated['student_name'],
            'student_id' => $validated['student_id'],
            'career' => $validated['career'],
            'grades' => $grades,
            'average' => $roundedAverage,
            'calculation_type' => 'promedios'
        ]);

        return view('calculator_results', [
            'calculation_type' => 'promedios',
            'student_name' => $validated['student_name'],
            'student_id' => $validated['student_id'],
            'career' => $validated['career'],
            'grades' => $grades,
            'average' => $roundedAverage
        ]);
    }
       ///-------------------Promedio: Borrar
    public function promedio_borrar(Grade $id){
        $id->delete();
        return redirect()->route('history');
    }
    

    protected function calculateNomina(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|string|max:50',
            'employee_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'hire_date' => 'required|date',
            'salary' => 'required|numeric|min:0',
            'payment_period' => 'required|in:quincenal,mensual',
            'hours_worked' => 'required|numeric|min:0',
            'overtime' => 'nullable|numeric|min:0',
            'overtime_rate' => 'nullable|numeric|min:0',
            'bonuses' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:transferencia,cheque,efectivo',
            'payment_date' => 'required|date'
        ]);

        // Cálculos de nómina
        $baseSalary = $validated['salary'];
        $overtimePay = ($validated['overtime'] ?? 0) * ($validated['overtime_rate'] ?? 0);
        $bonuses = $validated['bonuses'] ?? 0;
        $deductions = $validated['deductions'] ?? 0;
        
        // Ajustar salario según periodo de pago
        if ($validated['payment_period'] === 'quincenal') {
            $baseSalary = $baseSalary / 2;
        }
        
        $netSalary = $baseSalary + $overtimePay + $bonuses - $deductions;

        return view('calculator_results', [
            'calculation_type' => 'nomina',
            'employee_data' => $validated,
            'base_salary' => $baseSalary,
            'overtime_pay' => $overtimePay,
            'bonuses' => $bonuses,
            'deductions' => $deductions,
            'net_salary' => $netSalary
        ]);
    }
}