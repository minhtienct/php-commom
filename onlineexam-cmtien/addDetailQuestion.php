<?php
    // Import header page
    include('header.php');

    session_start();
    if (isset($_SESSION['emailAdmin'])) {
        $emailAdmin = $_SESSION['emailAdmin'];
    } else {
        header("Location: index.php");
    }

    if (isset($_POST['addQuestion'])) { var_dump("Submit"); 
        if (!empty($_GET['q']) && $_GET['q'] == "addqns" &&!empty($_GET['quzid'])) {
            // Số lượng câu hỏi
            $totalQuestion = $_GET['total'];
            // Get quiz id
            $quizId = $_GET['quzid'];

            $insertQuestion = $insertOptionQuestionA = $insertOptionQuestionB = $insertOptionQuestionC = $insertOptionQuestionD = $insertAnswer = false;

            for ($i=1; $i <= $totalQuestion; $i++) {
                // Question ID
                $qid = uniqid();
                // Nội dung câu hỏi
                $qns = $_POST['question'.$i];
                // Số đáp án
                $choice = 4;

                // Câu SQL ínert table questions
                $insertQuestion = mysqli_query($conn, "INSERT INTO questions VALUES ('$quizId', '$qid', '$qns', '$choice', '$i')"); 

                $optionAId = uniqid();
                $optionBId = uniqid();
                $optionCId = uniqid();
                $optionDId = uniqid();

                // Nội dung đáp án a, b, c, d
                $optionA = $_POST[$i.'1'];
                $optionB = $_POST[$i.'2'];
                $optionC = $_POST[$i.'3'];
                $optionD = $_POST[$i.'4'];

                $insertOptionQuestionA = mysqli_query($conn, "INSERT INTO options VALUES ('$qid', '$optionA', '$optionAId')"); 
                $insertOptionQuestionB = mysqli_query($conn, "INSERT INTO options VALUES ('$qid', '$optionB', '$optionBId')");
                $insertOptionQuestionC = mysqli_query($conn, "INSERT INTO options VALUES ('$qid', '$optionC', '$optionCId')");
                $insertOptionQuestionD = mysqli_query($conn, "INSERT INTO options VALUES ('$qid', '$optionD', '$optionDId')");

                $answer = $_POST['ans'.$i];
                switch ($answer) {
                    case 'a':
                        $ansid = $optionAId;
                        break;    
                    case 'b':
                        $ansid = $optionBId;
                        break;   
                    case 'c':
                        $ansid = $optionCId;
                        break;   
                    case 'd':
                        $ansid = $optionDId;
                        break;                                                                       
                    default:
                        $ansid = $optionAId;
                }

                $insertAnswer = mysqli_query($conn, "INSERT INTO answer VALUES ('$qid', '$ansid')");
            }

            if ($insertQuestion && $insertOptionQuestionA && $insertOptionQuestionB && $insertOptionQuestionC && $insertOptionQuestionD && $insertAnswer) {
                echo '
                    <script>
                        alert("Question saved!");
                        window.open("addExam.php", "_self");
                    </script>';
            }
        } else {
            echo '
                <script>
                    alert("Not save!");
                </script>';
            header("Location: 'addDetailQuestion.php?q=addqns&total=$totalQuestion&quzid=$id'");        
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
            <?php
                if (isset($_GET['q']) && $_GET['q'] == "addqns") {
                    $totalQuestion = $_GET['total'];
                    echo '
                        <h1 style="text-align: center;">Add Question Details</h1>
                        <form method="POST" action="">
                    ';
                    for ($i=1; $i <= $totalQuestion; $i++) { 
                        echo '
                        <div class="mb-3">
                            <label class="form-label" style="color: red;"><b>Question number&nbsp;'.$i.':</b></label>
                            <textarea class="form-control" name="question'.$i.'" rows="3" placeholder="Write question number '.$i.' here..."></textarea>
                        </div>
                        <div class="mb-3">
                            <input  class="form-control" type="text" id="'.$i.'1" name="'.$i.'1" placeholder="Enter option a" required/>
                        </div>
                        <div class="mb-3">
                            <input  class="form-control" type="text" id="'.$i.'2" name="'.$i.'2" placeholder="Enter option b" required/>
                        </div>                        
                        <div class="mb-3">
                            <input  class="form-control" type="text" id="'.$i.'3" name="'.$i.'3" placeholder="Enter option c" required/>
                        </div>                        
                        <div class="mb-3">
                            <input  class="form-control" type="text" id="'.$i.'4" name="'.$i.'4" placeholder="Enter option d" required/>
                        </div>                        
                        <div class="mb-3">
                            <label class="form-label"><b>Select correct answer&nbsp;'.$i.':</b></label>
                            <select class="form-control" id="ans'.$i.'" name="ans'.$i.'" placeholder="Choose correct answer ">
                                <option value="a">Select answer for question '.$i.'</option>
                                <option value="a">option a</option>
                                <option value="b">option b</option>
                                <option value="c">option c</option>
                                <option value="d">option d</option>
                            </select><hr style="border: none; height: 5px; background-color: red;">
                        </div>
                        ';
                    }

                    echo '
                    <div class="mb-3">
                        <button class="btn btn-success" type="submit" name="addQuestion">Add Question</button>
                    </div>                        
                    ';

                    echo '</form>';
                }
            ?>
            
        </div>
    </div>

    <!-- Start footer -->
    <footer class="footer" style="color:white;">
        <p class="text-center" style="padding-top: 10px;">&copy; <?php echo date("Y"); ?> - Simple Exam Online Application - Developed By CMTIEN</p>
    </footer>
    <!-- End footer -->
    </body>
</html>