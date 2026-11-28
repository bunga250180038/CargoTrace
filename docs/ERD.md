# CargoTrace – Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ SHIPMENTS : owns_as_customer
    USERS ||--o{ TRACKING_EVENTS : creates
    USERS ||--o{ SHIPMENT_EXCEPTIONS : reports
    USERS ||--o{ NOTIFICATIONS : receives
    USERS ||--o{ AUDIT_LOGS : performs
    CARRIERS ||--o{ SHIPMENTS : transports
    LOCATIONS ||--o{ SHIPMENTS : origin
    LOCATIONS ||--o{ SHIPMENTS : destination
    LOCATIONS ||--o{ TRACKING_EVENTS : occurs_at
    SHIPMENTS ||--o{ SHIPMENT_ITEMS : contains
    SHIPMENTS ||--o{ TRACKING_EVENTS : has_history
    SHIPMENTS ||--o{ SHIPMENT_EXCEPTIONS : has_issues
    SHIPMENTS ||--o{ NOTIFICATIONS : triggers

    USERS { bigint id PK; string name; string email UK; string password; string role }
    CARRIERS { bigint id PK; string name; string code UK; string service_type; boolean is_active }
    LOCATIONS { bigint id PK; string name; string code UK; string type; string city; string country; decimal latitude; decimal longitude }
    SHIPMENTS { bigint id PK; string shipment_number UK; bigint customer_id FK; bigint carrier_id FK; bigint origin_id FK; bigint destination_id FK; string cargo_type; decimal weight; decimal volume; datetime expected_departure; datetime expected_arrival; datetime estimated_arrival; datetime actual_departure; datetime actual_arrival; string status }
    SHIPMENT_ITEMS { bigint id PK; bigint shipment_id FK; string item_name; string sku; int quantity; decimal unit_weight; text description }
    TRACKING_EVENTS { bigint id PK; bigint shipment_id FK; string event_type; string status; datetime event_time; bigint location_id FK; decimal latitude; decimal longitude; bigint created_by FK }
    SHIPMENT_EXCEPTIONS { bigint id PK; bigint shipment_id FK; string exception_type; string severity; string status; datetime detected_at; datetime resolved_at; bigint created_by FK }
    NOTIFICATIONS { bigint id PK; bigint user_id FK; bigint shipment_id FK; string title; text message; datetime read_at }
    AUDIT_LOGS { bigint id PK; bigint user_id FK; string action; string entity_type; bigint entity_id; json old_values; json new_values }
    SYSTEM_SETTINGS { bigint id PK; string company_name; string language; string timezone; int delay_threshold_hours }
    PERSONAL_ACCESS_TOKENS { bigint id PK; bigint tokenable_id; string name; string token UK }
```

## Cardinality and design notes
- One customer (`users`) can own many shipments; each shipment has exactly one customer.
- One carrier transports many shipments; each shipment refers to one carrier.
- A location can be the origin or destination of many shipments. The two foreign keys are kept separately to preserve route meaning.
- A shipment has many shipment items and many tracking events. Events are append-only history; adding a new event does not delete earlier events.
- A shipment can have multiple exceptions. Each exception stores detection and optional resolution time.
- A user can create many tracking events/exceptions, receive notifications, and perform audit actions.
- `shipment_number`, carrier code, and location code are unique. Frequently filtered status/time and shipment/time columns are indexed in migrations.
- `estimated_arrival` is separate from `expected_arrival`: the former is the current ETA estimate, the latter is the committed schedule.
