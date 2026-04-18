<?php
session_start();
include 'db_connect.php';

// This file is legacy and not used by inventory.php.
// Secured but left as-is since no AJAX calls reference it.
// Direct SQL removed to prevent SQL injection.

header('Content-Type: application/json');
echo json_encode(['status' => 'legacy handler - use inventory.php directly']);
?>

