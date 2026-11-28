# CargoTrace Data Dictionary

## users

| Field | Type | Description |
|---|---|---|
| id | bigint, PK | User identifier |
| name | varchar | Display name |
| email | varchar, unique | Login email |
| password | varchar | Hashed password |
| role | varchar | `ADMIN`, `OPERATOR`, or `CUSTOMER` |
| email_verified_at | timestamp, nullable | Verification timestamp |
| remember_token | varchar, nullable | Remember-me token |
| created_at / updated_at | timestamp | Record timestamps |

## carriers

| Field | Type | Description |
|---|---|---|
| id | bigint, PK | Carrier identifier |
| name | varchar | Carrier name |
| code | varchar, unique | Short carrier code |
| contact_email / phone | varchar, nullable | Contact information |
| service_type | varchar | Service category, e.g. SEA/AIR/MULTIMODAL |
| is_active | boolean | Whether carrier is available |

## locations

| Field | Type | Description |
|---|---|---|
| id | bigint, PK | Location identifier |
| name / code | varchar | Name and unique location code |
| type | varchar | PORT, AIRPORT, DEPOT, etc. |
| city / country | varchar | Geographic context |
| address | text, nullable | Street/address detail |
| latitude / longitude | decimal(10,7), nullable | Map coordinates |
| is_active | boolean | Whether location is available |

## shipments

| Field | Type | Description |
|---|---|---|
| id | bigint, PK | Shipment identifier |
| shipment_number | varchar, unique | Human-readable reference |
| customer_id | FK users | Customer who owns shipment |
| carrier_id | FK carriers | Assigned carrier |
| origin_id / destination_id | FK locations | Route endpoints |
| cargo_type | varchar | General cargo category |
| weight / volume | decimal, nullable | Cargo weight and volume |
| expected_departure | datetime, nullable | Planned departure |
| expected_arrival | datetime, nullable | Committed arrival time |
| estimated_arrival | datetime, nullable | Current ETA estimate |
| actual_departure / actual_arrival | datetime, nullable | Actual milestones |
| status | enum | CREATED, BOOKED, PICKED_UP, IN_TRANSIT, DELIVERED |

## shipment_items

| Field | Type | Description |
|---|---|---|
| id | bigint, PK | Item row identifier |
| shipment_id | FK shipments | Parent shipment |
| item_name | varchar | Item description/name |
| sku | varchar, nullable | Stock keeping identifier |
| quantity | unsigned integer | Item count |
| unit_weight | decimal, nullable | Weight per unit |
| description | text, nullable | Additional item details |

## tracking_events

| Field | Type | Description |
|---|---|---|
| id | bigint, PK | Event identifier |
| shipment_id | FK shipments | Related shipment |
| event_type / status | varchar | Event label and resulting status |
| event_time | datetime | Time the event occurred |
| location_id | FK locations, nullable | Related location |
| latitude / longitude | decimal, nullable | Event coordinates |
| description | text, nullable | Human-readable update |
| created_by | FK users, nullable | User who recorded event |

## shipment_exceptions

| Field | Type | Description |
|---|---|---|
| id | bigint, PK | Exception identifier |
| shipment_id | FK shipments | Related shipment |
| exception_type | enum | CUSTOMS_HOLD, WEATHER_DELAY, PORT_CONGESTION, DAMAGED, MISROUTED, DOCUMENTATION_ISSUE |
| severity | enum | LOW, MEDIUM, HIGH |
| status | enum | OPEN, INVESTIGATING, RESOLVED |
| description | text, nullable | Exception detail |
| detected_at / resolved_at | datetime | Detection and resolution times |
| created_by | FK users, nullable | User who recorded exception |

## notifications

| Field | Type | Description |
|---|---|---|
| id | bigint, PK | Notification identifier |
| user_id | FK users | Recipient |
| shipment_id | FK shipments, nullable | Related shipment |
| title / message | varchar/text | Notification content |
| type | varchar | INFO, WARNING, SUCCESS, EXCEPTION |
| read_at | timestamp, nullable | Read timestamp |

## audit_logs

| Field | Type | Description |
|---|---|---|
| id | bigint, PK | Audit identifier |
| user_id | FK users, nullable | Actor |
| action | varchar | Action code |
| entity_type / entity_id | varchar/bigint | Affected record |
| description | text, nullable | Human-readable action |
| old_values / new_values | JSON, nullable | Before/after snapshots |
| ip_address | varchar(45), nullable | Request IP |

## system_settings

Contains organization information, locale/timezone/currency, notification toggles, default ETA days, delay threshold, and automatic tracking setting.

## personal_access_tokens

Laravel Sanctum token storage; tokens are hashed by Sanctum and associated polymorphically with a user.
