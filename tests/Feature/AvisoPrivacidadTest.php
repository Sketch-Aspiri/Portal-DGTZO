<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\TwoFactorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AvisoPrivacidadTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_aviso_es_publico_y_para_cualquier_cuenta(): void
    {
        $this->get(route('privacy'))->assertOk()->assertSee('Aviso de privacidad')->assertSee('ARCO');

        $this->actingAs(User::factory()->create())->get(route('privacy'))->assertOk();
        $activa = User::factory()->active()->create();
        $this->actingAs($activa)->withSession([TwoFactorService::SESSION_KEY => $activa->getKey()])
            ->get(route('privacy'))->assertOk();
    }

    public function test_los_pies_de_pagina_enlazan_el_aviso_junto_a_la_declaracion(): void
    {
        foreach ([route('home'), route('login'), route('register'), route('tutorials.index'), route('accessibility')] as $url) {
            $this->get($url)->assertOk()->assertSeeInOrder(
                ['href="'.route('accessibility').'"', 'href="'.route('privacy').'"', 'Aviso de privacidad'], false,
            );
        }

        $activa = User::factory()->active()->create();
        $this->actingAs($activa)->withSession([TwoFactorService::SESSION_KEY => $activa->getKey()])
            ->get(route('dashboard'))->assertOk()->assertSee('href="'.route('privacy').'"', false);
    }

    public function test_sin_datos_oficiales_los_marca_como_pendientes(): void
    {
        config(['privacidad' => array_fill_keys(array_keys(config('privacidad')), '')]);

        $this->get(route('privacy'))->assertOk()
            ->assertSee('Aviso en preparación')->assertSee('Pendiente de publicar')->assertDontSee('mailto:', false);
    }

    public function test_con_los_datos_oficiales_se_publica_completo(): void
    {
        config(['privacidad' => [
            'responsable' => 'Entidad de ejemplo', 'domicilio' => 'Calle 1', 'fundamento' => 'Artículo 2',
            'unidad_domicilio' => 'Calle 3', 'unidad_correo' => 'unidad@ejemplo.mx',
        ]]);

        $this->get(route('privacy'))->assertOk()
            ->assertSee('Entidad de ejemplo')->assertSee('mailto:unidad@ejemplo.mx', false)
            ->assertDontSee('Aviso en preparación')->assertDontSee('Pendiente de publicar');
    }
}
