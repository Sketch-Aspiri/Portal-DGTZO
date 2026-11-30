---
paths:
  - "**/*.php"
  - "**/*.blade.php"
  - "resources/js/**/*.js"
---

# Code style — Portal

- PSR-12 with Pint on changed files; `declare(strict_types=1)` in new classes.
- Thin controllers; logic in `app/Services`; validation in Form Requests;
  authorization with Gates/Policies.
- Explicit `$fillable`; secrets and 2FA fields in `$hidden`; no raw SQL with
  interpolated input.
- Remote calls to subsystems go through `App\Services\Ecosystem`, with
  timeouts, no redirects, and queued when the user need not wait.
- Blade `{{ }}` only for user or external data; reusable markup in components.
- Code identifiers in English where the surrounding file does so; interface text
  in Spanish through `lang/`; business time `America/Cancun`.
- No `dd()`/`dump()`, empty `catch` or secrets in code.
