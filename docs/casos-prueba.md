# Casos de prueba

| Código | Tipo | Objetivo | Resultado actual | Estado |
|---|---|---|---|---|
| PU01 | Unitario | Aceptar DNI de 8 dígitos | Jest aprobado | Aprobado |
| PU02 | Unitario | Rechazar DNI incorrecto | Jest aprobado | Aprobado |
| PU03 | Unitario | Validar correo | Jest aprobado | Aprobado |
| PU04 | Unitario | Detectar obligatorios | Jest aprobado | Aprobado |
| PU05 | Unitario | Validar capacidad/fechas | Jest aprobado | Aprobado |
| PC01 | Componente | Renderizar EventCard | Jest aprobado | Aprobado |
| PC02 | Componente | Renderizar EventTable | Jest aprobado | Aprobado |
| PC03 | Componente | Validar EventForm | Jest aprobado | Aprobado |
| PC06 | Componente | Confirmar eliminación | Jest aprobado | Aprobado |
| PI01 | Integración HTTP | Obtener eventos | HTTP 200 real | Aprobado |
| PI02 | Integración HTTP | Crear evento | HTTP 201 en `final_daw_test` | Aprobado |
| PI05 | Integración HTTP | Crear participante | HTTP 201 en `final_daw_test` | Aprobado |
| PI06 | Integración HTTP | Inscribir participante | HTTP 201 en `final_daw_test` | Aprobado |
| PI07 | Integración HTTP | Consultar inscritos | HTTP 200 en `final_daw_test` | Aprobado |
| RN06 | Integración HTTP | Rechazar duplicado | HTTP 409 | Aprobado |
| RN05 | Integración HTTP | Rechazar evento lleno | HTTP 409 | Aprobado |
| RN10 | Integración HTTP | Proteger eliminación | HTTP 409 | Aprobado |
| PF01–PF11 | Cypress | Flujo funcional, imagen institucional y navegación responsive | 6 escenarios ejecutados, 6 aprobados | Aprobado |
