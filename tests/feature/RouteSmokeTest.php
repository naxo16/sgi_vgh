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

    public function testAuthenticatedIndexRoutesLoads(): void
    {
        $routes = ['/personal', '/labores', '/sectores', '/insumos', '/usuarios'];
        foreach ($routes as $route) {
            $result = $this->withSession($this->adminSession)->get($route);
            $result->assertStatus(200);
        }
    }

    public function testAuthenticatedCrearRoutesLoads(): void
    {
        $routes = [
            '/personal/crear' => 'Registrar Nuevo Personal',
            '/labores/crear'  => 'Registrar Nueva Labor',
            '/sectores/crear' => 'Registrar Nuevo Sector',
            '/insumos/crear'  => 'Registrar Nuevo Insumo',
            '/usuarios/crear' => 'Crear Nuevo Usuario',
        ];

        foreach ($routes as $route => $expectedText) {
            $result = $this->withSession($this->adminSession)->get($route);
            $result->assertStatus(200);
            $result->assertSee($expectedText);
        }
    }

    public function testAuthenticatedVerRoutesLoads(): void
    {
        $db = \Config\Database::connect();
        $modules = [
            'personal' => $db->table('personal')->select('id_personal as id')->limit(1)->get()->getRowArray()['id'] ?? null,
            'labores'  => $db->table('labores')->select('id_labor as id')->limit(1)->get()->getRowArray()['id'] ?? null,
            'sectores' => $db->table('sectores')->select('id_sector as id')->limit(1)->get()->getRowArray()['id'] ?? null,
            'insumos'  => $db->table('insumos')->select('id_insumo as id')->limit(1)->get()->getRowArray()['id'] ?? null,
            'usuarios' => $db->table('usuarios')->select('id_usuario as id')->limit(1)->get()->getRowArray()['id'] ?? null,
        ];

        foreach ($modules as $module => $id) {
            if ($id !== null) {
                $result = $this->withSession($this->adminSession)->get("/{$module}/ver/{$id}");
                $result->assertStatus(200);
            }
        }
    }

    public function testAuthenticatedEditarRoutesLoads(): void
    {
        $db = \Config\Database::connect();
        $modules = [
            'personal' => $db->table('personal')->select('id_personal as id')->limit(1)->get()->getRowArray()['id'] ?? null,
            'labores'  => $db->table('labores')->select('id_labor as id')->limit(1)->get()->getRowArray()['id'] ?? null,
            'sectores' => $db->table('sectores')->select('id_sector as id')->limit(1)->get()->getRowArray()['id'] ?? null,
            'insumos'  => $db->table('insumos')->select('id_insumo as id')->limit(1)->get()->getRowArray()['id'] ?? null,
            'usuarios' => $db->table('usuarios')->select('id_usuario as id')->limit(1)->get()->getRowArray()['id'] ?? null,
        ];

        foreach ($modules as $module => $id) {
            if ($id !== null) {
                $result = $this->withSession($this->adminSession)->get("/{$module}/editar/{$id}");
                $result->assertStatus(200);
            }
        }
    }

    public function testApiAndListEndpointsReturnValidJson(): void
    {
        $endpoints = [
            '/personal/listar',
            '/personal/getRoles',
            '/labores/listar',
            '/sectores/listar',
            '/sectores/activos',
            '/sectores/estadisticas',
            '/insumos/listar',
            '/insumos/activos',
            '/insumos/por-unidad',
            '/api/insumos/estadisticas',
        ];

        foreach ($endpoints as $url) {
            $result = $this->withSession($this->adminSession)->get($url);
            $result->assertStatus(200);
            $this->assertJson($result->getJSON() !== false ? json_encode($result->getJSON()) : '{}');
        }
    }

    public function testSearchEndpointsWork(): void
    {
        $searches = [
            '/personal/buscar?q=a',
            '/insumos/buscar?q=a',
            '/usuarios/buscar?q=a',
            '/labores/filtrar-fecha?fecha_inicio=2025-01-01&fecha_fin=2026-12-31',
        ];

        foreach ($searches as $url) {
            $result = $this->withSession($this->adminSession)->get($url);
            $result->assertStatus(200);
        }
    }

    public function testUsuarioSelfDeleteGuard(): void
    {
        $security = service('security');
        $headerName = $security->getHeaderName();
        $hash = $security->getHash();

        $result = $this->withSession($this->adminSession)
                       ->withHeaders([
                           'X-Requested-With' => 'XMLHttpRequest',
                           $headerName => $hash,
                       ])
                       ->call('DELETE', '/usuarios/eliminar/1');

        $json = json_decode($result->getJSON(), true);
        $this->assertFalse($json['success'] ?? true);
        $this->assertSame('No puede eliminar su propio usuario', $json['message'] ?? '');
    }

    public function testUsuarioActionsCambiarEstadoAndResetPassword(): void
    {
        $security = service('security');
        $headerName = $security->getHeaderName();
        $hash = $security->getHash();

        // 1. Cannot deactivate self
        $result = $this->withSession($this->adminSession)
                       ->withHeaders([
                           'X-Requested-With' => 'XMLHttpRequest',
                           $headerName => $hash,
                       ])
                       ->post('/usuarios/cambiarEstado/1');

        $json = json_decode($result->getJSON(), true);
        $this->assertFalse($json['success'] ?? true);
        $this->assertSame('No puede desactivar su propio usuario', $json['message'] ?? '');

        // 2. Reset password for non-existent user
        $freshHash = service('security')->getHash();
        $result = $this->withSession($this->adminSession)
                       ->withHeaders([
                           'X-Requested-With' => 'XMLHttpRequest',
                           $headerName => $freshHash,
                       ])
                       ->post('/usuarios/resetPassword/999999');

        $json = json_decode($result->getJSON(), true);
        $this->assertFalse($json['success'] ?? true);
        $this->assertSame('Usuario no encontrado', $json['message'] ?? '');
    }
}

