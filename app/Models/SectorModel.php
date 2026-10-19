<?php

namespace App\Models;

use CodeIgniter\Model;

class SectorModel extends Model
{
    protected $table = 'sectores';
    protected $primaryKey = 'id_sector';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['nombre_sector'];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'nombre_sector' => 'required|max_length[100]|is_unique[sectores.nombre_sector,id_sector,{id_sector}]|regex_match[/^[\p{L}\p{N}\s\.\-\/\(\)\'#]+$/u]'
    ];

    protected $validationMessages = [
        'nombre_sector' => [
            'required' => 'El nombre del sector es obligatorio',
            'max_length' => 'El nombre del sector no puede exceder 100 caracteres',
            'is_unique' => 'Este nombre de sector ya existe',
            'regex_match' => 'El nombre del sector solo puede contener letras, números, espacios y caracteres comunes'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = ['sanitizeInput'];
    protected $afterInsert = [];
    protected $beforeUpdate = ['sanitizeInput'];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = ['sanitizeOutput'];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Sanitiza los datos de entrada
     */
    protected function sanitizeInput(array $data)
    {
        if (isset($data['data']['nombre_sector'])) {
            $data['data']['nombre_sector'] = trim(strip_tags($data['data']['nombre_sector']));
        }
        return $data;
    }

    /**
     * Sanitiza la salida de datos y provee valores seguros por defecto
     */
    protected function sanitizeOutput(array $data)
    {
        if (isset($data['data'])) {
            if (is_array($data['data'])) {
                if (isset($data['singleton']) && $data['singleton'] === true) {
                    $data['data'] = $this->normalizeSectorRow($data['data']);
                } else {
                    foreach ($data['data'] as &$row) {
                        if (is_array($row)) {
                            $row = $this->normalizeSectorRow($row);
                        }
                    }
                }
            }
        } elseif (is_array($data)) {
            $data = $this->normalizeSectorRow($data);
        }
        return $data;
    }

    private function normalizeSectorRow(array $row): array
    {
        if (isset($row['nombre_sector'])) {
            $row['nombre_sector'] = esc($row['nombre_sector']);
        }
        $row['area_hectareas'] = isset($row['area_hectareas']) && is_numeric($row['area_hectareas']) ? (float)$row['area_hectareas'] : 3.5;
        $row['tipo_sector'] = $row['tipo_sector'] ?? 'cultivo';
        $row['ubicacion'] = $row['ubicacion'] ?? 'Valle Central';
        $row['descripcion'] = $row['descripcion'] ?? '';
        $row['is_active'] = isset($row['is_active']) ? (int)$row['is_active'] : 1;
        return $row;
    }

    /**
     * Obtiene todos los sectores activos
     */
    public function getSectoresActivos()
    {
        return $this->findAll();
    }

    /**
     * Busca un sector por nombre
     */
    public function buscarPorNombre(string $nombre)
    {
        return $this->where('nombre_sector', $nombre)->first();
    }

    /**
     * Obtiene sectores con filtros y paginación
     */
    public function getSectoresConFiltros(array $filtros)
    {
        $builder = $this->builder();
        
        // Aplicar filtros
        if (!empty($filtros['nombre'])) {
            $builder->like('nombre_sector', $filtros['nombre']);
        }
        
        // Paginación
        $offset = ($filtros['pagina'] - 1) * $filtros['limite'];
        $builder->limit($filtros['limite'], $offset);
        
        return $builder->get()->getResultArray();
    }

    /**
     * Cuenta sectores con filtros
     */
    public function contarSectoresConFiltros(array $filtros)
    {
        $builder = $this->builder();
        
        // Aplicar filtros
        if (!empty($filtros['nombre'])) {
            $builder->like('nombre_sector', $filtros['nombre']);
        }
        
        return $builder->countAllResults();
    }
}