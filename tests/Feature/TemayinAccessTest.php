<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use App\Models\UsuarioSubsistema;
use App\Services\TwoFactorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\Concerns\FakesSubsystems;
use Tests\TestCase;

/** Temayin IA como subsistema: recibe el rol del portal y los accesos de la persona para filtrar los manuales. */
class TemayinAccessTest extends TestCase
{
    use FakesSubsystems, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->fakeSubsystems();

        config([
            'subsistemas.temayin' => [
                'nombre' => 'Temayin IA', 'descripcion' => 'Asistente', 'url' => 'https://temayin.test',
                'roles' => ['usuario' => 'Usuario', 'administrador' => 'Administrador'],
                'roles_privilegiados' => ['administrador'],
            ],
            'ecosistema.urls.temayin' => 'https://temayin.test',
            'ecosistema.puente.secretos.temayin' => 'secreto-portal-a-temayin-de-prueba-0123456789abcdef',
        ]);

        Http::fake([
            'https://temayin.test/interno/portal/catalogo' => Http::response([
                'sistema' => 'temayin',
                'roles' => [['clave' => 'usuario', 'nombre' => 'Usuario'], ['clave' => 'administrador', 'nombre' => 'Administrador']],
                'estaciones' => [],
            ]),
            'https://temayin.test/interno/portal/cuentas' => Http::response(['estado' => 'creada', 'user_id' => 1]),
            'https://temayin.test/interno/portal/cuentas/*' => Http::response(['estado' => 'actualizada', 'user_id' => 1]),
            'https://tickets.test/interno/portal/catalogo' => Http::response($this->ticketsCatalog()),
            'https://tickets.test/interno/portal/cuentas' => Http::response(['estado' => 'creada', 'user_id' => 1]),
            'https://tickets.test/interno/portal/cuentas/*' => Http::response(['estado' => 'actualizada', 'user_id' => 1]),
        ]);
    }

    private function conAdmin(): array
    {
        $admin = User::factory()->administrador()->create();

        return [$admin, User::factory()->active()->create(['email' => uniqid('ana').'@ejemplo.test'])];
    }

    private function http(User $admin)
    {
        return $this->actingAs($admin)->withSession([TwoFactorService::SESSION_KEY => $admin->id]);
    }

    public function test_el_alta_lleva_el_rol_del_portal_y_los_accesos_a_otros_sistemas(): void
    {
        [$admin, $target] = $this->conAdmin();

        $this->http($admin)->post("/usuarios/{$target->id}/accesos", ['accesos' => [
            'tickets' => ['activo' => 1, 'rol' => 'empleado', 'team_ids' => [1]],
            'temayin' => ['activo' => 1, 'rol' => 'usuario'],
        ]])->assertRedirect();

        Http::assertSent(fn (Request $q): bool => str_contains($q->url(), 'temayin.test/interno/portal/cuentas')
            && $q->method() === 'POST' && $q['role'] === 'usuario'
            && $q['portal_role'] === 'usuario' && $q['accesos'] === ['tickets' => 'empleado']);
    }

    public function test_un_cambio_en_otro_sistema_actualiza_a_temayin(): void
    {
        [$admin, $target] = $this->conAdmin();
        $this->http($admin)->post("/usuarios/{$target->id}/accesos", ['accesos' => ['temayin' => ['activo' => 1, 'rol' => 'usuario']]])->assertRedirect();
        $this->assertNotNull(UsuarioSubsistema::where('subsistema', 'temayin')->firstOrFail()->aprovisionado_at);

        // Le dan acceso a Tickets despues: Temayin debe enterarse para mostrarle su manual.
        $this->http($admin)->post("/usuarios/{$target->id}/accesos", ['accesos' => ['tickets' => ['activo' => 1, 'rol' => 'empleado', 'team_ids' => [1]]]])->assertRedirect();

        Http::assertSent(fn (Request $q): bool => str_contains($q->url(), "temayin.test/interno/portal/cuentas/{$target->portal_user_id}")
            && $q->method() === 'PUT' && $q['accesos'] === ['tickets' => 'empleado'] && $q['portal_role'] === 'usuario');

        // Y al quitarlo, deja de aparecer.
        $this->http($admin)->delete("/usuarios/{$target->id}/accesos/tickets");
        Http::assertSent(fn (Request $q): bool => str_contains($q->url(), 'temayin.test/interno/portal/cuentas/')
            && $q->method() === 'PUT' && $q->hasHeader('X-Puente-Sistema') && ($q['accesos'] ?? null) === []);
    }

    public function test_sin_acceso_a_temayin_no_se_le_envia_nada(): void
    {
        [$admin, $target] = $this->conAdmin();
        $this->http($admin)->post("/usuarios/{$target->id}/accesos", ['accesos' => ['tickets' => ['activo' => 1, 'rol' => 'empleado', 'team_ids' => [1]]]])->assertRedirect();

        Http::assertNotSent(fn (Request $q): bool => str_contains($q->url(), 'temayin.test/interno/portal/cuentas'));
    }

    public function test_las_tarjetas_salen_en_el_orden_del_catalogo_aunque_los_accesos_se_den_en_otro(): void
    {
        $persona = User::factory()->active()->create();
        foreach (['temayin' => 'usuario', 'tickets' => 'empleado', 'dashboard' => 'empleado'] as $sistema => $rol) {
            $persona->todosLosAccesos()->create(['subsistema' => $sistema, 'rol' => $rol, 'contexto' => []]);
        }

        $claves = array_keys($persona->fresh()->subsistemasAccesibles());

        $this->assertSame(['dashboard', 'tickets', 'temayin'], $claves);
    }
}
