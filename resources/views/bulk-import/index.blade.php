<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carga Masiva - {{ $company->name }} - Sysnom001</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f3f4f6; color: #111827; }
        .page { max-width: 800px; margin: 0 auto; padding: 2rem; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .card { background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 20px 50px rgba(15,23,42,0.08); margin-bottom: 1.25rem; }
        h1 { margin: 0; font-size: 2rem; }
        h2 { margin: 0 0 1rem; font-size: 1.5rem; }
        p { margin: 0.5rem 0 0; color: #6b7280; }
        .button { display: inline-block; background: #dc2626; color: white; border-radius: 0.75rem; padding: 0.9rem 1.25rem; text-decoration: none; font-weight: 700; border: none; cursor: pointer; }
        .button:hover { background: #b91c1c; }
        .button-secondary { background: #6b7280; }
        .button-secondary:hover { background: #4b5563; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; font-weight: 600; }
        input[type="file"] { width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; }
        .actions { margin-top: 1rem; text-align: right; }
        .alert { padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background: #fee2e2; color: #dc2626; border: 1px solid #fca5a5; }
        .code-block { background: #f3f4f6; padding: 1rem; border-radius: 0.5rem; font-family: monospace; margin: 1rem 0; }
    </style>
</head>
<body>
    <div class="page">
        <header>
            <div>
                <h1>Carga Masiva - {{ $company->name }}</h1>
                <p>Importa empleados desde un archivo CSV.</p>
            </div>
            <div>
                <a href="/admin/companies/{{ $company->id }}/employees" class="button button-secondary">← Empleados</a>
            </div>
        </header>

        <div class="card">
            <h2>Formato del Archivo CSV</h2>
            <p>El archivo debe tener las siguientes columnas en orden:</p>
            <div class="code-block">
employee_number,first_name,last_name,rfc,curp,job_title,department,pay_cycle,daily_salary,start_date,status,bank_account
            </div>
            <p><strong>Ejemplo:</strong></p>
            <div class="code-block">
EMP001,Juan,Pérez,PJUA900101ABC,JUAP900101HDFRRN01,Gerente de Ventas,Ventas,semanal,500.00,2024-01-01,active,123456789012345678
EMP002,María,García,MGAR850202DEF,MAGA850202MDFRRN02,Analista,Recursos Humanos,quincenal,400.00,2024-01-15,active,234567890123456789
            </div>
        </div>

        <div class="card">
            <h2>Subir Archivo</h2>
            <form method="POST" action="/admin/companies/{{ $company->id }}/import-employees" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="file">Archivo CSV *</label>
                    <input type="file" id="file" name="file" accept=".csv,.txt" required>
                </div>

                <div class="actions">
                    <button type="submit" class="button">Importar Empleados</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>