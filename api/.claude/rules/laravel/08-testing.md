---
paths:
  - "tests/**/*.php"
  - "database/factories/**/*.php"
  - "phpunit.xml"
  - "phpunit.xml.dist"
---

# Laravel Testing Rules

## 1. General Principles

- Follow the project's existing testing framework, directory structure, and conventions.
- Use Laravel's built-in testing features whenever they satisfy the requirements.
- Write tests that verify observable behavior rather than implementation details.
- Prioritize critical business logic, API behavior, authorization, and data integrity.
- Do not write tests merely to increase code coverage without verifying meaningful behavior.
- Keep tests independent, repeatable, and predictable.
- Check the installed Laravel and PHPUnit or Pest versions before using version-specific testing APIs.
- Do not introduce another testing framework or additional testing packages without a clear requirement.

## 2. Test Types

Choose the appropriate test type based on the behavior being tested.

### Unit Tests

- Use Unit Tests for isolated classes and logic that can be tested without bootstrapping the full application.
- Focus on calculations, transformations, decision-making, and independent business rules.
- Mock external dependencies when necessary.
- Avoid testing Laravel framework behavior that is already covered by the framework itself.

### Feature Tests

- Use Feature Tests for application behavior involving multiple components.
- Prefer Feature Tests for:
  - API endpoints.
  - Authentication and authorization.
  - Request validation.
  - Database interactions.
  - Middleware behavior.
  - Application workflows.
- Verify HTTP status codes, response structures, and relevant side effects.

### Integration Tests

- Use integration-style tests when multiple components or external systems must work together.
- Test actual database behavior or external integration behavior when the test environment supports it.
- Keep integration tests separate from isolated unit tests when their setup or execution requirements differ.

## 3. Test Organization and Naming

- Follow the existing `tests/Unit` and `tests/Feature` directory conventions unless the project uses another established structure.
- Use descriptive test class and method names.
- Organize tests around the behavior or feature being verified.
- Keep each test focused on a clear scenario.
- Use data providers or Pest datasets when multiple inputs should verify the same behavior.
- Avoid excessively large test methods that verify unrelated scenarios.
- Do not duplicate the same test logic unnecessarily.

## 4. Database Testing

- Use Laravel's database testing features where appropriate.
- Prefer `RefreshDatabase` when each test requires a clean and predictable database state.
- Understand the difference between database transactions and database refresh behavior.
- Use factories to create test records instead of relying on hardcoded database IDs.
- Use seeders only when the test genuinely depends on predefined reference data.
- Avoid depending on production data or manually prepared database records.
- Verify database state when testing create, update, delete, and other data-changing operations.
- Use assertions such as:
  - `assertDatabaseHas()`
  - `assertDatabaseMissing()`
  - `assertDatabaseCount()`
- Ensure tests do not accidentally modify external or production databases.
- Follow the project's actual database engine and schema requirements.

## 5. Model Factories

- Use Model Factories to generate test data consistently.
- Keep factory definitions aligned with the actual model attributes and relationships.
- Use factory states for meaningful variations in test scenarios.
- Avoid embedding complex business logic inside factories.
- Do not assume all models use auto-incrementing integer primary keys.
- Ensure UUID or other custom primary keys are generated correctly when required.
- Use relationship factories when testing related data.
- Keep test data minimal and relevant to the scenario.

## 6. HTTP and API Testing

- Use Laravel's HTTP testing methods to test API endpoints.
- Common methods include:
  - `getJson()`
  - `postJson()`
  - `putJson()`
  - `patchJson()`
  - `deleteJson()`
- Verify relevant response behavior:
  - HTTP status codes.
  - Response structure.
  - Required fields.
  - Validation errors.
  - Authentication failures.
  - Authorization failures.
  - Pagination metadata.
- Follow the project's established API response contract.
- Do not assume Laravel's default JSON response structure matches the project's custom response format.
- Avoid testing only whether an endpoint returns HTTP 200.
- Verify the actual business result and relevant database changes.

## 7. Authentication and Authorization Testing

- Use Laravel's authentication testing helpers where appropriate:
  - `actingAs()`
  - `assertAuthenticated()`
  - `assertGuest()`
- Use the correct guard when the application has multiple authentication guards.
- When the project uses Laravel Passport, follow its supported testing mechanisms and verify actual token authentication behavior where necessary.
- Test relevant scenarios:
  - Unauthenticated access.
  - Authenticated access.
  - Insufficient permissions.
  - Resource ownership.
  - Cross-user access.
  - Cross-tenant access.
  - Expired or revoked tokens when applicable.
- Do not rely solely on mocked authentication when testing actual authentication middleware or token behavior.
- Ensure authorization tests verify that unauthorized operations do not modify protected data.

## 8. Validation Testing

- Test required fields, optional fields, and nullable values.
- Test invalid data types, formats, and ranges.
- Test database-related validation such as `exists` and `unique`.
- Test conditional validation rules.
- Test nested arrays and file uploads when applicable.
- Verify that validation failures return the expected HTTP status and response structure.
- Ensure invalid input does not cause unintended database changes.
- Test custom validation rules independently when they contain meaningful logic.

## 9. Mocking and Fakes

- Use mocks or fakes to isolate external dependencies when appropriate.
- Prefer Laravel's built-in testing fakes when they provide the required behavior.
- Common examples include:
  - `Http::fake()`
  - `Queue::fake()`
  - `Bus::fake()`
  - `Event::fake()`
  - `Mail::fake()`
  - `Notification::fake()`
  - `Storage::fake()`
- Use mocks when a test needs to verify interactions with a dependency.
- Avoid excessive mocking that makes tests dependent on internal implementation details.
- Do not mock the component whose actual behavior the test is intended to verify.
- Keep test doubles representative of realistic success and failure scenarios.
- Include tests for external service failures when they affect business behavior.

## 10. Exception and Error Handling Tests

- Test expected application errors and exceptional conditions.
- Verify appropriate HTTP status codes and error response structures.
- Use Laravel's exception assertion methods when appropriate.
- Test relevant scenarios such as:
  - Missing resources.
  - Invalid state transitions.
  - Unauthorized operations.
  - External service failures.
  - Database constraint violations.
  - Unexpected or recoverable exceptions.
- Do not suppress exceptions merely to make tests pass.
- Ensure sensitive information and internal stack traces are not exposed in production API responses.

## 11. Test Execution and Environment

- Run the relevant tests after modifying application code.
- Prefer targeted tests during development, followed by the appropriate broader test suite.
- Use the project's existing test commands and configuration.
- Do not assume every project uses the same database or test environment.
- Keep test-specific environment variables separate from production configuration.
- Never run destructive tests against production databases or external services.
- Review test configuration before executing tests that perform database migrations or cleanup.
- Report test failures accurately rather than claiming that tests passed without execution.

## 12. Test Quality and Maintenance

- Avoid brittle tests that depend on execution order, timestamps, random values, or external service availability.
- Use deterministic test data where possible.
- Freeze or control time when testing time-dependent behavior.
- Keep tests readable and understandable.
- Refactor duplicated test setup when shared helpers or traits genuinely improve maintainability.
- Avoid creating abstractions solely to reduce a small amount of test code.
- Update relevant tests whenever application behavior or API contracts change.
- Remove obsolete tests when the corresponding functionality is intentionally removed.
- Do not weaken assertions simply to make failing tests pass.

## Final Guideline

Use Laravel's testing tools to verify application behavior, data integrity, security boundaries, and API contracts.

Choose Unit Tests for isolated logic and Feature Tests for application behavior. Keep tests deterministic and maintainable, and always verify that the tested behavior works rather than merely checking that the code executes without errors.