---
description: Diagnose and fix a bug in the Portal with TDD (code-writter → code-reviewer → security-auditor when applicable).
argument-hint: [bug description, error message, or reproduction steps]
---

# Fix Issue

Issue report: $ARGUMENTS

1. If the steps, screen or error are unclear, ask. Check `storage/logs/laravel.log`.
2. Trace route → middleware → request → controller → service → view, including
   the other system if the bridge is involved.
3. Write a test that fails for this reason.
4. Apply the minimal fix (`code-writter`, or directly if trivial).
5. Run the test, then `php artisan test` and Pint on changed files.
6. `code-reviewer` always; `security-auditor` for sensitive areas.
7. Report root cause, files, tests and findings. Commit only if the user asks.
