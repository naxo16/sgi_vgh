<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== DIAGNÓSTICO ===" . "<br><br>";

echo "PHP Version: " . PHP_VERSION . "<br>";
echo "Carpeta actual: " . __DIR__ . "<br><br>";

// Verificar rutas
$pathsFile = __DIR__ . '/../app/Config/Paths.php';
echo "Paths.php existe: " . (file_exists($pathsFile) ? 'SÍ' : 'NO') . "<br>";
echo "Ruta completa: " . $pathsFile . "<br><br>";

// Verificar vendor
$vendorAutoload = __DIR__ . '/../vendor/autoload.php';
echo "vendor/autoload.php existe: " . (file_exists($vendorAutoload) ? 'SÍ' : 'NO') . "<br>";
echo "Ruta completa: " . $vendorAutoload . "<br><br>";

// Verificar .env
$envFile = __DIR__ . '/../.env';
echo ".env existe: " . (file_exists($envFile) ? 'SÍ' : 'NO') . "<br>";
echo "Ruta .env: " . $envFile . "<br><br>";

// Intentar cargar Paths
if (file_exists($pathsFile)) {
    try {
        require $pathsFile;
        echo "Paths.php cargado correctamente<br>";
        
        $paths = new Config\Paths();
        echo "systemDirectory: " . $paths->systemDirectory . "<br>";
        
        $bootFile = $paths->systemDirectory . '/Boot.php';
        echo "Boot.php existe: " . (file_exists($bootFile) ? 'SÍ' : 'NO') . "<br>";
        echo "Ruta Boot.php: " . $bootFile . "<br>";
        
    } catch (Exception $e) {
        echo "ERROR: " . $e->getMessage() . "<br>";
    }
}
?>