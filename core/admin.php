<?php
/**
 * Common admin functionality for flatout
 */

/**
 * Get file information based on the requested path
 */
function getFileInfo($requestedPath) {
    $dataDir = __DIR__ . '/../data/';
    
    // Remove leading slash and split path
    $path = ltrim($requestedPath, '/');
    $pathParts = explode('/', $path);
    
    // Extract first part as the data file name
    $dataFile = isset($pathParts[0]) ? $pathParts[0] : '';
    
    // If no extension, assume json
    if (!pathinfo($dataFile, PATHINFO_EXTENSION)) {
        $dataFile .= '.json';
    }
    
    $fullPath = $dataDir . $dataFile;
    
    if (!file_exists($fullPath)) {
        return null;
    }
    
    return [
        'name' => pathinfo($dataFile, PATHINFO_FILENAME),
        'extension' => pathinfo($dataFile, PATHINFO_EXTENSION),
        'path' => $fullPath
    ];
}

/**
 * Render admin page header
 */
function renderAdminHeader($title) {
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>' . $title . ' - flatout Admin</title>
        <link rel="stylesheet" href="/site/css/admin.css">
    </head>
    <body>
        <header>
            <div class="container">
                <h1>' . $title . '</h1>
                <nav>
                    <a href="/admin/">Admin Dashboard</a>
                    <a href="/">View Site</a>
                </nav>
            </div>
        </header>
        
        <main>
            <div class="container">';
}

/**
 * Render admin page footer
 */
function renderAdminFooter() {
    echo '
            </div>
        </main>
        
        <footer>
            <div class="container">
                <p>&copy; ' . date('Y') . ' flatout Admin. All rights reserved.</p>
            </div>
        </footer>
    </body>
    </html>';
}

/**
 * Sanitize input
 */
