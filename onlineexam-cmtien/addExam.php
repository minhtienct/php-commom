<?php
    // Import header page
    include('header.php');

    session_start();
    if (isset($_SESSION['emailAdmin'])) {
        $emailAdmin = $_SESSION['emailAdmin'];
    } else {
        header("Location: index.php");
    }

    if (isset($_POST['addExam'])) {
        $id = uniqid();
        $examName = $_POST['examName'];
        $totalQuestion = $_POST['totalQuestion'];
        $timeExam = $_POST['timeExam'];
        $rightQuestion = $_POST['rightQuestion'];
        $wrongQuestion = $_POST['wrongQuestion'];
        $tagSearch = $_POST['tagSearch'];
        $description = $_POST['description'];


        $insertQuery = mysqli_query($conn, "INSERT INTO quiz VALUE ('$id', '$examName', '$rightQuestion', '$wrongQuestion', '$totalQuestion', '$timeExam', '$description', '$tagSearch', NOW())");
        if ($insertQuery) {
            echo "
                <script>
                    alert('Exam information saved!');
                    window.open('addDetailQuestion.php?q=addqns&total=$totalQuestion&quzid=$id', '_self');
                </script>";
            //header("Location: addDetailQuestion.php?total=$totalQuestion");
        } else {
            echo "Query error: " . $insertQuery . "<br>" . mysqli_error($conn);
        }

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
                        <a class="nav-link" href="adminDashboard.php"><i class="fa fa-home fa-fw"></i>&nbsp;Home</a>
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
                        <a class="nav-link active" href="addExam.php"><i class="fa fa-graduation-cap"></i>&nbsp;Add Exams</a>
                    </li>
                </ul>
            </div>
        </nav>
        <!-- End header -->

        <div class="container" style="padding-top: 10px; width: 50%;">
            <h1 style="text-align: center;">Exam Information Detail</h1>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Exam name</label>
                    <input  class="form-control" type="text" name="examName" placeholder="Enter your exam name" required/>
                </div>
                <div class="mb-3">
                    <label class="form-label">Total number of question</label>
                    <input class="form-control" name="totalQuestion" type="number" placeholder="Enter total of question" required></input>
                </div>
                <div class="mb-3">
                    <label class="form-label">Time of exam</label>
                    <input class="form-control" name="timeExam" type="number" placeholder="Enter time of exam" required></input>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mark on right question</label>
                    <input class="form-control" name="rightQuestion" type="number" placeholder="Enter mark on right of question" required></input>
                </div>
                <div class="mb-3">
                    <label class="form-label">Minus mark on wrong question</label>
                    <input class="form-control" name="wrongQuestion" type="number" placeholder="Enter mark on wrong of question" required></input>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tag with searching</label>
                    <input  class="form-control" type="text" name="tagSearch" placeholder="Enter tag for searching" required/>
                </div>                
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="3" placeholder="Enter description"></textarea>
                </div>
                <div class="mb-3">
                    <button class="btn btn-success" type="submit" name="addExam">Add Exam</button>
                </div>
            </form>
        </div>
    </div>

        <!-- Import footer -->
        <?php include('footer.php'); ?>
    </body>
</html>