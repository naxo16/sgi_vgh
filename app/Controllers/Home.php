<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Home extends BaseController
{
    protected $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
    }

    public function index()
    {
        // Redirigir automáticamente al login
        return redirect()->to(base_url('login'));
    }

    public function login()
    {
        // Si ya está logueado, redirigir al menu
        if (session()->get('logged_in')) {
            return redirect()->to(base_url('menu'));
        }
        
        return view('login');
    }

    public function menu()
    {
        // Verificar autenticación
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('login'));
        }
        
        return view('dashboard');
    }

    public function authenticate()
    {
        // Logs de depuración
        log_message('info', '=== AUTHENTICATE LLAMADO ===');
        log_message('info', 'Método: ' . $this->request->getMethod());
        
        // Obtener el cuerpo crudo para manejar tanto POST como JSON
        $rawInput = file_get_contents('php://input');
        $json = json_decode($rawInput);
        
        // Intentar obtener credenciales de JSON o POST
        if ($json && isset($json->usuario)) {
            $usuario = $json->usuario ?? '';
            $clave = $json->clave ?? '';
        } else {
            $usuario = $this->request->getPost('usuario') ?? $this->request->getVar('usuario');
            $clave = $this->request->getPost('clave') ?? $this->request->getVar('clave');
        }

        // Validar que se recibieron credenciales
        if (empty($usuario) || empty($clave)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Usuario y contraseña son requeridos'
            ]);
        }

        // Autenticar usando el modelo de usuarios
        $usuarioData = $this->usuarioModel->autenticar($usuario, $clave);

        if ($usuarioData) {
            // Login exitoso - crear sesión
            session()->set([
                'logged_in' => true,
                'usuario_logueado' => true,  // Compatibilidad con código legacy
                'user_id' => $usuarioData['id_usuario'],
                'usuario_id' => $usuarioData['id_usuario'],  // Compatibilidad
                'username' => $usuarioData['username'],
                'nombre_completo' => $usuarioData['nombre_completo'] ?? $usuarioData['username'],
                'nombre_usuario' => $usuarioData['nombre_completo'] ?? $usuarioData['username'],  // Para el layout
                'email' => $usuarioData['email'] ?? '',
                'rol_id' => $usuarioData['rol_id'] ?? null,
                'nombre_rol' => $usuarioData['nombre_rol'] ?? 'Usuario',
                'is_active' => $usuarioData['is_active'] ?? true
            ]);

            log_message('info', 'Login exitoso para usuario: ' . $usuario);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Login exitoso',
                'redirect' => base_url('menu')
            ]);
        }

        // Login fallido
        log_message('warning', 'Intento de login fallido para usuario: ' . $usuario);
        
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Usuario o contraseña incorrectos'
        ]);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }
}