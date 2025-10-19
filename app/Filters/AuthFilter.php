<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    /**
     * Verifica si el usuario está autenticado
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Verificar si el usuario está logueado
        if (!session()->get('logged_in')) {
            session()->setFlashdata('error', 'Debe iniciar sesión para acceder');
            return redirect()->to(base_url('login'));
        }

        // Si hay argumentos, verificar permisos específicos
        if ($arguments) {
            $seccion = $arguments[0] ?? null;
            
            if ($seccion && !puede_acceder($seccion)) {
                session()->setFlashdata('error', 'No tiene permisos para acceder a esta sección');
                return redirect()->to(base_url('menu'));
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No hacer nada después de la ejecución
    }
}
