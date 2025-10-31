<?php
    // Create connection
    $conn =  mysqli_connect('localhost', 'root', '', 'task_manager');

    // Check connection
    if ($conn->connect_error) {
        die("Connection die: " . $conn->connect_error . "<br>");
    }

    // Close connection
    //$conn->close();
?>