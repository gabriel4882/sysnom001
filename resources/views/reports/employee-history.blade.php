<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Empleado - {{ $company->name }} - Sysnom001</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f3f4f6; color: #111827; }
        .page { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .card { background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 20px 50px rgba(15,23,42,0.08); margin-bottom: 1.25rem; }
        .button { display: inline-block; background: #dc2626; color: white; border-radius: 0.75rem; padding: 0.9rem 1.25rem; text-decoration: none; font-weight: 700; }
        .button-secondary { background: #6b7280; }
        .button-secondary:hover { background: #4b5563; }
        .filter-form { display: grid; grid-template-columns: 1fr auto; gap: 1rem; align-items: end; }
        .filter-form select, .filter-form button { padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #d1d5db; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { text-align: left; padding: 0.75rem; border-bottom: 1px solid #e5e7eb; }
        th { background: #f9fafb; }
    </style>
</head>
<body>
    <div class="page">
        <header>
            <div>
                <h1>Historial de Empleado</h1>
                <p>Consulta pagos por empleado en {{ $company->name }}</p>
            </div>
            <div>
                <a href="{{ route('dashboard') }}" class="button button-secondary">← Volver al Dashboard</a>
                <a href="/admin/companies/{{ $company->id }}/reports/payroll-summary" class="button button-secondary">Resumen de Nómina</a>
                <a href="/admin/companies/{{ $company->id }}/reports/company-payroll" class="button button-secondary">Reporte de Empresa</a>
            </div>
        </header>

        <div class="card">
            <form class="filter-form" method="GET" action="/admin/companies/{{ $company->id }}/reports/employee-history">
                <select name="employee_id">
                    <option value="">Selecciona un empleado</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" {{ $employeeId == $employee->id ? 'selected' : '' }}>{{ $employee->full_name }} ({{ $employee->employee_number }})</option>
                    @endforeach
                </select>
                <button type="submit" class="button">Ver historial</button>
            </form>
        </div>

        @if($employeeId)
            <div class="card">
                <h2>Historial de {{ $employeeName ?? 'empleado' }}</h2>
                @if($history->isEmpty())
                    <p>No se encontraron registros para este empleado.</p>
                @else
                    <table>
                        <thead>
                            <tr>
                                <th>Período</th>
                                <th>Inicio</th>
                                <th>Fin</th>
                                <th>Bruto</th>
                                <th>Deducciones</th>
                                <th>Neto</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($history as $item)
                                <tr>
                                    <td>{{ $item['period'] }}</td>
                                    <td>{{ $item['start_date'] }}</td>
                                    <td>{{ $item['end_date'] }}</td>
                                    <td>${{ number_format($item['gross'], 2) }}</td>
                                    <td>${{ number_format($item['deductions'], 2) }}</td>
                                    <td>${{ number_format($item['net'], 2) }}</td>
                                    <td>{{ $item['executed_at'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        @endif
    </div>
</body>
</html>