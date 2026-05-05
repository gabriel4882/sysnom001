<?php

use App\Http\Controllers\BulkImportController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PayrollPeriodController;
use App\Http\Controllers\PayrollRunController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SessionAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('login', [SessionAuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [SessionAuthController::class, 'login'])->name('login.post');
Route::post('logout', [SessionAuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('select-company', [SessionAuthController::class, 'showCompanySelection'])->name('select-company');
    Route::post('select-company', [SessionAuthController::class, 'selectCompany'])->name('select-company.post');
    Route::get('dashboard', function (Request $request) {
        $companies = $request->user()->companies()->withCount('employees')->get();
        $selectedCompanyId = session('selected_company_id');
        $defaultCompany = $selectedCompanyId ? $companies->find($selectedCompanyId) : ($companies->count() === 1 ? $companies->first() : null);
        return view('dashboard', compact('companies', 'defaultCompany'));
    })->name('dashboard');

    Route::prefix('admin')->group(function () {
        Route::get('companies', [CompanyController::class, 'index'])->name('companies.index');
        Route::post('companies', [CompanyController::class, 'store'])->name('companies.store');

        Route::get('companies/{company}/employees', [EmployeeController::class, 'index'])->name('employees.index');
        Route::post('companies/{company}/employees', [EmployeeController::class, 'store'])->name('employees.store');

        Route::get('companies/{company}/payroll-periods', [PayrollPeriodController::class, 'index'])->name('payroll-periods.index');
        Route::post('companies/{company}/payroll-periods', [PayrollPeriodController::class, 'store'])->name('payroll-periods.store');
        Route::put('payroll-periods/{payrollPeriod}', [PayrollPeriodController::class, 'update'])->name('payroll-periods.update');

        Route::post('companies/{company}/import-employees', [BulkImportController::class, 'importEmployees'])->name('bulk-import.import');
        Route::get('companies/{company}/import-employees', [BulkImportController::class, 'index'])->name('bulk-import.index');

        Route::get('companies/{company}/payroll-runs', [PayrollRunController::class, 'index'])->name('payroll-runs.index');
        Route::post('companies/{company}/payroll-runs', [PayrollRunController::class, 'store'])->name('payroll-runs.store');
        Route::get('payroll-runs/{payrollRun}', [PayrollRunController::class, 'show'])->name('payroll-runs.show');
        Route::get('payroll-runs/{payrollRun}/items/{payrollItem}/receipt', [PayrollRunController::class, 'receipt'])->name('payroll-runs.receipt');

        Route::get('companies/{company}/reports/payroll-summary', [ReportController::class, 'payrollSummary'])->name('reports.payroll-summary');
        Route::get('companies/{company}/reports/employee-history', [ReportController::class, 'employeePayrollHistory'])->name('reports.employee-history');
        Route::get('companies/{company}/reports/company-payroll', [ReportController::class, 'companyPayrollReport'])->name('reports.company-payroll');
    });
});
