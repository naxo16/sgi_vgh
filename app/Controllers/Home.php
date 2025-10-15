<?php

namespace App\Controllers;

class Home extends BaseController
{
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
    // Permitir cualquier método para debug
    log_message('info', '=== AUTHENTICATE LLAMADO ===');
    log_message('info', 'Método: ' . $this->request->getMethod());
    log_message('info', 'URI: ' . $this->request->getUri());
    log_message('info', 'Content-Type: ' . $this->request->getHeaderLine('Content-Type'));
    
    // Obtener el cuerpo crudo
    $rawInput = file_get_contents('php://input');
    log_message('info', 'Raw input: ' . $rawInput);
    
    // Intentar parsear como JSON
    $json = json_decode($rawInput);
    log_message('info', 'JSON parseado: ' . json_encode($json));
    
    if (!$json) {
        // Si no es JSON, intentar obtener de POST normal
        $usuario = $this->request->getPost('usuario') ?? $this->request->getVar('usuario');
        $clave = $this->request->getPost('clave') ?? $this->request->getVar('clave');
        
        log_message('info', 'Usando POST/GET - Usuario: ' . $usuario);
    } else {
        $usuario = $json->usuario ?? '';
        $clave = $json->clave ?? '';
        
        log_message('info', 'Usando JSON - Usuario: ' . $usuario);
    }

    if (empty($usuario) || empty($clave)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Usuario y contraseña son requeridos'
        ]);
    }

    // Validación
    if ($usuario === 'admin' && $clave === 'admin') {
        session()->set([
            'logged_in' => true,
            'nombre_usuario' => 'Administrador',
            'usuario' => $usuario,
            'user_id' => 1
        ]);

        log_message('info', 'Login exitoso');

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Login exitoso',
            'redirect' => base_url('menu')
        ]);
    }

    return $this->response->setJSON([
        'success' => false,
        'message' => 'Usuario o contraseña incorrectos'
    ]);

        // Obtener datos
        $json = $this->request->getJSON();
        
        if (!$json) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No se recibieron datos'
            ]);
        }

        $usuario = $json->usuario ?? '';
        $clave = $json->clave ?? '';

        if (empty($usuario) || empty($clave)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Usuario y contraseña son requeridos'
            ]);
        }

        // Validación (credenciales de prueba)
        if ($usuario === 'admin' && $clave === 'admin') {
            session()->set([
                'logged_in' => true,
                'nombre_usuario' => 'Administrador',
                'usuario' => $usuario,
                'user_id' => 1
            ]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Login exitoso',
                'redirect' => base_url('menu')
            ]);
        }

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