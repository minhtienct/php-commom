<?php
    session_start();
    if (isset($_SESSION['emailAdmin']) || isset($_SESSION['emailUser'])) {
        session_unset();
        session_destroy();

        // Redirect to index/login page  off admin
        header("Location: index.php");
    }
?>