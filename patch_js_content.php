<?php
$dir = __DIR__ . '/public/build/assets';
$files = scandir($dir);
$assets = [];

// 1. Collect all valid asset filenames (which are now lowercase)
foreach ($files as $file) {
    if ($file === '.' || $file === '..') continue;
    $assets[] = $file;
}

echo "Found " . count($assets) . " assets.\n";

// 2. Iterate through all JS files and patch content
$patchedCount = 0;
foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) !== 'js') continue;
    
    $path = $dir . '/' . $file;
    $content = file_get_contents($path);
    $originalContent = $content;
    
    foreach ($assets as $assetName) {
        $content = str_ireplace($assetName, $assetName, $content);
    }
    
    if ($content !== $originalContent) {
        file_put_contents($path, $content);
        $patchedCount++;
        echo "Patched references in: $file\n";
    }
}

echo "Total files patched: $patchedCount\n";
