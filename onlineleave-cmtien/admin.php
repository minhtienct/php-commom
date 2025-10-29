<?php
    require_once("DBConnection.php");
    session_start();
    // Check SESSION sau khi login không tồn tại
    if (!isset($_SESSION['sess_user']) && !isset($_SESSION['sess_eid'])) {
        // Redirect index page for login
        header("Location: index.php");
        exit;
    }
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
        <link rel="stylesheet" href="css/admin.css">
        <title>Cmtien Admin Panel</title>
    </head>

    <body>
        <!-- Start header -->
        <nav class="navbar header-nav">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Cmtien Online Leave Application</a>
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

        <h1>ADMIN - VIEW LIST EMPLOYEES PANEL</h1>

        <!-- Start table on leave application from database -->
        <div class="mycontainer">
            <table class="table table-bordered table-striped table-hover">
                <thead style="text-align: center;">
                    <th>#</th>
                    <th>Employee</th>
                    <th>Leave Application</th>
                    <th>Dates</th>
                    <th>Leave</th>
                    <th>Actions</th>
                </thead>
                <tbody>
                    <?php
                        global $row;
                        // SELECT all data leave form databae với status PENDING
                        $query = mysqli_query($conn, "SELECT * FROM leaves WHERE status = 'Pending'");
                        $numRow = mysqli_num_rows($query);

                        if ($query) {
                            if ($numRow != 0) {
                                $countRow = 1;
                                while ($row = mysqli_fetch_assoc($query)) {
                                    $fromDate = new DateTime($row['fromdate']);
                                    $toDate = new DateTime($row['todate']);
                                    // Tính số ngày nghỉ khi user request
                                    $soNgay = date_diff($fromDate, $toDate); //$fromDate -> diff($toDate);

                                    echo "
                                        <tr>
                                            <td>$countRow</td>
                                            <td>{$row['ename']}</td>
                                            <td>{$row['descr']}</td>
                                            <td>{$fromDate -> format('d/m/Y')} <b>-</b> {$toDate -> format('d/m/Y')}</td>
                                            <td>{$soNgay -> format('%a Day')}</td>

                                            <td>
                                                <a href=\"updateStatusAccept.php?eid={$row['eid']}&descr={$row['descr']}\">
                                                    <button class='btn-success btn-sm'>Accept</button>
                                                </a>
                                                <a href=\"updateStatusReject.php?eid={$row['eid']}&descr={$row['descr']}\">
                                                    <button class='btn-danger btn-sm'>Reject</button>
                                                </a>
                                            </td>
                                        </tr>
                                    ";
                                    $countRow ++;
                                }
                            }
                        } else {
                            echo "Query error: " . "SELECT * FROM leaves WHERE status = 'Pending'" . "<br>" . mysqli_error($conn);
                        }
                    ?>
                </tbody>
            </table>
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
    ini_set('display_errors', true);
    error_reporting(E_ALL);
?>