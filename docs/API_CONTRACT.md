# API contract

All endpoints are under `/api/v1/`, use JSON, and authenticate through the
PHP session cookie. Error responses have the shape `{"error":"..."}`.

| Endpoint | Methods | Purpose |
| --- | --- | --- |
| `/api/v1/auth` | `GET` | Return the current user, or `null` |
| `/api/v1/auth` | `POST` | Sign in with `email` and `password`, or sign out with `{"action":"logout"}` |
| `/api/v1/products` | `GET` | List products |
| `/api/v1/products` | `POST` | Create using `name`, `sku`, `quantity`, and `unit_price` |
| `/api/v1/stock-audit` | `GET` | List stock-count records |
| `/api/v1/stock-audit` | `POST` | Create with `product_id`, `counted_quantity`, and optional `notes` |
| `/api/v1/audit-logs` | `GET` | List the most recent 500 audit log records |

Successful collection responses use `{"data":[...]}`. Resource creation
responds with HTTP 201 and `{"id":...}`. Authentication, validation, and
unsupported-method failures use standard 401, 422, and 405 HTTP statuses.
