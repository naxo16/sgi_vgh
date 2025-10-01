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
        'nombre_sector' => 'required|max_length[100]|is_unique[sectores.nombre_sector]|alpha_space'
    ];

    protected $validationMessages = [
        'nombre_sector' => [
            'required' => 'El nombre del sector es obligatorio',
            'max_length' => 'El nombre del sector no puede exceder 100 caracteres',
            'is_unique' => 'Este nombre de sector ya existe',
            'alpha_space' => 'El nombre del sector solo puede contener letras y espacios'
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
     * Sanitiza la salida de datos
     */
    protected function sanitizeOutput(array $data)
    {
        if (isset($data['data'])) {
            if (is_array($data['data'])) {
                foreach ($data['data'] as &$row) {
                    if (isset($row['nombre_sector'])) {
                        $row['nombre_sector'] = esc($row['nombre_sector']);
                    }
                }
            }
        }
        return $data;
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