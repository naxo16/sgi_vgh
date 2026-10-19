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
        if (!session()->get('usuario_logueado')) {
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

        // Validar token CSRF seguro
        $csrfTokenName = csrf_token();
        $hasCsrf = $this->request->getPost($csrfTokenName) 
            || $this->request->getPost('csrf_token') 
            || $this->request->getHeaderLine('X-CSRF-TOKEN');
        if (!$hasCsrf && !$this->request->isAJAX()) {
            return redirect()->back()->withInput()->with('error', 'Token de seguridad inválido');
        }

        $datos = [
            'username' => trim(strip_tags((string)$this->request->getPost('username'))),
            'password' => $this->request->getPost('password'),
            'nombre_completo' => trim(strip_tags((string)$this->request->getPost('nombre_completo'))),
            'email' => trim(strip_tags((string)$this->request->getPost('email'))),
            'rol_id' => (int)($this->request->getPost('id_rol') ?: $this->request->getPost('rol_id')),
            'is_active' => $this->request->getPost('activo') ? true : false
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

        $usuario = $this->usuarioModel->select('usuarios.*, roles.nombre_rol, personal.nombre_completo')
                                     ->join('roles', 'roles.id_rol = usuarios.rol_id', 'left')
                                     ->join('personal', 'personal.id_personal = usuarios.personal_id', 'left')
                                     ->find($id);
        if (!$usuario) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Usuario no encontrado');
        }

        $usuario['nombre_completo'] = $usuario['nombre_completo'] ?? $usuario['username'];
        $usuario['id_rol'] = $usuario['rol_id'] ?? null;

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

        // Validar token CSRF seguro
        $csrfTokenName = csrf_token();
        $hasCsrf = $this->request->getPost($csrfTokenName) 
            || $this->request->getPost('csrf_token') 
            || $this->request->getHeaderLine('X-CSRF-TOKEN');
        if (!$hasCsrf && !$this->request->isAJAX()) {
            return redirect()->back()->withInput()->with('error', 'Token de seguridad inválido');
        }

        $usuario = $this->usuarioModel->find($id);
        if (!$usuario) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Usuario no encontrado');
        }

        $datos = [
            'username' => trim(strip_tags((string)$this->request->getPost('username'))),
            'email' => trim(strip_tags((string)$this->request->getPost('email'))),
            'rol_id' => (int)($this->request->getPost('rol_id') ?: $this->request->getPost('id_rol')),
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
        if (strtolower($this->request->getMethod()) !== 'delete') {
            return $this->response->setJSON(['success' => false, 'message' => 'Método no permitido']);
        }

        // No permitir eliminar el usuario actual
        if ($id == session()->get('usuario_id')) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'No puede eliminar su propio usuario']);
            }
            return redirect()->to('/usuarios')->with('error', 'No puede eliminar su propio usuario');
        }

        $usuario = $this->usuarioModel->find($id);
        if (!$usuario) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Usuario no encontrado']);
            }
            return redirect()->to('/usuarios')->with('error', 'Usuario no encontrado');
        }

        if ($this->usuarioModel->delete($id)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => true, 'message' => 'Usuario eliminado exitosamente']);
            }
            return redirect()->to('/usuarios')->with('success', 'Usuario eliminado exitosamente');
        } else {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Error al eliminar usuario']);
            }
            return redirect()->to('/usuarios')->with('error', 'Error al eliminar usuario');
        }
    }

    /**
     * Ver detalles del usuario
     */
    public function ver($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $usuario = $this->usuarioModel->select('usuarios.*, roles.nombre_rol, personal.nombre_completo')
                                     ->join('roles', 'roles.id_rol = usuarios.rol_id', 'left')
                                     ->join('personal', 'personal.id_personal = usuarios.personal_id', 'left')
                                     ->find($id);

        if (!$usuario) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Usuario no encontrado');
        }

        $usuario['nombre_completo'] = $usuario['nombre_completo'] ?? $usuario['username'];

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

        // No permitir desactivar el usuario actual
        if ($id == session()->get('usuario_id')) {
            return $this->response->setJSON(['success' => false, 'message' => 'No puede desactivar su propio usuario']);
        }

        $usuario = $this->usuarioModel->find($id);
        if (!$usuario) {
            return $this->response->setJSON(['success' => false, 'message' => 'Usuario no encontrado']);
        }

        $nuevoEstado = !empty($usuario['is_active']) ? 0 : 1;
        
        if ($this->usuarioModel->update($id, ['is_active' => $nuevoEstado])) {
            $mensaje = $nuevoEstado ? 'Usuario activado exitosamente' : 'Usuario desactivado exitosamente';
            return $this->response->setJSON(['success' => true, 'message' => $mensaje]);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Error al cambiar estado del usuario']);
        }
    }

    /**
     * Restablecer contraseña del usuario
     */
    public function resetPassword($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $usuario = $this->usuarioModel->find($id);
        if (!$usuario) {
            return $this->response->setJSON(['success' => false, 'message' => 'Usuario no encontrado']);
        }

        $nuevaPasswordPlana = 'Vgh' . bin2hex(random_bytes(3)) . '!';
        $hashed = password_hash($nuevaPasswordPlana, PASSWORD_DEFAULT);

        if ($this->usuarioModel->update($id, ['password' => $hashed])) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Contraseña restablecida correctamente',
                'new_password' => $nuevaPasswordPlana
            ]);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Error al restablecer la contraseña']);
    }

    /**
     * Buscar usuarios (AJAX)
     */
    public function buscar()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $termino = $this->request->getGet('q');
        if (empty($termino)) {
            return $this->response->setJSON([]);
        }

        $usuarios = $this->usuarioModel->select('usuarios.id_usuario, usuarios.username, usuarios.email, usuarios.is_active, roles.nombre_rol')
                                       ->join('roles', 'roles.id_rol = usuarios.rol_id', 'left')
                                       ->like('usuarios.username', $termino)
                                       ->orLike('usuarios.email', $termino)
                                       ->limit(10)
                                       ->findAll();

        return $this->response->setJSON($usuarios);
    }
}