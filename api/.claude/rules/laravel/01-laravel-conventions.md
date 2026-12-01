---
paths:
  - "app/**/*.php"
  - "routes/**/*.php"
  - "config/**/*.php"
  - "bootstrap/**/*.php"
  - "composer.json"
---

# Laravel Development Conventions

## 1. General Principles

- Follow Laravel's official conventions and recommended development practices.
- Prefer Laravel's built-in features over custom implementations when they satisfy the requirements.
- Follow the existing project's architecture and coding conventions.
- Use framework features appropriately without introducing unnecessary abstractions.
- Keep implementation simple, maintainable, and consistent with the Laravel ecosystem.
- Verify framework behavior against the installed Laravel version.
- Do not assume that conventions or APIs from older Laravel versions are still applicable.

## 2. Understand the Laravel Project

Before implementing changes:

- Inspect `composer.json` and identify the installed Laravel version.
- Review the existing project structure.
- Inspect relevant service providers, middleware, routes, configuration, and application classes.
- Understand the existing request lifecycle when modifying framework-level behavior.
- Review existing implementations before introducing new patterns.

Do not restructure the Laravel application merely to match a preferred directory layout.

## 3. Project Structure

Follow Laravel's standard directory organization unless the project has established a different structure.

Common directories include:

- `app/`: Application classes and business-related code.
- `bootstrap/`: Application bootstrapping and framework initialization.
- `config/`: Application configuration.
- `database/`: Migrations, factories, and seeders.
- `public/`: Public entry point and publicly accessible assets.
- `resources/`: Views, frontend assets, and language resources.
- `routes/`: Route definitions.
- `storage/`: Logs, cache, generated files, and application storage.
- `tests/`: Automated tests.
- `vendor/`: Composer-managed dependencies.

Use the appropriate directory for each responsibility.

Do not place application source code inside `vendor/`, `storage/`, or `public/` unless the framework or project architecture specifically requires it.

## 4. Artisan Commands

- Prefer Artisan commands for Laravel-specific development tasks.
- Check available command options using `php artisan help <command>` when necessary.
- Use generators to create standard Laravel components when appropriate.
- Review generated files before modifying them.
- Follow existing naming and directory conventions when generating classes.

Common examples:

```bash
php artisan make:controller UserController
php artisan make:model User
php artisan make:request StoreUserRequest
php artisan make:migration create_users_table
php artisan make:middleware EnsureUserIsActive
```

Only use generators supported by the installed project or its registered packages. Run `php artisan list make` to see the generators that are actually available.

Laravel does not provide a `make:service` generator. Create Service classes following the project's existing convention, or a project-specific generator if one is registered.

## 5. Request Lifecycle and Responsibilities

Understand Laravel's request lifecycle when implementing application behavior.

Common responsibilities include:

- Routes: Define endpoint mappings and middleware.
- Middleware: Handle cross-cutting request concerns.
- Form Requests: Validate and authorize incoming requests.
- Controllers: Coordinate HTTP request handling and responses.
- Services: Encapsulate business operations when appropriate.
- Models: Represent and interact with application data.
- Resources: Transform data into API response representations.
- Providers: Register and bootstrap application services.

Use these components according to their intended responsibilities.

Avoid putting unrelated responsibilities into a single class.

## 6. Controllers

- Keep controllers focused on handling HTTP requests.
- Delegate complex business operations to appropriate application components.
- Use dependency injection for required dependencies.
- Avoid placing extensive database queries or business workflows directly in controllers.
- Return responses consistent with the project's API or web conventions.
- Follow existing controller organization and naming conventions.

Do not create additional abstraction layers for simple operations without a clear benefit.

## 7. Service Container and Dependency Injection

- Prefer constructor or method injection when dependencies are required.
- Use Laravel's service container for dependency resolution.
- Register explicit bindings when interface-to-implementation resolution is required.
- Follow existing service provider conventions.
- Avoid unnecessary manual object construction when container-managed dependencies are appropriate.
- Avoid excessive service container bindings for classes that Laravel can resolve automatically.

