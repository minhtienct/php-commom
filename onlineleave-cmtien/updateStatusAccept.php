<?php
    require_once("DBConnection.php");
    session_start();

    // Check t/h SESSION không tồn tại, redirect về trang index/login
    if (!isset($_SESSION['sess_user'])) {
        header("Location: index.php");
    } else {
        $eid = $_GET['eid'];
        $descr = $_GET['descr'];

        $insertStatus = mysqli_query($conn, "UPDATE leaves SET status='Accepted' WHERE eid='".$eid."'");
        if ($insertStatus) {
            echo "Data status saved!";
            header("Location: admin.php");
        } else {
            echo "Query Error : " . "UPDATE leaves SET status='Accepted' WHERE eid='".$eid."'" . "<br>" . mysqli_error($conn);
        }
    }

    ini_set('display_error', true);
    error_reporting(E_ALL);
?>
