# Database Guidelines

## 1. General Principles

- Prioritize data integrity, consistency, and maintainability.
- Follow the project's existing database architecture and conventions.
- Understand the existing schema before making changes.
- Design database structures based on actual business requirements.
- Avoid unnecessary tables, columns, relationships, and complexity.
- Do not assume a particular database engine or ORM unless specified by the project.

## 2. Database Schema Design

- Use clear and consistent naming conventions for tables, columns, indexes, and constraints.
- Choose appropriate data types based on the actual data and expected usage.
- Define primary keys and unique constraints appropriately.
- Use foreign keys when relational integrity should be enforced at the database level.
- Define nullable and non-nullable columns intentionally.
- Use default values only when their behavior is appropriate for the business requirements.
- Avoid storing redundant or duplicated data unless there is a clear justification.
- Consider normalization and denormalization based on actual access patterns and business requirements.

Do not introduce unnecessary schema complexity or change existing structures without understanding their impact.

## 3. Relationships and Constraints

- Define relationships according to actual business rules.
- Use appropriate foreign key constraints when supported and suitable.
- Consider cascade, restrict, and set-null behaviors carefully.
- Avoid orphaned records and inconsistent references.
- Apply unique constraints to enforce business rules when appropriate.
- Do not rely solely on application-level validation for rules that should also be enforced by the database.

Understand the impact of relationship changes on existing data before implementation.

## 4. Index Design

- Create indexes based on actual query patterns and performance requirements.
- Consider indexes for frequently queried columns, join conditions, and sorting or filtering operations.
- Evaluate composite index column order based on query patterns and database behavior.
- Avoid redundant or unnecessary indexes.
- Consider the additional storage and write overhead introduced by indexes.
- Review query execution plans when investigating performance issues.

Do not add indexes indiscriminately without considering their actual benefits.

## 5. Query and Data Access

- Use the project's established database access mechanisms and ORM conventions.
- Avoid unnecessary queries and repeated database access.
- Be aware of N+1 query problems when using ORMs.
- Retrieve only the data required by the operation.
- Use pagination for large result sets when appropriate.
- Prefer parameterized queries or safe ORM query builders.
- Avoid unsafe dynamic SQL construction.
- Consider query execution plans when optimizing complex or slow queries.

Do not optimize queries based solely on assumptions without understanding their execution behavior.

## 6. Transactions and Data Consistency

- Use database transactions when multiple related operations must succeed or fail together.
- Keep transactions as short as reasonably possible.
- Avoid performing unnecessary external network requests inside database transactions.
- Handle transaction failures and rollbacks appropriately.
- Consider concurrency and race conditions for operations involving shared data.
- Use appropriate locking or atomic database operations when required.

Do not introduce transactions indiscriminately for operations that do not require them.

## 7. Migrations and Schema Changes

- Follow the project's established migration conventions.
- Keep migrations focused and understandable.
- Ensure schema changes are compatible with the project's database engine and version.
- Consider existing data when adding, modifying, or removing columns.
- Provide safe migration and rollback strategies when applicable.
- Avoid destructive schema changes without understanding their impact.
- Do not modify previously executed migrations in a way that breaks existing environments.

Before executing migrations, understand which database and environment will be affected.

Creating migration files does not automatically authorize executing them.

Obtain explicit user approval before executing migrations that may affect existing data or shared environments.

## 8. Data Modification and Deletion

- Understand the affected records before performing bulk updates or deletions.
- Apply appropriate conditions to prevent unintended data modifications.
- Avoid unbounded update or delete operations.
- Consider soft deletion when required by business or audit requirements.
- Preserve data required for historical records, auditing, or business processes.
- Verify the target environment before executing data modification commands.

Never execute the following operations without explicit user approval:

- Dropping databases or tables.
- Truncating tables.
- Deleting large amounts of existing data.
- Resetting or recreating databases.
- Running destructive data migrations.
- Overwriting existing production or shared data.

## 9. Database Security

- Use parameterized queries or safe ORM mechanisms.
- Follow the principle of least privilege for database accounts.
- Never hardcode database credentials in application code.
- Avoid exposing sensitive database information in logs or error responses.
- Protect sensitive data using appropriate encryption or hashing mechanisms.
- Validate access permissions before retrieving or modifying protected records.
- Avoid exposing internal database structure unnecessarily.

## 10. Performance and Scalability

- Consider expected data volume and query frequency when designing schemas.
- Avoid loading unnecessarily large datasets into application memory.
- Use batch processing for large-scale data operations when appropriate.
- Consider connection management and database resource usage.
- Monitor and investigate slow queries when performance issues arise.
- Prefer measurable improvements over speculative optimization.

## 11. Database Documentation

Document important database decisions when appropriate:

- Entity relationships.
- Important constraints and indexes.
- Complex query behavior.
- Data migration requirements.
- Data retention policies.
- Special database configuration requirements.

Keep database documentation consistent with the actual schema.

## Final Guideline

Database changes must prioritize data integrity and operational safety.

Understand the existing schema, data, and business requirements before making changes.

Prefer safe, incremental, and verifiable modifications over destructive or unnecessarily complex operations.