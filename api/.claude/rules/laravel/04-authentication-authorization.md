---
paths:
  - "app/Http/Middleware/**/*.php"
  - "app/Policies/**/*.php"
  - "app/Providers/**/*.php"
  - "app/Http/Controllers/**/*.php"
  - "routes/**/*.php"
  - "config/auth.php"
  - "config/passport.php"
---

# Laravel Authentication and Authorization Rules

## 1. General Principles

- Keep authentication and authorization as separate responsibilities.
  - Authentication verifies who the user is.
  - Authorization determines what the authenticated user is allowed to do.
- Follow the authentication and authorization mechanisms already established in the project.
- Inspect the Laravel version, installed packages, and existing configuration before making changes.
- Do not introduce a new authentication system or authorization package without a clear requirement and approval.
- Never assume that a user is authorized simply because they are authenticated.

## 2. Authentication Configuration

- Review `config/auth.php` before modifying authentication behavior.
- Understand the project's configured:
  - Guards
  - User providers
  - Password brokers
  - Authentication middleware
- Use the appropriate guard for each authentication context.
- Do not change the default guard without understanding its impact on existing routes and application behavior.
- Follow the authentication APIs and conventions supported by the installed Laravel version.
- Keep authentication configuration in Laravel configuration files rather than hardcoding credentials or environment-specific values.

## 3. Laravel Passport

When the project uses Laravel Passport:

- Follow Passport's supported OAuth 2.0 authentication flows.
- Use the appropriate OAuth grant or client configuration for the application's authentication requirements.
- Understand the distinction between access tokens, refresh tokens, personal access tokens, and client credentials.
- Apply token expiration policies according to the project's security requirements.
- Revoke tokens when required, such as during logout, credential changes, or account security events.
- Use token scopes to restrict API capabilities where appropriate.
- Validate scopes and authenticated user permissions separately.
- Do not treat possession of a valid token as sufficient authorization for every resource or operation.
- Never expose access tokens or refresh tokens in:
  - URL query parameters
  - Application logs
  - Exception messages
  - Public responses unrelated to authentication
  - Client-side source code or committed configuration files
- Follow the existing Passport setup instead of replacing it with another authentication package.

Do not assume every Laravel project uses Passport. Apply these rules only when Passport is installed and configured.

## 4. Tokens, Sessions, and Cookies

- Follow the authentication mechanism configured by the project.
- Do not mix session-based authentication and bearer-token authentication without an explicit architectural requirement.
- For cookie-based authentication:
  - Use `HttpOnly` where appropriate.
  - Enable `Secure` in HTTPS environments.
  - Configure `SameSite` according to the application's deployment and cross-origin requirements.
  - Apply appropriate CSRF protection.
- For token-based authentication:
  - Define appropriate token expiration and revocation policies.
  - Avoid unnecessary long-lived tokens.
  - Store and transmit tokens using the security practices appropriate to the client platform.
- Do not expose sensitive authentication credentials in browser storage, URLs, logs, or error messages without a justified and secure design.
- Do not modify session, cookie, or token settings without considering their impact on existing clients.

## 5. Authorization: Middleware, Gates, and Policies

- Use Laravel's authorization mechanisms where appropriate:
  - Middleware for route-level access control.
  - Gates for application-level authorization checks.
  - Policies for resource-specific authorization.
- Prefer Policies when authorization depends on a particular model or resource.
- Keep authorization decisions centralized and reusable instead of duplicating complex permission logic across controllers.
- Use the authorization methods supported by the installed Laravel version, such as:
  - `$user->can()`
  - `$this->authorize()`
  - `Gate::authorize()`
- Return appropriate authorization responses, typically HTTP 403 for authenticated users who lack permission.
- Do not confuse HTTP 401 (unauthenticated) with HTTP 403 (authenticated but unauthorized).
- Follow the project's existing role and permission implementation.
- Do not introduce a new RBAC system or permission package without a clear requirement and approval.

## 6. Resource Ownership and Multi-Tenancy

- Always verify resource ownership and access boundaries on the server side.
- Never rely solely on a resource ID supplied by the client to determine whether access is permitted.
- Ensure users cannot access or modify resources belonging to other users, organizations, tenants, or facilities.
- Apply tenant or organization constraints consistently to database queries and authorization checks.
- Do not assume every project uses a `user_id`, `tenant_id`, or any particular ownership column.
- Follow the project's actual data model and tenancy architecture.
- Avoid Insecure Direct Object Reference (IDOR) vulnerabilities.
- Ensure that authorization is enforced for read, create, update, delete, export, and other resource operations where applicable.
- When a resource is retrieved through a relationship or tenant-scoped query, still verify any additional business-specific authorization requirements.

## 7. Password Security and Account Verification

- Use Laravel's supported password hashing mechanisms.
- Never store plaintext passwords or implement custom password hashing without a justified requirement.
- Use the configured password broker for password reset workflows.
- Apply appropriate rate limiting to:
  - Login attempts
  - Password reset requests
  - Verification requests
  - Other sensitive authentication endpoints
- Avoid exposing whether an account exists through password reset or account verification responses.
- Follow the project's password complexity, expiration, and account verification requirements.
- Do not log passwords, password reset tokens, verification tokens, or other authentication secrets.
- Ensure sensitive account operations require appropriate authentication and authorization.

## 8. API Authentication and Route Protection

- Explicitly identify public and protected API endpoints.
- Apply the appropriate authentication middleware to protected routes.
- Use the correct guard when a route requires a specific authentication mechanism.
- Do not assume that `Auth::user()` always returns an authenticated user.
- Handle unauthenticated requests safely.
- Keep authentication checks out of duplicated controller logic when route middleware or centralized authorization mechanisms are more appropriate.
- Ensure authentication failures return responses consistent with the project's API response conventions.
- Do not remove authentication middleware to bypass an authorization problem or make an endpoint work.

## 9. Testing Requirements

Authentication and authorization behavior must be tested.

Include relevant test cases for:

- Unauthenticated requests to protected endpoints.
- Authenticated requests with valid credentials or tokens.
- Requests from users without the required permissions.
- Resource access by the resource owner.
- Resource access by non-owners.
- Cross-tenant or cross-organization access attempts.
- Expired or revoked tokens when token authentication is used.
- Invalid authentication credentials.
- Password reset and account verification workflows where applicable.
- Public endpoints that must remain accessible without authentication.

Tests should verify both the HTTP response and whether unauthorized operations leave protected data unchanged.

## 10. Security Pitfalls to Avoid

- Never trust client-provided values for roles, permissions, ownership, tenant IDs, or authorization scopes.
- Never rely on frontend visibility or disabled buttons as an authorization mechanism.
- Never bypass Policies, Gates, or middleware to resolve a permission issue.
- Never expose authentication tokens, passwords, or sensitive account information in logs or responses.
- Do not implement authorization checks inconsistently across different endpoints that access the same resource.
- Do not assume that hiding a resource ID provides sufficient access protection.
- Do not weaken authentication requirements merely to simplify development or testing.
- Do not silently change authentication behavior in ways that could invalidate existing clients or tokens.

## Final Guideline

Prioritize secure, consistent, and maintainable authentication and authorization.

Use Laravel's built-in authentication and authorization features whenever they satisfy the project requirements. Extend the existing implementation only when necessary, and preserve compatibility with the project's current authentication flow.

Always verify identity, permissions, and resource ownership on the server side.