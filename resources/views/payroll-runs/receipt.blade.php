<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recibo de Nómina - {{ $payrollItem->employee->full_name }}</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f3f4f6; color: #111827; }
        .page { max-width: 900px; margin: 0 auto; padding: 2rem; }
        .card { background: white; border-radius: 1rem; padding: 2rem; box-shadow: 0 20px 50px rgba(15,23,42,0.08); margin-bottom: 1.25rem; }
        h1, h2, h3 { margin: 0; }
        h1 { font-size: 2rem; }
        h2 { margin-top: 0.5rem; font-size: 1.25rem; }
        p { margin: 0.5rem 0; color: #4b5563; }
        .button { display: inline-block; background: #dc2626; color: white; border-radius: 0.75rem; padding: 0.9rem 1.25rem; text-decoration: none; font-weight: 700; }
        .button:hover { background: #b91c1c; }
        .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-top: 1rem; }
        .summary-item { background: #f9fafb; border-radius: 0.75rem; padding: 1rem; }
        .summary-item strong { display: block; font-size: 1.25rem; color: #111827; }
        .summary-item span { color: #6b7280; font-size: 0.9rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1.5rem; }
        th, td { text-align: left; padding: 0.85rem; border-bottom: 1px solid #e5e7eb; }
        th { color: #374151; font-weight: 700; background: #f9fafb; }
        .totals { margin-top: 1.5rem; }
        .totals td { font-weight: 700; }
        .notice { margin-top: 1rem; padding: 1rem; background: #f8fafc; border-left: 4px solid #2563eb; }
        .print-button { margin-top: 1rem; }
    </style>
</head>
<body>
    <div class="page">
        <div class="card">
            <header style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem;">
                <div>
                    <h1>Recibo de Nómina</h1>
                    <p>Empleado: <strong>{{ $payrollItem->employee->full_name }}</strong></p>
                    <p>Empresa: <strong>{{ $payrollRun->company->name }}</strong></p>
                </div>
                <div style="text-align: right;">
                    <p><strong>Folio Corrida:</strong> #{{ $payrollRun->id }}</p>
                    <p><strong>Fecha:</strong> {{ $payrollRun->created_at->format('d/m/Y') }}</p>
                </div>
            </header>

            <div class="summary-grid">
                <div class="summary-item">
                    <strong>{{ $payrollItem->employee->employee_number }}</strong>
                    <span>Número de empleado</span>
                </div>
                <div class="summary-item">
                    <strong>{{ $payrollItem->employee->job_title ?: 'N/A' }}</strong>
                    <span>Puesto</span>
                </div>
                <div class="summary-item">
                    <strong>{{ $payrollRun->payrollPeriod->pay_cycle->label() }}</strong>
                    <span>Ciclo de pago</span>
                </div>
                <div class="summary-item">
                    <strong>{{ $payrollRun->payrollPeriod->starts_at->format('d/m/Y') }}</strong>
                    <span>Inicio período</span>
                </div>
                <div class="summary-item">
                    <strong>{{ $payrollRun->payrollPeriod->ends_at->format('d/m/Y') }}</strong>
                    <span>Fin período</span>
                </div>
            </div>

            <div class="card" style="margin-top: 1.5rem; padding: 1.5rem;">
                <h2>Detalle de percepciones y deducciones</h2>
                <table>
                    <tbody>
                        <tr>
                            <th>Salario diario</th>
                            <td>${{ number_format($payrollItem->details['daily_salary'] ?? $payrollItem->employee->daily_salary, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Días trabajados</th>
                            <td>{{ $payrollItem->details['days'] ?? $payrollRun->payrollPeriod->days }}</td>
                        </tr>
                        <tr>
                            <th>Total bruto</th>
                            <td>${{ number_format($payrollItem->gross, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Impuesto</th>
                            <td>${{ number_format($payrollItem->details['tax'] ?? 0, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Seguridad social</th>
                            <td>${{ number_format($payrollItem->details['social_security'] ?? 0, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Total deducciones</th>
                            <td>${{ number_format($payrollItem->deductions, 2) }}</td>
                        </tr>
                        <tr class="totals">
                            <th>Pago neto</th>
                            <td>${{ number_format($payrollItem->net, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="notice">
                <p>Este recibo corresponde al período de nómina {{ $payrollRun->payrollPeriod->pay_cycle->label() }} y es válido para el empleado {{ $payrollItem->employee->full_name }}.</p>
            </div>

            <div class="print-button">
                <button class="button" onclick="window.print()">Imprimir Recibo</button>
                <a href="{{ route('payroll-runs.show', ['payrollRun' => $payrollRun->id]) }}" class="button button-secondary">Volver a Nómina</a>
            </div>
        </div>
    </div>
</body>
</html>