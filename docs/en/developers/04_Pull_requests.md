# Working with pull requests

So you want to propose a patch to the community? It’s time to open a [pull request](https://github.com/FreshRSS/FreshRSS/pulls)!

When you open a PR, your message will be prefilled with a message based on [a template](https://github.com/FreshRSS/FreshRSS/blob/edge/docs/pull_request_template.md). It contains a checklist to make sure you didn’t forget anything. It is very important to verify you did everything mentioned so documentation is up-to-date, the commit history stays clear and the code is always stable.

The rest of this document explains specific points.

## How to sync your PR with the `edge` branch

It is always welcome to update your PR when there are merge conflicts.
Otherwise, it is ok to do it occasionally but not too often as it creates noise (maintainers can update PRs as often as they deem necessary).

You can use GitHub’s *Update branch* button or a manual `git merge edge` equivalent.

Please avoid force-push (including rebasing and other forms of history rewriting) because it breaks many things: comments, reviews, permalinks, changes since last review, local branches, etc.

During merging, we use *squash and merge* so there will be a single commit per PR, keeping credits.

## How to write a Git commit message

It’s important to have proper commit messages in order to facilitate later debugging, so please read the following advice. Commit messages should explain the choices made in the past (the “why?”)

The first line should start with a verb (e.g., “Add”) and explain the objective of the commit in few words. It’s usually less than 50 characters so it remains concise. You can consider this line the subject of your commit. Think of it as the second part of a sentence that starts with the words “This commit will.”

* This commit will *add feature X*

Then, insert a blank line, and start to write the body. It’s usually wrapped at 72 characters, but you are pretty free in the tone of the message. The body is the place where you can clarify the context of your patch. For instance, you can explain what you were doing when you identified a bug, or the problem you had before your patch. Providing this information helps other developers understand why a specific choice was made, especially when a patch introduces a bug that is identified months later.

You also can add references (e.g., the URL to the initial ticket in the bug tracker, or a reference to some forum explaining a point).

You can find more information about commit messages [in this blog post](https://chris.beams.io/git-commit).

## How to write tests

FreshRSS has few tests for now, but we’re working on it. We added this point to the checklist to help us to write more tests, and we would really appreciate it if you wrote a test that ensures your patch is working.

We use [PHPUnit](https://phpunit.de/) ([documentation](https://docs.phpunit.de/en/13.3/)).

You’ll find more information on how to run tests [in this document](03_Running_tests.md).

Feel free to ask us for assistance. Not everything will be easy to test, so don’t spend too much time on this.

## Why you should write documentation

A friendly project should have correct and complete documentation, so newcomers don’t have to ask too many questions, and users can find answers to their problems. The documentation should not be written “later” or chances are it’ll never be.

Our documentation can still be improved quite a bit, so you’re very welcome if you want to help.
