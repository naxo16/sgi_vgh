<?php
/**
 * Verificar que la labor se creó correctamente
 */

echo "=== VERIFICAR LABOR CREADA ===\n\n";

$baseUrl = 'http://localhost/sgi_vgh';
$cookieFile = __DIR__ . '/test_cookies.txt';

// Login
echo "1. Login...\n";
$ch = curl_init("$baseUrl/authenticate");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query(['usuario' => 'admin', 'clave' => 'admin']),
    CURLOPT_COOKIEJAR => $cookieFile,
    CURLOPT_COOKIEFILE => $cookieFile
]);
curl_exec($ch);
curl_close($ch);

// Obtener listado de labores
echo "2. Obteniendo listado de labores...\n";
$ch = curl_init("$baseUrl/labores/listar");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEFILE => $cookieFile
]);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "   Status: $httpCode\n\n";

$data = json_decode($response, true);

if ($data && isset($data['data']) && is_array($data['data'])) {
    echo "Total de labores: " . count($data['data']) . "\n\n";
    
    // Buscar labores con descripción de prueba
    $laboresPrueba = array_filter($data['data'], function($labor) {
        return strpos($labor['descripcion_labor'] ?? '', 'prueba automatizada') !== false;
    });
    
    if (!empty($laboresPrueba)) {
        echo "✅ LABOR DE PRUEBA ENCONTRADA:\n";
        foreach ($laboresPrueba as $labor) {
            echo "   ID: {$labor['id_labor']}\n";
            echo "   Fecha: {$labor['fecha_labor']}\n";
            echo "   Descripción: {$labor['descripcion_labor']}\n";
            echo "   Personal: {$labor['nombre_personal']}\n";
            echo "   Sector: {$labor['nombre_sector']}\n";
            echo "   Horas: {$labor['horas_trabajadas']}\n";
            echo "\n";
        }
    } else {
        echo "❌ No se encontró labor de prueba\n";
        echo "Últimas 3 labores registradas:\n";
        foreach (array_slice($data['data'], 0, 3) as $labor) {
            echo "   - ID {$labor['id_labor']}: {$labor['descripcion_labor']}\n";
        }
    }
} else {
    echo "Error al obtener labores\n";
    echo "Respuesta: $response\n";
}

echo "\n=== FIN ===\n";
