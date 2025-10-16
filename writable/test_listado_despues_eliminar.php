<?php
/**
 * Test: Verificar listado después de eliminar
 */

echo "=== TEST: LISTADO DESPUÉS DE ELIMINAR ===\n\n";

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
echo "   OK\n\n";

// Listar ANTES de eliminar
echo "2. Listando labores ANTES de eliminar...\n";
$ch = curl_init("$baseUrl/labores/listar");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEFILE => $cookieFile
]);
$response1 = curl_exec($ch);
curl_close($ch);

$data1 = json_decode($response1, true);
$totalAntes = count($data1['data'] ?? []);
echo "   Total labores ANTES: $totalAntes\n";
if ($totalAntes > 0) {
    echo "   Primeras 3 labores:\n";
    foreach (array_slice($data1['data'], 0, 3) as $i => $labor) {
        echo "      {$labor['id_labor']}: {$labor['nombre_personal']} - {$labor['descripcion_labor']}\n";
    }
}
echo "\n";

if ($totalAntes == 0) {
    echo "No hay labores para probar la eliminación\n";
    exit;
}

// Obtener CSRF
echo "3. Obteniendo token CSRF...\n";
$ch = curl_init("$baseUrl/labores");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEFILE => $cookieFile
]);
$html = curl_exec($ch);
curl_close($ch);

preg_match('/<meta name="csrf-token" content="([^"]+)"/', $html, $matches);
$csrfToken = $matches[1] ?? '';
echo "   Token OK\n\n";

// Eliminar primera labor
$laborId = $data1['data'][0]['id_labor'];
echo "4. Eliminando labor ID $laborId...\n";
$ch = curl_init("$baseUrl/labores/eliminar/$laborId");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_COOKIEFILE => $cookieFile,
    CURLOPT_HTTPHEADER => [
        'X-CSRF-TOKEN: ' . $csrfToken,
        'X-Requested-With: XMLHttpRequest'
    ]
]);
$deleteResponse = curl_exec($ch);
curl_close($ch);

$deleteResult = json_decode($deleteResponse, true);
echo "   Resultado: " . ($deleteResult['success'] ? 'ÉXITO' : 'ERROR') . "\n";
echo "   Mensaje: {$deleteResult['message']}\n\n";

// Listar DESPUÉS de eliminar (sin filtros, como hace la UI)
echo "5. Listando labores DESPUÉS de eliminar (sin filtros)...\n";
$ch = curl_init("$baseUrl/labores/listar");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEFILE => $cookieFile
]);
$response2 = curl_exec($ch);
curl_close($ch);

$data2 = json_decode($response2, true);
$totalDespues = count($data2['data'] ?? []);
echo "   Total labores DESPUÉS: $totalDespues\n";
echo "   Diferencia: " . ($totalAntes - $totalDespues) . " (esperado: 1)\n\n";

if ($totalDespues > 0) {
    echo "   Todas las labores retornadas:\n";
    foreach ($data2['data'] as $labor) {
        echo "      {$labor['id_labor']}: {$labor['nombre_personal']} - " . substr($labor['descripcion_labor'], 0, 40) . "\n";
    }
    echo "\n";
    
    // Verificar que la eliminada no esté
    $encontrada = false;
    foreach ($data2['data'] as $labor) {
        if ($labor['id_labor'] == $laborId) {
            $encontrada = true;
            break;
        }
    }
    
    if ($encontrada) {
        echo "❌ ERROR: La labor eliminada ($laborId) AÚN APARECE en el listado\n";
    } else {
        echo "✅ CORRECTO: La labor eliminada ($laborId) NO aparece en el listado\n";
    }
    
    // Verificar conteo
    if (($totalAntes - $totalDespues) == 1) {
        echo "✅ CORRECTO: El conteo disminuyó en 1\n";
    } else {
        echo "❌ ERROR: El conteo no es correcto\n";
    }
}

echo "\n=== FIN ===\n";
