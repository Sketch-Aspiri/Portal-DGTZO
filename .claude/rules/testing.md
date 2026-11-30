---
paths:
  - "tests/**/*.php"
  - "phpunit.xml"
---

# Testing — Portal

- PHPUnit (`php artisan test`) on in-memory SQLite; `RefreshDatabase`.
- Fake subsystems (`tests/Concerns/FakesSubsystems.php`, `Http::fake`): no real
  network calls, no real secrets or personal data.
- Cover per feature: guest, pending, active and approver accounts; 2FA; validation;
  rate limits on sensitive routes; audit log; happy path.
- Bridge and SSO: bad signature, reused nonce, expired code, missing secret.
- Keep green: `AccesibilidadTest` (every screen), `EnlacesDeAvisosTest` (every
  notice link) and `TutorialesCoherenciaTest` (guides and images).
- Browser checks live in `tools/capturas` (see `docs/accesibilidad.md`); only
  disposable databases with fictitious data.
