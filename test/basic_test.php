<?php
/**
 * Basic tests for the flatout framework
 */

// Test that the template system loads data correctly
include_once __DIR__ . '/../core/template.php';

function test_data_loading() {
    $data = loadSiteData();
    
    // Check if the site data was loaded
    if (!isset($data['site']) || !is_array($data['site'])) {
        echo "FAIL: Site data not loaded properly\n";
        return false;
    }
    
    // Check if the portfolio data was loaded and processed
    if (!isset($data['portfolio']) || !is_array($data['portfolio'])) {
        echo "FAIL: Portfolio data not loaded properly\n";
        return false;
    }
    
    if (!isset($data['portfolio_items']) || !is_string($data['portfolio_items'])) {
        echo "FAIL: Portfolio HTML not generated properly\n";
        return false;
    }
    
    // Check if the testimonials data was loaded and processed
    if (!isset($data['testimonials']) || !is_array($data['testimonials'])) {
        echo "FAIL: Testimonials data not loaded properly\n";
        return false;
    }
    
    if (!isset($data['testimonials']) || !is_string($data['testimonials'])) {
        echo "FAIL: Testimonials HTML not generated properly\n";
        return false;
    }
    
    echo "PASS: Data loading and processing works correctly\n";
    return true;
}

function test_template_rendering() {
    // Capture the output of renderPage
    ob_start();
    renderPage('home', loadSiteData());
    $output = ob_get_clean();
    
    // Basic checks on the output
    if (strpos($output, '<!DOCTYPE html>') === false) {
        echo "FAIL: Page rendering doesn't produce valid HTML\n";
        return false;
    }
    
    if (strpos($output, 'Quality Custom Displays') === false) {
        echo "FAIL: Page rendering doesn't include expected content\n";
        return false;
    }
    
    echo "PASS: Template rendering works correctly\n";
    return true;
}

// Run the tests
echo "Running basic tests for flatout framework...\n\n";

$tests_passed = 0;
$tests_total = 2;

if (test_data_loading()) {
    $tests_passed++;
}
echo "\n";

if (test_template_rendering()) {
    $tests_passed++;
}
echo "\n";

echo "Tests completed: {$tests_passed}/{$tests_total} passed\n";

if ($tests_passed === $tests_total) {
    echo "All tests passed!\n";
    exit(0);
} else {
    echo "Some tests failed!\n";
    exit(1);
}
?>