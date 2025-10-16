<?php
    require_once("DBConnection.php");
    include("function.php");
    session_start();
?>

<?php
    if (isset($_POST['login'])) {
        if (!empty($_POST['username']) && !empty($_POST['password'])) {
            $userName = mysqli_real_escape_string($conn, $_POST['username']);
            $pass = mysqli_real_escape_string($conn, $_POST['password']);

            $login = login($userName, $pass, $conn);
        } else {
            echo "Required all fields!";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.gstatic.com">
        <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@300&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
        <link rel="stylesheet" href="css/style.css">
        <title>Cmtien Online Leave Application</title>
        <style>
            #invalidMsg {
                display: none;
            }
        </style>
    </head>

    <body>
        <!-- Start header -->
        <nav class="navbar header-nav">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">Cmtien Online Leave Application</a>
                <a id="register" href="signup.php">Sign Up</a>
            </div>
        </nav>
        <!-- End header -->

        <div class="container-fluid">
            <div class="row">
                <!-- Start left component -->
                <div class="leftComponent col-md-5">
                    <img src="img/indeximg.jpg" alt="Leave Image" class="img-fluid">
                </div>
                <!-- End left component -->

                <!-- Start right component -->
                <div class="rightComponent col-md-5">
                    <h3>Please login to continue...</h3>
                    <hr>
                    <form method="POST" class="loginForm">
                        <!-- Case invalid user name or password, display error -->
                        <div class="alert alert-danger" id="invalidMsg">
                            <?php
                                if (isset($_POST['login'])) {
                                    if ($login == false) {
                                        echo "<script type='text/javascript'>document.getElementById('invalidMsg').style.display = 'block';</script>";
                                        echo "Invalid Username or Password";
                                    }
                                } else {
                                    echo "CMTIEN for case ....";
                                }
                            ?>
                        </div>

                        <div class="mb-3">
                            <input class="form-control" type="text" id="username" name="username" placeholder="Enter Username" required>
                        </div>
                        <div class="mb-3">
                            <input class="form-control" type="password" id="password" name="password" placeholder="Enter Password" required>
                        </div>
                        <input type="submit" class="btn btn-success" name="login" value="Log In">
                    </form>
                </div>
                <!-- End right component -->
            </div>
        </div>

        <!-- Start content description -->
        <div class="content2">
            <p class="heading lead text-start">
                Simple yet effective software for leave management system
            </p>
            <p title="WEBSITE LEAVE SYSTEM" class="text-start">
                Every organization may have different needs, so while picking on a leave management software, it will be
                smart to choose a leave solution that provides the basic requirements while offering the flexibility to
                customize the leave process. With greytHR managing employee leave is effortless with an all-rounded HR
                management software.
            </p>
        </div>
        <!-- End content description -->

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

<?php
    ini_set('display_errors', true);
    error_reporting(E_ALL);
?>
