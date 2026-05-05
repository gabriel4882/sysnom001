<?php

namespace App\Models;

use App\Enums\PayCycle;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PayrollPeriod extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'pay_cycle',
        'starts_at',
        'ends_at',
        'status',
        'remarks',
    ];

    protected $casts = [
        'pay_cycle' => PayCycle::class,
        'starts_at' => 'date',
        'ends_at' => 'date',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function payrollRuns(): HasMany
    {
        return $this->hasMany(PayrollRun::class);
    }

    public function getDaysAttribute(): int
    {
        return $this->pay_cycle->periodDays();
    }

    public function getNameAttribute(): string
    {
        return sprintf('%s %s - %s', $this->pay_cycle->label(), $this->starts_at->format('d/m/Y'), $this->ends_at->format('d/m/Y'));
    }
}
