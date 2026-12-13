# Matriz de trazabilidad

| Req. | Descripción | Componente React | Endpoint | Regla | Prueba | Evidencia | Estado |
|---|---|---|---|---|---|---|---|
| RF01 | Registrar eventos | EventForm | POST `/eventos` | RN03, RN04, RN08 | PI02 / PC04 | backend + frontend | Implementado |
| RF02 | Visualizar eventos | EventsPage, EventCard, EventTable | GET `/eventos` | RN13 | PI01 / PC01/02 | API smoke | Implementado |
| RF03 | Buscar eventos | SearchBar, EventFilters | GET `/eventos?buscar=` | — | PU07 / PF02 | código de filtros | Implementado |
| RF04 | Actualizar eventos | EventForm | PUT `/eventos/:id` | RN08, RN11 | PI03 | endpoint y formulario | Implementado |
| RF05 | Eliminar eventos | ConfirmDialog | DELETE `/eventos/:id` | RN09, RN10 | PI04 / RN10 | HTTP 204/409 | Implementado |
| RF06 | Registrar participantes | ParticipantForm | POST `/participantes` | RN01, RN02, RN03 | PI05 / PC09 | HTTP 201 | Implementado |
| RF07 | Inscribir participantes | NewEnrollmentPage | POST `/inscripciones` | RN05, RN06, RN07, RN15 | PI06 / RN05/RN06 | HTTP 201/409 | Implementado |
| RF08 | Consultar inscritos | EventEnrollmentsPage, EnrollmentTable | GET `/eventos/:id/inscritos` | RN13, RN14 | PI07 / PC10 | HTTP 200 | Implementado |
