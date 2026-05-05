<?php

namespace App\Models;

use App\Enums\PayCycle;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'employee_number',
        'first_name',
        'last_name',
        'rfc',
        'curp',
        'job_title',
        'department',
        'pay_cycle',
        'daily_salary',
        'start_date',
        'status',
        'bank_account',
    ];

    protected $casts = [
        'start_date' => 'date',
        'daily_salary' => 'decimal:2',
        'pay_cycle' => PayCycle::class,
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function payrollItems(): HasMany
    {
        return $this->hasMany(PayrollItem::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getPeriodSalaryAttribute(): float
    {
        return round($this->daily_salary * $this->pay_cycle->periodDays(), 2);
    }
}
