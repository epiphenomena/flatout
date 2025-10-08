<?php
// Router for PHP built-in server
// This helps route requests to the appropriate PHP files

// Check if the request path is in our routes
$request_uri = $_SERVER['REQUEST_URI'];
$path = parse_url($request_uri, PHP_URL_PATH);

// Check if it's a request for a static asset (CSS, JS, images, etc.)
$extension = pathinfo($path, PATHINFO_EXTENSION);
$static_extensions = ['css', 'js', 'png', 'jpg', 'jpeg', 'gif', 'svg', 'ico', 'woff', 'woff2', 'ttf', 'eot'];

if (in_array(strtolower($extension), $static_extensions)) {
    // If it's a static file request, try to serve it directly
    if (file_exists($_SERVER['DOCUMENT_ROOT'] . $path)) {
        return false; // Let the server handle it
    } else {
        // File doesn't exist
        http_response_code(404);
        exit;
    }
}

// Handle specific routes
if ($path === '/admin' || $path === '/admin/') {
    // Main admin dashboard
    require __DIR__ . '/admin/index.php';
    return;
} elseif ($path === '/subpage' || $path === '/subpage/') {
    require __DIR__ . '/subpage/index.php';
    return;
} elseif (preg_match('#^/admin/#', $path)) {
    // Other admin paths including subdirectories
    if (file_exists($_SERVER['DOCUMENT_ROOT'] . $path)) {
        // Serve static files if they exist
        return false;
    } else {
        // Route to admin index by default
        require __DIR__ . '/admin/index.php';
        return;
    }
} elseif (file_exists($_SERVER['DOCUMENT_ROOT'] . $path)) {
    // Serve the requested file as-is (for CSS, JS, images, etc.)
    return false;
} else {
    // For anything else that doesn't exist as a file, route to main index
    require __DIR__ . '/index.php';
    return;
}
?>