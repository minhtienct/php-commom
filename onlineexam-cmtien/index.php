<?php
    // Import file header
    include('header.php');

    session_start();
    if (isset($_SESSION['emailAdmin']) || isset($_SESSION['emailUser'])) {
        session_unset();
        session_destroy();

        // Redirect to index/login page  off admin
        //header("Location: index.php");
    }

    if (isset($_POST['register'])) {
        $fullName = $_POST['fullname'];
        $gender = $_POST['gender'];
        $collegeName = $_POST['collegename'];
        $email = $_POST['email'];
        $contactNumber = $_POST['contactnumber'];
        $password = $_POST['password'];            
        // Ma hoa md5
        $password = md5($password);

        $excuteQuery = mysqli_query($conn, "INSERT INTO user(name, gender, college, email, mob, password) VALUE('$fullName', '$gender', '$collegeName', '$email', '$contactNumber', '$password')");
        if ($excuteQuery) {
            echo "
                <script>
                    alert('Information Registed.');
                    window.open('userLogin.php', '_self');
                </script>;
            ";
        } else {
            echo "
                <script>
                    alert('Registed information failed.');
                </script>;
            ";
        }
    } 
?>

    <body>
        <!-- Import navigation -->
        <?php include('navigation.php'); ?>

        <!-- Start design status -->      
        <section id="sections" class="py-4 mb-4 bg-faded register">
            <div class="container">
                <div class="row">
                    <div class="col-md"></div>
                    <div class="col-md-2">
                        <a href="adminLogin.php" class="btn btn-danger btn-block" style="width: 105%;"><i class="fa fa-user-secret"></i>&nbsp;Admin Login</a>
                    </div>
                    <div class="col-md-2">
                        <a href="userLogin.php" class="btn btn-primary btn-block" style="width: 105%;"><i class="fa fa-user"></i>&nbsp;User Login</a>
                    </div>
                    <div class="col-md-2">
                        <a href="#" class="btn btn-warning btn-block" style="width: 105%;" data-toggle="modal" data-target="#feedbackModal"><i class="fa fa-comments-o"></i>&nbsp;Feedback</a>
                    </div>
                    <div class="col-md"></div>
                </div>
            </div>	
	    </section>
        <!-- End design status -->

        <div class="container-fluid">
            <div class="row">
                <div class="col-2"></div>
                <div class="col-4">
                    <img class="bg-img" src="img/removebg.png" alt="Exam Online">
                </div>
                <div class="col-4">
                    <h3>Please register now if you haven't an account.</h3>
                    <hr>
                    <form method="POST">
                        <div class="form-group">
                            <label class="form-control-label">Full Name</label>
                            <input type="text" name="fullname" class="form-control" placeholder="Please enter full name" required />
                        </div>
                        <div class="form-group">
                            <label class="form-control-label">Gender</label>
                            <select name="gender" class="form-control" >
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>      
                        <div class="form-group">
                            <label class="form-control-label">College Name</label>
                            <input type="text" name="collegename" class="form-control" placeholder="Please enter college name" required />
                        </div>
                        <div class="form-group">
                            <label class="form-control-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Please enter email" required />
                        </div>                  
                        <div class="form-group">
                            <label class="form-control-label">Contact Number</label>
                            <input type="text" class="form-control" name="contactnumber" placeholder="Please enter contact number" required>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label">Password</label>
                            <input class="form-control" type="password" id="password" name="password" placeholder="Please enter password" required>
                        </div>
                        <input type="submit" class="btn btn-success btn-block" name="register" value="Register">
                    </form>
                </div>
                <div class="col-2"></div>
            </div>
        </div>

        <!-- Import Feedback Modal -->
        <?php include('feedbackModal.php'); ?>

        <!-- Import footer -->
        <?php include('footer.php'); ?>
    </body>
</html>
