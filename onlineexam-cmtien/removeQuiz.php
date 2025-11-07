<?php
    require_once("dbconnection.php");

    if (!empty($_GET['eId'])) {
        $eId = $_GET['eId'];
        $delQuery = mysqli_query($conn, "DELETE FROM quiz WHERE eid = '$eId'");
        if ($delQuery) {
            echo "
                <script>
                    alert('Remove quiz successfully.');
                    window.open('adminDashboard.php', '_self');
                </script>
            ";
        } else {
            echo "
                <script>
                    alert('Remove quiz failed.');
                    window.open('adminDashboard.php', '_self');
                </script>
            ";
        }
    } else {
        echo "
            <script>
                alert('Remove quiz not exists.');
                window.open('adminDashboard.php', '_self');
            </script>
        ";
    }     
?>