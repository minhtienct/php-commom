<?php
    require_once("DBConnection.php");

    $taskName = $taskDescription = $listIdTask = $priority = $deadline = "";
    $taskNameErr = $taskDescriptionErr = $listIdTaskErr = $priorityErr = $deadlineErr = "";
    $taskNameFlg = $taskDescriptionFlg = $listIdTaskFlg = $priorityFlg = $deadlineFlg = false;
    $statusVal = "";
    $delFlgVal = 0;
    
    if (isset($_POST['submit'])) {
        // Task name
        if (empty($_POST['taskName'])) {
            $taskNameErr = "Please enter task name.";
            $taskNameFlg = false;
        } else {
            $taskName = $_POST['taskName'];
            $taskNameFlg = true;
        }

        // Task description
        if (empty($_POST['taskDescription'])) {
            $taskDescriptionErr = "Please enter task description.";
            $taskDescriptionFlg = false;
        } else {
            $taskDescription = $_POST['taskDescription'];
            $taskDescriptionFlg = true;
        }

        // Select type task
        if (empty($_POST['listIdTask'])) {
            $listIdTaskErr = "Please select type task.";
            $listIdTaskFlg = false;
        } else {
            $listIdTask = $_POST['listIdTask'];
            $listIdTaskFlg = true;
        }

        // Select proirity
        if (empty($_POST['priority'])) {
            $priorityErr = "Please select priority task.";
            $priorityFlg = false;
        } else {
            $priority = $_POST['priority'];
            $priorityFlg = true;
        }

        // Deadline
        if (empty($_POST['deadline'])) {
            $deadlineErr = "Please enter deadline.";
            $deadlineFlg = false;
        } else {
            $deadline = $_POST['deadline'];
            $deadlineFlg = true;
        }

        // Status
        switch ($listIdTask) {
            case 1:
                $statusVal = "To Do";
                break;
            case 2:
                $statusVal = "In Progress";
                break;
            case 3:
                $statusVal = "Completed";
                break;
            default:
                $statusVal = "Submitted";
                break;
        }

        // Case no error
        if ($taskNameFlg && $taskDescriptionFlg && $listIdTaskFlg && $priorityFlg && $deadlineFlg) {
            $insertQuery = "INSERT INTO tbl_tasks(task_name, task_description, list_id, priority, deadline, status, del_flg) VALUE ('$taskName', '$taskDescription', '$listIdTask', '$priority', '$deadline', '$statusVal', 0)";
        
            $excute = mysqli_query($conn, $insertQuery);
            if ($excute) {
                echo '<script>alert("New task saved. Please wait for assign new task!")</script>';
                header("Location: index.php");
            } else {
                echo "Quety error: " . "INSERT INTO tbl_tasks(task_name, task_description, list_id, priority, deadline, del_flg) VALUE ($taskName, $taskDescription, $listIdTask, $priority, $deadline, 0)" . "<br>" . mysqli_error($conn);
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
        <title>Cmtien New Task</title>
    </head>

    <body>
        <h1>New Task Manager</h1>

        <div class="newtask">
            <!-- Redirect tab home/index page -->
            <div class="add-task">
                <a href="index.php"><button class="btn btn-secondary">Home</button></a>
            </div>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Task name</label>
                    <span class="error"><?php echo "&nbsp;".$taskNameErr; ?></span><br/>
                    <input  class="form-control" type="text" name="taskName" placeholder="Type your task name" required/>
                </div>
                <div class="mb-3">
                    <label class="form-label">Task description</label>
                    <span class="error"><?php echo "&nbsp;".$taskDescriptionErr; ?></span><br/>
                    <textarea class="form-control" name="taskDescription" placeholder="Type your task description" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Select type task</label>
                    <span class="error"><?php echo "&nbsp;".$listIdTaskErr; ?></span><br/>
                    <select class="form-select", name="listIdTask" id="" required>
                        <option value="1">To Do</option>
                        <option value="2">In Progress</option>
                        <option value="3">Completed</option>
                        <option value="9">Submitted</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Priority</label>
                    <span class="error"><?php echo "&nbsp;".$priorityErr; ?></span><br/>
                    <select class="form-select" name="priority" id="" required>
                        <option value="High">High</option>
                        <option value="Medium">Medium</option>
                        <option value="Low">Low</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deadline</label>
                    <span class="error"><?php echo "&nbsp;".$deadlineErr; ?></span><br/>
                    <input class="form-control" type="date" name="deadline" required/>
                </div>
                <div class="mb-3">
                    <button class="btn btn-success" type="submit" name="submit">Add Task</button>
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