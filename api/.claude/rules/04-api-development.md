# API Development Guidelines

## 1. General Principles

- Design APIs with consistency, predictability, and maintainability in mind.
- Follow RESTful principles when appropriate.
- Follow the project's existing API conventions and architecture.
- Keep API interfaces clear and stable.
- Use consistent naming and response structures.
- Avoid unnecessary changes to existing API contracts.
- Design APIs based on actual business requirements.

Do not introduce new API conventions when the project already has established standards.

## 2. Endpoint Design

- Use resource-oriented endpoint naming when appropriate.
- Prefer nouns over verbs in resource paths.
- Use consistent naming conventions across endpoints.
- Use HTTP methods according to their intended semantics:
  - GET: Retrieve resources.
  - POST: Create resources or perform actions that do not fit standard resource operations.
  - PUT: Replace a resource.
  - PATCH: Partially update a resource.
  - DELETE: Delete a resource.
- Avoid exposing internal implementation details through endpoint names.
- Use nested resources only when the relationship is meaningful and improves clarity.
- Keep endpoint structures consistent throughout the API.

## 3. HTTP Status Codes

Use HTTP status codes according to the actual operation result and project conventions.

Common examples:

- 200 OK: Successful request.
- 201 Created: Resource successfully created.
- 202 Accepted: Request accepted for asynchronous processing.
- 204 No Content: Successful request without a response body.
- 400 Bad Request: Invalid request structure or parameters.
- 401 Unauthorized: Authentication is required or invalid.
- 403 Forbidden: The authenticated user lacks permission.
- 404 Not Found: Resource does not exist or is not accessible.
- 409 Conflict: Request conflicts with the current resource state.
- 422 Unprocessable Content: Request validation or semantic errors.
- 429 Too Many Requests: Rate limit exceeded.
- 500 Internal Server Error: Unexpected server-side failure.

Do not use status codes arbitrarily or return successful status codes for failed operations.

## 4. Request Validation

- Validate incoming data at the API boundary.
- Validate required fields, data types, formats, lengths, and allowed values.
- Validate relationships and business constraints where appropriate.
- Do not trust client-provided data.
- Avoid duplicating validation logic unnecessarily.
- Return consistent and understandable validation errors.
- Distinguish input validation from business rule enforcement.

Validation rules must reflect actual business requirements.

## 5. Response Design

- Follow the project's established response format.
- Keep response structures consistent across endpoints.
- Return only information required by the client.
- Use appropriate data structures for collections and individual resources.
- Handle nullable and optional fields consistently.
- Avoid exposing internal database models or sensitive information directly.
- Use consistent date, time, and numeric representations.

Do not invent a new response format or change an existing API contract without approval.

## 6. Error Handling

- Return appropriate HTTP status codes for failed requests.
- Provide meaningful and consistent error messages.
- Distinguish validation errors, authentication errors, authorization errors, business errors, and unexpected system errors.
- Avoid exposing stack traces, SQL statements, internal paths, or sensitive information.
- Preserve useful error details for server-side debugging.
- Follow the project's established error response structure.

Do not silently convert unexpected errors into successful API responses.

## 7. Pagination, Filtering, and Sorting

For collection endpoints, consider pagination when result sets may become large.

- Use consistent pagination parameters.
- Define predictable pagination metadata.
- Support filtering only for meaningful and permitted fields.
- Support sorting using explicitly allowed fields.
- Validate pagination, filtering, and sorting parameters.
- Avoid allowing arbitrary client input to determine database columns or SQL expressions.
- Consider maximum page sizes to prevent excessive resource consumption.

Do not introduce pagination or query parameters unnecessarily when the endpoint has a naturally small result set.

## 8. Authentication and Authorization

- Follow the project's established authentication mechanism.
- Protect endpoints that require authentication.
- Enforce authorization checks independently of authentication.
- Validate access permissions for individual resources.
- Do not assume that an authenticated user can access every resource.
- Apply token scopes or equivalent permission mechanisms when supported and required.
- Avoid exposing sensitive information through unauthorized endpoints.

Do not replace or change the project's authentication mechanism without explicit approval.

## 9. API Versioning and Compatibility

- Follow the project's established API versioning strategy.
- Avoid breaking existing consumers without an explicit requirement.
- Consider backward compatibility when changing request or response structures.
- Clearly identify breaking changes.
- Update affected clients and documentation when interfaces change.
- Avoid introducing versioning mechanisms without a practical need.

## 10. API Documentation

- Keep API documentation synchronized with actual implementation.
- Document endpoint paths, HTTP methods, parameters, request bodies, response structures, and status codes.
- Document authentication and authorization requirements.
- Include relevant validation and business error responses.
- Follow the project's established API documentation format and tooling.

Framework-specific OpenAPI and Swagger requirements, when the project defines them, are maintained in the framework rule directory (for Laravel: `laravel/09-openapi-swagger.md`).

## 11. API Testing

- Test successful requests and expected failure scenarios.
- Verify request validation and response structures.
- Test authentication and authorization behavior.
- Test resource access restrictions.
- Verify HTTP status codes.
- Consider edge cases and boundary conditions.
- Test pagination, filtering, and sorting when implemented.
- Ensure API changes do not unintentionally break existing consumers.

## 12. API Change Management

Before changing existing API behavior:

1. Identify affected endpoints and consumers.
2. Review the existing request and response contracts.
3. Evaluate backward compatibility.
4. Update implementation and documentation together.
5. Add or update relevant tests.
6. Report potential breaking changes.

Do not silently modify existing API contracts.

## Final Guideline

APIs are external contracts between systems.

Prioritize consistency, compatibility, security, and predictable behavior.

Every API implementation should be consistent with its documentation and actual business requirements.