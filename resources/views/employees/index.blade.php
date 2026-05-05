<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empleados - {{ $company->name }} - Sysnom001</title>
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
        .status-active { color: #059669; }
        .status-inactive { color: #dc2626; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; }
        .modal-content { background: white; margin: 5% auto; padding: 2rem; border-radius: 1rem; width: 90%; max-width: 600px; max-height: 80vh; overflow-y: auto; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; font-weight: 600; }
        input, select { width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; }
        .form-row { display: flex; gap: 1rem; }
        .form-row .form-group { flex: 1; }
        .actions { margin-top: 1rem; text-align: right; }
        .alert { padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
    </style>
</head>
<body>
    <div class="page">
        <header>
            <div>
                <h1>Empleados - {{ $company->name }}</h1>
                <p>Gestiona los empleados de la empresa.</p>
            </div>
            <div>
                <a href="{{ route('dashboard') }}" class="button button-secondary">← Volver al Dashboard</a>
                <a href="/admin/companies" class="button button-secondary">← Empresas</a>
                <button class="button" onclick="showCreateModal()">Nuevo Empleado</button>
                <a href="/admin/companies/{{ $company->id }}/import-employees" class="button button-success">Importar CSV</a>
            </div>
        </header>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <h2>Empleados Registrados ({{ $employees->count() }})</h2>
            @if($employees->isEmpty())
                <p>No hay empleados registrados en esta empresa.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Número</th>
                            <th>Nombre</th>
                            <th>Puesto</th>
                            <th>Departamento</th>
                            <th>Ciclo de Pago</th>
                            <th>Salario Diario</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employees as $employee)
                            <tr>
                                <td>{{ $employee->employee_number }}</td>
                                <td>{{ $employee->full_name }}</td>
                                <td>{{ $employee->job_title ?: 'N/A' }}</td>
                                <td>{{ $employee->department ?: 'N/A' }}</td>
                                <td>{{ $employee->pay_cycle->label() }}</td>
                                <td>${{ number_format($employee->daily_salary, 2) }}</td>
                                <td>
                                    <span class="status-{{ $employee->status }}">
                                        {{ ucfirst($employee->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <!-- Modal para crear empleado -->
    <div id="createModal" class="modal">
        <div class="modal-content">
            <h2>Crear Nuevo Empleado</h2>
            <form id="createForm" method="POST" action="/admin/companies/{{ $company->id }}/employees">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="employee_number">Número de Empleado *</label>
                        <input type="text" id="employee_number" name="employee_number" required>
                    </div>
                    <div class="form-group">
                        <label for="status">Estado</label>
                        <select id="status" name="status">
                            <option value="active">Activo</option>
                            <option value="inactive">Inactivo</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">Nombre *</label>
                        <input type="text" id="first_name" name="first_name" required>
                    </div>
                    <div class="form-group">
                        <label for="last_name">Apellido *</label>
                        <input type="text" id="last_name" name="last_name" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="rfc">RFC</label>
                        <input type="text" id="rfc" name="rfc" maxlength="13">
                    </div>
                    <div class="form-group">
                        <label for="curp">CURP</label>
                        <input type="text" id="curp" name="curp" maxlength="18">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="job_title">Puesto</label>
                        <input type="text" id="job_title" name="job_title">
                    </div>
                    <div class="form-group">
                        <label for="department">Departamento</label>
                        <input type="text" id="department" name="department">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="pay_cycle">Ciclo de Pago *</label>
                        <select id="pay_cycle" name="pay_cycle" required>
                            <option value="semanal">Semanal</option>
                            <option value="quincenal">Quincenal</option>
                            <option value="mensual">Mensual</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="daily_salary">Salario Diario *</label>
                        <input type="number" id="daily_salary" name="daily_salary" step="0.01" min="0" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="start_date">Fecha de Inicio *</label>
                        <input type="date" id="start_date" name="start_date" required>
                    </div>
                    <div class="form-group">
                        <label for="bank_account">Cuenta Bancaria</label>
                        <input type="text" id="bank_account" name="bank_account" maxlength="32">
                    </div>
                </div>

                <div class="actions">
                    <button type="button" class="button button-secondary" onclick="hideCreateModal()">Cancelar</button>
                    <button type="submit" class="button">Crear Empleado</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showCreateModal() {
            document.getElementById('createModal').style.display = 'block';
        }

        function hideCreateModal() {
            document.getElementById('createModal').style.display = 'none';
        }

        // Cerrar modal al hacer clic fuera
        window.onclick = function(event) {
            const modal = document.getElementById('createModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>