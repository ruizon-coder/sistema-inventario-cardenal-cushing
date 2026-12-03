# Sistema de Control de Inventario – Colegio Cardenal Cushing

Aplicación web para registrar, controlar y reportar los bienes del **Colegio Cardenal Cushing**: qué hay, cuánto hay y dónde está, con un historial de altas y bajas y reportes descargables en PDF y Excel.

![Panel de control](docs/capturas/dashboard.png)

## Tecnologías

| Capa | Herramientas |
| --- | --- |
| Backend | PHP 8.2 · Laravel 12 |
| Base de datos | MySQL |
| Frontend | Blade · Bootstrap 5 · CSS propio |
| Reportes | DomPDF (PDF) · PhpSpreadsheet (Excel) |

## Funcionalidades

- **Inicio de sesión con carnet de identidad** y control de acceso por roles (administrador / usuario).
- **Panel de control** con resumen de ítems, unidades disponibles, ubicaciones y movimientos.
- **Inventario**: alta, edición y baja de ítems con fotografía, descripción, cantidad y ubicación.
- **Buscador** por nombre, descripción o ubicación (reconoce plurales: "sillas" encuentra "Silla").
- **Exportación a Excel y PDF** del inventario completo o solo de los resultados de una búsqueda, con formato institucional y total de unidades.
- **Ubicaciones**: registro de los espacios del colegio (aulas, baños, armarios…) con fotografía.
- **Reportes de movimiento**: registro de altas y bajas con responsable, motivo y fecha; el stock se actualiza automáticamente y cada reporte se descarga en PDF.
- **Gestión de usuarios** (solo administrador).

## Capturas

### Inicio de sesión
![Inicio de sesión](docs/capturas/login.png)

### Inventario
![Inventario](docs/capturas/inventario.png)

### Búsqueda y exportación
![Búsqueda en el inventario](docs/capturas/inventario-busqueda.png)

### Reporte PDF del inventario
![Reporte PDF](docs/capturas/pdf-inventario.png)

### Registro de ítems
![Nuevo ítem](docs/capturas/nuevo-item.png)

### Ubicaciones
![Ubicaciones](docs/capturas/ubicaciones.png)

### Reportes de movimiento
![Reportes](docs/capturas/reportes.png)

### Registrar alta o baja
![Nuevo reporte](docs/capturas/nuevo-reporte.png)

> Las capturas usan datos de prueba.

## Instalación local

Requisitos: PHP 8.2+, Composer, MySQL (por ejemplo, con XAMPP).

```bash
composer install
cp .env.example .env        # configurar DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan serve
```

Para crear el usuario administrador, definir `MASTER_CI` y `MASTER_PASSWORD` (mínimo 8 caracteres) en `.env` y ejecutar:

```bash
php artisan db:seed --class=MasterSeeder
```

## Autor

Desarrollado por **[ruizon-coder](https://github.com/ruizon-coder)**.

© 2026 Todos los derechos reservados. Este código no tiene licencia de uso: no se permite copiarlo, modificarlo ni distribuirlo sin autorización del autor.
