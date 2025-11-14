<?php
    // Import header page
    include('header.php');

    session_start();
    if (isset($_SESSION['emailUser']) && $_GET['q'] == 'quiz') {
        $emailUser = $_SESSION['emailUser'];
        $eid = $_GET['eId'];
    } else {
        header("Location: userDashboard.php");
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

        <h1 style="text-align: center; color:#2db44a">Start Exam</h1>
        <div class="">
            <?php
                $getQuestion = mysqli_query($conn, "SELECT * FROM questions WHERE eid = '$eid'");
                while ($rowQuestion = mysqli_fetch_array($getQuestion)) {
                    $question = $rowQuestion['qns'];
                    $questionId = $rowQuestion['qid'];
                    echo '<b>Question &nbsp;</b>';
                }
            ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Task name</label>
                    <input  class="form-control" type="text" name="taskName" placeholder="Type your task name" required/>
                </div>
                <div class="mb-3">
                    <button class="btn btn-success" type="submit" name="submit"><i class="fa fa-paper-plane"></i>&nbsp;Submit</button>
                </div>
            </form>
        </div>
        </div>



        <!-- Import footer -->
        <?php include('footer.php'); ?>
    </body>
</html>