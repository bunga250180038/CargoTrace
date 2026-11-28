# CargoTrace Architecture

```mermaid
flowchart TD
  Browser[Browser: Blade + JavaScript] --> Routes[Laravel Web/API Routes]
  Routes --> Middleware[Auth + Role Middleware]
  Middleware --> Controllers[HTTP Controllers]
  Controllers --> Services[TrackingService / EtaService]
  Services --> Models[Eloquent Models]
  Models --> DB[(MySQL Database)]
  Controllers --> Weather[Open-Meteo Weather API]
  Controllers --> News[Global news feed sources]
  Browser --> Map[Leaflet + OpenStreetMap]
  Browser --> Charts[Chart.js]
```

## Request flow
1. Browser or API client sends a request.
2. Laravel routes apply authentication and, where needed, role checks.
3. Controllers validate request data and delegate business rules to services.
4. Eloquent models persist data and relationships in MySQL.
5. External weather/news requests are bounded by connection/response timeouts and errors are handled by the existing controllers.

## Main services
- `TrackingService`: validates sequential shipment status transitions and appends tracking events in a transaction.
- `EtaService`: compares estimated arrival with expected arrival and classifies delay: 0–6 hours LOW, over 6–24 hours MEDIUM, over 24 hours HIGH.
