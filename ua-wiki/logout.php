<?php
    // logout.php
    // Ends the session and go back to login
    require 'includes/helpers.php';

    $_SESSION = [];
    session_destroy();

    header('Location: index.php');
    exit;
?>