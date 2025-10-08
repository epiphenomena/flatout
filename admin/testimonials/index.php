<?php
include_once __DIR__ . '/../../core/admin.php';
include_once __DIR__ . '/../../core/admin_utils.php';

// Render admin page for testimonials data
renderAdminHeader('Edit testimonials');

displayJsonAdminForm('testimonials');

renderAdminFooter();
?>