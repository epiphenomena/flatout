<?php
include_once __DIR__ . '/core/template.php';

echo "Testing template processing step by step...\n";

$data = loadSiteData();
echo "Loaded data keys: " . implode(', ', array_keys($data)) . "\n";

echo "\nSample site data keys: " . implode(', ', array_keys($data['site'])) . "\n";
echo "Site title: " . ($data['site']['site_title'] ?? 'NOT FOUND') . "\n";

$templateDir = __DIR__ . '/site/templates/';
$header = file_get_contents($templateDir . 'header.php');
echo "\nOriginal header template (first 200 chars): " . substr($header, 0, 200) . "...\n";

// Process just the header with the site data
$header = processTemplate($header, $data['site']);
echo "\nProcessed header (first 200 chars): " . substr($header, 0, 200) . "...\n";

// Check for {{site_title}} specifically
if (strpos($header, '{{site_title}}') !== false) {
    echo "\nERROR: {{site_title}} was not replaced in the header\n";
} else {
    echo "\nOK: {{site_title}} was replaced in the header\n";
}
?>