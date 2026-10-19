<?php
$files = glob(__DIR__ . '/../../../writable/logs/*.log');
$stats = [];
$byDate = [];

foreach ($files as $file) {
    $basename = basename($file);
    $lines = file($file);
    foreach ($lines as $line) {
        if (preg_match('/^(CRITICAL|ERROR|WARNING) - ([\d\-]+ \d\d:\d\d:\d\d) --> (.*)$/', $line, $matches)) {
            $level = $matches[1];
            $msg = trim($matches[3]);
            // normalize file paths in message
            $normalized = preg_replace('/ in .*$/', '', $msg);
            $normalized = preg_replace('/\[Method: [^\]]+\]/', '', $normalized);
            $normalized = trim($normalized);
            
            $stats[$level][$normalized] = ($stats[$level][$normalized] ?? 0) + 1;
            $byDate[$basename][$level][$normalized] = ($byDate[$basename][$level][$normalized] ?? 0) + 1;
        }
    }
}

echo "=== SUMMARY BY LEVEL AND MESSAGE ===\n";
foreach ($stats as $level => $msgs) {
    echo "\n--- $level ---\n";
    arsort($msgs);
    foreach ($msgs as $msg => $count) {
        echo "[$count] $msg\n";
    }
}

echo "\n=== SUMMARY BY LOG FILE (RECENT) ===\n";
krsort($byDate);
foreach ($byDate as $file => $levels) {
    echo "\n>>> $file <<<\n";
    foreach ($levels as $level => $msgs) {
        echo "  $level:\n";
        arsort($msgs);
        foreach ($msgs as $msg => $count) {
            echo "    [$count] $msg\n";
        }
    }
}
