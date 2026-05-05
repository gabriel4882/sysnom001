<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Períodos de Nómina - {{ $company->name }} - Sysnom001</title>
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
        .status-open { color: #059669; }
        .status-closed { color: #dc2626; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; }
        .modal-content { background: white; margin: 10% auto; padding: 2rem; border-radius: 1rem; width: 90%; max-width: 500px; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; font-weight: 600; }
        input, select, textarea { width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; }
        textarea { resize: vertical; min-height: 80px; }
        .actions { margin-top: 1rem; text-align: right; }
        .alert { padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
    </style>
</head>
<body>
    <div class="page">
        <header>
            <div>
                <h1>Períodos de Nómina - {{ $company->name }}</h1>
                <p>Configura los períodos para ejecutar nóminas.</p>
            </div>
            <div>
                <a href="{{ route('dashboard') }}" class="button button-secondary">← Volver al Dashboard</a>
                <a href="/admin/companies/{{ $company->id }}/employees" class="button button-secondary">← Empleados</a>
                <a href="#create-section" class="button">Nuevo Período</a>
            </div>
        </header>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert" style="background: #fee2e2; color: #dc2626; border: 1px solid #fca5a5;">
                <ul style="margin: 0; padding-left: 1rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div id="create-section" class="card">
            <h2>Crear Nuevo Período</h2>
            <form method="POST" action="/admin/companies/{{ $company->id }}/payroll-periods">
                @csrf
                <div class="form-group">
                    <label for="pay_cycle">Ciclo de Pago *</label>
                    <select id="pay_cycle" name="pay_cycle" required onchange="updateEndDate()">
                        <option value="semanal" {{ old('pay_cycle') === 'semanal' ? 'selected' : '' }}>Semanal</option>
                        <option value="quincenal" {{ old('pay_cycle') === 'quincenal' ? 'selected' : '' }}>Quincenal</option>
                        <option value="mensual" {{ old('pay_cycle') === 'mensual' ? 'selected' : '' }}>Mensual</option>
                    </select>
                    @error('pay_cycle')
                        <span style="color: #dc2626; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="starts_at">Fecha de Inicio *</label>
                    <input type="date" id="starts_at" name="starts_at" required onchange="updateEndDate()" value="{{ old('starts_at') }}">
                    @error('starts_at')
                        <span style="color: #dc2626; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="ends_at">Fecha de Fin *</label>
                    <input type="date" id="ends_at" name="ends_at" required value="{{ old('ends_at') }}">
                    @error('ends_at')
                        <span style="color: #dc2626; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="remarks">Observaciones</label>
                    <textarea id="remarks" name="remarks" placeholder="Observaciones opcionales...">{{ old('remarks') }}</textarea>
                    @error('remarks')
                        <span style="color: #dc2626; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="actions">
                    <button type="submit" class="button button-success">Guardar Período</button>
                </div>
            </form>
        </div>

        <div class="card">
            <h2>Períodos Registrados ({{ $periods->count() }})</h2>
            @if($periods->isEmpty())
                <p>No hay períodos de nómina configurados.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Ciclo</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha Fin</th>
                            <th>Días</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($periods as $period)
                            <tr>
                                <td>{{ $period->pay_cycle->label() }}</td>
                                <td>{{ $period->starts_at->format('d/m/Y') }}</td>
                                <td>{{ $period->ends_at->format('d/m/Y') }}</td>
                                <td>{{ $period->days }}</td>
                                <td>
                                    <span class="status-{{ $period->status }}">
                                        {{ ucfirst($period->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($period->status === 'open')
                                        <a href="/admin/companies/{{ $company->id }}/payroll-runs" class="button button-success">Ejecutar Nómina</a>
                                        <button class="button button-secondary" onclick="closePeriod({{ $period->id }})">Cerrar</button>
                                    @else
                                        <span>Período cerrado</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <script>
        function updateEndDate() {
            const payCycle = document.getElementById('pay_cycle').value;
            const startsAt = document.getElementById('starts_at').value;
            const endsAt = document.getElementById('ends_at');

            if (startsAt && payCycle) {
                const startDate = new Date(startsAt);
                let endDate = new Date(startDate);

                switch(payCycle) {
                    case 'semanal':
                        endDate.setDate(startDate.getDate() + 6);
                        break;
                    case 'quincenal':
                        endDate.setDate(startDate.getDate() + 14);
                        break;
                    case 'mensual':
                        endDate.setDate(startDate.getDate() + 29);
                        break;
                }

                endsAt.value = endDate.toISOString().split('T')[0];
            }
        }

        function closePeriod(periodId) {
            if (confirm('¿Estás seguro de que quieres cerrar este período? No podrás ejecutar nóminas en él después.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/payroll-periods/${periodId}`;

                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'PUT';

                const statusInput = document.createElement('input');
                statusInput.type = 'hidden';
                statusInput.name = 'status';
                statusInput.value = 'closed';

                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';

                form.appendChild(methodInput);
                form.appendChild(statusInput);
                form.appendChild(csrfInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>