<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Employee;
use App\Models\PayrollPeriod;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Administrador Sysnom001',
            'email' => 'admin@sysnom001.local',
            'password' => Hash::make('password'),
        ]);

        $company = Company::create([
            'name' => 'Sysnom001 S.A. de C.V.',
            'rfc' => 'SYS230101XXX',
            'active' => true,
            'settings' => [
                'timezone' => 'America/Mexico_City',
            ],
        ]);

        $company->users()->attach($user->id, ['role' => 'company_admin']);

        Employee::create([
            'company_id' => $company->id,
            'employee_number' => 'EMP-001',
            'first_name' => 'Luis',
            'last_name' => 'Hernández',
            'rfc' => 'HEPL920101XXX',
            'curp' => 'HEPL920101HDFRNS09',
            'job_title' => 'Analista de Nómina',
            'department' => 'Recursos Humanos',
            'pay_cycle' => 'quincenal',
            'daily_salary' => 600.00,
            'start_date' => now()->subYear(),
            'status' => 'active',
            'bank_account' => '012345678901234567',
        ]);

        PayrollPeriod::create([
            'company_id' => $company->id,
            'pay_cycle' => 'quincenal',
            'starts_at' => now()->startOfMonth()->toDateString(),
            'ends_at' => now()->startOfMonth()->addDays(14)->toDateString(),
            'status' => 'open',
            'remarks' => 'Primer periodo quincenal del mes',
        ]);
    }
}
