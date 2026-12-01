# Security Guidelines

## 1. General Security Principles

- Treat security as a fundamental requirement throughout development.
- Follow the principle of least privilege.
- Never trust user input or external data.
- Follow established security standards and framework security mechanisms.
- Avoid introducing unnecessary attack surfaces.
- Consider security implications when modifying existing functionality.
- Do not weaken existing security controls to simplify implementation.

## 2. Input Validation and Data Handling

- Validate all untrusted input at appropriate system boundaries.
- Validate data types, formats, lengths, ranges, and allowed values.
- Use allowlists when the acceptable input set is known.
- Do not rely exclusively on client-side validation.
- Normalize input when necessary and appropriate.
- Treat data from external APIs, files, and third-party services as untrusted.
- Avoid passing unvalidated input directly into sensitive operations.

Validation and output encoding serve different purposes. Do not treat input validation as a replacement for context-appropriate output encoding.

## 3. Authentication

- Use the project's established authentication mechanisms.
- Store passwords using secure password hashing algorithms.
- Never store plaintext passwords.
- Protect authentication tokens and session credentials.
- Apply appropriate token expiration, renewal, and revocation mechanisms.
- Avoid exposing authentication credentials in URLs, logs, or error messages.
- Follow secure session management practices where applicable.
- Use multi-factor authentication when required by project security requirements.

Do not implement custom authentication mechanisms when established framework or platform capabilities are available without a clear technical reason.

## 4. Authorization and Access Control

- Enforce authorization on the server side.
- Apply the principle of least privilege.
- Verify permissions for every protected operation.
- Check resource ownership or access scope when applicable.
- Do not rely on hidden UI elements or client-side restrictions for access control.
- Prevent unauthorized access to other users' or organizations' data.
- Follow the project's role-based or attribute-based access control conventions.

Authentication confirms identity. Authorization determines what that identity is allowed to do.

## 5. Injection Prevention

- Use parameterized queries or safe ORM mechanisms.
- Never concatenate untrusted input directly into SQL statements.
- Avoid executing dynamically constructed commands with untrusted input.
- Validate and safely handle input used in file paths, shell commands, and query expressions.
- Avoid unsafe dynamic code execution.
- Use context-appropriate output encoding to prevent injection vulnerabilities.

Do not assume that escaping alone is sufficient for every injection context.

## 6. XSS and CSRF Protection

### Cross-Site Scripting (XSS)

- Encode untrusted output according to its rendering context.
- Avoid inserting untrusted HTML directly into the DOM.
- Sanitize HTML when rich-text HTML input is an actual requirement.
- Use framework-provided safe rendering mechanisms.
- Avoid unsafe DOM APIs and template rendering patterns.

### Cross-Site Request Forgery (CSRF)

- Follow the framework's CSRF protection mechanisms.
- Apply appropriate CSRF defenses to cookie-based authentication flows.
- Use secure cookie attributes where applicable.
- Do not disable CSRF protection merely to resolve integration problems.
- Understand the authentication model before changing CSRF-related configuration.

## 7. Sensitive Data Protection

- Never hardcode passwords, API keys, access tokens, private keys, or database credentials.
- Store secrets using appropriate environment configuration or secret management systems.
- Never commit secrets to version control.
- Avoid logging passwords, tokens, personal information, or other sensitive data.
- Mask sensitive information when logging is necessary.
- Apply encryption at rest or in transit when required.
- Use HTTPS for sensitive communication.
- Follow applicable data retention and privacy requirements.

If a secret is accidentally exposed, treat it as compromised and recommend appropriate revocation or rotation.

## 8. File Upload and Download Security

When handling file uploads:

- Validate file extensions, MIME types, and actual file content when appropriate.
- Apply file size and upload count limits.
- Generate safe server-side filenames instead of trusting client-provided filenames.
- Prevent path traversal and unauthorized file access.
- Avoid executing uploaded files.
- Store uploaded files outside publicly executable directories when appropriate.
- Apply access control to protected downloads.
- Consider malware scanning when required by the application.

Do not trust file extensions or client-provided MIME types alone.

## 9. External Services and Network Requests

- Validate external service responses before using them.
- Protect API credentials and access tokens.
- Apply reasonable timeouts and error handling.
- Avoid exposing internal network resources through user-controlled URLs.
- Consider Server-Side Request Forgery (SSRF) risks when making requests to dynamic URLs.
- Restrict outbound requests to permitted destinations when appropriate.
- Verify TLS certificates for secure connections.
- Avoid disabling certificate verification to bypass connection errors.

## 10. Logging and Error Responses

- Do not expose stack traces, database credentials, tokens, or internal system details to end users.
- Keep detailed diagnostic information in appropriately protected server-side logs.
- Avoid logging sensitive personal information unnecessarily.
- Apply appropriate log access controls and retention policies.
- Ensure error responses do not reveal information that could assist attackers.
- Preserve sufficient diagnostic context for incident investigation.

## 11. Security Configuration

- Use secure defaults whenever possible.
- Disable debug mode in production.
- Restrict unnecessary services, ports, and permissions.
- Keep dependencies and runtime environments updated according to project policies.
- Follow secure cookie, CORS, and HTTP security header configurations where applicable.
- Avoid granting excessive filesystem or database permissions.
- Separate development, testing, and production credentials.

Do not weaken security configurations to make development or testing more convenient.

## 12. Security Review

When implementing or modifying security-sensitive functionality:

1. Identify relevant threats and trust boundaries.
2. Review authentication and authorization requirements.
3. Check how untrusted input is handled.
4. Evaluate sensitive data exposure risks.
5. Consider injection, access control, and configuration vulnerabilities.
6. Verify that existing security controls remain effective.
7. Report identified risks and unresolved security concerns.

For significant security changes, explain the impact and obtain user approval before changing established security mechanisms.

## Final Guideline

Security controls must be enforced by the appropriate server-side or infrastructure mechanisms.

Never rely solely on client-side behavior, user assumptions, or hidden interface elements for security.

Preserve existing protections and prefer established, well-maintained security mechanisms over custom implementations.