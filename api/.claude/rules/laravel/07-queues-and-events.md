---
paths:
  - "app/Jobs/**/*.php"
  - "app/Events/**/*.php"
  - "app/Listeners/**/*.php"
  - "app/Notifications/**/*.php"
  - "app/Mail/**/*.php"
  - "config/queue.php"
---

# Laravel Queues and Events Rules

## 1. General Principles

- Use Laravel's built-in Queue and Event systems when they satisfy the project requirements.
- Follow the project's existing queue drivers, infrastructure, and event architecture.
- Do not introduce unnecessary asynchronous processing or event-driven abstractions.
- Use synchronous execution when the operation is simple, fast, and does not benefit from background processing.
- Consider asynchronous processing for operations that are time-consuming, resource-intensive, or do not need to complete before the HTTP response is returned.
- Check the installed Laravel version and configured queue driver before implementing queue-related features.
- Do not assume that every project uses Redis, a database queue, or a dedicated queue worker.

## 2. Queue Jobs

- Use Job classes for tasks that should be executed asynchronously or independently of the current request.
- Keep each Job focused on a clear unit of work.
- Use descriptive Job names that communicate the operation, such as:
  - `SendNotificationJob`
  - `GenerateReportJob`
  - `ProcessUploadedFileJob`
- Keep HTTP-specific responsibilities out of Job classes.
- Do not pass entire Request objects, Controllers, or unnecessary Eloquent object graphs into Jobs.
- Prefer passing stable identifiers and retrieving the required data when the Job executes.
- Pass only the data required to complete the task.
- Ensure Job dependencies are resolved through Laravel's service container where appropriate.
- Avoid placing unrelated business workflows into a single large Job.

## 3. Queue Configuration and Execution

- Review `config/queue.php` and the project's environment configuration before changing queue behavior.
- Use the configured queue connection unless a requirement justifies another connection.
- Assign queues when different workloads need separate processing priorities or worker configurations.
- Understand the difference between synchronous and asynchronous queue drivers.
- Do not assume that dispatching a Job means it will execute immediately.
- Ensure production environments have the required queue workers or managed queue infrastructure.
- Do not change production queue drivers or worker settings without understanding the operational impact.
- Keep queue connection credentials and infrastructure settings outside source code.

## 4. Job Reliability and Retry Behavior

- Define appropriate retry behavior for Jobs that may fail temporarily.
- Use Laravel's supported Job properties or methods where appropriate:
  - `$tries`
  - `$backoff`
  - `$timeout`
  - `retryUntil()`
  - `failed()`
- Choose retry limits and delays according to the operation and external service behavior.
- Avoid unlimited retries or excessively aggressive retry intervals.
- Handle permanent failures differently from temporary failures.
- Use `failed()` or appropriate failure handling mechanisms when cleanup or failure reporting is required.
- Understand how queue worker timeout, Job timeout, and retry configuration interact.
- Ensure failed Jobs can be investigated and safely retried when appropriate.
- Do not silently swallow exceptions that should cause a Job to fail.

## 5. Idempotency and Duplicate Processing

- Assume that a Job may execute more than once.
- Design important Jobs to be idempotent whenever possible.
- Prevent duplicate payments, notifications, records, or external side effects when retries occur.
- Use appropriate mechanisms such as:
  - Unique Job constraints.
  - Database constraints.
  - Idempotency keys.
  - Transactional status changes.
  - Distributed locks when justified.
- Do not assume that queue-level uniqueness alone guarantees business-level idempotency.
- Ensure duplicate Job dispatches do not cause inconsistent business data.
- Consider concurrent execution when multiple workers process related tasks.

## 6. Database Transactions and Queue Dispatching

- Consider the relationship between database transactions and queued Jobs.
- Avoid dispatching a Job that depends on uncommitted database changes.
- Use Laravel's supported after-commit dispatch behavior when the Job must only run after the transaction commits.
- Review queue connection settings and Job dispatch options before relying on transaction behavior.
- Do not assume that a Job can access database records before the transaction becomes visible.
- Ensure failed transactions do not leave Jobs processing incomplete or inconsistent data.
- Use an appropriate transactional or outbox design only when the business requirements justify the additional complexity.

## 7. Events and Listeners

- Use Events to represent meaningful application occurrences when multiple parts of the application need to react to them.
- Use Listeners to handle reactions to those occurrences.
- Keep Events focused on describing what happened rather than implementing business workflows.
- Keep Listeners focused on a specific reaction.
- Use descriptive names, such as:
  - `OrderCreated`
  - `UserRegistered`
  - `PaymentCompleted`
- Avoid creating Events and Listeners for every simple method call.
- Do not use Events merely to hide direct dependencies or make straightforward workflows harder to follow.
- Prefer direct method calls or Service coordination when the operation has a clear sequential business flow.
- Use queued Listeners when their work can safely run asynchronously.

## 8. Event Data and Side Effects

- Pass only the data required by Event consumers.
- Avoid exposing sensitive information in Event payloads.
- Consider whether Events should carry model identifiers or model instances based on the project's requirements.
- Understand how queued model serialization and model restoration behave.
- Ensure Listeners do not assume that the original model state remains unchanged when they execute.
- Handle missing or deleted records safely.
- Consider whether Event dispatching should occur before or after a database transaction commits.
- Avoid performing irreversible external side effects before the relevant database operation is committed.

## 9. External Services and Integrations

- Use Jobs for external operations that are slow or can be retried independently, such as:
  - Sending emails.
  - Sending notifications.
  - Calling third-party APIs.
  - Generating large reports.
  - Processing uploaded files.
- Apply appropriate connection and response timeouts to external requests.
- Handle rate limits, temporary service failures, and network errors.
- Avoid retrying permanent errors indefinitely.
- Ensure retries do not duplicate external operations.
- Keep external service integration logic in appropriate service or integration classes rather than embedding large implementations in Jobs or Listeners.
- Do not assume that a successful Job dispatch means the external operation has succeeded.

## 10. Queue Monitoring and Operations

- Follow the project's existing queue monitoring and failure management approach.
- Use Laravel's supported mechanisms for inspecting failed Jobs and managing workers.
- Consider Laravel Horizon when the project uses Redis queues and requires its monitoring capabilities.
- Do not introduce Horizon or additional monitoring infrastructure without a clear operational requirement.
- Ensure production workers are configured with appropriate:
  - Process counts.
  - Memory limits.
  - Timeouts.
  - Retry behavior.
  - Queue priorities.
- Understand that long-running workers may retain application state between Jobs.
- Restart workers appropriately after deployments when required by the deployment process.
- Do not assume that deploying new code automatically updates already-running workers.

## 11. Testing Requirements

Test queue and event behavior where applicable.

Include relevant cases for:

- Job dispatching.
- Event dispatching.
- Listener execution.
- Queued Listener behavior.
- Successful Job execution.
- Failed Job handling.
- Retry behavior.
- Duplicate Job execution.
- Transaction commit and rollback behavior.
- External service failure handling.
- Missing or deleted model records.

Use Laravel's testing utilities, such as:

- `Queue::fake()`
- `Bus::fake()`
- `Event::fake()`
- `Notification::fake()`
- `Mail::fake()`

Choose the appropriate fake based on the behavior being tested. Do not use a fake when the test must verify actual Job execution or integration behavior.

## Final Guideline

Use Queue and Event mechanisms to improve responsiveness, reliability, and separation of concerns when the application genuinely benefits from them.

Design asynchronous operations for retries, duplicate execution, and failure recovery. Keep business workflows understandable, preserve database consistency, and follow the project's existing infrastructure and operational conventions.