<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'username', 
        'password', 
        'email', 
        'is_active', 
        'rol_id', 
        'personal_id'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [
        'username'    => 'required|max_length[50]|is_unique[usuarios.username,id_usuario,{id_usuario}]|alpha_numeric_punct',
        'password'    => 'required|min_length[8]|max_length[255]',
        'email'       => 'permit_empty|max_length[100]|valid_email|is_unique[usuarios.email,id_usuario,{id_usuario}]',
        'is_active'   => 'permit_empty|in_list[0,1,true,false,t,f]',
        'rol_id'      => 'required|integer|is_not_unique[roles.id_rol]',
        'personal_id' => 'permit_empty|integer|is_not_unique[personal.id_personal]'
    ];

    protected $validationMessages = [
        'username' => [
            'required' => 'El nombre de usuario es obligatorio',
            'max_length' => 'El nombre de usuario no puede exceder 50 caracteres',
            'is_unique' => 'Este nombre de usuario ya existe',
            'alpha_numeric_punct' => 'El nombre de usuario solo puede contener letras, números y algunos símbolos'
        ],
        'password' => [
            'required' => 'La contraseña es obligatoria',
            'min_length' => 'La contraseña debe tener al menos 8 caracteres',
            'max_length' => 'La contraseña no puede exceder 255 caracteres'
        ],
        'email' => [
            'max_length' => 'El email no puede exceder 100 caracteres',
            'valid_email' => 'El formato del email no es válido',
            'is_unique' => 'Este email ya está registrado'
        ],
        'is_active' => [
            'in_list' => 'El estado debe ser activo o inactivo'
        ],
        'rol_id' => [
            'required' => 'El rol es obligatorio',
            'integer' => 'El rol debe ser un número válido',
            'is_not_unique' => 'El rol seleccionado no existe'
        ],
        'personal_id' => [
            'integer' => 'El personal debe ser un número válido',
            'is_not_unique' => 'El personal seleccionado no existe'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = ['sanitizeInput', 'hashPassword'];
    protected $afterInsert = [];
    protected $beforeUpdate = ['sanitizeInput', 'hashPasswordOnUpdate'];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = ['sanitizeOutput'];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Sanitiza los datos de entrada y normaliza booleans para PostgreSQL
     */
    protected function sanitizeInput(array $data)
    {
        if (isset($data['data'])) {
            if (isset($data['data']['username'])) {
                $data['data']['username'] = trim(strip_tags($data['data']['username']));
            }
            if (isset($data['data']['email'])) {
                $data['data']['email'] = trim(strip_tags($data['data']['email']));
            }
            if (isset($data['data']['activo']) && !isset($data['data']['is_active'])) {
                $data['data']['is_active'] = $data['data']['activo'];
                unset($data['data']['activo']);
            }
            if (isset($data['data']['is_active'])) {
                $data['data']['is_active'] = filter_var($data['data']['is_active'], FILTER_VALIDATE_BOOLEAN);
            }
            if (isset($data['data']['id_personal']) && !isset($data['data']['personal_id'])) {
                $data['data']['personal_id'] = $data['data']['id_personal'];
                unset($data['data']['id_personal']);
            }
        }
        return $data;
    }

    /**
     * Hash de la contraseña antes de insertar
     */
    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }

    /**
     * Hash de la contraseña antes de actualizar (solo si se proporciona nueva contraseña)
     */
    protected function hashPasswordOnUpdate(array $data)
    {
        if (isset($data['data']['password']) && !empty($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        } else {
            // Si no se proporciona contraseña, la eliminamos del array para no actualizarla
            unset($data['data']['password']);
        }
        return $data;
    }

    /**
     * Sanitiza la salida de datos (nunca mostrar contraseñas) y normaliza campos
     */
    protected function sanitizeOutput(array $data)
    {
        if (isset($data['data'])) {
            if (is_array($data['data'])) {
                if (isset($data['singleton']) && $data['singleton'] === true) {
                    $data['data'] = $this->normalizeUsuarioRow($data['data']);
                } else {
                    foreach ($data['data'] as &$row) {
                        if (is_array($row)) {
                            $row = $this->normalizeUsuarioRow($row);
                        }
                    }
                }
            }
        } elseif (is_array($data)) {
            $data = $this->normalizeUsuarioRow($data);
        }
        return $data;
    }

    private function normalizeUsuarioRow(array $row): array
    {
        unset($row['password']);
        if (isset($row['username'])) {
            $row['username'] = esc($row['username']);
        }
        if (isset($row['email'])) {
            $row['email'] = esc($row['email']);
        }
        if (isset($row['is_active'])) {
            $row['is_active'] = filter_var($row['is_active'], FILTER_VALIDATE_BOOLEAN);
            $row['activo'] = $row['is_active'] ? 1 : 0;
        }
        if (isset($row['personal_id']) && !isset($row['id_personal'])) {
            $row['id_personal'] = $row['personal_id'];
        }
        return $row;
    }

    /**
     * Autentica un usuario
     */
    public function autenticar(string $username, string $password)
    {
        // Buscar usuario activo sin aplicar afterFind (para conservar el hash de contraseña)
        $builder = $this->db->table($this->table);
        $builder->select('usuarios.*, roles.nombre_rol, personal.nombre_completo');
        $builder->join('roles', 'roles.id_rol = usuarios.rol_id');
        $builder->join('personal', 'personal.id_personal = usuarios.personal_id', 'left');
        $builder->where('username', $username);
        $builder->where('is_active', true);
        $usuario = $builder->get()->getRowArray();

        if ($usuario && isset($usuario['password']) && password_verify($password, $usuario['password'])) {
            // Remover contraseña del resultado
            unset($usuario['password']);
            return $usuario;
        }

        return false;
    }

    /**
     * Obtiene usuarios con información completa
     */
    public function getUsuariosCompletos()
    {
        return $this->select('usuarios.id_usuario, usuarios.username, usuarios.email, usuarios.is_active, roles.nombre_rol, personal.nombre_completo')
                   ->join('roles', 'roles.id_rol = usuarios.rol_id')
                   ->join('personal', 'personal.id_personal = usuarios.personal_id', 'left')
                   ->findAll();
    }

    /**
     * Busca usuario por username
     */
    public function buscarPorUsername(string $username)
    {
        return $this->where('username', $username)->first();
    }

    /**
     * Busca usuario por email
     */
    public function buscarPorEmail(string $email)
    {
        return $this->where('email', $email)->first();
    }

    /**
     * Activa o desactiva un usuario
     */
    public function cambiarEstado(int $usuarioId, bool $activo)
    {
        return $this->update($usuarioId, ['is_active' => $activo]);
    }

    /**
     * Cambia la contraseña de un usuario
     */
    public function cambiarPassword(int $usuarioId, string $nuevaPassword)
    {
        // Evitar doble hash por beforeUpdate; actualizar directamente con builder
        $passwordHash = password_hash($nuevaPassword, PASSWORD_DEFAULT);
        return $this->db->table($this->table)
            ->where('id_usuario', $usuarioId)
            ->update(['password' => $passwordHash]);
    }
}