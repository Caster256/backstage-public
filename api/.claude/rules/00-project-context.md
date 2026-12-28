# Project Context

> Items marked **TBD** have not been confirmed yet. Do not assume their values; ask the user.

## 1. Project Overview

- Project Name: backstage-public (後台公版 — reusable admin back-office template)
- Project Purpose: A general-purpose admin back-office template (公版), not tied to any specific business domain. It serves as the starting point for future admin systems.
- Project Scope (first version):
  - User management
  - Role and permission management
  - Login history
  - A setting that enables or disables multi-database mode. When enabled, tenant management is added.
- Current Development Stage: Early development. `api/` has login, MFA (email OTP), captcha, and temporary file upload endpoints, plus models and migrations for users, roles/permissions, menus, access logs, audits, and tenants. `backstage/` is empty.

Do not assume project requirements or functionality that have not been explicitly defined.

## 2. Technology Stack

Versions below were read from `composer show --direct` and `package.json` on 2026-12-15.

- Programming Languages: PHP (`^8.3` required; local CLI is 8.5), JavaScript
- Frameworks: Laravel `^13.17` (installed 13.45.0)
- Runtime Environments: PHP 8.5 (Laragon), Node.js 20
- Databases: MySQL 8.4 (local Laragon), database `backstage_public`. Migration status not verified (MySQL was not running on 2026-12-15).
- Frontend Technologies: `api/` ships Vite 8 + Tailwind CSS 4 (Laravel default). Admin frontend in `backstage/`: Vue 3
- Backend Technologies: Laravel; database-backed session, cache, and queue drivers (local defaults)
- Authentication: Laravel Passport 13, personal access tokens with scopes (`App\Enums\Passport\Scope`: `mfa` before OTP verification, `all` after)
- Main packages: `spatie/laravel-permission`, `spatie/laravel-medialibrary`, `spatie/laravel-query-builder`, `spatie/laravel-json-api-paginate`, `spatie/laravel-backup`, `spatie/laravel-ciphersweet`, `owen-it/laravel-auditing`, `wildside/userstamps`, `kalnoy/nestedset`, `mews/captcha`, `spomky-labs/otphp`, `maatwebsite/excel`, `intervention/image`, `darkaonline/l5-swagger`, `laravel/telescope`
- Third-Party Services: None configured. Mail uses the `log` driver locally.
- Development Tools:
  - Testing: Pest 5 (`pestphp/pest`, `pestphp/pest-plugin-laravel`), Mockery
  - Formatting: Laravel Pint
  - Logs: Laravel Pail
  - AI tooling: Laravel Boost (MCP server via `.mcp.json`, configured for Claude Code and Junie)

Always verify actual versions from project configuration files rather than relying on this document alone.

## 3. Architecture Overview

- Architecture Pattern: Laravel standard MVC; additional layers follow `.claude/rules/laravel/`
- Application Structure: Monorepo with separate backend (`api/`) and admin frontend (`backstage/`)
- Frontend and Backend Integration: The Vue 3 frontend (`backstage/`) calls the `api/` backend over HTTP, authenticating with Passport personal access tokens.
- Multi-Database / Multi-Tenancy: Optional, controlled by a setting. When enabled, tenant management is available. The implementation approach is TBD.
- Data Flow: TBD
- External System Integrations: None yet

Follow the established architecture. Do not introduce new architectural patterns without a practical reason.

## 4. Development Environment

- Operating System: Windows 10
- Local Development Environment: Laragon (project at `C:\laragon\www\backstage-public`)
- Package Managers: Composer 2, npm
- Build Tools: Vite
- Required Services: MySQL 8.4 (Laragon)
- Environment Configuration: `api/.env` (local, not committed); template in `api/.env.example`. `APP_URL=http://localhost:8000`, timezone `Asia/Taipei` (set in `config/app.php`), locale `en`.
- Common Commands (run in `api/`):
  - `composer dev` — start the development stack
  - `composer test` — run the test suite
  - `vendor/bin/pint` — format PHP code

Never assume that development, testing, and production environments share the same configuration.

## 5. Project Structure

