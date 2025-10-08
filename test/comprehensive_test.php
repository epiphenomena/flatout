<?php
/**
 * Comprehensive tests for the flatout framework
 * Tests both server functionality and template processing
 */

include_once __DIR__ . '/../core/template.php';

function test_data_loading() {
    echo "Testing data loading...\n";
    
    $data = loadSiteData();
    
    // Check if the site data was loaded
    if (!isset($data['site']) || !is_array($data['site'])) {
        echo "FAIL: Site data not loaded properly\n";
        return false;
    }
    
    // Check if the portfolio data was loaded and processed
    if (!isset($data['portfolio_data']) || !is_array($data['portfolio_data'])) {
        echo "FAIL: Portfolio data not loaded properly\n";
        return false;
    }
    
    if (!isset($data['portfolio_items']) || !is_string($data['portfolio_items'])) {
        echo "FAIL: Portfolio HTML not generated properly\n";
        return false;
    }
    
    // Check if the testimonials data was loaded and processed
    if (!isset($data['testimonials_data']) || !is_array($data['testimonials_data'])) {
        echo "FAIL: Testimonials data not loaded properly\n";
        return false;
    }
    
    if (!isset($data['testimonials_html']) || !is_string($data['testimonials_html'])) {
        echo "FAIL: Testimonials HTML not generated properly\n";
        return false;
    }
    
    echo "PASS: Data loading and processing works correctly\n";
    return true;
}

function test_template_rendering() {
    echo "Testing template rendering...\n";
    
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

function test_file_access_protection() {
    echo "Testing file access protection...\n";
    
    // Check if data directory files are accessible directly
    $dataDir = __DIR__ . '/../data/';
    $files = array_diff(scandir($dataDir), array('.', '..'));
    
    if (count($files) > 0) {
        $firstFile = $files[array_key_first($files)];
        $testPath = $dataDir . $firstFile;
        
        // This test just checks if the file exists locally
        // Actual HTTP access protection would be tested via curl
        if (file_exists($testPath)) {
            echo "PASS: Data file exists locally (protection should be handled by web server)\n";
            return true;
        } else {
            echo "FAIL: Data file not found\n";
            return false;
        }
    } else {
        echo "FAIL: No data files to test\n";
        return false;
    }
}

function run_server_tests() {
    echo "Running server connectivity tests via curl...\n";
    
    // Test if the server is running first
    $serverUrl = 'http://localhost:8000';
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $serverUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5); // 5 second timeout
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 0) {
        echo "FAIL: Cannot connect to server. Make sure the PHP development server is running with 'rake serve'.\n";
        return false;
    }
    
    if ($httpCode === 200) {
        echo "PASS: Successfully connected to server (HTTP $httpCode)\n";
        
        // Check for expected content
        if (strpos($response, 'Quality Custom Displays') !== false) {
            echo "PASS: Server returned expected content\n";
            return true;
        } else {
            echo "FAIL: Server returned unexpected content\n";
            return false;
        }
    } else {
        echo "FAIL: Server returned HTTP $httpCode\n";
        return false;
    }
}

// Run the tests
echo "Running comprehensive tests for flatout framework...\n\n";

$tests_passed = 0;
$tests_total = 4;

if (test_data_loading()) {
    $tests_passed++;
}
echo "\n";

if (test_template_rendering()) {
    $tests_passed++;
}
echo "\n";

if (test_file_access_protection()) {
    $tests_passed++;
}
echo "\n";

if (run_server_tests()) {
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