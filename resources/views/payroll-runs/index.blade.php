<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejecución de Nóminas - {{ $company->name }} - Sysnom001</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f3f4f6; color: #111827; }
        .page { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .card { background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 20px 50px rgba(15,23,42,0.08); margin-bottom: 1.25rem; }
        h1 { margin: 0; font-size: 2rem; }
        h2 { margin: 0 0 1rem; font-size: 1.5rem; }
        p { margin: 0.5rem 0 0; color: #6b7280; }
        .button { display: inline-block; background: #dc2626; color: white; border-radius: 0.75rem; padding: 0.9rem 1.25rem; text-decoration: none; font-weight: 700; border: none; cursor: pointer; }
        .button:hover { background: #b91c1c; }
        .button-secondary { background: #6b7280; }
        .button-secondary:hover { background: #4b5563; }
        .button-success { background: #059669; }
        .button-success:hover { background: #047857; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { text-align: left; padding: 0.75rem; border-bottom: 1px solid #e5e7eb; }
        th { color: #374151; font-weight: 700; }
        td { color: #4b5563; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; }
        .modal-content { background: white; margin: 10% auto; padding: 2rem; border-radius: 1rem; width: 90%; max-width: 500px; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; font-weight: 600; }
        input, select { width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; }
        .actions { margin-top: 1rem; text-align: right; }
        .alert { padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
    </style>
</head>
<body>
    <div class="page">
        <header>
            <div>
                <h1>Ejecución de Nóminas - {{ $company->name }}</h1>
                <p>Ejecuta y revisa las corridas de nómina.</p>
            </div>
            <div>
                <a href="{{ route('dashboard') }}" class="button button-secondary">← Volver al Dashboard</a>
                <a href="/admin/companies/{{ $company->id }}/payroll-periods" class="button button-secondary">← Períodos</a>
                <button class="button" onclick="showExecuteModal()">Ejecutar Nómina</button>
            </div>
        </header>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <h2>Corridas de Nómina ({{ $runs->count() }})</h2>
            @if($runs->isEmpty())
                <p>No hay corridas de nómina ejecutadas.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Período</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha Fin</th>
                            <th>Empleados</th>
                            <th>Total Bruto</th>
                            <th>Total Neto</th>
                            <th>Ejecutado por</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($runs as $run)
                            <tr>
                                <td>{{ $run->payrollPeriod->pay_cycle->label() }}</td>
                                <td>{{ $run->payrollPeriod->starts_at->format('d/m/Y') }}</td>
                                <td>{{ $run->payrollPeriod->ends_at->format('d/m/Y') }}</td>
                                <td>{{ $run->items->count() }}</td>
                                <td>${{ number_format($run->gross_total, 2) }}</td>
                                <td>${{ number_format($run->net_total, 2) }}</td>
                                <td>{{ $run->executor->name }}</td>
                                <td>{{ $run->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <a href="/admin/payroll-runs/{{ $run->id }}" class="button button-secondary">Ver Detalles</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <!-- Modal para ejecutar nómina -->
    <div id="executeModal" class="modal">
        <div class="modal-content">
            <h2>Ejecutar Nómina</h2>
            <form id="executeForm" method="POST" action="/admin/companies/{{ $company->id }}/payroll-runs">
                @csrf
                <div class="form-group">
                    <label for="payroll_period_id">Período de Nómina *</label>
                    <select id="payroll_period_id" name="payroll_period_id" required>
                        <option value="">Selecciona un período...</option>
                        @foreach($company->payrollPeriods()->where('status', 'open')->get() as $period)
                            <option value="{{ $period->id }}">
                                {{ $period->pay_cycle->label() }} - {{ $period->starts_at->format('d/m/Y') }} a {{ $period->ends_at->format('d/m/Y') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="actions">
                    <button type="button" class="button button-secondary" onclick="hideExecuteModal()">Cancelar</button>
                    <button type="submit" class="button button-success">Ejecutar Nómina</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showExecuteModal() {
            document.getElementById('executeModal').style.display = 'block';
        }

        function hideExecuteModal() {
            document.getElementById('executeModal').style.display = 'none';
        }

        // Cerrar modal al hacer clic fuera
        window.onclick = function(event) {
            const modal = document.getElementById('executeModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>