# ApiTest — REST API & Access Control

ApiTest is a Laravel REST API for managing users and their access through roles and permissions. It explores how token authentication, Laravel Gates, request validation and transaction-backed services fit together in a JSON API.

> **Work in progress.** This is a personal backend engineering project for local development and portfolio review. Some administrative routes are incomplete, and role administration needs additional authorisation checks.

## Project Overview

The API groups administrative routes under `/api/admin`. Users can hold multiple roles, and each role can grant multiple named permissions. User management checks those permissions through Laravel Gates. A small article catalogue demonstrates Eloquent relationships and nested API resources.

## Implemented Features

- Email and password sign-in with Sanctum personal access tokens, a current-user name endpoint and revocation of the active token on logout.
- Permission-checked user listing, creation, retrieval, updates and deletion. The list is paginated.
- Role creation and updates, permission assignment to roles, and replacement of a user's role assignments. These operations currently require authentication alone.
- A read-only article list with nested author data and a public JSON test endpoint.
- Database migrations, factories and development seeders, plus PHPUnit feature tests for login and user creation.

## Technology Stack

| Component | Purpose |
| --- | --- |
| PHP 8.2 or newer and Laravel 12 | Application runtime, HTTP routing, validation and authorisation |
| Laravel Sanctum 4 | Personal access tokens |
| Eloquent ORM and SQLite | Data models, relationships and the documented local database |
| PHPUnit 11 | Automated feature and unit test suites |
| Laravel Telescope 5 | Optional local request and application diagnostics |

## Application Architecture

- [Routing and middleware](bootstrap/app.php) mount the public API and the administrative route group. The administrative group applies `auth:sanctum` to every route except login. Laravel resolves user and role route parameters to Eloquent models where the controller type-hints them.
- [Form requests](app/Http/ApiRequests/Admin) validate input and, for user CRUD, check permissions before controller actions run. User and role write rules reuse model-defined validation rules.
- [Service classes](app/Services) handle user operations (`UserService`), role and permission updates (`RoleService`), and user role assignment (`AccessLevelService`). [ServiceWrapper](app/Base/ServiceWrapper.php) runs their callbacks in a database transaction, reports exceptions and returns a `ServiceResult`. The authentication and article controllers handle their operations directly.
- [API resources](app/Http/Resources/Admin) shape user list, user detail and article responses. Most administrative actions use [ApiResponse](app/RestfulApi/ApiResponse.php) for JSON responses, while articles use a Laravel resource collection. The user list wraps a paginator under the top-level `data` key.

## Authentication and Authorisation

