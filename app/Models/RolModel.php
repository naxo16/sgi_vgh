<?php

namespace App\Models;

use CodeIgniter\Model;

class RolModel extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id_rol';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['nombre_rol'];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'nombre_rol' => 'required|max_length[50]|is_unique[roles.nombre_rol]'
    ];

    protected $validationMessages = [
        'nombre_rol' => [
            'required' => 'El nombre del rol es obligatorio',
            'max_length' => 'El nombre del rol no puede exceder 50 caracteres',
            'is_unique' => 'Este nombre de rol ya existe'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = ['sanitizeOutput'];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Sanitiza la salida de datos
     */
    protected function sanitizeOutput(array $data)
    {
        if (isset($data['data'])) {
            if (is_array($data['data'])) {
                foreach ($data['data'] as &$row) {
                    if (isset($row['nombre_rol'])) {
                        $row['nombre_rol'] = esc($row['nombre_rol']);
                    }
                }
            }
        }
        return $data;
    }

    /**
     * Obtiene todos los roles activos
     */
    public function getRolesActivos()
    {
        return $this->findAll();
    }

    /**
     * Busca un rol por nombre
     */
    public function buscarPorNombre(string $nombre)
    {
        return $this->where('nombre_rol', $nombre)->first();
    }
}