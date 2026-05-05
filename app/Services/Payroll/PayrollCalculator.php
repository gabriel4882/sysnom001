<?php

namespace App\Services\Payroll;

use App\Models\Employee;
use App\Models\PayrollPeriod;

class PayrollCalculator
{
    public function calculateForEmployee(Employee $employee, PayrollPeriod $period): array
    {
        $days = $period->days;
        $gross = round($employee->daily_salary * $days, 2);
        $tax = round($gross * 0.12, 2);
        $socialSecurity = round($gross * 0.075, 2);
        $deductions = round($tax + $socialSecurity, 2);
        $net = round(max(0, $gross - $deductions), 2);

        return [
            'gross' => $gross,
            'deductions' => $deductions,
            'net' => $net,
            'details' => [
                'days' => $days,
                'daily_salary' => (float) $employee->daily_salary,
                'tax' => $tax,
                'social_security' => $socialSecurity,
            ],
        ];
    }
}
