<?php
// Simple test script to GET sector list, fetch edit page, extract CSRF token and cookie, then POST update
error_reporting(E_ALL);
ini_set('display_errors', 1);

$base = 'http://localhost/sgi_vgh/public';

function http_get($url, &$headers_out = null, $cookies = [], $reqHeaders = []){
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    if (!empty($cookies)) {
        $ck = [];
        foreach ($cookies as $k=>$v) $ck[] = "$k=$v";
        curl_setopt($ch, CURLOPT_COOKIE, implode('; ', $ck));
    }
    if (!empty($reqHeaders)) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, $reqHeaders);
    }
    $resp = curl_exec($ch);
    $info = curl_getinfo($ch);
    $header = substr($resp, 0, $info['header_size']);
    $body = substr($resp, $info['header_size']);
    // parse headers
    $headers = [];
    foreach (explode("\r\n", $header) as $line) {
        if (strpos($line, ':')!==false){
            list($k,$v)=explode(':', $line,2);
            $headers[trim($k)] = trim($v);
        }
    }
    if ($headers_out!==null) $headers_out = $headers;
    curl_close($ch);
    return [$header, $body];
}

function http_post($url, $postFields, $cookies = [], $reqHeaders = []){
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
    if (!empty($cookies)) {
        $ck = [];
        foreach ($cookies as $k=>$v) $ck[] = "$k=$v";
        curl_setopt($ch, CURLOPT_COOKIE, implode('; ', $ck));
    }
    if (!empty($reqHeaders)) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, $reqHeaders);
    }
    curl_setopt($ch, CURLOPT_HEADER, true);
    $resp = curl_exec($ch);
    $info = curl_getinfo($ch);
    $header = substr($resp, 0, $info['header_size']);
    $body = substr($resp, $info['header_size']);
    curl_close($ch);
    return [$header, $body, $info['http_code']];
}

// 1) Get list of sectors via API or index page
// Authenticate first (admin/admin)
$loginPayload = json_encode(['usuario'=>'admin','clave'=>'admin']);
list($h_login, $b_login, $code_login) = http_post($base . '/authenticate', $loginPayload, [], ['Content-Type: application/json', 'X-Requested-With: XMLHttpRequest']);
// Extract cookies from login response headers (session cookie)
$sessionCookies = [];
foreach (explode("\r\n", $h_login) as $line) {
    if (stripos($line, 'Set-Cookie:')===0) {
        $cookie = trim(substr($line, strlen('Set-Cookie:')));
        $parts = explode(';', $cookie);
        $kv = explode('=', trim($parts[0]),2);
        if (count($kv)==2) $sessionCookies[$kv[0]] = $kv[1];
    }
}

echo "Login response code: $code_login\n";
echo "Login body: " . substr($b_login,0,500) . "\n";

// attempt to call /sectores/listar (the controller method listar returns JSON) using session cookie
list($h2,$b2) = http_get($base . '/sectores/listar', $h, $sessionCookies);
$sectores = json_decode($b2, true);
if (!$sectores) {
    echo "Could not get sectores JSON; response:\n".substr($b2,0,1000)."\n";
    exit(1);
}
if (isset($sectores['data']) && count($sectores['data'])>0) {
    $id = $sectores['data'][0]['id_sector'];
} elseif (is_array($sectores) && count($sectores)>0 && isset($sectores[0]['id_sector'])) {
    $id = $sectores[0]['id_sector'];
} else {
    echo "No sectores found in API response\n";
    exit(1);
}

echo "Using sector id: $id\n";

// 2) GET edit page to extract CSRF token and cookie
// GET edit page passing session cookie so token matches
list($hdr, $body) = http_get($base . '/sectores/editar/' . $id, $h, $sessionCookies);
// extract token input name/value searching for hidden input (more robust)
$name = null; $value = null;
if (preg_match_all('/<input[^>]+type=["\']?hidden["\']?[^>]*>/i', $body, $hiddenInputs)){
    foreach ($hiddenInputs[0] as $inputHtml){
        if (preg_match('/name=["\']([^"\']+)["\']/', $inputHtml, $n) && preg_match('/value=["\']([^"\']+)["\']/', $inputHtml, $v)){
            $name = $n[1]; $value = $v[1];
            // pick the one that resembles CSRF token name if possible
            if (stripos($name, 'csrf') !== false) break;
        }
    }
}
if ($name && $value) {
    echo "Found CSRF input: $name=$value\n";
} else {
    echo "Could not find input token in edit page body. Trying meta tag...\n";
    if (preg_match('/<meta name="csrf-token" content="([^"]+)">/i', $body, $mm)){
        $metaToken = $mm[1];
        echo "Found meta csrf-token: $metaToken\n";
        // meta doesn't provide name; use default name 'csrf_test_name'
        $name = 'csrf_test_name';
        $value = $metaToken;
    }
}

// extract cookies from headers (CSRF cookie usually set here)
$cookies = [];
foreach (explode("\r\n", $hdr) as $line) {
    if (stripos($line, 'Set-Cookie:')===0) {
        $cookie = trim(substr($line, strlen('Set-Cookie:')));
        $parts = explode(';', $cookie);
        $kv = explode('=', trim($parts[0]),2);
        if (count($kv)==2) $cookies[$kv[0]] = $kv[1];
    }
}
// Merge with session cookies obtained at login so we include both ci_session and csrf_cookie_name
$cookies = array_merge($sessionCookies, $cookies);
if (!empty($cookies)){
    echo "Cookies extracted (merged): \n";
    print_r($cookies);
}

// 3) POST update with token

$post = [
    $name => $value,
    'nombre_sector' => 'Prueba desde script ' . time(),
    'tipo_sector' => 'otro',
    'area_hectareas' => '1.00',
    'ubicacion' => 'Prueba',
    'descripcion' => 'Actualizado por script',
    'is_active' => '1'
];

// Try POST to guardar (create)
list($h3,$b3,$code) = http_post($base . '/sectores/guardar', $post, $cookies);

echo "POST (guardar) code: $code\n";
echo "Response headers:\n$h3\n";
echo "Response body (truncated):\n" . substr($b3,0,2000) . "\n";

// Also try actualizar for the same id
list($h4,$b4,$code2) = http_post($base . '/sectores/actualizar/' . $id, $post, $cookies);
echo "POST (actualizar) code: $code2\n";
echo "Response headers (actualizar):\n$h4\n";
echo "Response body (actualizar truncated):\n" . substr($b4,0,2000) . "\n";

echo "POST code: $code\n";
echo "Response headers:\n$h3\n";
echo "Response body (truncated):\n" . substr($b3,0,2000) . "\n";

?>