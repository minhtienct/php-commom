<?php
    // Import file kết nối database
    require_once("DBConnection.php");
?>

<?php
    // Hàm check mật khẩu của người dùng nhập vào sau khi mã hoá
    // có giống với dữ liệu trong database hay không
    // OK => return TRUE; NG => return false;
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

    // Hàm generate chuổi mã hoá; return chuổi mã hoá
    function generateSalt($length) {
        // Random ra chuổi duy nhất nhưng có số thập phân
        $uniqueRandomString = md5(uniqid(mt_rand(), true));
        $base64String = base64_encode($uniqueRandomString);
        // Thay thế ký tự + bằng . trong chuổi của biến $base64String 
        $modifiedBase64String = str_replace('+', '.', $base64String);

        $salt = substr($modifiedBase64String, 0, $length);
        return $salt;
    }

    // Hàm mã hoá password khi người dùng đăng ký
    // Return chuổi được mã hoá theo hàm crypt
    function encryption($password) {
        // Khai báo chuổi bí mật làm key
        $strSecret = "$2y$10$";
        $salt = generateSalt(22);
        $strSecretPlus = $strSecret . $salt;
        $hashString = crypt($password, $strSecretPlus);    

        return $hashString;
    }

    // Hàm insert thông tin người dùng đăng ký
    // Insert OK => return TRUE; NG => return false;
    function signup($fullname, $userName, $email, $phone, $password, $repassword, $gender, $city, $dept, $type, $conn) {
        // Mã hoá password
        $hashedPassword = encryption($password);

        // Insert new data 
        $queryInsert = mysqli_query($conn, "INSERT INTO users(fullname, name, email, phone, password, gender, city, department, type) VALUES ('$fullname', '$userName', '$email', '$phone', '$hashedPassword', '$gender', '$city', '$dept', '$type')");
        // Select data vừa insert thành công để gán cho SESSION
        $querySelect = mysqli_query($conn, "SELECT id FROM users WHERE name = '".$userName."'");
        $newId = mysqli_fetch_assoc($querySelect);
        
        if ($queryInsert) {
            echo "Registration successfull!.";
            $_SESSION['sess_user'] = $userName;
            $_SESSION['sess_id'] = $newId;

            // Redirect to leave application if insert thành công
            header("Location:leaveApplicationForm.php");
            exit;
        } else {
            echo "Query error: " . "INSERT INTO users(fullname, name, email, phone, password, genden, city, department, type) VALUES ('$fullname', '$userName', '$email', '$phone', '$hashedPassword', '$gender', '$city', '$dept', '$type')" . "<br>" . mysqli_error($conn);
            echo "<br>";
            echo "Query error: " . "SELECT id FROM users WHERE name = '".$userName."'" . "<br>" . mysqli_error($conn);
        }
    }
?>