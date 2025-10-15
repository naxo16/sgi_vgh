<?php
echo "PHP funciona: " . phpversion() . "<br>";
echo "Carpeta actual: " . __DIR__ . "<br>";
echo "Archivo .env existe: " . (file_exists(__DIR__ . '/../.env') ? 'SÍ' : 'NO') . "<br>";
echo "Carpeta vendor existe: " . (is_dir(__DIR__ . '/../vendor') ? 'SÍ' : 'NO') . "<br>";
echo "Carpeta writable existe: " . (is_dir(__DIR__ . '/../writable') ? 'SÍ' : 'NO') . "<br>";
echo "Permisos writable: " . (is_writable(__DIR__ . '/../writable') ? 'SÍ' : 'NO') . "<br>";

// Intenta leer el .env
$envPath = __DIR__ . '/../.env';
if (file_exists($envPath)) {
    echo "Contenido .env (primeras 5 líneas):<br><pre>";
    $lines = file($envPath);
    foreach (array_slice($lines, 0, 25) as $line) {
        echo htmlspecialchars($line);
    }
    echo "</pre>";
}
?>