<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request, Company $company)
    {
        $this->authorize('view', $company);

        $employees = $company->employees()->orderBy('last_name')->get();

        // Si es una petición web, devolver vista
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($employees);
        }

        // Devolver vista para web
        return view('employees.index', compact('company', 'employees'));
    }

    public function store(Request $request, Company $company)
    {
        $this->authorize('manage', $company);

        $data = $request->validate([
            'employee_number' => 'required|string|max:50',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'rfc' => 'nullable|string|max:13',
            'curp' => 'nullable|string|max:18',
            'job_title' => 'nullable|string|max:100',
            'department' => 'nullable|string|max:100',
            'pay_cycle' => 'required|in:semanal,quincenal,mensual',
            'daily_salary' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'status' => 'required|string|in:active,inactive',
            'bank_account' => 'nullable|string|max:32',
        ]);

        $employee = $company->employees()->create($data);

        // Si es una petición web, redirigir
        if (!$request->expectsJson() && !$request->is('api/*')) {
            return redirect()->back()->with('success', 'Empleado creado exitosamente');
        }

        return response()->json($employee, 201);
    }
}
