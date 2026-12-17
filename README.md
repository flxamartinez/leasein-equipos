# Leasein · Validador de equipos

Prueba técnica (Parte 1): API REST en Laravel con PostgreSQL y un frontend en Vue 3 con PrimeVue para buscar equipos y validar listas de códigos pegadas desde Excel.

- **App:** https://leasein-equipos-25zn.onrender.com
- **API:** https://leasein-equipos-api-ee9p.onrender.com/api/equipos

> Está en el plan gratuito de Render: si la API estuvo inactiva, la primera carga puede tardar hasta un minuto.

## Qué hace

- Muestra todos los equipos en un DataTable de PrimeVue con las columnas Código, Cliente, Tipo, Estado y Fecha de Entrega.
- Cada columna tiene un filtro por subcadena: escribir «EQ» encuentra EQ001, EQ-A12, etc.
- En un textarea se pegan varios códigos (uno por línea) y el botón **Filtrar por códigos pegados** deja en la tabla solo los equipos que coinciden.
- Los códigos que no existen aparecen en una alerta roja, con el resultado de la API (`POST /api/validar-equipos`).

## Tecnologías

| Parte | Tecnología |
|---|---|
| Backend | PHP 8.4, Laravel 13, PHPUnit |
| Base de datos | PostgreSQL 18 |
| Frontend | Vue 3, Vite 8, PrimeVue 4 |
| Infraestructura | Docker Compose (local), Render y Neon (deploy) |

## Cómo correrlo

### Opción 1: Docker (recomendada)

Solo necesitas Docker Desktop.

```bash
git clone https://github.com/flxamartinez/leasein-equipos.git
cd leasein-equipos
docker compose up -d --build
```

| Servicio | URL |
|---|---|
| Frontend | http://localhost:8080 |
| API | http://localhost:8000/api/equipos |
| PostgreSQL | `localhost:5433` (usuario, clave y base: `leasein`) |

Al arrancar, el backend corre las migraciones y carga 27 equipos de prueba. Para detenerlo usa `docker compose down` (con `-v` también borra los datos).

### Opción 2: manual

Requisitos: PHP 8.4 con la extensión `pdo_pgsql`, Composer, PostgreSQL y Node.js 20.19+ o 22.12+.

1. Crea la base en PostgreSQL: `CREATE DATABASE leasein;`
2. Backend:
   ```bash
   cd backend
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
   En `.env` completa `DB_USERNAME` y `DB_PASSWORD` con tu usuario de PostgreSQL. Luego:
   ```bash
   php artisan migrate --seed
   php artisan serve
   ```
   La API queda en http://localhost:8000.
3. Frontend, en otra terminal:
   ```bash
   cd frontend
   npm install
   npm run dev
   ```
   Abre http://localhost:5173. Vite redirige `/api` al backend del puerto 8000.

## API

### `GET /api/equipos`

Devuelve todos los equipos ordenados por código.

```json
[
  {
    "id": 1,
    "codigo": "EQ001",
    "tipo": "Laptop",
    "cliente": "Constructora Horizonte",
    "estado": "Alquilado",
    "fecha_entrega": "2026-10-05"
  }
]
```

### `POST /api/validar-equipos`

```bash
curl -X POST http://localhost:8000/api/validar-equipos \
  -H "Content-Type: application/json" \
  -d '{"codigos": ["EQ001", "EQ002", "EQ999"]}'
```

```json
{ "encontrados": ["EQ001", "EQ002"], "no_encontrados": ["EQ999"] }
```

Si el body no es válido (lista vacía, algo que no es una lista, códigos que no son texto, más de 500 códigos o códigos de más de 50 caracteres), responde `422` con el motivo en `message`.

## Decisiones

- **Una sola regla de búsqueda.** Un código pegado coincide si aparece dentro del código del equipo, sin distinguir mayúsculas: `eq` encuentra `EQ001` y `EQ-A12`. La API y la tabla usan la misma regla, así la alerta y las filas filtradas nunca se contradicen.
- **Limpieza de la lista.** Antes de buscar se quitan espacios, líneas vacías y códigos repetidos, tanto en el frontend como en la API.
- **Validación en los dos lados.** El frontend revisa la lista antes de enviarla con los mismos límites que `ValidarEquiposRequest`, que es la validación que manda.
- **Comparación en PHP, no con `LIKE`.** La API trae los códigos en una sola consulta y compara con `str_contains`, así `%` y `_` se buscan como texto. Con muchos más equipos, el siguiente paso sería buscar en PostgreSQL con `ILIKE` y un índice `pg_trgm`.
- **Seeder que no duplica.** Los equipos de prueba se cargan con `upsert` por código, así el contenedor puede reiniciarse sin repetir filas.
- **PrimeVue 4.** La versión 5 cambió de licencia y sin clave muestra un aviso; la 4.5 es MIT y trae el mismo DataTable.

## Pruebas

```bash
docker compose exec backend php artisan test
```

Usan una base aparte (`leasein_test`) que crea el contenedor de PostgreSQL. Cubren el listado, el ejemplo del enunciado, la búsqueda por subcadena sin distinguir mayúsculas, la limpieza de espacios y repetidos, los comodines de SQL y los errores de validación.

Sin Docker: crea también la base `leasein_test` y corre `php artisan test` dentro de `backend/`.

## Deploy

- **Base de datos:** PostgreSQL en Neon (plan gratuito).
- **API y frontend:** Render, definidos en [`render.yaml`](render.yaml). La API corre como servicio Docker y el frontend como sitio estático. Los secretos (`APP_KEY`, `DB_URL`, `VITE_API_URL`) se configuran en Render, no en el repositorio.
- Un cron en cron-job.org llama a `/up` cada 10 minutos para que la API no se duerma.

## Estructura

```
backend/            API en Laravel: Dockerfile, migraciones, seeders y pruebas
frontend/           Vue 3 + PrimeVue: Dockerfile con nginx
docker/postgres/    Script que crea la base de pruebas
docker-compose.yml  PostgreSQL + API + frontend
render.yaml         Deploy en Render
```