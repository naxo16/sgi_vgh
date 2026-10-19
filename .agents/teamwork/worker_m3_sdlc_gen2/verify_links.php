<?php

$files = array_merge(
    glob('docs/celula_ti/*.md'),
    glob('docs/celula_ti/roles/*.md'),
    ['README.md', 'context.md']
);

$brokenLinks = 0;
$totalLinks = 0;
$formatErrors = 0;

foreach ($files as $f) {
    if (!file_exists($f)) {
        continue;
    }
    $content = file_get_contents($f);

    // 1. Check relative links
    preg_match_all('/\[([^\]]+)\]\(([^)]+)\)/', $content, $m);
    for ($i = 0; $i < count($m[0]); $i++) {
        $link = $m[2][$i];
        if (str_starts_with($link, 'http://') || str_starts_with($link, 'https://') || str_starts_with($link, '#')) {
            continue;
        }
        $totalLinks++;
        $target = explode('#', $link)[0];
        if (trim($target) === '') {
            continue;
        }
        $baseDir = dirname($f);
        $fullPath = realpath($baseDir . DIRECTORY_SEPARATOR . $target);
        if ($fullPath === false || !file_exists($fullPath)) {
            echo "BROKEN LINK in {$f}: [{$m[1][$i]}]({$link}) -> Target unresolved: {$baseDir}/{$target}\n";
            $brokenLinks++;
        }
    }

    // 2. Check code block delimiter balance
    $lines = explode("\n", $content);
    $inCodeBlock = false;
    foreach ($lines as $num => $line) {
        if (str_starts_with(trim($line), '```')) {
            $inCodeBlock = !$inCodeBlock;
        }
    }
    if ($inCodeBlock) {
        echo "UNCLOSED CODE BLOCK in {$f}\n";
        $formatErrors++;
    }
}

echo "========================================================\n";
echo "Documentation Audit Summary:\n";
echo "Files checked: " . count($files) . "\n";
echo "Relative links checked: {$totalLinks}\n";
echo "Broken links: {$brokenLinks}\n";
echo "Unclosed markdown blocks: {$formatErrors}\n";
echo "========================================================\n";

if ($brokenLinks === 0 && $formatErrors === 0) {
    echo "VERIFICATION PASSED: All links and markdown formats are 100% valid!\n";
    exit(0);
} else {
    echo "VERIFICATION FAILED: Issues detected.\n";
    exit(1);
}
