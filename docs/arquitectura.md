# Arquitectura del proyecto

## Decisión técnica

El diagnóstico verificó Apache/XAMPP y PHP activos, mientras que no existía un servicio Node permanente. Por ello se usa PHP 8.2 + PDO para la API desplegable en Apache; Node.js solo se utiliza para Vite y las herramientas de prueba. El frontend conserva React, Axios, React Router, Bootstrap 5 y JavaScript/JSX.

## Capas

```mermaid
flowchart LR
  U[Usuario] --> R[React Router]
  R --> C[Componentes y páginas JSX]
  C --> S[Servicios Axios]
  S --> A[Apache /api]
  A --> CT[PHP API + validadores]
  CT --> RE[Repositorios PDO]
  RE --> DB[(MariaDB InnoDB)]
```

La API no expone credenciales ni detalles internos. Las consultas son parametrizadas; `EnrollmentRepository` abre una transacción y bloquea el evento con `FOR UPDATE` antes de validar cupos e insertar.

## Estructura

- `frontend/src/components`: piezas reutilizables de navegación, dashboard, eventos, participantes e inscripciones.
- `frontend/src/pages`: rutas de usuario.
- `frontend/src/services`: instancia Axios y servicios por recurso.
- `backend/src/config`: entorno y conexión PDO.
- `backend/src/validators`: reglas de entrada críticas.
- `backend/src/repositories`: acceso a datos por agregado.
- `backend/public/index.php`: router HTTP JSON.
- `database`: DDL, datos ficticios y esquema de pruebas.

## Persistencia y despliegue

La URL pública esperada es `http://localhost/Final_DAW/`. `frontend/vite.config.js` genera el paquete en la raíz pública después de `npm run build`; `.htaccess` envía las rutas de la SPA a `index.html` y mantiene `/api` separado.
