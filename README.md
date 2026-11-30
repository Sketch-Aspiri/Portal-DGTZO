# Portal — Sistema de Gestión Territorial Zona Oriente Tren Maya

Puerta de entrada del ecosistema: cuentas, inicio de sesión único, «Mis
sistemas», notificaciones, calendario oficial y tutoriales del Portal, Dashboard
y Tickets.

## Documentación

| Tema | Archivo |
|---|---|
| Estructura, reglas y comandos (guía principal) | [`AGENTS.md`](AGENTS.md) |
| Integración entre los tres sistemas | [`docs/ECOSISTEMA.md`](docs/ECOSISTEMA.md) |
| Tutoriales y capturas | [`docs/tutoriales.md`](docs/tutoriales.md) |
| Accesibilidad | [`docs/accesibilidad.md`](docs/accesibilidad.md) |

## Arranque local

Requiere PHP 8.3+, Composer y Node.

```bash
composer install && npm install
cp .env.example .env && php artisan key:generate
php artisan migrate
php artisan portal:create-admin <correo>
npm run build && php artisan serve
php artisan test
```

> Repositorio público: no subas datos personales, archivos reales ni secretos.
