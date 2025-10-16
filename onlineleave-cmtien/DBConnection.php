<?php
    $conn = mysqli_connect('localhost', 'root', '', 'onlineleavedb-cmtien');

    if ($conn->connect_error) {
        die("Connection die: " . $conn->connect_error . "<br>");
    }
?>