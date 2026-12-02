# CargoTrace – Global Shipment Visibility & Tracking Platform

CargoTrace is a Laravel web application and REST API that gives logistics companies and their customers a single place to see where shipments are, whether they are late, and what is going wrong.

- **Live demo:** https://cargotrace-7m9q.ethiodeploy.app
- **Repository:** `https://github.com/bunga250180038/CargoTrace`
- **Course:** Web Programming 2 – UAS Final Project
- **Author:** Bunga, NIM 250180038 (individual project)

## Screenshots

![Dashboard overview](docs/screenshots/dashboard-hosting.png)

![Dashboard charts and tracking map](docs/screenshots/dashboard.png)

![Shipment detail with ETA and delay analysis](docs/screenshots/shipment-detail.png)

![Route map and tracking timeline](docs/screenshots/shipment-map.png)

![CI test runs (all green)](docs/screenshots/tests.png)

## Project scenario (individual)

This is an individual project. No group scenario was assigned, so the scenario below was chosen to match the implemented application.

| Item | Value |
|---|---|
| Route | Domestic Indonesia (Java and Sumatra): Tanjung Priok, Soekarno-Hatta, Belawan and Kualanamu -> Bandung and Surabaya depots |
| Delay threshold | 24 hours (`delay_threshold_hours`, configurable in the admin Configuration page). LOW up to 6 h, MEDIUM up to 24 h, HIGH above |
| Main exception | `WEATHER_DELAY` |
| KPI | On-time delivery rate (delivered shipments with `actual_arrival <= expected_arrival`), average delay duration and exception resolution time, shown on the dashboard |

## 1. Problem and solution

**Problem.** Shipment information is scattered, customers do not know the latest status or journey history, delays and exceptions are not visible in one place, and operators lack a dashboard for prioritising follow-up.

**Solution.** CargoTrace lets operators manage shipments, carriers, locations and tracking events; shows a chronological timeline and a map for every shipment; detects delays with deterministic, configurable rules; manages exceptions; and exposes operational metrics on a dashboard. Customers see only their own shipments.

## 2. Features

| Area | What it does |
|---|---|
| Roles | `ADMIN`, `OPERATOR`, `CUSTOMER`, enforced on the server for web routes and API endpoints |
| Shipment lifecycle | `CREATED → BOOKED → PICKED_UP → IN_TRANSIT → DELIVERED`; transitions are validated in the backend and `DELIVERED` is terminal |
| Tracking | Append-only tracking events (status, time, location, latitude/longitude, description, creator). Event time must not go backwards and must not be in the future |
| ETA and delay | Compares `estimated_arrival` with `expected_arrival`, returns delay hours, severity, the threshold used and the reason |
| Exceptions | Types `CUSTOMS_HOLD`, `WEATHER_DELAY`, `PORT_CONGESTION`, `DAMAGED`, `MISROUTED`, `DOCUMENTATION_ISSUE`; severity; status `OPEN / INVESTIGATING / RESOLVED`; detection and resolution timestamps |
| Map | Leaflet (OpenStreetMap + Esri satellite) on the dashboard and on the tracking page ("Peta Keberadaan Paket"). The vehicle icon follows the carrier transport mode (truck = land, plane = air, ship = sea, train = rail); multimodal carriers choose per leg (>= 700 km = air). The full route (origin, tracking points, destination) is drawn leg by leg, with markers and popups |
| External API | Open-Meteo weather (HTTP Client, timeouts and error handling). Weather is informational only and is **not** presented as a delay prediction. NewsData.io for logistics news |
| Dashboard | Totals, in-transit / delivered / delayed counts, open exceptions, operational KPIs (on-time delivery rate, average delay duration, exception resolution time), charts (Chart.js), all from database data |
| Search and filter | Shipment number, status, carrier, origin, destination, date range, delay status, sorting, server-side pagination |
| Notifications and audit | In-app notifications per user; audit log with actor, action, time and entity |

### Delay rule

```
delay_hours = estimated_arrival - expected_arrival   (in hours)

delay_hours <= 0                       -> ON_TIME
0  < delay_hours <= LOW_MAX            -> LOW
LOW_MAX < delay_hours <= THRESHOLD     -> MEDIUM
delay_hours > THRESHOLD                -> HIGH
```

- `LOW_MAX` comes from `CARGOTRACE_LOW_MAX_HOURS` (default `6`, see `config/cargotrace.php`).
- `THRESHOLD` is `delay_threshold_hours` in the admin **Configuration** page (default `24`).
- Change either value to match your group scenario; no code change is needed.

