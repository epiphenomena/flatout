<?php
$title = "Pages Management - Quality Custom Displays";
include 'header.php';
?>

<main>
    <div class="container">
        <h1>Page Management</h1>
        <p>Manage website pages and content.</p>
        
        <div class="form-group">
            <label for="page-title">Page Title</label>
            <input type="text" id="page-title" name="page-title" placeholder="Enter page title">
        </div>
        
        <div class="form-group">
            <label for="page-content">Content</label>
            <textarea id="page-content" name="page-content" placeholder="Enter page content in Markdown format"></textarea>
        </div>
        
        <div class="markdown-example">
            <h3>Markdown Example:</h3>
            <pre># Heading 1
## Heading 2
**Bold text**
*Italic text*
- List item 1
- List item 2
[Link text](http://example.com)</pre>
        </div>
        
        <button type="submit" class="btn btn-primary">Save Page</button>
    </div>
</main>

<?php
include 'footer.php';
?>