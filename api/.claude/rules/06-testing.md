# Testing Guidelines

## 1. General Testing Principles

- Write tests to verify application behavior and business requirements.
- Prioritize correctness, reliability, and maintainability.
- Choose testing strategies based on feature complexity and risk.
- Follow the project's existing testing framework and conventions.
- Prefer automated tests for repeatable and critical functionality.
- Avoid writing tests that merely duplicate implementation details.
- Do not modify application behavior solely to make tests pass.
- Do not remove or weaken existing tests to hide failures.

## 2. Understand Existing Tests

Before adding or modifying tests:

- Inspect the existing test structure and naming conventions.
- Identify the testing framework and available test utilities.
- Review related tests for similar functionality.
- Understand existing test database and environment configuration.
- Reuse established test helpers, factories, and fixtures when appropriate.

Do not introduce another testing framework or testing architecture without a clear reason.

## 3. Types of Testing

Choose the appropriate testing level based on the functionality being implemented.

### Unit Testing

Use unit tests to verify isolated functions, methods, or business logic.

- Test expected behavior and important edge cases.
- Keep tests independent whenever possible.
- Mock external dependencies when isolation is necessary.
- Avoid testing framework internals or trivial implementation details.

### Integration Testing

Use integration tests to verify interactions between components or external dependencies.

Examples include:

- Database operations.
- Service interactions.
- External API integrations.
- Authentication and authorization integrations.
- Event handling and background processing.

### Feature and Functional Testing

Use feature or functional tests to verify complete application behaviors.

Examples include:

- API request and response behavior.
- Request validation.
- Authentication and authorization.
- Business workflows.
- Error handling.
- Data persistence.

### End-to-End Testing

Use end-to-end tests when verifying complete user workflows across multiple application layers is valuable.

Do not introduce end-to-end testing infrastructure unless the project requires it.

## 4. Test Coverage and Prioritization

Prioritize testing for:

- Critical business logic.
- Authentication and authorization.
- Data creation, modification, and deletion.
- Financial or sensitive operations.
- Complex calculations and state transitions.
- API contracts and validation rules.
- Error handling and boundary conditions.

Aim for meaningful coverage rather than pursuing a specific coverage percentage without considering project requirements.

Do not assume that high code coverage guarantees correct application behavior.

## 5. Test Cases and Edge Cases

Tests should cover relevant scenarios, including:

- Normal successful operations.
- Invalid input.
- Missing required fields.
- Boundary values.
- Empty or null values.
- Unauthorized requests.
- Forbidden operations.
- Missing resources.
- Duplicate or conflicting data.
- External service failures.
- Database transaction failures when applicable.

Avoid creating redundant test cases that do not provide additional verification value.

## 6. Test Data and Database Isolation

- Use dedicated test databases or isolated test environments.
- Never run tests against production databases.
- Use factories, fixtures, or test data builders when appropriate.
- Keep test data predictable and reproducible.
- Prevent tests from depending on execution order.
- Clean up test data when necessary.
- Use database transactions or framework-supported isolation mechanisms where appropriate.

Do not use real production credentials or sensitive production data in tests.

## 7. Mocking and External Dependencies

- Mock external services when testing isolated business logic.
- Use realistic test responses for external API integrations.
- Avoid excessive mocking that hides integration problems.
- Test important integration behavior against controlled dependencies when appropriate.
- Do not make unnecessary real network requests during automated tests.
- Ensure mocked behavior accurately represents the dependency contract.

Do not mock the functionality that the test is specifically intended to verify.

## 8. Test Naming and Organization

- Follow the project's existing test naming conventions.
- Organize tests according to the project's testing structure.
- Use descriptive test names that explain the expected behavior.
- Keep test setup understandable and maintainable.
- Avoid excessive shared setup that makes individual tests difficult to understand.

## 9. Running Tests and Verifying Changes

After implementing or modifying functionality:

1. Identify relevant existing tests.
2. Add or update tests when appropriate.
3. Run the most relevant tests first.
4. Run broader test suites when the change may affect other functionality.
5. Review failures and determine their actual causes.
6. Fix implementation or test issues based on verified requirements.
7. Report test results accurately.

Do not claim that tests passed if they were not executed successfully.

If tests cannot be executed, explain the reason and identify what remains unverified.

## 10. Regression Testing

- Review whether changes affect existing functionality.
- Update tests when expected behavior changes.
- Preserve backward compatibility where required.
- Add regression tests for previously discovered defects when appropriate.
- Verify related functionality after modifying shared components.

Do not modify unrelated tests or application code without a clear reason.

## 11. Test Environment and Safety

- Verify the target environment before running commands that modify data.
- Do not run destructive database operations without explicit approval.
- Do not execute tests against production services.
- Avoid exposing secrets or sensitive information in test output.
- Keep test configuration separate from production configuration.

## 12. Test Result Reporting

When reporting completed work, include:

- Tests added or modified.
- Test commands executed.
- Pass, fail, or skipped results.
- Relevant failures and their causes.
- Known limitations or unverified scenarios.

Distinguish between successful test execution and functionality that has only been reviewed manually.

## Final Guideline

Tests should provide meaningful confidence that the application behaves as expected.

Prioritize critical behavior, realistic scenarios, and regression prevention. Keep tests maintainable and consistent with the project's existing testing architecture.