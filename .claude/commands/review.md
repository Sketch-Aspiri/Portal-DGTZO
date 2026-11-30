---
description: Review code just written or modified in the Portal (code-reviewer + security-auditor when sensitive).
argument-hint: [optional: file path or feature name — empty = current uncommitted changes]
---

# Review

Target: $ARGUMENTS

1. Scope: the named path, or `git status` / `git diff`. Read the full files.
2. Launch `code-reviewer`.
3. If it touches accounts, 2FA, SSO, bridge, push, uploads or server
   configuration, also launch `security-auditor`; otherwise say it was skipped.
4. Merge findings by severity: `[SEVERITY] file:line — issue — fix`.
5. Verdict: Approve / Warning / Block. Ask before going past CRITICAL or HIGH.

Do not commit unless the user asks.
