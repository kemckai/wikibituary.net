<?php
// logout.php
session_start();
session_destroy();

// Clear remember me token if exists
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
}

header('Location: index.php');
exit;
?>