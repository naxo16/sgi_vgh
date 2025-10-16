<?php
/**
 * Test: Verificar páginas Ver y Editar
 */

echo "=== TEST: VER Y EDITAR LABOR ===\n\n";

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

// Obtener una labor
echo "2. Obteniendo labor para probar...\n";
$ch = curl_init("$baseUrl/labores/listar");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEFILE => $cookieFile
]);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
if (empty($data['data'])) {
    die("   No hay labores para probar\n");
}

$laborId = $data['data'][0]['id_labor'];
echo "   Labor ID: $laborId\n";
echo "   Descripción: {$data['data'][0]['descripcion_labor']}\n\n";

// Test Ver
echo "3. Probando página VER (labores/ver/$laborId)...\n";
$ch = curl_init("$baseUrl/labores/ver/$laborId");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEFILE => $cookieFile
]);
$verHtml = curl_exec($ch);
$verCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "   HTTP Code: $verCode\n";

if ($verCode == 200) {
    // Verificar que contenga elementos esperados
    $checks = [
        'Detalles de la Labor' => strpos($verHtml, 'Detalles de la Labor') !== false,
        'Fecha de Labor' => strpos($verHtml, 'Fecha de Labor') !== false || strpos($verHtml, 'fecha_labor') !== false,
        'Personal' => strpos($verHtml, 'Personal') !== false || strpos($verHtml, 'nombre_completo') !== false,
        'Sin errores PHP' => strpos($verHtml, 'Parse error') === false && strpos($verHtml, 'Fatal error') === false
    ];
    
    echo "   Verificaciones:\n";
    foreach ($checks as $name => $passed) {
        echo "      " . ($passed ? '✅' : '❌') . " $name\n";
    }
    
    if (strpos($verHtml, 'error') !== false && strpos($verHtml, 'Parse error') !== false) {
        echo "\n   ⚠️  Se detectaron errores en la página:\n";
        preg_match('/Parse error:.*?in.*?on line \d+/s', $verHtml, $errorMatch);
        if ($errorMatch) {
            echo "      " . $errorMatch[0] . "\n";
        }
    }
} else {
    echo "   ❌ ERROR: No se pudo cargar la página\n";
}

echo "\n";

// Test Editar
echo "4. Probando página EDITAR (labores/editar/$laborId)...\n";
$ch = curl_init("$baseUrl/labores/editar/$laborId");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEFILE => $cookieFile
]);
$editarHtml = curl_exec($ch);
$editarCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "   HTTP Code: $editarCode\n";

if ($editarCode == 200) {
    // Verificar que contenga elementos esperados
    $checks = [
        'Editar Labor' => strpos($editarHtml, 'Editar Labor') !== false,
        'Formulario' => strpos($editarHtml, 'form_labor') !== false || strpos($editarHtml, '<form') !== false,
        'Campo descripcion' => strpos($editarHtml, 'descripcion_labor') !== false,
        'Campo personal' => strpos($editarHtml, 'personal_id') !== false,
        'Campo sector' => strpos($editarHtml, 'sector_id') !== false,
        'Botón actualizar' => strpos($editarHtml, 'Actualizar') !== false,
        'Sin errores PHP' => strpos($editarHtml, 'Parse error') === false && strpos($editarHtml, 'Fatal error') === false && strpos($editarHtml, 'Undefined') === false
    ];
    
    echo "   Verificaciones:\n";
    foreach ($checks as $name => $passed) {
        echo "      " . ($passed ? '✅' : '❌') . " $name\n";
    }
    
    if (strpos($editarHtml, 'error') !== false || strpos($editarHtml, 'Undefined') !== false) {
        echo "\n   ⚠️  Posibles problemas detectados:\n";
        
        // Buscar errores PHP
        if (preg_match('/Parse error:.*?in.*?on line \d+/s', $editarHtml, $errorMatch)) {
            echo "      Parse Error: " . $errorMatch[0] . "\n";
        }
        
        // Buscar undefined variables
        if (preg_match_all('/Undefined (?:variable|array key): (\w+)/', $editarHtml, $matches)) {
            echo "      Variables no definidas: " . implode(', ', array_unique($matches[1])) . "\n";
        }
    }
} else {
    echo "   ❌ ERROR: No se pudo cargar la página\n";
}

echo "\n";

// Resumen
echo "=== RESUMEN ===\n";
if ($verCode == 200 && $editarCode == 200) {
    echo "✅ Ambas páginas se cargan correctamente\n";
    echo "\nPrueba manual recomendada:\n";
    echo "1. Ve a: $baseUrl/labores\n";
    echo "2. Haz clic en el ícono de 'ojo' (Ver) de cualquier labor\n";
    echo "3. Haz clic en el ícono de 'lápiz' (Editar) de cualquier labor\n";
    echo "4. En Editar, modifica algún campo y guarda\n";
} else {
    echo "❌ Hay problemas con las páginas:\n";
    if ($verCode != 200) echo "   - Ver: HTTP $verCode\n";
    if ($editarCode != 200) echo "   - Editar: HTTP $editarCode\n";
}

echo "\n=== FIN ===\n";
