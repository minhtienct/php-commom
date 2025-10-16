<?php
    require_once("DBConnection.php");
?>

<?php
    function passwordCheck($password, $existingHash) {
        $hash = crypt($password, $existingHash);
        if ($hash === $existingHash) {
            return true;
        }

        return false;
    }

    // Function login: check user name and password 
    // Return true in case has data
    function login($userName, $password, $conn) {
        $query = mysqli_query($conn, "SELECT * FROM users WHERE name='". $userName . "'");
        $numRows = mysqli_num_rows($query);
        if ($numRows != 0) {
            while ($row = mysqli_fetch_assoc($query)) {
                $dbuserName = $row['name'];
                $dbpassword = $row['password'];
                $dbtype = $row['type'];
                $dbid = $row['id'];
            }
            if ($userName == $dbuserName && passwordCheck($password, $dbpassword)) {
                //Grant user name and id for SESSION
                $_SESSION['sess_user'] = $userName;
                $_SESSION['sess_eid'] = $dbid;
                // Redirect to page admin management
                if ($dbtype == "admin") {
                    header("Location:admin.php");
                } else {
                    // Case not admin, redirect to leave application
                    header("Location:leaveApplicationForm.php");
                }
                return true;
            }
        } 

        // Case invalid username or password 
        return false;
    }
?>