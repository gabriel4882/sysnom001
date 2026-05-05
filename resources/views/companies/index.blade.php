<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empresas - Sysnom001</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f3f4f6; color: #111827; }
        .page { max-width: 1024px; margin: 0 auto; padding: 2rem; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .card { background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 20px 50px rgba(15,23,42,0.08); margin-bottom: 1.25rem; }
        h1 { margin: 0; font-size: 2rem; }
        p { margin: 0.5rem 0 0; color: #6b7280; }
        .button { display: inline-block; background: #dc2626; color: white; border-radius: 0.75rem; padding: 0.9rem 1.25rem; text-decoration: none; font-weight: 700; border: none; cursor: pointer; }
        .button:hover { background: #b91c1c; }
        .button-secondary { background: #6b7280; }
        .button-secondary:hover { background: #4b5563; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { text-align: left; padding: 0.95rem; border-bottom: 1px solid #e5e7eb; }
        th { color: #374151; font-weight: 700; }
        td { color: #4b5563; }
        .status-active { color: #059669; }
        .status-inactive { color: #dc2626; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; }
        .modal-content { background: white; margin: 10% auto; padding: 2rem; border-radius: 1rem; width: 90%; max-width: 500px; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; font-weight: 600; }
        input, select { width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; }
        .actions { margin-top: 1rem; text-align: right; }
    </style>
</head>
<body>
    <div class="page">
        <header>
            <div>
                <h1>Empresas</h1>
                <p>Gestiona las empresas del sistema.</p>
            </div>
            <div>
                <a href="{{ route('dashboard') }}" class="button button-secondary">← Volver al Dashboard</a>
                <button class="button" onclick="showCreateModal()">Nueva Empresa</button>
            </div>
        </header>

        <div class="card">
            <h2>Empresas Registradas</h2>
            @if($companies->isEmpty())
                <p>No hay empresas registradas aún.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>RFC</th>
                            <th>Empleados</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($companies as $company)
                            <tr>
                                <td>{{ $company->name }}</td>
                                <td>{{ $company->rfc ?: 'N/A' }}</td>
                                <td>{{ $company->employees_count }}</td>
                                <td>
                                    <span class="status-{{ $company->active ? 'active' : 'inactive' }}">
                                        {{ $company->active ? 'Activa' : 'Inactiva' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="/admin/companies/{{ $company->id }}/employees" class="button button-secondary">Empleados</a>
                                    <a href="/admin/companies/{{ $company->id }}/payroll-periods" class="button button-secondary">Períodos</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <!-- Modal para crear empresa -->
    <div id="createModal" class="modal">
        <div class="modal-content">
            <h2>Crear Nueva Empresa</h2>
            <form id="createForm" method="POST" action="/admin/companies">
                @csrf
                <div class="form-group">
                    <label for="name">Nombre de la Empresa *</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="rfc">RFC</label>
                    <input type="text" id="rfc" name="rfc" maxlength="20">
                </div>
                <div class="form-group">
                    <label for="active">Estado</label>
                    <select id="active" name="active">
                        <option value="1">Activa</option>
                        <option value="0">Inactiva</option>
                    </select>
                </div>
                <div class="actions">
                    <button type="button" class="button button-secondary" onclick="hideCreateModal()">Cancelar</button>
                    <button type="submit" class="button">Crear Empresa</button>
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