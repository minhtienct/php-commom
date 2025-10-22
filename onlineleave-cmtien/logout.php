<?php
    session_start();
    session_unset();
    session_destroy();

    // Redirect login page
    header("Location: index.php");
?>