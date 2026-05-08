<?php
// logout.php - with confirmation handling
session_start();

// Check if confirmed
if(isset($_GET['confirm']) && $_GET['confirm'] == 'yes'){
    session_destroy();
    header("Location: index.php?msg=loggedout");
    exit();
}

// If direct access without confirmation, redirect to home
header("Location: menu.php");
exit();
?>