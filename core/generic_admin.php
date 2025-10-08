<?php
include_once __DIR__ . '/admin.php';

// Extract the data file name from the URL path
$request_path = $_SERVER['REQUEST_URI'];
$path_info = parse_url($request_path, PHP_URL_PATH);

// Remove the /admin/ prefix to get the data file name
if (strpos($path_info, '/admin/') === 0) {
    $data_file_name = substr($path_info, strlen('/admin/'));
    // Remove trailing slash if present
    $data_file_name = rtrim($data_file_name, '/');
} else {
    $data_file_name = '';
}

// If no extension is provided, assume json
if ($data_file_name && !pathinfo($data_file_name, PATHINFO_EXTENSION)) {
    $data_file_name .= '.json';
}

// Get the data file to edit
$dataDir = __DIR__ . '/../data/';
$fullPath = $dataDir . $data_file_name;

if (!file_exists($fullPath)) {
    http_response_code(404);
    die('File not found: ' . $fullPath);
}

$fileInfo = [
    'name' => pathinfo($data_file_name, PATHINFO_FILENAME),
    'extension' => pathinfo($data_file_name, PATHINFO_EXTENSION),
    'path' => $fullPath
];

// Handle form submission with file uploads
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
    
    // Handle file uploads for image fields
    foreach ($_FILES as $uploadKey => $fileInfoUpload) {
        if ($fileInfoUpload['error'] == UPLOAD_ERR_OK) {
            // Process uploaded file
            $targetDir = __DIR__ . '/../media/';
            $fileExtension = strtolower(pathinfo($fileInfoUpload['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($fileExtension, $allowedExtensions)) {
                $newFileName = uniqid() . '.' . $fileExtension;
                $targetPath = $targetDir . $newFileName;
                
                if (move_uploaded_file($fileInfoUpload['tmp_name'], $targetPath)) {
                    // Update the corresponding field in processedData
                    // The upload key is in format "upload_content[fieldname]" 
                    $fieldPath = str_replace('upload_', '', $uploadKey);
                    
                    // Update the field with the new file URL
                    updateNestedField($processedData, explode('[', str_replace(']', '', $fieldPath)), '/media/' . $newFileName);
                }
            }
        }
    }
    
    file_put_contents($fileInfo['path'], json_encode($processedData, JSON_PRETTY_PRINT));
    
    // Redirect to prevent resubmission
    $currentUrl = $_SERVER['REQUEST_URI'];
    $separator = strpos($currentUrl, '?') !== false ? '&' : '?';
    header('Location: ' . $currentUrl . $separator . 'saved=1');
    exit;
}

// Load the data
if ($fileInfo['extension'] === 'json') {
    $data = json_decode(file_get_contents($fileInfo['path']), true);
} elseif ($fileInfo['extension'] === 'md') {
    $data = file_get_contents($fileInfo['path']);
}

// Render admin page
renderAdminHeader('Edit ' . $fileInfo['name']);

if (isset($_GET['saved']) && $_GET['saved'] == '1') {
    echo '<div style="color: green; padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; margin-bottom: 1rem; border-radius: 0.375rem;">Content saved successfully!</div>';
}

echo '<form method="post" action="" enctype="multipart/form-data">';

if ($fileInfo['extension'] === 'json' && is_array($data)) {
    foreach ($data as $key => $value) {
        renderFormElement($key, $value, '', $fileInfo['extension']);
    }
} elseif ($fileInfo['extension'] === 'md') {
    echo '<div class="form-group">';
    echo '<label for="content_md">Content:</label>';
    echo '<textarea id="content_md" name="content_md" rows="20" cols="80">' . htmlspecialchars($data) . '</textarea>';
    echo '</div>';
}

echo '<button type="submit">Save Changes</button>';
echo '</form>';

// Add JavaScript for media upload functionality
echo '<script>
function uploadMedia(fileInputId, targetFieldId) {
    const fileInput = document.getElementById(fileInputId);
    const targetField = document.getElementById(targetFieldId);
    
    if (fileInput.files.length === 0) {
        alert("Please select a file to upload");
        return;
    }
    
    const formData = new FormData();
    formData.append("files", fileInput.files[0]);
    
    // This is a simplified approach, in a real implementation you might want to handle this differently
    // For now, just show an alert that file was selected
    alert("File selected. In a real implementation, this would be uploaded and the URL would be set in the field.");
}
</script>';

renderAdminFooter();

// Helper function to update nested fields in an array
function updateNestedField(&$array, $path, $value) {
    $current = &$array;
    
    for ($i = 0; $i < count($path) - 1; $i++) {
        $key = $path[$i];
        if (!isset($current[$key]) || !is_array($current[$key])) {
            $current[$key] = array();
        }
        $current = &$current[$key];
    }
    
    $finalKey = end($path);
    $current[$finalKey] = $value;
}
?>