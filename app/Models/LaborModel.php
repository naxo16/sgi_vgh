<?php

namespace App\Models;

use CodeIgniter\Model;

class LaborModel extends Model
{
    protected $table = 'labores';
    protected $primaryKey = 'id_labor';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'fecha_labor', 
        'id_personal', 
        'tipo_labor', 
        'id_sector', 
        'comentarios',
        'horas_trabajadas'
    ];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'fecha_labor' => 'required|valid_date[Y-m-d]',
        'id_personal' => 'permit_empty|integer|is_not_unique[personal.id_personal]',
        'tipo_labor' => 'required|max_length[100]|alpha_space',
        'id_sector' => 'permit_empty|integer|is_not_unique[sectores.id_sector]',
        'comentarios' => 'permit_empty|max_length[1000]'
    ];

    protected $validationMessages = [
        'fecha_labor' => [
            'required' => 'La fecha de la labor es obligatoria',
            'valid_date' => 'La fecha debe tener formato válido (YYYY-MM-DD)'
        ],
        'id_personal' => [
            'integer' => 'El personal debe ser un número válido',
            'is_not_unique' => 'El personal seleccionado no existe'
        ],
        'tipo_labor' => [
            'required' => 'El tipo de labor es obligatorio',
            'max_length' => 'El tipo de labor no puede exceder 100 caracteres',
            'alpha_space' => 'El tipo de labor solo puede contener letras y espacios'
        ],
        'id_sector' => [
            'integer' => 'El sector debe ser un número válido',
            'is_not_unique' => 'El sector seleccionado no existe'
        ],
        'comentarios' => [
            'max_length' => 'Los comentarios no pueden exceder 1000 caracteres'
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
            if (isset($data['data']['tipo_labor'])) {
                $data['data']['tipo_labor'] = trim(strip_tags($data['data']['tipo_labor']));
            }
            if (isset($data['data']['comentarios'])) {
                $data['data']['comentarios'] = trim(strip_tags($data['data']['comentarios']));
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
                    if (isset($row['tipo_labor'])) {
                        $row['tipo_labor'] = esc($row['tipo_labor']);
                    }
                    if (isset($row['comentarios'])) {
                        $row['comentarios'] = esc($row['comentarios']);
                    }
                }
            }
        }
        return $data;
    }

    /**
     * Obtiene todas las labores con información completa
     */
    public function getLaboresCompletas($filtros = null)
    {
        try {
            // Usar builder fresco para evitar acumulación de condiciones
            $db = \Config\Database::connect();
            $builder = $db->table('labores');
            
            $builder->select('labores.*, personal.nombre_completo, sectores.nombre_sector')
                    ->join('personal', 'personal.id_personal = labores.id_personal', 'left')
                    ->join('sectores', 'sectores.id_sector = labores.id_sector', 'left');

            // Aplicar filtros si se proporcionan
            if ($filtros && is_array($filtros)) {
                if (!empty($filtros['fecha_desde'])) {
                    $builder->where('labores.fecha_labor >=', $filtros['fecha_desde']);
                }
                
                if (!empty($filtros['fecha_hasta'])) {
                    $builder->where('labores.fecha_labor <=', $filtros['fecha_hasta']);
                }
                
                if (!empty($filtros['personal_id'])) {
                    $builder->where('labores.id_personal', $filtros['personal_id']);
                }
                
                if (!empty($filtros['sector_id'])) {
                    $builder->where('labores.id_sector', $filtros['sector_id']);
                }
                
                if (!empty($filtros['busqueda'])) {
                    $builder->groupStart()
                           ->like('personal.nombre_completo', $filtros['busqueda'])
                           ->orLike('sectores.nombre_sector', $filtros['busqueda'])
                           ->orLike('labores.tipo_labor', $filtros['busqueda'])
                           ->orLike('labores.comentarios', $filtros['busqueda'])
                           ->groupEnd();
                }
            }

            $result = $builder->orderBy('labores.fecha_labor', 'DESC')->get()->getResultArray();
            return $result ?: [];
        } catch (\Exception $e) {
            log_message('error', 'Error en LaborModel::getLaboresCompletas: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene labores por fecha
     */
    public function getLaboresPorFecha(string $fecha)
    {
        return $this->where('fecha_labor', $fecha)->findAll();
    }

    /**
     * Obtiene labores por personal
     */
    public function getLaboresPorPersonal(int $personalId)
    {
        return $this->where('id_personal', $personalId)
                   ->orderBy('fecha_labor', 'DESC')
                   ->findAll();
    }

    /**
     * Obtiene labores por sector
     */
    public function getLaboresPorSector(int $sectorId)
    {
        return $this->where('id_sector', $sectorId)
                   ->orderBy('fecha_labor', 'DESC')
                   ->findAll();
    }

    /**
     * Obtiene labores por rango de fechas
     */
    public function getLaboresPorRangoFechas(string $fechaInicio, string $fechaFin)
    {
        return $this->where('fecha_labor >=', $fechaInicio)
                   ->where('fecha_labor <=', $fechaFin)
                   ->orderBy('fecha_labor', 'DESC')
                   ->findAll();
    }
}