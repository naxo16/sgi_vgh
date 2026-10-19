<?php

namespace Tests\Unit;

use App\Models\PersonalModel;
use CodeIgniter\Test\CIUnitTestCase;

final class PersonalModelTest extends CIUnitTestCase
{
    protected PersonalModel $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new PersonalModel();
    }

    public function testFindAllReturnsArrayOfWorkers(): void
    {
        $workers = $this->model->findAll();
        $this->assertIsArray($workers);
        $this->assertNotEmpty($workers);
        $this->assertArrayHasKey('id_personal', $workers[0]);
        $this->assertArrayHasKey('nombre_completo', $workers[0]);
        $this->assertArrayHasKey('rut', $workers[0]);
    }

    public function testGetPersonalConRolIncludesRolInformation(): void
    {
        $workersWithRole = $this->model->getPersonalConRol();
        $this->assertIsArray($workersWithRole);
        $this->assertNotEmpty($workersWithRole);
        $this->assertArrayHasKey('nombre_rol', $workersWithRole[0]);
    }

    public function testBuscarPorRutFindsExistingWorker(): void
    {
        $workers = $this->model->findAll();
        $firstWorker = $workers[0];
        $found = $this->model->buscarPorRut($firstWorker['rut']);
        $this->assertNotNull($found);
        $this->assertEquals($firstWorker['id_personal'], $found['id_personal']);
    }

    public function testGetPersonalPorRolReturnsWorkersWithMatchingRole(): void
    {
        $workers = $this->model->getPersonalPorRol(1);
        $this->assertIsArray($workers);
        foreach ($workers as $worker) {
            $this->assertEquals(1, $worker['rol_id']);
        }
    }

    public function testInsertFailsWithoutRequiredFields(): void
    {
        $invalidData = [
            'sueldo' => 500000
        ];
        $result = $this->model->insert($invalidData);
        $this->assertFalse($result);
        $errors = $this->model->errors();
        $this->assertArrayHasKey('nombre_completo', $errors);
        $this->assertArrayHasKey('rut', $errors);
        $this->assertArrayHasKey('rol_id', $errors);
    }

    public function testInsertFailsWithNegativeSueldo(): void
    {
        $invalidData = [
            'nombre_completo' => 'Juan Pérez Test',
            'rut' => '99.999.991-K',
            'sueldo' => -1000,
            'rol_id' => 1
        ];
        $result = $this->model->insert($invalidData);
        $this->assertFalse($result);
        $errors = $this->model->errors();
        $this->assertArrayHasKey('sueldo', $errors);
    }

    public function testInsertFailsWithInvalidRolId(): void
    {
        $invalidData = [
            'nombre_completo' => 'Juan Pérez Test',
            'rut' => '99.999.992-K',
            'rol_id' => 999999
        ];
        $result = $this->model->insert($invalidData);
        $this->assertFalse($result);
        $errors = $this->model->errors();
        $this->assertArrayHasKey('rol_id', $errors);
    }

    public function testSanitizeInputTrimsWhitespace(): void
    {
        $testRut = '99.888.777-K';
        // Clean up beforehand if exists
        $this->model->where('rut', $testRut)->delete();

        $rol = (new \App\Models\RolModel())->first();
        $rolId = $rol ? (int)$rol['id_rol'] : 1;

        $data = [
            'nombre_completo' => '  Carlos Pérez Trimmer  ',
            'rut' => ' ' . $testRut . ' ',
            'sueldo' => 600000,
            'rol_id' => $rolId
        ];
        $id = $this->model->insert($data);
        $this->assertNotFalse($id, 'Insert should succeed with spaces: ' . json_encode($this->model->errors()));

        try {
            $db = \Config\Database::connect();
            $row = $db->table('personal')->where('id_personal', $id)->get()->getRowArray();
            $this->assertEquals('Carlos Pérez Trimmer', $row['nombre_completo']);
            $this->assertEquals($testRut, $row['rut']);
        } finally {
            $this->model->delete($id);
        }
    }
}
