<?php
    session_start();
    session_unset();
    session_destroy();

    // Redirect to index/login page  off admin
    header("Location: aindex.php");
?>