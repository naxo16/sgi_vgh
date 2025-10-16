<?php
/**
 * Test: Eliminar labor
 */

echo "=== TEST: ELIMINAR LABOR ===\n\n";

$baseUrl = 'http://localhost/sgi_vgh';
$cookieFile = __DIR__ . '/test_cookies.txt';

// 1. Login
echo "1. Login...\n";
$ch = curl_init("$baseUrl/authenticate");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query(['usuario' => 'admin', 'clave' => 'admin']),
    CURLOPT_COOKIEJAR => $cookieFile,
    CURLOPT_COOKIEFILE => $cookieFile,
    CURLOPT_HEADER => true
]);
$response = curl_exec($ch);
curl_close($ch);
echo "   OK\n\n";

// 2. Obtener token CSRF
echo "2. Obteniendo token CSRF...\n";
$ch = curl_init("$baseUrl/labores");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEFILE => $cookieFile
]);
$html = curl_exec($ch);
curl_close($ch);

preg_match('/<meta name="csrf-token" content="([^"]+)"/', $html, $matches);
$csrfToken = $matches[1] ?? '';
echo "   Token: " . substr($csrfToken, 0, 20) . "...\n\n";

// 3. Listar labores para obtener un ID
echo "3. Obteniendo labores...\n";
$ch = curl_init("$baseUrl/labores/listar");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEFILE => $cookieFile
]);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
if (!empty($data['data'])) {
    $laborId = $data['data'][0]['id_labor'];
    echo "   Labor ID a eliminar: $laborId\n\n";
    
    // 4. Intentar eliminar
    echo "4. Intentando eliminar labor $laborId...\n";
    $ch = curl_init("$baseUrl/labores/eliminar/$laborId");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'DELETE',
        CURLOPT_COOKIEFILE => $cookieFile,
        CURLOPT_HTTPHEADER => [
            'X-CSRF-TOKEN: ' . $csrfToken,
            'X-Requested-With: XMLHttpRequest'
        ]
    ]);
    $deleteResponse = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "   HTTP Code: $httpCode\n";
    echo "   Response: $deleteResponse\n\n";
    
    $result = json_decode($deleteResponse, true);
    if ($result && $result['success']) {
        echo "✅ ELIMINACIÓN EXITOSA\n";
    } else {
        echo "❌ ERROR: " . ($result['message'] ?? 'Desconocido') . "\n";
    }
} else {
    echo "   No hay labores para eliminar\n";
}

echo "\n=== FIN ===\n";
