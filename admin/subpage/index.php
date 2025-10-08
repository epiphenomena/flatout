<?php
include_once __DIR__ . '/../../core/admin.php';
include_once __DIR__ . '/../../core/admin_utils.php';

// Render admin page for subpage data
renderAdminHeader('Edit subpage');

displayJsonAdminForm('subpage');

renderAdminFooter();
?>