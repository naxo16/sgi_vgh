<?php
require __DIR__ . '/../vendor/autoload.php';

echo "=== TEST: EDITAR LABOR CON INSUMOS ===\n\n";

// Configuración
$baseUrl = 'http://localhost/sgi_vgh';
$cookieFile = __DIR__ . '/cookies.txt';

// Crear cURL session
$ch = curl_init();
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);

// 1. Login
echo "1. Login...\n";
curl_setopt($ch, CURLOPT_URL, "$baseUrl/login");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'username' => 'admin_vgh',
    'password' => '123456'
]));
$loginResponse = curl_exec($ch);
$loginCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
echo "   HTTP Code: $loginCode\n";

if ($loginCode == 200 || $loginCode == 302 || $loginCode == 303) {
    echo "   ✅ OK\n\n";
} else {
    echo "   ❌ ERROR\n";
    curl_close($ch);
    exit(1);
}

// 2. Obtener una labor con insumos
echo "2. Obteniendo labor con insumos...\n";
curl_setopt($ch, CURLOPT_URL, "$baseUrl/labores/listar");
curl_setopt($ch, CURLOPT_POST, false);
$listResponse = curl_exec($ch);
$labores = json_decode($listResponse, true);

$laborConInsumos = null;
if (isset($labores['data']) && is_array($labores['data'])) {
    foreach ($labores['data'] as $labor) {
        if (isset($labor['cantidad_insumos']) && $labor['cantidad_insumos'] > 0) {
            $laborConInsumos = $labor;
            break;
        }
    }
}

if (!$laborConInsumos) {
    echo "   ⚠️  No se encontró labor con insumos, usando la primera labor\n";
    $laborConInsumos = $labores['data'][0] ?? null;
}

if (!$laborConInsumos) {
    echo "   ❌ ERROR: No hay labores en la BD\n";
    curl_close($ch);
    exit(1);
}

$laborId = $laborConInsumos['id_labor'];
echo "   Labor ID: $laborId\n";
echo "   Fecha: {$laborConInsumos['fecha_labor']}\n";
echo "   Insumos actuales: {$laborConInsumos['cantidad_insumos']}\n\n";

// 3. Obtener datos de la labor para editar
echo "3. Obteniendo datos de la labor para editar...\n";
curl_setopt($ch, CURLOPT_URL, "$baseUrl/labores/editar/$laborId");
curl_setopt($ch, CURLOPT_POST, false);
$editResponse = curl_exec($ch);
$editCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
echo "   HTTP Code: $editCode\n";

if ($editCode == 200) {
    echo "   ✅ Página de edición cargada\n\n";
} else {
    echo "   ❌ ERROR al cargar página de edición\n";
    curl_close($ch);
    exit(1);
}

// 4. Extraer CSRF token
preg_match('/<meta name="csrf-token-name" content="([^"]+)"/', $editResponse, $csrfNameMatch);
preg_match('/<meta name="csrf-token-value" content="([^"]+)"/', $editResponse, $csrfValueMatch);

$csrfName = $csrfNameMatch[1] ?? 'csrf_token_name';
$csrfValue = $csrfValueMatch[1] ?? '';

echo "4. Preparando actualización...\n";
echo "   CSRF Name: $csrfName\n";
echo "   CSRF Token: " . substr($csrfValue, 0, 20) . "...\n\n";

// 5. Actualizar labor modificando cantidad de insumo
echo "5. Actualizando labor con insumo modificado...\n";

$postData = [
    $csrfName => $csrfValue,
    'fecha_labor' => $laborConInsumos['fecha_labor'],
    'personal_id' => $laborConInsumos['id_personal'],
    'sector_id' => $laborConInsumos['id_sector'],
    'tipo_labor' => 'Labor actualizada - TEST',
    'descripcion_labor' => 'Descripción actualizada desde script de prueba',
    'observaciones' => 'Observaciones de prueba',
    'insumos' => [
        0 => [
            'insumo_id' => 1, // Fertilizante Orgánico
            'cantidad_utilizada' => 15.50
        ],
        1 => [
            'insumo_id' => 2, // Herbicida Selectivo
            'cantidad_utilizada' => 3.25
        ]
    ]
];

curl_setopt($ch, CURLOPT_URL, "$baseUrl/labores/actualizar/$laborId");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
$updateResponse = curl_exec($ch);
$updateCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

echo "   HTTP Code: $updateCode\n";

if ($updateCode == 302 || $updateCode == 303) {
    echo "   ✅ Labor actualizada (redirect a /labores)\n\n";
} else {
    echo "   ⚠️  Respuesta inesperada\n";
    echo "   Respuesta: " . substr($updateResponse, 0, 500) . "\n\n";
}

// 6. Verificar que los insumos se actualizaron
echo "6. Verificando insumos actualizados...\n";

$db = \Config\Database::connect();
$query = $db->table('labores_insumos')
            ->select('id_insumo, cantidad')
            ->where('id_labor', $laborId)
            ->get();

$insumosActualizados = $query->getResultArray();

echo "   Insumos encontrados: " . count($insumosActualizados) . "\n";
foreach ($insumosActualizados as $insumo) {
    echo "   - Insumo ID {$insumo['id_insumo']}: cantidad = {$insumo['cantidad']}\n";
}

if (count($insumosActualizados) == 2) {
    echo "\n   ✅ Cantidad correcta de insumos\n";
    
    $fertilizante = array_filter($insumosActualizados, fn($i) => $i['id_insumo'] == 1)[0] ?? null;
    $herbicida = array_filter($insumosActualizados, fn($i) => $i['id_insumo'] == 2)[1] ?? null;
    
    if ($fertilizante && abs($fertilizante['cantidad'] - 15.50) < 0.01) {
        echo "   ✅ Fertilizante con cantidad correcta (15.50)\n";
    } else {
        echo "   ❌ Fertilizante con cantidad incorrecta\n";
    }
    
    if ($herbicida && abs($herbicida['cantidad'] - 3.25) < 0.01) {
        echo "   ✅ Herbicida con cantidad correcta (3.25)\n";
    } else {
        echo "   ❌ Herbicida con cantidad incorrecta\n";
    }
} else {
    echo "\n   ❌ ERROR: Cantidad incorrecta de insumos\n";
}

curl_close($ch);

echo "\n=== FIN ===\n";
