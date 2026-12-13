# Componentes React

## Reutilización

`AppLayout`, `InstitutionalHeader`, `NavigationBar`, `Footer`, `PageHeader`, `StatusBadge`, `CapacityProgress`, `SearchBar`, `LoadingState`, `EmptyState`, `ErrorState`, `ConfirmDialog` y `NotificationToast` se comparten en las rutas.

`EventForm` sirve para alta y edición mediante `initialValues` y `onSubmit`. `EventCard` y `EventTable` representan la misma colección en dos vistas. `ParticipantForm` concentra la validación de DNI/correo. `EnrollmentTable` sirve tanto para el evento como para la ficha de participante.

## Estado

El estado remoto se mantiene en cada página con `useAsync`, `useEffect` y servicios Axios. Los filtros son estado local derivado en la solicitud. No se usa LocalStorage como fuente de datos: la autoridad es MariaDB a través de la API.

## Rutas

`/`, `/eventos`, `/eventos/nuevo`, `/eventos/:id`, `/eventos/:id/editar`, `/eventos/:id/inscritos`, `/participantes`, `/participantes/nuevo`, `/participantes/:id`, `/inscripciones` y `/inscripciones/nueva`.
