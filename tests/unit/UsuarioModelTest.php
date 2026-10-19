<?php

namespace Tests\Unit;

use App\Models\UsuarioModel;
use App\Models\RolModel;
use CodeIgniter\Test\CIUnitTestCase;

final class UsuarioModelTest extends CIUnitTestCase
{
    protected UsuarioModel $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new UsuarioModel();
    }

    public function testFindAllReturnsUsersWithoutExposingPassword(): void
    {
        $users = $this->model->findAll();
        $this->assertIsArray($users);
        $this->assertNotEmpty($users);
        $this->assertArrayHasKey('id_usuario', $users[0]);
        $this->assertArrayHasKey('username', $users[0]);
        $this->assertArrayNotHasKey('password', $users[0], 'SanitizeOutput must strip password');
    }

    public function testGetUsuariosCompletosJoinsRoles(): void
    {
        $users = $this->model->getUsuariosCompletos();
        $this->assertIsArray($users);
        $this->assertNotEmpty($users);
        $this->assertArrayHasKey('nombre_rol', $users[0]);
    }

    public function testBuscarPorUsernameReturnsUser(): void
    {
        $user = $this->model->buscarPorUsername('admin');
        $this->assertNotNull($user);
        $this->assertEquals('admin', $user['username']);
    }

    public function testValidationFailsWithoutRequiredFields(): void
    {
        $invalid = [
            'email' => 'test@example.com'
        ];
        $result = $this->model->insert($invalid);
        $this->assertFalse($result);
        $errors = $this->model->errors();
        $this->assertArrayHasKey('username', $errors);
        $this->assertArrayHasKey('password', $errors);
        $this->assertArrayHasKey('rol_id', $errors);
    }

    public function testValidationFailsWithShortPassword(): void
    {
        $invalid = [
            'username' => 'testuser999',
            'password' => 'short',
            'rol_id' => 1
        ];
        $result = $this->model->insert($invalid);
        $this->assertFalse($result);
        $errors = $this->model->errors();
        $this->assertArrayHasKey('password', $errors);
    }

    public function testUserCreationAuthenticationAndStateToggle(): void
    {
        $testUsername = 'test_unit_user_2026';
        $testPassword = 'MySecretPassword123!';
        
        $db = \Config\Database::connect();
        $db->table('usuarios')->where('username', $testUsername)->delete();

        $rol = (new RolModel())->first();
        $rolId = $rol ? (int)$rol['id_rol'] : 1;

        // Insert using query builder to guarantee PostgreSQL boolean compatibility
        $hashed = password_hash($testPassword, PASSWORD_DEFAULT);
        $inserted = $db->table('usuarios')->insert([
            'username' => $testUsername,
            'password' => $hashed,
            'email' => 'test_unit_user@vgh.cl',
            'rol_id' => $rolId,
            'is_active' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        $this->assertTrue((bool)$inserted);

        $created = $this->model->buscarPorUsername($testUsername);
        $this->assertNotNull($created);
        $userId = (int)$created['id_usuario'];

        try {
            // 1. Authenticate with correct credentials
            $authSuccess = $this->model->autenticar($testUsername, $testPassword);
            $this->assertIsArray($authSuccess);
            $this->assertEquals($testUsername, $authSuccess['username']);
            $this->assertArrayNotHasKey('password', $authSuccess);

            // 2. Authenticate with wrong password fails
            $authFail = $this->model->autenticar($testUsername, 'IncorrectPassword999!');
            $this->assertFalse($authFail);

            // 3. Cambiar password
            $newPassword = 'NewSecretPassword456!';
            $this->model->cambiarPassword($userId, $newPassword);
            $newAuthSuccess = $this->model->autenticar($testUsername, $newPassword);
            $this->assertIsArray($newAuthSuccess);

            // 4. Inactivate user
            $db->table('usuarios')->where('id_usuario', $userId)->update(['is_active' => false]);
            $inactiveAuth = $this->model->autenticar($testUsername, $newPassword);
            $this->assertFalse($inactiveAuth, 'Inactive user should not authenticate');

            // 5. Reactivate user
            $db->table('usuarios')->where('id_usuario', $userId)->update(['is_active' => true]);
            $reactivatedAuth = $this->model->autenticar($testUsername, $newPassword);
            $this->assertIsArray($reactivatedAuth, 'Reactivated user should authenticate');
        } finally {
            $db->table('usuarios')->where('id_usuario', $userId)->delete();
        }
    }
}
