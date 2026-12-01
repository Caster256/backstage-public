---
paths:
  - "app/Models/**/*.php"
  - "app/Services/**/*.php"
  - "database/**/*.php"
---

# Eloquent ORM Guidelines

## 1. General Principles

- Follow Laravel Eloquent conventions and recommended practices.
- Prefer Eloquent ORM for common application data operations.
- Use Query Builder when it provides a clearer or more efficient solution.
- Use raw SQL only when ORM or Query Builder cannot reasonably express the required operation.
- Keep database access logic consistent with the project's architecture.
- Avoid unnecessary abstractions around simple database operations.
- Verify ORM behavior against the installed Laravel version.

## 2. Model Design

- Keep models focused on representing application data and related domain behavior.
- Follow Laravel naming conventions for models and database tables.
- Define `$fillable` or `$guarded` appropriately to prevent unintended mass assignment.
- Define casts for attributes that require explicit type handling.
- Use appropriate date, boolean, numeric, JSON, and custom casts.
- Define relationships using Eloquent relationship methods.
- Avoid putting complex application workflows directly into models.
- Keep model behavior consistent with the existing project conventions.

Do not expose sensitive attributes through serialization or API responses unintentionally.

## 3. Primary Keys and Identifiers

- Follow the existing database primary key strategy.
- Configure Eloquent correctly when using non-standard primary keys.
- Explicitly configure key types and incrementing behavior when required.
- Use UUID, ULID, or other identifiers only when justified by project requirements.
- Ensure relationships and foreign key definitions use compatible key types.

Do not assume every model uses an auto-incrementing integer primary key.

## 4. Relationships

Use the appropriate Eloquent relationship types:

- `hasOne`
- `hasMany`
- `belongsTo`
- `belongsToMany`
- `hasOneThrough`
- `hasManyThrough`
- Polymorphic relationships when appropriate

Guidelines:

- Define relationships clearly and consistently.
- Use explicit foreign and local keys when naming conventions are insufficient.
- Use relationship methods rather than manually constructing equivalent queries when appropriate.
- Understand relationship loading behavior before accessing related data.
- Use pivot attributes and intermediate table operations appropriately.
- Avoid unnecessary nested relationship complexity.

Do not introduce polymorphic relationships simply to avoid designing clear database relationships.

## 5. Query Builder and Query Design

- Prefer readable and maintainable queries.
- Select only the columns required by the operation when practical.
- Apply filtering and sorting at the database level.
- Use query scopes when they improve reuse and readability.
- Use parameter binding for dynamic query values.
- Avoid constructing SQL statements through unsafe string concatenation.
- Use appropriate database indexes for frequently executed query patterns.

Avoid retrieving large datasets into application memory when the database can perform the required operation efficiently.

## 6. Eager Loading and N+1 Prevention

- Identify relationships accessed repeatedly during collection processing.
- Use `with()` for eager loading when related data is required.
- Use `load()` or `loadMissing()` when relationships need to be loaded after retrieval.
- Avoid unnecessary eager loading of large or unused relationships.
- Use constrained eager loading when only specific related records are required.
- Consider aggregate relationship methods when only counts or existence checks are needed.

Examples:

```php
$users = User::with('posts')->get();

$users = User::with([
    'posts' => fn ($query) => $query->latest(),
])->get();

$users = User::withCount('posts')->get();
```

Review generated SQL or query logs when performance issues are suspected.

## 7. Mass Assignment and Data Modification

- Use `create()`, `update()`, and other mass assignment methods carefully.
- Define allowed attributes explicitly.
- Never pass untrusted request data directly into mass assignment without validation and appropriate field filtering.
- Prefer validated data from Form Requests or equivalent validation mechanisms.
- Avoid allowing clients to modify protected fields such as ownership, role, or system status.
- Use explicit attribute assignment when only a small number of fields should change.

Do not disable mass assignment protection globally to simplify development.

## 8. Transactions and Data Consistency

Use database transactions when multiple operations must succeed or fail together.

- Use `DB::transaction()` for operations that require atomicity.
- Keep transactions as short as practical.
- Avoid unnecessary external network requests inside database transactions.
- Consider transaction boundaries when modifying related records.
- Handle exceptions and rollback behavior appropriately.
- Consider concurrency and race conditions for critical operations.

Example:

```php
DB::transaction(function () use ($user, $data) {
    $user->update($data);

    $user->profile()->updateOrCreate(
        [],
        ['display_name' => $data['display_name']]
    );
});
```

Do not assume that application-level validation alone prevents concurrent data conflicts. Use appropriate database constraints or locking when necessary.

## 9. Large Dataset Processing

For large datasets:

- Avoid loading all records into memory unnecessarily.
- Consider `chunk()`, `chunkById()`, `lazy()`, or `lazyById()`.
- Use `cursor()` when its memory characteristics are appropriate.
- Prefer database-side aggregation when possible.
- Use bulk insert or update operations when appropriate.
- Consider transaction size and database load.
- Verify that batch processing does not skip or duplicate records.

Choose the processing method based on ordering, update behavior, memory usage, and consistency requirements.

Do not assume that `cursor()` is always the best solution for large datasets.

## 10. Query Performance

- Identify expensive queries before optimizing.
- Avoid unnecessary database round trips.
- Avoid selecting unused columns.
- Review query execution plans when necessary.
- Use appropriate indexes based on actual query patterns.
- Avoid unnecessary repeated queries inside loops.
- Consider caching only when justified by access patterns and consistency requirements.

Do not introduce caching to compensate for poorly designed queries without understanding the underlying issue.

## 11. Soft Deletes and Data Lifecycle

- Use Laravel Soft Deletes when the business requirements require logical deletion.
- Understand the difference between soft deletion and permanent deletion.
- Use `withTrashed()`, `onlyTrashed()`, and `restore()` appropriately.
- Consider the impact of soft deletes on relationships and unique constraints.
- Follow the project's data retention and deletion policies.

Do not enable Soft Deletes automatically for every model.

Permanent deletion and bulk deletion operations must follow the project's data safety requirements and approval rules.

## 12. Query Scopes and Reusable Queries

- Use local scopes for reusable query conditions.
- Use global scopes only when the behavior should consistently apply to model queries.
- Understand the impact of global scopes on administrative and background operations.
- Avoid hiding important query behavior behind overly complex scopes.
- Use descriptive names for reusable query conditions.

Be especially careful when global scopes affect tenant, organization, or ownership boundaries.

## 13. Raw SQL and Database-Specific Features

- Prefer Eloquent or Query Builder when they provide sufficient functionality.
- Use raw SQL for complex queries or database-specific optimizations when justified.
- Use parameter bindings for dynamic values.
- Avoid interpolating untrusted input into raw SQL.
- Consider database portability when using vendor-specific SQL features.
- Document non-obvious database-specific behavior when it affects maintenance.

Verify SQL syntax and behavior against the actual database engine used by the project.

## 14. Testing and Verification

When modifying database access logic:

- Verify expected query results.
- Test relationship behavior.
- Check for N+1 queries when relevant.
- Test transaction rollback behavior when applicable.
- Verify mass assignment protection.
- Test edge cases involving missing or deleted relationships.
- Consider concurrent modification scenarios for critical operations.
- Use query inspection tools when performance is uncertain.

Do not claim performance improvements without supporting measurements or evidence.

## Final Guideline

Use Eloquent for expressive and maintainable database access.

Choose the simplest appropriate query strategy, prevent unnecessary database operations, and prioritize data consistency, security, and performance.

Always verify query behavior against the actual database engine and project requirements.