<?php

namespace App\Models;

use CodeIgniter\Model;

class PersonalModel extends Model
{
    protected $table = 'personal';
    protected $primaryKey = 'id_personal';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'nombre_completo', 
        'rut', 
        'sueldo', 
        'tipo_contrato', 
        'telefono', 
        'fecha_ingreso', 
        'rol_id'
    ];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'nombre_completo' => 'required|max_length[150]|alpha_space',
        'rut' => 'required|max_length[20]|is_unique[personal.rut]',
        'sueldo' => 'permit_empty|decimal|greater_than_equal_to[0]',
        'tipo_contrato' => 'permit_empty|max_length[50]|alpha_space',
        'telefono' => 'permit_empty|max_length[20]|regex_match[/^[0-9+\-\s()]+$/]',
        'fecha_ingreso' => 'permit_empty|valid_date[Y-m-d]',
        'rol_id' => 'required|integer|is_not_unique[roles.id_rol]'
    ];

    protected $validationMessages = [
        'nombre_completo' => [
            'required' => 'El nombre completo es obligatorio',
            'max_length' => 'El nombre no puede exceder 150 caracteres',
            'alpha_space' => 'El nombre solo puede contener letras y espacios'
        ],
        'rut' => [
            'required' => 'El RUT es obligatorio',
            'max_length' => 'El RUT no puede exceder 20 caracteres',
            'is_unique' => 'Este RUT ya está registrado'
        ],
        'sueldo' => [
            'decimal' => 'El sueldo debe ser un número válido',
            'greater_than_equal_to' => 'El sueldo no puede ser negativo'
        ],
        'tipo_contrato' => [
            'max_length' => 'El tipo de contrato no puede exceder 50 caracteres',
            'alpha_space' => 'El tipo de contrato solo puede contener letras y espacios'
        ],
        'telefono' => [
            'max_length' => 'El teléfono no puede exceder 20 caracteres',
            'regex_match' => 'El formato del teléfono no es válido'
        ],
        'fecha_ingreso' => [
            'valid_date' => 'La fecha de ingreso debe tener formato válido (YYYY-MM-DD)'
        ],
        'rol_id' => [
            'required' => 'El rol es obligatorio',
            'integer' => 'El rol debe ser un número válido',
            'is_not_unique' => 'El rol seleccionado no existe'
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
        if (isset($data['data'])) {
            if (isset($data['data']['nombre_completo'])) {
                $data['data']['nombre_completo'] = trim(strip_tags($data['data']['nombre_completo']));
            }
            if (isset($data['data']['rut'])) {
                $data['data']['rut'] = trim(strip_tags($data['data']['rut']));
            }
            if (isset($data['data']['tipo_contrato'])) {
                $data['data']['tipo_contrato'] = trim(strip_tags($data['data']['tipo_contrato']));
            }
            if (isset($data['data']['telefono'])) {
                $data['data']['telefono'] = trim(strip_tags($data['data']['telefono']));
            }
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
                    if (isset($row['nombre_completo'])) {
                        $row['nombre_completo'] = esc($row['nombre_completo']);
                    }
                    if (isset($row['rut'])) {
                        $row['rut'] = esc($row['rut']);
                    }
                    if (isset($row['tipo_contrato'])) {
                        $row['tipo_contrato'] = esc($row['tipo_contrato']);
                    }
                    if (isset($row['telefono'])) {
                        $row['telefono'] = esc($row['telefono']);
                    }
                }
            }
        }
        return $data;
    }

    /**
     * Obtiene personal con información del rol
     */
    public function getPersonalConRol()
    {
        return $this->select('personal.*, roles.nombre_rol')
                   ->join('roles', 'roles.id_rol = personal.rol_id')
                   ->findAll();
    }

    /**
     * Busca personal por RUT
     */
    public function buscarPorRut(string $rut)
    {
        return $this->where('rut', $rut)->first();
    }

    /**
     * Obtiene personal por rol
     */
    public function getPersonalPorRol(int $rolId)
    {
        return $this->where('rol_id', $rolId)->findAll();
    }
}