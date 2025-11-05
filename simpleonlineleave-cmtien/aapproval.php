<?php
    // Import file databaseconnection
    require_once('inc/dbconnection.php');

    // Get leave id from Pending modal
    $leaveId = $_GET['id'];
    if (!empty($leaveId)) {
        $excuteQuery = mysqli_query($conn, "UPDATE leaves SET status=1 WHERE id='$leaveId'");
        if ($excuteQuery) {
            echo "
                <script>
                    alert('Select leave approved.');
                    window.open('adashboard.php', '_self');
                </script>";
        } else {
            echo "<script>alert('Failed To Approved.');</script>";
        }
    } else {
        echo "
            <script>
                alert('Select leave not exist.');
                window.open('adashboard.php', '_self');
            </script>";
    }
?>