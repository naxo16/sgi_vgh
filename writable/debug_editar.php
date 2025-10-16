<?php
$baseUrl = 'http://localhost/sgi_vgh';
$cookieFile = __DIR__ . '/test_cookies.txt';

// Login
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

echo "Login response:\n";
$lines = explode("\n", $response);
foreach ($lines as $line) {
    if (stripos($line, 'cookie') !== false || stripos($line, 'session') !== false) {
        echo "  $line\n";
    }
}
echo "\n";

// Obtener labor ID
$ch = curl_init("$baseUrl/labores/listar");
curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_COOKIEFILE => $cookieFile]);
$response = curl_exec($ch);
curl_close($ch);
$data = json_decode($response, true);
$laborId = $data['data'][0]['id_labor'] ?? 1;

echo "Probando editar labor $laborId...\n\n";

// Intentar editar CON seguimiento de redirect
$ch = curl_init("$baseUrl/labores/editar/$laborId");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEFILE => $cookieFile,
    CURLOPT_HEADER => true,
    CURLOPT_FOLLOWLOCATION => false  // No seguir automáticamente
]);
$html = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpCode\n";

if ($httpCode >= 300 && $httpCode < 400) {
    if (preg_match('/Location: (.+)/', $html, $match)) {
        echo "Redirect to: " . trim($match[1]) . "\n";
    }
}

// Buscar mensajes de error
if (preg_match('/error["\']:\s*["\']([^"\']+)/', $html, $match)) {
    echo "Error message: {$match[1]}\n";
}

echo "\nCookies guardadas:\n";
$cookies = file_get_contents($cookieFile);
echo substr($cookies, 0, 500) . "\n";

