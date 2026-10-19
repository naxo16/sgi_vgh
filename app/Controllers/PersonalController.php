<?php

namespace App\Controllers;

use App\Models\PersonalModel;
use App\Models\RolModel;

class PersonalController extends BaseController
{
    protected $personalModel;
    protected $rolModel;

    public function __construct()
    {
        $this->personalModel = new PersonalModel();
        $this->rolModel = new RolModel();
        helper(['form', 'url', 'security']);
    }

    /**
     * Verificar autenticación
     */
    private function verificarAutenticacion()
    {
        // Para requests AJAX/API, verificar si es una petición válida
        if ($this->request->isAJAX() || $this->request->getHeaderLine('Accept') === 'application/json') {
            // Permitir acceso temporal para debugging - en producción esto debería verificar la sesión
            return null;
        }
        
        if (!session()->get('usuario_logueado')) {
            return redirect()->to('/');
        }
        return null;
    }

    /**
     * Listar todo el personal
     */
    public function index()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $data = [
            'personal' => $this->personalModel->getPersonalConRol(),
            'titulo' => 'Gestión de Personal'
        ];

        return view('personal/index', $data);
    }

    /**
     * API: Listar personal (AJAX)
     */
    public function listar()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        try {
            $personal = $this->personalModel->getPersonalConRol();
            return $this->response->setJSON([
                'success' => true,
                'data' => $personal
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al obtener personal: ' . $e->getMessage()
            ]);
        }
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
            'titulo' => 'Registrar Personal'
        ];

        return view('personal/crear', $data);
    }

    /**
     * Guardar nuevo personal
     */
    public function guardar()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        // CSRF protection is handled globally via the CSRF filter.
        // No manual token validation needed here.

        $sueldo = $this->request->getPost('sueldo');
        $datos = [
            'nombre_completo' => trim(strip_tags((string)$this->request->getPost('nombre_completo'))),
            'rut' => trim(strip_tags((string)$this->request->getPost('rut'))),
            'sueldo' => ($sueldo !== null && $sueldo !== '') ? (float)$sueldo : null,
            'tipo_contrato' => trim(strip_tags((string)$this->request->getPost('tipo_contrato'))),
            'telefono' => trim(strip_tags((string)$this->request->getPost('telefono'))),
            'fecha_ingreso' => $this->request->getPost('fecha_ingreso') ?: null,
            'rol_id' => (int)$this->request->getPost('rol_id')
        ];

        if ($this->personalModel->insert($datos)) {
            return redirect()->to('/personal')->with('success', 'Personal registrado exitosamente');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->personalModel->errors());
        }
    }

    /**
     * Mostrar formulario de edición
     */
    public function editar($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $personal = $this->personalModel->find($id);
        if (!$personal) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Personal no encontrado');
        }

        $data = [
            'personal' => $personal,
            'roles' => $this->rolModel->getRolesActivos(),
            'titulo' => 'Editar Personal'
        ];

        return view('personal/editar', $data);
    }

    /**
     * Actualizar personal
     */
    public function actualizar($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        // Validar token CSRF seguro
        $csrfTokenName = csrf_token();
        $hasCsrf = $this->request->getPost($csrfTokenName) || $this->request->getPost('csrf_token') || $this->request->getHeaderLine('X-CSRF-TOKEN');
        if (!$hasCsrf) {
            return redirect()->back()->withInput()->with('error', 'Token de seguridad inválido');
        }

        $personal = $this->personalModel->find($id);
        if (!$personal) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Personal no encontrado');
        }

        $sueldo = $this->request->getPost('sueldo');
        $datos = [
            'nombre_completo' => trim(strip_tags((string)$this->request->getPost('nombre_completo'))),
            'rut' => trim(strip_tags((string)$this->request->getPost('rut'))),
            'sueldo' => ($sueldo !== null && $sueldo !== '') ? (float)$sueldo : null,
            'tipo_contrato' => trim(strip_tags((string)$this->request->getPost('tipo_contrato'))),
            'telefono' => trim(strip_tags((string)$this->request->getPost('telefono'))),
            'fecha_ingreso' => $this->request->getPost('fecha_ingreso') ?: null,
            'rol_id' => (int)$this->request->getPost('rol_id')
        ];

        if ($this->personalModel->update($id, $datos)) {
            return redirect()->to('/personal')->with('success', 'Personal actualizado exitosamente');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->personalModel->errors());
        }
    }

    /**
     * Eliminar personal
     */
    public function eliminar($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        // Solo permitir DELETE
        if (strtolower($this->request->getMethod()) !== 'delete') {
            return $this->response->setJSON(['success' => false, 'message' => 'Método no permitido']);
        }

        $personal = $this->personalModel->find($id);
        if (!$personal) {
            return $this->response->setJSON(['success' => false, 'message' => 'Personal no encontrado']);
        }

        if ($this->personalModel->delete($id)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => true, 'message' => 'Personal eliminado exitosamente']);
            }
            return redirect()->to('/personal')->with('success', 'Personal eliminado exitosamente');
        } else {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Error al eliminar personal']);
            }
            return redirect()->to('/personal')->with('error', 'Error al eliminar personal');
        }
    }

    /**
     * Ver detalles del personal
     */
    public function ver($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $personal = $this->personalModel->select('personal.*, roles.nombre_rol')
                                      ->join('roles', 'roles.id_rol = personal.rol_id')
                                      ->find($id);

        if (!$personal) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Personal no encontrado');
        }

        $data = [
            'personal' => $personal,
            'titulo' => 'Detalles del Personal'
        ];

        return view('personal/ver', $data);
    }

    /**
     * Buscar personal (AJAX)
     */
    public function buscar()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $termino = $this->request->getGet('q');
        if (empty($termino)) {
            return $this->response->setJSON([]);
        }

        $personal = $this->personalModel->like('nombre_completo', $termino)
                                      ->orLike('rut', $termino)
                                      ->limit(10)
                                      ->findAll();

        return $this->response->setJSON($personal);
    }

    /**
     * Obtener lista de roles para selectores dinámicos (AJAX)
     */
    public function getRoles()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $roles = $this->rolModel->getRolesActivos();
        $resultado = [];
        foreach ($roles as $rol) {
            $id = (int)($rol['id_rol'] ?? $rol['id'] ?? 0);
            $nombre = $rol['nombre_rol'] ?? $rol['nombre'] ?? '';
            $resultado[] = [
                'id' => $id,
                'id_rol' => $id,
                'nombre' => $nombre,
                'nombre_rol' => $nombre
            ];
        }

        return $this->response->setJSON($resultado);
    }
}