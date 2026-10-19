<?php

namespace Tests\Feature;

use App\Models\RolModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

final class AuthControllerTest extends CIUnitTestCase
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

    public function testLoginPageReturns200(): void
    {
        $result = $this->get('/login');
        $result->assertStatus(200);
        $result->assertSee('Viña Gran Hidalgo');
    }

    public function testIndexPageReturns200(): void
    {
        $result = $this->get('/');
        $result->assertStatus(200);
    }

    public function testMenuWithoutSessionRedirectsToLogin(): void
    {
        $result = $this->get('/menu');
        $result->assertRedirect();
    }

    public function testMenuWithActiveSessionReturns200(): void
    {
        $result = $this->withSession($this->adminSession)->get('/menu');
        $result->assertStatus(200);
        $result->assertSee('Dashboard Principal');
    }

    public function testAuthenticateFailsWithEmptyCredentials(): void
    {
        $security = service('security');
        $tokenName = config(\Config\Security::class)->tokenName;
        $token = $security->getHash();

        $result = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
                       ->post('/authenticate', [
                           'usuario' => '',
                           'clave' => '',
                           $tokenName => $token,
                       ]);
        $result->assertStatus(200);
        $result->assertJSONFragment(['success' => false]);
    }

    public function testAuthenticateFailsWithBadCredentials(): void
    {
        $security = service('security');
        $tokenName = config(\Config\Security::class)->tokenName;
        $token = $security->getHash();

        $result = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
                       ->post('/authenticate', [
                           'usuario' => 'non_existent_user_9999',
                           'clave' => 'invalid_pass_xyz',
                           $tokenName => $token,
                       ]);
        $result->assertStatus(200);
        $result->assertJSONFragment(['success' => false]);
    }

    public function testAuthenticateSucceedsWithValidCredentials(): void
    {
        $testUsername = 'test_feature_auth_user';
        $testPassword = 'AuthPassword2026!';

        $db = \Config\Database::connect();
        $db->table('usuarios')->where('username', $testUsername)->delete();

        $rol = (new RolModel())->first();
        $rolId = $rol ? (int)$rol['id_rol'] : 1;

        $db->table('usuarios')->insert([
            'username' => $testUsername,
            'password' => password_hash($testPassword, PASSWORD_DEFAULT),
            'email' => 'auth_test@vgh.cl',
            'rol_id' => $rolId,
            'is_active' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        try {
            $security = service('security');
            $tokenName = config(\Config\Security::class)->tokenName;
            $token = $security->getHash();

            $result = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
                           ->post('/authenticate', [
                               'usuario' => $testUsername,
                               'clave' => $testPassword,
                               $tokenName => $token,
                           ]);
            $result->assertStatus(200);
            $result->assertJSONFragment(['success' => true]);
        } finally {
            $db->table('usuarios')->where('username', $testUsername)->delete();
        }
    }

    public function testLogoutDestroysSessionAndRedirects(): void
    {
        $result = $this->withSession($this->adminSession)->get('/logout');
        $result->assertRedirect();
    }
}
