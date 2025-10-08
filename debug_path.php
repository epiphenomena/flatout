<?php
// Debug script to check path matching
$request_uri = '/admin/portfolio/';
$path = parse_url($request_uri, PHP_URL_PATH);

echo "Request URI: $request_uri\n";
echo "Parsed path: $path\n";
echo "Match pattern: " . (preg_match('#^/admin/[^/]+/?$#', $path) ? 'YES' : 'NO') . "\n";
echo "In admin array: " . (in_array($path, ['/admin/', '/admin']) ? 'YES' : 'NO') . "\n";

$path_parts = explode('/', trim($path, '/'));
echo "Path parts: " . print_r($path_parts, true) . "\n";
echo "Count: " . count($path_parts) . "\n";
echo "Part 0: " . ($path_parts[0] ?? 'N/A') . "\n";
?>