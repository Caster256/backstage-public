---
paths:
  - "app/Http/Requests/**/*.php"
  - "app/Rules/**/*.php"
  - "app/Http/Controllers/**/*.php"
---

# Laravel Validation and Request Rules

## 1. General Principles

- Validate all client-provided input on the server side.
- Use Laravel's built-in validation features whenever they satisfy the project requirements.
- Keep validation rules consistent with the project's existing architecture and coding conventions.
- Do not assume that frontend validation is sufficient.
- Validate data before using it in business logic or persisting it to the database.
- Do not introduce unnecessary custom validation abstractions when Laravel's built-in features are sufficient.
- Check the installed Laravel version before using version-specific APIs.

## 2. Form Request Classes

- Prefer Form Request classes when validation or authorization logic is sufficiently complex or reused across multiple endpoints.
- Use inline validation in controllers when the validation is simple and a separate class would add unnecessary complexity.
- Keep Form Request classes focused on request validation and request-level authorization.
- Use the following methods appropriately:
  - `rules()` for validation rules.
  - `authorize()` for request-level authorization.
  - `messages()` for custom validation messages.
  - `attributes()` for human-readable attribute names.
  - `prepareForValidation()` for necessary input normalization before validation.
- Do not place business operations, database mutations, or unrelated application logic inside Form Request classes.
- Do not assume that Form Request authorization replaces resource-level authorization in Policies or other appropriate mechanisms.

### Location and naming

Form Requests live in `app/Http/Requests/`, split by API group first, the same way as Response classes (`laravel/06-api-responses.md`):

```text
app/Http/Requests/
├── Backstage/   # used by App\Http\Controllers\Api\Backstage\*
└── Common/      # used by App\Http\Controllers\Api\Common\*
```

- Below the group, mirror the controller's feature path:
  - Controller: `App\Http\Controllers\Api\Backstage\Auth\AuthController` (`login`)
  - Form Request: `App\Http\Requests\Backstage\Auth\LoginRequest`
  - Controller: `App\Http\Controllers\Api\Backstage\Auth\MfaController` (`verify`)
  - Form Request: `App\Http\Requests\Backstage\Auth\Mfa\VerifyRequest`
- Name classes `<Action>Request`, for example `LoginRequest`, `StoreRequest`, `UpdateRequest`.
- Do not share a Form Request between `Backstage` and `Common`. If both groups need the same rules, create one in each group.
- Create them with the generator, passing the full class name:

  ```bash
  php artisan make:request "App\Http\Requests\Backstage\Auth\LoginRequest" --no-interaction
  ```

## 3. Validation Rules

- Use Laravel's built-in validation rules whenever possible.
- Define validation rules explicitly and make them match the actual data requirements.
- Use appropriate rules for:
  - Required and optional fields.
  - Data types and formats.
  - String lengths and numeric ranges.
  - Email addresses and URLs.
  - Dates and date ranges.
  - Enumerated values.
  - Database existence and uniqueness.
  - Nested arrays and structured input.
- Use `nullable` when a field may explicitly contain `null`.
- Understand the differences between `sometimes`, `nullable`, and `required`.
- Use `bail` when validation should stop after the first failure for a field.
- Use conditional validation rules when requirements depend on other input values.
- Avoid overly permissive rules that accept unexpected input.
- Do not duplicate validation rules unnecessarily across controllers and Form Request classes.

## 4. Input Normalization and Preparation

- Normalize input only when required by the application's business rules.
- Use `prepareForValidation()` for request-level normalization when appropriate.
- Ensure normalization does not silently change valid user input in unexpected ways.
- Do not rely on implicit type conversion when strict validation is required.
- Handle whitespace, empty strings, null values, date formats, and numeric representations consistently.
- Do not treat client-provided identifiers or ownership fields as trusted values.
- Avoid modifying the original request data in ways that make validation behavior difficult to understand.

## 5. Validated Data Usage

- Use validated data rather than passing the entire request payload into business logic.
- Prefer:
  - `$request->validated()` for validated Form Request data.
  - `$request->safe()` when using the supported safe-data interface.
  - `$validator->validated()` when using a Validator instance.
- Do not use `$request->all()` as the default source for database persistence.
- Do not assume that every field in the request is intended to be persisted.
- Explicitly select fields when only a subset of validated data should be used.
- Derive sensitive values, such as ownership IDs and tenant IDs, from authenticated server-side context rather than trusting client input.

## 6. Database Validation

- Use `exists` and `unique` rules where database-level validation is appropriate.
- Scope database validation queries according to the project's ownership or tenancy requirements.
- When validating uniqueness during updates, correctly exclude the current record.
- Never trust a client-provided record ID when excluding a record from uniqueness validation.
- Understand that validation rules alone do not prevent database race conditions.
- Use database constraints, transactions, or other appropriate mechanisms when data integrity must be guaranteed.
- Avoid exposing sensitive database structure or internal query details through validation errors.

## 7. Custom Validation Rules

- Use custom validation rules when built-in rules cannot express the required business constraint clearly.
- Prefer reusable Rule classes when validation logic is complex or shared.
- Keep custom validation rules focused on validating a single concern.
- Do not place unrelated business workflows inside validation rules.
- Avoid unnecessary database queries during validation.
- Ensure custom rules handle invalid, missing, and unexpected input safely.
- Add tests for custom validation behavior.

## 8. API Validation Responses

- Follow the project's established API error response format.
- Keep validation errors predictable and consistent across endpoints.
- Return the appropriate HTTP status code, typically `422 Unprocessable Content`, for validation failures.
- Provide useful field-level validation messages without exposing internal implementation details.
- Preserve compatibility with existing API clients when modifying validation response structures.
- Do not manually construct inconsistent validation responses across controllers when Laravel's standard exception handling can provide the required behavior.

## 9. File and Array Validation

- Validate uploaded files using appropriate rules for:
  - File type and MIME type.
  - Maximum file size.
  - Image dimensions when applicable.
  - Required or optional upload behavior.
- Do not trust file extensions or client-provided MIME types alone.
- Validate nested arrays and their individual elements.
- Restrict accepted array keys when the input structure must be controlled.
- Validate each array item rather than assuming all elements are valid.
- Follow the project's file storage and upload security conventions.
- Do not store uploaded files before the required validation and authorization checks have passed.

## 10. Validation and Authorization Boundaries

- Validation determines whether input conforms to expected data requirements.
- Authorization determines whether the current user is allowed to perform the requested operation.
- Do not use validation as a replacement for authorization.
- Do not assume that a valid record ID means the current user can access that record.
- Verify resource ownership and tenant boundaries separately.
- Ensure sensitive operations are authorized before performing database mutations or external side effects.

## 11. Testing Requirements

Add validation tests for relevant scenarios:

- Missing required fields.
- Invalid data types and formats.
- Values outside permitted ranges.
- Invalid enum or status values.
- Non-existent foreign records.
- Duplicate values during creation.
- Duplicate values during updates.
- Nullable and optional fields.
- Conditional validation requirements.
- Invalid nested arrays.
- Invalid file uploads.
- Unauthorized access to otherwise valid resources.
- Unexpected additional input fields.

Verify both the response structure and the absence of unintended database changes after validation failures.

## Final Guideline

Use Laravel's validation mechanisms to ensure that incoming data is predictable, valid, and safe to process.

Prefer Form Request classes for complex or reusable validation, while keeping simple validation close to the controller when appropriate.

Only use validated data in business operations, and always keep validation, authorization, and database integrity as separate responsibilities.