### Permissions

| Action | Admin | Operator | Customer |
|---|---|---|---|
| Manage users, configuration, audit log | ✅ | ❌ | ❌ |
| Manage carriers and locations | ✅ | ❌ | ❌ |
| Create / update shipments | ✅ | ✅ | ❌ |
| Delete shipments | ✅ | ❌ | ❌ |
| Add tracking events, manage exceptions | ✅ | ✅ | ❌ |
| View shipments, timeline, map, ETA | all | all | own only |

## 3. Tech stack

PHP 8.3+, Laravel 13, Blade, Tailwind CSS 4 (Vite), MySQL 8+, Eloquent ORM with migrations and seeders, Laravel Sanctum, Laravel HTTP Client, Leaflet.js, Chart.js, PHPUnit.

Required PHP extensions: `dom`, `mbstring`, `xml`, `xmlwriter`, `pdo_mysql`, `pdo_sqlite` (tests), `fileinfo`, `openssl`, `curl`.

## 4. Architecture

```
Browser / API client
  -> Routes + Middleware (auth, role checks)
    -> Controllers (HTTP, validation)
      -> Services (TrackingService, EtaService)
        -> Eloquent models -> MySQL
      -> HTTP Client -> Open-Meteo / NewsData.io
```

Business rules for status transitions and tracking events live in `TrackingService`; ETA and delay rules live in `EtaService`. See [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md), [docs/ERD.md](docs/ERD.md) and [docs/DATA_DICTIONARY.md](docs/DATA_DICTIONARY.md).

### Entity relationship diagram

![CargoTrace ERD](docs/erd.png)

The full diagram with every column is in [docs/ERD.md](docs/ERD.md).

## 5. Setup

```bash
git clone https://github.com/bunga250180038/CargoTrace CargoTrace
cd CargoTrace
composer install
cp .env.example .env          # Windows PowerShell: Copy-Item .env.example .env
php artisan key:generate
```

Create an empty MySQL database (for example `cargotrace`), then edit `.env`:

```env
DB_DATABASE=cargotrace
DB_USERNAME=root
DB_PASSWORD=
NEWSDATA_API_KEY=            # optional, from https://newsdata.io
```

Then:

```bash
php artisan migrate --seed
npm install && npm run build   # only if you want to rebuild the Vite assets
php artisan serve
```

Open <http://127.0.0.1:8000>. On Laragon, point the document root to the `public/` folder. See also [MULAI_DI_LARAGON.md](MULAI_DI_LARAGON.md) (Indonesian guide).

### Demo accounts (seeded)

| Role | Email | Password |
|---|---|---|
| Administrator | `admin@cargotrace.com` | `Admin123!` |
| Operator | `operator@cargotrace.com` | `Operator123!` |
| Customer | `customer1@gmail.com` | `Customer123!` |
| Customer | `customer2@gmail.com` | `Customer123!` |

Demo data (carriers, locations, shipments, tracking events, exceptions) is synthetic and created by `database/seeders/CargoTraceSeeder.php`. These credentials are for local and demo use only; change them for any real deployment.

## 6. REST API

Base URL: `/api`. Send `Accept: application/json`. Protected endpoints need `Authorization: Bearer <token>` (Laravel Sanctum; tokens expire after `SANCTUM_EXPIRATION` minutes, default 1440).

| Method | Endpoint | Access |
|---|---|---|
| POST | `/register` | public (creates a `CUSTOMER`), throttled 10/min |
| POST | `/login` | public, throttled 5/min |
| POST | `/logout` | authenticated |
| GET | `/user` | authenticated |
| GET | `/shipments` | authenticated; customers see only their own |
| POST | `/shipments` | admin, operator |
| GET | `/shipments/{id}` | authenticated; own only for customers |
| PUT / PATCH | `/shipments/{id}` | admin, operator |
| DELETE | `/shipments/{id}` | admin |
| GET | `/shipments/{id}/tracking` | authenticated; own only for customers |
| POST | `/shipments/{id}/tracking` | admin, operator |
| GET | `/shipments/{id}/eta` | authenticated; own only for customers |
| GET / POST | `/shipments/{id}/exceptions` | GET authenticated; POST admin, operator |
| PATCH | `/exceptions/{id}` | admin, operator |
| GET / POST | `/carriers` | GET authenticated; POST admin |
| GET / POST | `/locations` | GET authenticated; POST admin |

`GET /shipments` filters: `status`, `carrier_id`, `origin_id`, `destination_id`, `search`, `date_from`, `date_to`, `delayed`, `per_page` (1–100).

