<?php
/**
 * Shared admin utility functions for flatout
 */

include_once __DIR__ . '/admin.php';

/**
 * Display admin form for editing JSON data
 * 
 * @param string $dataFile The name of the data file to edit (without extension)
 * @param array $options Additional options for the form
 */
function displayJsonAdminForm($dataFile, $options = []) {
    $dataDir = __DIR__ . '/../data/';
    $fullPath = $dataDir . $dataFile . '.json';
    
    if (!file_exists($fullPath)) {
        http_response_code(404);
        echo "<p>File not found: $dataFile.json</p>";
        return;
    }
    
    $fileInfo = [
        'name' => $dataFile,
        'extension' => 'json',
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
    $data = json_decode(file_get_contents($fileInfo['path']), true);

    if (isset($_GET['saved']) && $_GET['saved'] == '1') {
        echo '<div style="color: green; padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; margin-bottom: 1rem; border-radius: 0.375rem;">Content saved successfully!</div>';
    }

    echo '<form method="post" action="" enctype="multipart/form-data">';

    if (is_array($data)) {
        foreach ($data as $key => $value) {
            renderFormElement($key, $value, '', $fileInfo['extension']);
        }
    }

    echo '<button type="submit">Save Changes</button>';
    echo '</form>';

    // Add JavaScript for media upload and list reordering functionality
    echo '<script>
    function uploadMedia(fileInputId, targetFieldId) {
        const fileInput = document.getElementById(fileInputId);
        const targetField = document.getElementById(targetFieldId);
        
        if (fileInput.files.length === 0) {
            alert("Please select a file to upload");
            return;
        }
        
        // This would handle the actual upload in a real implementation
        alert("File selected. In a real implementation, this would be uploaded and the URL would be set in the field.");
    }
    
    // Functions for list reordering
    function moveItemUp(element) {
        const item = element.closest(".list-item");
        const prevItem = item.previousElementSibling;
        if (prevItem) {
            item.parentNode.insertBefore(item, prevItem);
            updateItemIndices();
        }
    }
    
    function moveItemDown(element) {
        const item = element.closest(".list-item");
        const nextItem = item.nextElementSibling;
        if (nextItem) {
            item.parentNode.insertBefore(nextItem, item);
            updateItemIndices();
        }
    }
    
    function removeItem(element) {
        if (confirm("Are you sure you want to remove this item?")) {
            const item = element.closest(".list-item");
            item.remove();
            updateItemIndices();
        }
    }
    
    function addItem(listName, itemName) {
        // Find the list container
        const container = document.querySelector(`[data-list-name="${itemName}"]`);
        if (!container) return;
        
        // Create a new item element
        const newItem = document.createElement("div");
        newItem.className = "list-item";
        newItem.draggable = true;
        
        // Create legend
        const legend = document.createElement("legend");
        legend.textContent = `New ${itemName.slice(0, -1)} ${container.querySelectorAll(".list-item").length + 1} <span class="drag-handle">-move-</span>`;
        
        // Create a basic form structure for the new item (this would need to be more sophisticated in practice)
        newItem.innerHTML = `<legend>New ${itemName.slice(0, -1)} ${container.querySelectorAll(".list-item").length + 1} <span class="drag-handle">-move-</span></legend>
            <div class="form-group">
                <label>Name: <input type="text" name="${listName}[${container.querySelectorAll(".list-item").length}][title]" /></label>
            </div>
            <div class="form-group">
                <label>Description: <textarea name="${listName}[${container.querySelectorAll(".list-item").length}][description]"></textarea></label>
            </div>`;
        
        container.appendChild(newItem);
        updateItemIndices();
    }
    
    function updateItemIndices() {
        // This function would update the indices of form elements after reordering
        // Implementation would depend on the specific structure of the form
    }
    
    // Enable drag-and-drop reordering
    document.addEventListener("DOMContentLoaded", function() {
        const containers = document.querySelectorAll(".list-container");
        
        containers.forEach(container => {
            let draggedItem = null;
            
            container.addEventListener("dragstart", function(e) {
                if (e.target.classList.contains("drag-handle") || e.target.closest(".drag-handle")) {
                    draggedItem = e.target.closest(".list-item");
                    e.dataTransfer.setData("text/html", draggedItem.outerHTML);
                    e.dataTransfer.effectAllowed = "move";
                }
            });
            
            container.addEventListener("dragover", function(e) {
                e.preventDefault(); // Necessary to allow drop
                e.dataTransfer.dropEffect = "move";
                
                const afterElement = getDragAfterElement(container, e.clientY);
                const draggable = document.querySelector(".dragging");
                if (!draggable) return;
                insertAfter(afterElement, draggable);
            });
            
            container.addEventListener("drop", function(e) {
                e.preventDefault();
                if (draggedItem) {
                    // Find the drop target
                    const afterElement = getDragAfterElement(container, e.clientY);
                    
                    // Remove the dragged item from its original position
                    draggedItem.remove();
                    
                    // Insert it in the new position
                    if (afterElement == null) {
                        container.appendChild(draggedItem);
                    } else {
                        container.insertBefore(draggedItem, afterElement);
                    }
                    
                    updateItemIndices();
                    draggedItem = null;
                }
            });
        });
    });
    
    function getDragAfterElement(container, y) {
        const draggableElements = [...container.querySelectorAll(".list-item:not(.dragging)")];
        
        return draggableElements.reduce((closest, child) => {
            const box = child.getBoundingClientRect();
            const offset = y - box.top - box.height / 2;
            
            if (offset < 0 && offset > closest.offset) {
                return { offset: offset, element: child };
            } else {
                return closest;
            }
        }, { offset: Number.NEGATIVE_INFINITY }).element;
    }
    
    function insertAfter(element, node) {
        if (element) {
            element.parentNode.insertBefore(node, element.nextSibling);
        } else {
            // If no element, append to container
        }
    }
    </script>';
}

/**
 * Helper function to update nested fields in an array
 */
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