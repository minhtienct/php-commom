<?php
    // Import file databaseconnection
    require_once('inc/dbconnection.php');

    // Get leave id from Pending modal
    $userId = $_GET['id'];
    if (!empty($userId)) {
        $excuteQuery = mysqli_query($conn, "DELETE FROM users WHERE id='$userId'");
        if ($excuteQuery) {
            echo "
                <script>
                    alert('Select employee deleted.');
                    window.open('adashboard.php', '_self');
                </script>";
        } else {
            echo "<script>alert('Delete employee failed.');</script>";
        }
    } else {
        echo "
            <script>
                alert('Employee not exist.');
                window.open('adashboard.php', '_self');
            </script>";
    }
?>