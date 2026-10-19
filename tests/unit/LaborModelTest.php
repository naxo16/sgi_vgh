<?php

namespace Tests\Unit;

use App\Models\LaborModel;
use App\Models\PersonalModel;
use App\Models\SectorModel;
use CodeIgniter\Test\CIUnitTestCase;

final class LaborModelTest extends CIUnitTestCase
{
    protected LaborModel $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new LaborModel();
    }

    public function testFindAllReturnsLaboresArray(): void
    {
        $labores = $this->model->findAll();
        $this->assertIsArray($labores);
        $this->assertNotEmpty($labores);
        $this->assertArrayHasKey('id_labor', $labores[0]);
        $this->assertArrayHasKey('tipo_labor', $labores[0]);
        $this->assertArrayHasKey('fecha_labor', $labores[0]);
    }

    public function testGetLaboresCompletasJoinsPersonalAndSectores(): void
    {
        $completas = $this->model->getLaboresCompletas();
        $this->assertIsArray($completas);
        $this->assertNotEmpty($completas);
        $this->assertArrayHasKey('nombre_completo', $completas[0]);
        $this->assertArrayHasKey('nombre_sector', $completas[0]);
    }

    public function testGetLaboresCompletasWithFilters(): void
    {
        $labores = $this->model->findAll();
        $first = $labores[0];
        $filtro = ['busqueda' => $first['tipo_labor']];
        $result = $this->model->getLaboresCompletas($filtro);
        $this->assertIsArray($result);
        $this->assertNotEmpty($result);
    }

    public function testGetLaboresPorFechaReturnsMatchingRows(): void
    {
        $labores = $this->model->findAll();
        $fecha = $labores[0]['fecha_labor'];
        $results = $this->model->getLaboresPorFecha($fecha);
        $this->assertIsArray($results);
        foreach ($results as $labor) {
            $this->assertEquals($fecha, $labor['fecha_labor']);
        }
    }

    public function testGetLaboresPorPersonalReturnsMatchingRows(): void
    {
        $labores = $this->model->where('id_personal IS NOT NULL', null, false)->findAll();
        if (!empty($labores)) {
            $personalId = (int)$labores[0]['id_personal'];
            $results = $this->model->getLaboresPorPersonal($personalId);
            $this->assertIsArray($results);
            foreach ($results as $labor) {
                $this->assertEquals($personalId, (int)$labor['id_personal']);
            }
        } else {
            $this->markTestSkipped('No labors with personal found');
        }
    }

    public function testGetLaboresPorSectorReturnsMatchingRows(): void
    {
        $labores = $this->model->where('id_sector IS NOT NULL', null, false)->findAll();
        if (!empty($labores)) {
            $sectorId = (int)$labores[0]['id_sector'];
            $results = $this->model->getLaboresPorSector($sectorId);
            $this->assertIsArray($results);
            foreach ($results as $labor) {
                $this->assertEquals($sectorId, (int)$labor['id_sector']);
            }
        } else {
            $this->markTestSkipped('No labors with sector found');
        }
    }

    public function testValidationFailsWithoutFechaLabor(): void
    {
        $invalid = [
            'tipo_labor' => 'Poda de Invierno'
        ];
        $result = $this->model->insert($invalid);
        $this->assertFalse($result);
        $errors = $this->model->errors();
        $this->assertArrayHasKey('fecha_labor', $errors);
    }

    public function testValidationFailsWithInvalidDateFormat(): void
    {
        $invalid = [
            'fecha_labor' => '2026/10/19', // requires Y-m-d with hyphens
            'tipo_labor' => 'Poda'
        ];
        $result = $this->model->insert($invalid);
        $this->assertFalse($result);
        $errors = $this->model->errors();
        $this->assertArrayHasKey('fecha_labor', $errors);
    }

    public function testValidationFailsWithNonExistentPersonalOrSector(): void
    {
        $invalid = [
            'fecha_labor' => '2026-10-19',
            'tipo_labor' => 'Cosecha Manual',
            'id_personal' => 999999,
            'id_sector' => 999999
        ];
        $result = $this->model->insert($invalid);
        $this->assertFalse($result);
        $errors = $this->model->errors();
        $this->assertArrayHasKey('id_personal', $errors);
        $this->assertArrayHasKey('id_sector', $errors);
    }
}
