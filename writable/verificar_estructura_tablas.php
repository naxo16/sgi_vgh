<?php
// Script para verificar estructura de tablas
require_once dirname(__DIR__) . '/vendor/autoload.php';

$db = \Config\Database::connect();

echo "=== ESTRUCTURA DE TABLAS ===\n\n";

// Verificar tabla personal
echo "TABLA PERSONAL:\n";
$query = $db->query("
    SELECT column_name, data_type, is_nullable
    FROM information_schema.columns
    WHERE table_name = 'personal'
    ORDER BY ordinal_position
");
foreach ($query->getResult() as $col) {
    echo "  - {$col->column_name} ({$col->data_type})\n";
}

echo "\nTABLA LABORES:\n";
$query = $db->query("
    SELECT column_name, data_type, is_nullable
    FROM information_schema.columns
    WHERE table_name = 'labores'
    ORDER BY ordinal_position
");
foreach ($query->getResult() as $col) {
    echo "  - {$col->column_name} ({$col->data_type})\n";
}

echo "\nTABLA SECTORES:\n";
$query = $db->query("
    SELECT column_name, data_type, is_nullable
    FROM information_schema.columns
    WHERE table_name = 'sectores'
    ORDER BY ordinal_position
");
foreach ($query->getResult() as $col) {
    echo "  - {$col->column_name} ({$col->data_type})\n";
}

echo "\nTABLA INSUMOS:\n";
$query = $db->query("
    SELECT column_name, data_type, is_nullable
    FROM information_schema.columns
    WHERE table_name = 'insumos'
    ORDER BY ordinal_position
");
foreach ($query->getResult() as $col) {
    echo "  - {$col->column_name} ({$col->data_type})\n";
}
