# Cotizaciones Demo

Maqueta funcional en Laravel con una base SQLite local y datos ficticios. El panel usa Inter local, superficies oscuras y acentos malva. Administración y ventas muestran actividad y series de importes calculados con los registros visibles para cada rol.

## Inicio local

En esta copia de Windows puedes usar `iniciar-demo.cmd` y abrir [el portal de acceso](http://127.0.0.1:8000/login). Si el portal ya está abierto en ese puerto, puedes acceder directamente desde el navegador.

Con PHP 8.4, Composer y Node.js disponibles, ejecuta estos comandos desde esta carpeta en PowerShell.

```powershell
composer install
npm.cmd ci
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Path database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm.cmd run build
php artisan serve
```

Abre [el portal de acceso](http://127.0.0.1:8000/login). Si esta copia ya tiene su base y sus dependencias, basta con `php artisan serve`.

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Administrador | `admin@example.test` | `DemoAdmin2026!` |
| Vendedor | `ventas@example.test` | `DemoVentas2026!` |
| Soporte | `soporte@example.test` | `DemoSoporte2026!` |

Para crear una cotización de prueba, entra como vendedor, elige el cliente ficticio y agrega uno de los productos del catálogo. El panel de administración permite revisar los estados, descargar el PDF y modificar las tasas de ejemplo.

