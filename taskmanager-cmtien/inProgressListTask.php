<?php
    require_once("DBConnection.php");

    // Get list Id for type task
    $listTaskId = $_GET['list_id'];
    if (empty($listTaskId)) {
        echo "ERROR: List task IN PROGRESS not exits!";
        header("Location: index.php");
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
        <title>Cmtien Task Manager</title>
    </head>

    <body>
        <h1>In Progress Task Manager</h1>

        <div class="wrapper">
        <!-- Start header -->
        <nav>
            <div class="nav nav-tab" id="nav-tab" role="tablist">
                <ul class="nav nav-tabs">
                    <li class="nav-item hover-tab">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item hover-tab">
                        <a class="nav-link" href="todoListTask.php?list_id=1">To Do</a>
                    </li>
                    <li class="nav-item hover-tab">
                        <a class="nav-link active" href="inProgressListTask.php?list_id=2">In Progress</a>
                    </li>
                    <li class="nav-item hover-tab">
                        <a class="nav-link" href="completedListTask.php?list_id=3">Completed</a>
                    </li>
                    <li class="nav-item hover-tab">
                        <a class="nav-link" href="submittedListTask.php?list_id=9">Submitted</a>
                    </li>
                    <li class="nav-item hover-tab">
                        <a class="nav-link" href="manageTypeTask.php">Manage Lists</a>
                    </li>
                </ul>
            </div>
        </nav>
        <!-- End header -->

        <!-- Start add task -->
        <div class="add-task">
            <a href="addTask.php"><button class="btn btn-success">Add Task</button></a>
        </div>

        <!-- Start table all task -->
        <div class="all-task">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <th>#</th>
                    <th>Task Name</th>
                    <th>Priority</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th>Actions</th>
                </thead>
                <tbody>
                    <!-- Get all task manager -->
                    <?php
                        global $rowData;
                        $allTasks = mysqli_query($conn, "SELECT * FROM tbl_tasks WHERE list_id = 2 AND del_flg = 0");
                        if ($allTasks) {
                            $numRowTask = mysqli_num_rows($allTasks);
                            if ($numRowTask != 0) {
                                $countRow = 1;
                                while ($rowData = mysqli_fetch_array($allTasks)) {
                                    $deadlineDate = new DateTime($rowData['deadline']);
                                    echo
                                    "<tr>
                                        <td>$countRow</td>
                                        <td>{$rowData['task_name']}</td>
                                        <td>{$rowData['priority']}</td>
                                        <td>{$deadlineDate->format('d/m/Y')}</td>
                                        <td>{$rowData['status']}</td>
                                        <td>
                                            <a href=\"updateTask.php?taskId={$rowData['task_id']}&status={$rowData['status']}\">
                                                <button class='btn-success btn-sm'>Update</button>
                                            </a>
                                            <a href=\"removeTask.php?taskId={$rowData['task_id']}\">
                                                <button class='btn-danger btn-sm'>Remove</button>
                                            </a>
                                        </td>
                                    </tr>";
                                    $countRow ++;
                                }
                            }
                        }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- End add task -->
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

