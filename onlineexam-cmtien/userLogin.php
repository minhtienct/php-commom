<?php
    // Import file header html
    include('header.php');


    if (isset($_POST['userlogin'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];
        // Ma hoa md5
        $password = md5($password);

        $excuteQuery = mysqli_query($conn, "SELECT * FROM user WHERE email='$email' AND password='$password'");
        $adminData = mysqli_num_rows($excuteQuery);
        if ($adminData != 0) {
            session_start();
            $_SESSION['emailUser'] = $email;
            header("Location: userDashboard.php");
        } else {
            echo "
                <script>
                    alert('Email or Password invalid.');
                    window.open('userLogin.php', '_self');
                </script>;
            ";
        }
    }  
?>

    <body>
        <!-- Import navigation -->
        <?php include('navigation.php'); ?>

        <!-- Start header for user login -->
        <header class="mb-2 bg-primary text-white">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 offset-md-3">
                        <h1 style="font-size: 2.0rem; text-align: center;"><i class="fa fa-user"></i>&nbsp;User Login</h1>
                    </div>
                </div>
            </div>
        </header>
        <!-- End header for user login -->

        <!-- Start form user login -->
        <div class="container">
            <div class="row" style="padding: 20px;">
                <div class="col-md-6 offset-md-3">
                    <div class="card">
                        <div class="card-header">
                            <h5>Login Panel</h5>
                        </div>
                    	<div class="card-body p-3">
							<form action="" method="POST">
								<label class="form-control-label">Email</label>
								<input type="email" name="email" class="form-control" placeholder="Please enter email" required/>
								<br />
								<label class="form-control-label">Password</label>
								<input type="password" name="password" class="form-control" placeholder="Please enter password" required/>
								<br />
								<input type="submit" name="userlogin" class="btn btn-primary" style="cursor: pointer;" value="Log In" />
							</form>
						</div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End form user login -->

        <!-- Import footer -->
        <?php include('footer.php'); ?>
    </body>
</html>