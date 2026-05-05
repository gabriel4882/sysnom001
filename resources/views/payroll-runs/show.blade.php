<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles de Nómina - Sysnom001</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f3f4f6; color: #111827; }
        .page { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .card { background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 20px 50px rgba(15,23,42,0.08); margin-bottom: 1.25rem; }
        h1 { margin: 0; font-size: 2rem; }
        h2 { margin: 0 0 1rem; font-size: 1.5rem; }
        p { margin: 0.5rem 0 0; color: #6b7280; }
        .button { display: inline-block; background: #dc2626; color: white; border-radius: 0.75rem; padding: 0.9rem 1.25rem; text-decoration: none; font-weight: 700; }
        .button:hover { background: #b91c1c; }
        .button-secondary { background: #6b7280; }
        .button-secondary:hover { background: #4b5563; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { text-align: left; padding: 0.75rem; border-bottom: 1px solid #e5e7eb; }
        th { color: #374151; font-weight: 700; }
        td { color: #4b5563; }
        .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1rem; }
        .summary-item { background: #f9fafb; padding: 1rem; border-radius: 0.5rem; text-align: center; }
        .summary-item strong { display: block; font-size: 1.5rem; color: #111827; }
        .summary-item span { color: #6b7280; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="page">
        <header>
            <div>
                <h1>Detalles de Nómina</h1>
                    <p>Empresa: {{ $run->company->name }} | Período: {{ $run->payrollPeriod->pay_cycle->label() }}</p>
        </header>

        <div class="card">
            <h2>Información General</h2>
            <div class="summary-grid">
                <div class="summary-item">
                    <strong>{{ $run->payrollPeriod->starts_at->format('d/m/Y') }}</strong>
                    <span>Fecha Inicio</span>
                </div>
                <div class="summary-item">
                    <strong>{{ $run->payrollPeriod->ends_at->format('d/m/Y') }}</strong>
                    <span>Fecha Fin</span>
                </div>
                <div class="summary-item">
                    <strong>{{ $run->items->count() }}</strong>
                    <span>Empleados Pagados</span>
                </div>
                <div class="summary-item">
                    <strong>${{ number_format($run->gross_total, 2) }}</strong>
                    <span>Total Bruto</span>
                </div>
                <div class="summary-item">
                    <strong>${{ number_format($run->net_total, 2) }}</strong>
                    <span>Total Neto</span>
                </div>
                <div class="summary-item">
                    <strong>${{ number_format($run->gross_total - $run->net_total, 2) }}</strong>
                    <span>Total Deducciones</span>
                </div>
            </div>
            <p><strong>Ejecutado por:</strong> {{ $run->executor->name }} | <strong>Fecha:</strong> {{ $run->executed_at->format('d/m/Y H:i') }}</p>
        </div>

        <div class="card">
            <h2>Detalle por Empleado</h2>
            <table>
                <thead>
                    <tr>
                        <th>Empleado</th>
                        <th>Número</th>
                        <th>Puesto</th>
                        <th>Salario Diario</th>
                        <th>Días</th>
                        <th>Bruto</th>
                        <th>Deducciones</th>
                        <th>Neto</th>
                        <th>Recibo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($run->items as $item)
                                <tr>
                            <td>{{ $item->employee->full_name }}</td>
                            <td>{{ $item->employee->employee_number }}</td>
                            <td>{{ $item->employee->job_title ?: 'N/A' }}</td>
                            <td>${{ number_format($item->employee->daily_salary, 2) }}</td>
                            <td>{{ $run->payrollPeriod->days }}</td>
                            <td>${{ number_format($item->gross, 2) }}</td>
                            <td>${{ number_format($item->deductions, 2) }}</td>
                            <td>${{ number_format($item->net, 2) }}</td>
                            <td><a href="{{ route('payroll-runs.receipt', ['payrollRun' => $run->id, 'payrollItem' => $item->id]) }}" class="button button-secondary">Ver Recibo</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>