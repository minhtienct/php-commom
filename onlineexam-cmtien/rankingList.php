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
                        <a class="nav-link" href="userDashboard.php"><i class="fa fa-home fa-fw"></i>&nbsp;Home</a>
                    </li>
                    <li class="nav-item hover-tab">
                            <a class="nav-link" href="userHistory.php"><i class="fa fa-history"></i>&nbsp;History</a>
                    </li>
                    <li class="nav-item hover-tab">
                        <a class="nav-link active" href="rankingList.php"><i class="fa fa-user"></i>&nbsp;Rankings</a>
                    </li>
                </ul>
            </div>
        </nav>
        <!-- End header -->

        <div class="all-quiz">
            <table class="table table-bordered table-striped table-hover">
                <thead style="color: red;">
                    <th>Rank</th>
                    <th>Name</th>
                    <th>Score</th>
                </thead>
                <tbody>
                    <!-- Get all rank -->
                    <?php
                        global $rowData;
                        $allRank = mysqli_query($conn, "SELECT * FROM history WHERE email = '$emailUser' ORDER BY score DESC");
                        if ($allRank) {
                            $numRowRank = mysqli_num_rows($allRank);
                            if ($numRowRank != 0) {
                                $countRow = 1;
                                while ($rowData = mysqli_fetch_array($allRank)) {
                                    $email = $rowData['email'];
                                    $score = $rowData['score'];

                                    // Get name from user table
                                    $getName = mysqli_query($conn, "SELECT * FROM user WHERE email = '$email'");
                                    while ($rowName = mysqli_fetch_array($getName)) {
                                        $name = $rowName['name'];
                                    }
                                    echo "
                                        <tr>
                                            <td>$countRow</td>
                                            <td>$name</td>
                                            <td>$score</td>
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

        <!-- Import footer -->
        <?php include('footer.php'); ?>
    </body>
</html>