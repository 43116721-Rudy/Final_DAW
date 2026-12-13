# Documento técnico y manual de usuario

## Problemática y objetivo

La publicación manual de conferencias, talleres y seminarios dificulta la inscripción y el seguimiento. El sistema centraliza eventos académicos, personas inscritas y cupos con persistencia real.

## Manual breve

1. En Inicio revisa métricas, agenda y calendario.
2. En Eventos académicos busca, filtra y cambia entre tarjetas/tabla.
3. Usa Registrar evento para crear una ficha; editar reutiliza el mismo formulario.
4. Abre un detalle para consultar cupos, inscribir o ver inscritos.
5. En Participantes registra personas con DNI ficticio de ocho dígitos.
6. En Inscripciones selecciona un evento y una persona; la API confirma disponibilidad y duplicidad.

## Modelo entidad-relación

```mermaid
erDiagram
  EVENTOS ||--o{ INSCRIPCIONES : recibe
  PARTICIPANTES ||--o{ INSCRIPCIONES : realiza
  EVENTOS { int id_evento PK string nombre int capacidad string estado }
  PARTICIPANTES { int id_participante PK string dni UK string correo }
  INSCRIPCIONES { int id_inscripcion PK int id_evento FK int id_participante FK }
```

## Conclusiones

La solución implementa el núcleo funcional solicitado sobre una arquitectura compatible con XAMPP y deja evidencia separada entre pruebas automatizadas aprobadas y la revisión visual manual pendiente. Antes de publicar, se deben configurar controles de acceso del servidor.
