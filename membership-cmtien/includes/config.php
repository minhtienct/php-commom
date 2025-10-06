<?php
    $serverName = "localhost";
    $user = "root";
    $password = "";
    $dbname = "membership-cmtien";

    $conn = new mysqli($serverName, $user, $password, $dbname);
    // Check connection to database
    if ($conn->connect_error) {
        die("Connection failed: " . $conn -> connect_error . ".<br> Please create a database and import the SQL file");
    }

    // Start session
    session_start();
?>