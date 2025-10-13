<?php
// Admin Dashboard
$title = "Examples";
include '../header.php';
?>
<main>
         <form id="main-form" action="" method="POST" enctype="multipart/form-data">

            <!-- Text Input -->
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" placeholder="Enter post title">
            </div>

            <!-- Email Input -->
            <div class="form-group">
                <label for="email">Author Email</label>
                <input type="email" id="email" name="email" placeholder="author@example.com">
            </div>

            <!-- Textarea for Markdown -->
            <div class="form-group">
                <label for="content">Body Content (Markdown)</label>
                <textarea id="content" name="content" rows="10" placeholder="Write your content here..."></textarea>
                <div class="markdown-example">
                    <h3>Markdown Example</h3>
                    <pre><code># Header 1
## Header 2

A paragraph is just text.

**Bold text** (2 asterisks).
*Italic text* (1 asterisk).

[A link](http://example.com) has text and a URL.

1. Ordered list item 1
2. Ordered list item 2

- Unordered list item
- Another list item</code></pre>
                </div>
            </div>

            <!-- File Input for Image CRUD -->
            <div class="form-group">
                <label>Featured Image</label>
                <div class="media-upload">
                    <div class="media-preview" id="image-preview-container">
                        <!-- Existing image would be shown here -->
                         <img src="https://placehold.co/600x400/E2E8F0/4A5568?text=No+Image" alt="Image preview" id="image-preview" class="media-preview-asset">
                        <!-- <span class="media-preview-placeholder">No Image Selected</span> -->
                    </div>
                    <div class="media-actions">
                        <input type="file" id="image-upload" name="featured_image" accept="image/*" class="file-input">
                        <label for="image-upload" class="btn btn-secondary">Upload New Image</label>
                        <button type="button" id="remove-image-btn" class="btn btn-danger">Remove</button>
                    </div>
                </div>
            </div>

             <!-- File Input for Other Media -->
            <div class="form-group">
                <label>Attachment (PDF, etc.)</label>
                <div class="media-upload">
                    <div class="media-preview media-preview-file" id="file-preview-container">
                         <!-- Existing file info would be shown here -->
                        <span id="file-name" class="media-preview-placeholder">No File Selected</span>
                    </div>
                    <div class="media-actions">
                        <input type="file" id="file-upload" name="attachment" class="file-input">
                        <label for="file-upload" class="btn btn-secondary">Upload File</label>
                        <button type="button" id="remove-file-btn" class="btn btn-danger">Remove</button>
                    </div>
                </div>
            </div>

            <!-- Input Group (Checkboxes) -->
            <div class="form-group">
                <label>Categories</label>
                <div class="input-group">
                    <label class="checkbox-label"><input type="checkbox" name="category" value="tech"> Technology</label>
                    <label class="checkbox-label"><input type="checkbox" name="category" value="design"> Design</label>
                    <label class="checkbox-label"><input type="checkbox" name="category" value="business"> Business</label>
                </div>
            </div>

            <!-- Input Group (Radio Buttons) -->
            <div class="form-group">
                <label>Status</label>
                <div class="input-group">
                    <label class="radio-label"><input type="radio" name="status" value="draft" checked> Draft</label>
                    <label class="radio-label"><input type="radio" name="status" value="published"> Published</label>
                </div>
            </div>

        </form>
    </main>

<?php
include '../footer.php';
?>