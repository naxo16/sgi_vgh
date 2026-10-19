<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;

final class DatabaseConnectionTest extends CIUnitTestCase
{
    public function testPostgreConnection(): void
    {
        $db = \Config\Database::connect();
        $this->assertEquals('Postgre', $db->DBDriver);
        
        // Verify tables exist in vgh2025
        $tables = $db->listTables();
        $this->assertContains('personal', $tables);
        $this->assertContains('labores', $tables);
        $this->assertContains('sectores', $tables);
        $this->assertContains('insumos', $tables);
        $this->assertContains('usuarios', $tables);
        $this->assertContains('roles', $tables);
        $this->assertContains('labores_insumos', $tables);
    }
}
