<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\PayrollPeriod;
use Illuminate\Http\Request;

class PayrollPeriodController extends Controller
{
    public function index(Request $request, Company $company)
    {
        $this->authorize('view', $company);

        $periods = $company->payrollPeriods()->latest()->get();

        // Si es una petición web, devolver vista
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($periods);
        }

        // Devolver vista para web
        return view('payroll-periods.index', compact('company', 'periods'));
    }

    public function store(Request $request, Company $company)
    {
        $this->authorize('manage', $company);

        \Log::info('Creating payroll period', ['company_id' => $company->id, 'data' => $request->all()]);

        $data = $request->validate([
            'pay_cycle' => 'required|in:semanal,quincenal,mensual',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after:starts_at',
            'remarks' => 'nullable|string|max:500',
        ]);

        $period = $company->payrollPeriods()->create(array_merge($data, ['status' => 'open']));

        \Log::info('Payroll period created', ['period_id' => $period->id]);

        // Si es una petición web, redirigir
        if (!$request->expectsJson() && !$request->is('api/*')) {
            return redirect()->back()->with('success', 'Período de nómina creado exitosamente');
        }

        return response()->json($period, 201);
    }

    public function update(Request $request, PayrollPeriod $payrollPeriod)
    {
        $this->authorize('manage', $payrollPeriod->company);

        $data = $request->validate([
            'status' => 'required|in:open,closed',
            'remarks' => 'nullable|string|max:500',
        ]);

        $payrollPeriod->update($data);

        // Si es una petición web, redirigir
        if (!$request->expectsJson() && !$request->is('api/*')) {
            return redirect()->back()->with('success', 'Período actualizado exitosamente');
        }

        return response()->json($payrollPeriod);
    }
}
