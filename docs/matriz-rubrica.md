# Matriz de cumplimiento de rúbrica

| Criterio | Máx. | Condición Excelente | Implementación | Evidencia | Estado |
|---|---:|---|---|---|---|
| 1. Estructura React y componentes | 4 | Componentes reutilizables organizados | Layout, dashboard, formularios, tablas, hooks y servicios separados | `frontend/src/components`, `docs/componentes-react.md` | Implementado y probado |
| 2. UX/UI y diseño | 4 | Interfaz intuitiva, responsive y centrada en usuario | Sistema visual UNALBE, agenda editorial, calendario, estados, móvil y accesibilidad | `frontend/src/styles/global.css`, `docs/diseno-ux-ui.md` | Implementado; QA visual manual pendiente |
| 3. Backend y datos | 4 | API REST completa y estado persistente | PHP/PDO, MariaDB, validación, consultas parametrizadas y transacción de cupos | `backend/`, `database/`, smoke + integración HTTP | Implementado y verificado parcialmente |
| 4. Testing frontend | 4 | Cobertura amplia unitaria/componentes | Suites Jest y cobertura configuradas con PU/PC | `frontend/src/tests`, `jest.config.cjs` | Ejecutado: cobertura sobre umbral |
| 5. Integración y funcionales | 4 | Casos completos ejecutados/documentados | Smoke e integración HTTP reales; Cypress ejecutado | `backend/tests`, `frontend/cypress`, `docs/resultados-pruebas.md` | Verificado; QA visual manual pendiente |

Esta matriz no asigna una calificación oficial.
