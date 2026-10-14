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
        
        $db = \Config\Database::connect();

        // 1. Métricas Principales (KPIs)
        $totalTrabajadores = $db->table('personal')->countAllResults();
        $totalLabores = $db->table('labores')->countAllResults();
        $totalSectores = $db->table('sectores')->countAllResults();
        $totalInsumos = $db->table('insumos')->countAllResults();

        // Consumo total en pesos
        $resConsumo = $db->query("
            SELECT COALESCE(SUM(li.cantidad * i.precio_unitario), 0) as total_consumo
            FROM labores_insumos li
            JOIN insumos i ON i.id_insumo = li.id_insumo
        ")->getRowArray();
        $totalConsumo = (float)($resConsumo['total_consumo'] ?? 0);

        // 2. Gráfico 1: Labores por mes (últimos meses)
        $resLaboresMes = $db->query("
            SELECT TO_CHAR(fecha_labor, 'YYYY-MM') as ym, TO_CHAR(fecha_labor, 'Mon') as mes, count(*) as cantidad
            FROM labores
            GROUP BY ym, mes
            ORDER BY ym ASC
            LIMIT 6
        ")->getResultArray();

        $chartLaboresLabels = [];
        $chartLaboresData = [];
        $mesesTraduccion = [
            'Jan' => 'Ene', 'Feb' => 'Feb', 'Mar' => 'Mar', 'Apr' => 'Abr',
            'May' => 'May', 'Jun' => 'Jun', 'Jul' => 'Jul', 'Aug' => 'Ago',
            'Sep' => 'Sep', 'Oct' => 'Oct', 'Nov' => 'Nov', 'Dec' => 'Dic'
        ];
        foreach ($resLaboresMes as $row) {
            $mesKey = trim($row['mes']);
            $chartLaboresLabels[] = $mesesTraduccion[$mesKey] ?? $mesKey;
            $chartLaboresData[] = (int)$row['cantidad'];
        }

        // 3. Gráfico 2: Distribución de Personal por Contrato
        $resPersonalContrato = $db->query("
            SELECT COALESCE(NULLIF(tipo_contrato, ''), 'Indefinido') as tipo_contrato, count(*) as cantidad
            FROM personal
            GROUP BY tipo_contrato
            ORDER BY cantidad DESC
        ")->getResultArray();

        $chartWorkersLabels = [];
        $chartWorkersData = [];
        foreach ($resPersonalContrato as $row) {
            $chartWorkersLabels[] = $row['tipo_contrato'];
            $chartWorkersData[] = (int)$row['cantidad'];
        }

        // 4. Actividad Reciente (últimas 5 labores reales)
        $actividadesRecientes = $db->query("
            SELECT l.tipo_labor, l.fecha_labor, p.nombre_completo, s.nombre_sector
            FROM labores l
            LEFT JOIN personal p ON p.id_personal = l.id_personal
            LEFT JOIN sectores s ON s.id_sector = l.id_sector
            ORDER BY l.fecha_labor DESC, l.id_labor DESC
            LIMIT 5
        ")->getResultArray();

        $data = [
            'titulo'               => 'Dashboard Principal',
            'subtitulo'            => 'Resumen de operaciones y estado agronómico en terreno',
            'totalTrabajadores'    => $totalTrabajadores,
            'totalLabores'         => $totalLabores,
            'totalSectores'        => $totalSectores,
            'totalInsumos'         => $totalInsumos,
            'totalConsumo'         => $totalConsumo,
            'chartLaboresLabels'   => $chartLaboresLabels,
            'chartLaboresData'     => $chartLaboresData,
            'chartWorkersLabels'   => $chartWorkersLabels,
            'chartWorkersData'     => $chartWorkersData,
            'actividadesRecientes' => $actividadesRecientes
        ];

        return view('menu', $data);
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
