<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once __DIR__ . '/core/template.php';

echo "About to render page...\n";

try {
    $data = loadSiteData();
    echo "Data loaded\n";
    
    echo "Attempting to render subpage...\n";
    ob_start();
    renderPage('subpage', $data);
    $output = ob_get_clean();
    
    echo "Page rendered successfully!\n";
    echo "Output length: " . strlen($output) . " characters\n";
    echo "First 500 chars:\n" . substr($output, 0, 500) . "\n";
    
} catch (Exception $e) {
    echo "Exception caught: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
} catch (Error $e) {
    echo "Error caught: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
?>