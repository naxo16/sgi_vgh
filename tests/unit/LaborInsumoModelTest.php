<?php

namespace Tests\Unit;

use App\Models\LaborInsumoModel;
use App\Models\LaborModel;
use App\Models\InsumoModel;
use CodeIgniter\Test\CIUnitTestCase;

final class LaborInsumoModelTest extends CIUnitTestCase
{
    protected LaborInsumoModel $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new LaborInsumoModel();
    }

    public function testFindAllReturnsPivotRows(): void
    {
        $rows = $this->model->findAll();
        $this->assertIsArray($rows);
        if (!empty($rows)) {
            $this->assertArrayHasKey('id_labor', $rows[0]);
            $this->assertArrayHasKey('id_insumo', $rows[0]);
            $this->assertArrayHasKey('cantidad', $rows[0]);
        }
    }

    public function testGetInsumosPorLaborReturnsJoinedInsumos(): void
    {
        $rows = $this->model->findAll();
        if (!empty($rows)) {
            $laborId = (int)$rows[0]['id_labor'];
            $insumos = $this->model->getInsumosPorLabor($laborId);
            $this->assertIsArray($insumos);
            $this->assertNotEmpty($insumos);
            $this->assertArrayHasKey('nombre_insumo', $insumos[0]);
            $this->assertArrayHasKey('cantidad_utilizada', $insumos[0]);
        } else {
            $this->markTestSkipped('No pivot rows found');
        }
    }

    public function testGetLaboresPorInsumoReturnsJoinedLabores(): void
    {
        $rows = $this->model->findAll();
        if (!empty($rows)) {
            $insumoId = (int)$rows[0]['id_insumo'];
            $labores = $this->model->getLaboresPorInsumo($insumoId);
            $this->assertIsArray($labores);
            $this->assertNotEmpty($labores);
            $this->assertArrayHasKey('tipo_labor', $labores[0]);
            $this->assertArrayHasKey('fecha_labor', $labores[0]);
        } else {
            $this->markTestSkipped('No pivot rows found');
        }
    }

    public function testValidationFailsWithoutRequiredIds(): void
    {
        $invalid = [
            'cantidad' => 10.5
        ];
        $result = $this->model->insert($invalid);
        $this->assertFalse($result);
        $errors = $this->model->errors();
        $this->assertArrayHasKey('id_labor', $errors);
        $this->assertArrayHasKey('id_insumo', $errors);
    }

    public function testValidationFailsWithNegativeQuantity(): void
    {
        $invalid = [
            'id_labor' => 1,
            'id_insumo' => 1,
            'cantidad' => -5.0
        ];
        $result = $this->model->insert($invalid);
        $this->assertFalse($result);
        $errors = $this->model->errors();
        $this->assertArrayHasKey('cantidad', $errors);
    }

    public function testAgregarActualizarYEliminarInsumo(): void
    {
        $labor = (new LaborModel())->first();
        $insumo = (new InsumoModel())->first();
        $this->assertNotNull($labor, 'Labor exists');
        $this->assertNotNull($insumo, 'Insumo exists');

        $laborId = (int)$labor['id_labor'];
        $insumoId = (int)$insumo['id_insumo'];

        // Clean up prior record if exists
        $this->model->eliminarInsumoDeLabor($laborId, $insumoId);

        // 1. Agregar
        $db = \Config\Database::connect();
        $inserted = $db->table('labores_insumos')->insert([
            'id_labor' => $laborId,
            'id_insumo' => $insumoId,
            'cantidad' => 7.5
        ]);
        $this->assertTrue((bool)$inserted);

        try {
            // Check existence
            $found = $this->model->where('id_labor', $laborId)
                                 ->where('id_insumo', $insumoId)
                                 ->first();
            $this->assertNotNull($found);
            $this->assertEquals(7.5, (float)$found['cantidad']);

            // 2. Actualizar cantidad
            $updated = $this->model->actualizarCantidad($laborId, $insumoId, 12.0);
            $this->assertTrue((bool)$updated);

            $foundUpdated = $this->model->where('id_labor', $laborId)
                                        ->where('id_insumo', $insumoId)
                                        ->first();
            $this->assertEquals(12.0, (float)$foundUpdated['cantidad']);

            // 3. Consumo total por fechas
            $consumo = $this->model->getConsumoInsumoPorFechas($insumoId, '2000-01-01', '2099-12-31');
            $this->assertGreaterThanOrEqual(12.0, $consumo);
        } finally {
            // 4. Eliminar
            $deleted = $this->model->eliminarInsumoDeLabor($laborId, $insumoId);
            $this->assertTrue((bool)$deleted);
        }
    }
}
