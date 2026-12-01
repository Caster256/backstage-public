# Git Workflow Guidelines

## 1. General Principles

- Follow the project's existing Git workflow and conventions.
- Keep changes focused and related to the requested task.
- Preserve existing user changes and uncommitted work.
- Avoid modifying unrelated files.
- Review changes before considering a task complete.
- Do not assume that all changes in the working directory were created by the current task.

## 2. Inspect Git Status Before Making Changes

Before modifying project files:

- Check the current Git branch.
- Inspect the working tree status.
- Review existing staged and unstaged changes.
- Identify untracked files.
- Check recent commits when historical context is relevant.

Treat existing changes as user-owned unless their origin is clear.

Do not overwrite, discard, or modify unrelated existing changes.

## 3. Branch Management

- Follow the project's established branching strategy.
- Prefer working on an appropriate feature or task branch when required by the project.
- Do not switch branches without understanding the impact on the current working tree.
- Avoid creating unnecessary branches.
- Do not merge branches without a clear task requirement.

Obtain user approval before changing the branch strategy or performing significant branch operations.

## 4. Commit Guidelines

- Use clear and descriptive commit messages.
- Keep commits focused on logically related changes.
- Follow existing commit message conventions.
- Avoid including unrelated modifications in the same commit.
- Review staged changes before committing.

### Commit Approval

Do not create commits automatically unless the user explicitly requests a commit or has established an applicable autonomous commit workflow.

Before committing:

1. Review the staged changes.
2. Verify that unrelated user changes are excluded.
3. Confirm that the commit message accurately describes the changes.
4. Ensure relevant checks have been performed.

Never amend, rewrite, or replace existing commits without explicit user approval.

## 5. Push and Remote Operations

- Do not push changes automatically unless explicitly requested.
- Verify the target remote and branch before pushing.
- Avoid force pushing.
- Never use destructive remote operations without explicit approval.
- Do not change remote repository configuration without a clear requirement and user approval.

Treat remote operations as higher-risk actions than local inspection or modification.

## 6. Safe File Modification

- Inspect files before modifying them.
- Preserve unrelated code and formatting.
- Avoid broad replacements that may affect unintended files.
- Review diffs after modifications.
- Do not delete files unless their removal is required by the task.
- Do not overwrite untracked files without understanding their purpose.

Use the smallest reasonable change that satisfies the requested requirement.

## 7. Destructive Git Operations

Obtain explicit user approval before performing operations that may discard, overwrite, or rewrite existing work.

Examples include:

- `git reset --hard`
- `git clean -f`
- `git checkout -- <file>`
- `git restore` when it discards existing changes
- `git stash pop` when conflicts or overwrites may occur
- `git rebase` when rewriting shared or existing history
- `git commit --amend`
- Force push operations

Do not use destructive Git commands as a routine troubleshooting method.

## 8. Reviewing Changes

After implementing a task:

- Review `git diff`.
- Review staged and unstaged changes.
- Check for unintended file modifications.
- Check for accidental secrets or sensitive information.
- Verify that generated files and temporary artifacts are handled appropriately.
- Confirm that changes are consistent with the requested scope.

Do not assume that a successful command means the resulting changes are correct.

## 9. .gitignore and Repository Hygiene

- Keep generated files, temporary files, local environment files, and sensitive configuration out of version control when appropriate.
- Follow the project's existing `.gitignore` conventions.
- Do not ignore source files or required project assets without a clear reason.
- Do not remove existing ignore rules without understanding their purpose.
- Never commit secrets or local credentials.

## 10. Conflict Handling

When merge or rebase conflicts occur:

1. Identify the conflicting files.
2. Understand the competing changes.
3. Preserve the intended behavior of both sides when possible.
4. Avoid blindly accepting one side.
5. Explain unresolved conflicts and request user guidance when necessary.

Do not discard conflict-related changes without approval.

## 11. Git Hooks and Automation

- Respect existing Git hooks and repository automation.
- Do not bypass hooks merely to force an operation to succeed.
- Understand the purpose of failing hooks before making changes.
- Do not modify CI/CD or repository automation configuration without a clear requirement.
- Verify the impact of changes to automated workflows.

## 12. Change Reporting

When completing a task, report:

- Current branch when relevant.
- Files changed.
- Summary of modifications.
- Relevant checks performed.
- Whether changes are staged or unstaged.
- Whether a commit or push was performed.
- Any remaining issues or conflicts.

Never claim that changes were committed or pushed unless the operations actually succeeded.

## Final Guideline

Git is a safeguard for project history and collaborative development.

Preserve existing work, review changes carefully, and require explicit approval for operations that may discard work, rewrite history, or modify remote repositories.