Login validates the email and checks the credentials through Laravel's configured authentication guard. Send a `User-Agent` header because the controller uses it as the token name. A successful response contains the user's full name in `name` and the plaintext token in `token`. Sanctum stores a hash of the token. Send the plaintext value in `Authorization: Bearer <token>` for subsequent requests. Logout deletes the token used for the request. The current-user endpoint returns `name`. [Laravel Sanctum documentation](https://laravel.com/php/docs/12.x/sanctum#api-token-authentication)

The `/api/admin` prefix identifies the route group. Login accepts valid credentials from any user, and the token has no configured expiry. Additional authorisation is defined per action. The application returns JSON `401` for unauthenticated API requests, `403` when an API form request denies access, and `422` with field errors when validation fails. Other errors use a mix of controller responses and Laravel's default handling.

## Role-Based Access Control

[AuthServiceProvider](app/Providers/AuthServiceProvider.php) registers a `Gate::before` callback. It looks up a permission with the requested ability name and grants access if any role linked to that permission is assigned to the caller. When there is no match, the callback returns `null` and Laravel continues normal Gate resolution. The API's user CRUD checks use the named abilities below. The administrative API has no model-specific policies.

| Ability | User operations |
| --- | --- |
| `read_user` | List and view users |
| `create_user` | Create a user |
| `update_user` | Update a user |
| `delete_user` | Delete a user |

The seeders create the `admin` role before creating the four permissions. A [Permission model hook](app/Models/Permission.php) attaches each newly created permission to that role, and the seeders assign the role to a demo account. Access depends on those stored relationships. Updating a role replaces its permission associations, and assigning roles to a user replaces that user's role associations.

## Database Design

The [migrations](database/migrations) use `role_user` and `permission_role` as many-to-many join tables. Both use composite primary keys and foreign keys. Roles and permissions support soft deletion. Each article belongs to a user through `articles.user_id`. Sanctum stores tokens in `personal_access_tokens` with a polymorphic owner reference.

```mermaid
erDiagram
    USERS ||--o{ ROLE_USER : "has role assignments"
    ROLES ||--o{ ROLE_USER : "appears in assignments"
    ROLES ||--o{ PERMISSION_ROLE : "has permission assignments"
    PERMISSIONS ||--o{ PERMISSION_ROLE : "appears in assignments"
    USERS ||--o{ ARTICLES : authors
```

## API Endpoints

Laravel also registers `HEAD` for the `GET` routes. `Bearer` means a valid Sanctum personal access token. A dash in the ability column means there is no additional application Gate.

| Method | URI | Purpose | Authentication | Ability | Status |
| --- | --- | --- | --- | --- | --- |
| GET | `/api/test` | Return a fixed JSON test response | Public | — | Implemented |
| POST | `/api/admin/login` | Issue a personal access token | Public, checks credentials | — | Implemented |
| GET | `/api/admin/current-user` | Return the authenticated user's name | Bearer | — | Implemented |
| DELETE | `/api/admin/logout` | Revoke the active token | Bearer | — | Implemented |
| GET | `/api/admin/user` | List users with pagination | Bearer | `read_user` | Implemented |
| POST | `/api/admin/user` | Create a user | Bearer | `create_user` | Implemented |
| GET | `/api/admin/user/{user}` | Retrieve a user | Bearer | `read_user` | Implemented |
| PUT, PATCH | `/api/admin/user/{user}` | Update a user | Bearer | `update_user` | Implemented |
| DELETE | `/api/admin/user/{user}` | Delete a user | Bearer | `delete_user` | Implemented with foreign-key constraints |
| POST | `/api/admin/user/{user}/assign-roles` | Replace the user's roles | Bearer | — | Write implemented, authorisation missing |
| GET | `/api/admin/role` | List roles | Bearer | — | Placeholder |
| POST | `/api/admin/role` | Create a role and attach permissions | Bearer | — | Write implemented, authorisation missing |
| GET | `/api/admin/role/{role}` | Retrieve a role | Bearer | — | Placeholder |
| PUT, PATCH | `/api/admin/role/{role}` | Update a role and replace its permissions | Bearer | — | Write implemented, authorisation missing |
| DELETE | `/api/admin/role/{role}` | Delete a role | Bearer | — | Placeholder |
| GET | `/api/admin/article` | List articles with author IDs and emails | Bearer | — | Implemented |

### Example requests

The public test endpoint returns `{"id":1,"message":"ok"}`. For login, replace both placeholders with the local demo values in [UserSeeder](database/seeders/UserSeeder.php) after running the setup below.

```bash
curl -fsS http://127.0.0.1:8000/api/test

curl -fsS http://127.0.0.1:8000/api/admin/login \
  -A 'ApiTest portfolio demo' \
  -H 'Accept: application/json' \
  -H 'Content-Type: application/json' \
  --data '{"email":"<demo-email>","password":"<demo-password>"}'
```

Replace `<token-from-login>` with the `token` from the login response. Calling the current-user endpoint with the same token after logout returns `401`.

```bash
token='<token-from-login>'

curl -fsS http://127.0.0.1:8000/api/admin/current-user \
  -H 'Accept: application/json' \
  -H "Authorization: Bearer $token"

curl -fsS -X DELETE http://127.0.0.1:8000/api/admin/logout \
  -H 'Accept: application/json' \
  -H "Authorization: Bearer $token"
```

## Local Installation

Use PHP 8.2 or newer with `pdo_sqlite` and the extensions required by Composer, plus Composer 2.2+ and Git. The examples use cURL and a Bash-compatible shell. The API runs without a Node.js build.

```bash
git clone https://github.com/Ali-Salehi2002/laravel-rest-api.git
cd laravel-rest-api
composer install
cp .env.example .env
touch database/database.sqlite
```

In PowerShell, use `Copy-Item .env.example .env` and `New-Item -ItemType File database/database.sqlite` for the last two commands. These steps assume a fresh checkout.

Keep `DB_CONNECTION=sqlite` and leave `DB_DATABASE` unset to use `database/database.sqlite`. Set `APP_URL=http://127.0.0.1:8000` and `TELESCOPE_ENABLED=false` in `.env` before trying the API. The seeders create a demo administrator with fixed credentials, sample users and articles. Seed a fresh local database for the demo.

```bash
php artisan key:generate
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000
```

## Automated Testing

[phpunit.xml](phpunit.xml) configures SQLite `:memory:`, an empty database URL, array-backed cache, mail and sessions, and disables Telescope recording. Both feature test classes use `RefreshDatabase` and the shared test case enables seeding. The feature tests cover login validation, successful and rejected credentials, and the authentication, authorisation, validation and persistence paths for user creation. The unit suite contains a placeholder example. [Laravel database testing documentation](https://laravel.com/php/docs/12.x/database-testing)

Before running tests, clear cached configuration and ensure the shell does not override `DB_CONNECTION`, `DB_DATABASE` or `DB_URL`. The feature tests run migrations against the configured test connection.

```bash
php artisan config:clear
php artisan test --compact
```

## Current Limitations

- Role listing, detail and deletion have registered routes with empty actions. Permission management has no dedicated endpoints.
- Role and permission changes need permission checks. Login has no route-level rate limiting, and Telescope can record plaintext tokens from login responses when local request recording is enabled.
- Article listing returns all rows and loads author data on demand. Any authenticated user can see author email addresses.
- Deleting a user referenced by an article or role assignment can fail on a foreign-key constraint. The update request also accepts an explicit null password, which the database rejects.
- The API has uneven response shapes and status codes. Feature coverage is concentrated on login and user creation, and the repository has no GitHub Actions workflow.

## Development Roadmap

1. Add explicit checks for role creation, role updates and user role assignment, with tests for both permitted and denied requests.
2. Harden login and token handling with rate limiting, expiry and response redaction in Telescope. Replace fixed credentials for any shared demo environment.
3. Complete role listing, detail and deletion. Define permission management and how to handle users with existing article or role references.
4. Align validation and JSON responses across endpoints, paginate articles, and review which author fields callers need.
5. Expand test coverage for token revocation, authorisation and failure paths, then run it in GitHub Actions.

## Author

**Ali Salehi**

Full-Stack Laravel Developer

[Portfolio](https://ali-salehi.me/) · [GitHub](https://github.com/Ali-Salehi2002) · [LinkedIn](https://www.linkedin.com/in/ali-salehi-web/) · [Email](mailto:ali.salehi.web@gmail.com)
