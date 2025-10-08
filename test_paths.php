<?php
// Test the file inclusion directly
echo "Testing CSS inclusion...\n";
$cssPath = __DIR__ . '/../site/css/style.css';
if (file_exists($cssPath)) {
    echo "CSS file exists at: $cssPath\n";
    echo "File size: " . filesize($cssPath) . " bytes\n";
} else {
    echo "CSS file does NOT exist at: $cssPath\n";
    echo "Looking for CSS files in site/css:\n";
    $files = glob(__DIR__ . '/../site/css/*');
    foreach ($files as $file) {
        echo "  - $file\n";
    }
}

echo "\nTesting JS inclusion...\n";
$jsPath = __DIR__ . '/../site/js/script.js';
if (file_exists($jsPath)) {
    echo "JS file exists at: $jsPath\n";
    echo "File size: " . filesize($jsPath) . " bytes\n";
} else {
    echo "JS file does NOT exist at: $jsPath\n";
    echo "Looking for JS files in site/js:\n";
    $files = glob(__DIR__ . '/../site/js/*');
    foreach ($files as $file) {
        echo "  - $file\n";
    }
}
?>