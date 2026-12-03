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

/** Oficios como subsistema: el rol Estación exige una estación del catálogo vivo; los demás roles no. */
class OficiosAccessTest extends TestCase
{
    use FakesSubsystems, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->fakeSubsystems();

        config([
            'subsistemas.oficios' => [
                'nombre' => 'Oficios', 'descripcion' => 'Oficios', 'url' => 'https://oficios.test',
                'roles' => ['jefe_zona' => 'Jefe de Zona', 'administrador' => 'Administrador', 'edificio' => 'Edificio', 'estacion' => 'Estación', 'personal' => 'Personal'],
                'roles_privilegiados' => ['jefe_zona', 'administrador', 'edificio'],
            ],
            'ecosistema.urls.oficios' => 'https://oficios.test',
            'ecosistema.puente.secretos.oficios' => 'secreto-portal-a-oficios-de-prueba-0123456789abcdef',
        ]);

        Http::fake([
            'https://oficios.test/interno/portal/catalogo' => Http::response([
                'sistema' => 'oficios',
                'roles' => [
                    ['clave' => 'administrador', 'nombre' => 'Administrador', 'requiere_estacion' => false],
                    ['clave' => 'estacion', 'nombre' => 'Estación', 'requiere_estacion' => true],
                    ['clave' => 'personal', 'nombre' => 'Personal', 'requiere_estacion' => false],
                ],
                'estaciones' => [['id' => 7, 'nombre' => 'Puerto Morelos']],
                'areas' => [],
            ]),
            'https://oficios.test/interno/portal/cuentas' => Http::response(['estado' => 'creada', 'user_id' => 1]),
        ]);
    }

    private function grant(array $oficios)
    {
        $admin = User::factory()->administrador()->create();
        $target = User::factory()->active()->create(['email' => uniqid('ana').'@ejemplo.test']);

        return [$target, $this->actingAs($admin)->withSession([TwoFactorService::SESSION_KEY => $admin->id])
            ->post("/usuarios/{$target->id}/accesos", ['accesos' => ['oficios' => ['activo' => 1] + $oficios]])];
    }

    public function test_el_rol_estacion_lleva_su_estacion_al_subsistema(): void
    {
        [$target, $r] = $this->grant(['rol' => 'estacion', 'estacion_id' => 7]);

        $r->assertRedirect(route('users.show', $target));
        $this->assertSame(['estacion_id' => 7], UsuarioSubsistema::where('user_id', $target->id)->firstOrFail()->contexto);
        Http::assertSent(fn (Request $q): bool => str_contains($q->url(), 'oficios.test/interno/portal/cuentas')
            && $q->method() === 'POST' && $q['role'] === 'estacion' && $q['estacion_id'] === 7);
    }

    public function test_el_rol_estacion_sin_estacion_o_con_una_inexistente_se_rechaza(): void
    {
        [, $r] = $this->grant(['rol' => 'estacion']);
        $r->assertSessionHasErrors('accesos.oficios.estacion_id');

        [, $r] = $this->grant(['rol' => 'estacion', 'estacion_id' => 99]);
        $r->assertSessionHasErrors('accesos.oficios.estacion_id');
        $this->assertSame(0, UsuarioSubsistema::count());
    }

    public function test_otros_roles_no_necesitan_estacion(): void
    {
        [$target, $r] = $this->grant(['rol' => 'personal']);

        $r->assertRedirect(route('users.show', $target));
        $this->assertNull(UsuarioSubsistema::where('user_id', $target->id)->firstOrFail()->contexto['estacion_id']);
    }

    public function test_el_asistente_de_solicitud_sigue_funcionando_con_oficios_activo(): void
    {
        \Illuminate\Support\Facades\Notification::fake();
        User::factory()->jefeZona()->create();
        $user = User::factory()->create();

        $this->actingAs($user)->get('/cuenta')->assertOk()
            ->assertSee(__('portal.access_request.title'))->assertSee('Soporte TI')->assertSee('Oficios');

        $this->actingAs($user)->put('/cuenta/solicitud', [
            'puesto' => 'Auxiliar', 'ubicacion' => 'Estación Tulum', 'telefono' => '984 123 4567',
            'funciones' => 'Registro de oficios de la estación.',
            'accesos' => ['oficios' => ['activo' => 1, 'rol' => 'personal']],
        ])->assertRedirect(route('account.status'));

        $this->assertSame('personal', \App\Models\SolicitudAcceso::where('user_id', $user->id)->firstOrFail()->accesos['oficios']['rol']);
    }

    public function test_la_pantalla_de_aprobacion_ofrece_las_estaciones_de_oficios(): void
    {
        $admin = User::factory()->administrador()->create();
        $target = User::factory()->active()->create();

        $this->actingAs($admin)->withSession([TwoFactorService::SESSION_KEY => $admin->id])
            ->get(route('users.show', $target))->assertOk()
            ->assertSee('accesos[oficios][estacion_id]', false)->assertSee('Puerto Morelos');
    }
}