function sanitizeInput($input) {
    return htmlspecialchars(strip_tags($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Process nested data
 */
function processNestedData($data) {
    $result = array();
    foreach ($data as $key => $value) {
        if (is_array($value)) {
            $result[$key] = processNestedData($value);
        } else {
            $result[$key] = sanitizeInput($value);
        }
    }
    return $result;
}

/**
 * Render form element based on type
 */
function renderFormElement($key, $value, $parentKey = '', $fileType = 'json') {
    $name = $parentKey ? "{$parentKey}[{$key}]" : "content[{$key}]";
    
    if (is_array($value)) {
        // Check if this is a list of items (like portfolio items)
        if ($fileType === 'json' && is_numeric_array($value)) {
            // Handle list of objects (e.g., portfolio items) with reordering support
            echo '<div class="list-container" data-list-name="' . htmlspecialchars($key) . '">';
            echo '<h3>' . ucfirst(str_replace('_', ' ', $key)) . ' <button type="button" onclick="addItem(\'' . $name . '\', \'' . htmlspecialchars($key) . '\')">Add Item</button></h3>';
            
            // Add reordering controls
            echo '<div class="reorder-controls">';
            echo '<button type="button" onclick="moveItemUp(this)">Move Up</button>';
            echo '<button type="button" onclick="moveItemDown(this)">Move Down</button>';
            echo '<button type="button" onclick="removeItem(this)">Remove</button>';
            echo '</div>';
            
            foreach ($value as $index => $item) {
                if (is_array($item)) {
                    echo '<div class="list-item" draggable="true">';
                    echo '<legend>Item ' . ($index + 1) . ' <span class="drag-handle">-move-</span></legend>';
                    foreach ($item as $subKey => $subValue) {
                        renderFormElement($subKey, $subValue, "{$name}[{$index}]", $fileType);
                    }
                    echo '</div>';
                } else {
                    echo '<div class="list-item" draggable="true">';
                    echo '<div class="form-group">';
                    echo '<label for="' . htmlspecialchars($name . '[' . $index . ']') . '">' . ucfirst(str_replace('_', ' ', $key)) . ' ' . ($index + 1) . ':</label>';
                    echo '<span class="drag-handle">-move-</span>';
                    echo '<input type="text" id="' . htmlspecialchars($name . '[' . $index . ']') . '" name="' . htmlspecialchars($name . '[' . $index . ']') . '" value="' . htmlspecialchars($item) . '">';
                    echo '</div>';
                    echo '</div>';
                }
            }
            echo '</div>';
        } else {
            // Handle associative array
            echo "<fieldset><legend>{$key}</legend>";
            foreach ($value as $subKey => $subValue) {
                renderFormElement($subKey, $subValue, $name, $fileType);
            }
            echo "</fieldset>";
        }
    } else {
        echo '<div class="form-group">';
        echo '<label for="' . htmlspecialchars($name) . '">' . ucfirst(str_replace('_', ' ', $key)) . ':</label>';
        
        // Check if it looks like a URL (for images) 
        if (preg_match('/image|url|src|link/i', $key)) {
            // Provide both URL input and file upload for images
            echo '<input type="url" id="' . htmlspecialchars($name) . '" name="' . htmlspecialchars($name) . '" value="' . htmlspecialchars($value) . '">';
            echo '<div class="media-upload-section" style="margin-top: 10px;">';
            echo '<label for="upload_' . htmlspecialchars($name) . '">Upload new image:</label>';
            echo '<input type="file" id="upload_' . htmlspecialchars($name) . '" name="upload_' . $name . '" accept="image/*">';
            echo '<button type="button" onclick="uploadMedia(\'upload_' . htmlspecialchars($name) . '\', \'' . htmlspecialchars($name) . '\')">Upload & Use</button>';
            echo '</div>';
        } 
        // Check if it's likely text content
        elseif (preg_match('/description|content|text|desc|body|summary/i', $key)) {
            echo '<textarea id="' . htmlspecialchars($name) . '" name="' . htmlspecialchars($name) . '" rows="3">' . htmlspecialchars($value) . '</textarea>';
        } 
        // Default to text input
        else {
            echo '<input type="text" id="' . htmlspecialchars($name) . '" name="' . htmlspecialchars($name) . '" value="' . htmlspecialchars($value) . '">';
        }
        echo '</div>';
    }
}

/**
 * Check if an array is numeric (list) rather than associative
 */
function is_numeric_array($array) {
    if (!is_array($array)) {
        return false;
    }
    return array_keys($array) === range(0, count($array) - 1);
}

/**
 * Handle form submission
 */
function handleFormSubmission($filePath) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $jsonData = $_POST['content'] ?? array();
        $processedData = array();
        
        foreach ($jsonData as $key => $value) {
            if (is_array($value)) {
                $processedData[$key] = processNestedData($value);
            } else {
                $processedData[$key] = sanitizeInput($value);
            }
        }
        
        file_put_contents($filePath, json_encode($processedData, JSON_PRETTY_PRINT));
        
        // Redirect to prevent resubmission
        $currentUrl = $_SERVER['REQUEST_URI'];
        $separator = strpos($currentUrl, '?') !== false ? '&' : '?';
        header('Location: ' . $currentUrl . $separator . 'saved=1');
        exit;
    }
}

/**
 * Render the main admin page
 */
function renderAdminDashboard() {
    $dataDir = __DIR__ . '/../data/';
    $files = array_diff(scandir($dataDir), array('.', '..'));
    
    renderAdminHeader('Admin Dashboard');
    
    if (isset($_GET['saved']) && $_GET['saved'] == '1') {
        echo '<div style="color: green; padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; margin-bottom: 1rem; border-radius: 0.375rem;">Content saved successfully!</div>';
    }
    
    echo '<h2>Manage Site Content</h2><ul>';
    
    foreach ($files as $file) {
        $pathinfo = pathinfo($file);
        $filename = $pathinfo['filename'];
        // Create URL without extension
        echo '<li><a href="' . $filename . '/">' . $filename . ' (' . $pathinfo['extension'] . ')</a></li>';
    }
    
    echo '<li><a href="upload.php">Manage Media</a></li>';
    echo '</ul>';
    
    renderAdminFooter();
}
?>