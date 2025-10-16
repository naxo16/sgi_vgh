<?php
/**
 * Script de prueba para diagnosticar el problema de eliminación de sectores
 */

// Simular la eliminación de un sector con ID 1
$id_sector = 1; // Cambia este ID por uno válido en tu BD

echo "=== TEST ELIMINACIÓN DE SECTOR ===\n\n";

// Cargar CodeIgniter
require_once dirname(__DIR__) . '/app/Config/Paths.php';
$paths = new Config\Paths();
require_once $paths->systemDirectory . '/Boot.php';
exit(CodeIgniter\Boot::bootCommand(getcwd()));
