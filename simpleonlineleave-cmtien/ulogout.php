<?php
    session_start();
    session_unset();
    session_destroy();

    // Redirect to index/login page  off user
    header("Location: uindex.php");
?>