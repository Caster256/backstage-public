# Coding Standards

## 1. General Principles

- Write clean, readable, and maintainable code.
- Follow the conventions of the programming language and framework.
- Prioritize clarity over cleverness.
- Prefer simple and explicit implementations.
- Avoid unnecessary complexity and duplicated logic.
- Keep changes focused on the requested functionality.
- Preserve existing coding conventions unless there is a clear reason to improve them.

## 2. Naming Conventions

- Use meaningful and descriptive names for variables, functions, classes, methods, and files.
- Follow the naming conventions of the language and framework.
- Use consistent terminology throughout the project.
- Avoid ambiguous abbreviations and overly generic names.
- Use names that clearly communicate intent and responsibility.
- Avoid misleading names that do not accurately describe behavior.

Do not rename existing identifiers unnecessarily, especially when doing so could affect external references or compatibility.

## 3. Functions and Methods

- Keep functions and methods focused on a clear responsibility.
- Prefer small, understandable functions when doing so improves readability.
- Avoid excessive parameters and deeply nested conditional logic.
- Avoid unnecessary side effects.
- Use appropriate return values to make behavior predictable.
- Handle edge cases explicitly when relevant.
- Avoid duplicating complex logic across multiple functions.

Do not split simple logic into excessive helper functions when doing so makes the code harder to understand.

## 4. Classes and Modules

- Keep classes focused on clearly defined responsibilities.
- Avoid classes that accumulate unrelated functionality.
- Prefer composition when it provides a clearer structure.
- Use inheritance only when there is a meaningful relationship and behavioral substitution is appropriate.
- Keep public interfaces minimal and predictable.
- Avoid exposing internal implementation details unnecessarily.

Do not introduce additional classes or modules without a practical reason.

## 5. Types and Data Handling

- Use type declarations and type annotations when supported and beneficial.
- Prefer explicit and predictable data structures.
- Avoid unnecessary implicit type conversions.
- Validate data at appropriate system boundaries.
- Handle nullable and optional values intentionally.
- Avoid unsafe assumptions about external data.
- Keep data transformations clear and consistent.

Use the type system to improve correctness rather than adding redundant complexity.

## 6. Error Handling

- Handle expected errors explicitly.
- Do not silently suppress exceptions or errors.
- Provide meaningful error messages when appropriate.
- Preserve useful error context for debugging.
- Avoid exposing internal implementation details or sensitive information to end users.
- Use the project's established exception handling mechanisms.
- Avoid broad exception handling that hides unexpected failures.

Distinguish between validation errors, business errors, infrastructure errors, and unexpected system failures when appropriate.

## 7. Code Reusability

- Reuse existing functions, classes, utilities, and components when appropriate.
- Extract shared logic when there is a clear and meaningful reuse opportunity.
- Avoid unnecessary duplication of complex business rules.
- Keep reusable components independent of unrelated implementation details.
- Avoid creating generic utilities for one-time or highly specific operations without a practical reason.

Do not sacrifice readability or introduce excessive abstraction merely to eliminate a small amount of duplicated code.

## 8. Comments and Documentation

- Write comments to explain intent, reasoning, constraints, or non-obvious behavior.
- Avoid comments that simply repeat what the code already expresses.
- Keep comments consistent with the actual implementation.
- Update related comments when behavior changes.
- Remove outdated or misleading comments.

Prefer self-explanatory code over excessive comments.

## 9. Formatting and Code Quality

- Follow the project's established formatter and linter configurations.
- Maintain consistent indentation, spacing, and file organization.
- Avoid unnecessary formatting changes to unrelated code.
- Resolve relevant linting and static analysis issues introduced by modifications.
- Do not disable existing quality checks merely to make code pass.

When formatting or linting tools are available, use the project's configured tools instead of introducing alternatives.

## 10. Configuration and Environment

- Keep environment-specific settings outside application logic when appropriate.
- Avoid hardcoding credentials, secrets, hostnames, and environment-specific values.
- Follow existing configuration management conventions.
- Use environment variables or the framework's configuration mechanisms when appropriate.
- Provide safe defaults only when their behavior is clearly understood.

Never expose sensitive configuration values in source code, logs, or documentation.

## 11. Code Modification Guidelines

- Inspect surrounding code before making changes.
- Follow existing implementation patterns where appropriate.
- Modify only the files necessary to satisfy the requirements.
- Avoid unrelated refactoring and formatting changes.
- Preserve existing behavior unless a change is explicitly required.
- Remove unused code only when its purpose and impact are understood.

## Final Guideline

Code quality is measured by correctness, readability, maintainability, and suitability for the project.

Prefer clear and practical implementations over unnecessarily sophisticated solutions.