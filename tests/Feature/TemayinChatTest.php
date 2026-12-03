<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use App\Services\TwoFactorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** Widget de Temayin IA en el portal: llamada firmada servidor a servidor, errores explicados en el panel. */
class TemayinChatTest extends TestCase
{
    use RefreshDatabase;

    private const SECRETO = 'secreto-portal-a-temayin-de-prueba-0123456789ab';

    protected function setUp(): void
    {
        parent::setUp();

        config(['ecosistema.temayin.secreto' => self::SECRETO, 'ecosistema.temayin.puente_url' => 'https://temayin.test',
            'ecosistema.temayin.url' => 'https://temayin.test', 'ecosistema.temayin.portal_url' => 'https://portal.test']);
    }

    private function como(User $u): static
    {
        return $this->actingAs($u)->withSession([TwoFactorService::SESSION_KEY => $u->id]);
    }

    public function test_el_widget_solo_aparece_con_el_puente_configurado_y_sesion(): void
    {
        $u = User::factory()->active()->create();
        $this->como($u)->get(route('dashboard'))->assertOk()->assertSee('data-temayin', false)->assertSee('temayin-pregunta', false);

        config(['ecosistema.temayin.secreto' => null]);
        $this->get(route('dashboard'))->assertOk()->assertDontSee('data-temayin', false);

        auth()->logout();
        config(['ecosistema.temayin.secreto' => self::SECRETO]);
        $this->get(route('login'))->assertOk()->assertDontSee('data-temayin', false);
    }

    public function test_la_pregunta_viaja_firmada_con_el_id_del_portal_y_devuelve_respuesta_y_fuentes(): void
    {
        $u = User::factory()->active()->create();
        Http::fake(['temayin.test/interno/chat' => Http::response([
            'respuesta' => 'Así se hace', 'fuentes' => [['titulo' => 'Registro', 'enlace' => '/tutoriales/registro'], ['titulo' => 'Malo', 'enlace' => 'https://evil.test/x']],
        ])]);

        $r = $this->como($u)->postJson(route('temayin.chat'), ['pregunta' => '¿Cómo creo mi cuenta?', 'historial' => [['role' => 'user', 'content' => 'hola']]])->assertOk();

        $r->assertJsonPath('respuesta', 'Así se hace')->assertJsonPath('fuentes.0.url', 'https://portal.test/tutoriales/registro')->assertJsonPath('fuentes.1.url', null);

        Http::assertSent(function (Request $q) use ($u): bool {
            $esperada = hash_hmac('sha256', implode("\n", [
                'POST', '/interno/chat', '', 'portal', $q->header('X-Puente-Fecha')[0], $q->header('X-Puente-Nonce')[0], hash('sha256', $q->body()),
            ]), self::SECRETO);

            return $q->header('X-Puente-Sistema')[0] === 'portal' && hash_equals($esperada, $q->header('X-Puente-Firma')[0])
                && $q['portal_user_id'] === $u->portal_user_id && $q['pregunta'] === '¿Cómo creo mi cuenta?';
        });
    }

    public function test_errores_de_temayin_se_traducen_y_ofrecen_configurar(): void
    {
        Http::fake(['temayin.test/*' => Http::sequence()
            ->push(['codigo' => 'sin_clave', 'mensaje' => 'x'], 409)
            ->push(['codigo' => 'limite_diario', 'mensaje' => 'Llegaste al límite de preguntas de hoy.'], 429)
            ->push('<html>boom detalle interno</html>', 500)
            ->pushFailedConnection('caído')]);
        $this->como(User::factory()->active()->create());

        $this->postJson(route('temayin.chat'), ['pregunta' => 'hola'])->assertStatus(409)->assertJsonPath('codigo', 'sin_clave')
            ->assertJsonPath('configurar', 'https://temayin.test/mi-ia');
        $this->postJson(route('temayin.chat'), ['pregunta' => 'hola'])->assertStatus(429)->assertJsonPath('codigo', 'limite_diario');
        $this->postJson(route('temayin.chat'), ['pregunta' => 'hola'])->assertStatus(503)->assertJsonPath('codigo', 'no_disponible')->assertDontSee('boom');
        $this->postJson(route('temayin.chat'), ['pregunta' => 'hola'])->assertStatus(503);
    }

    public function test_invitado_validacion_y_sin_secreto(): void
    {
        Http::fake();
        $this->postJson(route('temayin.chat'), ['pregunta' => 'hola'])->assertUnauthorized();

        $this->como(User::factory()->active()->create());
        $this->postJson(route('temayin.chat'), ['pregunta' => ''])->assertStatus(422);
        $this->postJson(route('temayin.chat'), ['pregunta' => str_repeat('a', 1600)])->assertStatus(422);
        Http::assertNothingSent();

        config(['ecosistema.temayin.secreto' => null]);
        $this->postJson(route('temayin.chat'), ['pregunta' => 'hola'])->assertStatus(503)->assertJsonPath('codigo', 'no_disponible');
    }

    public function test_limite_por_minuto(): void
    {
        config(['ecosistema.temayin.limite_por_minuto' => 2]);
        Http::fake(['temayin.test/*' => Http::response(['respuesta' => 'ok', 'fuentes' => []])]);
        $this->como(User::factory()->active()->create());

        $this->postJson(route('temayin.chat'), ['pregunta' => 'a'])->assertOk();
        $this->postJson(route('temayin.chat'), ['pregunta' => 'b'])->assertOk();
        $this->postJson(route('temayin.chat'), ['pregunta' => 'c'])->assertStatus(429);
    }

    public function test_la_tarjeta_proximamente_se_oculta_cuando_temayin_es_un_sistema_del_catalogo(): void
    {
        $u = User::factory()->active()->create();
        $this->como($u)->get(route('dashboard'))->assertOk()->assertSee(__('portal.launcher.coming_soon'));

        config(['subsistemas.temayin' => ['nombre' => 'Temayin IA', 'descripcion' => 'x', 'url' => 'https://temayin.test', 'roles' => ['usuario' => 'Usuario'], 'roles_privilegiados' => []]]);
        $this->get(route('dashboard'))->assertOk()->assertDontSee(__('portal.launcher.coming_soon'));
    }

    public function test_el_puente_de_cuentas_conoce_a_temayin_cuando_se_configura(): void
    {
        $this->assertArrayHasKey('temayin', config('ecosistema.puente.secretos'));
    }
}
