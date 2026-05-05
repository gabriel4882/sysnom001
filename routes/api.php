<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BulkImportController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PayrollPeriodController;
use App\Http\Controllers\PayrollRunController;
use App\Http\Controllers\ReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);

    Route::get('companies', [CompanyController::class, 'index']);
    Route::post('companies', [CompanyController::class, 'store']);

    Route::get('companies/{company}/employees', [EmployeeController::class, 'index']);
    Route::post('companies/{company}/employees', [EmployeeController::class, 'store']);

    Route::get('companies/{company}/payroll-periods', [PayrollPeriodController::class, 'index']);
    Route::post('companies/{company}/payroll-periods', [PayrollPeriodController::class, 'store']);
    Route::put('payroll-periods/{payrollPeriod}', [PayrollPeriodController::class, 'update']);

    Route::post('companies/{company}/import-employees', [BulkImportController::class, 'importEmployees']);

    Route::get('companies/{company}/payroll-runs', [PayrollRunController::class, 'index']);
    Route::post('companies/{company}/payroll-runs', [PayrollRunController::class, 'store']);
    Route::get('payroll-runs/{payrollRun}', [PayrollRunController::class, 'show']);

    Route::get('companies/{company}/reports/payroll-summary', [ReportController::class, 'payrollSummary']);
    Route::get('companies/{company}/reports/employee-history', [ReportController::class, 'employeePayrollHistory']);
    Route::get('companies/{company}/reports/company-payroll', [ReportController::class, 'companyPayrollReport']);
});
