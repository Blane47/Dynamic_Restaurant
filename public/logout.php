<?php
/**
 * User Logout
 * Saveurs du Cameroun
 */

require_once '../includes/functions.php';

// Destroy session
session_start();
session_unset();
session_destroy();

// Redirect to home with message
session_start();
setAlert('success', 'You have been logged out successfully.');
redirect('index.php');
?>
