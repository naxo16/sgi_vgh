<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

final class RouteSmokeTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected array $adminSession = [
        'usuario_logueado' => true,
        'usuario_id' => 1,
        'username' => 'admin',
        'rol_id' => 1,
        'nombre_rol' => 'Administrador',
        'nombre_completo' => 'Administrador General'
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $cors = config(\Config\Cors::class);
        $cors->default['allowedOrigins'] = [];
    }

    public function testLoginPageLoads(): void
    {
        $result = $this->get('/login');
        $result->assertStatus(200);
        $result->assertSee('Viña Gran Hidalgo');
    }

    public function testIndexPageLoads(): void
    {
        $result = $this->get('/');
        $result->assertStatus(200);
    }

    public function testUnauthenticatedRedirects(): void
    {
        $routes = ['/menu', '/personal', '/labores', '/sectores', '/insumos', '/usuarios'];
        foreach ($routes as $route) {
            $result = $this->get($route);
            $result->assertRedirect();
        }
    }

    public function testAuthenticatedMenuLoads(): void
    {
        $result = $this->withSession($this->adminSession)->get('/menu');
        $result->assertStatus(200);
    }
}
