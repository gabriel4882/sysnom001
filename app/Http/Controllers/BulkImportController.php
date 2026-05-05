<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BulkImportController extends Controller
{
    public function index(Request $request, Company $company)
    {
        $this->authorize('manage', $company);

        // Devolver vista para web
        return view('bulk-import.index', compact('company'));
    }

    public function importEmployees(Request $request, Company $company)
    {
        $this->authorize('manage', $company);

        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $file = $request->file('file');
        $data = array_map('str_getcsv', file($file->getRealPath()));

        // Remove header row
        array_shift($data);

        $imported = 0;
        $errors = [];

        foreach ($data as $row) {
            $validator = Validator::make([
                'employee_number' => $row[0] ?? '',
                'first_name' => $row[1] ?? '',
                'last_name' => $row[2] ?? '',
                'rfc' => $row[3] ?? '',
                'curp' => $row[4] ?? '',
                'job_title' => $row[5] ?? '',
                'department' => $row[6] ?? '',
                'pay_cycle' => $row[7] ?? '',
                'daily_salary' => $row[8] ?? '',
                'start_date' => $row[9] ?? '',
                'status' => $row[10] ?? 'active',
                'bank_account' => $row[11] ?? '',
            ], [
                'employee_number' => 'required|string|max:50|unique:employees,employee_number',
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

            if ($validator->fails()) {
                $errors[] = ['row' => $row, 'errors' => $validator->errors()->all()];
                continue;
            }

            $company->employees()->create($validator->validated());
            $imported++;
        }

        // Si es una petición web, devolver vista con resultados
        if (!$request->expectsJson() && !$request->is('api/*')) {
            return view('bulk-import.result', compact('company', 'imported', 'errors'));
        }

        return response()->json([
            'imported' => $imported,
            'errors' => $errors,
        ]);
    }
}
