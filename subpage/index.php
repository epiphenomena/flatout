<?php
// Include the template engine
include_once('./core/template.php');

// Load site data
$data = loadSiteData();

// Render the subpage
renderPage('subpage', $data);
?>