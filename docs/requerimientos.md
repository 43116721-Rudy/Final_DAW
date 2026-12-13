# Requerimientos y reglas de negocio

## Requerimientos funcionales

| Código | Descripción | Evidencia principal |
|---|---|---|
| RF01 | Registrar eventos | `EventForm`, `POST /api/eventos` |
| RF02 | Visualizar eventos | `EventsPage`, `GET /api/eventos` |
| RF03 | Buscar eventos | `EventFilters`, parámetro `buscar` |
| RF04 | Actualizar eventos | `EventForm`, `PUT /api/eventos/:id` |
| RF05 | Eliminar eventos | `ConfirmDialog`, `DELETE /api/eventos/:id` |
| RF06 | Registrar participantes | `ParticipantForm`, `POST /api/participantes` |
| RF07 | Inscribir participantes | `NewEnrollmentPage`, `POST /api/inscripciones` |
| RF08 | Consultar inscritos | `EventEnrollmentsPage`, `GET /api/eventos/:id/inscritos` |

## Reglas

RN01 DNI de ocho dígitos y único; RN02 correo válido; RN03 campos obligatorios; RN04 capacidad positiva; RN05 no superar capacidad; RN06 no duplicar inscripción; RN07 bloquear eventos cancelados/finalizados; RN08 fecha fin posterior; RN09 confirmar eliminación; RN10 proteger eventos con inscripciones; RN11 no reducir capacidad bajo inscritos; RN12 validar también backend; RN13 persistir en MariaDB; RN14 estadísticas desde consultas; RN15 bloquear el evento dentro de una transacción.
