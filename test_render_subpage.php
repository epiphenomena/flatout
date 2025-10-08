<?php
// Enable error reporting to see what might be causing the 500 error
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once __DIR__ . '/core/template.php';

try {
    // Load site data
    $data = loadSiteData();
    
    // Render the subpage
    renderPage('subpage', $data);
    echo "\n<!-- Subpage rendered successfully -->\n";
} catch (Exception $e) {
    echo "\n<!-- Error occurred: " . $e->getMessage() . " -->\n";
    echo "\n<!-- Error trace: " . $e->getTraceAsString() . " -->\n";
}
?>