---
paths:
  - "app/Http/Responses/**/*.php"
  - "app/Http/Controllers/**/*.php"
---

# API Response Data Rules

## 1. General Principles

- Keep response formatting separate from business logic and database operations.
- Do not expose Eloquent models directly. Never pass a model or a model collection straight into a response helper.
- Every API response is returned through `App\Traits\Http\ApiResponseTrait` (`okResponse`, `createdResponse`, and so on).
- Check the installed Laravel version before using version-specific `JsonResource` features.

## 2. Simple Data vs. Response Classes

### Simple data: plain array

Pass a plain array to the response helper when the data is simple. Data is simple when all of the following hold:

- It is a small, flat set of scalar values (string, number, boolean, null).
- It is not a model, a model collection, or a paginator.
- It needs no transformation, field selection, or conditional fields.

Examples from this project:

```php
return $this->okResponse(['temporary_file_id' => $temporaryFile->id]);

return $this->okResponse([
    'captcha' => Captcha::create($config, true),
    'expire' => $expire,
]);
```

Values already produced in a response-ready shape by a service (for example, an issued access token payload) may also be passed as-is.

### Everything else: Response class

Organize the data with a Response class in `app/Http/Responses/`, then pass it to the response helper. Use a Response class when the data includes any of the following:

- An Eloquent model or a model collection.
- Paginated results.
- Relationships, nested objects, or lists of objects.
- Field selection, renaming, formatting (dates, enums, booleans), or conditional fields.
- A structure that is reused by more than one endpoint.

```php
use App\Http\Responses\Backstage\Auth\Login\UserResponse;

return $this->okResponse(UserResponse::make($user));
return $this->okResponse(UserResponse::collection($users));
```

A response may combine both: simple values in a plain array, with model data organized by a Response class.

```php
return $this->okResponse([
    'mfa_enabled' => $mfaEnabled,
    'identity' => $loginResult,
    'user' => UserResponse::make($user),
]);
```

When unsure whether data is simple, use a Response class.

Do not introduce third-party transformer or serializer packages, and do not add new classes under `app/Http/Resources/`.

## 3. Response Class Design

### Location and naming

Response classes live in `app/Http/Responses/`, split by API group first:

```text
app/Http/Responses/
├── Backstage/   # used by App\Http\Controllers\Api\Backstage\*
└── Common/      # used by App\Http\Controllers\Api\Common\*
```

- Below the group, mirror the controller's feature path, with a subdirectory per action when the shape is action-specific:
  - Controller: `App\Http\Controllers\Api\Backstage\Auth\AuthController` (`login`)
  - Response: `App\Http\Responses\Backstage\Auth\Login\UserResponse`
- Name classes `<Model>Response`, for example `UserResponse`, `RoleResponse`.
- Do not share a Response class between `Backstage` and `Common`. If both groups need the same shape, create one in each group.

### Implementation

- Response classes extend Laravel's built-in `Illuminate\Http\Resources\Json\JsonResource`, so `make()`, `collection()`, `when()`, `whenLoaded()`, and the other built-in helpers are available.
- Create them with the generator, passing the full class name:

  ```bash
  php artisan make:resource "App\Http\Responses\Backstage\Auth\Login\UserResponse" --no-interaction
  ```

- Keep each Response class focused on presenting a specific type of data.
- For collections, prefer `UserResponse::collection(...)`. Create a dedicated `ResourceCollection` subclass only when collection-level behavior is required, and place it in the same directory.
- Avoid placing business operations, database mutations, or complex domain calculations inside Response classes.
- Do not make Response classes responsible for querying unrelated data.
- Prefer preparing required data before serialization.

## 4. Response Structure

`ApiResponseTrait` produces:

```json
{
    "status": 200,
    "message": "OK",
    "result": {}
}
```

