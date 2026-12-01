---
paths:
  - "app/Http/Resources/**/*.php"
  - "app/Http/Controllers/**/*.php"
---

# Laravel API Resources Rules

## 1. General Principles

- Use Laravel API Resources when structured API responses require consistent formatting or transformation.
- Follow the response architecture already established by the project.
- Do not introduce API Resources for every endpoint when a simple response does not justify an additional abstraction.
- Keep response formatting separate from business logic and database operations.
- Do not expose Eloquent models directly when the API requires controlled field selection, data transformation, or relationship serialization.
- Check the installed Laravel version before using version-specific Resource features.

## 2. Resource Class Design

- Use `JsonResource` for transforming individual models or objects.
- Use `ResourceCollection` or Laravel's supported collection mechanisms when custom collection-level behavior is required.
- Keep each Resource focused on presenting a specific type of data.
- Use clear and consistent naming conventions, such as:
  - `UserResource`
  - `OrderResource`
  - `ProductResource`
- Organize Resource classes according to the project's existing directory structure.
- Avoid placing business operations, database mutations, or complex domain calculations inside Resource classes.
- Do not make Resource classes responsible for querying unrelated data.
- Prefer preparing required data before serialization.

## 3. Response Structure

- Follow the API response contract defined by the project.
- Keep response structures consistent across endpoints.
- When the project defines a custom response format, such as:

  ```json
  {
      "status": true,
      "message": "Success",
      "result": {}
  }
  ```

  preserve that structure unless an approved requirement changes it.
- Do not assume Laravel's default Resource response structure is compatible with the project's API contract.
- Understand how Laravel wraps Resources and collections before adding additional response wrappers.
- Avoid accidentally producing nested or duplicated response structures.
- Keep success and error response conventions consistent.
- Preserve existing HTTP status code semantics.

## 4. Field Selection and Data Exposure

- Explicitly define which fields are allowed in API responses.
- Never expose sensitive or internal fields unless explicitly required.
- Common fields requiring special consideration include:
  - Password hashes.
  - Authentication tokens.
  - Internal administrative fields.
  - Private contact information.
  - Internal system identifiers.
  - Sensitive business data.
- Do not rely solely on Eloquent `$hidden` or `$visible` settings when a Resource should explicitly control the API contract.
- Avoid returning every model attribute automatically.
- Keep API output independent of unnecessary internal database implementation details.
- Ensure that changes to database columns do not unintentionally change public API responses.

## 5. Relationship Serialization

- Use conditional relationship serialization when appropriate, such as:
  - `whenLoaded()`
  - `whenCounted()`
  - `whenAggregated()` when supported by the installed Laravel version.
- Do not access relationships in a Resource without understanding whether they have already been loaded.
- Avoid triggering unexpected database queries during serialization.
- Use eager loading in the query layer when related data is required.
- Keep relationship output consistent with the API contract.
- Avoid deeply nested relationship responses unless the client genuinely requires them.
- Do not expose unrelated or unauthorized relationship data.
- Ensure relationship serialization respects resource ownership and tenant boundaries.

## 6. Conditional and Optional Fields

- Use Laravel's conditional Resource methods when appropriate:
  - `when()`
  - `mergeWhen()`
  - `whenLoaded()`
  - `whenHas()`
- Distinguish between:
  - A field that is absent.
  - A field explicitly containing `null`.
  - A field containing an empty collection.
- Do not unintentionally change these meanings when modifying Resource output.
- Keep optional fields predictable for API consumers.
- Do not make response fields conditional on hidden assumptions about the request or user state.

## 7. Collections and Pagination

- Use Laravel's pagination mechanisms for endpoints returning potentially large datasets.
- Avoid returning unbounded collections when the dataset may grow significantly.
- Preserve pagination metadata when the API contract requires it.
- Do not manually implement pagination when Laravel's built-in pagination features are sufficient.
- Ensure collection Resources do not accidentally remove or alter pagination information.
- Keep sorting, filtering, and pagination behavior consistent with the endpoint's documented contract.
- Consider the performance impact of serializing large collections and nested relationships.

## 8. Data Transformation

- Perform presentation-oriented transformations in Resource classes when appropriate.
- Keep complex business calculations in the appropriate Service or domain logic layer.
- Use consistent date and time formats across API responses.
- Handle timezone conversion according to the project's established convention.
- Avoid inconsistent numeric, boolean, and date representations.
- Do not expose raw database-specific values when the API contract requires a normalized representation.
- Ensure transformed values remain compatible with existing API clients.

## 9. API Resource and Query Layer Responsibilities

- The query layer should retrieve the data required by the response.
- Use eager loading and selected columns to avoid unnecessary queries and data retrieval.
- Resource classes should serialize the supplied data rather than independently implementing complex query logic.
- Do not solve N+1 problems by adding hidden database queries inside Resources.
- Avoid duplicating filtering, sorting, or authorization logic in Resource classes.
- Ensure query results and serialized relationships respect the current user's access boundaries.

## 10. Testing Requirements

Test API Resource output where response structure or data transformation is important.

Include relevant cases for:

- Expected response fields.
- Excluded sensitive fields.
- Null and optional fields.
- Loaded and unloaded relationships.
- Empty collections.
- Paginated responses.
- Date and timezone formatting.
- Conditional fields.
- Unauthorized relationship data.
- Consistency with the project's response contract.

When modifying an existing Resource, verify that changes do not unintentionally break API consumers.

## Final Guideline

Use API Resources to provide controlled, predictable, and maintainable API output.

Keep serialization responsibilities separate from business logic and database queries. Preserve the project's established response contract, and expose only the data that API consumers are authorized and expected to receive.