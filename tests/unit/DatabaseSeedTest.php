<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;

final class DatabaseSeedTest extends CIUnitTestCase
{
    public function testCheckExistingData(): void
    {
        $db = \Config\Database::connect();
        
        $rolesCount = $db->table('roles')->countAllResults();
        $personalCount = $db->table('personal')->countAllResults();
        $laboresCount = $db->table('labores')->countAllResults();
        $sectoresCount = $db->table('sectores')->countAllResults();
        $insumosCount = $db->table('insumos')->countAllResults();
        $usuariosCount = $db->table('usuarios')->countAllResults();

        $this->assertGreaterThan(0, $rolesCount, 'Roles table has rows');
        $this->assertGreaterThan(0, $personalCount, 'Personal table has rows');
        $this->assertGreaterThan(0, $sectoresCount, 'Sectores table has rows');
        $this->assertGreaterThan(0, $insumosCount, 'Insumos table has rows');
        $this->assertGreaterThan(0, $usuariosCount, 'Usuarios table has rows');
    }
}
