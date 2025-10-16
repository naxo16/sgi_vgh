<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use App\Models\RolModel;

    class UsuarioController extends BaseController
    {
        protected $usuarioModel;
        protected $rolModel;

        public function __construct()
        {
            $this->usuarioModel = new UsuarioModel();
            $this->rolModel = new RolModel();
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

            // Validar token CSRF
            if (!$this->validate(['csrf_token' => 'required'])) {
                return redirect()->back()->withInput()->with('error', 'Token de seguridad inválido');
            }

            $datos = [
                'username' => $this->request->getPost('username'),
                'password' => $this->request->getPost('password'),
                'nombre_completo' => $this->request->getPost('nombre_completo'),
                'email' => $this->request->getPost('email'),
                'rol_id' => $this->request->getPost('id_rol'),
                'is_active' => $this->request->getPost('activo') ? 1 : 0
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

            $usuario = $this->usuarioModel->find($id);
            if (!$usuario) {
                throw new \CodeIgniter\Exceptions\PageNotFoundException('Usuario no encontrado');
            }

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

            // Validar token CSRF
            if (!$this->validate(['csrf_token' => 'required'])) {
                return redirect()->back()->withInput()->with('error', 'Token de seguridad inválido');
            }

            $usuario = $this->usuarioModel->find($id);
            if (!$usuario) {
                throw new \CodeIgniter\Exceptions\PageNotFoundException('Usuario no encontrado');
            }

            $datos = [
                'username' => $this->request->getPost('username'),
                'nombre_completo' => $this->request->getPost('nombre_completo'),
                'email' => $this->request->getPost('email'),
                'rol_id' => $this->request->getPost('rol_id'),
                'is_active' => $this->request->getPost('activo') ? 1 : 0
            ];

            // Solo actualizar contraseña si se proporciona una nueva
            $nuevaPassword = $this->request->getPost('password');
            if (!empty($nuevaPassword)) {
                $datos['password'] = password_hash($nuevaPassword, PASSWORD_DEFAULT);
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

            // Solo permitir DELETE
            if ($this->request->getMethod() !== 'delete') {
                return $this->response->setJSON(['success' => false, 'message' => 'Método no permitido']);
            }

            $usuario = $this->usuarioModel->find($id);
            if (!$usuario) {
                return $this->response->setJSON(['success' => false, 'message' => 'Usuario no encontrado']);
            }

            // No permitir eliminar el usuario actual (compatibilidad con session keys)
            $currentUserId = session()->get('usuario_id') ?? session()->get('user_id');
            if ($id == $currentUserId) {
                return $this->response->setJSON(['success' => false, 'message' => 'No puede eliminar su propio usuario']);
            }

            if ($this->usuarioModel->delete($id)) {
                return $this->response->setJSON(['success' => true, 'message' => 'Usuario eliminado exitosamente']);
            } else {
                return $this->response->setJSON(['success' => false, 'message' => 'Error al eliminar usuario']);
            }
        }

        /**
         * Ver detalles del usuario
         */
        public function ver($id)
        {
            $redirect = $this->verificarAutenticacion();
            if ($redirect) return $redirect;

            $usuario = $this->usuarioModel->select('usuarios.*, roles.nombre_rol')
                                         ->join('roles', 'roles.id_rol = usuarios.rol_id')
                                         ->find($id);

            if (!$usuario) {
                throw new \CodeIgniter\Exceptions\PageNotFoundException('Usuario no encontrado');
            }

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