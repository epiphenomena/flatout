<?php
// Handle file uploads to the media directory
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['media'])) {
    $targetDir = __DIR__ . '/../media/';
    $targetFile = $targetDir . basename($_FILES['media']['name']);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Check if image file is actual image or fake image
    $check = getimagesize($_FILES['media']['tmp_name']);
    if ($check !== false) {
        $uploadOk = 1;
    } else {
        echo json_encode(['error' => 'File is not an image.']);
        $uploadOk = 0;
    }

    // Check file size (limit to 5MB)
    if ($_FILES['media']['size'] > 5000000) {
        echo json_encode(['error' => 'Sorry, your file is too large.']);
        $uploadOk = 0;
    }

    // Allow certain file formats
    $allowedFormats = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx'];
    if (!in_array($imageFileType, $allowedFormats)) {
        echo json_encode(['error' => 'Sorry, only JPG, JPEG, PNG, GIF, PDF, DOC & DOCX files are allowed.']);
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo json_encode(['error' => 'Sorry, your file was not uploaded.']);
    } else {
        // If everything is ok, try to upload file
        if (move_uploaded_file($_FILES['media']['tmp_name'], $targetFile)) {
            echo json_encode(['success' => 'The file ' . htmlspecialchars(basename($_FILES['media']['name'])) . ' has been uploaded.']);
        } else {
            echo json_encode(['error' => 'Sorry, there was an error uploading your file.']);
        }
    }
} else {
    // Show upload form
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Upload Media - flatout Admin</title>
        <link rel="stylesheet" href="../site/css/admin.css">
    </head>
    <body>
        <header>
            <div class="container">
                <h1>Upload Media</h1>
                <nav>
                    <a href="../">View Site</a>
                    <a href="./">Admin Dashboard</a>
                </nav>
            </div>
        </header>
        
        <main>
            <div class="container">
                <h2>Upload New Media File</h2>
                <form action="upload.php" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="media">Select file to upload:</label>
                        <input type="file" name="media" id="media" required>
                    </div>
                    <button type="submit" name="submit">Upload File</button>
                </form>
                
                <div class="form-section">
                    <h3>Existing Media Files</h3>
                    <ul>
                        <?php
                        $mediaDir = __DIR__ . '/../media/';
                        $files = array_diff(scandir($mediaDir), array('.', '..'));
                        
                        foreach ($files as $file) {
                            $url = '../media/' . $file;
                            $isImage = in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif']);
                            
                            echo '<li>';
                            if ($isImage) {
                                echo '<a href="' . $url . '" target="_blank"><img src="' . $url . '" alt="' . $file . '" style="width:100px;height:100px;object-fit:cover;margin-right:10px;"></a>';
                            }
                            echo '<a href="' . $url . '" target="_blank">' . $file . '</a>';
                            echo '</li>';
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </main>
        
        <footer>
            <div class="container">
                <p>&copy; <?php echo date('Y'); ?> flatout Admin. All rights reserved.</p>
            </div>
        </footer>
    </body>
    </html>
    <?php
}
?>