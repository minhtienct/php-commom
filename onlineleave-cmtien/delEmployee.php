<?php
    require_once("DBConnection.php");
    session_start();

    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $delQuery = "DELETE FROM users WHERE id = $id";
        mysqli_query($conn, $delQuery);

        echo "<script>window.location = 'listEmployee.php';</script>";
        //header("Location: listEmployee.php");
    } else {
        echo "Delete user not exist!";
    }
?>