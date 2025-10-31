<?php
    // Create connection to mysql
    $conn = mysqli_connect('localhost', 'root', '', 'onlineleavedb-cmtien');

    // Check connection to mysql
    if ($conn->connect_error) {
        die("Connection die: " . $conn->connect_error . "<br>");
    }

    // Close connection
    //$conn->close();
?>