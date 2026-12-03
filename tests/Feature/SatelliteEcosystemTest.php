<?php

namespace Tests\Feature;

use Tests\TestCase;

class SatelliteEcosystemTest extends TestCase
{
    public function test_services_page_displays_featured_ai_consulting_and_satellite_ecosystem(): void
    {
        $response = $this->get('/servicios');

        $response->assertStatus(200);
        $response->assertSee('CONSULTORÍA IA &amp;', false);
        $response->assertSee('AUTOMATIZACIÓN EMPRESARIAL');
        $response->assertSee('IA Segura &amp; Cerebro Corporativo', false);
        $response->assertSee('Automatización Pragmática para Pymes');

        $response->assertSee('Licita Valencia');
        $response->assertSee('https://licita-valencia.es/');
        $response->assertSee('KX Compete');
        $response->assertSee('https://kxcompete.com/');
        $response->assertSee('Karate Xports');
        $response->assertSee('https://karate-xports.conycom.com/');
        $response->assertSee('BasicSoft Club');
        $response->assertSee('Top-Pharma ERP');
    }

    public function test_home_page_displays_satellite_ecosystem_with_all_verticals(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Ecosistema Satélite');
        $response->assertSee('Licita Valencia');
        $response->assertSee('https://licita-valencia.es/');
        $response->assertSee('https://kxcompete.com/');
        $response->assertSee('https://karate-xports.conycom.com/');
        $response->assertSee('IA &amp; Automatización', false);
    }

    public function test_projects_page_includes_licita_valencia_and_kx_compete(): void
    {
        $response = $this->get('/proyectos');

        $response->assertStatus(200);
        $response->assertSee('010/LV');
        $response->assertSee('Licita Valencia');
        $response->assertSee('https://licita-valencia.es/');
        $response->assertSee('009/KX');
        $response->assertSee('https://kxcompete.com/');
    }
}
