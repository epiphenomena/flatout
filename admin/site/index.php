<?php
include_once __DIR__ . '/../../core/admin.php';
include_once __DIR__ . '/../../core/admin_utils.php';

// Render admin page for site data
renderAdminHeader('Edit site');

displayJsonAdminForm('site');

renderAdminFooter();
?>