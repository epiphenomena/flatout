<?php
// Get the file to edit from the query parameter
$file = $_GET['file'] ?? '';
$dataDir = __DIR__ . '/../../data/';

if (!$file || !file_exists($dataDir . $file)) {
    header('HTTP/1.0 404 Not Found');
    die('File not found');
}

$filePath = $dataDir . $file;
$pathinfo = pathinfo($file);
$extension = $pathinfo['extension'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($extension === 'json') {
        $jsonData = $_POST['content'] ?? array();
        // Process the form data into JSON
        $processedData = array();
        foreach ($jsonData as $key => $value) {
            if (is_array($value)) {
                // Handle nested arrays/objects
                $processedData[$key] = processNestedData($value);
            } else {
                $processedData[$key] = sanitizeInput($value);
            }
        }
        file_put_contents($filePath, json_encode($processedData, JSON_PRETTY_PRINT));
    } elseif ($extension === 'md') {
        $content = $_POST['content_md'] ?? '';
        file_put_contents($filePath, sanitizeInput($content));
    }
    
    // Redirect to prevent resubmission
    header('Location: ?file=' . urlencode($file));
    exit;
}

// Load the data
if ($extension === 'json') {
    $data = json_decode(file_get_contents($filePath), true);
} elseif ($extension === 'md') {
    $data = file_get_contents($filePath);
}

function sanitizeInput($input) {
    // Basic sanitization - in production, implement more robust filtering
    return htmlspecialchars(strip_tags($input), ENT_QUOTES, 'UTF-8');
}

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

function renderFormElement($key, $value, $parentKey = '') {
    $name = $parentKey ? "{$parentKey}[{$key}]" : "content[{$key}]";
    
    if (is_array($value)) {
        echo "<fieldset><legend>{$key}</legend>";
        foreach ($value as $subKey => $subValue) {
            renderFormElement($subKey, $subValue, $name);
        }
        echo "</fieldset>";
    } else {
        echo '<div class="form-group">';
        echo '<label for="' . htmlspecialchars($name) . '">' . ucfirst(str_replace('_', ' ', $key)) . ':</label>';
        if ($key === 'description' || $key === 'content' || strpos($key, 'text') !== false) {
            echo '<textarea id="' . htmlspecialchars($name) . '" name="' . htmlspecialchars($name) . '">' . htmlspecialchars($value) . '</textarea>';
        } else {
            echo '<input type="text" id="' . htmlspecialchars($name) . '" name="' . htmlspecialchars($name) . '" value="' . htmlspecialchars($value) . '">';
        }
        echo '</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit <?php echo htmlspecialchars($file); ?> - flatout Admin</title>
    <link rel="stylesheet" href="../../site/css/admin.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Edit <?php echo htmlspecialchars($file); ?></h1>
            <nav>
                <a href="../">Admin Dashboard</a>
                <a href="../../">View Site</a>
            </nav>
        </div>
    </header>
    
    <main>
        <div class="container">
            <form method="post" action="">
                <?php if ($extension === 'json' && is_array($data)): ?>
                    <?php foreach ($data as $key => $value): ?>
                        <?php renderFormElement($key, $value); ?>
                    <?php endforeach; ?>
                <?php elseif ($extension === 'md'): ?>
                    <div class="form-group">
                        <label for="content_md">Content:</label>
                        <textarea id="content_md" name="content_md" rows="20" cols="80"><?php echo htmlspecialchars($data); ?></textarea>
                    </div>
                <?php endif; ?>
                
                <button type="submit">Save Changes</button>
            </form>
        </div>
    </main>
    
    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> flatout Admin. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>