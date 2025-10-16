<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('login', 'Home::login');
$routes->get('menu', 'Dashboard::index');
$routes->post('authenticate', 'Home::authenticate');
$routes->get('logout', 'Home::logout');

// Ruta para Dashboard
$routes->get('dashboard', 'Dashboard::index');
$routes->get('dashboard/debug', 'Dashboard::debug'); // Temporal para debug

// Ruta temporal para setup
$routes->get('setup/crear-tabla-movimientos', 'SetupController::crearTablaMovimientos');

// Rutas para Personal (Trabajadores)
$routes->group('personal', function($routes) {
    $routes->get('/', 'PersonalController::index');
    $routes->get('listar', 'PersonalController::listar');
    $routes->get('crear', 'PersonalController::crear');
    $routes->post('guardar', 'PersonalController::guardar', ['filter' => 'csrf']);
    $routes->get('editar/(:num)', 'PersonalController::editar/$1');
    $routes->post('actualizar/(:num)', 'PersonalController::actualizar/$1', ['filter' => 'csrf']);
    $routes->delete('eliminar/(:num)', 'PersonalController::eliminar/$1', ['filter' => 'csrf']);
    $routes->post('eliminar/(:num)', 'PersonalController::eliminar/$1', ['filter' => 'csrf']); // Permitir POST también
    $routes->get('ver/(:num)', 'PersonalController::ver/$1');
    $routes->get('buscar', 'PersonalController::buscar');
    $routes->get('getRoles', 'PersonalController::getRoles');
});

// Alias para Trabajadores (apunta a Personal)
$routes->get('trabajadores', 'PersonalController::index');

// Rutas para Cuaderno de Campo (Labores)
$routes->group('labores', function($routes) {
    $routes->get('/', 'LaborController::index');
    $routes->get('listar', 'LaborController::listar');
    $routes->get('crear', 'LaborController::crear');
    $routes->post('guardar', 'LaborController::guardar', ['filter' => 'csrf']);
    $routes->get('editar/(:num)', 'LaborController::editar/$1');
    $routes->post('actualizar/(:num)', 'LaborController::actualizar/$1', ['filter' => 'csrf']);
    $routes->delete('eliminar/(:num)', 'LaborController::eliminar/$1', ['filter' => 'csrf']);
    $routes->post('eliminar/(:num)', 'LaborController::eliminar/$1', ['filter' => 'csrf']); // Soporte POST para AJAX
    $routes->get('ver/(:num)', 'LaborController::ver/$1');
    $routes->get('filtrar-fecha', 'LaborController::filtrarPorFecha');
    $routes->get('reporte', 'LaborController::reporte');
    $routes->get('exportar', 'LaborController::exportar');
    $routes->get('debug-stock', 'LaborController::debugStock'); // Temporal para depuración
});

// Alias para Cuaderno de Campo
$routes->get('cuaderno-campo', 'LaborController::index');

// Rutas para Sectores
$routes->group('sectores', function($routes) {
    $routes->get('/', 'SectorController::index');
    $routes->get('listar', 'SectorController::listar');
    $routes->get('crear', 'SectorController::crear');
    $routes->post('guardar', 'SectorController::guardar', ['filter' => 'csrf']);
    $routes->get('editar/(:num)', 'SectorController::editar/$1');
    $routes->post('actualizar/(:num)', 'SectorController::actualizar/$1', ['filter' => 'csrf']);
    $routes->delete('eliminar/(:num)', 'SectorController::eliminar/$1');
    // Algunos entornos no admiten DELETE directo desde fetch; aceptar POST también
    $routes->post('eliminar/(:num)', 'SectorController::eliminar/$1');
    $routes->get('ver/(:num)', 'SectorController::ver/$1');
    $routes->get('buscar', 'SectorController::buscar');
    $routes->get('activos', 'SectorController::getSectoresActivos');
    $routes->get('api/listar', 'SectorController::listarApi');
    $routes->get('api/estadisticas', 'SectorController::estadisticasApi');
});

// Rutas para Insumos
$routes->group('insumos', function($routes) {
    $routes->get('/', 'InsumoController::index');
    $routes->get('listar', 'InsumoController::listar');
    $routes->get('crear', 'InsumoController::crear');
    $routes->post('guardar', 'InsumoController::guardar'); // Sin filtro CSRF
    $routes->get('editar/(:num)', 'InsumoController::editar/$1');
    $routes->post('actualizar/(:num)', 'InsumoController::actualizar/$1'); // Sin filtro CSRF
    $routes->delete('eliminar/(:num)', 'InsumoController::eliminar/$1');
    $routes->post('eliminar/(:num)', 'InsumoController::eliminar/$1'); // Permitir POST también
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
    $routes->post('guardar', 'UsuarioController::guardar');
    $routes->get('editar/(:num)', 'UsuarioController::editar/$1');
    // Usar POST para actualización para facilitar formularios HTML
    $routes->post('actualizar/(:num)', 'UsuarioController::actualizar/$1');
    $routes->delete('eliminar/(:num)', 'UsuarioController::eliminar/$1');
    $routes->post('eliminar/(:num)', 'UsuarioController::eliminar/$1'); // Permitir POST también
    $routes->get('ver/(:num)', 'UsuarioController::ver/$1');
    $routes->post('cambiarEstado/(:num)', 'UsuarioController::cambiarEstado/$1');
    $routes->post('resetPassword/(:num)', 'UsuarioController::resetPassword/$1');
    $routes->get('buscar', 'UsuarioController::buscar');
});

// Alias para Roles y Usuarios
$routes->get('roles-usuarios', 'UsuarioController::index');

// Ruta temporal de migración (solo ejecutar una vez)
$routes->get('migration/ajustar-stock', 'MigrationController::ajustarStockExistente');

// Rutas para Reportes
$routes->group('reportes', function($routes) {
    $routes->get('/', 'ReporteController::index');
    $routes->get('labores', 'ReporteController::labores');
    $routes->get('insumos', 'ReporteController::insumos');
    $routes->get('personal', 'ReporteController::personal');
    $routes->get('productividad', 'ReporteController::productividad');
});