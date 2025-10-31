<?php
    require_once("DBConnection.php");

    $typeTaskName = $typeTaskDescription = "";
    $typeTaskNameErr = $typeTaskDescriptionErr = "";
    $typeTaskNameFlg = $typeTaskDescriptionFlg = false;
    
    if (isset($_POST['submit'])) {//var_dump("VAOF DDAYdfgfdgfd");exit;
        // Type task name
        if (empty($_POST['typeTaskName'])) {//var_dump("VAOF DDAY 1");exit;
            $typeTaskNameErr = "Please enter type task name.";
            $typeTaskNameFlg = false;
        } else {
            $typeTaskName = $_POST['typeTaskName'];
            $typeTaskNameFlg = true; //var_dump("1");exit;
        }

        // Type task description
        if (empty($_POST['typeTaskDescription'])) {//var_dump("VAOF DDAY 2");exit;
            $typeTaskDescriptionErr = "Please enter type task description.";
            $typeTaskDescriptionFlg = false;
        } else {
            $typeTaskDescription = $_POST['typeTaskDescription'];
            $typeTaskDescriptionFlg = true;//var_dump("2");exit;
        }

       // var_dump("Name: " . $typeTaskNameFlg);
        //var_dump("DESC: " . $typeTaskDescriptionFlg);exit;
        
        
        // Case no error
        if ($typeTaskNameFlg && $typeTaskDescriptionFlg) { //var_dump("VAOF DDAY 5");exit;
            $insertQuery = "INSERT INTO tbl_lists(list_name, list_description) VALUE ('$typeTaskName', '$typeTaskDescription')";
        
            $excute = mysqli_query($conn, $insertQuery);
            if ($excute) {
                echo '<script>alert("New type task saved!")</script>';
                header("Location: index.php");
            } else {
                echo "Quety error: " . "INSERT INTO tbl_lists(list_name, list_description) VALUE ('$typeTaskName', '$typeTaskDescription')" . "<br>" . mysqli_error($conn);
            }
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
        <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.min.js"></script>
        <link rel="stylesheet" href="css/style.css">
        <title>Cmtien New Type Task</title>
    </head>

    <body>
        <h1>New Type Task Manager</h1>

        <div class="newtask">
            <!-- Redirect tab home/index page -->
            <div class="add-task">
                <a href="index.php"><button class="btn btn-secondary">Home</button></a>
                <a href="manageTypeTask.php"><button class="btn btn-secondary">Type Task Manage</button></a>
            </div>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Type task name</label>
                    <span class="error"><?php echo "&nbsp;".$typeTaskNameErr; ?></span><br/>
                    <input  class="form-control" type="text" name="typeTaskName" placeholder="Type your type task name" required/>
                </div>
                <div class="mb-3">
                    <label class="form-label">Type task description</label>
                    <span class="error"><?php echo "&nbsp;".$typeTaskDescriptionErr; ?></span><br/>
                    <textarea class="form-control" name="typeTaskDescription" placeholder="Type your type task description" required></textarea>
                </div>
                <div class="mb-3">
                    <button class="btn btn-success" type="submit" name="submit">Add Type Task</button>
                </div>
            </form>
        </div>

        <!-- Start footer -->
        <footer class="footer" style="position: fixed;">
            <div>
                <p>&copy; <?php echo date("Y"); ?> - Task Manager Application</p>
                <p>Developed By Cmtien</p>
            </div>
        </footer>
        <!-- End footer -->
    </body>
</html>