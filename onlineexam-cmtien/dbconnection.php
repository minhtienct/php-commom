<?php
    // Create connection to database oesm
    $conn = mysqli_connect('localhost', 'root', '', 'oesm');
    if ($conn->connect_error) {
        die("Connnection die: " . $conn->connect_error . "<br>");
    }
?>