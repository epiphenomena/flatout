<?php
// Include the template engine
include_once('./core/template.php');

// Load site data
$data = loadSiteData();

// Render the main page
renderPage('home', $data);
?>