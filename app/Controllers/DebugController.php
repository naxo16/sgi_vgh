<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class DebugController extends BaseController
{
    public function initialize()
    {
        // Bloquear el controlador completo si no es entorno de desarrollo
        if (env('APP_ENV', 'production') !== 'development') {
            // Responder 403 y terminar ejecución para cualquier acción
            header('Content-Type: application/json');
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Debug deshabilitado en este entorno']);
            exit;
        }
    }
    protected $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
    }

    /**
     * Lista usuarios activos con información básica (solo para depuración).
     */
    public function usuarios()
    {
        try {
            $usuarios = $this->usuarioModel
                ->select('usuarios.id_usuario, usuarios.username, usuarios.email, usuarios.is_active, roles.nombre_rol, personal.nombre_completo')
                ->join('roles', 'roles.id_rol = usuarios.rol_id')
                ->join('personal', 'personal.id_personal = usuarios.personal_id', 'left')
                ->findAll();

            return $this->response->setJSON([
                'success' => true,
                'count' => count($usuarios),
                'data' => $usuarios,
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al consultar usuarios: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Resetea la contraseña de un usuario a un valor conocido (solo depuración).
     * POST: username, new_password (opcional)
     */
    public function resetPassword()
    {
        $method = strtolower($this->request->getMethod());
        if (!in_array($method, ['post', 'get'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Método no permitido',
            ]);
        }

        $username = trim((string)($this->request->getPost('username') ?? $this->request->getGet('username')));
        $newPassword = (string)(($this->request->getPost('new_password') ?? $this->request->getGet('new_password')) ?? 'Admin@123');

        if ($username === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Debe proporcionar el username',
            ]);
        }

        try {
            $usuario = $this->usuarioModel->buscarPorUsername($username);
            if (!$usuario) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Usuario no encontrado',
                ]);
            }

            $this->usuarioModel->cambiarPassword((int)$usuario['id_usuario'], $newPassword);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Contraseña reseteada correctamente',
                'username' => $username,
                'password_hint' => 'Usar la nueva contraseña establecida',
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al resetear contraseña: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Devuelve información del usuario incluyendo el hash de contraseña (solo depuración local).
     */
    public function usuarioConHash()
    {
        $username = trim((string)($this->request->getGet('username') ?? $this->request->getPost('username')));
        if ($username === '') {
            return $this->response->setJSON(['success' => false, 'message' => 'Debe proporcionar el username']);
        }

        try {
            // Obtener directo desde DB para incluir campo password sin afterFind
            $builder = model('UsuarioModel')->db->table('usuarios');
            $builder->select('usuarios.*, roles.nombre_rol, personal.nombre_completo');
            $builder->join('roles', 'roles.id_rol = usuarios.rol_id');
            $builder->join('personal', 'personal.id_personal = usuarios.personal_id', 'left');
            $builder->where('username', $username);
            $usuario = $builder->get()->getRowArray();

            if (!$usuario) {
                return $this->response->setJSON(['success' => false, 'message' => 'Usuario no encontrado']);
            }

            return $this->response->setJSON(['success' => true, 'data' => $usuario]);
        } catch (\Throwable $e) {
            return $this->response->setJSON(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Verifica vía API si un texto de contraseña verifica contra el hash almacenado.
     */
    public function verificarPassword()
    {
        $username = trim((string)($this->request->getPost('username') ?? $this->request->getGet('username')));
        $password = (string)($this->request->getPost('password') ?? $this->request->getGet('password'));
        if ($username === '' || $password === '') {
            return $this->response->setJSON(['success' => false, 'message' => 'Proporcione username y password']);
        }

        try {
            $builder = model('UsuarioModel')->db->table('usuarios');
            $builder->select('id_usuario, username, password');
            $builder->where('username', $username);
            $usuario = $builder->get()->getRowArray();

            if (!$usuario || !isset($usuario['password'])) {
                return $this->response->setJSON(['success' => false, 'message' => 'Usuario no encontrado o sin hash']);
            }

            $ok = password_verify($password, $usuario['password']);
            return $this->response->setJSON([
                'success' => true,
                'verified' => $ok,
                'user_id' => $usuario['id_usuario']
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}