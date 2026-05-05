<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seleccionar Empresa - Sysnom001</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }
        h1 {
            text-align: center;
            margin-bottom: 2rem;
            color: #333;
        }
        .company-card {
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .company-card:hover {
            background: #f9fafb;
            border-color: #d1d5db;
        }
        .company-name {
            font-weight: bold;
            font-size: 1.1rem;
        }
        .company-info {
            color: #6b7280;
            font-size: 0.9rem;
        }
        .button {
            display: block;
            width: 100%;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 0.5rem;
            padding: 0.75rem;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 1rem;
        }
        .button:hover {
            background: #b91c1c;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Seleccionar Empresa</h1>
        <p>Elige la empresa con la que deseas trabajar:</p>

        <form method="POST" action="{{ route('select-company.post') }}">
            @csrf
            @foreach($companies as $company)
                <label class="company-card">
                    <input type="radio" name="company_id" value="{{ $company->id }}" required style="margin-right: 0.5rem;">
                    <div class="company-name">{{ $company->name }}</div>
                    <div class="company-info">
                        RFC: {{ $company->rfc }} | Empleados: {{ $company->employees_count }}
                    </div>
                </label>
            @endforeach
            <button type="submit" class="button">Continuar</button>
        </form>
    </div>
</body>
</html>