<?php
    // Create connection to database mysql
    $conn = mysqli_connect('localhost', 'root', '', 'simpleave');

    // Check connection
    if ($conn->connect_error) {
        die("Connection die: " . $conn->connect_error . "<br>");
    }
?>