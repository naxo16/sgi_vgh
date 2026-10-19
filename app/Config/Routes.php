<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/login', 'Home::login');
$routes->get('/menu', 'Home::menu');
$routes->post('/authenticate', 'Home::authenticate');
$routes->get('/logout', 'Home::logout');

// Soporte global preflight CORS para navegadores y peticiones asíncronas
$routes->options('(:any)', static function () {
    return service('response')->setStatusCode(204);
});

// Rutas de depuración (desactivar en producción)
// Rutas de depuración (solo en desarrollo)
if (env('APP_ENV', 'production') === 'development') {
    $routes->group('debug', function($routes) {
        $routes->get('usuarios', 'DebugController::usuarios');
        $routes->match(['GET', 'POST'], 'reset-password', 'DebugController::resetPassword');
        $routes->match(['GET', 'POST'], 'usuario-con-hash', 'DebugController::usuarioConHash');
        $routes->match(['GET', 'POST'], 'verificar-password', 'DebugController::verificarPassword');
    });
}

// Rutas para Personal
$routes->group('personal', function($routes) {
    $routes->get('/', 'PersonalController::index');
    $routes->get('listar', 'PersonalController::listar');
    $routes->get('crear', 'PersonalController::crear');
    $routes->post('guardar', 'PersonalController::guardar', ['filter' => 'csrf']);
    $routes->get('editar/(:num)', 'PersonalController::editar/$1');
    $routes->post('actualizar/(:num)', 'PersonalController::actualizar/$1', ['filter' => 'csrf']);
    $routes->delete('eliminar/(:num)', 'PersonalController::eliminar/$1', ['filter' => 'csrf']);
    $routes->get('ver/(:num)', 'PersonalController::ver/$1');
    $routes->get('buscar', 'PersonalController::buscar');
    $routes->get('getRoles', 'PersonalController::getRoles');
});

// Rutas para Labores
$routes->group('labores', function($routes) {
    $routes->get('/', 'LaborController::index');
    $routes->get('listar', 'LaborController::listar');
    $routes->get('crear', 'LaborController::crear');
    $routes->post('guardar', 'LaborController::guardar', ['filter' => 'csrf']);
    $routes->get('editar/(:num)', 'LaborController::editar/$1');
    $routes->post('actualizar/(:num)', 'LaborController::actualizar/$1', ['filter' => 'csrf']);
    $routes->delete('eliminar/(:num)', 'LaborController::eliminar/$1', ['filter' => 'csrf']);
    $routes->get('ver/(:num)', 'LaborController::ver/$1');
    $routes->get('filtrar-fecha', 'LaborController::filtrarPorFecha');
    $routes->get('reporte', 'LaborController::reporte');
});

// Rutas para Sectores
$routes->group('sectores', function($routes) {
    $routes->get('/', 'SectorController::index');
    $routes->get('listar', 'SectorController::listar');
    $routes->get('crear', 'SectorController::crear');
    $routes->post('guardar', 'SectorController::guardar', ['filter' => 'csrf']);
    $routes->get('editar/(:num)', 'SectorController::editar/$1');
    $routes->post('actualizar/(:num)', 'SectorController::actualizar/$1', ['filter' => 'csrf']);
    $routes->delete('eliminar/(:num)', 'SectorController::eliminar/$1', ['filter' => 'csrf']);
    $routes->get('ver/(:num)', 'SectorController::ver/$1');
    $routes->get('buscar', 'SectorController::buscar');
    $routes->get('activos', 'SectorController::getSectoresActivos');
    $routes->get('api/listar', 'SectorController::listarApi');
    $routes->get('api/estadisticas', 'SectorController::estadisticasApi');
    $routes->get('estadisticas', 'SectorController::estadisticasApi');
});

// Rutas para Insumos
$routes->group('insumos', function($routes) {
    $routes->get('/', 'InsumoController::index');
    $routes->get('listar', 'InsumoController::listar');
    $routes->get('crear', 'InsumoController::crear');
    $routes->post('guardar', 'InsumoController::guardar', ['filter' => 'csrf']);
    $routes->get('editar/(:num)', 'InsumoController::editar/$1');
    $routes->post('actualizar/(:num)', 'InsumoController::actualizar/$1', ['filter' => 'csrf']);
    $routes->delete('eliminar/(:num)', 'InsumoController::eliminar/$1', ['filter' => 'csrf']);
    $routes->get('ver/(:num)', 'InsumoController::ver/$1');
    $routes->get('buscar', 'InsumoController::buscar');
    $routes->get('activos', 'InsumoController::getInsumosActivos');
    $routes->get('por-unidad', 'InsumoController::getInsumosPorUnidad');
    $routes->get('reporte', 'InsumoController::reporte');
});

// Rutas API para Insumos
$routes->group('api/insumos', function($routes) {
    $routes->post('/', 'InsumoController::listarApi');
    $routes->get('estadisticas', 'InsumoController::estadisticasApi');
    $routes->post('movimiento-stock', 'InsumoController::movimientoStockApi');
    $routes->delete('(:num)', 'InsumoController::eliminarApi/$1');
    $routes->post('validar-codigo', 'InsumoController::validarCodigoApi');
    $routes->post('movimiento/(:num)', 'InsumoController::movimientoApi/$1');
});

// Rutas para Usuarios
$routes->group('usuarios', function($routes) {
    $routes->get('/', 'UsuarioController::index');
    $routes->get('crear', 'UsuarioController::crear');
    $routes->post('guardar', 'UsuarioController::guardar', ['filter' => 'csrf']);
    $routes->get('editar/(:num)', 'UsuarioController::editar/$1');
    $routes->match(['POST', 'PUT'], 'actualizar/(:num)', 'UsuarioController::actualizar/$1', ['filter' => 'csrf']);
    $routes->delete('eliminar/(:num)', 'UsuarioController::eliminar/$1', ['filter' => 'csrf']);
    $routes->get('ver/(:num)', 'UsuarioController::ver/$1');
    $routes->post('cambiarEstado/(:num)', 'UsuarioController::cambiarEstado/$1', ['filter' => 'csrf']);
    $routes->post('resetPassword/(:num)', 'UsuarioController::resetPassword/$1', ['filter' => 'csrf']);
    $routes->get('buscar', 'UsuarioController::buscar');
});