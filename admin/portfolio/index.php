<?php
include_once __DIR__ . '/../../core/admin.php';
include_once __DIR__ . '/../../core/admin_utils.php';

// Render admin page for portfolio data
renderAdminHeader('Edit portfolio');

displayJsonAdminForm('portfolio');

renderAdminFooter();
?>