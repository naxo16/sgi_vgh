<?php
/**
 * Script de prueba automática para crear labor
 * Simula el flujo completo: login → obtener CSRF → crear labor
 */

echo "=== PRUEBA AUTOMÁTICA: CREAR LABOR ===\n\n";

$baseUrl = 'http://localhost/sgi_vgh';
$cookieFile = __DIR__ . '/test_cookies.txt';

// Limpiar cookies anteriores
if (file_exists($cookieFile)) {
    unlink($cookieFile);
}

// PASO 1: Login
echo "1. Realizando login...\n";
$ch = curl_init("$baseUrl/authenticate");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query([
        'usuario' => 'admin',
        'clave' => 'admin'
    ]),
    CURLOPT_COOKIEJAR => $cookieFile,
    CURLOPT_COOKIEFILE => $cookieFile,
    CURLOPT_HEADER => true,
    CURLOPT_FOLLOWLOCATION => false
]);

$loginFullResponse = curl_exec($ch);
$loginCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$loginHeaderSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
curl_close($ch);

$loginHeaders = substr($loginFullResponse, 0, $loginHeaderSize);
$loginResponse = substr($loginFullResponse, $loginHeaderSize);

echo "   Status: $loginCode\n";
echo "   Response: " . substr($loginResponse, 0, 200) . "...\n";

// Verificar si hay sesión creada
if (preg_match('/Set-Cookie: ci_session=([^;]+)/', $loginHeaders, $sessionMatch)) {
    echo "   Sesión creada: " . substr($sessionMatch[1], 0, 30) . "...\n";
}
echo "\n";

if ($loginCode != 200 && $loginCode != 303) {
    die("ERROR: Login falló con código $loginCode\n");
}

// PASO 2: Obtener CSRF token desde la página de crear
echo "2. Obteniendo token CSRF desde /labores/crear...\n";
$ch = curl_init("$baseUrl/labores/crear");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEFILE => $cookieFile,
    CURLOPT_COOKIEJAR => $cookieFile,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HEADER => true
]);

$crearFullResponse = curl_exec($ch);
$crearCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$crearHeaderSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
curl_close($ch);

$crearHeaders = substr($crearFullResponse, 0, $crearHeaderSize);
$crearHtml = substr($crearFullResponse, $crearHeaderSize);

echo "   Status: $crearCode\n";

// Verificar si mantuvo la sesión
if (preg_match('/Set-Cookie: ci_session=([^;]+)/', $crearHeaders, $sessionMatch)) {
    echo "   Nueva sesión: " . substr($sessionMatch[1], 0, 30) . "...\n";
}

// Extraer tokens CSRF
preg_match('/<meta name="csrf-token" content="([^"]+)"/', $crearHtml, $tokenMatch);
preg_match('/<meta name="csrf-token-name" content="([^"]+)"/', $crearHtml, $nameMatch);
preg_match('/<input[^>]*name="([^"]*csrf[^"]*)"[^>]*value="([^"]+)"/', $crearHtml, $inputMatch);

$csrfToken = $tokenMatch[1] ?? '';
$csrfName = $nameMatch[1] ?? 'csrf_test_name';

if (empty($csrfToken) && !empty($inputMatch[1])) {
    $csrfName = $inputMatch[1];
    $csrfToken = $inputMatch[2];
}

echo "   CSRF Name: $csrfName\n";
echo "   CSRF Token: " . substr($csrfToken, 0, 20) . "...\n\n";

if (empty($csrfToken)) {
    echo "WARNING: No se encontró token CSRF\n\n";
}

// PASO 3: Intentar crear una labor
echo "3. Enviando POST a /labores/guardar...\n";

$postData = [
    $csrfName => $csrfToken,
    'fecha_labor' => date('Y-m-d'),
    'personal_id' => '2',
    'sector_id' => '1',
    'descripcion_labor' => 'Labor de prueba automatizada desde script',
    'observaciones' => 'Observaciones de prueba',
    'horas_trabajadas' => '2.5'
];

echo "   Datos enviados:\n";
foreach ($postData as $key => $value) {
    if ($key === $csrfName) {
        echo "      $key: " . substr($value, 0, 20) . "...\n";
    } else {
        echo "      $key: $value\n";
    }
}
echo "\n";

$ch = curl_init("$baseUrl/labores/guardar");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query($postData),
    CURLOPT_COOKIEFILE => $cookieFile,
    CURLOPT_COOKIEJAR => $cookieFile,
    CURLOPT_HEADER => true,
    CURLOPT_FOLLOWLOCATION => false
]);

$fullResponse = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
curl_close($ch);

$headers = substr($fullResponse, 0, $headerSize);
$body = substr($fullResponse, $headerSize);

echo "=== RESULTADO ===\n";
echo "HTTP Code: $httpCode\n\n";

echo "Headers:\n";
echo $headers . "\n";

echo "Body:\n";
if (strlen($body) > 500) {
    echo substr($body, 0, 500) . "\n...(truncado)\n";
} else {
    echo $body . "\n";
}

// Si es un redirect, seguirlo para ver el mensaje
if ($httpCode >= 300 && $httpCode < 400) {
    echo "\n4. Siguiendo redirect...\n";
    preg_match('/Location: (.+)/', $headers, $locationMatch);
    $redirectUrl = trim($locationMatch[1] ?? '');
    
    if ($redirectUrl) {
        // Si es relativa, convertir a absoluta
        if (strpos($redirectUrl, 'http') !== 0) {
            $redirectUrl = $baseUrl . $redirectUrl;
        }
        
        echo "   Redirect URL: $redirectUrl\n";
        
        $ch = curl_init($redirectUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_COOKIEFILE => $cookieFile,
            CURLOPT_HEADER => false
        ]);
        
        $redirectBody = curl_exec($ch);
        $redirectCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        echo "   Status: $redirectCode\n";
        
        // Buscar mensajes de éxito o error
        if (preg_match('/success["\']:\s*["\']([^"\']+)/', $redirectBody, $successMatch)) {
            echo "   Mensaje de éxito: {$successMatch[1]}\n";
        }
        if (preg_match('/error["\']:\s*["\']([^"\']+)/', $redirectBody, $errorMatch)) {
            echo "   Mensaje de error: {$errorMatch[1]}\n";
        }
    }
}

echo "\n=== FIN DE LA PRUEBA ===\n";
