# Architecture

- `pages/` contains server-rendered pages; shared markup lives in `includes/`.
- `assets/js/api.js` is the fetch-only API client. `app.js` contains UI helpers.
- `api/v1/` exposes JSON endpoints, with reusable database, auth, response,
  validation, and middleware code in `api/core/`.
- Services validate use cases, repositories execute SQL, and `AuditLogger`
  persists application audit events.
- `config/` reads runtime configuration from environment variables. Do not put
  secrets in source control.
- `database/schema.sql` describes the starter MySQL schema.
