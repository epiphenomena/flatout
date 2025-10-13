<?php
// Admin Dashboard
$title = "Admin Dashboard";
include 'header.php';
?>

<main>
    <div class="container">
        <h1>Admin Dashboard</h1>
        <p>Welcome to the administration panel for Quality Custom Displays.</p>

        <div class="admin-options">
            <div class="admin-card">
                <h3>Pages</h3>
                <p>Manage website pages and content</p>
                <a href="pages.php" class="btn btn-primary">Manage Pages</a>
            </div>
            <div class="admin-card">
                <h3>Media</h3>
                <p>Upload and manage media files</p>
                <a href="media.php" class="btn btn-primary">Manage Media</a>
            </div>
            <div class="admin-card">
                <h3>Settings</h3>
                <p>Configure website settings</p>
                <a href="settings.php" class="btn btn-primary">Website Settings</a>
            </div>
            <div class="admin-card">
                <h3>Examples</h3>
                <p>Sample Settings</p>
                <a href="example/" class="btn btn-primary">Examples</a>
            </div>
        </div>
    </div>
</main>

<?php
include 'footer.php';
?>