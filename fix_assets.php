<?php
$buildDir = __DIR__ . '/public/build';
$assetsDir = $buildDir . '/assets';
$manifestPath = $buildDir . '/manifest.json';

if (!file_exists($manifestPath)) {
    die("Manifest not found at $manifestPath\n");
}

$manifest = json_decode(file_get_contents($manifestPath), true);
if (!$manifest) {
    die("Failed to decode manifest\n");
}

$updatedManifest = [];
$renamedCount = 0;

foreach ($manifest as $key => $entry) {
    if (isset($entry['file'])) {
        $originalFile = $entry['file']; // e.g., assets/Home-XYZ.js
        $originalPath = $buildDir . '/' . $originalFile;
        
        $lowerFile = strtolower($originalFile); // e.g., assets/home-xyz.js
        $lowerPath = $buildDir . '/' . $lowerFile;
        
        // Update entry
        $entry['file'] = $lowerFile;
        
        // Rename file on disk if it exists and is different (and strictly upper/lower case diff)
        if ($originalFile !== $lowerFile && file_exists($originalPath)) {
            if (rename($originalPath, $lowerPath)) {
                echo "Renamed: $originalFile -> $lowerFile\n";
                $renamedCount++;
            } else {
                echo "Failed to rename: $originalFile\n";
            }
        } elseif ($originalFile !== $lowerFile && !file_exists($originalPath) && file_exists($lowerPath)) {
             echo "Already renamed: $originalFile -> $lowerFile\n";
        }
        
        // Also check arrays like 'css'
        if (isset($entry['css'])) {
            $newCss = [];
            foreach ($entry['css'] as $cssFile) {
                $lowerCss = strtolower($cssFile);
                $originalCssPath = $buildDir . '/' . $cssFile;
                $lowerCssPath = $buildDir . '/' . $lowerCss;
                
                if ($cssFile !== $lowerCss && file_exists($originalCssPath)) {
                     rename($originalCssPath, $lowerCssPath);
                     echo "Renamed CSS: $cssFile -> $lowerCss\n";
                }
                $newCss[] = $lowerCss;
            }
            $entry['css'] = $newCss;
        }

    }
    $updatedManifest[$key] = $entry;
}

file_put_contents($manifestPath, json_encode($updatedManifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
echo "Updated manifest with $renamedCount renames.\n";
