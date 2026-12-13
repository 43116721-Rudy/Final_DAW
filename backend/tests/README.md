# Pruebas HTTP de integración

`api_smoke.php` valida de forma no destructiva `/health`, `/eventos`, búsquedas de eventos y participantes, `/participantes` y `/dashboard` contra la URL indicada por `API_BASE_URL`.

Antes de ejecutarlo, importa `database/test-schema.sql` en `final_daw_test` usando el cliente con `--default-character-set=utf8mb4`, configura el backend para esa base y levanta Apache. El script no registra, actualiza ni elimina datos y no usa la base principal para mutaciones.

```powershell
$env:API_BASE_URL = 'http://localhost/Final_DAW/api'
php backend/tests/api_smoke.php
```
