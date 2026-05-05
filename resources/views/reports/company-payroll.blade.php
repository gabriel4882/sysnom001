<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Empresa - {{ $company->name }} - Sysnom001</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f3f4f6; color: #111827; }
        .page { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .card { background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 20px 50px rgba(15,23,42,0.08); margin-bottom: 1.25rem; }
        .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; }
        .summary-item { padding: 1rem; background: #f9fafb; border-radius: 0.75rem; }
        .summary-item strong { display: block; font-size: 1.5rem; margin-bottom: 0.5rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { text-align: left; padding: 0.75rem; border-bottom: 1px solid #e5e7eb; }
        th { background: #f9fafb; }
        .button { display: inline-block; background: #dc2626; color: white; border-radius: 0.75rem; padding: 0.9rem 1.25rem; text-decoration: none; font-weight: 700; }
        .button-secondary { background: #6b7280; }
        .button-secondary:hover { background: #4b5563; }
        .filter-form { display: grid; grid-template-columns: repeat(3, minmax(160px, 1fr)); gap: 1rem; align-items: end; }
        .filter-form input, .filter-form button { padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #d1d5db; }
    </style>
</head>
<body>
    <div class="page">
        <header>
            <div>
                <h1>Reporte de Empresa</h1>
                <p>Resumen financiero por períodos para {{ $company->name }}</p>
            </div>
            <div>
                <a href="{{ route('dashboard') }}" class="button button-secondary">← Volver al Dashboard</a>
                <a href="/admin/companies/{{ $company->id }}/reports/payroll-summary" class="button button-secondary">Resumen de Nómina</a>
                <a href="/admin/companies/{{ $company->id }}/reports/employee-history" class="button button-secondary">Historial de Empleado</a>
            </div>
        </header>

        <div class="card">
            <h2>Filtrar por fechas</h2>
            <form class="filter-form" method="GET" action="/admin/companies/{{ $company->id }}/reports/company-payroll">
                <input type="date" name="start_date" value="{{ $startDate }}" placeholder="Fecha inicio">
                <input type="date" name="end_date" value="{{ $endDate }}" placeholder="Fecha fin">
                <button type="submit" class="button">Generar reporte</button>
            </form>
        </div>

        <div class="card">
            <div class="summary-grid">
                <div class="summary-item">
                    <strong>{{ $report['total_payroll_runs'] }}</strong>
                    <span>Corridas totales</span>
                </div>
                <div class="summary-item">
                    <strong>{{ $report['total_employees_paid'] }}</strong>
                    <span>Empleados pagados</span>
                </div>
                <div class="summary-item">
                    <strong>${{ number_format($report['total_gross_payroll'], 2) }}</strong>
                    <span>Total bruto</span>
                </div>
                <div class="summary-item">
                    <strong>${{ number_format($report['total_net_payroll'], 2) }}</strong>
                    <span>Total neto</span>
                </div>
                <div class="summary-item">
                    <strong>${{ number_format($report['total_deductions'], 2) }}</strong>
                    <span>Total deducciones</span>
                </div>
                <div class="summary-item">
                    <strong>${{ number_format($report['average_gross_per_run'], 2) }}</strong>
                    <span>Promedio bruto por corrida</span>
                </div>
            </div>
        </div>

        <div class="card">
            <h2>Detalle de corridas</h2>
            @if(empty($report['payroll_runs']) || count($report['payroll_runs']) === 0)
                <p>No se encontraron corridas en este rango.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Período</th>
                            <th>Inicio</th>
                            <th>Fin</th>
                            <th>Empleados</th>
                            <th>Bruto</th>
                            <th>Neto</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($report['payroll_runs'] as $run)
                            <tr>
                                <td>{{ $run['period'] }}</td>
                                <td>{{ $run['start_date'] }}</td>
                                <td>{{ $run['end_date'] }}</td>
                                <td>{{ $run['employees_count'] }}</td>
                                <td>${{ number_format($run['gross_total'], 2) }}</td>
                                <td>${{ number_format($run['net_total'], 2) }}</td>
                                <td>{{ $run['executed_at'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</body>
</html>