<?php
    require_once("dbconnection.php");

    if (!empty($_GET['email'])) {
        $email = $_GET['email'];
        $delQuery = mysqli_query($conn, "DELETE FROM user WHERE email = '$email'");
        if ($delQuery) {
            echo "
                <script>
                    alert('Remove user successfully.');
                    window.open('userList.php', '_self');
                </script>
            ";
        } else {
            echo "
                <script>
                    alert('Remove user failed.');
                    window.open('userList.php', '_self');
                </script>
            ";
        }
    } else {
        echo "
            <script>
                alert('User not exists.');
                window.open('userList.php', '_self');
            </script>
        ";
    }     
?>