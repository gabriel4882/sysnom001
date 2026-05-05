<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de Importación - {{ $company->name }} - Sysnom001</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f3f4f6; color: #111827; }
        .page { max-width: 800px; margin: 0 auto; padding: 2rem; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .card { background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 20px 50px rgba(15,23,42,0.08); margin-bottom: 1.25rem; }
        h1 { margin: 0; font-size: 2rem; }
        h2 { margin: 0 0 1rem; font-size: 1.5rem; }
        p { margin: 0.5rem 0 0; color: #6b7280; }
        .button { display: inline-block; background: #dc2626; color: white; border-radius: 0.75rem; padding: 0.9rem 1.25rem; text-decoration: none; font-weight: 700; }
        .button:hover { background: #b91c1c; }
        .button-secondary { background: #6b7280; }
        .button-secondary:hover { background: #4b5563; }
        .alert { padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background: #fee2e2; color: #dc2626; border: 1px solid #fca5a5; }
        .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; margin: 1rem 0; }
        .summary-item { background: #f9fafb; padding: 1rem; border-radius: 0.5rem; text-align: center; }
        .summary-item strong { display: block; font-size: 1.5rem; color: #111827; }
        .summary-item span { color: #6b7280; font-size: 0.9rem; }
        .error-list { background: #f9fafb; padding: 1rem; border-radius: 0.5rem; margin: 1rem 0; }
        .error-item { margin-bottom: 0.5rem; padding: 0.5rem; background: white; border-radius: 0.25rem; border-left: 4px solid #dc2626; }
    </style>
</head>
<body>
    <div class="page">
        <header>
            <div>
                <h1>Resultado de Importación</h1>
                <p>Empresa: {{ $company->name }}</p>
            </div>
            <div>
                <a href="/admin/companies/{{ $company->id }}/employees" class="button button-secondary">Ver Empleados</a>
                <a href="/admin/companies/{{ $company->id }}/import-employees" class="button">Nueva Importación</a>
            </div>
        </header>

        <div class="card">
            <h2>Resumen de la Importación</h2>
            <div class="summary-grid">
                <div class="summary-item">
                    <strong>{{ $imported }}</strong>
                    <span>Empleados Importados</span>
                </div>
                <div class="summary-item">
                    <strong>{{ count($errors) }}</strong>
                    <span>Errores</span>
                </div>
            </div>

            @if($imported > 0)
                <div class="alert alert-success">
                    ✅ Se importaron exitosamente {{ $imported }} empleados.
                </div>
            @endif

            @if(count($errors) > 0)
                <div class="alert alert-error">
                    ⚠️ Se encontraron {{ count($errors) }} errores durante la importación.
                </div>

                <h3>Detalles de Errores</h3>
                <div class="error-list">
                    @foreach($errors as $error)
                        <div class="error-item">
                            <strong>Fila:</strong> {{ implode(', ', $error['row']) }}
                            <br>
                            <strong>Errores:</strong> {{ implode(', ', $error['errors']) }}
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</body>
</html>