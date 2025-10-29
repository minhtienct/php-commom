<?php
    require_once("DBConnection.php");
    session_start();
    // T/h không tồn tại redirect về index/login page
    if (!isset($_SESSION['sess_user'])) {
        header("Location: index.php");
    } else {
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.gstatic.com">
        <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@300&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.min.js"></script>
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/list_emp.css">
        <title>Cmtien Admin Panel</title>
    </head>

    <body>
        <!-- Start header -->
        <nav class="navbar header-nav">
            <div class="container-fluid">
                <a class="navbar-brand" href="admin.php">Cmtien Online Leave Application</a>
                <ul class="nav justify-content-end">
                    <li class="nav-item">
                        <a class="nav-link" href="listEmployee.php" style="color: white;">
                            View Employees
                            <span class="badge badge-pill" style="background-color: #2196f3;">
                                <?php include('countEmployee.php'); ?>
                            </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="leaveHistory.php" style="color: white;">View Leave History</a>
                    </li>
                    <li class="nav-item">
                        <button id="logout" class="btn-danger btn-sm" onclick="window.location.href='logout.php';">Logout</button>
                    </li>
                </ul>
            </div>
        </nav>
        <!-- End header -->

        <h1>ADMIN - LIST REGISTERED EMPLOYEE PANEL</h1>

        <div class="mycontainer">
            <div class="table-reponsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <th>#</th>
                        <th>Username</th>
                        <th>Fullname</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Gender</th>
                        <th>City</th>
                        <th>Contact</th>
                        <th>Action</th>
                    </thead>
                    <tbody>
                        <!-- Get all leave user application đã đăng ký-->
                        <?php
                            $leaveUsers = mysqli_query($conn, "SELECT * FROM users WHERE type = 'Employee'");
                            if ($leaveUsers) {
                                $numRowUser = mysqli_num_rows($leaveUsers);
                                if ($numRowUser != 0) {
                                    $cntRow = 1;
                                    while ($numRow = mysqli_fetch_array($leaveUsers)) {
                                        echo
                                        "<tr> 
                                            <td>$cntRow</td>
                                            <td>{$numRow['name']}</td>
                                            <td>{$numRow['fullname']}</td>
                                            <td>{$numRow['email']}</td>
                                            <td>{$numRow['department']}</td>
                                            <td>{$numRow['gender']}</td>
                                            <td>{$numRow['city']}</td>
                                            <td>{$numRow['phone']}</td>
                                            <td>
                                                <a href=\"delEmployee.php?id={$numRow['id']}\">
                                                    <button class='btn-danger btn-sm'>
                                                        Delete
                                                    </button>
                                                </a>
                                            </td>
                                        </tr>";
                                        $cntRow ++;
                                    }
                                } else {
                                    echo "<tr class='text-center'><td colspan='12'>YOU DON'T HAVE ANY LEAVE HISTORY! PLEASE APPLY TO VIEW YOUR STATUS HERE!</td></tr>";
                                }
                            } else {
                                echo "Query Error : " . "SELECT descr, status FROM leaves WHERE eid='".$_SESSION['sess_eid']."'" . "<br>" . mysqli_error($conn);
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Start footer -->
        <footer class="footer" style="color:white;">
            <div>
                <p class="text-center">&copy; <?php echo date("Y"); ?> - Cmtien Online Leave Application</p>
                <p class="text-center">Developed By Cmtien</p>
            </div>
        </footer>
        <!-- End footer -->
    </body>
</html>

<?php
}
    ini_set('display_error', true);
    error_reporting(E_ALL);
?>