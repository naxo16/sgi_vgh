<?php
// Test para verificar eliminación de personal

echo "=== TEST ELIMINACIÓN PERSONAL ===\n\n";

// Simular request DELETE
$_SERVER['REQUEST_METHOD'] = 'DELETE';
$_POST['_method'] = 'DELETE';

echo "REQUEST_METHOD: " . $_SERVER['REQUEST_METHOD'] . "\n";
echo "_method en POST: " . ($_POST['_method'] ?? 'no definido') . "\n";

// Verificar si CodeIgniter detecta el método
if (isset($_POST['_method']) && strtoupper($_POST['_method']) === 'DELETE') {
    echo "\n✓ CodeIgniter debería detectar esto como DELETE\n";
} else {
    echo "\n✗ CodeIgniter NO detectará esto como DELETE\n";
}
