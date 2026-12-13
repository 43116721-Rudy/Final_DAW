# Resultados reales de verificación

Fecha de ejecución del diagnóstico y pruebas: 13/12/2026.

## Ejecutado

- `php -l`: 12 archivos PHP sin errores de sintaxis.
- Smoke HTTP Apache/MariaDB: 6/6 aprobados (`health`, `eventos`, búsqueda de eventos, `participantes`, búsqueda de participantes y `dashboard`, todos HTTP 200).
- Jest: 5 suites, 20 pruebas aprobadas.
- Cobertura Jest de componentes y utilidades: 88.66% statements, 70.55% branches, 85.54% functions y 100% lines; umbrales configurados aprobados.
- Build Vite: aprobado; se generaron `index.html` y `assets/` en la raíz pública.
- Cypress: 6/6 escenarios aprobados en Electron headless (`PF01` imagen, `PF02`, `PF05`, `PF07`, `PF10`, `PF11` responsive).
- Búsqueda de eventos con `buscar=Foro`: HTTP 200 tras corregir los placeholders PDO repetidos.
- Reparación UTF-8 de los datos seed aplicada; la API devuelve correctamente tildes, ñ, `·` y `–`.
- Flujo de integración aislado en `final_daw_test`: creación de evento 201, participante 201, inscripción 201, consulta de inscritos 200, inscripción duplicada 409, cupo lleno 409, eliminación con inscripción 409 y eliminación sin inscripción 204.
- Importación de `schema.sql`, `seed.sql` y `test-schema.sql` completada en bases nuevas.

## Limitaciones

- Vite muestra advertencias por publicar deliberadamente en la raíz de XAMPP y por un import dinámico/estático redundante de `enrollmentService.js`; no impiden el build.
- La interfaz responsive y la consola del navegador requieren una revisión visual manual adicional en distintos tamaños.

## Comandos de cierre

```powershell
cd frontend
npm install
npm run test:coverage
npm run build
$env:CYPRESS_BASE_URL='http://localhost/Final_DAW/'
npm run cy:run
```
