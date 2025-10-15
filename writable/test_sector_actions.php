<?php
// Script de prueba rápido: obtiene un sector y hace una petición HTTP DELETE (o POST) simulada
// Nota: este script asume que la app está corriendo en http://localhost/sgi_vgh/

try {
    $env = parse_ini_file(__DIR__ . '/../.env');
    $host = $env['database.default.hostname'] ?? '127.0.0.1';
    $user = $env['database.default.username'] ?? 'postgres';
    $pass = $env['database.default.password'] ?? '';
    $db = $env['database.default.database'] ?? 'sgi_vgh';
    $port = $env['database.default.port'] ?? '5432';

    $dsn = "pgsql:host={$host};port={$port};dbname={$db}";
    $pdo = new PDO($dsn, $user, $pass);
    $stmt = $pdo->query('SELECT id_sector, nombre_sector FROM sectores ORDER BY id_sector LIMIT 1');
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        echo "No se encontró sector en la tabla.\n";
        exit(1);
    }
    echo "Primer sector: {$row['id_sector']} - {$row['nombre_sector']}\n";

    $id = $row['id_sector'];
    $base = 'http://localhost/sgi_vgh/';

    // Intentaremos eliminar con POST (simulando un formulario)
        // We'll perform a login to obtain session cookie, then fetch the edit page to extract CSRF token.
        $cookieFile = sys_get_temp_dir() . '/sgi_vgh_cookies.txt';
    
        // 1) Login (adjust path if your app uses different auth endpoint)
        $loginUrl = $base . 'authenticate';
        $loginData = json_encode(['usuario' => 'admin', 'clave' => 'admin']);
    
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $loginUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $loginData);
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
        $loginResp = curl_exec($ch);
        $loginInfo = curl_getinfo($ch);
        curl_close($ch);
    
        echo "Login HTTP code: {$loginInfo['http_code']}\n";
        echo "Login body: {$loginResp}\n";
    
        if ($loginInfo['http_code'] >= 400) {
            echo "Login failed, aborting.\n";
            exit(1);
        }
    
        // 2) Fetch edit page to extract CSRF token (meta[name="csrf-token"] or hidden input)
        $editUrl = $base . "sectores/editar/{$id}";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $editUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
        $editHtml = curl_exec($ch);
        $editInfo = curl_getinfo($ch);
        curl_close($ch);
    
        echo "GET edit page code: {$editInfo['http_code']}\n";
    
        if ($editInfo['http_code'] >= 400) {
            echo "Failed to fetch edit page, aborting.\n";
            exit(1);
        }
    
        // Extract CSRF token and field name (prefer hidden input with name containing 'csrf')
        $csrfToken = null;
        $csrfFieldName = null;

        // 1) Hidden input with name containing 'csrf' and a value
        if (preg_match('/<input[^>]+name=["\']([^"\']*csrf[^"\']*)["\'][^>]*value=["\']([^"\']*)["\'][^>]*>/i', $editHtml, $m2)) {
            $csrfFieldName = $m2[1];
            $csrfToken = $m2[2];
            echo "Found CSRF hidden input: name={$csrfFieldName}\n";
        }

        // 2) If not found, try meta tag
        if (!$csrfToken && preg_match('/<meta[^>]*name=["\']csrf-token["\'][^>]*content=["\']([^"\']+)["\']/i', $editHtml, $m)) {
            $csrfToken = $m[1];
            echo "Found CSRF token in meta.\n";
        }

        // 3) If we have token but no field name, try to deduce the field name
        if (!$csrfFieldName && preg_match('/<input[^>]+name=["\']([^"\']*csrf[^"\']*)["\'][^>]*>/i', $editHtml, $m3)) {
            $csrfFieldName = $m3[1];
            echo "Found CSRF field name in input: {$csrfFieldName}\n";
        }
    
        // 3) Send delete request using POST with _method=DELETE and CSRF header/field if found
        $deleteUrl = $base . "sectores/eliminar/{$id}";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $deleteUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        $postFields = ['_method' => 'DELETE'];
        if ($csrfToken) {
            // Try sending as header and form field to cover both cases
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Accept: application/json',
                'X-CSRF-TOKEN: ' . $csrfToken,
            ]);
            // Include token in fields using detected field name if available, otherwise fallback to generic
            if ($csrfFieldName) {
                $postFields[$csrfFieldName] = $csrfToken;
            } else {
                $postFields['csrf_test_name'] = $csrfToken;
            }
        } else {
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);
        }
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
        $resp = curl_exec($ch);
        $info = curl_getinfo($ch);
        curl_close($ch);
    
        echo "DELETE (POST) response code: {$info['http_code']}\n";
        echo "Body: {$resp}\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
