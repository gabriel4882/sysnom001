<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Sysnom001</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f3f4f6; color: #111827; }
        .page { max-width: 1024px; margin: 0 auto; padding: 2rem; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .card { background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 20px 50px rgba(15,23,42,0.08); margin-bottom: 1.25rem; }
        h1 { margin: 0; font-size: 2rem; }
        p { margin: 0.5rem 0 0; color: #6b7280; }
        .button { display: inline-block; background: #dc2626; color: white; border-radius: 0.75rem; padding: 0.9rem 1.25rem; text-decoration: none; font-weight: 700; }
        .module-grid { display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-top: 1rem; }
        .button-module { display: block; padding: 1.25rem; border-radius: 1rem; background: #fff7f7; border: 1px solid #fca5a5; text-decoration: none; color: #991b1b; box-shadow: 0 12px 30px rgba(220, 38, 38, 0.08); transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .button-module:hover { transform: translateY(-2px); box-shadow: 0 18px 40px rgba(220, 38, 38, 0.14); }
        .button-module strong { display: block; font-size: 1.05rem; margin-bottom: 0.5rem; }
        .button-module p { margin: 0; color: #6b7280; line-height: 1.5; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { text-align: left; padding: 0.95rem; border-bottom: 1px solid #e5e7eb; }
        th { color: #374151; font-weight: 700; }
        td { color: #4b5563; }
    </style>
</head>
<body>
    <div class="page">
        <header>
            <div>
                <h1>Bienvenido, {{ auth()->user()->name }}</h1>
                <p>Administra empresas, nóminas y empleados desde tu panel.</p>
            </div>
            <div>
                @if($companies->count() > 1)
                    <form method="GET" action="{{ route('select-company') }}" style="display: inline;">
                        <button class="button" type="submit">Cambiar Empresa</button>
                    </form>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="display: inline; margin-left: 1rem;">
                    @csrf
                    <button class="button" type="submit">Cerrar sesión</button>
                </form>
            </div>
        </header>

        <div class="card">
            <h2>Módulos del sistema</h2>
            <p>Accede rápidamente a las funciones principales de Sysnom001.</p>

            @php
                $defaultLink = $defaultCompany ? '/admin/companies/' . $defaultCompany->id . '/employees' : '/admin/companies';
            @endphp

            <div class="module-grid">
                <a href="/admin/companies" class="button-module">
                    <strong>Empresas</strong>
                    <p>Gestiona las empresas y su configuración.</p>
                </a>

                <a href="{{ $defaultCompany ? '/admin/companies/' . $defaultCompany->id . '/employees' : '/admin/companies' }}" class="button-module">
                    <strong>Empleados</strong>
                    <p>{{ $defaultCompany ? 'Administra los empleados de ' . $defaultCompany->name : 'Selecciona una empresa primero' }}</p>
                </a>

                <a href="{{ $defaultCompany ? '/admin/companies/' . $defaultCompany->id . '/payroll-periods' : '/admin/companies' }}" class="button-module">
                    <strong>Períodos de Nómina</strong>
                    <p>{{ $defaultCompany ? 'Configura los períodos para ' . $defaultCompany->name : 'Selecciona una empresa primero' }}</p>
                </a>

                <a href="{{ $defaultCompany ? '/admin/companies/' . $defaultCompany->id . '/payroll-runs' : '/admin/companies' }}" class="button-module">
                    <strong>Ejecución de Nóminas</strong>
                    <p>{{ $defaultCompany ? 'Ejecuta nóminas para ' . $defaultCompany->name : 'Selecciona una empresa primero' }}</p>
                </a>

                <a href="{{ $defaultCompany ? '/admin/companies/' . $defaultCompany->id . '/import-employees' : '/admin/companies' }}" class="button-module">
                    <strong>Carga Masiva</strong>
                    <p>{{ $defaultCompany ? 'Importa empleados para ' . $defaultCompany->name : 'Selecciona una empresa primero' }}</p>
                </a>

                <a href="{{ $defaultCompany ? '/admin/companies/' . $defaultCompany->id . '/reports/payroll-summary' : '/admin/companies' }}" class="button-module">
                    <strong>Reportes</strong>
                    <p>{{ $defaultCompany ? 'Genera reportes para ' . $defaultCompany->name : 'Selecciona una empresa primero' }}</p>
                </a>
            </div>

                <a href="{{ $defaultLink }}" class="button-module">
                    <strong>Carga Masiva</strong>
                    <p>{{ $defaultCompany ? 'Importa empleados para ' . $defaultCompany->name : 'Selecciona una empresa primero' }}</p>
                </a>

                <a href="{{ $defaultLink }}" class="button-module">
                    <strong>Reportes</strong>
                    <p>{{ $defaultCompany ? 'Genera reportes para ' . $defaultCompany->name : 'Selecciona una empresa primero' }}</p>
                </a>
            </div>
        </div>

        <div class="card">
            <h2>Empresas asignadas</h2>
            @if ($companies->isEmpty())
                <p>No tienes empresas registradas aún.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Empresa</th>
                            <th>RFC</th>
                            <th>Empleados</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($companies as $company)
                            <tr>
                                <td>{{ $company->name }}</td>
                                <td>{{ $company->rfc }}</td>
                                <td>{{ $company->employees_count }}</td>
                                <td>
                                    <a href="/admin/companies/{{ $company->id }}/employees" class="button button-secondary">Empleados</a>
                                    <a href="/admin/companies/{{ $company->id }}/payroll-periods" class="button button-secondary">Períodos</a>
                                    <a href="/admin/companies/{{ $company->id }}/payroll-runs" class="button button-secondary">Nóminas</a>
                                    <a href="/admin/companies/{{ $company->id }}/reports/payroll-summary" class="button button-secondary">Reportes</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</body>
</html>
