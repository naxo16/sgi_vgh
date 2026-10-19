<?php

namespace Tests\Unit;

use App\Models\InsumoModel;
use CodeIgniter\Test\CIUnitTestCase;

final class InsumoModelTest extends CIUnitTestCase
{
    protected InsumoModel $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new InsumoModel();
    }

    public function testFindAllReturnsInsumos(): void
    {
        $insumos = $this->model->findAll();
        $this->assertIsArray($insumos);
        $this->assertNotEmpty($insumos);
        $this->assertArrayHasKey('id_insumo', $insumos[0]);
        $this->assertArrayHasKey('nombre_insumo', $insumos[0]);
        $this->assertArrayHasKey('stock', $insumos[0]);
        $this->assertArrayHasKey('precio_unitario', $insumos[0]);
    }

    public function testGetInsumosActivosReturnsAllInsumos(): void
    {
        $activos = $this->model->getInsumosActivos();
        $this->assertIsArray($activos);
        $this->assertNotEmpty($activos);
    }

    public function testBuscarPorNombreFindsMatchingInsumo(): void
    {
        $first = $this->model->first();
        $this->assertNotNull($first);
        $found = $this->model->buscarPorNombre($first['nombre_insumo']);
        $this->assertNotNull($found);
        $this->assertEquals($first['id_insumo'], $found['id_insumo']);
    }

    public function testGetInsumosPorUnidadReturnsMatchingItems(): void
    {
        $first = $this->model->where('unidad IS NOT NULL', null, false)->first();
        if ($first && !empty($first['unidad'])) {
            $results = $this->model->getInsumosPorUnidad($first['unidad']);
            $this->assertIsArray($results);
            foreach ($results as $item) {
                $this->assertEquals($first['unidad'], $item['unidad']);
            }
        } else {
            $this->markTestSkipped('No insumo with unidad found');
        }
    }

    public function testGetEstadisticasReturnsSummaryStructure(): void
    {
        $stats = $this->model->getEstadisticas();
        $this->assertIsArray($stats);
        $this->assertArrayHasKey('total_insumos', $stats);
        $this->assertArrayHasKey('insumos_por_unidad', $stats);
        $this->assertGreaterThan(0, $stats['total_insumos']);
    }

    public function testValidationFailsWithoutNombreInsumo(): void
    {
        $invalid = [
            'nombre_insumo' => '',
            'stock' => 10
        ];
        $result = $this->model->insert($invalid);
        $this->assertFalse($result);
        $errors = $this->model->errors();
        $this->assertArrayHasKey('nombre_insumo', $errors);
    }

    public function testValidationFailsWithNegativeStock(): void
    {
        $invalid = [
            'nombre_insumo' => 'Insumo Test Stock',
            'stock' => -5
        ];
        $result = $this->model->insert($invalid);
        $this->assertFalse($result);
        $errors = $this->model->errors();
        $this->assertArrayHasKey('stock', $errors);
    }

    public function testValidationFailsWithNegativePrecio(): void
    {
        $invalid = [
            'nombre_insumo' => 'Insumo Test Precio',
            'stock' => 10,
            'precio_unitario' => -500.00
        ];
        $result = $this->model->insert($invalid);
        $this->assertFalse($result);
        $errors = $this->model->errors();
        $this->assertArrayHasKey('precio_unitario', $errors);
    }
}
