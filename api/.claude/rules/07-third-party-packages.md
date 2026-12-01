# Third-Party Package Management Guidelines

## 1. General Principles

- Prefer established, actively maintained, and well-documented packages.
- Reuse existing dependencies before introducing new ones.
- Avoid unnecessary dependencies.
- Consider maintainability, compatibility, security, and project requirements when selecting packages.
- Follow the project's existing package management tools and conventions.
- Do not introduce dependencies solely for convenience when a simple and maintainable native solution is sufficient.
- Do not assume that a popular package is automatically suitable for the project.

## 2. Understand Existing Dependencies

Before installing or modifying packages:

- Inspect the project's dependency manifests and lockfiles.
- Identify the package manager and its configured version.
- Review existing packages that may already provide the required functionality.
- Check framework and runtime compatibility.
- Follow existing dependency organization and version constraints.

Do not replace package managers or modify dependency management conventions without a clear technical reason.

## 3. Package Evaluation

Before introducing a new dependency, evaluate:

- Whether it meets the actual functional requirement.
- Whether it supports the project's runtime and framework versions.
- Whether it is actively maintained.
- Whether its documentation is sufficient.
- Whether it has known security vulnerabilities.
- Whether its license is compatible with the project.
- Whether it introduces excessive transitive dependencies.
- Whether its functionality overlaps with existing packages.

Prefer packages with a clear maintenance history and a reasonable adoption level.

If package suitability cannot be verified, explain the uncertainty before proceeding with a significant dependency decision.

### Package Selection Order

When new functionality may require a package, consider options in this order:

1. Dependencies already installed in the project and built-in framework or language features.
2. Preferred package vendors defined in the framework-specific rules (for Laravel: see `laravel/01-laravel-conventions.md`).
3. Other public, actively maintained packages with no known unresolved security vulnerabilities and a compatible license.
4. A self-written implementation, when no suitable package exists or the requirement is simple enough that a package adds no meaningful value.

Every candidate package, including those from preferred vendors, must still pass the evaluation above and requires user approval before installation.

When proposing a package, briefly state which higher-priority options were considered and why they were not suitable.

## 4. Package Installation

- Use the project's existing package manager.
- Follow the package manager's standard installation commands.
- Install dependencies in the appropriate dependency group.
- Preserve existing version constraints unless a change is required.
- Ensure dependency manifests and lockfiles remain consistent.
- Review installation output for warnings, conflicts, or unexpected changes.

Do not manually edit lockfiles unless there is a specific technical reason.

### Installation Approval

Obtain user approval before installing, removing, or updating any dependency, as required by `CLAUDE.md`. When asking, state the package name, version, dependency group, and reason.

Raise additional concerns explicitly when the change involves:

- Installing packages with unclear provenance or trustworthiness.
- Introducing packages with significant security or licensing concerns.
- Adding large or foundational dependencies that affect project architecture.
- Changing package managers or dependency management strategies.

## 5. Version Management and Updates

- Follow the project's existing version constraints.
- Prefer compatible updates that do not introduce unnecessary breaking changes.
- Review release notes and migration guides for major updates.
- Verify compatibility before upgrading framework-level or foundational dependencies.
- Update related dependencies when required by compatibility constraints.
- Keep dependency manifests and lockfiles synchronized.

Do not perform broad dependency upgrades without a clear requirement.

### Major Version Updates

Before upgrading major dependencies:

1. Identify the current and target versions.
2. Review breaking changes.
3. Check compatibility with the application and other dependencies.
4. Identify required code and configuration changes.
5. Explain potential risks and obtain user approval.

## 6. Dependency Security

- Check dependencies for known security vulnerabilities when appropriate.
- Avoid packages with unresolved critical vulnerabilities.
- Prefer maintained versions with available security fixes.
- Review transitive dependencies when security risk is significant.
- Remove unused or unnecessary dependencies when appropriate.
- Do not disable security checks merely to bypass installation failures.

If a vulnerability is discovered, explain its severity, affected dependency, and recommended remediation.

## 7. Package Configuration and Integration

- Follow the package's official documentation.
- Use project configuration conventions.
- Keep credentials and sensitive settings outside source code.
- Avoid unnecessary changes to global application configuration.
- Integrate packages through existing architectural boundaries when appropriate.
- Understand package behavior before modifying its internal files.

Do not modify vendor or generated dependency files directly unless the package explicitly requires a supported extension mechanism.

## 8. Package Scripts and Lifecycle Commands

- Understand the purpose of package scripts before executing unfamiliar commands.
- Review lifecycle scripts when installing packages from untrusted or unfamiliar sources.
- Avoid executing unnecessary privileged commands.
- Do not run scripts that modify production data or infrastructure without explicit approval.
- Verify the working directory and target environment before executing package commands.

## 9. Dependency Removal and Replacement

Before removing or replacing a dependency:

- Search for all existing usages.
- Identify indirect dependencies and integration points.
- Check whether other packages rely on it.
- Determine whether configuration, migrations, or generated files are affected.
- Verify that the replacement provides equivalent required functionality.

Remove unused dependencies only when their removal is safe and justified.

Obtain user approval before removing foundational dependencies or replacing packages that affect major application functionality.

## 10. Troubleshooting Dependency Issues

When dependency installation or updates fail:

1. Read the complete error message.
2. Identify the actual cause.
3. Check runtime and package manager compatibility.
4. Review version constraints and dependency conflicts.
5. Check network, certificate, and repository configuration when relevant.
6. Apply the smallest appropriate fix.
7. Retry the operation and verify the result.

Do not randomly delete lockfiles, clear caches, downgrade dependencies, or disable security verification to resolve errors.

Do not overwrite existing dependency configuration without understanding its purpose.

## 11. Documentation and Change Reporting

When adding, updating, or removing dependencies:

- Explain why the dependency change is necessary.
- Identify affected packages and versions.
- Describe relevant configuration or integration changes.
- Mention important breaking changes or compatibility concerns.
- Report installation and verification results.
- Identify any unresolved warnings or risks.

Update project documentation when dependency changes affect setup, deployment, or maintenance procedures.

## Final Guideline

Third-party dependencies should provide clear value without introducing unnecessary complexity or risk.

Preserve the existing dependency ecosystem, prefer minimal changes, and verify compatibility and security before introducing significant package changes.