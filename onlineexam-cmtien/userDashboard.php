<?php
    // Import header page
    include('header.php');

    session_start();
    if (isset($_SESSION['emailUser'])) {
        $emailUser = $_SESSION['emailUser'];
    } else {
        header("Location: index.php");
    }
?>

<body>
    <!-- Start navigation application name -->
    <nav class="navbar navbar-toggleable-sm navbar-inverse bg-inverse p-0">
        <a class="navbar-brand cnav" href="index.php">Simple Exam Online Application</a>  
            <a class="navbar-brand ulogged" href="#">Logged in as <?php echo $emailUser; ?></a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ml-auto" style="padding-right: 20px;">
                    <li class="nav-item">
                        <a class="nav-link" style="color: #FFC107;" href="logout.php"><i class="fa fa-power-off"></i>&nbsp;Logout</a>
                    </li>
                </ul>
            </div>         
    </nav>
    <!-- End navigation application name -->
    
    <div class="wrapper">
        <!-- Start header -->
        <nav>
            <div class="nav nav-tab" id="nav-tab" role="tablist">
                <ul class="nav nav-tabs">
                    <li class="nav-item hover-tab">
                        <a class="nav-link active" href="userDashboard.php"><i class="fa fa-home fa-fw"></i>&nbsp;Home</a>
                    </li>
                    <li class="nav-item hover-tab">
                            <a class="nav-link" href="userHistory.php"><i class="fa fa-history"></i>&nbsp;History</a>
                    </li>
                    <li class="nav-item hover-tab">
                        <a class="nav-link" href="rankingList.php"><i class="fa fa-user"></i>&nbsp;Rankings</a>
                    </li>
                </ul>
            </div>
        </nav>
        <!-- End header -->

        <div class="all-quiz">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <th>S.N</th>
                    <th>Topic</th>
                    <th>Total Question</th>
                    <th>Marks</th>
                    <th>Time Limit</th>
                    <th>Action</th>
                </thead>
                <tbody>
                    <!-- Get all quiz -->
                    <?php
                        global $rowData;
                        $allQuiz = mysqli_query($conn, "SELECT * FROM quiz ORDER BY date DESC");
                        if ($allQuiz) {
                            $numRowQuiz = mysqli_num_rows($allQuiz);
                            if ($numRowQuiz != 0) {
                                $countRow = 1;
                                while ($rowData = mysqli_fetch_array($allQuiz)) {
                                    $eid = $rowData['eid'];
                                    $sahi = $rowData['sahi'];
                                    $total = $rowData['total'];
                                    $marks = $sahi * $total;
                                    $title = $rowData['title'];
                                    $time = $rowData['time'];

                                    $getScore = mysqli_query($conn, "SELECT score FROM history WHERE eid = '$eid' AND email = '$emailUser'");
                                    $countScore = mysqli_num_rows($getScore);
                                    if ($countScore == 0) {
                                        echo "
                                            <tr>
                                                <td>$countRow</td>
                                                <td>$title</td>
                                                <td>$total</td>
                                                <td>$marks</td>
                                                <td>$time min</td>
                                                <td>
                                                    <a href=\"startQuiz.php?eId=$eid&q=quiz\">
                                                        <button class='btn-success btn-sm' style='cursor: pointer;'><i class='fa fa-check' aria-hidden='true'></i>&nbsp;Start</button>
                                                    </a>
                                                </td>
                                            </tr>
                                        ";                                        
                                    } else {
                                        echo "
                                            <tr style='color:#2db44a'>
                                                <td>$countRow</td>
                                                <td>$title&nbsp;<i class='fa fa-check'</i></td>
                                                <td>$total</td>
                                                <td>$marks</td>
                                                <td>$time min</td>
                                                <td>
                                                    <a href=\"restartQuiz.php?eId=$eid&q=quiz\">
                                                        <button class='btn-danger btn-sm' style='cursor: pointer;'><i class='fa fa-repeat' aria-hidden='true'></i>&nbsp;Restart</button>
                                                    </a>
                                                </td>
                                            </tr>
                                        ";                                        
                                    }
                                    $countRow ++;
                                }
                            }
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

        <!-- Start footer -->
        <footer class="footer" style="color:white;">
            <p class="text-center" style="padding-top: 10px;">&copy; <?php echo date("Y"); ?> - Simple Exam Online Application - Developed By CMTIEN</p>
        </footer>
        <!-- End footer -->
    </body>
</html>