Do not use global helpers or facades indiscriminately when dependency injection provides clearer dependency management.

## 8. Middleware

Use middleware for concerns that apply across multiple requests or routes.

Appropriate use cases include:

- Authentication.
- Authorization-related request checks.
- Request logging.
- Rate limiting.
- Request context initialization.
- Locale or tenant context resolution.

Follow the installed Laravel version's middleware registration and configuration conventions.

Avoid putting endpoint-specific business workflows into middleware.

## 9. Service Providers

Use service providers to register and bootstrap application-level services.

- Keep provider responsibilities focused.
- Register container bindings and framework integrations appropriately.
- Avoid unnecessary logic during application bootstrapping.
- Do not perform expensive database queries or external network requests during application startup unless explicitly required.
- Follow the project's existing provider organization.

Do not introduce additional providers when existing providers can appropriately handle the responsibility.

## 10. Configuration and Environment

- Store environment-specific values in environment configuration.
- Access configuration through Laravel's configuration system.
- Avoid calling `env()` directly outside configuration files.
- Keep secrets out of source code and version control.
- Provide appropriate configuration defaults when safe.
- Follow the existing configuration naming conventions.

Use configuration caching and other deployment optimizations according to the project's deployment environment.

## 11. Routes and Route Organization

- Follow the project's existing route file organization.
- Use appropriate HTTP methods.
- Apply middleware consistently.
- Use route names when named route references are appropriate.
- Use route model binding when it improves clarity and matches the project's conventions.
- Avoid duplicating route definitions.
- Keep route files focused on endpoint registration rather than business logic.

Do not move routes between files or change route prefixes without understanding the impact on existing clients.

## 12. Laravel Helpers and Facades

- Prefer official Laravel helpers and framework features when appropriate.
- Use facades when they improve readability and follow existing project conventions.
- Avoid mixing multiple approaches unnecessarily within the same module.
- Understand the behavior and side effects of framework helpers before using them.
- Prefer explicit dependencies when they improve testability or make dependencies easier to understand.

Do not introduce custom helper functions for functionality already provided by Laravel without a clear reason.

## 13. Framework Version Compatibility

- Verify framework APIs and behavior against the installed Laravel version.
- Do not copy implementation patterns blindly from older tutorials.
- Review upgrade guides when modifying version-sensitive framework behavior.
- Check compatibility before introducing framework extensions or packages.
- Preserve compatibility with the project's PHP version and dependency constraints.

When uncertain, inspect the installed framework source or consult official Laravel documentation.

## 14. Existing Project Conventions

- Preserve established naming, directory, and architectural conventions.
- Prefer consistency with existing code over introducing alternative patterns.
- Avoid unnecessary project-wide refactoring.
- Keep changes focused on the requested functionality.
- Explain proposed structural changes before implementing significant architectural modifications.

## 15. Third-Party Packages

Follow the package selection order defined in `07-third-party-packages.md`. For Laravel projects, the preferred package vendor is **Spatie** (`spatie/*`).

1. Use Laravel's built-in features or packages already installed in the project.
2. Otherwise, prefer a Spatie package that provides the required functionality, such as `spatie/laravel-permission`, `spatie/laravel-medialibrary`, `spatie/laravel-activitylog`, `spatie/laravel-query-builder`, `spatie/laravel-data`, or `spatie/laravel-backup`.
3. If no suitable Spatie package exists, use another public, actively maintained, and secure package.
4. If no suitable package exists, implement the functionality within the project following its existing conventions.

- Verify that the Spatie package supports the project's installed Laravel and PHP versions.
- Do not replace an existing non-Spatie package with a Spatie package merely to follow this preference; doing so requires a clear reason and user approval.
- Follow each package's official documentation for the installed version, including its published configuration and migrations.

## Final Guideline

Use Laravel as intended by the framework.

Prefer built-in capabilities, follow established conventions, and introduce custom abstractions only when they provide clear value.

Always verify version-specific behavior and preserve the existing project's architecture.