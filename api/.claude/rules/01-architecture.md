# Architecture Guidelines

## 1. Core Principles

- Prioritize maintainability, scalability, and simplicity.
- Follow the project's established architecture and design conventions.
- Design solutions based on actual requirements rather than hypothetical future needs.
- Keep responsibilities clearly separated.
- Minimize unnecessary dependencies and coupling between modules.
- Prefer straightforward solutions over unnecessary abstractions.
- Avoid overengineering and premature optimization.

## 2. Understand Existing Architecture

Before implementing architectural changes:

1. Inspect the existing project structure.
2. Identify major modules and their responsibilities.
3. Understand dependencies and interactions between modules.
4. Review existing design patterns and conventions.
5. Identify potential impacts on existing functionality.

Do not introduce architectural changes without understanding the current implementation.

## 3. Separation of Concerns

- Each module should have a clearly defined responsibility.
- Keep business logic separate from presentation and infrastructure concerns when appropriate.
- Avoid placing unrelated responsibilities in the same class, function, or module.
- Keep dependencies between modules explicit and manageable.
- Avoid circular dependencies.
- Reuse existing components when they appropriately satisfy the requirements.

Do not create additional layers solely to enforce theoretical architectural purity.

## 4. Modularity and Reusability

- Organize code around meaningful responsibilities and business domains.
- Create reusable components when functionality is genuinely shared.
- Avoid unnecessary duplication without introducing excessive abstraction.
- Keep module interfaces clear and predictable.
- Avoid tightly coupling modules to implementation details of unrelated components.

Do not generalize functionality before there is a clear need for reuse.

## 5. Design Patterns and Abstractions

- Use design patterns only when they solve an actual design problem.
- Prefer simple implementations when a design pattern provides no meaningful benefit.
- Introduce interfaces and abstractions when they improve maintainability, extensibility, or testability.
- Avoid unnecessary inheritance and excessive class hierarchies.
- Prefer composition when it provides a clearer design.
- Do not introduce patterns merely because they are commonly recommended.

Evaluate the complexity and maintenance cost of an abstraction before introducing it.

## 6. Dependency Management

- Keep dependencies explicit and manageable.
- Follow the dependency direction established by the project architecture.
- Avoid unnecessary coupling between high-level business logic and low-level implementation details.
- Prefer dependency injection when supported by the framework and appropriate for the use case.
- Avoid introducing additional dependencies without a clear benefit.

Do not replace existing dependency management mechanisms without a valid technical reason.

## 7. Architecture Changes

Before making significant architectural changes:

1. Identify the problem with the existing design.
2. Explain the proposed change and its benefits.
3. Identify affected modules and dependencies.
4. Consider compatibility and regression risks.
5. Obtain user approval before proceeding with major structural changes.

Routine implementation improvements that preserve the existing architecture may proceed without additional approval.

## 8. Performance and Scalability

- Consider performance implications when designing data access and application workflows.
- Avoid unnecessary database queries, repeated computations, and resource-intensive operations.
- Optimize based on measurable requirements or identified bottlenecks.
- Consider scalability when it is relevant to the project's expected usage.
- Avoid premature optimization that increases complexity without demonstrated benefit.

Do not sacrifice correctness or maintainability for speculative performance improvements.

## 9. Backward Compatibility

- Preserve existing public interfaces and expected behavior unless changes are explicitly requested.
- Consider the impact on existing API consumers, integrations, and dependent modules.
- Avoid breaking changes without identifying their consequences.
- Update related implementations and documentation when interfaces change.

## 10. Architectural Documentation

Document significant architectural decisions when they affect:

- Module boundaries and responsibilities.
- Dependency relationships.
- Data flow and integration patterns.
- Major technology choices.
- Public interfaces and system behavior.

Keep architectural documentation consistent with the actual implementation.

## Final Guideline

Architecture should serve the project, not constrain it.

Choose the simplest design that satisfies current requirements while maintaining a reasonable path for future changes.

Follow established project conventions unless there is a clear technical reason to improve them.