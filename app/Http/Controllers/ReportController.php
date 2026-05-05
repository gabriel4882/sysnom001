<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\PayrollRun;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function payrollSummary(Request $request, Company $company)
    {
        $this->authorize('view', $company);

        $periodId = $request->query('period_id');
        $periods = $company->payrollPeriods()->latest()->get();

        $query = PayrollRun::where('company_id', $company->id)
            ->with(['payrollItems.employee', 'payrollPeriod']);

        if ($periodId) {
            $query->where('payroll_period_id', $periodId);
        }

        $runs = $query->get();

        $summary = [
            'total_runs' => $runs->count(),
            'total_gross' => $runs->sum('gross_total'),
            'total_net' => $runs->sum('net_total'),
            'total_deductions' => $runs->sum('gross_total') - $runs->sum('net_total'),
            'runs' => $runs->map(function ($run) {
                return [
                    'id' => $run->id,
                    'period' => $run->payrollPeriod->name,
                    'start_date' => $run->payrollPeriod->starts_at,
                    'end_date' => $run->payrollPeriod->ends_at,
                    'gross_total' => $run->gross_total,
                    'net_total' => $run->net_total,
                    'executed_at' => $run->executed_at,
                    'executor' => $run->executor->name,
                    'items_count' => $run->payrollItems->count(),
                ];
            }),
        ];

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($summary);
        }

        return view('reports.payroll-summary', compact('company', 'summary', 'periods', 'periodId'));
    }

    public function employeePayrollHistory(Request $request, Company $company)
    {
        $this->authorize('view', $company);

        $employeeId = $request->query('employee_id');
        $employees = $company->employees()->orderBy('last_name')->get();

        $items = collect();
        $history = collect();
        $employeeName = null;

        if ($employeeId) {
            $items = \App\Models\PayrollItem::whereHas('payrollRun', function ($q) use ($company) {
                $q->where('company_id', $company->id);
            })
            ->where('employee_id', $employeeId)
            ->with(['payrollRun.payrollPeriod', 'employee'])
            ->orderBy('created_at', 'desc')
            ->get();

            $employeeName = $items->first()?->employee->full_name;

            $history = $items->map(function ($item) {
                return [
                    'period' => $item->payrollRun->payrollPeriod->name,
                    'start_date' => $item->payrollRun->payrollPeriod->starts_at,
                    'end_date' => $item->payrollRun->payrollPeriod->ends_at,
                    'gross' => $item->gross,
                    'deductions' => $item->deductions,
                    'net' => $item->net,
                    'details' => $item->details,
                    'executed_at' => $item->payrollRun->executed_at,
                ];
            });
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            if (!$employeeId) {
                return response()->json(['error' => 'Employee ID is required'], 400);
            }

            return response()->json([
                'employee' => $employeeName,
                'history' => $history,
            ]);
        }

        return view('reports.employee-history', compact('company', 'employees', 'employeeId', 'employeeName', 'history'));
    }

    public function companyPayrollReport(Request $request, Company $company)
    {
        $this->authorize('view', $company);

        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $query = PayrollRun::where('company_id', $company->id)
            ->with(['payrollItems.employee', 'payrollPeriod']);

        if ($startDate && $endDate) {
            $query->whereHas('payrollPeriod', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('starts_at', [$startDate, $endDate]);
            });
        }

        $runs = $query->get();

        $report = [
            'company' => $company->name,
            'period' => $startDate && $endDate ? "$startDate to $endDate" : 'All periods',
            'total_payroll_runs' => $runs->count(),
            'total_employees_paid' => $runs->pluck('payrollItems')->flatten()->unique('employee_id')->count(),
            'total_gross_payroll' => $runs->sum('gross_total'),
            'total_net_payroll' => $runs->sum('net_total'),
            'total_deductions' => $runs->sum('gross_total') - $runs->sum('net_total'),
            'average_gross_per_run' => $runs->avg('gross_total'),
            'payroll_runs' => $runs->map(function ($run) {
                return [
                    'period' => $run->payrollPeriod->name,
                    'start_date' => $run->payrollPeriod->starts_at,
                    'end_date' => $run->payrollPeriod->ends_at,
                    'employees_count' => $run->payrollItems->count(),
                    'gross_total' => $run->gross_total,
                    'net_total' => $run->net_total,
                    'executed_at' => $run->executed_at,
                ];
            }),
        ];

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($report);
        }

        return view('reports.company-payroll', compact('company', 'report', 'startDate', 'endDate'));
    }
}
