<?php
$title = "Media Management - Quality Custom Displays";
include 'header.php';
?>

<main>
    <div class="container">
        <h1>Media Management</h1>
        <p>Upload and manage media files.</p>
        
        <div class="media-upload">
            <div class="media-preview">
                <div class="media-preview-placeholder">Preview will appear here</div>
            </div>
            <div class="media-actions">
                <input type="file" id="media-upload" class="file-input" accept="image/*">
                <label for="media-upload" class="btn btn-primary">Choose File</label>
                <button class="btn btn-secondary">Upload</button>
                <button class="btn btn-danger">Delete Selected</button>
            </div>
        </div>
        
        <div class="form-group">
            <label for="media-title">Title</label>
            <input type="text" id="media-title" name="media-title" placeholder="Enter media title">
        </div>
        
        <div class="form-group">
            <label for="media-alt">Alt Text</label>
            <input type="text" id="media-alt" name="media-alt" placeholder="Enter alt text for accessibility">
        </div>
    </div>
</main>

<?php
include 'footer.php';
?>