<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use App\Models\RolModel;

    class UsuarioController extends BaseController
    {
        protected $usuarioModel;
        protected $rolModel;
        protected $db;

        public function __construct()
        {
            $this->usuarioModel = new UsuarioModel();
            $this->rolModel = new RolModel();
            $this->db = \Config\Database::connect();
            helper(['form', 'url', 'security']);
        }

        /**
         * Verificar autenticación
         */
        private function verificarAutenticacion()
        {
            // Verificar tanto 'logged_in' como 'usuario_logueado' para compatibilidad
            if (!session()->get('logged_in') && !session()->get('usuario_logueado')) {
                return redirect()->to('/');
            }
            return null;
        }

        /**
         * Listar todos los usuarios
         */
        public function index()
        {
            $redirect = $this->verificarAutenticacion();
            if ($redirect) return $redirect;

            $data = [
                'usuarios' => $this->usuarioModel->getUsuariosCompletos(),
                'titulo' => 'Gestión de Usuarios'
            ];

            return view('usuarios/index', $data);
        }

        /**
         * Mostrar formulario de creación
         */
        public function crear()
        {
            $redirect = $this->verificarAutenticacion();
            if ($redirect) return $redirect;

            $data = [
                'roles' => $this->rolModel->getRolesActivos(),
                'titulo' => 'Crear Usuario'
            ];

            return view('usuarios/crear', $data);
        }

        /**
         * Guardar nuevo usuario
         */
        public function guardar()
        {
            $redirect = $this->verificarAutenticacion();
            if ($redirect) return $redirect;

            // CSRF se valida automáticamente por CodeIgniter cuando está habilitado en Config\Filters
            
            // Convertir checkbox a booleano (PostgreSQL espera boolean)
            $isActive = $this->request->getPost('activo') ? true : false;
            
            // Datos del usuario (solo campos que existen en la tabla usuarios)
            $datos = [
                'username' => $this->request->getPost('username'),
                'password' => $this->request->getPost('password'), // El modelo lo hasheará automáticamente
                'nombre_completo' => $this->request->getPost('nombre_completo'),
                'email' => $this->request->getPost('email'),
                'rol_id' => $this->request->getPost('id_rol') ?? $this->request->getPost('rol_id'),
                'is_active' => $isActive
            ];

            if ($this->usuarioModel->insert($datos)) {
                return redirect()->to('/usuarios')->with('success', 'Usuario creado exitosamente');
            } else {
                return redirect()->back()->withInput()->with('errors', $this->usuarioModel->errors());
            }
        }

        /**
         * Mostrar formulario de edición
         */
        public function editar($id)
        {
            $redirect = $this->verificarAutenticacion();
            if ($redirect) return $redirect;

            // Obtener usuario directamente (ya tiene nombre_completo en su propia tabla)
            $usuario = $this->usuarioModel->find($id);

            if (!$usuario) {
                throw new \CodeIgniter\Exceptions\PageNotFoundException('Usuario no encontrado');
            }

            // Agregar campos faltantes con valores por defecto
            $usuario['nombre_completo'] = $usuario['nombre_completo'] ?? '';
            $usuario['email'] = $usuario['email'] ?? '';
            $usuario['is_active'] = $usuario['is_active'] ?? 1;
            $usuario['id_rol'] = $usuario['rol_id'] ?? null; // Mapear para compatibilidad
            $usuario['created_at'] = $usuario['created_at'] ?? date('Y-m-d H:i:s');
            $usuario['updated_at'] = $usuario['updated_at'] ?? date('Y-m-d H:i:s');

            $data = [
                'usuario' => $usuario,
                'roles' => $this->rolModel->getRolesActivos(),
                'titulo' => 'Editar Usuario'
            ];

            return view('usuarios/editar', $data);
        }

        /**
         * Actualizar usuario
         */
        public function actualizar($id)
        {
            $redirect = $this->verificarAutenticacion();
            if ($redirect) return $redirect;

            // CSRF se valida automáticamente por CodeIgniter cuando está habilitado en Config\Filters

            $usuario = $this->usuarioModel->find($id);
            if (!$usuario) {
                throw new \CodeIgniter\Exceptions\PageNotFoundException('Usuario no encontrado');
            }

            // Convertir checkbox a booleano (PostgreSQL espera boolean)
            $isActive = $this->request->getPost('activo') ? true : false;

            // Datos del usuario (solo campos que existen en la tabla usuarios)
            $datos = [
                'username' => $this->request->getPost('username'),
                'nombre_completo' => $this->request->getPost('nombre_completo'),
                'email' => $this->request->getPost('email'),
                'rol_id' => $this->request->getPost('rol_id') ?? $this->request->getPost('id_rol'),
                'is_active' => $isActive
            ];

            // Solo actualizar contraseña si se proporciona una nueva
            $nuevaPassword = $this->request->getPost('password');
            if (!empty($nuevaPassword)) {
                $datos['password'] = $nuevaPassword; // El modelo lo hasheará automáticamente
            }

            if ($this->usuarioModel->update($id, $datos)) {
                return redirect()->to('/usuarios')->with('success', 'Usuario actualizado exitosamente');
            } else {
                return redirect()->back()->withInput()->with('errors', $this->usuarioModel->errors());
            }
        }

        /**
         * Eliminar usuario
         */
        public function eliminar($id)
        {
            $redirect = $this->verificarAutenticacion();
            if ($redirect) return $redirect;

            // La ruta ya valida el método, no necesitamos validar aquí
            $usuario = $this->usuarioModel->find($id);
            if (!$usuario) {
                return redirect()->back()->with('error', 'Usuario no encontrado');
            }

            // No permitir eliminar el usuario actual (compatibilidad con session keys)
            $currentUserId = session()->get('usuario_id') ?? session()->get('user_id');
            if ($id == $currentUserId) {
                return redirect()->back()->with('error', 'No puede eliminar su propio usuario');
            }

            if ($this->usuarioModel->delete($id)) {
                return redirect()->to('/usuarios')->with('success', 'Usuario eliminado exitosamente');
            } else {
                return redirect()->back()->with('error', 'Error al eliminar usuario');
            }
        }

        /**
         * Ver detalles del usuario
         */
        public function ver($id)
        {
            $redirect = $this->verificarAutenticacion();
            if ($redirect) return $redirect;

            // Obtener usuario con JOIN a roles y personal para obtener nombre_completo
            $usuario = $this->usuarioModel
                                         ->select('usuarios.*, roles.nombre_rol, personal.nombre_completo')
                                         ->join('roles', 'roles.id_rol = usuarios.rol_id', 'left')
                                         ->join('personal', 'personal.id_personal = usuarios.personal_id', 'left')
                                         ->find($id);

            if (!$usuario) {
                throw new \CodeIgniter\Exceptions\PageNotFoundException('Usuario no encontrado');
            }

            // Agregar campos faltantes con valores por defecto
            $usuario['nombre_completo'] = $usuario['nombre_completo'] ?? $usuario['username'];
            $usuario['email'] = $usuario['email'] ?? '';
            $usuario['is_active'] = $usuario['is_active'] ?? 1;
            $usuario['created_at'] = $usuario['created_at'] ?? date('Y-m-d H:i:s');
            $usuario['updated_at'] = $usuario['updated_at'] ?? date('Y-m-d H:i:s');
            $usuario['ultimo_acceso'] = $usuario['ultimo_acceso'] ?? null;

            $data = [
                'usuario' => $usuario,
                'titulo' => 'Detalles del Usuario'
            ];

            return view('usuarios/ver', $data);
        }

        /**
         * Cambiar estado del usuario (activar/desactivar)
         */
        public function cambiarEstado($id)
        {
            $redirect = $this->verificarAutenticacion();
            if ($redirect) return $redirect;

            $usuario = $this->usuarioModel->find($id);
            if (!$usuario) {
                return $this->response->setJSON(['success' => false, 'message' => 'Usuario no encontrado']);
            }

            // No permitir desactivar el usuario actual
            $currentUserId = session()->get('usuario_id') ?? session()->get('user_id');
            if ($id == $currentUserId) {
                return $this->response->setJSON(['success' => false, 'message' => 'No puede desactivar su propio usuario']);
            }

            $nuevoEstado = $usuario['is_active'] ? 0 : 1;

            if ($this->usuarioModel->update($id, ['is_active' => $nuevoEstado])) {
                $mensaje = $nuevoEstado ? 'Usuario activado' : 'Usuario desactivado';
                return $this->response->setJSON(['success' => true, 'message' => $mensaje]);
            } else {
                return $this->response->setJSON(['success' => false, 'message' => 'Error al cambiar estado del usuario']);
            }
        }

        /**
         * Resetear contraseña a una temporal y devolver resultado (API/admin)
         */
        public function resetPassword($id)
        {
            $redirect = $this->verificarAutenticacion();
            if ($redirect) return $redirect;

            try {
                // Generar contraseña temporal segura
                $temp = bin2hex(random_bytes(4)); // 8 hex chars
                $this->usuarioModel->cambiarPassword((int)$id, $temp);
                return $this->response->setJSON(['success' => true, 'message' => 'Contraseña reseteada', 'password' => $temp]);
            } catch (\Exception $e) {
                return $this->response->setJSON(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
            }
        }

    }