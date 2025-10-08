<?php
include_once __DIR__ . '/core/template.php';

echo "Attempting to render subpage...\n";

// Load site data
$data = loadSiteData();

echo "Data loaded. Available keys: " . implode(', ', array_keys($data)) . "\n";

// Check if subpage data exists in flattened format
$flattenedData = array();
foreach ($data as $key => $value) {
    if (is_array($value)) {
        if ($key === 'portfolio_items' || $key === 'testimonials_html') {
            $flattenedData[$key] = $value;
        } else {
            foreach ($value as $subKey => $subValue) {
                $flattenedData[$subKey] = $subValue;
            }
        }
    } else {
        $flattenedData[$key] = $value;
    }
}

echo "Flattened data keys: " . implode(', ', array_keys($flattenedData)) . "\n";
echo "Subpage title available: " . (isset($flattenedData['subpage_title']) ? 'YES' : 'NO') . "\n";
echo "Subpage content available: " . (isset($flattenedData['subpage_content']) ? 'YES' : 'NO') . "\n";

// Try to manually render the subpage to see if there are errors
$templateDir = __DIR__ . '/site/templates/';
$subpageContent = @file_get_contents($templateDir . 'subpage.php');

if ($subpageContent === false) {
    echo "ERROR: Could not load subpage template\n";
} else {
    echo "Subpage template loaded successfully\n";
    
    // Try processing just the subpage content with flattened data
    try {
        $processedSubpage = processTemplate($subpageContent, $flattenedData);
        echo "Subpage content processed successfully\n";
        echo "First 200 chars: " . substr($processedSubpage, 0, 200) . "...\n";
    } catch (Exception $e) {
        echo "ERROR processing subpage: " . $e->getMessage() . "\n";
    }
}
?>