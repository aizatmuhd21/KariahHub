<?php
// index.php
require_once 'config/database.php';
require_once 'config/session.php';

Session::start();

// Check if user is logged in
if (Session::isLoggedIn()) {
    $userType = Session::getUserType();
    if ($userType === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: user/dashboard.php");
    }
    exit();
}
?>
