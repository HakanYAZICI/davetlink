#!/usr/bin/env php
<?php

$dir = '/home/hakanyazici/web/davetlink.tr/public_html/resources/js/Pages/Invitation';
$files = glob($dir . '/Show*.vue');

foreach ($files as $file) {
    $content = file_get_contents($file);
    
    // Pattern to match malformed props definitions
    // Looking for lines where ogMeta is on a separate line after the closing brace
    $pattern = '/(const props = defineProps\(\{\s*event: Object,\s*flowerProducts: Array\s*\}\);)\s*ogMeta: \{ type: Object, default: \(\) => \(\{\}\) \},/s';
    
    if (preg_match($pattern, $content)) {
        // Fix it by putting ogMeta inside the object
        $content = preg_replace(
            $pattern,
            'const props = defineProps({ 
    event: Object, 
    flowerProducts: Array,
    ogMeta: { type: Object, default: () => ({}) }
});',
            $content
        );
        
        file_put_contents($file, $content);
        echo "Fixed: " . basename($file) . "\n";
    }
    
    // Also check for other similar patterns
    $pattern2 = '/(const props = defineProps\(\{\s+event: Object,\s+flowerProducts: Array\s+\}\);)\s*ogMeta:/s';
    if (preg_match($pattern2, $content)) {
        echo "Need manual fix: " . basename($file) . "\n";
    }
}

echo "Done!\n";
