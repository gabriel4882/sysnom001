<?php

namespace App\Services\Payroll;

use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\User;

class PayrollService
{
    public function __construct(
        protected PayrollCalculator $calculator,
    ) {
    }

    public function execute(PayrollPeriod $period, User $executor): PayrollRun
    {
        if ($period->status !== 'open') {
            throw new \LogicException('El periodo de nómina debe estar en estado abierto para ejecutarse.');
        }

        $employees = $period->company->employees()
            ->where('pay_cycle', $period->pay_cycle->value)
            ->get();

        $run = PayrollRun::create([
            'company_id' => $period->company_id,
            'payroll_period_id' => $period->id,
            'executed_by' => $executor->id,
            'status' => 'processing',
            'gross_total' => 0,
            'net_total' => 0,
            'meta' => [
                'employee_count' => $employees->count(),
            ],
        ]);

        $totals = [
            'gross' => 0.0,
            'net' => 0.0,
        ];

        foreach ($employees as $employee) {
            $result = $this->calculator->calculateForEmployee($employee, $period);

            $run->items()->create([
                'employee_id' => $employee->id,
                'gross' => $result['gross'],
                'deductions' => $result['deductions'],
                'net' => $result['net'],
                'details' => $result['details'],
            ]);

            $totals['gross'] += $result['gross'];
            $totals['net'] += $result['net'];
        }

        $run->update([
            'gross_total' => round($totals['gross'], 2),
            'net_total' => round($totals['net'], 2),
            'status' => 'completed',
        ]);

        $period->update(['status' => 'closed']);

        return $run->load('items.employee');
    }
}
