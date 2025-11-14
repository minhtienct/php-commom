<?php
    require_once("dbconnection.php");

    if (!empty($_GET['id'])) {
        $id = $_GET['id'];
        $delQuery = mysqli_query($conn, "DELETE FROM feedback WHERE id = '$id'");
        if ($delQuery) {
            echo "
                <script>
                    alert('Remove feedback successfully.');
                    window.open('feedbackList.php', '_self');
                </script>
            ";
        } else {
            echo "
                <script>
                    alert('Remove feedback failed.');
                    window.open('feedbackList.php', '_self');
                </script>
            ";
        }
    } else {
        echo "
            <script>
                alert('Feedback not exists.');
                window.open('feedbackList.php', '_self');
            </script>
        ";
    }     
?>