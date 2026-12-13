# Sistema de Gestión de Eventos Académicos

Aplicación web para registrar eventos, participantes e inscripciones de la **Universidad Nacional de América Ludovico Bertonio (UNALBE)**, Chucuito – Juli, Puno, Perú. Su propuesta institucional usa el lema «El conocimiento nos reúne.»

## Estado verificable

- Frontend React/Vite, React Router, Axios y Bootstrap 5 implementado en `frontend/`.
- API REST PHP 8.2 + PDO compatible con Apache/XAMPP implementada en `backend/`.
- Modelo MySQL/MariaDB normalizado y seed ficticio en `database/`.
- Smoke HTTP contra Apache y flujo de integración contra `final_daw_test` ejecutados y aprobados.
- Build, Jest (20 pruebas y cobertura) y Cypress fueron ejecutados y aprobados; las páginas/servicios quedan cubiertos por los flujos E2E y HTTP.

## Requisitos detectados

La inspección de este equipo confirmó Windows, Apache XAMPP activo en los puertos 80/443, MariaDB en 3306, PHP 8.2.12, Node.js 24.15.0, npm 11.12.1 y Git 2.56.1.1. `Final_DAW` no tenía archivos ni repositorio previo al desarrollo.

## Arquitectura

```text
Apache /Final_DAW/
├── frontend/          código fuente React + Vite
├── backend/public/    entrada PHP; se expone mediante /api/*
├── backend/src/       configuración, validadores y repositorios PDO
└── database/          esquema, seed y esquema independiente de pruebas
```

Apache reescribe `/Final_DAW/api/...` a `backend/public/index.php`; las rutas que no son archivos regresan a `index.html` para React Router. Las credenciales se leen desde variables de entorno o `.env`, nunca se guardan en Git.

## Instalación en Windows / PowerShell

1. Inicia Apache y MySQL/MariaDB desde XAMPP.
2. Crea la base propuesta si aún no existe. Los siguientes comandos solo crean bases nuevas; no deben ejecutarse sobre una base existente sin respaldo:

```powershell
cd C:\xampp\htdocs\Final_DAW
$mysql = 'C:\xampp\mysql\bin\mysql.exe'
& $mysql --default-character-set=utf8mb4 -u root < database\schema.sql
& $mysql --default-character-set=utf8mb4 -u root < database\seed.sql
```

Si una instalación existente muestra `??` en tildes o ñ, ejecuta `database\repair-utf8.sql` con el mismo parámetro `--default-character-set=utf8mb4`. La reparación está dirigida a los seis registros seed actuales y no trunca las tablas.

3. Copia `.env.example` a `.env` solo si necesitas credenciales o nombre de base distintos. No guardes `.env` en Git.
4. Instala las dependencias del frontend:

```powershell
cd frontend
npm install
```

5. Para desarrollo visual con Vite:

```powershell
npm run dev
```

Configura `VITE_API_BASE_URL=http://localhost/Final_DAW/api` si el frontend se sirve desde Vite y la API desde Apache.

6. Para producción, genera los archivos en la raíz pública de `Final_DAW`:

```powershell
npm run build
```

La configuración de Vite usa `VITE_BASE_PATH=/Final_DAW/` y conserva el código fuente en `frontend/`. No se inicia Vite como servicio de producción.

## Pruebas

```powershell
cd frontend
npm test
npm run test:coverage
$env:CYPRESS_BASE_URL = 'http://localhost/Final_DAW/'
npm run cy:run
```

Smoke HTTP no destructivo:

```powershell
cd C:\xampp\htdocs\Final_DAW
$env:API_BASE_URL = 'http://localhost/Final_DAW/api'
php backend/tests/api_smoke.php
```

La integración que modifica datos usa exclusivamente `final_daw_test`; consulta `backend/tests/README.md` y `database/test-schema.sql`.

## Funcionalidades

RF01–RF05: crear, listar, buscar, editar y eliminar eventos con protección de inscripciones.

RF06: registrar participantes con DNI único y correo validado.

RF07: inscribir participantes con transacción, bloqueo de evento, control de cupo, estado y duplicidad.

RF08: consultar inscritos por evento, buscar por DNI/nombre e imprimir la relación.

## Seguridad y despliegue

El `.htaccess` desactiva listados, bloquea `backend/src`, pruebas, SQL, documentación y `.env`, y conserva las rutas SPA. El prototipo no implementa autenticación; debe restringirse a un entorno académico o mediante controles del servidor antes de exponerlo a Internet.

## Documentación académica

Consulta `docs/arquitectura.md`, `docs/api-rest.md`, `docs/estrategia-pruebas.md`, `docs/matriz-trazabilidad.md`, `docs/matriz-rubrica.md` y `docs/resultados-pruebas.md`. Los resultados se distinguen entre ejecutados y pendientes; no se inventan evidencias.

## Referencias

- Coppola, M. (2023). [Desarrollo web: qué es, etapas y principales lenguajes](https://blog.hubspot.es/website/que-es-desarrollo-web).
- Cibertuto. (2022, 26 de diciembre). [Desarrollo de aplicaciones web](https://youtu.be/qcak7aNuySU).
- [React](https://react.dev/), [Vite](https://vite.dev/), [Bootstrap](https://getbootstrap.com/), [Axios](https://axios-http.com/), [PHP PDO](https://www.php.net/manual/es/book.pdo.php) y [MariaDB](https://mariadb.com/kb/en/documentation/).