### Responses

| Status | Meaning |
|---|---|
| 200 / 201 | Success |
| 401 | Missing or invalid token |
| 403 | Role not allowed |
| 404 | Resource does not exist, or belongs to another customer |
| 422 | Validation failed |
| 429 | Too many login attempts |

All errors use one format and never include stack traces:

```json
{ "success": false, "message": "Validasi gagal.", "errors": { "status": ["..."] } }
```

### Example

```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"email":"operator@cargotrace.com","password":"Operator123!"}'

curl http://127.0.0.1:8000/api/shipments?status=IN_TRANSIT&per_page=5 \
  -H "Accept: application/json" -H "Authorization: Bearer <token>"
```

A Postman collection is in [docs/postman/CargoTrace_UAS.postman_collection.json](docs/postman/CargoTrace_UAS.postman_collection.json).

## 7. Tests

```bash
php artisan test
```

The suite runs on in-memory SQLite (see `phpunit.xml`), so it does not touch your MySQL data. It covers:

- authentication: valid and invalid login, access without a token, token revocation, login rate limiting;
- shipment CRUD, validation (422), and authorization (401/403/404) for admin, operator and customers;
- tracking events: chronological order, invalid status transitions, no events after `DELIVERED`, future timestamps, partial coordinates;
- exceptions: creation, validation, resolve / reopen;
- ETA and delay rules, including a configurable threshold;
- consistent JSON errors without stack traces;
- shared sidebar across admin pages (`SidebarConsistencyTest`);
- operational KPIs (`DashboardKpiTest`, `KpiService`).

Latest result: 31 tests, 142 assertions, all passing locally and in GitHub Actions.


## 8. Deployment

1. Provision PHP 8.3+, MySQL 8+, and a web server whose document root is `public/`.
2. Copy the code, run `composer install --no-dev --optimize-autoloader`, create `.env` from `.env.example`, and run `php artisan key:generate`.
3. Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, database credentials and `NEWSDATA_API_KEY`. Use HTTPS.
4. Run `php artisan migrate --force` (add `--seed` only for demo data) and `php artisan storage:link`.
5. Run `php artisan config:cache && php artisan route:cache`.
6. Make `storage/` and `bootstrap/cache/` writable by the web server.
7. Change all demo passwords.

Deployed at: https://cargotrace-7m9q.ethiodeploy.app (host: EthioDeploy, Free plan).

## 9. Security notes

Password hashing (bcrypt), Sanctum token auth, server-side role and ownership checks, validation on every write, CSRF protection on web forms, Blade output escaping, Eloquent parameter binding, `$fillable` mass-assignment protection, throttled login, and no secrets in the repository (`.env` is git-ignored).

## 10. Known limitations and future work

- News photos are fetched live from publisher sites or NewsData.io. If the provider is unavailable or blocked, a fallback card is shown instead of the photo.
- The live demo runs on a free plan: it goes to sleep after about 30 minutes of inactivity, so the first request can take a minute to wake it.
- The hosting filesystem is ephemeral: files uploaded at runtime are lost on each redeploy. Demo data is re-seeded on every deploy.
- Business logic for shipments and exceptions still sits partly in the API controller; extracting `ShipmentService` and `ExceptionService` is planned.
- Weather and news providers can be unavailable; the app shows a fallback message instead of failing, but data may be missing.
- Email notifications are not implemented (in-app notifications only).
- Operators can update any shipment; per-operator or per-carrier ownership is not modelled.
- No real-time GPS, port or customs integration (out of scope for this project).
- Demo data is synthetic.

## 11. Attribution

- [Laravel](https://laravel.com), [Laravel Sanctum](https://laravel.com/docs/sanctum) (MIT)
- [Leaflet](https://leafletjs.com) (BSD-2-Clause), map data © [OpenStreetMap contributors](https://www.openstreetmap.org/copyright); satellite layer tiles © Esri, Maxar, Earthstar Geographics
- [Chart.js](https://www.chartjs.org) (MIT)
- [Tailwind CSS](https://tailwindcss.com) (MIT), [Vite](https://vitejs.dev) (MIT)
- Weather: [Open-Meteo](https://open-meteo.com) (CC BY 4.0); news: [NewsData.io](https://newsdata.io)
- AI assistance: Claude (Anthropic) was used to review the project against the brief, fix the REST API, write extra automated tests, set up CI and deployment, unify the sidebar and UI language, add the KPI feature, and draft this README. All changes were reviewed, tested and are understood by the author.

## 12. License

Academic project - all rights reserved.
