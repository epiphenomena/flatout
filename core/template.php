<?php
/**
 * Template engine for flatout
 */

/**
 * Load all site data from data directory
 */
function loadSiteData() {
    $data = array();
    $dataDir = __DIR__ . '/../data/';
    
    // Load all JSON files
    $jsonFiles = glob($dataDir . '*.json');
    foreach ($jsonFiles as $file) {
        $filename = basename($file, '.json');
        $content = json_decode(file_get_contents($file), true);
        
        // Special handling for portfolio to convert to HTML
        if ($filename === 'portfolio') {
            $data['portfolio_items'] = generatePortfolioHtml($content);
            // Store raw data with a different key to avoid conflicts
            $data[$filename . '_data'] = $content;
        } 
        // Special handling for testimonials to convert to HTML
        elseif ($filename === 'testimonials') {
            $data['testimonials_html'] = generateTestimonialsHtml($content);
            // Store raw data with a different key to avoid conflicts
            $data[$filename . '_data'] = $content;
        }
        // For other JSON files, just add the raw data
        else {
            $data[$filename] = $content;
        }
    }
    
    // Load all Markdown files
    $mdFiles = glob($dataDir . '*.md');
    foreach ($mdFiles as $file) {
        $filename = basename($file, '.md');
        $content = file_get_contents($file);
        include_once(__DIR__ . '/Parsedown.php');
        $Parsedown = new Parsedown();
        $data[$filename] = $Parsedown->text($content);
    }
    
    return $data;
}

/**
 * Generate HTML for portfolio items
 */
function generatePortfolioHtml($portfolioItems) {
    $html = '';
    
    foreach ($portfolioItems as $item) {
        $categories = implode(' ', $item['category']);
        $html .= '<div class="portfolio-item" data-category="' . $categories . '" data-full-desc="' . htmlspecialchars($item['full_description']) . '">';
        $html .= '<img src="' . $item['image'] . '" alt="' . htmlspecialchars($item['title']) . '" class="portfolio-img">';
        $html .= '<div class="portfolio-text">';
        $html .= '<h3>' . htmlspecialchars($item['title']) . '</h3>';
        $html .= '<p>' . htmlspecialchars($item['description']) . '</p>';
        $html .= '</div>';
        $html .= '</div>';
    }
    
    return $html;
}

/**
 * Generate HTML for testimonials
 */
function generateTestimonialsHtml($testimonials) {
    $html = '';
    
    foreach ($testimonials as $testimonial) {
        $html .= '<div class="testimonial">';
        $html .= '<p class="testimonial-text">"' . htmlspecialchars($testimonial['text']) . '"</p>';
        $html .= '<div class="testimonial-author">';
        $html .= '<img src="' . $testimonial['image'] . '" alt="' . htmlspecialchars($testimonial['author']) . '" class="author-img">';
        $html .= '<div class="author-info">';
        $html .= '<h4>' . htmlspecialchars($testimonial['author']) . '</h4>';
        $html .= '<p>' . htmlspecialchars($testimonial['role']) . '</p>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
    }
    
    return $html;
}

/**
 * Render a page using templates
 */
function renderPage($pageName, $data = array()) {
    // Flatten the data so all keys are at the top level for template processing
    $flattenedData = array();
    
    foreach ($data as $key => $value) {
        if (is_array($value)) {
            // If the value is an array, we'll treat it specially
            if ($key === 'portfolio_items' || $key === 'testimonials_html') {
                // These are already processed HTML strings, add them directly
                $flattenedData[$key] = $value;
            } 
            // Don't flatten arrays like portfolio_data that contain lists of items
            elseif ($key === 'portfolio_data' || $key === 'testimonials_data') {
                // Skip these arrays as they contain lists of items, not simple key-value pairs
                continue;
            }
            else {
                // If it's a nested data array (like site, subpage, etc.), merge its keys to the top level
                foreach ($value as $subKey => $subValue) {
                    // Only add non-numeric keys to avoid adding array indices as template placeholders
                    if (!is_numeric($subKey)) {
                        $flattenedData[$subKey] = $subValue;
                    }
                }
            }
        } else {
            // Regular scalar values, add them directly
            $flattenedData[$key] = $value;
        }
    }
    
    $templateDir = __DIR__ . '/../site/templates/';
    $headerFile = $templateDir . 'header.php';
    $mainContentFile = $templateDir . $pageName . '.php';
    $footerFile = $templateDir . 'footer.php';
    
    // Read the template files with error handling
    if (!file_exists($headerFile)) {
        die("Header template file does not exist: $headerFile");
    }
    if (!file_exists($mainContentFile)) {
        die("Main content template file does not exist: $mainContentFile");
    }
    if (!file_exists($footerFile)) {
        die("Footer template file does not exist: $footerFile");
    }
    
    $header = file_get_contents($headerFile);
    $mainContent = file_get_contents($mainContentFile);
    $footer = file_get_contents($footerFile);
    
    // Replace placeholders in templates with flattened data
    $header = processTemplate($header, $flattenedData);
    $mainContent = processTemplate($mainContent, $flattenedData);
    $footer = processTemplate($footer, $flattenedData);
    
    echo $header . $mainContent . $footer;
}

/**
 * Process template placeholders with data
 */
function processTemplate($template, $data) {
    // Replace placeholders like {{key}} with actual values from data
    foreach ($data as $key => $value) {
        if (is_array($value)) {
            // For arrays that are already processed as HTML (like portfolio_items or testimonials)
            if ($key === 'portfolio_items' || $key === 'testimonials') {
                $template = str_replace('{{' . $key . '}}', $value, $template);
            } 
            // For the actual data arrays (like 'site', 'portfolio', 'testimonials'), we don't replace the placeholder
            // Instead, we need to handle the individual fields from these arrays
            else {
                // Skip replacing the main array placeholder, we'll handle individual keys elsewhere
                continue;
            }
        } else {
            $template = str_replace('{{' . $key . '}}', $value, $template);
        }
    }
    return $template;
}
?>