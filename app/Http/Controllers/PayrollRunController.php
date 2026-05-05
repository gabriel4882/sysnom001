<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\PayrollItem;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\User;
use App\Services\Payroll\PayrollService;
use Illuminate\Http\Request;

class PayrollRunController extends Controller
{
    public function index(Request $request, Company $company)
    {
        $this->authorize('view', $company);

        $runs = $company->payrollRuns()->with(['payrollPeriod', 'executor'])->latest()->get();

        // Si es una petición web, devolver vista
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($runs);
        }

        // Devolver vista para web
        return view('payroll-runs.index', compact('company', 'runs'));
    }

    public function store(Request $request, Company $company, PayrollService $service)
    {
        $this->authorize('manage', $company);

        $data = $request->validate([
            'payroll_period_id' => 'required|exists:payroll_periods,id',
            'executor_id' => 'nullable|exists:users,id',
        ]);

        $period = $company->payrollPeriods()->findOrFail($data['payroll_period_id']);
        $executor = isset($data['executor_id'])
            ? User::whereHas('companies', function ($query) use ($company) {
                $query->where('companies.id', $company->id);
            })->findOrFail($data['executor_id'])
            : $request->user();

        $run = $service->execute($period, $executor);

        // Si es una petición web, redirigir
        if (!$request->expectsJson() && !$request->is('api/*')) {
            return redirect()->back()->with('success', 'Nómina ejecutada exitosamente');
        }

        return response()->json($run, 201);
    }

    public function show(Request $request, PayrollRun $payrollRun)
    {
        $this->authorize('view', $payrollRun->company);

        $run = $payrollRun->load(['company', 'payrollPeriod', 'items.employee', 'executor']);

        // Si es una petición web, devolver vista
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($run);
        }

        // Devolver vista para web
        return view('payroll-runs.show', compact('run'));
    }

    public function receipt(Request $request, PayrollRun $payrollRun, PayrollItem $payrollItem)
    {
        $this->authorize('view', $payrollRun->company);

        if ($payrollItem->payroll_run_id !== $payrollRun->id) {
            abort(404);
        }

        $payrollItem->load('employee');

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($payrollItem);
        }

        return view('payroll-runs.receipt', compact('payrollRun', 'payrollItem'));
    }
}
