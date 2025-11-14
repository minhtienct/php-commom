<?php
    // Import header page
    include('header.php');

    session_start();
    if (isset($_SESSION['emailAdmin'])) {
        $emailAdmin = $_SESSION['emailAdmin'];
    } else {
        header("Location: index.php");
    }
?>

<body>
    <!-- Start navigation application name -->
    <nav class="navbar navbar-toggleable-sm navbar-inverse bg-inverse p-0">
        <a class="navbar-brand cnav" href="index.php">Simple Exam Online Application</a>  
            <a class="navbar-brand ulogged" href="#">Logged in as <?php echo $emailAdmin; ?></a>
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
                        <a class="nav-link active" href="adminDashboard.php"><i class="fa fa-home fa-fw"></i>&nbsp;Home</a>
                    </li>
                    <li class="nav-item hover-tab">
                            <a class="nav-link" href="usersList.php"><i class="fa fa-user"></i>&nbsp;Users</a>
                    </li>
                    <li class="nav-item hover-tab">
                        <a class="nav-link" href="userRankings.php"><i class="fa fa-star"></i>&nbsp;User Rankings</a>
                    </li>
                    <li class="nav-item hover-tab">
                        <a class="nav-link" href="feedbackList.php"><i class="fa fa-comments-o"></i>&nbsp;Feedbacks</a>
                    </li>
                    <li class="nav-item hover-tab">
                        <a class="nav-link" href="addExam.php"><i class="fa fa-graduation-cap"></i>&nbsp;Add Exams</a>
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
                                    echo "
                                        <tr>
                                            <td>$countRow</td>
                                            <td>{$rowData['title']}</td>
                                            <td>{$rowData['total']}</td>
                                            <td>$marks</td>
                                            <td>{$rowData['time']}</td>
                                            <td>
                                                <a href=\"removeQuiz.php?eId={$rowData['eid']}\">
                                                    <button class='btn-danger btn-sm'><i class='fa fa-trash-o'>&nbsp;Remove</i></button>
                                                </a>
                                            </td>
                                        </tr>
                                    ";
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