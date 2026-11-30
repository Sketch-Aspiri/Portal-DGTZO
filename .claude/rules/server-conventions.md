---
paths:
  - "**/.env.example"
  - "public/sw.js"
  - "docs/**/*.md"
---

# Server conventions — Portal

- Public HTTPS only; MySQL on `127.0.0.1`; SSH by key.
- Separate system user, database and `.env`. `APP_DEBUG=false` in production.
- Production comes from `main`; never edit code on the server. No Node there:
  build `public/build` on the PC. Run commands as the site user, never root.
- Back up the database before `migrate --force`; confirm the target host.
- Read configuration with `config()`, never `env()` outside `config/`.
- Every new key goes to `.env.example` with an empty or fake value. Never print
  secrets; an exposed secret is rotated.
- Queue and scheduler run from cron; check both after deploying.
- Changing domains means updating `config/ecosistema.php`, `ECOSYSTEM_HOSTS` in
  `public/sw.js` and its `VERSION`.
