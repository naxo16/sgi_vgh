<?php

namespace Tests\Unit;

use App\Models\SectorModel;
use CodeIgniter\Test\CIUnitTestCase;

final class SectorModelTest extends CIUnitTestCase
{
    protected SectorModel $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new SectorModel();
    }

    public function testFindAllReturnsSectores(): void
    {
        $sectores = $this->model->findAll();
        $this->assertIsArray($sectores);
        $this->assertNotEmpty($sectores);
        $this->assertArrayHasKey('id_sector', $sectores[0]);
        $this->assertArrayHasKey('nombre_sector', $sectores[0]);
    }

    public function testGetSectoresActivosReturnsAllSectores(): void
    {
        $activos = $this->model->getSectoresActivos();
        $this->assertIsArray($activos);
        $this->assertNotEmpty($activos);
        $this->assertArrayHasKey('nombre_sector', $activos[0]);
    }

    public function testBuscarPorNombreReturnsMatchingSector(): void
    {
        $first = $this->model->first();
        $this->assertNotNull($first);
        $found = $this->model->buscarPorNombre($first['nombre_sector']);
        $this->assertNotNull($found);
        $this->assertEquals($first['id_sector'], $found['id_sector']);
    }

    public function testGetSectoresConFiltrosPaginatesCorrectly(): void
    {
        $filtros = [
            'nombre' => '',
            'pagina' => 1,
            'limite' => 5
        ];
        $result = $this->model->getSectoresConFiltros($filtros);
        $this->assertIsArray($result);
        $this->assertLessThanOrEqual(5, count($result));
    }

    public function testContarSectoresConFiltrosReturnsInteger(): void
    {
        $filtros = ['nombre' => ''];
        $count = $this->model->contarSectoresConFiltros($filtros);
        $this->assertIsInt($count);
        $this->assertGreaterThan(0, $count);
    }

    public function testValidationFailsWithoutNombreSector(): void
    {
        $invalid = ['nombre_sector' => ''];
        $result = $this->model->insert($invalid);
        $this->assertFalse($result);
        $errors = $this->model->errors();
        $this->assertArrayHasKey('nombre_sector', $errors);
    }

    public function testValidationFailsWithDuplicateNombreSector(): void
    {
        $first = $this->model->first();
        $this->assertNotNull($first);

        $duplicate = [
            'nombre_sector' => $first['nombre_sector']
        ];
        $result = $this->model->insert($duplicate);
        $this->assertFalse($result);
        $errors = $this->model->errors();
        $this->assertArrayHasKey('nombre_sector', $errors);
    }
}
