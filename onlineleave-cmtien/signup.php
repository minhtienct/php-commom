<?php
    require_once("DBConnection.php");
    include("function.php");
    session_start();
?>


<!DOCTYPE html>
<html lang="en-US">
    <head>
          <meta charset="UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link rel="preconnect" href="https://fonts.gstatic.com">
            <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@300&display=swap" rel="stylesheet">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet"
                integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
            <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.min.js"></script>
            <link rel="stylesheet" href="css/style.css">
            <link rel="stylesheet" href="css/signup.css">
            <title>Cmtien Sign Up</title>
    </head>

    <body>
        <!-- PHP code -->
        <?php
            $fullname = $username = $email = $phone = $password = $repassword = $gender = "";
            $fullnameErr = $usernameErr = $emailErr = $phoneErr = $passwordErr = $repasswordErr = $genderErr = "";
            global $validate;

            if (isset($_POST['submit'])) {
                if (empty($_POST['fullname'])) {
                    $fullnameErr = "Plaese enter fullname.";
                    $validate = false;
                } else {
                    $fullname = mysqli_escape_string($conn, $$_POST['fullname']);
                    $validate = true;
                }
            }

            ini_set('display_errors', true);
            error_reporting(E_ALL);
        ?>

        <!-- Start header -->
        <nav class="navbar header-nav">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">Cmtien Online Leave Application</a>
                <a id="register" href="signup.php">Sign Up</a>
            </div>
        </nav>
        <!-- End header -->

        <!-- Title register form -->
        <h1>Registration Form</h1>

        <!-- Start form register -->
        <div class="container">
            <form method="$_POST" autocomplete="off">
                <!-- Full name -->
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="fullname" id="fullname" value="<?php echo $fullname; ?>" placeholder="Enter your fullname" required>
                    <label for="Fullname">Fullname</label>
                    <span class="error"><?php echo $fullnameErr; ?></span>
                </div>
                <!-- User name -->
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="username" id="username" value="<?php echo $username; ?>" placeholder="Enter your username" required>
                    <label for="username">Username</label>
                    <span class="error"><?php echo $usernameErr; ?></span>
                </div>
                <!-- Email -->
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="email" id="email" value="<?php echo $email; ?>" placeholder="Enter your email" required>
                    <label for="email">Email address</label>
                    <span class="error"><?php echo $emailErr; ?></span>
                </div>
                <!-- Phone number -->
                <div class="form-floating mb-3">
                    <input type="tel" class="form-control" name="phone" id="phone" value="<?php echo $phone; ?>" placeholder="Enter your phone number" required>
                    <label for="phone">Phone No.</label>
                    <span class="error"><?php echo $phoneErr; ?></span>
                </div>
                <!-- Password -->
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" name="password" id="password" value="<?php echo $password; ?>" placeholder="Enter your password" required>
                    <label for="password">Password</label>
                    <span class="error"><?php echo $passwordErr; ?></span>
                </div>
                <!-- Confirm password -->
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" name="repassword" id="confirmpassword" value="<?php echo $repassword; ?>" placeholder="Re-Enter your password" required>
                    <label for="confirmpassword">Confirm Password</label>
                    <span class="error"><?php echo $repasswordErr; ?></span>
                </div>
                <!-- Gender -->
                <label for="gender">Gender: </label>
                <input type="radio" id="gender" name="gender" <?php if(isset($gender) && $gender == "Male") echo "Checked"; ?> value="Male">Male
                <input type="radio" id="gender" name="gender" <?php if(isset($gender) && $gender == "Female") echo "Checked"; ?> value="Female">Female
                <input type="radio" id="gender" name="gender" <?php if(isset($gender) && $gender == "Prefer Not to say") echo "Checked"; ?> value="Prefer Not to say">Prefer Not to say
                <span class="error"><?php echo $genderErr; ?></span>
                
                <!-- City and Department design -->
                <div class="row">
                    <!-- City -->
                        <div class="col-3">
                            <label for="city">City: </label>
                            <select id="city" name="city">
                                <option>New York</option>
                                <option>Chicago</option>
                                <option>Seattle</option>
                                <option>Boston</option>
                                <option>Miami</option>
                                <option>Austin</option>
                                <option>Los Angeles</option>
                                <option>Philadelphia</option>
                                <option>Atlanta</option>
                                <option>Nashville</option>
                                <option>San Diego</option>
                                <option>Tucson</option>
                                <option>Omaha</option>
                                <option>Memphis</option>
                            </select>
                        </div>
                    <!-- Department -->
                    <div class="col-3">
                        <label for="department">Department: </label>
                        <select itemid="department" name="department">
                            <option>Engineering</option>
                            <option>Development</option>
                            <option>IT Support</option>
                            <option>HR</option>
                            <option>Test Team</option>
                            <option>Finance</option>
                            <option>Marketing and Sales</option>
                            <option>Customer Support</option>
                        </select>
                    </div>
                </div>
                <!-- Button login -->
                <input type="submit" name="submit" value="submit" class="btn btn-success">
            </form>
        </div>
        <!-- Start form register -->

        <!-- Start footer -->
        <footer class="footer" style="color:white;">
            <div>
                <p class="text-center">&copy; <?php echo date("Y"); ?> - Cmtien Online Leave Application</p>
                <p class="text-center">Developed By Cmtien</p>
            </div>
        </footer>
        <!-- End footer -->
    </body>
</html>