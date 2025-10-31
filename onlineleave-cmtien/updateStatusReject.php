<?php
    require_once("DBConnection.php");
    session_start();

    // Check t/h SESSION không tồn tại, redirect trang index
    if (!isset($_SESSION['sess_user'])) {
        var_dump("KO TON TAI"); exit;
        header("Location: index.php");
    } else {
        $eid = $_GET['eid'];
        $descr = $_GET['descr'];

        $insertStatus = mysqli_query($conn, "UPDATE leaves SET status='Rejected' WHERE eid='".$eid."'");
        if ($insertStatus) {
            echo "Data status saved!";
            header("Location: admin.php");
            //var_dump("LOIX");
            //exit;
        } else {
            echo "Query Error : " . "UPDATE leaves SET status='Rejected' WHERE eid='".$eid."'" . "<br>" . mysqli_error($conn);
            //var_dump("ELSEAA");
            //exit;
        }
    }

?>