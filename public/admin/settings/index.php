<?php
$title = "Settings - Quality Custom Displays";

// Define the settings file path
$settings_file = __DIR__ . '/../../data/settings.json';

// Load settings from JSON file
$settings_data = json_decode(file_get_contents($settings_file), true);
$settings = $settings_data;

// Process form submission if POST data is present
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings['site-title'] = $_POST['site-title'];
    $settings['site-description'] = $_POST['site-description'];
    $settings['contact-email'] = $_POST['contact-email'];
    $settings['phone-number'] = $_POST['phone-number'];
    $settings['street-address'] = $_POST['street-address'];
    
    // Ensure data directory exists
    $data_dir = __DIR__ . '/../../data/';
    if (!is_dir($data_dir)) {
        mkdir($data_dir, 0755, true);
    }
    
    // Save settings to JSON file
    file_put_contents($settings_file, json_encode($settings, JSON_PRETTY_PRINT));
    
    // Refresh settings after saving
    $settings_data = json_decode(file_get_contents($settings_file), true);
    $settings = $settings_data;
}

include 'header.php';
?>

<main>
    <div class="container">
        <h1>Website Settings</h1>
        <p>Configure global website settings.</p>
        
        <form method="post">
            <div class="form-group">
                <label for="site-title">Site Title</label>
                <input type="text" id="site-title" name="site-title" placeholder="Quality Custom Displays" value="<?php echo htmlspecialchars($settings['site-title']); ?>">
            </div>
            
            <div class="form-group">
                <label for="site-description">Site Description</label>
                <textarea id="site-description" name="site-description" placeholder="Custom cabinets and displays crafted to perfection."><?php echo htmlspecialchars($settings['site-description']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="contact-email">Contact Email</label>
                <input type="email" id="contact-email" name="contact-email" placeholder="info@qualitycustomdisplays.com" value="<?php echo htmlspecialchars($settings['contact-email']); ?>">
            </div>
            
            <div class="form-group">
                <label for="phone-number">Phone Number</label>
                <input type="text" id="phone-number" name="phone-number" placeholder="(555) 123-4567" value="<?php echo htmlspecialchars($settings['phone-number']); ?>">
            </div>
            
            <div class="form-group">
                <label for="street-address">Street Address</label>
                <input type="text" id="street-address" name="street-address" placeholder="123 Main Street, City, State 12345" value="<?php echo htmlspecialchars($settings['street-address']); ?>">
            </div>
            
            <button type="submit" class="btn btn-primary">Save Settings</button>
        </form>
    </div>
</main>

<?php
include 'footer.php';
?>