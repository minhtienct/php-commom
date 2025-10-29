<?php
    require_once("DBConnection.php");
    session_start();
    global $row;

    // Check t/h SESSION không tồn tại, redirect login page
    if (!isset($_SESSION['sess_user'])) {
        header("Location: index.php");
    } else {
?>

<?php
    $reasonErr = $absenceErr = $fromdateErr = $todateErr = $fromtodateErr = "";
    $absenceFlg = $fromdateFlg = $todateFlg = $reasonFlg = $fromtodateFlg = false;
    $absence = $absenceReason = "";
    $status = "Pending";

    if (isset($_POST['submit'])) {
        // Check and get type absence
        if (empty($_POST['absence'])) {
            $absenceErr = "Please select absence type.";
            $absenceFlg = false;
        } else {
            $arr = $_POST['absence'];
            $absence = implode(",", $arr);
            $absenceFlg = true;
        }

        // Check and get from date value
        if (empty($_POST['fromdate'])) {
            $fromdateErr = "Please enter starting date.";
            $fromdateFlg = false;
        } else {
            $fromdate = mysqli_real_escape_string($conn, $_POST['fromdate']);
            $fromdateFlg = true;
        }

        // Check and get to date value
        if (empty($_POST['todate'])) {
            $todateErr = "Please enter ending date.";
            $todateFlg = false; 
        } else {
            $todate = mysqli_real_escape_string($conn, $_POST['todate']);
            $todateFlg = true;
        }

        // Check fromdate < todate
        if ((!empty($_POST['fromdate']) && $fromdate) && (!empty($_POST['todate']) && $todate)) {
            $fromtodateFlg = true;
            if ($_POST['fromdate'] > $_POST['todate']) {
                $fromtodateErr = "Please enter fromdate is after todate.";
                $fromtodateFlg = false;
            }
        }

        // Check and get reason value
        if (empty($_POST['reason'])) {
            $reasonErr = "Please give reason for the leave in detail";
            $reasonFlg = false;
        } else {
            $reason = mysqli_real_escape_string($conn, $_POST['reason']);
            $absenceReason = $absence. ": " .$reason;
            $reasonFlg = true;
        }
    
        if ($absenceFlg && $fromdateFlg && $todateFlg && $reasonFlg && $fromtodateFlg) {
            $username = $_SESSION["sess_user"];
            $eidQuery = mysqli_query($conn, "SELECT id FROM users WHERE name='".$username."'");
            $row = mysqli_fetch_array($eidQuery);

            $insertQuery = "INSERT INTO leaves(eid, ename, descr, fromdate, todate, status) VALUE ({$row['id']}, '{$username}', '$absenceReason', '$fromdate', '$todate', '$status')";
            $excute = mysqli_query($conn, $insertQuery);
            if ($excute) {
                echo '<script>alert("Leave Application Submitted. Please wait for approval status!")</script>';
            } else {
                echo "Query error: " . $insertQuery . "<br>" . mysqli_error($conn);
            }

        }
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
        <link rel="stylesheet" href="css/leaveApp.css">
        <title>Cmtien Leave Application</title>

        <script>
            const validate = () => {

                let desc = document.getElementById('leaveDesc').value;
                let checkbox = document.getElementsByClassName("form-check-input");
                let errDiv = document.getElementById('err');

                let checkedValue = [];
                for (let i = 0; i < checkbox.length; i++) {
                    if(checkbox[i].checked === true)
                    checkedValue.push(checkbox[i].id);
                }

                let errMsg = [];

                if (desc === "") {
                    errMsg.push("Please enter the reason and date of leave");
                }

                if(checkedValue.length < 1){
                    errMsg.push("Please select the type of Leave");
                }

                if (errMsg.length > 0) {
                    errDiv.style.display = "block";
                    let msgs = "";

                    for (let i = 0; i < errMsg.length; i++) {
                    msgs += errMsg[i] + "<br/>";
                    }

                    errDiv.innerHTML = msgs;
                    scrollTo(0, 0);
                    return;
                }
            }
        </script>
    </head>

    <body>
        <!-- Start header -->
        <nav class="navbar header-nav">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Cmtien Online Leave Application</a>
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

        <h1>LEAVE APPLICATION PANEL</h1>

        <div class="container">
            <div class="alert alert-danger" id="err" role="alert"></div>

            <form method="POST">
                <label><b>Select leave type:</b></label>
                <span class="error"><?php echo "&nbsp;".$absenceErr; ?></span><br/>
                <div class="form-check">
                    <input class="form-check-input" name="absence[]" type="checkbox" value="Sick" id="Sick">
                    <label class="form-check-label" for="Sick">Sick</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" name="absence[]" type="checkbox" value="Casual" id="Casual">
                    <label class="form-check-label" for="Casual">Casual</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" name="absence[]" type="checkbox" value="Vacation" id="Vacation">
                    <label class="form-check-label" for="Vacation">Vacation</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" name="absence[]" type="checkbox" value="Bereavement" id="Bereavement">
                    <label class="form-check-label" for="Bereavement">Bereavement</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" name="absence[]" type="checkbox" value="Time off without pay" id="Time off without pay">
                    <label class="form-check-label" for="Time off without pay">Time off without pay</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" name="absence[]" type="checkbox" value="Maternity / Paternity" id="Maternity / Paternity">
                    <label class="form-check-label" for="Maternity / Paternity">Maternity / Paternity</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" name="absence[]" type="checkbox" value="Sabbatical" id="Sabbatical">
                    <label class="form-check-label" for="Sabbatical">Sabbatical</label>
                </div>                
                <div class="form-check">
                    <input class="form-check-input" name="absence[]" type="checkbox" value="Others" id="Others">
                    <label class="form-check-label" for="Others">Others</label>
                </div>

                <!-- Form - To date -->
                <div class="mb-3">
                    <label for="dates"><b>From -</b></label>
                    <input type="date" name="fromdate">            
                    <span class="error"><?php echo "&nbsp;" . $fromdateErr; ?></span><br/>
                    
                    <label for="dates"><b>To -</b></label>
                    <input type="date" name="todate">
                    <span class="error"><?php echo "&nbsp;" . $todateErr; ?></span><br/>

                    <span class="error"><?php echo "&nbsp;" . $fromtodateErr; ?></span><br/>
                </div>

                <!-- Please mention reasons for your leave days -->
                <div class="mb-3">
                    <label for="leaveDesc" class="form-label"><b>Please mention reasons for your leave days :</b></label>
                    <!-- error message if reason of the leave is not given -->
                    <span class="error"><?php echo "&nbsp;".$reasonErr ?></span>
                    <textarea class="form-control" name="reason" id="leaveDesc" rows="4" placeholder="Enter Here..."></textarea>
                </div>

                <input type="submit" name="submit" value="Submit Leave Request" class="btn btn-success">
            </form>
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