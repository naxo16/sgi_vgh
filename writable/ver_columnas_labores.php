<?php
require __DIR__ . '/../vendor/autoload.php';

$db = \Config\Database::connect();
$fields = $db->getFieldNames('labores');

echo "=== COLUMNAS DE LA TABLA LABORES ===\n";
foreach ($fields as $field) {
    echo "- $field\n";
}
echo "\n=== FIN ===\n";
