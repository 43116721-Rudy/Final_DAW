# API REST

Base pública: `http://localhost/Final_DAW/api`.

Todas las respuestas exitosas tienen `{ "data": ... }`; los errores tienen `{ "error": { "message": "...", "details": {} } }`.

| Método | Ruta | Uso |
|---|---|---|
| GET | `/health` | Verifica API y conexión a DB |
| GET | `/dashboard` | Métricas, agenda, participación y actividad |
| GET | `/eventos?buscar=&tipo_evento=&estado=&modalidad=&desde=&hasta=` | Lista filtrada |
| GET | `/eventos/:id` | Detalle con inscritos/cupos |
| POST | `/eventos` | Crea evento; responde 201 |
| PUT | `/eventos/:id` | Actualiza evento |
| DELETE | `/eventos/:id` | Elimina si no tiene inscripciones; 204 |
| GET | `/participantes?buscar=&tipo_participante=` | Lista filtrada |
| GET | `/participantes/:id` | Ficha |
| POST | `/participantes` | Crea participante; DNI duplicado 409 |
| GET | `/participantes/:id/inscripciones` | Historial individual |
| GET | `/inscripciones?evento=:id` | Lista global o por evento |
| POST | `/inscripciones` | `{id_evento,id_participante}` con transacción |
| GET | `/eventos/:id/inscritos?buscar=` | Relación y resumen de inscritos |

## Códigos

`200` consulta/actualización correcta, `201` creación, `204` eliminación, `400` entrada inválida, `404` recurso inexistente, `405` método no permitido, `409` conflicto de negocio y `500` error interno sin detalle sensible.

## Ejemplo de inscripción

```json
POST /api/inscripciones
{ "id_evento": 1, "id_participante": 2 }
```

Si el evento está lleno, cancelado/finalizado o la pareja ya existe, la respuesta es `409` y la transacción se revierte.
