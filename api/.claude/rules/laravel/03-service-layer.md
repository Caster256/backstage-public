---
paths:
  - "app/Services/**/*.php"
  - "app/Http/Controllers/**/*.php"
---

# Service Layer Guidelines

## 1. General Principles

- Organize business logic according to clear responsibilities.
- Use the Service Layer when it improves separation of concerns, reuse, or maintainability.
- Avoid introducing unnecessary abstraction layers.
- Follow the existing project architecture and conventions.
- Keep business logic independent of HTTP-specific implementation details whenever practical.
- Prefer explicit dependencies and predictable behavior.
- Do not create classes solely to satisfy a rigid architectural pattern.

The Service Layer is an architectural choice, not a mandatory requirement for every operation.

## 2. Responsibilities of Each Layer

### Controller

Controllers are responsible for handling HTTP requests and coordinating application operations.

Typical responsibilities:

- Receiving validated request data.
- Invoking appropriate application or business logic.
- Passing required parameters to services.
- Returning HTTP responses.
- Handling HTTP-specific concerns.

Controllers should not contain extensive business workflows or complex database operations.

### Service

Services are responsible for application or business operations that require coordination across multiple components.

Typical responsibilities:

- Implementing business workflows.
- Coordinating multiple models or repositories when applicable.
- Managing related data operations.
- Enforcing business rules.
- Coordinating transactions.
- Integrating with external services when appropriate.
- Returning meaningful operation results.

Services should not depend directly on HTTP request or response objects unless the project has a specific architectural reason.

### Model

Models are responsible for representing application data and related domain behavior.

Typical responsibilities:

- Defining database relationships.
- Managing attribute casting.
- Providing model-level behavior.
- Defining reusable query scopes.
- Handling simple data-related operations.

Avoid placing complex multi-step application workflows directly into models.

## 3. When to Introduce a Service

Create a Service when one or more of the following conditions apply:

- An operation involves multiple related database changes.
- Business logic is complex or has multiple steps.
- The same business operation is reused across different entry points.
- An operation coordinates multiple models or external services.
- Transaction management requires a clear boundary.
- The logic would make a controller difficult to understand or maintain.
- The functionality requires independent testing.

A Service may not be necessary for simple operations such as:

- Retrieving a straightforward list.
- Retrieving a single record.
- Performing a simple validated update.
- Deleting a record without additional business rules.

Use judgment rather than introducing a Service for every controller action.

## 4. Service Design

- Give each Service a clear responsibility.
- Use descriptive class and method names.
- Keep methods focused on meaningful business operations.
- Prefer explicit method parameters.
- Return predictable and well-defined results.
- Avoid excessive dependencies.
- Avoid unrelated responsibilities within the same Service.
- Reuse existing Services when their responsibilities match the requirement.

Do not create overly generic Services that become collections of unrelated methods.

## 5. Service Naming and Organization

Follow the project's established naming conventions.

Examples:

```text
app/
└── Services/
    ├── UserService.php
    ├── OrderService.php
    └── PaymentService.php
```

For larger projects, Services may be organized by business domain:

```text
app/
└── Services/
    ├── User/
    │   └── UserService.php
    ├── Order/
    │   └── OrderService.php
    └── Payment/
        └── PaymentService.php
```

Choose an organization that matches project size and complexity.

Do not create excessive directory nesting for small projects.

## 6. Dependency Injection

- Prefer constructor injection for stable class dependencies.
- Use method injection when a dependency is only required by a specific operation.
- Use Laravel's service container for dependency resolution.
- Avoid manually constructing complex dependencies inside Services.
- Avoid unnecessary service container bindings.
- Use interfaces when they provide meaningful abstraction or interchangeable implementations.

Do not introduce interfaces for every Service without a practical need.

## 7. Database Transactions

General transaction rules are defined in `03-database.md`, and Laravel usage (`DB::transaction()`) in `laravel/02-eloquent-orm.md`.

Transaction handling should be placed at the layer that owns the complete business operation.

Avoid nested or duplicated transaction management without a clear reason.

## 8. External Service Integration

When a Service coordinates external systems:

- Keep external integration concerns separate from unrelated business logic.
- Use dependency injection for external clients when appropriate.
- Handle timeouts and failures explicitly.
- Avoid exposing sensitive credentials.
- Validate external responses before using them.
- Consider retries and idempotency where applicable.
- Avoid coupling core business logic directly to vendor-specific response structures.

Use dedicated integration classes when they provide meaningful separation.

## 9. Error Handling and Results

- Define clear success and failure behavior.
- Use exceptions for exceptional conditions.
- Avoid silently swallowing exceptions.
- Avoid returning ambiguous values such as `false`, `null`, or empty arrays without a defined meaning.
- Preserve useful diagnostic information.
- Keep HTTP response formatting in the appropriate HTTP layer.
- Follow the project's established exception handling conventions.

Do not convert every exception into a generic success or failure response inside a Service.

## 10. Reusability and Coupling

- Reuse business operations when their behavior is genuinely shared.
- Avoid duplicating complex business rules.
- Keep dependencies between Services explicit.
- Avoid circular dependencies.
- Avoid Services calling each other excessively.
- Consider extracting a dedicated component when a responsibility becomes independently complex.

Do not introduce additional abstraction layers merely to reduce the number of lines in a class.

## 11. Testing

Services should be testable independently when they contain meaningful business logic.

- Test important business rules.
- Test successful and failure scenarios.
- Test transaction-related behavior when applicable.
- Mock external dependencies when isolation is appropriate.
- Verify data consistency.
- Avoid tests that only verify internal method calls without checking meaningful outcomes.

Use the project's established testing framework and conventions.

## 12. Existing Architecture and Refactoring

- Follow existing Service organization.
- Avoid moving unrelated business logic during feature development.
- Refactor existing code only when it is necessary or clearly beneficial.
- Preserve existing behavior unless the requirement explicitly changes it.
- Explain significant architectural changes before implementation.

Do not force existing code into a new Service structure simply for consistency with a preferred pattern.

## Final Guideline

The Service Layer should improve business logic organization, not create unnecessary complexity.

Use Services when they provide meaningful separation of responsibilities, reuse, or testability. Keep simple operations simple and preserve clear boundaries between HTTP handling, business logic, and data access.