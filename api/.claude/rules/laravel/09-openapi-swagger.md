---
paths:
  - "storage/api-docs/**"
  - "routes/api/**/*.php"
  - "app/Http/Controllers/**/*.php"
  - "app/Http/Requests/**/*.php"
  - "app/Http/Responses/**/*.php"
---

# OpenAPI and Swagger Documentation Guidelines

## 1. General Principles

- Use OpenAPI as the standard specification format for API documentation.
- Maintain API documentation as part of the API development process.
- Keep API documentation consistent with the actual implementation.
- Follow the project's established OpenAPI version and documentation conventions.
- Prefer clear, reusable, and maintainable YAML specifications.
- Do not invent API behavior, request fields, response fields, or error conditions.
- Treat API documentation as a contract between the backend and its consumers.

## 2. Documentation Source Structure

The project uses manually maintained OpenAPI YAML files as the source of truth.

Follow the established directory structure:

```text
storage/
└── api-docs/
    ├── backstage/              # routes/api/backstage
    │   ├── src/
    │   │   ├── api.yaml        # entry point
    │   │   └── paths/          # e.g. paths/auth/
    │   └── dist/api.yaml       # bundled output
    ├── common/                 # routes/api/common
    │   ├── src/
    │   │   ├── api.yaml
    │   │   └── paths/          # e.g. paths/captcha/, paths/system/
    │   └── dist/api.yaml
    └── components/             # shared by both documents
        ├── schemas/
        ├── parameters/
        ├── request-bodies/
        ├── responses/
        ├── headers/
        ├── examples/
        ├── links/
        ├── callbacks/
        └── security-schemes/
```

### File Organization

- Each API group (`backstage`, `common`) has its own entry point at `storage/api-docs/<group>/src/api.yaml`.
- Organize endpoint definitions under `<group>/src/paths/`, mirroring the route prefix.
- Place reusable components (schemas, parameters, request bodies, responses, security schemes) under `storage/api-docs/components/`.
- When an endpoint's `result` is produced by a Response class (`app/Http/Responses/`), define a matching schema under `components/schemas/` and keep it in sync with the class's `toArray()`.
- Follow the existing structure when adding new documentation files.
- Create additional directories only when they improve maintainability.

The directory structure is a recommended baseline. Adapt it to the actual project organization without introducing unnecessary complexity.

## 3. OpenAPI Specification

- Follow the OpenAPI Specification version configured by the project.
- Define API metadata, including title, version, and description.
- Define server URLs for relevant environments when required.
- Use consistent tags to organize related endpoints.
- Provide meaningful operation summaries and descriptions.
- Define operation identifiers consistently when the project uses them.
- Define request and response content types accurately.
- Use reusable components where appropriate.

Do not upgrade the OpenAPI specification version without checking compatibility with existing tooling.

## 4. API Endpoint Documentation

For every documented endpoint, describe the actual implementation.

Include relevant information such as:

- HTTP method.
- Endpoint path.
- Operation summary and description.
- Tags.
- Authentication requirements.
- Path parameters.
- Query parameters.
- Request headers.
- Request body.
- Successful responses.
- Error responses.

Document required and optional parameters accurately.

Use appropriate OpenAPI parameter locations:

- `path`
- `query`
- `header`
- `cookie`

Do not document parameters that the implementation does not support.

## 5. Request Schema Documentation

- Define request body schemas accurately.
- Document field names, data types, and formats.
- Specify required fields.
- Describe validation constraints.
- Document default values when they are actually applied.
- Describe nullable fields when applicable.
- Include meaningful examples.
- Reuse shared schemas when appropriate.

Keep documented validation rules synchronized with the actual request validation logic.

Do not assume that database column definitions and API request validation rules are identical.

## 6. Response Schema Documentation

- Document actual response structures.
- Define response schemas under reusable components when appropriate.
- Document successful and unsuccessful responses.
- Describe nullable and optional fields accurately.
- Include realistic response examples.
- Keep field names and data types consistent with the implementation.

For projects using a standardized response envelope, document its structure consistently across endpoints.

For this project, follow the established response format:

```json
{
  "status": 200,
  "message": "OK",
  "result": {}
}
```

- `status`: Integer `App\Enums\Http\ResponseStatus` value indicating the application-level result.
- `message`: Human-readable message from `ResponseStatus::message()`.
- `result`: The response data. Omitted when there is none. Not wrapped in a `data` key, even when the data comes from a Response class.

The actual `result` structure depends on the endpoint.

Document error responses using the project's established response conventions. Do not assume that every HTTP error has the same response body.

## 7. Authentication and Security Documentation

