# autohub

Central automation hub for workflow management.

## Starter application

This repository includes a PHP 8.1+ starter with session authentication,
product and stock-audit API endpoints, shared page includes, and generic page
placeholders.

1. Configure `DB_DSN`, `DB_USERNAME`, and `DB_PASSWORD` in the environment.
   `APP_NAME`, `APP_DEBUG`, `SESSION_NAME`, and `APP_BASE_PATH` are optional.
2. Create a MySQL database and apply `database/schema.sql`.
3. Add a user with a PHP `password_hash()`-generated password hash.
4. Serve the repository using Apache with `mod_rewrite` and PHP enabled.

The API contract and component overview are in `docs/API_CONTRACT.md` and
`docs/ARCHITECTURE.md`. The generic pages are intentionally placeholders for
application-specific workflows.
