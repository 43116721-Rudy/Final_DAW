# Estrategia de pruebas

## Capas

1. Unitarias: `frontend/src/tests/utils.test.js` cubre DNI, correo, obligatorios, capacidad, fechas, cupos y porcentaje.
2. Componentes: `frontend/src/tests` usa Jest, Testing Library y userEvent para dashboard, tarjetas, tablas, formularios, confirmación, carga/error, notificaciones e inscritos.
3. HTTP/API: `backend/tests/api_smoke.php` es smoke no destructivo; el flujo ejecutado contra `final_daw_test` comprobó reglas de inscripción y eliminación.
4. Funcionales: `frontend/cypress/e2e/academic-flow.cy.js` contiene búsqueda, registro de participante, consulta de inscritos y validación desde navegador.

## Aislamiento

La base de pruebas es `final_daw_test`, separada de `final_daw`. El seed principal solo usa correos ficticios `example.test`. Cypress debe ejecutarse con datos controlados o reset de la base de pruebas.

## Cobertura

Jest mide `src/components` y `src/utils`, con umbrales globales de 70% statements, functions y lines, y 60% branches. Las páginas y servicios se validan mediante Cypress y las pruebas HTTP.

## Criterio de reporte

Solo se marca «Aprobado» cuando existe salida de ejecución. La ejecución actual de Jest, cobertura, build y Cypress queda aprobada; la revisión visual responsive permanece manual.
