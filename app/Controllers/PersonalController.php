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
            return null;
        }
        
        // Cambiar de 'usuario_logueado' a 'logged_in' para que coincida con el login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        
        // Verificar permisos de acceso
        if (!puede_acceder('personal')) {
            session()->setFlashdata('error', 'No tiene permisos para acceder a esta sección');
            return redirect()->to('/menu');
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

        // Headers anti-caché
        $this->response->setHeader('Cache-Control', 'no-cache, no-store, must-revalidate');
        $this->response->setHeader('Pragma', 'no-cache');
        $this->response->setHeader('Expires', '0');

        try {
            $data = [
                'personal' => $this->personalModel->getPersonalConRol(),
                'titulo' => 'Gestión de Personal',
                'seccion_activa' => 'personal',
                'puede_editar' => puede_editar('personal'),
                'puede_eliminar' => puede_eliminar('personal'),
                'puede_crear' => puede_crear('personal')
            ];
        } catch (\Exception $e) {
            // Si hay error con la BD, mostrar vista con array vacío
            $data = [
                'personal' => [],
                'titulo' => 'Gestión de Personal',
                'seccion_activa' => 'personal',
                'error' => 'Error al cargar datos: ' . $e->getMessage(),
                'puede_editar' => puede_editar('personal'),
                'puede_eliminar' => puede_eliminar('personal'),
                'puede_crear' => puede_crear('personal')
            ];
        }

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

        try {
            $data = [
                'roles' => $this->rolModel->getRolesActivos(),
                'titulo' => 'Registrar Personal'
            ];
        } catch (\Exception $e) {
            $data = [
                'roles' => [],
                'titulo' => 'Registrar Personal',
                'error' => 'Error al cargar roles: ' . $e->getMessage()
            ];
        }

        return view('personal/crear', $data);
    }

    /**
     * Guardar nuevo personal
     */
    public function guardar()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;
        
        // Verificar permisos de creación
        if (!puede_crear('personal')) {
            session()->setFlashdata('error', 'No tiene permisos para crear personal');
            return redirect()->to('/personal');
        }

        $datos = [
            'nombre_completo' => $this->request->getPost('nombre_completo'),
            'rut' => $this->request->getPost('rut'),
            'sueldo' => $this->request->getPost('sueldo'),
            'tipo_contrato' => $this->request->getPost('tipo_contrato'),
            'telefono' => $this->request->getPost('telefono'),
            'fecha_ingreso' => $this->request->getPost('fecha_ingreso'),
            'rol_id' => $this->request->getPost('rol_id')
        ];

        try {
            $idInsertado = $this->personalModel->insert($datos);
            if ($idInsertado) {
                // Registrar en auditoría
                registrar_auditoria(
                    'crear',
                    'personal',
                    $idInsertado,
                    'Registró nuevo personal: ' . $datos['nombre_completo'],
                    null,
                    $datos
                );
                
                return redirect()->to('/personal')->with('success', 'Personal registrado exitosamente');
            } else {
                return redirect()->back()->withInput()->with('errors', $this->personalModel->errors());
            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Error al guardar: ' . $e->getMessage());
        }
    }

    /**
     * Mostrar formulario de edición
     */
    public function editar($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        try {
            $personal = $this->personalModel->find($id);
            if (!$personal) {
                throw new \CodeIgniter\Exceptions\PageNotFoundException('Personal no encontrado');
            }

            // Agregar campos faltantes
            $personal['is_active'] = $personal['is_active'] ?? 1;
            $personal['created_at'] = $personal['created_at'] ?? date('Y-m-d H:i:s');
            $personal['updated_at'] = $personal['updated_at'] ?? date('Y-m-d H:i:s');

            $data = [
                'personal' => $personal,
                'roles' => $this->rolModel->getRolesActivos(),
                'titulo' => 'Editar Personal'
            ];
        } catch (\Exception $e) {
            return redirect()->to('/personal')->with('error', 'Error: ' . $e->getMessage());
        }

        return view('personal/editar', $data);
    }

    /**
     * Actualizar personal
     */
    public function actualizar($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;
        
        // Verificar permisos de edición
        if (!puede_editar('personal')) {
            session()->setFlashdata('error', 'No tiene permisos para editar personal');
            return redirect()->to('/personal');
        }

        try {
            $personal = $this->personalModel->find($id);
            if (!$personal) {
                throw new \CodeIgniter\Exceptions\PageNotFoundException('Personal no encontrado');
            }

            $datos = [
                'nombre_completo' => $this->request->getPost('nombre_completo'),
                'rut' => $this->request->getPost('rut'),
                'sueldo' => $this->request->getPost('sueldo'),
                'tipo_contrato' => $this->request->getPost('tipo_contrato'),
                'telefono' => $this->request->getPost('telefono'),
                'fecha_ingreso' => $this->request->getPost('fecha_ingreso'),
                'rol_id' => $this->request->getPost('rol_id')
            ];

            if ($this->personalModel->update($id, $datos)) {
                // Registrar en auditoría
                registrar_auditoria(
                    'editar',
                    'personal',
                    $id,
                    'Actualizó datos del personal: ' . $datos['nombre_completo'],
                    $personal,  // Datos anteriores
                    $datos      // Datos nuevos
                );
                
                return redirect()->to('/personal')->with('success', 'Personal actualizado exitosamente');
            } else {
                return redirect()->back()->withInput()->with('errors', $this->personalModel->errors());
            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Error al actualizar: ' . $e->getMessage());
        }
    }

    /**
     * Eliminar personal
     */
    public function eliminar($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;
        
        // Verificar permisos de eliminación
        if (!puede_eliminar('personal')) {
            session()->setFlashdata('error', 'No tiene permisos para eliminar personal');
            return redirect()->to('/personal');
        }

        // La ruta ya valida que sea DELETE o POST, no necesitamos validar aquí
        try {
            $personal = $this->personalModel->find($id);
            if (!$personal) {
                return redirect()->back()->with('error', 'Personal no encontrado');
            }

            if ($this->personalModel->delete($id)) {
                // Registrar en auditoría
                registrar_auditoria(
                    'eliminar',
                    'personal',
                    $id,
                    'Eliminó al personal: ' . ($personal['nombre_completo'] ?? 'ID: ' . $id),
                    $personal,  // Datos del registro eliminado
                    null
                );
                
                return redirect()->to('/personal')->with('success', 'Personal eliminado exitosamente');
            } else {
                return redirect()->back()->with('error', 'Error al eliminar personal');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Ver detalles del personal
     */
    public function ver($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        try {
            $personal = $this->personalModel->select('personal.*, roles.nombre_rol')
                                          ->join('roles', 'roles.id_rol = personal.rol_id', 'left')
                                          ->find($id);

            if (!$personal) {
                throw new \CodeIgniter\Exceptions\PageNotFoundException('Personal no encontrado');
            }

            // Agregar campos faltantes
            $personal['is_active'] = $personal['is_active'] ?? 1;
            $personal['created_at'] = $personal['created_at'] ?? date('Y-m-d H:i:s');
            $personal['updated_at'] = $personal['updated_at'] ?? date('Y-m-d H:i:s');

            $data = [
                'personal' => $personal,
                'titulo' => 'Detalles del Personal'
            ];
        } catch (\Exception $e) {
            return redirect()->to('/personal')->with('error', 'Error: ' . $e->getMessage());
        }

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

        try {
            $personal = $this->personalModel->like('nombre_completo', $termino)
                                          ->orLike('rut', $termino)
                                          ->limit(10)
                                          ->findAll();

            return $this->response->setJSON($personal);
        } catch (\Exception $e) {
            return $this->response->setJSON(['error' => $e->getMessage()]);
        }
    }

    /**
     * Obtener roles para select (AJAX)
     */
    public function getRoles()
    {
        try {
            $roles = $this->rolModel->getRolesActivos();
            return $this->response->setJSON($roles);
        } catch (\Exception $e) {
            return $this->response->setJSON(['error' => $e->getMessage()]);
        }
    }
}