- `status` is an `App\Enums\Http\ResponseStatus` value (an integer), and `message` comes from `ResponseStatus::message()`. `result` is omitted when it is null.
- Always pass Response classes into the trait helpers as `result`. Do not return a Response class directly from a controller, because Laravel's default `data` wrapper would replace the project's response envelope.
- When passing a paginated `UserResponse::collection($paginator)` into the helpers, verify that the required pagination metadata is still present in `result`, and keep the pagination shape consistent across endpoints.
- Avoid nested or duplicated wrappers (for example `result.data.data`).
- Keep success and error response conventions consistent, and preserve existing HTTP status code semantics.

## 5. Field Selection and Data Exposure

- Explicitly define which fields are allowed in API responses.
- Never expose sensitive or internal fields unless explicitly required.
- Common fields requiring special consideration include:
  - Password hashes.
  - Authentication tokens.
  - Internal administrative fields.
  - Private contact information.
  - Internal system identifiers.
  - Sensitive business data.
- Do not rely solely on Eloquent `$hidden` or `$visible` settings when a Response class should explicitly control the API contract.
- Avoid returning every model attribute automatically.
- Keep API output independent of unnecessary internal database implementation details.
- Ensure that changes to database columns do not unintentionally change public API responses.

## 6. Relationship Serialization

- Use conditional relationship serialization when appropriate, such as:
  - `whenLoaded()`
  - `whenCounted()`
  - `whenAggregated()` when supported by the installed Laravel version.
- Do not access relationships in a Response class without understanding whether they have already been loaded.
- Avoid triggering unexpected database queries during serialization.
- Use eager loading in the query layer when related data is required.
- Keep relationship output consistent with the API contract.
- Avoid deeply nested relationship responses unless the client genuinely requires them.
- Do not expose unrelated or unauthorized relationship data.
- Ensure relationship serialization respects resource ownership and tenant boundaries.

## 7. Conditional and Optional Fields

- Use Laravel's conditional `JsonResource` methods when appropriate:
  - `when()`
  - `mergeWhen()`
  - `whenLoaded()`
  - `whenHas()`
- Distinguish between:
  - A field that is absent.
  - A field explicitly containing `null`.
  - A field containing an empty collection.
- Do not unintentionally change these meanings when modifying Response class output.
- Keep optional fields predictable for API consumers.
- Do not make response fields conditional on hidden assumptions about the request or user state.

## 8. Collections and Pagination

- Use Laravel's pagination mechanisms for endpoints returning potentially large datasets.
- Avoid returning unbounded collections when the dataset may grow significantly.
- Preserve pagination metadata when the API contract requires it.
- Do not manually implement pagination when Laravel's built-in pagination features are sufficient.
- Ensure collection Response classes do not accidentally remove or alter pagination information.
- Keep sorting, filtering, and pagination behavior consistent with the endpoint's documented contract.
- Consider the performance impact of serializing large collections and nested relationships.

## 9. Data Transformation

- Perform presentation-oriented transformations in Response classes when appropriate.
- Keep complex business calculations in the appropriate Service or domain logic layer.
- Use consistent date and time formats across API responses.
- Handle timezone conversion according to the project's established convention.
- Avoid inconsistent numeric, boolean, and date representations.
- Do not expose raw database-specific values when the API contract requires a normalized representation.
- Ensure transformed values remain compatible with existing API clients.

## 10. Response Class and Query Layer Responsibilities

- The query layer should retrieve the data required by the response.
- Use eager loading and selected columns to avoid unnecessary queries and data retrieval.
- Response classes should serialize the supplied data rather than independently implementing complex query logic.
- Do not solve N+1 problems by adding hidden database queries inside Response classes.
- Avoid duplicating filtering, sorting, or authorization logic in Response classes.
- Ensure query results and serialized relationships respect the current user's access boundaries.

## 11. Testing Requirements

Test Response class output where response structure or data transformation is important.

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

When modifying an existing Response class, verify that changes do not unintentionally break API consumers.

## Final Guideline

Pass simple scalar data as plain arrays. Organize everything else with Response classes in `app/Http/Responses/{Backstage,Common}/`. Return both through `ApiResponseTrait`.

Keep serialization responsibilities separate from business logic and database queries. Preserve the project's established response contract, and expose only the data that API consumers are authorized and expected to receive.
