---
name: freshrss-git
description: FreshRSS version control, git workflow, branching strategy (edge/latest), diff/compare, PR changes.
allowed-tools: Bash(git:*) Read Grep
---

# FreshRSS working with version control (git)

FreshRSS uses a rolling-release approach with a main branch called `:edge`.
This is the branch to target for most pull requests.

Releases are tracked in a branch called `:latest`.
Bug fixes and security fixes are not backported to older releases.

## Check changes made in the current branch

Also useful to locally check the state of a pull-request (PR).

```sh
git diff edge...HEAD
```

## Before commiting

```sh
make fix-all
make test-all
```

## Keeping a pull request in sync with `edge`

Merge the `edge` branch into a pull-request branch to resolve merge conflicts.
Avoid force-push and other forms of rewriting the history of a pull-request branch, as it breaks comments, reviews, permalinks and local checkouts.

See [Working with pull requests](../../../docs/en/developers/04_Pull_requests.md#how-to-sync-your-pr-with-the-edge-branch).
