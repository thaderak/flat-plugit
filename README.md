# flat-plugit

Bitácora editorial en español que imagina la evolución de PlugiT, desde los primeros trazos en papel hasta una beta de exportación. El relato, las pruebas y las versiones son ficticios. La captura aportada se incluye como referencia visual.

## Ejecutar en local

Con PHP 8.3 o superior y Composer 2, abre una terminal en la carpeta del proyecto y ejecuta:

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
php artisan serve
```

Abre http://127.0.0.1:8000. No requiere base de datos ni compilación de recursos frontend.

La narración se edita en `resources/views/bitacora.blade.php`. Los ejemplos de trazado de la demo se definen en `public/bitacora.js`.