Repository root: `C:\laragon\www\backstage-public` (the Git root is the parent of `api/`).

| Directory | Responsibility |
|---|---|
| `api/` | Laravel backend application |
| `api/.claude/rules/` | Claude Code project rules |
| `backstage/` | Admin frontend, Vue 3 (currently empty) |
| `files/` | Storage for all uploaded files (currently empty; settings will be added to `.env` and `config/` later) |
| `backup/` | Storage for database backups (currently empty; settings will be added to `.env` and `config/` later) |

Before creating new files or directories, inspect the existing project structure and follow established conventions.

## 6. Project-Specific Conventions

- Preferred Laravel package vendor: Spatie (see `laravel/01-laravel-conventions.md`)
- API response format: Use `App\Traits\Http\ApiResponseTrait` in controllers. JSON body: `{ "status": <ResponseStatus int>, "message": "<string>", "result": <data, omitted when null> }`, with the matching HTTP status code. `status` and `message` come from `App\Enums\Http\ResponseStatus`. Helpers: `okResponse`, `createdResponse`, `noContentResponse`, `badRequestResponse`, `unauthenticatedResponse`, `forbiddenResponse`, `notFoundResponse`, `tooManyAttemptsResponse`, `unexpectedErrorResponse`, `badGatewayResponse`; use `apiResponse()` for business statuses (for example `ResponseStatus::INVALID_USER`). `noContentResponse` and `tooManyAttemptsResponse` return no body.
- API response data: Simple scalar data is passed to the response helpers as a plain array. Everything else (models, collections, pagination, nested or transformed data) is organized by a Response class in `app/Http/Responses/{Backstage,Common}/` (extending Laravel's `JsonResource`), then passed to `okResponse()` and the other helpers. See `laravel/06-api-responses.md`.
- Code organization: API code is grouped by route group (`Backstage`, `Common`) and then by feature, using the same path in each layer:
  - Routes: `routes/api/<group>/<group>.php`
  - Controllers: `App\Http\Controllers\Api\<Group>\<Feature>\`
  - Form Requests: `App\Http\Requests\<Group>\<Feature>\`
  - Response classes: `App\Http\Responses\<Group>\<Feature>\<Action>\`
  - Services: `App\Services\<Group>\<Feature>\`
  - OpenAPI docs: `storage/api-docs/<group>/src/paths/<feature>/`
- `app/Traits/`: Traits copied in from another project. Some are domain-specific (for example facility database switching). Check each one's dependencies and relevance before using it.
- Git branching: Git Flow. `develop` is the integration branch and `main` is the main branch.
  - New features: before editing, create `feature/<kebab-case-name>` from `develop`. When the work is finished and its tests pass, merge it back into the local `develop` with `--no-ff`.
  - Committing on the feature branch and merging it into the local `develop` are part of this workflow and need no separate approval. Pushing, changing `main`, and deleting branches still require an explicit request.
- Other naming and module boundary conventions: follow Laravel defaults and `.claude/rules/` until defined

These conventions should reflect actual project decisions, not generic assumptions.

## 7. Important Constraints

- PHP `^8.3` and Laravel 13 as declared in `composer.json`
- Database: MySQL 8.4
- Environments: Local development only. No testing, staging, or production environment exists yet. Deployment target: TBD

Do not change established constraints without explicit user approval.

## 8. Project Documentation

| File | Purpose |
|---|---|
| `README.md` (repo root) | Project name and one-line description |
| `api/README.md` | Default Laravel README (not yet customized) |
| `api/CLAUDE.md` | General instructions for Claude Code |
| `api/AGENTS.md` | Laravel Boost guidelines for AI agents |
| `api/.claude/rules/` | Detailed development rules |

Read relevant documentation before implementing changes.

## 9. Context Maintenance

Keep this document consistent with the actual project.

- Update project information when major technology or architecture decisions change.
- Remove outdated information.
- Do not duplicate detailed development rules maintained in other `.claude/rules/` files.
- Do not invent missing project information.
- If important information is unknown, inspect the project or ask the user.

This document provides project context. Detailed implementation requirements are defined in their respective rule files.
