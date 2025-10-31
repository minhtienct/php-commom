<?php
    require_once("DBConnection.php");

    $taskName = $taskDescription = $taskId = $listIdTask = $statusVal = $priority = $deadline = "";

    if (isset($_GET['taskId']) && !empty($_GET['taskId'])) {
        $taskId = $_GET['taskId'];
        $selectQuery = "SELECT * FROM tbl_tasks WHERE task_id = $taskId";
        $excute = mysqli_query($conn, $selectQuery);
        $taskData = mysqli_num_rows($excute);
        if ($taskData != 0) {
            while ($rowData = mysqli_fetch_assoc($excute)) {
                $taskName = $rowData['task_name'];
                $taskDescription = $rowData['task_description'];
                $listIdTask = $rowData['list_id'];
                $statusVal = $rowData['status'];
                $priority = $rowData['priority'];
                $deadline = $rowData['deadline'];
            }
        } else {
            echo "Query Error: Task not exist!.";
        }
    }
 
    $taskNameFlg = $taskDescriptionFlg = $listIdTaskFlg = $priorityFlg = $deadlineFlg = false;
    $taskDescriptionErr = $deadlineErr = "";

    if (isset($_POST['submit'])) {
        // Task description
        if (empty($_POST['taskDescription'])) {
            $taskDescriptionErr = "Please enter task description.";
            $taskDescriptionFlg = false;
        } else {
            $taskDescription = $_POST['taskDescription'];
            $taskDescriptionFlg = true;
        }

        // Select type task
        $listIdTask = $_POST['listIdTask'];

        // Select proirity
        $priority = $_POST['priority'];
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
        if ($taskDescriptionFlg && $deadlineFlg) {
            $insertQuery = "UPDATE tbl_tasks 
                SET 
                    task_description = '$taskDescription', 
                    list_id = '$listIdTask', 
                    priority = '$priority',
                    status = '$statusVal', 
                    deadline = '$deadline' 
                WHERE task_id = $taskId
            ";
        
            $excute = mysqli_query($conn, $insertQuery);
            if ($excute) {
                //echo '<script>alert("Update task Submitted.")</script>';
                //header("Location: index.php");
                echo '<script>alert("Update task Successfull."); window.location.href = "index.php";</script>';
            } else {
                echo "Quety error: " . "UPDATE tbl_tasks SET task_description = '$taskDescription', list_id = '$listIdTask', priority = '$priority', status = '$statusVal', deadline = '$deadline' WHERE task_id = $taskId" . "<br>" . mysqli_error($conn);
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
        <title>Cmtien Update Task</title>
    </head>

    <body>
        <h1>Update Task Manager</h1>

        <div class="updatetask">
            <!-- Redirect tab home/index page -->
            <div class="update-task">
                <a href="index.php"><button class="btn btn-secondary">Home</button></a>
            </div>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Task name</label>
                    <input  class="form-control" type="text" name="taskName" value="<?php echo $taskName; ?>" disabled/>
                </div>
                <div class="mb-3">
                    <label class="form-label">Task description</label>
                    <span class="error"><?php echo "&nbsp;".$taskDescriptionErr; ?></span><br/>
                    <textarea class="form-control" name="taskDescription" style="text-align: left;" required><?php echo htmlspecialchars(trim($taskDescription)); ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Select type task.</label>
                    <select class="form-select", name="listIdTask" id="" required>
                        <option value="1" <?php if ($statusVal == "To Do") echo 'selected="selected"'; ?>>
                            <?php 
                                if ($statusVal == "To Do") {
                                    echo $statusVal;
                                } else {
                                    echo "To Do";
                                }
                                ?>
                        </option>
                        <option value="2" <?php if ($statusVal == "In Progress") echo 'selected="selected"'; ?>>
                            <?php 
                                if ($statusVal == "In Progress") {
                                    echo $statusVal;
                                } else {
                                    echo "In Progress";
                                }
                            ?>    
                        </option>
                        <option value="3" <?php if ($statusVal == "Completed") echo 'selected="selected"'; ?>>
                            <?php
                                if ($statusVal == "Completed") {
                                    echo $statusVal;
                                } else {
                                    echo "Completed";
                                }
                            ?>    
                        </option>
                        <option value="9" <?php if ($statusVal == "Submitted") echo 'selected="selected"'; ?>>
                            <?php
                                if ($statusVal == "Submitted") {
                                    echo $statusVal;
                                } else {
                                    echo "Submitted";
                                }
                            ?>   
                        </option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Priority</label>
                    <select class="form-select" name="priority" id="" required>
                        <option value="High" <?php if ($priority == "High") echo 'selected="selected"'; ?>>
                            <?php
                                if ($priority == "High") {
                                    echo $priority;
                                } else {
                                    echo "High";
                                }
                            ?>                        
                        </option>
                        <option value="Medium"  <?php if ($priority == "Medium") echo 'selected="selected"'; ?>>
                            <?php                         
                                if ($priority == "Medium") {
                                    echo $priority;
                                } else {
                                    echo "Medium";
                                }
                            ?>     
                        </option>
                        <option value="Low"  <?php if ($priority == "Low") echo 'selected="selected"'; ?>>
                            <?php                         
                                if ($priority == "Low") {
                                    echo $priority;
                                } else {
                                    echo "Low";
                                }
                            ?> 
                        </option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deadline</label>
                    <span class="error"><?php echo "&nbsp;".$deadlineErr; ?></span><br/>
                    <input class="form-control" type="date" name="deadline" value="<?php echo $deadline; ?>" required/>
                </div>
                <div class="mb-3">
                    <button class="btn btn-success" type="submit" name="submit">Update Task</button>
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