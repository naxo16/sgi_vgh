<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Home extends BaseController
{
    protected $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        return view('login');
    }

    public function menu()
    {
        // Verificar si el usuario está autenticado
        if (!session()->get('usuario_logueado')) {
            return redirect()->to('/');
        }
        
        return view('menu');
    }

    public function login()
    {
        return view('login');
    }

    public function authenticate()
    {
        try {
            // Verificar que sea una petición POST
            if (strtolower($this->request->getMethod()) !== 'post') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Método no permitido'
                ]);
            }

            // Obtener y sanitizar datos de entrada
            $username = trim(strip_tags((string)$this->request->getPost('usuario')));
            $password = (string)$this->request->getPost('clave');

            // Validar que los campos no estén vacíos
            if ($username === '' || $password === '') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Usuario y contraseña son obligatorios'
                ]);
            }

            // Intentar autenticar con la base de datos
            $usuario = $this->usuarioModel->autenticar($username, $password);

            if ($usuario) {
                // Crear sesión segura
                $sessionData = [
                    'usuario_logueado' => true,
                    'usuario_id' => $usuario['id_usuario'],
                    'username' => $usuario['username'],
                    'rol_id' => $usuario['rol_id'],
                    'nombre_rol' => $usuario['nombre_rol'],
                    'nombre_completo' => $usuario['nombre_completo'] ?? $usuario['username']
                ];

                session()->set($sessionData);

                // Regenerar ID de sesión por seguridad
                session()->regenerate();

                return $this->response->setJSON([
                    'success' => true,
                    'message' => '¡Acceso autorizado!',
                    'redirect' => base_url('menu')
                ]);
            } else {
                // Agregar un pequeño delay para prevenir ataques de fuerza bruta
                sleep(1);
                
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Usuario o contraseña incorrectos'
                ]);
            }
        } catch (\Throwable $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error en autenticación: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    public function logout()
    {
        // Destruir sesión
        session()->destroy();
        
        return redirect()->to('/');
    }
}
