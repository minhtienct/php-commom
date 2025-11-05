<?php 
    // Import file databaseconnection
    require_once('inc/dbconnection.php');
    // Import file header.php for header html page
    include('inc/header.php');
?>

<?php
    if (isset($_POST['submit'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];
        
        // Mã hoá password MD5
        $password = md5($_POST['password']);
        // Get data user login
        $query = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
        $excutes = mysqli_query($conn, $query);
        $getUserLogin = mysqli_num_rows($excutes);
        if ($getUserLogin == 1) {
            session_start();
            $_SESSION['email'] = $email;
            $rowData = mysqli_fetch_array($excutes);
            $_SESSION['name'] = $rowData['name'];

            // t/h success, redirect to dashboard page cua user
            echo "
                <script>
                    window.open('udashboard.php', '_self');
                </script>
            ";
        } else {
            // t/h failed, redirect to login/uindex cua user
            echo "
                <script>
                    alert('Email or Password invalid.');
                    window.open('uindex.php', '_self');
                </script>
            ";
        }
    }
?>

    <body>
        <!-- Start navigation application name -->
        <nav class="navbar navbar-toggleable-sm navbar-inverse bg-inverse p-0">
            <a class="navbar-brand" style="padding-left: 5px; font-size: 1.5rem;" href="uindex.php">Simple Online Leave Management</a>   
        </nav>
        <!-- End navigation application name -->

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
								<input type="submit" name="submit" class="btn btn-primary" style="cursor: pointer;" value="Log In" />
							</form>
						</div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End form user login -->

        <!-- Start footer -->
        <footer class="footer" style="color:white; position: fixed;">
            <p class="text-center" style="padding-top: 10px;">&copy; <?php echo date("Y"); ?> - Simple Leave Application - Developed By CMTIEN</p>
        </footer>
        <!-- End footer -->
    </body>
</html>