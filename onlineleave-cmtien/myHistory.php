<?php
    require_once("DBConnection.php");
    session_start();
    global $row;

    if (!isset($_SESSION["sess_user"])) {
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
        <link rel="stylesheet" href="css/myHis.css">
        <title>Cmtien Leave Application</title>
    </head>

    <body>
        <!-- Start header -->
        <nav class="navbar header-nav">
            <div class="container-fluid">
                <a class="navbar-brand" href="leaveApplicationForm.php">Cmtien Online Leave Application</a>
                <ul class="nav justify-content-end">
                    <li class="nav-item">
                        <a class="nav-link" href="myHistory.php" style="color: white;">My Leave History</a>
                    </li>
                    <li class="nav-item">
                        <button id="logout" class="btn-danger btn-sm" onclick="window.location.href='logout.php';">Logout</button>
                    </li>
                </ul>
            </div>
        </nav>
        <!-- End header -->

        <h1>MY LEAVE HISTORY PANEL</h1>
        
        <div class="container">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped">
                    <thead>
                        <th>#</th>
                        <th>Leave Application</th>
                        <th>From-Date</th>
                        <th>To-Date</th>
                        <th>Status</th>
                    </thead>
                    <tbody>
                        <!-- Get all leave application of the user -->
                        <?php
                            $leaves = mysqli_query($conn, "SELECT * FROM leaves WHERE eid='".$_SESSION['sess_eid']."'");
                            if ($leaves) {
                                $numRow = mysqli_num_rows($leaves);
                                if ($numRow != 0) {
                                    $countRow = 1;
                                    while ($rowData = mysqli_fetch_array($leaves)) {
                                        echo
                                        "
                                            <tr>
                                                <td>$countRow</td>
                                                <td>{$rowData['descr']}</td>
                                                <td>{$rowData['fromdate']}</td>
                                                <td>{$rowData['todate']}</td>
                                                <td><b>{$rowData['status']}</b></td>
                                            </tr>
                                        ";
                                        $countRow ++;
                                    }
                                } else {
                                    echo "<tr class='text-center'><td colspan='12'><b>YOU DON'T HAVE ANY LEAVE HISTORY! PLEASE APPLY TO VIEW YOUR STATUS HERE!</b></td></tr>";
                                }
                            } else {
                                echo "Query Error : " . "SELECT descr,status FROM leaves WHERE eid='".$_SESSION['sess_eid']."'" . "<br>" . mysqli_error($conn);
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </body>
</html>

<?php
}
    ini_set('display_errors', true);
    error_reporting(E_ALL);
?>