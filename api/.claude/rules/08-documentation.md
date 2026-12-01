# Documentation Guidelines

## 1. General Principles

- Keep project documentation accurate, clear, and maintainable.
- Documentation must reflect the actual implementation and system behavior.
- Prefer concise and actionable explanations.
- Follow the project's existing documentation structure and conventions.
- Avoid unnecessary duplication across documentation files.
- Do not document assumptions as verified facts.
- Do not introduce documentation that provides no meaningful maintenance or operational value.

## 2. Understand Existing Documentation

Before creating or modifying documentation:

- Inspect the existing documentation structure.
- Identify relevant documentation files.
- Review existing terminology, formatting, and conventions.
- Verify documented behavior against the actual implementation.
- Reuse existing documentation when appropriate.

Do not create duplicate documentation when an existing document can be updated.

## 3. README and Project Overview

The README should provide essential project information, such as:

- Project purpose and overview.
- Technology stack.
- Prerequisites and development environment.
- Installation and setup instructions.
- Configuration requirements.
- Common development commands.
- Testing instructions.
- Links to detailed documentation.

Keep the README focused on helping developers understand and start working with the project.

Move detailed technical explanations into dedicated documentation files when appropriate.

## 4. Technical Documentation

Document important technical decisions and system behavior when they are relevant to development or maintenance.

Examples include:

- System architecture and major components.
- Business workflows and important rules.
- Database relationships and data structures.
- API integration and external dependencies.
- Authentication and authorization mechanisms.
- Background jobs and scheduled tasks.
- Caching and synchronization strategies.
- Important configuration and environment requirements.

Do not document every function or implementation detail unless it provides meaningful value.

## 5. Setup and Environment Documentation

Development and deployment instructions should include relevant information such as:

- Required runtime and tool versions.
- Dependency installation.
- Environment configuration.
- Database initialization and migrations.
- Required services and external dependencies.
- Build and startup commands.
- Common troubleshooting steps.

Never include actual passwords, API keys, tokens, or other secrets in documentation.

Use placeholders or examples for sensitive configuration values.

## 6. Deployment and Operations Documentation

When deployment or operational procedures are relevant, document:

- Deployment prerequisites.
- Required environment variables and configuration.
- Build and deployment commands.
- Database migration procedures.
- File and directory permissions.
- Service startup and restart procedures.
- Backup and recovery considerations.
- Health checks and verification steps.
- Rollback procedures when applicable.

Clearly distinguish development, testing, staging, and production instructions.

Do not document unverified deployment procedures as confirmed steps.

## 7. Code-Level Documentation

- Use comments to explain intent, constraints, or non-obvious behavior.
- Prefer meaningful names and clear implementation over excessive comments.
- Document public interfaces and complex business logic when necessary.
- Keep comments synchronized with implementation changes.
- Remove or update misleading comments when modifying related code.

Avoid comments that simply repeat what the code already expresses.

## 8. API and Integration Documentation

- Keep API documentation synchronized with actual routes, request formats, response formats, authentication requirements, and error behavior.
- Document important external service integrations and their configuration requirements.
- Include meaningful examples when they help developers understand usage.
- Clearly identify required and optional parameters.
- Document relevant compatibility or versioning considerations.

Follow the dedicated API documentation rules when available.

Do not invent API behavior or examples that are inconsistent with the implementation.

## 9. Documentation Maintenance

When modifying existing functionality:

1. Identify documentation affected by the change.
2. Verify whether existing instructions or descriptions remain accurate.
3. Update relevant documentation when necessary.
4. Remove obsolete information.
5. Verify examples and commands against the actual implementation when practical.

Do not update unrelated documentation unnecessarily.

## 10. Documentation Format and Organization

- Use Markdown for general project documentation unless the project specifies another format.
- Use descriptive headings and consistent terminology.
- Use code blocks for commands and source examples.
- Use tables when they improve readability.
- Prefer relative links for documentation within the same repository.
- Keep file and directory names descriptive and consistent.
- Organize documentation by topic rather than creating excessively large files.

Follow the existing language conventions of the project documentation.

## 11. Documentation Accuracy

- Verify file paths, commands, configuration names, and version information.
- Distinguish confirmed behavior from assumptions or recommendations.
- Do not claim that a command or procedure works unless it has been verified or is supported by reliable project information.
- Mark unresolved details clearly when verification is not possible.
- Avoid outdated examples and duplicated instructions.

## 12. Change Reporting

When documentation is created or modified, report:

- Files created or updated.
- Topics covered.
- Important implementation details that were verified.
- Any assumptions or unverified instructions.

## Final Guideline

Documentation is part of the project maintenance process.

Keep it accurate, relevant, and consistent with the actual implementation. Update documentation when changes affect how developers understand, configure, use, deploy, or maintain the system.