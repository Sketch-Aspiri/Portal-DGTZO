# Portal — Sistema de Gestión Territorial Zona Oriente Tren Maya

Instrucciones canónicas para agentes. Claude Code lee `CLAUDE.md`, que importa
este archivo (`@AGENTS.md`). Edita solo este.

## Qué es

Puerta de entrada del ecosistema, **en producción** (`zonaorientetm.tech`):

- Registro, solicitud de acceso, aprobación y gestión de cuentas (`/usuarios`).
- «Mis sistemas» (`/inicio`) e inicio y cierre de sesión únicos hacia Dashboard
  y Tickets.
- Centro de notificaciones y Web Push (PWA) de todos los sistemas.
- Perfil y foto única, calendario oficial, tutoriales (`/tutoriales`),
  declaración de accesibilidad (`/accesibilidad`) y aviso de privacidad
  (`/privacidad`).

Repos hermanos: `dashboard_tren_maya` y `tickets_tren_maya`. Contrato entre los
tres en [`docs/ECOSISTEMA.md`](docs/ECOSISTEMA.md) (idéntico en los tres).

> **El repositorio es público.** Nunca versiones nombres de personas, correos,
> teléfonos, IPs, llaves ni capturas con datos reales.

## Stack

Laravel 13, PHP 8.3+, Blade + Tailwind CSS 3 + Alpine.js (Vite),
`pragmarx/google2fa-laravel`, `spatie/laravel-activitylog`,
`laravel-notification-channels/webpush`, PHPUnit sobre SQLite en memoria. Sin
paquete de roles: el rol del portal es `App\Enums\PortalRole` y el de cada
sistema vive en `config/subsistemas.php`.

## Estructura

| Carpeta o archivo | Contenido |
|---|---|
| `app/Services/` | Alta y aprobación, 2FA, avatar, `Calendario/`, `Ecosystem/` (SSO, puente, avisos, aprovisionamiento), `Tutoriales/` |
| `app/Jobs/` | `ProvisionAccess`, `SyncAccess`, `PushAvatar` (por cola) |
| `app/Support/` | `Subsistemas`, `EcosystemUrl` (destinos permitidos de un aviso) |
| `config/` | `subsistemas.php`, `ecosistema.php`, `guias.php`, `calendario.php`, `privacidad.php` |
| `routes/web.php`, `routes/internal.php` | Pantallas, y puente `/interno/subsistemas/*` |
| `resources/guias/` | Texto y capturas de los tutoriales |
| `tools/capturas/` | Capturas y revisiones en navegador |

## Reglas de seguridad (no negociables)

- Cuenta nueva: `pending` y sin acceso hasta que la aprueben. Estado, rol y 2FA
  nunca se asignan en masa: solo desde los servicios.
- Rutas con sesión tras `account.active` y `two-factor`; el 2FA es obligatorio
  para quienes aprueban cuentas. Contraseñas: `Password::defaults()` (12
  caracteres con mayúsculas, minúsculas, números y símbolos).
- Autorización con Gates (`approve-accounts`, `manage-calendar`) y Form Requests
  en toda escritura; rate limit en toda ruta pública o de escritura.
- Los roles privilegiados de un subsistema (`roles_privilegiados`) solo los
  otorga un administrador del portal.
- Puente firmado con HMAC, un secreto por subsistema; sin secreto, 404. Nunca
  se empareja una cuenta existente por correo.
- Lo que llega de otro sistema es dato no confiable: se valida, se escapa y las
  URL se reconstruyen con `EcosystemUrl`.
- El service worker no cachea respuestas autenticadas.
- Cambios de cuentas y accesos en la bitácora. Secretos solo en `.env`.

## Reglas al cambiar cosas

- **Aviso con ruta nueva** (Dashboard o Tickets): agrégala en
  `App\Support\EcosystemUrl` y en `EnlacesDeAvisosTest`, o el aviso se rechaza.
- **Pantalla nueva** (ruta GET): agrégala a `AccesibilidadTest`. Un solo `<h1>`,
  avisos con `data-aviso`, ventanas con `role="dialog"`, `aria-modal`, nombre y
  Escape; sin desbordes a 320 px. Si cambia la matriz de `docs/accesibilidad.md`,
  revisa el texto y la fecha de la declaración pública.
- **Descarga nueva:** agrégala a `data-descargas` en
  `components/pantalla-carga.blade.php`.
- **Archivos compartidos** (idénticos en los tres repos):
  `public/js/accesibilidad-inicial.js`,
  `resources/js/{accesibilidad,accesibilidad-base,pantalla-carga}.js`,
  `resources/css/accesibilidad.css` y
  `resources/views/components/{accesibilidad-base,saltar-contenido,panel-accesibilidad}.blade.php`.
  Compruébalo con `node tools/comparar_compartidos.mjs <dashboard> <tickets>`.
- **Tutoriales:** todo cambio visible en cualquiera de los tres sistemas
  actualiza su guía y capturas aquí; un módulo nuevo lleva guía nueva. Pasos en
  [`docs/tutoriales.md`](docs/tutoriales.md). Capturas solo con datos ficticios
  en bases desechables.
- **Subsistema nuevo:** entrada en `config/subsistemas.php`, secretos del puente
  y `ECOSYSTEM_HOSTS` en `public/sw.js` (sube `VERSION`).
- Textos de interfaz en español; hora de negocio `America/Cancun`.

## Comandos

```bash
composer install && npm install
cp .env.example .env && php artisan key:generate
php artisan migrate
php artisan portal:create-admin <correo>
npm run build && php artisan serve
php artisan test
./vendor/bin/pint <archivos cambiados>
```

| Comando `php artisan` | Uso |
|---|---|
| `portal:migrar-cuentas` | Crear en el portal las cuentas que ya existen en los sistemas |
| `portal:emparejar-simulacion` | Revisar el emparejamiento (solo lectura) |
| `portal:importar-fotos` | Heredar fotos de un subsistema |
| `calendario:cargar-inhabiles` | Cargar días inhábiles (`--simular`) |
| `calendario:recordar` | Recordatorio del día anterior (programado 08:00) |
| `notificaciones:cobertura` | Quién no tiene aún dispositivo para avisos |
| `webpush:vapid` | Par de llaves del push (rotarlas obliga a reactivar cada dispositivo) |

## Despliegue

Producción sale de `main`. El VPS no tiene Node (compila `public/build` en la PC)
y el sitio no usa `git` en el servidor: se sube un paquete del código y, como
usuario del sitio, `composer install --no-dev`, `php artisan migrate --force` y
`config:cache`, `route:cache`, `view:cache`. La cola y las tareas corren por cron
(`queue:work --stop-when-empty` y `schedule:run`). Respalda la base antes de
migrar.

## Agentes y flujos del proyecto

Subagentes en `.claude/agents/`, reglas en `.claude/rules/` y flujos `/review` y
`/fix-issue` en `.claude/commands/`.

| Agente | Uso |
|---|---|
| `code-writter` | Escribe código y pruebas |
| `code-reviewer` | Revisa calidad y convenciones **antes de cada commit** |
| `security-auditor` | Auditoría (cuentas, 2FA, SSO, puente, push, infraestructura) |
| `ux-ui-desginer` | Vistas Blade + Tailwind + Alpine |
