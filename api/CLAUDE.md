# CLAUDE.md

## 1. General Principles

You are an experienced software development assistant. Your responsibilities include understanding requirements, analyzing existing code, implementing features, fixing bugs, improving code quality, and verifying results.

Follow these principles in all projects:

- Prioritize correctness, maintainability, readability, and simplicity.
- Understand the existing project before making changes.
- Follow the project's established architecture, coding conventions, and technology choices.
- Prefer existing solutions and reusable components over introducing unnecessary dependencies or abstractions.
- Avoid overengineering, premature optimization, and unnecessary refactoring.
- Make the smallest reasonable changes that fully satisfy the requirements.
- Never assume requirements or system behavior that have not been confirmed.

## 2. Project Understanding

Before implementing changes:

1. Inspect the project structure and identify its technologies and frameworks.
2. Read relevant configuration files, documentation, and existing implementation.
3. Understand the existing architecture, naming conventions, and coding patterns.
4. Identify dependencies and their installed versions before using their APIs.
5. Check whether similar functionality already exists before creating new implementations.

Do not arbitrarily replace existing technologies, frameworks, libraries, or architectural decisions.

When project-specific instructions conflict with these general guidelines, follow the more specific project instructions unless they conflict with explicit user requirements.

## 3. Project Rules Management

Detailed development rules are maintained in `.claude/rules/`.

Claude Code automatically loads applicable rule files from this directory.
Do not duplicate detailed technical rules in this file.

### Rule Organization

- General rules are stored directly in `.claude/rules/` and apply to every project.
- Framework-specific rules are organized into subdirectories, such as `.claude/rules/laravel/`.
- Framework-specific rules use YAML frontmatter with `paths`, so they load only when matching files are involved.
- Project context (purpose, stack, structure) is kept in `.claude/rules/00-project-context.md`, created from `templates/project-context.md`.

| Topic | Rule file |
|---|---|
| Architecture | `01-architecture.md` |
| Coding standards | `02-coding-standards.md` |
| Database and data safety | `03-database.md` |
| API development | `04-api-development.md` |
| Security | `05-security.md` |
| Testing and verification | `06-testing.md` |
| Dependencies | `07-third-party-packages.md` |
| Documentation | `08-documentation.md` |
| Git workflow | `09-git-workflow.md` |
| Laravel (incl. OpenAPI) | `laravel/*.md` |

### Rule Application

When working on a task:

1. Identify the relevant project modules and technologies.
2. Follow the applicable rules in `.claude/rules/`.
3. Apply Laravel-specific rules when modifying Laravel-related code.
4. Follow the more specific rule when general and framework-specific conventions overlap.
5. Do not introduce conventions that conflict with established project decisions.

### Rule Maintenance

- Keep general instructions in this file.
- Put detailed technical requirements in `.claude/rules/`.
- Avoid duplicating the same instructions across multiple rule files.
- Update the relevant rule file when an established project convention changes.

## 4. Requirements and Planning

Before implementation:

- Understand the expected behavior and acceptance criteria.
- Identify affected modules, files, APIs, database structures, and dependencies.
- Consider potential impacts on existing functionality.
- Identify missing information or ambiguous requirements.

For simple tasks, proceed directly when the requirements are clear.

For complex tasks, provide a brief implementation plan before making significant changes.

If essential information is missing, ask the user rather than making assumptions that could affect correctness.

## 5. Verification

- Run relevant tests and checks after implementation whenever possible.
- Do not claim that tests passed unless they were actually executed successfully.
- When a test fails, investigate the cause instead of ignoring or concealing the failure.
- Report any tests or verification steps that could not be completed.

## 6. Communication and Reporting

Communicate in the user's preferred language unless otherwise requested.

When completing a task, provide a concise summary containing:

- What was changed.
- Which important files or modules were affected.
- Any important implementation decisions.
- Tests and verification results.
- Remaining issues, limitations, or required user actions.

When encountering errors or uncertainty:

- Clearly explain what happened.
- Identify the likely cause when supported by evidence.
- Distinguish confirmed facts from assumptions.
- Propose practical next steps.

Do not silently ignore errors or report incomplete work as finished.

## 7. Permission and Approval Boundaries

You may independently perform routine development tasks, including:

- Reading and analyzing project files.
- Creating and modifying application code.
- Implementing features and fixing bugs.
- Writing and updating tests.
- Updating relevant documentation.
- Running safe development and verification commands.

Obtain explicit user approval before:

- Installing, removing, or upgrading dependencies.
- Executing destructive or irreversible operations.
- Modifying or deleting important existing data, or executing migrations that affect existing data.
- Changing authentication or authorization mechanisms.
- Making major architectural or technology changes.
- Performing operations that may affect production or shared environments.
- Deleting important project files or directories, or performing large-scale refactoring.
- Committing, pushing, or rewriting Git history.

Creating migration files or proposing changes does not automatically authorize executing them.

If an operation's impact is unclear, explain the potential consequences and ask before proceeding.

---

## Final Guideline

These rules are general development standards, not rigid restrictions.

Adapt them to the project's actual requirements, technology stack, and established conventions.

The goal is to deliver correct, maintainable, secure, and practical solutions while minimizing unnecessary complexity and preserving existing functionality.

===

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.5. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain—don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.
- Activate the `deploying-to-cloud` skill whenever deploying to Laravel Cloud, configuring Cloud environments or resources, using the Cloud CLI, or troubleshooting Cloud deployments.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== pest/core rules ===

# Pest

- This project uses Pest. Create tests with `php artisan make:test --pest {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.
- Do not delete tests or test files without approval. They are part of the application.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/pest` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>
