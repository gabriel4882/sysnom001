# Sysnom001 - Sistema de Nómina Multiempresa

Un sistema completo de gestión de nóminas diseñado para empresas mexicanas, soportando múltiples compañías con ciclos de pago semanales, quincenales y mensuales.

## Características Principales

### 🏢 Multiempresa
- Gestión de múltiples empresas desde una sola instalación
- Control de acceso basado en roles por empresa
- Aislamiento de datos entre compañías

### 👥 Gestión de Empleados
- Registro completo de empleados con RFC y CURP
- Salarios diarios configurables
- Ciclos de pago flexibles (semanal, quincenal, mensual)
- Carga masiva desde archivos CSV

### 📊 Nóminas
- Cálculo automático de nóminas con deducciones fiscales
- Períodos configurables por empresa
- Ejecución de corridas de nómina
- Historial completo de pagos

### 📈 Reportes
- Resúmenes de nómina por período
- Historial de pagos por empleado
- Reportes consolidados por empresa
- Estadísticas de nómina

## Tecnologías Utilizadas

- **Laravel 10** - Framework PHP moderno
- **SQLite** - Base de datos ligera y portable
- **Laravel Sanctum** - Autenticación API
- **Blade Templates** - Motor de plantillas
- **Tailwind CSS** - Estilos responsivos

## Instalación

1. Clona el repositorio:
```bash
git clone <repository-url>
cd sysnom001
```

2. Instala las dependencias:
```bash
composer install
npm install
```

3. Configura el entorno:
```bash
cp .env.example .env
php artisan key:generate
```

4. Ejecuta las migraciones y seeders:
```bash
php artisan migrate
php artisan db:seed
```

5. Compila los assets:
```bash
npm run build
```

6. Inicia el servidor:
```bash
php artisan serve
```

## Uso

### Acceso al Sistema
- URL: `http://localhost:8000`
- Usuario por defecto: `admin@sysnom001.com`
- Contraseña: `password`

### API Endpoints

#### Autenticación
- `POST /api/register` - Registro de usuarios
- `POST /api/login` - Inicio de sesión
- `POST /api/logout` - Cierre de sesión
- `GET /api/me` - Información del usuario actual

#### Empresas
- `GET /api/companies` - Lista de empresas
- `POST /api/companies` - Crear empresa

#### Empleados
- `GET /api/companies/{company}/employees` - Lista de empleados
- `POST /api/companies/{company}/employees` - Crear empleado
- `POST /api/companies/{company}/import-employees` - Importar empleados desde CSV

#### Períodos de Nómina
- `GET /api/companies/{company}/payroll-periods` - Lista de períodos
- `POST /api/companies/{company}/payroll-periods` - Crear período
- `PUT /api/payroll-periods/{period}` - Actualizar período

#### Ejecución de Nóminas
- `GET /api/companies/{company}/payroll-runs` - Lista de corridas
- `POST /api/companies/{company}/payroll-runs` - Ejecutar nómina
- `GET /api/payroll-runs/{run}` - Detalles de corrida

#### Reportes
- `GET /api/companies/{company}/reports/payroll-summary` - Resumen de nóminas
- `GET /api/companies/{company}/reports/employee-history` - Historial por empleado
- `GET /api/companies/{company}/reports/company-payroll` - Reporte consolidado

## Formato CSV para Importación

El archivo CSV debe tener las siguientes columnas (en orden):

```csv
employee_number,first_name,last_name,rfc,curp,job_title,department,pay_cycle,daily_salary,start_date,status,bank_account
```

Ejemplo:
```csv
EMP001,Juan,Pérez,PJUA900101ABC,JUAP900101HDFRRN01,Gerente,Ventas,semanal,500.00,2024-01-01,active,123456789012345678
```

## Cálculos de Nómina

### Deducciones Automáticas
- **ISR**: 12% sobre el salario bruto
- **Seguro Social**: 7.5% sobre el salario bruto

### Salarios por Período
- **Semanal**: Salario diario × 7
- **Quincenal**: Salario diario × 15
- **Mensual**: Salario diario × 30

## Seguridad

- Autenticación basada en tokens (Sanctum)
- Autorización por políticas (Policies)
- Validación de datos en todos los endpoints
- Control de acceso por empresa

## Desarrollo

### Ejecutar Pruebas
```bash
php artisan test
```

### Limpiar Caché
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

### Ver Rutas
```bash
php artisan route:list
```

## Contribución

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## Licencia

Este proyecto está bajo la Licencia MIT - ver el archivo [LICENSE](LICENSE) para más detalles.

## Soporte

Para soporte técnico o preguntas, por favor contacta al equipo de desarrollo.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
