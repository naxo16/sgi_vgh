<?php
// Script de prueba: login -> listar -> intentar crear labor (usa CURL)
// Ejecutar desde la terminal: php writable/test_labores_api.php

$base = 'http://localhost/sgi_vgh/';

function curl_exec_json($url, $method = 'GET', $data = null, $cookies = null) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_HEADER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);

    $headers = [
        'X-Requested-With: XMLHttpRequest',
        'Accept: application/json'
    ];

    if ($data) {
        $json = json_encode($data);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
        $headers[] = 'Content-Type: application/json';
    }

    if ($cookies) {
        curl_setopt($ch, CURLOPT_COOKIE, $cookies);
    }

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $resp = curl_exec($ch);
    $info = curl_getinfo($ch);
    curl_close($ch);

    // separar headers y body
    $headerSize = $info['header_size'];
    $header = substr($resp, 0, $headerSize);
    $body = substr($resp, $headerSize);

    return ['info' => $info, 'header' => $header, 'body' => $body];
}

echo "== Login (admin/admin) ==\n";
$login = curl_exec_json($base . 'authenticate', 'POST', ['usuario' => 'admin', 'clave' => 'admin']);
print_r(['http_code' => $login['info']['http_code'], 'body' => substr($login['body'],0,500)]);

// extraer cookies de headers
$cookies = '';
foreach (explode("\n", $login['header']) as $line) {
    if (stripos($line, 'Set-Cookie:') === 0) {
        $parts = explode(':', $line, 2);
        $cookie = trim($parts[1]);
        $cookie = explode(';', $cookie)[0];
        if ($cookies) $cookies .= '; ';
        $cookies .= $cookie;
    }
}

echo "Cookies obtenidas: $cookies\n";

echo "== Listar labores (AJAX) ==\n";
$list = curl_exec_json($base . 'labores/listar?pagina=1', 'GET', null, $cookies);
print_r(['http_code' => $list['info']['http_code'], 'body' => substr($list['body'],0,1000)]);

// Intentar obtener token CSRF cargando la vista de crear labor (para obtener meta)
echo "== Obtener vista crear (para token) ==\n";
$crear = curl_exec_json($base . 'labores/crear', 'GET', null, $cookies);
print_r(['http_code' => $crear['info']['http_code']]);

// Buscar meta csrf en el body
$metaToken = null;
if (preg_match('/<meta name="csrf-token" content="([^"]+)"/', $crear['body'], $m)) {
    $metaToken = $m[1];
}
$metaName = null;
if (preg_match('/<meta name="csrf-token-name" content="([^"]+)"/', $crear['body'], $m2)) {
    $metaName = $m2[1];
}
print_r(['metaToken' => $metaToken ? 'found' : 'not found', 'metaName' => $metaName]);

// Combinar cookies de la respuesta de crear (si hay Set-Cookie)
foreach (explode("\n", $crear['header']) as $line) {
    if (stripos($line, 'Set-Cookie:') === 0) {
        $parts = explode(':', $line, 2);
        $cookie = trim($parts[1]);
        $cookie = explode(';', $cookie)[0];
        if ($cookies) $cookies .= '; ';
        $cookies .= $cookie;
    }
}
echo "Cookies combinadas: $cookies\n";

if ($metaToken && $metaName) {
    echo "== Intentar crear labor (POST) ==\n";
    $postData = [
        $metaName => $metaToken,
        'fecha_labor' => date('Y-m-d'),
        'id_personal' => 1,
        'tipo_labor' => 'Prueba',
        'id_sector' => 1,
        'comentarios' => 'Creada por script de prueba'
    ];

    // enviar como form-urlencoded
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $base . 'labores/guardar');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    curl_setopt($ch, CURLOPT_COOKIE, $cookies);
    // incluir header X-Requested-With para que el controlador acepte la petición
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['X-Requested-With: XMLHttpRequest']);
    $resp = curl_exec($ch);
    $info = curl_getinfo($ch);
    curl_close($ch);

    print_r(['http_code' => $info['http_code'], 'body' => substr($resp,0,500)]);
    // Si hubo redirect (303), seguir y luego listar para verificar creación
    if (in_array($info['http_code'], [301,302,303,307,308])) {
        // Seguir a /labores/listar
        $check = curl_exec_json($base . 'labores/listar?pagina=1', 'GET', null, $cookies);
        $body = $check['body'];
        $found = strpos($body, 'Creada por script de prueba') !== false;
        print_r(['verify_http' => $check['info']['http_code'], 'found' => $found]);
    }
} else {
    echo "No se encontró token CSRF en la vista de creación.\n";
}

echo "\n== Fin script ==\n";
