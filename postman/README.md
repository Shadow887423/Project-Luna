# Project Luna — Postman Verification Guide

Project Luna intentionally uses **standard Laravel web routes** with server-rendered Blade views, session cookies, and CSRF token verification rather than exposing an unnecessary REST API layer.

## Files

- [Project_Luna.postman_collection.json](./Project_Luna.postman_collection.json)
- [Project_Luna.postman_environment.json](./Project_Luna.postman_environment.json)

## How to Run

1. Import both files into Postman.
2. Select the **Project Luna — Local / Staging** environment.
3. Fill in `base_url`, `admin_login`, and `admin_password` (never commit real production passwords).
4. Ensure Postman's **Cookie Jar** is enabled and **Follow Redirects** is enabled (default).
5. Run requests `01` through `12` in order:
   - Request `02` (`GET /confession`) automatically extracts the active `_token` and `confession_id` from the form HTML into environment variables.
   - Requests `03`–`07` send `Accept: application/json` and `X-CSRF-TOKEN: {{csrf_token}}` so Laravel validates the CSRF token and returns deterministic JSON status codes (`201`, `409`, `422`).
   - Request `08` confirms unauthenticated access to `/admin/dashboard` returns `401`.
   - Requests `09`–`12` test the full administrator session lifecycle (`GET /admin/login` -> `POST /admin/login` -> `GET /admin/dashboard` -> `POST /admin/logout`).
