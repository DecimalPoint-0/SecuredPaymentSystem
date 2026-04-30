<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/security.php';

if (isset($_SESSION['user_id'])) {
    log_activity($pdo, $_SESSION['user_id'], "Logout", "User logged out");
}

session_destroy();
header("Location: login.php");
exit();
?>
