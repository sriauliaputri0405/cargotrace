# CargoTrace

A web application for digitising **cross-border shipment tracking**: customers order and follow shipments, logistics operators run day-to-day operations, and administrators manage master data, users and audit logs.

> **TODO (write in your own words, 4-6 sentences):** the business problem this project addresses.
> Prompts: Who ships goods across borders and what do they struggle to see today? Why does ETA/delay visibility matter? Why are foreign currencies part of the problem? What does your system do differently from a spreadsheet?

- **Live demo:** `TODO: https://your-deployed-url`
- **Demo accounts:** `TODO: where the lecturer can find them (do not commit real passwords to a public repository)`
- **Course / group:** `TODO: Web Programming 2 - UAS Final Project - your name, class, group`

---

## Table of contents

1. [Features](#features)
2. [Tech stack](#tech-stack)
3. [Architecture](#architecture)
4. [Roles and permissions](#roles-and-permissions)
5. [Business rules](#business-rules)
6. [Getting started (local)](#getting-started-local)
7. [Environment variables](#environment-variables)
8. [Running the tests](#running-the-tests)
9. [REST API](#rest-api)
10. [External integrations](#external-integrations)
11. [Security measures](#security-measures)
12. [Deployment](#deployment)
13. [Project structure](#project-structure)
14. [Data used in the demo](#data-used-in-the-demo)
15. [Known limitations and future work](#known-limitations-and-future-work)
16. [Attribution](#attribution)
17. [AI usage disclosure](#ai-usage-disclosure)

---

## Features

**Shipments**
- Create, view, update and delete shipments with items, weight/volume, schedule and freight cost in a foreign currency.
- Server-side search, filters (status, carrier, origin, destination, delay state, ETA date range), sorting and pagination.
- Status workflow with enforced transitions (see [Business rules](#business-rules)).

**Tracking, ETA and exceptions**
- Append-only tracking timeline with chronological validation.
- ETA update with deterministic delay detection (hours and severity) and an on-screen explanation of the values used.
- Exception management (types, severity, open / investigating / resolved).

**Maps and external data**
- Leaflet map with OpenStreetMap tiles: origin, destination, tracking points and current position, with popups showing status, time and location.
- Dashboard map of registered locations and active shipments.
- Weather at the shipment's last known position, address lookup (geocoding) for locations, and exchange-rate lookup for freight cost.

**Dashboard, reports and notifications**
- KPI cards, shipments-by-status bar chart and delay-rate-by-carrier donut chart (Chart.js).
- Reports page with KPIs per date range and carrier, plus CSV export.
- In-app notifications for status changes, delays and exceptions.

**Administration**
- Carrier and location management (with geocoding assistance), user and role management, audit log viewer.

**REST API**
- Token authentication (Laravel Sanctum) covering shipments, tracking, exceptions, carriers and locations. A Postman collection is included.

---

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.3+, Laravel 13 |
| Database | MySQL 8+ (developed on 8.4) |
| Authentication | Laravel Breeze (web), Laravel Sanctum (API tokens) |
| Frontend | Blade, Tailwind CSS, Alpine.js, Vite |
| Charts and maps | Chart.js, Leaflet + OpenStreetMap |
| HTTP integrations | Laravel HTTP Client |
| Testing | PHPUnit 12 |

---

## Architecture

Request flow: routes -> middleware -> controllers -> form requests (validation) and policies (authorisation) -> services (business rules) -> Eloquent models -> database. Model observers create notifications; services write audit-log entries; integration services call external APIs with timeouts, caching and graceful failure.

```mermaid
flowchart LR
    Client["Browser / Postman"] --> Routes["routes: web.php, api.php"]
    Routes --> MW["Middleware: auth, role, throttle, security headers"]
    MW --> Ctrl["Controllers (web + Api)"]
    Ctrl --> Req["Form Requests: validation"]
    Ctrl --> Pol["Policies: authorisation"]
    Ctrl --> Svc["Services: Shipment, Eta, Exception, Analytics, Map"]
    Svc --> Mod["Eloquent models"]
    Mod --> DB[("MySQL")]
    Mod --> Obs["Observers"]
    Obs --> Ntf["ShipmentNotifier"]
    Ntf --> NT[("notifications")]
    Svc --> AL[("audit_logs")]
    Ctrl --> Int["Integration services"]
    Int --> Ext["Nominatim, Open-Meteo, Frankfurter"]
    Ctrl --> View["Blade views: Tailwind, Alpine, Chart.js, Leaflet"]
```

Entity relationship diagram: [`docs/erd.png`](docs/erd.png) (source: [`docs/erd.dbml`](docs/erd.dbml)).
Data dictionary: `TODO: docs/data-dictionary.md`.

---

## Roles and permissions

Self-registration always creates a **customer**. Operator and administrator accounts are created or promoted by an administrator.

| Capability | Customer | Operator | Administrator |
|---|:-:|:-:|:-:|
| Dashboard, notifications, profile | yes | yes | yes |
| List / view shipments | own only | all | all |
| Create shipment | for themselves | for any customer | for any customer |
| Edit shipment (until DELIVERED) | no | yes | yes |
| Change status, update ETA, add tracking events | no | yes | yes |
| Report / resolve exceptions | no | yes | yes |
| Delete shipment (only while CREATED) | no | no | yes |
| Reports and CSV export | no | yes | yes |
| Carriers, locations (CRUD) | no | no | yes |
| Users and roles, audit log | no | no | yes |

Authorisation is enforced on the server by route middleware, form requests and `ShipmentPolicy`. Hiding a menu item is never the only protection.

---

## Business rules

**Status workflow** - a shipment moves forward one step at a time; skipping or going back is rejected.

`CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED` (final). When a shipment becomes `DELIVERED`, the actual arrival time is stored as its estimated arrival.

**Delay rule** - a shipment is delayed when `estimated arrival > expected arrival`.
Delay hours are the difference rounded **up** to whole hours; severity comes from configurable thresholds (defaults shown):

| Delay | Severity |
|---|---|
| up to 6 hours | LOW |
| over 6 up to 24 hours | MEDIUM |
| over 24 hours | HIGH |

Thresholds are set with `DELAY_LOW_MAX_HOURS` and `DELAY_MEDIUM_MAX_HOURS`. The shipment page shows the expected time, estimated time, result and thresholds used.

**Tracking events** - append-only. An event may not be in the future and may not be earlier than the shipment's latest event (compared to the minute). When a location is chosen and no coordinates are typed, the location's coordinates are used.

**Exceptions** - types: `CUSTOMS_HOLD`, `WEATHER_DELAY`, `PORT_CONGESTION`, `DAMAGED`, `MISROUTED`, `DOCUMENTATION_ISSUE`; severity `LOW | MEDIUM | HIGH`; workflow `OPEN -> INVESTIGATING -> RESOLVED` (final). Every change also appears on the shipment timeline.

**Currency** - each shipment stores `freight_cost`, `currency_code` (validated against `config/currencies.php`), `exchange_rate` (1 unit of the currency in IDR, stored at the time of entry) and the computed `freight_cost_idr`. For IDR the rate is fixed to 1. Customers cannot set the exchange rate.

**KPIs** (`app/Services/AnalyticsService.php`):

| KPI | Definition |
|---|---|
| On-time delivery rate | DELIVERED shipments that were not delayed / all DELIVERED shipments |
| Average delay duration | Average delay hours of shipments flagged as delayed |
| Exception resolution time | Average hours from detection to RESOLVED |

A KPI with no data is shown as `-` rather than 0. `KPI_PRIMARY` chooses the headline KPI on the dashboard.

**Notifications** (database channel, created by model observers; the user who caused the change is not notified):

| Event | Recipients |
|---|---|
| Shipment status changed | customer |
| Shipment marked delayed | customer and staff |
| Delay resolved | customer |
| Exception reported | customer and staff |
| Exception status changed | customer |

**Audit log** - shipment created/updated/deleted, status and ETA changes, tracking events, exceptions, user creation and role changes.

---

## Getting started (local)

### Requirements

- PHP 8.3 or newer with the extensions `mbstring`, `openssl`, `pdo_mysql`, `fileinfo`, `curl`, `xml`, `ctype`, `tokenizer`, `json`
- Composer 2
- A current Node.js LTS release and npm
- MySQL 8+ (or compatible)

### Setup

```bash
git clone TODO-REPOSITORY-URL
cd cargotrace

composer install
cp .env.example .env            # Windows: copy .env.example .env
php artisan key:generate
```

Create the database and put its credentials in `.env`:

```sql
CREATE DATABASE cargotrace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Then migrate, seed the accounts, build the assets and start the server:

```bash
php artisan migrate --seed
npm install
npm run build        # or: npm run dev   (hot reload while developing)
php artisan serve
```

Open <http://127.0.0.1:8000>.

### Seeded accounts

`php artisan migrate --seed` creates three accounts, all using the password from `SEED_PASSWORD` (it falls back to `password` for local development only; in production seeding is refused until a different password is set):

| Role | Email |
|---|---|
| Administrator | `admin@cargotrace.test` |
| Logistics operator | `operator@cargotrace.test` |
| Customer | `customer@cargotrace.test` |

Only accounts are seeded. Carriers, locations and shipments are entered through the application (see [Data used in the demo](#data-used-in-the-demo)).

---

## Environment variables

Copy `.env.example` to `.env` and adjust. Variables specific to this project:

| Variable | Purpose | Default |
|---|---|---|
| `DELAY_LOW_MAX_HOURS` | Upper bound (hours) of LOW delay severity | `6` |
| `DELAY_MEDIUM_MAX_HOURS` | Upper bound (hours) of MEDIUM severity; above is HIGH | `24` |
| `KPI_PRIMARY` | Headline KPI: `on_time_rate`, `avg_delay` or `exception_resolution` | `on_time_rate` |
| `SEED_PASSWORD` | Password for the seeded accounts | empty (`password` locally) |
| `INTEGRATION_TIMEOUT` | Timeout (seconds) for external API calls | `5` |
| `GEOCODING_USER_AGENT` | Identifies this app to Nominatim (use your own contact) | placeholder |
| `WEATHER_BASE_URL`, `GEOCODING_BASE_URL`, `FX_BASE_URL` | Override external API base URLs | provider defaults |

No secret is committed. `.env` is git-ignored; only `.env.example` (placeholders) is tracked.

---

## Running the tests

The test suite uses a **separate database**. Create it once:

```sql
CREATE DATABASE cargotrace_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

`phpunit.xml` points to `cargotrace_test`. The feature tests refresh the database on every run, so **never point the test configuration at a database that holds real data.**

```bash
php artisan test                         # everything
php artisan test --testsuite=Unit        # pure rule tests
php artisan test --testsuite=Feature     # HTTP / database tests
php artisan test --filter=SecurityTest   # a single class
```

Coverage areas:

| Area | Examples |
|---|---|
| Business rules (unit) | status transitions; delay thresholds at their boundaries |
| Authentication and authorisation | login, guests rejected on every protected route, access matrix per role, other customers' shipments |
| CRUD and validation | carriers, locations, shipments, tracking events, exceptions |
| ETA / delay | LOW, MEDIUM and HIGH cases and recovery |
| REST API | tokens, status codes 401/403/404/422, rate limit, non-leaking errors |
| Analytics | KPI formulas, empty data, customer scoping |
| Notifications and admin | who is notified, role changes, audit log |
| External integrations | success, empty result, server error, connection failure, caching (HTTP is faked, no real calls) |
| Security | headers, output escaping, mass assignment, sort parameter safety, CSV injection guard |

> **TODO:** add a screenshot of a passing run as `docs/test-evidence.png` and reference it here.

---

## REST API

Base path: `/api`. Authentication: `Authorization: Bearer <token>` (Laravel Sanctum). All responses are JSON.

1. `POST /api/login` with `email` and `password` returns a token.
2. Send the token with every other request.
3. `POST /api/logout` revokes the current token.

| Method | Endpoint | Access |
|---|---|---|
| POST | `/api/register`, `/api/login` | public (6 requests/minute) |
| POST | `/api/logout` | authenticated |
| GET | `/api/user` | authenticated |
| GET, POST | `/api/shipments` | authenticated (customers see and create their own) |
| GET | `/api/shipments/{id}` | owner or staff |
| PUT/PATCH | `/api/shipments/{id}` | staff |
| DELETE | `/api/shipments/{id}` | administrator, status CREATED only |
| PATCH | `/api/shipments/{id}/status` | staff |
| PATCH | `/api/shipments/{id}/eta` | staff |
| GET, POST | `/api/shipments/{id}/tracking` | GET: owner or staff, POST: staff |
| GET, POST | `/api/shipments/{id}/exceptions` | GET: owner or staff, POST: staff |
| PATCH | `/api/exceptions/{id}` | staff |
| GET | `/api/carriers`, `/api/locations` | authenticated |
| POST | `/api/carriers`, `/api/locations` | administrator |

Conventions:

- `200` / `201` success, `204` empty success, `401` unauthenticated, `403` forbidden, `404` not found, `422` validation error (`{"message": "...", "errors": {...}}`), `429` rate limited.
- Errors never include stack traces: `{"message": "Server error."}`.
- List endpoints are paginated (`data`, `links`, `meta`) and accept filters; shipments support `status`, `carrier_id`, `delayed`, `q`, `sort`, `direction`, `per_page`.
- Rate limit: 60 requests per minute per user (per IP when unauthenticated).

Postman collection: [`docs/postman/CargoTrace.postman_collection.json`](docs/postman/CargoTrace.postman_collection.json). Run **Auth > Login** first; the token is stored automatically.

---

## External integrations

All calls use the Laravel HTTP Client with a timeout (`INTEGRATION_TIMEOUT`), up to two retries on connection failures, caching and graceful degradation: when a service is down, the user sees a short message and the rest of the application keeps working.

| Service | Used for | Notes |
|---|---|---|
| OpenStreetMap tiles + Leaflet | map background | attribution shown on the map |
| Nominatim (OpenStreetMap) | address lookup when creating locations (admin) | max 1 request/second app-wide, results cached 30 days, identified by `GEOCODING_USER_AGENT` |
| Open-Meteo | weather at the shipment's last known position | cached 15 minutes; shown as reference only, never used to decide delays |
| Frankfurter | exchange rate to IDR for freight cost | cached 6 hours; unsupported currencies fall back to manual entry |

No API key is required by these providers. If a provider that needs a key is added later, the key must live in `.env`, never in the repository.

---

## Security measures

- Password hashing; Breeze login throttling; API login/register limited to 6 requests per minute; API limited to 60 requests per minute.
- Authentication and role middleware, `ShipmentPolicy`, and form-request `authorize()` checks; an automated test walks every route and verifies that guests are rejected.
- Validation in form requests; the sort column is chosen from an allow-list; Eloquent query binding (no string-built SQL from user input).
- CSRF tokens on all web forms; Blade output escaping; map popups are built with `textContent`.
- Mass-assignment protection: `role` is not fillable and fields such as status or owner cannot be set through forms.
- Security headers (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, HSTS over HTTPS).
- API errors do not leak internals; production runs with `APP_DEBUG=false`.
- CSV export neutralises cells that start with `=`, `+`, `-` or `@`.
- Audit log for sensitive actions, including role changes. Passwords are never logged.

---

## Deployment

> **TODO:** describe how *your* deployment was done (host, PHP version, database, how assets were built and uploaded) and the live URL.

Generic production checklist:

```text
APP_ENV=production
APP_DEBUG=false
APP_KEY=<generate with: php artisan key:generate --show>
APP_URL=https://your-domain
SESSION_SECURE_COOKIE=true
SEED_PASSWORD=<strong password, required for seeding in production>
```

```bash
composer install --no-dev --optimize-autoloader
npm run build
php artisan migrate --force
php artisan db:seed --force      # accounts only
```

Serve the `public/` directory as the document root, keep everything else (including `.env`) outside the web root, and make `storage/` and `bootstrap/cache/` writable.

---

## Project structure

```text
app/
  Http/
    Controllers/          web controllers and Api/ controllers
    Middleware/           RoleMiddleware, SecurityHeaders
    Requests/             validation and request authorisation
    Resources/            API JSON resources
  Models/                 Eloquent models and relations
  Notifications/          ShipmentNotification
  Observers/              Shipment and exception observers (notifications)
  Policies/               ShipmentPolicy
  Services/               ShipmentService, EtaService, ExceptionService,
                          AnalyticsService, MapService, ShipmentNotifier
    Integrations/         Weather, Geocoding, ExchangeRate services
  Support/                Csv helper
config/                   cargotrace.php, currencies.php, integrations.php
database/                 migrations, seeders
docs/                     ERD, Postman collection, documentation
resources/                views, JS (map, charts), CSS
routes/                   web.php, api.php
tests/                    Unit, Feature
```

---

## Data used in the demo

> **TODO (required):** state honestly where every kind of demo data came from.
> Prompts: Which carriers and locations did you enter and from which public sources (name the sources)? Were shipments typed in by hand through the application, and how were their dates and amounts chosen? Which data, if any, is synthetic, and why is it consistent and realistic? Anything not covered here should not be in the demo.

---

## Known limitations and future work

> **TODO:** rewrite this list in your own words and add what you observed yourself. Starting points (verify each one against your project):

- No Content-Security-Policy header; XSS protection relies on output escaping.
- No email verification or two-factor authentication.
- Rate limiting uses the application cache; multiple server instances would need a shared cache.
- Notifications are in-app only and are not real time.
- Exchange rates are reference rates; the stored rate is the one used at entry time.
- Currency coverage depends on the exchange-rate provider.
- Weather data is informational and not used in delay decisions.
- Carriers are master data only; there is no integration with real carrier systems.

Future work: `TODO`.

---

## Attribution

Libraries and services used (see each project's own terms and licences):

| Component | Source |
|---|---|
| Laravel, Laravel Breeze, Laravel Sanctum | https://laravel.com |
| Tailwind CSS, Alpine.js, Vite | https://tailwindcss.com, https://alpinejs.dev, https://vite.dev |
| Chart.js | https://www.chartjs.org |
| Leaflet | https://leafletjs.com |
| Map data and tiles | (c) OpenStreetMap contributors, https://www.openstreetmap.org/copyright |
| Geocoding | Nominatim, https://nominatim.org |
| Weather | Open-Meteo, https://open-meteo.com |
| Exchange rates | Frankfurter, https://frankfurter.dev (reference rates published by the ECB) |
| Database diagrams | dbdiagram.io |

> **TODO:** list any other code, template or snippet you copied or adapted, with its source (lecturer's requirement).

---

## AI usage disclosure

> **TODO (confirm and edit so it is true for you):**
> "An AI assistant (Claude, Anthropic) was used during development as a coding and debugging aid and to draft code and documentation. I reviewed, ran and tested the result, and I can explain each module. The report was written by me."
> Adjust the sentences to match what really happened, and follow your lecturer's current policy on AI use.