- Document the actual authentication mechanism.
- Define reusable security schemes under `components/securitySchemes`.
- Apply security requirements to protected endpoints.
- Explicitly identify public endpoints when appropriate.
- Document required scopes or permissions when supported.
- Describe relevant authorization requirements.
- Avoid exposing actual tokens, credentials, or sensitive information in examples.

Do not assume that every endpoint requires authentication.

Do not change the authentication mechanism merely to simplify OpenAPI documentation.

When the project uses Laravel Passport, the documentation must reflect its actual Passport configuration and token usage.

## 8. Reusable Components and References

- Prefer reusable schemas for shared request and response structures.
- Reuse common parameters and responses when appropriate.
- Use `$ref` to reference reusable definitions.
- Avoid unnecessary duplication.
- Keep component names descriptive and consistent.
- Ensure all references resolve correctly.
- Avoid circular references unless explicitly supported and required.

Do not create reusable components for structures that are unlikely to be reused or would become harder to understand through abstraction.

## 9. YAML Conventions

- Use valid YAML syntax.
- Use consistent indentation.
- Prefer clear and descriptive property names.
- Quote values when required to avoid YAML type interpretation issues.
- Keep examples valid and consistent with their schemas.
- Avoid excessively large YAML files when they can be reasonably separated.
- Follow the project's existing formatting conventions.

Pay particular attention to YAML-sensitive characters, indentation, and reference paths.

## 10. API Documentation Synchronization

API documentation must remain synchronized with the implementation.

When creating or modifying an API endpoint, review the related documentation.

Verify consistency across:

- Route definitions.
- HTTP methods and endpoint paths.
- Request validation rules.
- Authentication and authorization.
- Controller behavior.
- Service-layer business logic.
- Response structures.
- HTTP status codes.
- Error handling.

When implementation behavior changes, update the corresponding OpenAPI documentation in the same task whenever applicable.

Do not modify API documentation independently in a way that misrepresents the actual implementation.

## 11. Bundling and Validation

The project uses `swagger-cli bundle` to combine the OpenAPI source files.

Before bundling:

- Verify that the entry point exists.
- Check that referenced YAML files exist.
- Review YAML syntax.
- Confirm that `$ref` references are valid.

Use the project's configured command (for example, a `package.json` script) when available.

The general bundling command is:

```bash
npx swagger-cli bundle storage/api-docs/<group>/src/api.yaml --outfile storage/api-docs/<group>/dist/api.yaml --type yaml
```

- Without `--outfile`, the bundled result is only printed to standard output.
- Use the output path configured by the project. Do not invent an output location.
- `swagger-cli` must already be installed in the project. If it is not, `npx` would download it; ask for user approval first, as with any other dependency.
- `swagger-cli` is deprecated upstream. Do not replace it with another tool (such as Redocly CLI) without user approval.

If the project defines a package script or a specific output destination, follow that configuration instead.

After bundling:

- Verify that the command completed successfully.
- Check for unresolved references.
- Confirm that the bundled specification is valid.
- Review generated output when necessary.

Do not overwrite unrelated files or generated artifacts without understanding their purpose.

## 12. Documentation Examples

- Use realistic and representative request examples.
- Ensure examples match the documented schemas.
- Use placeholder values for tokens and credentials.
- Avoid using actual personal or production data.
- Include examples for important success and error scenarios.
- Keep examples synchronized with implementation changes.

Examples must illustrate supported behavior rather than hypothetical functionality.

## 13. Change Management

When adding or modifying API functionality:

1. Inspect the existing OpenAPI documentation.
2. Identify the affected endpoint and reusable components.
3. Review the actual implementation.
4. Update the corresponding YAML source files.
5. Check schema and reference consistency.
6. Run YAML validation and bundling.
7. Review the resulting specification.
8. Report any remaining discrepancies.

Do not delete existing API documentation simply because an endpoint is being modified. Verify whether the endpoint is obsolete before removing its specification.

## 14. Documentation Quality Checklist

Before considering API documentation complete, verify:

- [ ] The documented endpoint exists.
- [ ] HTTP methods and paths are correct.
- [ ] Request parameters match the implementation.
- [ ] Request validation rules are accurate.
- [ ] Authentication requirements are correct.
- [ ] Response structures match actual behavior.
- [ ] HTTP status codes are accurate.
- [ ] Error responses are documented appropriately.
- [ ] Reusable references resolve successfully.
- [ ] YAML syntax is valid.
- [ ] Bundling completes successfully.
- [ ] Examples contain no real secrets or sensitive data.

## Final Guideline

OpenAPI documentation must describe the actual API contract.

Maintain YAML source files as the primary documentation source, use reusable components where appropriate, and keep specifications synchronized with implementation changes.

A successfully bundled specification does not guarantee that the documented API behavior is correct. Always verify documentation against the actual application behavior.
