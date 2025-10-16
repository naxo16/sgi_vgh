<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class CSRFFilter implements FilterInterface
{
    /**
     * Verificar token CSRF antes de procesar la solicitud
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Solo aplicar a métodos POST, PUT, DELETE
        $method = strtoupper($request->getMethod());
        if (!in_array($method, ['POST', 'PUT', 'DELETE'])) {
            return;
        }

        // Nombre real del campo token que genera CodeIgniter
        $tokenName = function_exists('csrf_token') ? csrf_token() : 'csrf_token';

        // Verificar si es una solicitud AJAX
        if ($request->isAJAX()) {
            // Prefiere header X-CSRF-TOKEN, sino busca el campo POST con el nombre real
            $token = $request->getHeaderLine('X-CSRF-TOKEN') ?: $request->getPost($tokenName);
        } else {
            $token = $request->getPost($tokenName);
        }

        // Verificar el token CSRF
        $expected = csrf_hash();
        $passed = false;
        if (is_string($token) && is_string($expected) && hash_equals($expected, $token)) {
            $passed = true;
        }

        // Logs de depuración (no exponen el token, sólo presencia y resultado)
        $headerPresent = !empty($request->getHeaderLine('X-CSRF-TOKEN')) ? 'yes' : 'no';
        $postPresent = !empty($request->getPost(function_exists('csrf_token') ? csrf_token() : 'csrf_token')) ? 'yes' : 'no';
        log_message('debug', "CSRFFilter: headerPresent={$headerPresent}, postPresent={$postPresent}, passed=" . ($passed ? 'yes' : 'no'));

        if (!$passed) {
            if ($request->isAJAX()) {
                return service('response')
                    ->setJSON(['success' => false, 'message' => 'Token CSRF inválido'])
                    ->setStatusCode(403);
            } else {
                return redirect()->back()->with('error', 'Token de seguridad inválido');
            }
        }
    }

    /**
     * Después de procesar la solicitud
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No se necesita procesamiento posterior
    }
}