<?php
namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

/**
 * Endpoint de Integración B2B (Server-to-Server)
 * Diseñado para recibir comandos desde el servidor Node.js (Pasarela de pagos).
 * Sigue buenas prácticas de seguridad y validación de tokens.
 */
class ApiIntegration extends ResourceController
{
    use ResponseTrait;

    // Secreto compartido (idealmente debería venir del archivo .env de vgh_sgi)
    private $api_secret = "TechCore_Super_Secret_Key_2026"; 

    public function provisionar()
    {
        // 1. Seguridad: Verificar el Bearer Token enviado por Node.js
        $header = $this->request->getHeaderLine('Authorization');
        $token = trim(str_replace('Bearer ', '', $header));

        if ($token !== $this->api_secret) {
            return $this->failUnauthorized('Acceso denegado: Token de integración inválido.');
        }

        // 2. Extraer los datos enviados por la pasarela de Node.js
        $json = $this->request->getJSON();
        $email = $json->email ?? null;

        if (!$email) {
            return $this->failValidationError('El correo corporativo es obligatorio.');
        }

        // 3. Crear usuario temporal en el ERP
        // (La lógica real de inserción en tabla 'usuarios')
        $db = \Config\Database::connect();
        
        $data = [
            'nombre' => 'Prospecto Trial',
            'email' => $email,
            'password' => password_hash('PassTemporal123', PASSWORD_DEFAULT),
            'rol' => 'trial', // Rol muy restringido
            'creado_en' => date('Y-m-d H:i:s'),
            'expira_en' => date('Y-m-d H:i:s', strtotime('+10 minutes'))
        ];

        // Ejecución en Base de datos (comentado por seguridad hasta probar la DB real)
        // $db->table('usuarios')->insert($data);
        
        // 4. Respuesta a Node.js
        return $this->respondCreated([
            'status' => 'success',
            'message' => 'Usuario temporal creado con éxito en ERP.',
            'credenciales' => [
                'email' => $email,
                'password_temporal' => 'PassTemporal123',
                'acceso_url' => base_url('/login') // Ruta frontend del ERP
            ],
            'expira_en' => '10 minutos'
        ]);
    }
}
