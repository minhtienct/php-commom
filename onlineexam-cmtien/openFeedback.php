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
                        <a class="nav-link" href="adminDashboard.php">Home</a>
                    </li>
                    <li class="nav-item hover-tab">
                            <a class="nav-link" href="usersList.php">Users</a>
                    </li>
                    <li class="nav-item hover-tab">
                        <a class="nav-link" href="userRankings.php">User Rankings</a>
                    </li>
                    <li class="nav-item hover-tab">
                        <a class="nav-link active" href="feedbackList.php">Feedbacks</a>
                    </li>
                    <li class="nav-item hover-tab">
                        <a class="nav-link" href="addExam.php">Add Exams</a>
                    </li>
                </ul>
            </div>
        </nav>
        <!-- End header -->

        <div class="all-quiz">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <th>S.N</th>
                    <th>Subject</th>
                    <th>Email</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>By</th>
                    <th>Action</th>
                </thead>
                <tbody>
                    <!-- Get all quiz -->
                    <?php
                        global $rowData;
                        $allFeedback = mysqli_query($conn, "SELECT * FROM feedback ORDER BY date DESC");
                        if ($allFeedback) {
                            $numRowFeedback = mysqli_num_rows($allFeedback);
                            if ($numRowFeedback != 0) {
                                $countRow = 1;
                                while ($rowData = mysqli_fetch_array($allFeedback)) {
                                    echo "
                                        <tr>
                                            <td>$countRow</td>
                                            <td>{$rowData['subject']}</td>
                                            <td>{$rowData['email']}</td>
                                            <td>{$rowData['date']}</td>
                                            <td>{$rowData['time']}</td>
                                            <td>{$rowData['name']}</td>
                                            <td>
                                                <a href='openFeedback.php?id={$rowData['id']}'><b><span class='fa fa-folder-open'></span></b></a>                                                
                                                <a href='removeFeedback.php?id={$rowData['id']}'><b><span class='fa fa-trash-o' style='color: red;'></span></b></a>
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

        <?php 
            if(!empty($_GET['id'])) {
                echo '<br />';
                $id = $_GET['id'];
                $result = mysqli_query($conn,"SELECT * FROM feedback WHERE id = '$id' ");
                while ($row = mysqli_fetch_array($result)) {
                    $name = $row['name'];
                    $subject = $row['subject'];
                    $date = $row['date'];
                    $date= date("d-m-Y", strtotime($date));
                    $time = $row['time'];
                    $feedback = $row['feedback'];
                    
                    echo '
                            <div class="content-feedback">
                                <span class="subject-for">'.$subject.'</span>
                                <br/>
                                <span>&nbsp;<b>DATE:</b>&nbsp;'.$date.'</span>
                                <span>&nbsp;<b>Time:</b>&nbsp;'.$time.'</span>
                                <span>&nbsp;<b>By:</b>&nbsp;'.$name.'</span>
                                <br/>
                                <span>&nbsp;<b>Feedback description:</b>&nbsp;'.$feedback.'</span>
                            </div>
                    ';
                }
            }
        ?>


    </div>

        <!-- Import footer -->
        <?php include('footer.php'); ?>
    </body>
</html>